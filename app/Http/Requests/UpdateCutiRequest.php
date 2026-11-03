<?php

namespace App\Http\Requests;

class UpdateCutiRequest extends StoreCutiRequest
{
    /**
     * Cuti yang sedang diedit tidak dihitung sebagai bentrok.
     */
    protected function abaikanCutiId(): ?int
    {
        return $this->route('cuti')?->getKey();
    }
}
