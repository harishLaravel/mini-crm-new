<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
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
        $employeeId = $this->input('employee_id');

        return [
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'company_id' => 'required|exists:companies,id',
            'password' => $employeeId
                ? 'nullable|string|min:6|confirmed'
                : 'required|string|min:6|confirmed',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) use ($employeeId) {
                    // Check in employees table
                    $existsInEmployees = DB::table('employees')
                        ->where('email', $value)
                        ->where('is_deleted', 0)
                        ->when($employeeId, fn($query) => $query->where('id', '!=', $employeeId))
                        ->exists();

                    // Check in users table
                    $existsInUsers = DB::table('users')
                        ->where('email', $value)
                        ->exists();

                    if ($existsInEmployees || $existsInUsers) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
            'phone' => 'required|digits:10',
        ];
    }
}
