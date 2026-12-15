<?php

namespace Tests\Feature;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SearchListsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pencarian_dan_filter_status_paket_berjalan_di_server(): void
    {
        $admin = $this->buatUser('admin', 'admin_list');
        $pelanggan = Pelanggan::create([
            'nama' => 'Toko Nusantara',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Braga 1',
            'kota' => 'Bandung',
        ]);

        $this->buatPaket('PKE-261215-0101', $pelanggan->id, 'Rina Dewi', 'Bandung', 'Diterima');
        $this->buatPaket('PKE-261215-0102', $pelanggan->id, 'Andi Wijaya', 'Garut', 'Transit');
        $this->buatPaket('PKE-261215-0103', $pelanggan->id, 'Sari Lestari', 'Bekasi', 'Terkirim');

        // Cari berdasarkan nomor resi
        $this->actingAs($admin)
            ->get('/paket?q=0102')
            ->assertOk()
            ->assertSee('PKE-261215-0102')
            ->assertDontSee('PKE-261215-0101')
            ->assertDontSee('PKE-261215-0103');

        // Cari berdasarkan nama penerima
        $this->actingAs($admin)
            ->get('/paket?q=Sari')
            ->assertOk()
            ->assertSee('PKE-261215-0103')
            ->assertDontSee('PKE-261215-0101');

        // Filter status
        $this->actingAs($admin)
            ->get('/paket?status=Diterima')
            ->assertOk()
            ->assertSee('PKE-261215-0101')
            ->assertDontSee('PKE-261215-0102');

        // Kombinasi pencarian dan status yang tidak cocok -> state "Paket tidak ditemukan" + Reset filter
        $this->actingAs($admin)
            ->get('/paket?q=Sari&status=Diterima')
            ->assertOk()
            ->assertSee('Paket tidak ditemukan')
            ->assertSee('Reset filter');
    }

    public function test_pagination_server_paket_melampaui_batas_100_data(): void
    {
        $admin = $this->buatUser('admin', 'admin_page');
        $pelanggan = Pelanggan::create([
            'nama' => 'Toko Besar',
            'telepon' => '081234567899',
            'alamat' => 'Jl. Asia Afrika 2',
            'kota' => 'Bandung',
        ]);

        for ($i = 1; $i <= 105; $i++) {
            $kode = str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $this->buatPaket("PKE-261215-{$kode}", $pelanggan->id, "Penerima {$i}", 'Bandung', 'Transit');
        }

        // Halaman 11 menampilkan 5 item paling lama (0005..0001) karena urutan descending
        $this->actingAs($admin)
            ->get('/paket?page=11')
            ->assertOk()
            ->assertSee('PKE-261215-0001')
            ->assertSee('PKE-261215-0005')
            ->assertDontSee('PKE-261215-0105');
    }

    public function test_pencarian_dan_pagination_pelanggan_serta_kurir_dan_akses_baca_saja_manager(): void
    {
        $admin = $this->buatUser('admin', 'admin_pk');
        $manager = $this->buatUser('manager', 'manager_pk');

        for ($i = 1; $i <= 12; $i++) {
            Pelanggan::create([
                'nama' => sprintf('Pelanggan %02d', $i),
                'telepon' => '081200000'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'alamat' => 'Jl. Raya No. '.$i,
                'kota' => $i === 12 ? 'Tasikmalaya' : 'Bandung',
            ]);
        }

        for ($i = 1; $i <= 12; $i++) {
            Kurir::create([
                'kode' => sprintf('KUR-%02d', $i),
                'nama' => sprintf('Kurir %02d', $i),
                'telepon' => '081300000'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'password' => Hash::make('secret123'),
                'status' => $i !== 12,
            ]);
        }

        // Pelanggan halaman 2 & pencarian kota
        $this->actingAs($admin)
            ->get('/pelanggan?page=2')
            ->assertOk()
            ->assertSee('Pelanggan 11')
            ->assertSee('Pelanggan 12')
            ->assertDontSee('Pelanggan 01');

        $this->actingAs($admin)
            ->get('/pelanggan?q=Tasikmalaya')
            ->assertOk()
            ->assertSee('Pelanggan 12')
            ->assertDontSee('Pelanggan 01');

        // Kurir filter nonaktif & pencarian
        $this->actingAs($admin)
            ->get('/kurir?status=nonaktif')
            ->assertOk()
            ->assertSee('KUR-12')
            ->assertDontSee('KUR-01');

        $this->actingAs($admin)
            ->get('/kurir?q=KUR-05')
            ->assertOk()
            ->assertSee('Kurir 05')
            ->assertDontSee('Kurir 01');

        // Manager tetap read-only di daftar paket, pelanggan, dan kurir
        $this->actingAs($manager)
            ->get('/paket')
            ->assertOk()
            ->assertDontSee('Tambah Paket');

        $this->actingAs($manager)
            ->get('/pelanggan')
            ->assertOk()
            ->assertDontSee('Tambah Pelanggan')
            ->assertDontSee('data-open-customer-modal');

        $this->actingAs($manager)
            ->get('/kurir')
            ->assertOk()
            ->assertDontSee('data-open-courier-modal')
            ->assertDontSee('Nonaktifkan');
    }

    private function buatUser(string $role, string $username): User
    {
        return User::create([
            'nama' => ucfirst($role),
            'username' => $username,
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    private function buatPaket(
        string $noResi,
        int $idPelanggan,
        string $namaPenerima,
        string $kotaTujuan,
        string $status,
    ): Paket {
        return Paket::create([
            'no_resi' => $noResi,
            'id_pelanggan' => $idPelanggan,
            'nama_penerima' => $namaPenerima,
            'telepon_penerima' => '08123450000',
            'alamat_penerima' => 'Jl. Contoh No. 1',
            'kota_tujuan' => $kotaTujuan,
            'zona' => 1,
            'status_zona' => false,
            'berat_asli' => 1.0,
            'berat_bulat' => 1,
            'layanan' => 'Reguler',
            'tarif_per_kg' => 10000,
            'ongkir' => 10000,
            'status_pembayaran' => false,
            'nilai_cod' => null,
            'biaya_cod' => 0,
            'status' => $status,
            'jumlah_gagal' => 0,
            'perlu_verifikasi' => false,
            'tanggal_masuk' => '2026-12-15',
        ]);
    }
}
