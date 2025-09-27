<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimelogRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array {
        return [
            'loggable_type' => ['required','in:task,subtask'],
            'loggable_id'   => ['required','integer'],
            'work_date'     => ['required','date'],
            'hours'         => ['required','numeric','min:0.25','max:24'],
            'description'   => ['nullable','string','max:500'],
        ];
    }
}