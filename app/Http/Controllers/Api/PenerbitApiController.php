<?php

namespace App\Http\Controllers\Api;

use App\Models\Penerbit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Internal REST API controller for Penerbit resource.
 */
class PenerbitApiController extends BaseApiController
{
    /**
     * Return all Penerbit records with optional search (?q=) and wilayah filter (?wilayah=).
     */
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));
        $wilayah = (string) $request->query('wilayah', '');

        $items = Penerbit::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_penerbit', 'like', "%{$search}%")
                        ->orWhere('nama_sales', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->when(in_array($wilayah, ['Nasional', 'Internasional'], true), function ($query) use ($wilayah) {
                $query->where('wilayah_asal', $wilayah);
            })
            ->orderBy('id')
            ->get();

        return $this->okResponse($items, 'Daftar data penerbit berhasil diambil.', 200, [
            'total' => $items->count(),
        ]);
    }

    /**
     * Return a single Penerbit record by ID.
     */
    public function show(string $id): JsonResponse
    {
        $penerbit = Penerbit::find($id);
        if (! $penerbit) {
            return $this->notFoundResponse('Data penerbit tidak ditemukan.');
        }

        return $this->okResponse($penerbit, 'Detail data penerbit berhasil diambil.');
    }

    /**
     * Create a new Penerbit record.
     */
    public function store(Request $request): JsonResponse
    {
        $penerbit = Penerbit::create($this->validatePenerbit($request));

        return $this->okResponse($penerbit, 'Data penerbit berhasil ditambahkan.', 201);
    }

    /**
     * Update an existing Penerbit record via PUT or PATCH.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $penerbit = Penerbit::find($id);
        if (! $penerbit) {
            return $this->notFoundResponse('Data penerbit tidak ditemukan.');
        }

        $penerbit->update($this->validatePenerbit($request));

        return $this->okResponse($penerbit->refresh(), 'Data penerbit berhasil diperbarui.');
    }

    /**
     * Delete a Penerbit record by ID.
     */
    public function destroy(string $id): JsonResponse
    {
        $penerbit = Penerbit::find($id);
        if (! $penerbit) {
            return $this->notFoundResponse('Data penerbit tidak ditemukan.');
        }

        $penerbit->delete();

        return $this->okResponse(null, 'Data penerbit berhasil dihapus.');
    }

    private function validatePenerbit(Request $request): array
    {
        return $this->validatePayload($request, [
            'nama_penerbit' => ['required', 'string', 'max:150'],
            'nama_sales' => ['required', 'string', 'max:100'],
            'kontak_sales' => ['required', 'regex:/^[0-9+\-\s]+$/', 'max:50'],
            'alamat' => ['required', 'string'],
            'wilayah_asal' => ['required', 'in:Nasional,Internasional'],
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'kontak_sales.regex' => 'Kontak sales hanya boleh berisi angka, spasi, + atau -.',
            'wilayah_asal.in' => 'Wilayah asal harus Nasional atau Internasional.',
        ], [
            'nama_penerbit' => 'Nama penerbit',
            'nama_sales' => 'Nama sales',
            'kontak_sales' => 'Kontak sales',
            'alamat' => 'Alamat',
            'wilayah_asal' => 'Wilayah asal',
        ]);
    }
}
