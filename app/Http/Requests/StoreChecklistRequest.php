<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreChecklistRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array {
        return [
            'task_id' => ['required','exists:tasks,id'],
            'title'   => ['required','string','max:255'],
        ];
    }
}