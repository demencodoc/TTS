<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isCreating = $this->isMethod('post');

        return [
            'title' => $isCreating ? 'required|string|max:255' : 'sometimes|string|max:255',
            'content' => $isCreating ? 'required|string' : 'sometimes|string',
            'category_id' => 'nullable|integer|exists:categories,id',
            'status' => 'nullable|string|in:draft,published',
        ];
    }
}
