<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $userId = $user?->id;

        return [
            'name'      => ['required','string','max:190'],
            'email'     => ['required','email','max:190', Rule::unique('users','email')->ignore($userId)],
            'password'  => ['nullable','string','min:6','confirmed'],
            'first_name'=> ['nullable','string','max:190'],
            'birth_day' => ['nullable','date'],
            'status'    => ['nullable','in:active,inactive,suspended'],

            'roles'     => ['required','array','min:1'],
            'roles.*'   => ['string','exists:roles,name'],

            'department'      => ['nullable','in:Atelier,IT,HR,Logistique,Marketing'],
            'site'            => ['nullable','in:Toulouse,Dubai,UK'],
            'employee_number' => ['required','string','max:30'],
            'position'        => ['nullable','string','max:190'],
            'contract_type'   => ['nullable','in:CDI,CDD,Stage,Alternance,Freelance'],
            'hire_date'       => ['nullable','date'],
            'end_date'        => ['nullable','date','after_or_equal:hire_date'],
            'salary_base'     => ['nullable','numeric','min:0'],
            'hourly_rate'     => ['nullable','numeric','min:0'],
            'emp_status'      => ['nullable','in:active,suspended,terminated'],
        ];
    }
}
