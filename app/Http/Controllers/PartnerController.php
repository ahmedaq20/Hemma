<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartnerController
{
    public function index()
    {
        return view('dashboard.partner.index', [
            'types' => Partner::$types,
        ]);
    }

    public function getPartnerJson(): JsonResponse
    {
        $partners = Partner::all()->map(fn($p) => [
            'id'         => $p->id,
            'name'       => $p->name,
            'logo'       => $p->logo_url,
            'note'       => $p->note,
            'website'    => $p->website,
            'type'       => $p->type,
            'type_label' => $p->type_label,
            'is_active'  => $p->is_active,
        ]);

        return response()->json($partners);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'note'      => 'nullable|string|max:1000',
            'website'   => 'nullable|url|max:255',
            'type'      => 'required|in:financial,executive,technical,media,other',
            'is_active' => 'boolean',
            'logo'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        $partner = Partner::create([
            'name'      => $validated['name'],
            'note'      => $validated['note'] ?? null,
            'website'   => $validated['website'] ?? null,
            'type'      => $validated['type'],
            'is_active' => $request->boolean('is_active', true),
            'logo'      => $logoPath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تمت إضافة الشريك بنجاح',
            'partner' => [
                'id'         => $partner->id,
                'name'       => $partner->name,
                'logo'       => $partner->logo_url,
                'note'       => $partner->note,
                'website'    => $partner->website,
                'type'       => $partner->type,
                'type_label' => $partner->type_label,
                'is_active'  => $partner->is_active,
            ],
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $partner = Partner::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'note'      => 'nullable|string|max:1000',
            'website'   => 'nullable|url|max:255',
            'type'      => 'required|in:financial,executive,technical,media,other',
            'is_active' => 'boolean',
            'logo'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $validated['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $partner->update([
            'name'      => $validated['name'],
            'note'      => $validated['note'] ?? null,
            'website'   => $validated['website'] ?? null,
            'type'      => $validated['type'],
            'is_active' => $request->boolean('is_active', $partner->is_active),
            'logo'      => $validated['logo'] ?? $partner->logo,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تعديل بيانات الشريك بنجاح',
            'partner' => [
                'id'         => $partner->id,
                'name'       => $partner->name,
                'logo'       => $partner->logo_url,
                'note'       => $partner->note,
                'website'    => $partner->website,
                'type'       => $partner->type,
                'type_label' => $partner->type_label,
                'is_active'  => $partner->is_active,
            ],
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $partner = Partner::findOrFail($id);

        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الشريك بنجاح',
        ]);
    }
}
