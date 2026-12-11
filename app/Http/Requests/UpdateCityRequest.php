<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $req = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'province_id' => [$req, 'integer', Rule::exists('provinces', 'id')->whereNull('deleted_at')],
            'code' => [$req, 'string', 'max:10', Rule::unique('cities', 'code')->ignore($this->route('city'))],
            'name' => [$req, 'string', 'max:100'],
        ];
    }
}