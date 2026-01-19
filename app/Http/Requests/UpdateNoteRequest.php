<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNoteRequest extends StoreNoteRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'reminder_at' => 'nullable|date'
        ]);
    }
}