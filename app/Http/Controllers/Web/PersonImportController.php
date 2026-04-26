<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\Zone;
use App\Services\Imports\ImportErrorReportWriter;
use App\Services\Imports\PeopleImportService;
use App\Services\Imports\XlsxReader;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PersonImportController extends Controller
{
    public function __construct(
        private readonly XlsxReader $xlsxReader,
        private readonly PeopleImportService $peopleImportService,
        private readonly ImportErrorReportWriter $importErrorReportWriter
    ) {}

    public function create(): View
    {
        return view('relief.people.import.index', $this->payload());
    }

    public function upload(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'extensions:xlsx', 'max:10240'],
            'area_id' => ['required', 'exists:areas,id'],
            'zone_id' => ['required', 'exists:zones,id'],
        ], [
            'file.required' => 'يرجى اختيار ملف Excel.',
            'file.file' => 'الملف المرفوع غير صالح.',
            'file.extensions' => 'يرجى رفع ملف Excel بصيغة xlsx فقط.',
            'file.max' => 'حجم ملف Excel يجب ألا يتجاوز 10MB.',
            'area_id.required' => 'يرجى اختيار المنطقة قبل رفع الملف.',
            'area_id.exists' => 'المنطقة المحددة غير موجودة.',
            'zone_id.required' => 'يرجى اختيار الحي قبل رفع الملف.',
            'zone_id.exists' => 'الحي المحدد غير موجود.',
        ]);
        $this->validateZoneBelongsToArea((int) $data['area_id'], (int) $data['zone_id']);

        $file = $data['file'];
        $token = (string) Str::uuid();
        $path = $file->storeAs('imports/people', $token.'.xlsx', 'local');

        $imports = $request->session()->get('people_imports', []);
        $imports[$token] = [
            'path' => $path,
            'name' => $file->getClientOriginalName(),
            'area_id' => (int) $data['area_id'],
            'zone_id' => (int) $data['zone_id'],
            'uploaded_at' => now()->toIso8601String(),
        ];
        $request->session()->put('people_imports', $imports);

        return view('relief.people.import.index', $this->payload($request, $token));
    }

    public function preview(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'import_token' => ['required', 'string'],
            'mapping' => ['nullable', 'array'],
            'mapping.*' => ['nullable', 'integer', 'min:0'],
            'area_id' => ['required', 'exists:areas,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'create_missing_locations' => ['nullable', 'boolean'],
        ]);
        $this->validateZoneBelongsToArea((int) $data['area_id'], (int) $data['zone_id']);

        $token = $data['import_token'];
        if (! $this->importPath($request, $token)) {
            return redirect()->route('relief.people.import.create')->withErrors(['file' => 'انتهت صلاحية ملف الاستيراد، يرجى رفعه مرة أخرى.']);
        }

        $excel = $this->readImport($request, $token);
        $preview = $this->peopleImportService->preview(
            $excel['rows'],
            $data['mapping'] ?? [],
            ['area_id' => (int) $data['area_id'], 'zone_id' => (int) $data['zone_id']],
            $request->boolean('create_missing_locations'),
            50
        );

        $this->persistLocation($request, $token, (int) $data['area_id'], (int) $data['zone_id']);

        return view('relief.people.import.index', $this->payload(
            $request,
            $token,
            $data['mapping'] ?? [],
            $preview,
            true,
            $request->boolean('create_missing_locations')
        ));
    }

    public function import(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'import_token' => ['required', 'string'],
            'mapping' => ['required', 'array'],
            'mapping.*' => ['nullable', 'integer', 'min:0'],
            'area_id' => ['required', 'exists:areas,id'],
            'zone_id' => ['required', 'exists:zones,id'],
            'create_missing_locations' => ['nullable', 'boolean'],
        ]);
        $this->validateZoneBelongsToArea((int) $data['area_id'], (int) $data['zone_id']);

        $token = $data['import_token'];
        if (! $this->importPath($request, $token)) {
            return redirect()->route('relief.people.import.create')->withErrors(['file' => 'انتهت صلاحية ملف الاستيراد، يرجى رفعه مرة أخرى.']);
        }

        $excel = $this->readImport($request, $token);
        $result = $this->peopleImportService->import(
            $excel['rows'],
            $data['mapping'],
            ['area_id' => (int) $data['area_id'], 'zone_id' => (int) $data['zone_id']],
            $request->boolean('create_missing_locations')
        );
        $errorReport = $this->storeErrorReport($request, $result['error_rows']);

        if ($result['created_count'] > 0) {
            $imports = $request->session()->get('people_imports', []);
            $path = $imports[$token]['path'] ?? null;
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            unset($imports[$token]);
            $request->session()->put('people_imports', $imports);
        }

        return redirect()
            ->route('relief.people.index')
            ->with('status', $result['created_count'] > 0 ? 'تم تنفيذ عملية الاستيراد.' : 'انتهت عملية الاستيراد بدون إنشاء سجلات جديدة.')
            ->with('import_summary', [
                'total_count' => $result['total_count'],
                'created_count' => $result['created_count'],
                'skipped_count' => $result['skipped_count'],
                'failed_count' => $result['failed_count'],
                'errors' => $result['errors'],
                'error_report_token' => $errorReport['token'] ?? null,
                'error_report_name' => $errorReport['name'] ?? null,
            ]);
    }

    public function downloadErrors(Request $request, string $reportToken): BinaryFileResponse|RedirectResponse
    {
        $report = $request->session()->get("people_import_error_reports.{$reportToken}");
        $path = $report['path'] ?? null;

        if (! $path || ! Storage::disk('local')->exists($path)) {
            return redirect()
                ->route('relief.people.index')
                ->withErrors(['report' => 'ملف أخطاء الاستيراد غير موجود أو انتهت صلاحيته.']);
        }

        return response()->download(
            Storage::disk('local')->path($path),
            $report['name'] ?? 'people-import-errors.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    /**
     * @param array<string, int|null> $mapping
     * @param array<string, mixed>|null $preview
     * @return array<string, mixed>
     */
    private function payload(?Request $request = null, ?string $token = null, array $mapping = [], ?array $preview = null, bool $isPreviewed = false, bool $createMissingLocations = false): array
    {
        $excel = $token && $request ? $this->readImport($request, $token) : ['headers' => [], 'rows' => []];
        $mapping = $mapping ?: $this->peopleImportService->suggestMapping($excel['headers']);

        return [
            'pageTitle' => 'استيراد المستفيدين من Excel',
            'token' => $token,
            'fileName' => $token && $request ? ($request->session()->get("people_imports.{$token}.name") ?? null) : null,
            'headers' => $excel['headers'],
            'rows' => $excel['rows'],
            'areas' => Area::orderBy('name')->get(),
            'zones' => Zone::with('area')->orderBy('name')->get(),
            'selectedAreaId' => $token && $request ? $request->session()->get("people_imports.{$token}.area_id") : null,
            'selectedZoneId' => $token && $request ? $request->session()->get("people_imports.{$token}.zone_id") : null,
            'fields' => $this->peopleImportService->fields(),
            'mapping' => $mapping,
            'preview' => $preview,
            'isPreviewed' => $isPreviewed,
            'createMissingLocations' => $createMissingLocations,
        ];
    }

    private function importPath(Request $request, string $token): ?string
    {
        $path = $request->session()->get("people_imports.{$token}.path");

        if (! $path || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        return Storage::disk('local')->path($path);
    }

    /**
     * @return array{headers: array<int, string>, rows: array<int, array<int, string|null>>}
     */
    private function readImport(Request $request, string $token): array
    {
        $path = $this->importPath($request, $token);

        return $path ? $this->xlsxReader->read($path) : ['headers' => [], 'rows' => []];
    }

    private function persistLocation(Request $request, string $token, int $areaId, int $zoneId): void
    {
        $imports = $request->session()->get('people_imports', []);
        if (! isset($imports[$token])) {
            return;
        }

        $imports[$token]['area_id'] = $areaId;
        $imports[$token]['zone_id'] = $zoneId;
        $request->session()->put('people_imports', $imports);
    }

    private function validateZoneBelongsToArea(int $areaId, int $zoneId): void
    {
        if (! Zone::whereKey($zoneId)->where('area_id', $areaId)->exists()) {
            throw ValidationException::withMessages([
                'zone_id' => 'الحي المحدد لا يتبع المنطقة المختارة.',
            ]);
        }
    }

    /**
     * @param array<int, array<string, mixed>> $errorRows
     * @return array{token: string, name: string}|null
     */
    private function storeErrorReport(Request $request, array $errorRows): ?array
    {
        if ($errorRows === []) {
            return null;
        }

        $reportToken = (string) Str::uuid();
        $fileName = 'people-import-errors-'.$reportToken.'.xlsx';
        $path = $this->importErrorReportWriter->write($errorRows, $fileName);

        if (! $path) {
            return null;
        }

        $reports = $request->session()->get('people_import_error_reports', []);
        $reports[$reportToken] = [
            'path' => $path,
            'name' => 'اخطاء-استيراد-المستفيدين.xlsx',
            'created_at' => now()->toIso8601String(),
        ];
        $request->session()->put('people_import_error_reports', $reports);

        return [
            'token' => $reportToken,
            'name' => $reports[$reportToken]['name'],
        ];
    }
}
