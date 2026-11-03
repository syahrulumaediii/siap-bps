<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminFormRequest extends FormRequest
{
    /**
     * Only administrators may submit master data forms.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }
}
