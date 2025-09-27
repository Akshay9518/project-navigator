<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChecklistItemRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array {
        return [
            'checklist_id' => ['required','exists:checklists,id'],
            'label'        => ['required','string','max:255'],
            'is_done'      => ['nullable','boolean'],
        ];
    }
}