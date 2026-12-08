<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Fasilitas;
use App\Models\Meja;
use App\Models\Member;
use App\Models\Penerbit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternalApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ringkasan_endpoint_returns_counts_for_all_five_modules(): void
    {
        $response = $this->getJson('/api/ringkasan');

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'message',
                'data' => ['penerbit', 'fasilitas', 'meja', 'buku', 'members'],
            ]);
    }

    public function test_penerbit_api_crud_validation_not_found_and_filters(): void
    {
        $this->postJson('/api/penerbit', [])->assertStatus(422);
        $this->getJson('/api/penerbit/999999')->assertStatus(404)->assertJsonPath('status', 'error');

        $create = $this->postJson('/api/penerbit', [
            'nama_penerbit' => 'Penerbit API Test',
            'nama_sales' => 'Budi',
            'kontak_sales' => '081234567890',
            'alamat' => 'Bandung',
            'wilayah_asal' => 'Nasional',
        ]);

        $create->assertStatus(201)->assertJsonPath('data.nama_penerbit', 'Penerbit API Test');
        $id = $create->json('data.id');
        $this->assertDatabaseHas('penerbit', ['id' => $id, 'nama_penerbit' => 'Penerbit API Test']);

        $this->getJson('/api/penerbit')->assertStatus(200)->assertJsonPath('status', 'success');
        $this->getJson('/api/penerbit?wilayah=Nasional')->assertStatus(200)->assertJsonFragment(['id' => $id]);
        $this->getJson("/api/penerbit/{$id}")->assertStatus(200)->assertJsonPath('data.id', $id);

        $this->putJson("/api/penerbit/{$id}", [
            'nama_penerbit' => 'Penerbit API Updated',
            'nama_sales' => 'Ani',
            'kontak_sales' => '089876543210',
            'alamat' => 'Jakarta',
            'wilayah_asal' => 'Internasional',
        ])->assertStatus(200)->assertJsonPath('data.wilayah_asal', 'Internasional');

        $this->patchJson("/api/penerbit/{$id}", [
            'nama_sales' => 'Siti Patch',
        ])->assertStatus(200)->assertJsonPath('data.nama_sales', 'Siti Patch');

        $this->deleteJson("/api/penerbit/{$id}")->assertStatus(200)->assertJsonPath('status', 'success');
        $this->assertDatabaseMissing('penerbit', ['id' => $id]);
    }

    public function test_fasilitas_api_crud_validation_and_not_found(): void
    {
        $this->postJson('/api/fasilitas', [])->assertStatus(422);
        $this->getJson('/api/fasilitas/999999')->assertStatus(404)->assertJsonPath('status', 'error');

        $create = $this->postJson('/api/fasilitas', [
            'nama_fasilitas' => 'Proyektor',
            'keterangan' => 'Tersedia',
        ]);

        $create->assertStatus(201)->assertJsonPath('data.nama_fasilitas', 'Proyektor');
        $id = $create->json('data.id');
        $this->assertDatabaseHas('fasilitas', ['id' => $id, 'nama_fasilitas' => 'Proyektor']);

        $this->getJson('/api/fasilitas')->assertStatus(200)->assertJsonFragment(['id' => $id]);
        $this->getJson("/api/fasilitas/{$id}")->assertStatus(200)->assertJsonPath('data.id', $id);

        $this->putJson("/api/fasilitas/{$id}", [
            'nama_fasilitas' => 'Proyektor HD',
            'keterangan' => 'Tidak Tersedia',
        ])->assertStatus(200)->assertJsonPath('data.keterangan', 'Tidak Tersedia');

        $this->patchJson("/api/fasilitas/{$id}", [
            'keterangan' => 'Tersedia',
        ])->assertStatus(200)->assertJsonPath('data.keterangan', 'Tersedia');

        $this->deleteJson("/api/fasilitas/{$id}")->assertStatus(200);
        $this->assertDatabaseMissing('fasilitas', ['id' => $id]);
    }

    public function test_area_meja_api_crud_validation_not_found_and_search(): void
    {
        $this->postJson('/api/area', [])->assertStatus(422);
        $this->getJson('/api/area/999999')->assertStatus(404)->assertJsonPath('status', 'error');

        $create = $this->postJson('/api/area', [
            'nama_meja' => 'Meja API 99',
            'lantai' => 2,
            'wifi' => 'Ya',
            'stopkontak' => 'Ya',
            'status' => 'Tersedia',
        ]);

        $create->assertStatus(201)->assertJsonPath('data.nama_meja', 'Meja API 99');
        $id = $create->json('data.id');
        $this->assertDatabaseHas('meja', ['id' => $id, 'nama_meja' => 'Meja API 99']);

        $this->getJson('/api/area')->assertStatus(200);
        $this->getJson('/api/area?cari=API%2099')->assertStatus(200)->assertJsonFragment(['id' => $id]);
        $this->getJson("/api/area/{$id}")->assertStatus(200)->assertJsonPath('data.id', $id);

        $this->putJson("/api/area/{$id}", [
            'nama_meja' => 'Meja API 100',
            'lantai' => 3,
            'wifi' => 'Tidak',
            'stopkontak' => 'Ya',
            'status' => 'Digunakan',
        ])->assertStatus(200)->assertJsonPath('data.status', 'Digunakan');

        $this->patchJson("/api/area/{$id}", [
            'status' => 'Tersedia',
        ])->assertStatus(200)->assertJsonPath('data.status', 'Tersedia');

        $this->deleteJson("/api/area/{$id}")->assertStatus(200);
        $this->assertDatabaseMissing('meja', ['id' => $id]);
    }

    public function test_buku_api_crud_validation_not_found_and_filters(): void
    {
        $this->postJson('/api/buku', [])->assertStatus(422);
        $this->getJson('/api/buku/999999')->assertStatus(404)->assertJsonPath('status', 'error');

        $create = $this->postJson('/api/buku', [
            'judul' => 'REST API Laravel',
            'isbn' => '978-602-001',
            'tahun_terbit' => 2026,
            'pengarang' => 'Tim PAW',
            'kategori' => 'Teknologi',
        ]);

        $create->assertStatus(201)->assertJsonPath('data.judul', 'REST API Laravel');
        $id = $create->json('data.id_buku');
        $this->assertDatabaseHas('buku', ['id_buku' => $id, 'judul' => 'REST API Laravel']);

        $this->getJson('/api/buku')->assertStatus(200);
        $this->getJson('/api/buku?kategori=Teknologi')->assertStatus(200)->assertJsonFragment(['id_buku' => $id]);
        $this->getJson("/api/buku/{$id}")->assertStatus(200)->assertJsonPath('data.id_buku', $id);

        $this->putJson("/api/buku/{$id}", [
            'judul' => 'REST API Laravel Edisi 2',
            'isbn' => '978-602-002',
            'tahun_terbit' => 2027,
            'pengarang' => 'Tim PAW',
            'kategori' => 'Pendidikan',
        ])->assertStatus(200)->assertJsonPath('data.kategori', 'Pendidikan');

        $this->patchJson("/api/buku/{$id}", [
            'tahun_terbit' => 2028,
        ])->assertStatus(200)->assertJsonPath('data.tahun_terbit', 2028);

        $this->deleteJson("/api/buku/{$id}")->assertStatus(200);
        $this->assertDatabaseMissing('buku', ['id_buku' => $id]);
    }

    public function test_members_api_crud_validation_and_not_found(): void
    {
        $this->postJson('/api/members', [])->assertStatus(422);
        $this->getJson('/api/members/999999')->assertStatus(404)->assertJsonPath('status', 'error');

        $create = $this->postJson('/api/members', [
            'nomor_kartu' => 'LIB-API-001',
            'nama' => 'Siti API',
            'email' => 'siti.api@kampus.ac.id',
            'no_hp' => '08123456789',
            'tipe_keanggotaan' => 'Mahasiswa',
            'alamat' => 'Bandung',
        ]);

        $create->assertStatus(201)->assertJsonPath('data.nomor_kartu', 'LIB-API-001');
        $id = $create->json('data.id');
        $this->assertDatabaseHas('members', ['id' => $id, 'nomor_kartu' => 'LIB-API-001']);

        $this->getJson('/api/members')->assertStatus(200)->assertJsonFragment(['id' => $id]);
        $this->getJson("/api/members/{$id}")->assertStatus(200)->assertJsonPath('data.id', $id);

        // Ensure PUT with same unique nomor_kartu & email ignores self cleanly
        $this->putJson("/api/members/{$id}", [
            'nomor_kartu' => 'LIB-API-001',
            'nama' => 'Siti API Updated',
            'email' => 'siti.api@kampus.ac.id',
            'no_hp' => '08199999999',
            'tipe_keanggotaan' => 'Dosen',
            'alamat' => 'Jakarta',
        ])->assertStatus(200)->assertJsonPath('data.tipe_keanggotaan', 'Dosen');

        $this->patchJson("/api/members/{$id}", [
            'nama' => 'Siti Patch',
        ])->assertStatus(200)->assertJsonPath('data.nama', 'Siti Patch');

        $this->deleteJson("/api/members/{$id}")->assertStatus(200);
        $this->assertDatabaseMissing('members', ['id' => $id]);
    }
}
