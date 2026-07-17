<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SearchSpsRfiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'SPSNo'      => strip_tags(trim((string) $this->SPSNo)),
            'actionType' => strip_tags(trim((string) $this->actionType)),
        ]);
    }

    public function rules(): array
    {
        return [
            'SPSNo'      => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\-\/]+$/'],
            'actionType' => ['nullable', 'string', 'in:destination,port,reopening,rfi,view_logs'],
        ];
    }
}
