<?php

namespace Tests\Feature;

use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndCekResiUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_menampilkan_copy_ramah_ilustrasi_svg_dan_toggle_password(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Selamat datang kembali. Masuk untuk mengelola pengiriman.')
            ->assertSee('data-password-toggle', false)
            ->assertSee('aria-label="Tampilkan password"', false)
            ->assertSee('Operasional harian PaketIN')
            ->assertSee('<svg', false);
    }

    public function test_login_gagal_dan_kosong_menampilkan_pesan_error_membantu(): void
    {
        $this->from(route('login'))
            ->post(route('login'), [])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'username' => 'Masukkan username akun Anda.',
                'password' => 'Masukkan password akun Anda.',
            ]);

        $this->from(route('login'))
            ->post(route('login'), [
                'username' => 'tidak_ada',
                'password' => 'salah_password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'username' => 'Username atau password belum sesuai. Periksa kembali penulisan akun Anda.',
            ]);
    }

    public function test_cek_resi_tidak_ditemukan_menampilkan_contoh_penulisan(): void
    {
        $this->from(route('resi.index'))
            ->post(route('resi.cek'), ['no_resi' => 'PKE-000000-9999'])
            ->assertRedirect(route('resi.index'))
            ->assertSessionHasErrors([
                'no_resi' => 'Nomor resi tidak ditemukan. Periksa penulisannya, contoh: PKE-261122-0001.',
            ]);
    }

    public function test_cek_resi_menampilkan_kalimat_status_timeline_footer_dan_menjaga_privasi_data(): void
    {
        $admin = User::create([
            'nama' => 'Admin Test',
            'username' => 'admin_resi_test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $pelanggan = Pelanggan::create([
            'nama' => 'Pengirim Rahasia',
            'telepon' => '081111111111',
            'alamat' => 'Jl. Pengirim Rahasia No. 9',
            'kota' => 'Bandung',
        ]);

        $paket = Paket::create([
            'no_resi' => 'PKE-261215-0001',
            'id_pelanggan' => $pelanggan->id,
            'dibuat_oleh' => $admin->id,
            'nama_penerima' => 'Nama Penerima Rahasia',
            'telepon_penerima' => '081234567890',
            'alamat_penerima' => 'Jl. Rahasia Penerima No. 77',
            'kota_tujuan' => 'Jakarta',
            'zona' => 2,
            'status_zona' => false,
            'berat_asli' => 1.5,
            'berat_bulat' => 2,
            'layanan' => 'Reguler',
            'tarif_per_kg' => 15000,
            'ongkir' => 30000,
            'status_pembayaran' => true,
            'nilai_cod' => 125000,
            'biaya_cod' => 2500,
            'status' => 'Dikirim',
            'jumlah_gagal' => 0,
            'perlu_verifikasi' => false,
            'tanggal_masuk' => now()->toDateString(),
        ]);

        RiwayatStatus::create([
            'id_paket' => $paket->id,
            'status_dari' => 'Transit',
            'status_ke' => 'Dikirim',
            'tipe_pelaku' => 'Admin',
            'id_pelaku' => $admin->id,
            'catatan' => 'Dibawa kurir menuju tujuan',
        ]);

        $response = $this->post(route('resi.cek'), ['no_resi' => 'pke-261215-0001']);

        $response->assertOk()
            ->assertSee('Lacak pengiriman Anda')
            ->assertSee('Login Staf')
            ->assertSee($paket->no_resi)
            ->assertSee('border-dashed')
            ->assertSee('Paket sedang dalam perjalanan bersama kurir menuju alamat penerima.')
            ->assertSee('Lini masa perjalanan paket', false)
            ->assertSee('Dibawa kurir menuju tujuan')
            ->assertSee('0812345')
            ->assertDontSee('<th>Dari</th>', false)
            ->assertDontSee('<th>Ke</th>', false)
            ->assertDontSee('Nama Penerima Rahasia')
            ->assertDontSee('Jl. Rahasia Penerima No. 77')
            ->assertDontSee('081234567890')
            ->assertDontSee('125.000');
    }
}
