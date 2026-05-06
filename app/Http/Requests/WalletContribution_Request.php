<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;


class WalletContribution_Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // السماح لأي مستخدم مسجل
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'Please enter the contribution amount.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Amount must be at least 0.01.',
            'date.required' => 'Please provide the date of the contribution.',
            'date.date' => 'Date must be a valid date.',
        ];
    }
}
