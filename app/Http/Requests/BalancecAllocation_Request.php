<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class BalancecAllocation_Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth::user()->role === 'father';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
     public function rules()
    {
        return [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'month_year' => 'required|date_format:Y-m-01',
        ];
    }

    public function messages()
    {
        return [
            'user_id.required' => 'Please select a child to allocate allowance.',
            'user_id.exists' => 'Selected child does not exist.',
            'amount.required' => 'Please enter an allowance amount.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Amount cannot be negative.',
            'month_year.required' => 'Please provide the month and year for the allocation.',
            'month_year.date_format' => 'Month and year must be in YYYY-MM-01 format.',
        ];
    }
}
