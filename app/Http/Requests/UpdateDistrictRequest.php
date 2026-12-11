<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $req = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'city_id' => [$req, 'integer', Rule::exists('cities', 'id')->whereNull('deleted_at')],
            'code' => [$req, 'string', 'max:10', Rule::unique('districts', 'code')->ignore($this->route('district'))],
            'name' => [$req, 'string', 'max:100'],
        ];
    }
}