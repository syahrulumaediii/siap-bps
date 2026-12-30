<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $role = $this->role instanceof Role ? $this->role : Role::tryFrom((string) $this->role);
        $preferensi = $this->relationLoaded('preferensiNotifikasi')
            ? $this->preferensiNotifikasi
            : null;

        return [
            'id' => $this->id,
            'nip' => $this->nip,
            'username' => $this->username,
            'name' => $this->name,
            'email' => $this->email,
            'no_whatsapp' => $this->no_whatsapp,
            'jabatan' => $this->jabatan,
            'golongan' => $this->golongan,
            'status_kepegawaian' => $this->status_kepegawaian,
            'unit_kerja' => $this->unit_kerja,
            'role' => $role?->value ?? (string) $this->role,
            'role_label' => $role?->label() ?? ucfirst((string) $this->role),
            'is_active' => (bool) $this->is_active,
            'tim_id' => $this->tim_id,
            'tim' => $this->whenLoaded('tim', fn () => $this->tim ? [
                'id' => $this->tim->id,
                'nama' => $this->tim->nama,
                'kode' => $this->tim->kode,
            ] : null),
            'permissions' => $this->permissionNames(),
            'preferensi_notifikasi' => $preferensi ? [
                'internal_enabled' => (bool) $preferensi->internal_enabled,
                'email_enabled' => (bool) $preferensi->email_enabled,
                'whatsapp_enabled' => (bool) $preferensi->whatsapp_enabled,
                'agenda_enabled' => (bool) $preferensi->agenda_enabled,
                'cuti_enabled' => (bool) $preferensi->cuti_enabled,
                'sppd_enabled' => (bool) $preferensi->sppd_enabled,
                'spj_enabled' => (bool) $preferensi->spj_enabled,
                'surat_enabled' => (bool) $preferensi->surat_enabled,
            ] : [
                'internal_enabled' => true,
                'email_enabled' => false,
                'whatsapp_enabled' => false,
                'agenda_enabled' => true,
                'cuti_enabled' => true,
                'sppd_enabled' => true,
                'spj_enabled' => true,
                'surat_enabled' => true,
            ],
        ];
    }
}
