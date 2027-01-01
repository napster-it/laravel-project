<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicamentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categorie_id' => 'required|exists:categories,id',
            'nom' => 'required|string|max:255',
            'principe_actif' => 'required|string|max:255',
            'dosage' => 'required|string|max:100',
            'forme' => 'required|string|max:100',
            'prix' => 'required|numeric|min:0.01',
            'seuil_alerte' => 'required|integer|min:0',
            'ordonnance_requise' => 'required|boolean',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }
}
