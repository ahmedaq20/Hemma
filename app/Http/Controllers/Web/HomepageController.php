<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomepageContentRequest;
use App\Models\HomepageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomepageController extends Controller
{
    /** List all homepage sections */
    public function index(): View
    {
        $sections = HomepageSection::orderBy('id')->get();

        return view('homepage.index', compact('sections'));
    }

    /** Show the edit form for a single section */
    public function edit(HomepageSection $homepageSection): View
    {
        return view('homepage.edit', ['section' => $homepageSection]);
    }

    /** Persist changes to a section */
    public function update(HomepageContentRequest $request, HomepageSection $homepageSection): RedirectResponse
    {
        $validated = $request->safe()->except(['is_visible', 'items']);

        // Build content array from validated scalar fields
        $content = array_filter(
            $validated,
            fn ($v) => $v !== null && $v !== ''
        );

        // Merge in sanitized items array (already cleaned in passedValidation())
        if ($request->has('items') && is_array($request->input('items'))) {
            $content['items'] = $request->input('items');
        }

        $homepageSection->update([
            'is_visible' => $request->boolean('is_visible'),
            'content'    => $content,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('homepage.index')
            ->with('status', 'تم حفظ قسم "' . $this->sectionLabel($homepageSection->section_key) . '" بنجاح.');
    }

    /** Toggle visibility via AJAX or direct POST */
    public function toggleVisibility(Request $request, HomepageSection $homepageSection): RedirectResponse
    {
        $homepageSection->update([
            'is_visible' => ! $homepageSection->is_visible,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('homepage.index')
            ->with('status', 'تم تحديث حالة العرض.');
    }

    private function sectionLabel(string $key): string
    {
        return match ($key) {
            'hero'     => 'البانر الرئيسي',
            'about'    => 'من نحن',
            'stats'    => 'الإحصائيات',
            'programs' => 'برامجنا',
            'map'      => 'الخريطة',
            'news'     => 'الأخبار',
            'contact'  => 'تواصل معنا',
            default    => $key,
        };
    }
}
