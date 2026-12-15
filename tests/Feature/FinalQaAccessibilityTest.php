<?php

namespace Tests\Feature;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FinalQaAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_operasional_dan_manager_menampilkan_empty_state_saat_data_kosong(): void
    {
        $admin = $this->buatUser('admin', 'admin_qa_empty');
        $manager = $this->buatUser('manager', 'manager_qa_empty');

        $this->actingAs($admin)
            ->get(route('paket.index'))
            ->assertOk()
            ->assertSee('Belum ada paket');

        $this->actingAs($admin)
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('Belum ada pelanggan');

        $this->actingAs($admin)
            ->get(route('kurir.index'))
            ->assertOk()
            ->assertSee('Belum ada kurir');

        $this->actingAs($admin)
            ->get(route('tarif.lihat'))
            ->assertOk()
            ->assertSee('Belum ada data tarif');

        $this->actingAs($manager)
            ->get(route('manager.tarif.index'))
            ->assertOk()
            ->assertSee('Belum ada data tarif');

        $this->actingAs($manager)
            ->get(route('manager.laporan.index'))
            ->assertOk()
            ->assertSee('Belum ada pendapatan pada periode ini')
            ->assertSee('Belum ada data kurir');
    }

    public function test_dataset_besar_dan_teks_panjang_tampil_rapi_dengan_paginasi(): void
    {
        $admin = $this->buatUser('admin', 'admin_qa_large');

        $namaPanjang = 'PT Logistik Nusantara Sejahtera Abadi Sentosa Cabang Bandung Timur Raya';
        $alamatPanjang = 'Jl. Raya Soekarno Hatta Komplek Pergudangan Industri Blok C-14 RT 005 RW 012 Kelurahan Mekarjaya Kecamatan Rancasari';

        $pelanggan = Pelanggan::create([
            'nama' => $namaPanjang,
            'telepon' => '081234567890',
            'alamat' => $alamatPanjang,
            'kota' => 'Bandung Selatan Raya',
        ]);

        for ($i = 1; $i <= 14; $i++) {
            Pelanggan::create([
                'nama' => 'Pelanggan Ke-'.$i,
                'telepon' => '081234500'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'alamat' => 'Jl. Pengujian No. '.$i,
                'kota' => 'Bandung',
            ]);
        }

        for ($i = 1; $i <= 12; $i++) {
            Kurir::create([
                'kode' => 'KUR-'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'nama' => 'Kurir Pengujian Panjang Sekali Nomor '.$i,
                'telepon' => '081345600'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'password' => Hash::make('rahasia123'),
                'status' => true,
            ]);
        }

        for ($i = 1; $i <= 13; $i++) {
            Paket::create([
                'no_resi' => 'PKE-261215-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'id_pelanggan' => $pelanggan->id,
                'dibuat_oleh' => $admin->id,
                'nama_penerima' => 'Penerima Nama Panjang Sekali Ke-'.$i,
                'telepon_penerima' => '081299900'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'alamat_penerima' => $alamatPanjang,
                'kota_tujuan' => 'Kota Administrasi Jakarta Selatan',
                'zona' => 2,
                'status_zona' => false,
                'berat_asli' => 2.5,
                'berat_bulat' => 3,
                'layanan' => 'Reguler',
                'tarif_per_kg' => 15000,
                'ongkir' => 45000,
                'status_pembayaran' => false,
                'nilai_cod' => 0,
                'biaya_cod' => 0,
                'status' => 'Diterima',
                'jumlah_gagal' => 0,
                'perlu_verifikasi' => false,
                'tanggal_masuk' => now()->toDateString(),
            ]);
        }

        $paketPage = $this->actingAs($admin)->get(route('paket.index'));
        $paketPage->assertOk()
            ->assertSee('Hal. 1 / 2')
            ->assertSee('Halaman berikutnya')
            ->assertSee($namaPanjang);

        $this->actingAs($admin)
            ->get(route('paket.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Hal. 2 / 2');

        $this->actingAs($admin)
            ->get(route('pelanggan.index'))
            ->assertOk()
            ->assertSee('Hal. 1 / 2')
            ->assertSee($namaPanjang);

        $this->actingAs($admin)
            ->get(route('kurir.index'))
            ->assertOk()
            ->assertSee('Hal. 1 / 2')
            ->assertSee('Kurir Pengujian Panjang Sekali');

        $paketPertama = Paket::firstOrFail();
        $this->actingAs($admin)
            ->get(route('paket.show', $paketPertama))
            ->assertOk()
            ->assertSee($alamatPanjang);
    }

    public function test_tidak_ada_skrip_atau_font_cdn_eksternal_di_halaman_utama(): void
    {
        $admin = $this->buatUser('admin', 'admin_qa_cdn');

        foreach ([route('login'), route('resi.index')] as $publicUrl) {
            $res = $this->get($publicUrl)->assertOk();
            $res->assertDontSee('fonts.googleapis.com', false)
                ->assertDontSee('cdn.jsdelivr.net', false)
                ->assertDontSee('unpkg.com', false)
                ->assertDontSee('bootstrapcdn.com', false);
        }

        foreach ([route('admin.dashboard'), route('paket.index'), route('kurir.index')] as $adminUrl) {
            $res = $this->actingAs($admin)->get($adminUrl)->assertOk();
            $res->assertDontSee('fonts.googleapis.com', false)
                ->assertDontSee('cdn.jsdelivr.net', false)
                ->assertDontSee('unpkg.com', false);
        }
    }

    private function buatUser(string $role, string $username): User
    {
        return User::create([
            'nama' => ucfirst($role).' QA',
            'username' => $username,
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }
}
