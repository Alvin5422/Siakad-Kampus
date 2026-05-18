<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'recovery_email' => ['nullable', 'email', 'max:255'],
            'recovery_phone' => ['nullable', 'string', 'max:30'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:1024'],
            'two_factor_enabled' => ['nullable', 'boolean'],

            'mahasiswa.nama_panggilan' => ['nullable', 'string', 'max:100'],
            'mahasiswa.tempat_lahir' => ['nullable', 'string', 'max:100'],
            'mahasiswa.tanggal_lahir' => ['nullable', 'date'],
            'mahasiswa.jenis_kelamin' => ['nullable', 'string', 'max:30'],
            'mahasiswa.agama' => ['nullable', 'string', 'max:50'],
            'mahasiswa.email_kampus' => ['nullable', 'email', 'max:255'],
            'mahasiswa.dosen_wali_id' => ['nullable', 'exists:dosens,id'],
            'mahasiswa.profile_data' => ['nullable', 'array'],
            'mahasiswa.documents' => ['nullable', 'array'],
            'mahasiswa.documents.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],

            'dosen.gelar_depan' => ['nullable', 'string', 'max:50'],
            'dosen.gelar_belakang' => ['nullable', 'string', 'max:50'],
            'dosen.nama_tanpa_gelar' => ['nullable', 'string', 'max:255'],
            'dosen.tempat_lahir' => ['nullable', 'string', 'max:100'],
            'dosen.tanggal_lahir' => ['nullable', 'date'],
            'dosen.jenis_kelamin' => ['nullable', 'string', 'max:30'],
            'dosen.agama' => ['nullable', 'string', 'max:50'],
            'dosen.status_kepegawaian' => ['nullable', 'string', 'max:100'],
            'dosen.jabatan_akademik' => ['nullable', 'string', 'max:100'],
            'dosen.pangkat_golongan' => ['nullable', 'string', 'max:100'],
            'dosen.status_aktif' => ['nullable', 'string', 'max:50'],
            'dosen.profile_data' => ['nullable', 'array'],
            'dosen.documents' => ['nullable', 'array'],
            'dosen.documents.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],

            'staff.display_name' => ['nullable', 'string', 'max:255'],
            'staff.staff_code' => ['nullable', 'string', 'max:50'],
            'staff.tempat_lahir' => ['nullable', 'string', 'max:100'],
            'staff.tanggal_lahir' => ['nullable', 'date'],
            'staff.jenis_kelamin' => ['nullable', 'string', 'max:30'],
            'staff.agama' => ['nullable', 'string', 'max:50'],
            'staff.jabatan' => ['nullable', 'string', 'max:100'],
            'staff.unit_kerja' => ['nullable', 'string', 'max:100'],
            'staff.status_kepegawaian' => ['nullable', 'string', 'max:100'],
            'staff.contact_email' => ['nullable', 'email', 'max:255'],
            'staff.contact_phone' => ['nullable', 'string', 'max:30'],
            'staff.profile_data' => ['nullable', 'array'],
            'staff.documents' => ['nullable', 'array'],
            'staff.documents.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ];
    }
}
