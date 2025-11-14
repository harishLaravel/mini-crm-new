<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = $this->input('company_id');

        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) use ($companyId) {
                    $existsInCompanies = DB::table('companies')
                        ->where('email', $value)
                        ->where('is_deleted', 0)
                        ->when($companyId, fn($query) => $query->where('id', '!=', $companyId))
                        ->exists();

                    $existsInUsers = DB::table('users')
                        ->where('email', $value)
                        ->exists();

                    if ($existsInCompanies || $existsInUsers) {
                        $fail('The email has already been taken.');
                    }
                },
            ],

            'password' => $companyId
                ? 'nullable|string|min:6|confirmed'
                : 'required|string|min:6|confirmed',

            'website' => 'required|url',

            'logo' => $companyId
                ? 'nullable|image|mimes:jpg,png|max:2048'
                : 'required|image|mimes:jpg,png|max:2048',
        ];
    }
}
