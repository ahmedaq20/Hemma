<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Kitchens\StoreKitchenRequest;
use App\Http\Requests\Kitchens\UpdateKitchenRequest;
use App\Models\Kitchen;
use App\Models\User;
use App\Services\KitchenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KitchenController extends Controller
{
    public function __construct(private readonly KitchenService $kitchenService) {}

    public function index(): View
    {
        return view('kitchens.kitchens.index', [
            'kitchens' => Kitchen::query()
                ->with('chef')
                ->withCount(['resources', 'orders'])
                ->latest()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('kitchens.kitchens.form', $this->formPayload(
            new Kitchen(),
            'إضافة مطبخ',
            route('kitchens.kitchens.store'),
            'POST'
        ));
    }

    public function store(StoreKitchenRequest $request): RedirectResponse
    {
        $this->kitchenService->storeKitchen($request->validated());

        return redirect()->route('kitchens.kitchens.index')->with('status', 'تم إنشاء المطبخ.');
    }

    public function edit(Kitchen $kitchen): View
    {
        return view('kitchens.kitchens.form', $this->formPayload(
            $kitchen,
            'تعديل المطبخ',
            route('kitchens.kitchens.update', $kitchen),
            'PUT'
        ));
    }

    public function update(UpdateKitchenRequest $request, Kitchen $kitchen): RedirectResponse
    {
        $this->kitchenService->updateKitchen($kitchen, $request->validated());

        return redirect()->route('kitchens.kitchens.index')->with('status', 'تم تحديث المطبخ.');
    }

    public function destroy(Kitchen $kitchen): RedirectResponse
    {
        $this->kitchenService->deleteKitchen($kitchen);

        return redirect()->route('kitchens.kitchens.index')->with('status', 'تم حذف المطبخ.');
    }

    private function formPayload(Kitchen $kitchen, string $pageTitle, string $formAction, string $method): array
    {
        return [
            'kitchen' => $kitchen,
            'users' => User::query()->orderBy('name')->get(['id', 'name']),
            'pageTitle' => $pageTitle,
            'formAction' => $formAction,
            'method' => $method,
        ];
    }
}

