<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDistributorApplicationRequest extends FormRequest
{
    /**
     * Anyone can submit a distributor application.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for the distributor application form.
     */
    public function rules(): array
    {
        return [
            'company_name'            => ['required', 'string', 'max:255'],
            'contact_name'            => ['required', 'string', 'max:255'],
            'email'                   => ['required', 'email', 'max:255'],
            'phone'                   => ['required', 'string', 'max:30'],
            'country_territory'       => ['required', 'string', 'max:255'],
            'years_in_sports_retail'  => ['nullable', 'integer', 'min:0', 'max:100'],
            'business_details'        => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * Friendly field names for validation messages.
     */
    public function attributes(): array
    {
        return [
            'company_name'           => 'company name',
            'contact_name'           => 'contact name',
            'country_territory'      => 'country / territory requested',
            'years_in_sports_retail' => 'years in sports retail',
            'business_details'       => 'business details',
        ];
    }
}
