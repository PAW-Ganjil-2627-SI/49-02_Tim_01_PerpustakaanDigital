<?php

namespace App\Http\Controllers\Api;

use App\Models\Meja;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Internal REST API controller for Area / Meja resource.
 */
class MejaApiController extends BaseApiController
{
    /**
     * Return all Meja records with optional name search (?cari=).
     */
    public function index(Request $request): JsonResponse
    {
        $cari = trim((string) $request->query('cari', ''));

        $items = Meja::query()
            ->when($cari !== '', fn ($query) => $query->where('nama_meja', 'like', "%{$cari}%"))
            ->orderBy('lantai')
            ->orderBy('nama_meja')
            ->get();

        return $this->okResponse($items, 'Daftar data meja area berhasil diambil.', 200, [
            'total' => $items->count(),
        ]);
    }

    /**
     * Return a single Meja record by ID.
     */
    public function show(string $id): JsonResponse
    {
        $meja = Meja::find($id);
        if (! $meja) {
            return $this->notFoundResponse('Data meja tidak ditemukan.');
        }

        return $this->okResponse($meja, 'Detail data meja berhasil diambil.');
    }

    /**
     * Create a new Meja record.
     */
    public function store(Request $request): JsonResponse
    {
        $meja = Meja::create($this->validateMeja($request));

        return $this->okResponse($meja, 'Data meja berhasil ditambahkan.', 201);
    }

    /**
     * Update an existing Meja record via PUT or PATCH.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $meja = Meja::find($id);
        if (! $meja) {
            return $this->notFoundResponse('Data meja tidak ditemukan.');
        }

        $meja->update($this->validateMeja($request));

        return $this->okResponse($meja->refresh(), 'Data meja berhasil diperbarui.');
    }

    /**
     * Delete a Meja record by ID.
     */
    public function destroy(string $id): JsonResponse
    {
        $meja = Meja::find($id);
        if (! $meja) {
            return $this->notFoundResponse('Data meja tidak ditemukan.');
        }

        $meja->delete();

        return $this->okResponse(null, 'Data meja berhasil dihapus.');
    }

    private function validateMeja(Request $request): array
    {
        return $this->validatePayload($request, [
            'nama_meja' => ['required', 'string', 'max:50'],
            'lantai' => ['required', 'integer', 'between:1,5'],
            'wifi' => ['required', 'in:Ya,Tidak'],
            'stopkontak' => ['required', 'in:Ya,Tidak'],
            'status' => ['required', 'in:Tersedia,Digunakan'],
            'gambar' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
