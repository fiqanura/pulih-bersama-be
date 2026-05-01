<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class InterventionPackagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'results' => ['required', 'array', 'min:1'],
            'results.*.category' => ['required', 'string', 'min:1', 'max:255'],
            'results.*.percentage' => ['required', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
