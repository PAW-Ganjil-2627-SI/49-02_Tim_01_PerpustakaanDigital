<?php

namespace App\Http\Controllers\Api;

use App\Models\Buku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Internal REST API controller for Buku resource.
 */
class BukuApiController extends BaseApiController
{
    /**
     * Return all Buku records with optional search (?q=) and kategori filter (?kategori=).
     */
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $items = Buku::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('id_buku')
            ->get();

        return $this->okResponse($items, 'Daftar data buku berhasil diambil.', 200, [
            'total' => $items->count(),
        ]);
    }

    /**
     * Return a single Buku record by id_buku.
     */
    public function show(string $id): JsonResponse
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFoundResponse('Data buku tidak ditemukan.');
        }

        return $this->okResponse($buku, 'Detail data buku berhasil diambil.');
    }

    /**
     * Create a new Buku record.
     */
    public function store(Request $request): JsonResponse
    {
        $buku = Buku::create($this->validateBuku($request));

        return $this->okResponse($buku, 'Data buku berhasil ditambahkan.', 201);
    }

    /**
     * Update an existing Buku record via PUT or PATCH.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFoundResponse('Data buku tidak ditemukan.');
        }

        $buku->update($this->validateBuku($request));

        return $this->okResponse($buku->refresh(), 'Data buku berhasil diperbarui.');
    }

    /**
     * Delete a Buku record by id_buku.
     */
    public function destroy(string $id): JsonResponse
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFoundResponse('Data buku tidak ditemukan.');
        }

        $buku->delete();

        return $this->okResponse(null, 'Data buku berhasil dihapus.');
    }

    private function validateBuku(Request $request): array
    {
        return $this->validatePayload($request, [
            'judul' => ['required', 'string', 'max:150'],
            'isbn' => ['required', 'string', 'max:20'],
            'tahun_terbit' => ['required', 'integer'],
            'pengarang' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
        ]);
    }
}
