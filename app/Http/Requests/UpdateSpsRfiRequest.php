<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSpsRfiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'SPSNo'          => strip_tags(trim((string) $this->SPSNo)),
            'ICNum'          => strip_tags(trim((string) $this->ICNum)),
            'new_csw'        => strip_tags(trim((string) $this->new_csw)),
            'new_port'       => strip_tags(trim((string) $this->new_port)),
            'new_status'     => strip_tags(trim((string) $this->new_status)),
            'editor'         => strip_tags(trim((string) $this->editor)),
            'requestor'      => strip_tags(trim((string) $this->requestor)),
        ]);
    }

    public function rules(): array
    {
        return [
            'SPSNo'          => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\-\/]+$/'],
            'ICNum'          => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9\-\/]*$/'],
            'action_type'    => ['required', 'string', 'in:destination,port,reopening,rfi'],
            'new_csw'        => ['required_if:action_type,destination', 'nullable', 'string', 'max:255'],
            'new_port'       => ['required_if:action_type,port', 'nullable', 'string', 'max:255'],
            'new_status'     => ['required_if:action_type,reopening', 'nullable', 'string', 'in:A'],
            'editor'         => ['required', 'string', 'max:255'],
            'requestor'      => ['required', 'string', 'max:255'],
            'requested_date' => ['required', 'date'],
        ];
    }
}
