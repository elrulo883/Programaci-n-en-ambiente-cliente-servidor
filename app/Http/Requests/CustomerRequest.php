<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $customerId = $this->route('customer')?->id ?? null;

        return [
            'first_name' => 'required|string|max:80',
            'last_name' => 'required|string|max:80',
            'email' => 'required|email|max:150|unique:customers,email,' . $customerId,
            'birthdate' => 'nullable|date',
            'balance' => 'required|numeric|min:0',
            'metadata' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
