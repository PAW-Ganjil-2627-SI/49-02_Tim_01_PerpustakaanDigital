<?php

namespace App\Http\Controllers\Api;

use App\Models\Fasilitas;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Internal REST API controller for Fasilitas resource.
 */
class FasilitasApiController extends BaseApiController
{
    /**
     * Return all Fasilitas records ordered by ID.
     */
    public function index(): JsonResponse
    {
        $items = Fasilitas::orderBy('id')->get();

        return $this->okResponse($items, 'Daftar data fasilitas berhasil diambil.', 200, [
            'total' => $items->count(),
        ]);
    }

    /**
     * Return a single Fasilitas record by ID.
     */
    public function show(string $id): JsonResponse
    {
        $fasilitas = Fasilitas::find($id);
        if (! $fasilitas) {
            return $this->notFoundResponse('Data fasilitas tidak ditemukan.');
        }

        return $this->okResponse($fasilitas, 'Detail data fasilitas berhasil diambil.');
    }

    /**
     * Create a new Fasilitas record.
     */
    public function store(Request $request): JsonResponse
    {
        $fasilitas = Fasilitas::create($this->validateFasilitas($request));

        return $this->okResponse($fasilitas, 'Data fasilitas berhasil ditambahkan.', 201);
    }

    /**
     * Update an existing Fasilitas record via PUT or PATCH.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $fasilitas = Fasilitas::find($id);
        if (! $fasilitas) {
            return $this->notFoundResponse('Data fasilitas tidak ditemukan.');
        }

        $fasilitas->update($this->validateFasilitas($request));

        return $this->okResponse($fasilitas->refresh(), 'Data fasilitas berhasil diperbarui.');
    }

    /**
     * Delete a Fasilitas record by ID.
     */
    public function destroy(string $id): JsonResponse
    {
        $fasilitas = Fasilitas::find($id);
        if (! $fasilitas) {
            return $this->notFoundResponse('Data fasilitas tidak ditemukan.');
        }

        $fasilitas->delete();

        return $this->okResponse(null, 'Data fasilitas berhasil dihapus.');
    }

    private function validateFasilitas(Request $request): array
    {
        return $this->validatePayload($request, [
            'nama_fasilitas' => ['required', 'string', 'max:100'],
            'keterangan' => ['required', 'in:Tersedia,Tidak Tersedia'],
        ]);
    }
}
