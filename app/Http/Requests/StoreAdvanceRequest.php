<?php

namespace App\Http\Requests;

use App\Support\AdvanceStatus;
use App\Support\ProjectAccess;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdvanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        app(ProjectAccess::class)->findOrFail($this, (int) $this->route('projectId'));

        return in_array((int) $this->session()->get('tipo'), [1, 5], true);
    }

    public function rules(): array
    {
        return [
            'activity_ids' => ['required', 'array', 'min:1'],
            'activity_ids.*' => ['required', 'integer', 'distinct'],
            'estado' => ['required', 'string', Rule::in(AdvanceStatus::values())],
            'observaciones' => ['nullable', 'string', 'max:10000'],
            'inicio' => ['nullable', 'string', 'max:255', 'required_if:estado,En ejecución,Finalizada'],
            'fin' => ['nullable', 'string', 'max:255', 'required_if:estado,Finalizada'],
            'justificacion' => ['nullable', 'string', 'max:10000', 'required_if:estado,No realizada'],
            'fuente' => [
                Rule::requiredIf($this->input('estado') !== AdvanceStatus::NotPerformed->value),
                'file',
                'extensions:jpg,jpeg,png,pdf,doc,docx,xls,xlsx,zip,rar',
                'max:20480',
            ],
        ];
    }
}
