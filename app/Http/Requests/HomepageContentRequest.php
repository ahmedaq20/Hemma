<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HomepageContentRequest extends FormRequest
{
    /**
     * Only users with manage-homepage permission may submit this.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-homepage') ?? false;
    }

    /**
     * Validation rules.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxText  = 'nullable|string|max:500';
        $maxBody  = 'nullable|string|max:5000';
        $maxShort = 'nullable|string|max:200';
        $url      = 'nullable|url|max:500';

        return [
            // Visibility toggle
            'is_visible'               => 'boolean',

            // Hero section
            'title_ar'                 => $maxText,
            'title_en'                 => $maxText,
            'subtitle_ar'              => $maxText,
            'subtitle_en'              => $maxText,
            'tagline_ar'               => $maxShort,
            'tagline_en'               => $maxShort,

            // About / body sections
            'body_ar'                  => $maxBody,
            'body_en'                  => $maxBody,

            // Map section
            'map_title_ar'             => $maxText,
            'map_title_en'             => $maxText,

            // Stats section
            'stats_title_ar'           => $maxText,
            'stats_title_en'           => $maxText,

            // Contact section
            'address_ar'               => $maxText,
            'address_en'               => $maxText,
            'email'                    => 'nullable|email|max:200',
            'phone'                    => 'nullable|string|max:50|regex:/^[+\d\s\-().]+$/',
            'hours_ar'                 => $maxShort,
            'hours_en'                 => $maxShort,

            // Repeatable items (programs, news)
            'items'                    => 'nullable|array|max:20',
            'items.*.title_ar'         => $maxText,
            'items.*.title_en'         => $maxText,
            'items.*.desc_ar'          => $maxBody,
            'items.*.desc_en'          => $maxBody,
            'items.*.icon'             => 'nullable|string|max:50|alpha_dash',
            'items.*.date_ar'          => $maxShort,
            'items.*.date_en'          => $maxShort,
            'items.*.tag_ar'           => $maxShort,
            'items.*.tag_en'           => $maxShort,
        ];
    }

    /**
     * Strip any unexpected keys from the validated data before they reach the controller.
     */
    public function passedValidation(): void
    {
        // Also sanitize items if present
        if ($this->has('items') && is_array($this->input('items'))) {
            $allowed = ['title_ar', 'title_en', 'desc_ar', 'desc_en', 'icon', 'date_ar', 'date_en', 'tag_ar', 'tag_en'];
            $cleaned = array_map(
                fn ($item) => array_intersect_key(
                    is_array($item) ? $item : [],
                    array_flip($allowed)
                ),
                $this->input('items')
            );
            $this->merge(['items' => array_values($cleaned)]);
        }
    }

    public function messages(): array
    {
        return [
            'email.email'     => 'يجب أن يكون البريد الإلكتروني صالحاً.',
            'phone.regex'     => 'رقم الهاتف يحتوي على أحرف غير مسموح بها.',
            'items.max'       => 'لا يمكن إضافة أكثر من 20 عنصراً.',
            'items.*.icon.alpha_dash' => 'اسم الأيقونة يجب أن يحتوي على أحرف وأرقام وشرطات فقط.',
        ];
    }
}
