<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'     => 'required|string|max:255',
            'phone'             => 'required|numeric|unique:leads,phone,' . $this->lead->id,
            'company_name'      => 'nullable|string|max:255',
            'company_address'   => 'nullable|string',
            'lead_details'      => 'nullable|string',
            'followup_date'     => 'required|date',
            'priority'          => 'required|in:High,Medium,Low',
            'status'            => 'required|in:New Lead,In Followup,Potential,High Potential,Converted,Unqualified,Lost',
            'note'              => 'required|string',
        ];
    }
}
