<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:3', 'max:5000'],
            'author_name' => ['required', 'string', 'max:255'],
            'author_email' => ['required', 'email'],
            'parent_id' => ['nullable', 'integer'],
        ];
    }
}
