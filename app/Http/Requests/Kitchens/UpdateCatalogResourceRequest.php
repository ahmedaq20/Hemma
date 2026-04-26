<?php

namespace App\Http\Requests\Kitchens;

use App\Models\KitchenResource;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCatalogResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var KitchenResource|null $resource */
        $resource = $this->route('resource');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('resources', 'name')
                    ->where(fn ($query) => $query->where('type', $this->input('type')))
                    ->ignore($resource?->id),
            ],
            'type' => ['required', Rule::in(config('massar.kitchen_resource_types', ['food', 'tools', 'fuel', 'other']))],
            'unit' => ['required', 'string', 'max:50'],
        ];
    }
}
