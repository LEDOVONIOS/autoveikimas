<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'ga4_property_id' => ['nullable', 'string', 'max:255'],
            'gsc_site_url' => ['nullable', 'string', 'max:255'],
            'google_ads_customer_id' => ['nullable', 'string', 'max:255'],
            'keyword_com_report_url' => ['nullable', 'string', 'max:255'],
            'show_sales_section' => ['nullable', 'boolean'],
            'enable_google_ads' => ['nullable', 'boolean'],
            'enable_keyword_com' => ['nullable', 'boolean'],
        ];
    }
}
