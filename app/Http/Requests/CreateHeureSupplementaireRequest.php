<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateHeureSupplementaireRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required','exists:users,id'],
            'date'    => [
                'required','date','before_or_equal:today',
                Rule::unique('heures_supplementaires','date')
                    ->where(fn($q) => $q->where('user_id', $this->input('user_id')))
            ],

            'minutes_avant_0830' => ['required','integer','min:0','max:180'],
            'minutes_pause_midi' => ['required','integer','min:0','max:90'],
            'minutes_apres_1700' => ['required','integer','min:0','max:300'],

            'est_samedi'     => ['nullable','boolean'],
            'est_jour_ferie' => ['nullable','boolean'],

            'taux'        => ['required','in:25,50,100'],
            'commentaire' => ['nullable','string','max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.unique' => 'Un enregistrement pour cet utilisateur et cette date existe déjà.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'est_samedi'     => (bool) $this->has('est_samedi'),
            'est_jour_ferie' => (bool) $this->has('est_jour_ferie'),
            'taux'           => $this->input('taux', 25),
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($v) {
            $pause = (int) $this->input('minutes_pause_midi', 0);
            if ($pause > 60) {
                $v->errors()->add('minutes_pause_midi', 'Le travail pendant la pause déjeuner ne doit pas dépasser 60 minutes.');
            }
        });
    }
}
