<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'nullable|exists:categories,id,user_id,'.auth()->id(),
            'is_pinned' => 'sometimes|boolean',
            'reminder_at' => 'nullable|date|after:now'
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'category'
        ];
    }
}