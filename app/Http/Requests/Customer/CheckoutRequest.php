<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'merchant_id' => ['required','integer','exists:users,id'],
            'delivery_date' => ['required','date','after_or_equal:today'],
            'items' => ['required','array','min:1'],
            'items.*.menu_id' => ['required','integer','exists:menus,id'],
            'items.*.qty' => ['required','integer','min:1'],
        ];
    }
}
