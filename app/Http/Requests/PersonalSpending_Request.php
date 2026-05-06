<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
class PersonalSpending_Request extends FormRequest
{
    public function authorize()
    {
        // السماح لأي مستخدم مسجل
        return Auth::check();
    }

    public function rules()
    {
        return [
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'date' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'description.required' => 'Please provide a description for your spending.',
            'description.string' => 'Description must be a valid text.',
            'description.max' => 'Description must not exceed 255 characters.',
            'amount.required' => 'Please enter the amount spent.',
            'amount.numeric' => 'Amount must be a valid number.',
            'amount.min' => 'Amount must be at least 0.01.',
            'date.required' => 'Please select the date of spending.',
            'date.date' => 'The date format is invalid.',
        ];
    }
}