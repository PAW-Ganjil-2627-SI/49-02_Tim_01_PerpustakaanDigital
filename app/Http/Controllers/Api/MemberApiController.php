<?php

namespace App\Http\Controllers\Api;

use App\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Internal REST API controller for Member resource.
 */
class MemberApiController extends BaseApiController
{
    /**
     * Return all Member records ordered by newest first.
     */
    public function index(): JsonResponse
    {
        $items = Member::latest()->get();

        return $this->okResponse($items, 'Daftar data anggota berhasil diambil.', 200, [
            'total' => $items->count(),
        ]);
    }

    /**
     * Return a single Member record by ID.
     */
    public function show(string $id): JsonResponse
    {
        $member = Member::find($id);
        if (! $member) {
            return $this->notFoundResponse('Data anggota tidak ditemukan.');
        }

        return $this->okResponse($member, 'Detail data anggota berhasil diambil.');
    }

    /**
     * Create a new Member record.
     */
    public function store(Request $request): JsonResponse
    {
        $member = Member::create($this->validateMember($request));

        return $this->okResponse($member, 'Data anggota berhasil ditambahkan.', 201);
    }

    /**
     * Update an existing Member record via PUT or PATCH.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $member = Member::find($id);
        if (! $member) {
            return $this->notFoundResponse('Data anggota tidak ditemukan.');
        }

        $member->update($this->validateMember($request, $member->id));

        return $this->okResponse($member->refresh(), 'Data anggota berhasil diperbarui.');
    }

    /**
     * Delete a Member record by ID.
     */
    public function destroy(string $id): JsonResponse
    {
        $member = Member::find($id);
        if (! $member) {
            return $this->notFoundResponse('Data anggota tidak ditemukan.');
        }

        $member->delete();

        return $this->okResponse(null, 'Data anggota berhasil dihapus.');
    }

    private function validateMember(Request $request, ?int $memberId = null): array
    {
        return $this->validatePayload($request, [
            'nomor_kartu' => ['required', 'string', Rule::unique('members', 'nomor_kartu')->ignore($memberId)],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('members', 'email')->ignore($memberId)],
            'no_hp' => ['required', 'string', 'max:50'],
            'tipe_keanggotaan' => ['required', 'in:Mahasiswa,Dosen,Umum'],
            'alamat' => ['required', 'string'],
        ]);
    }
}
