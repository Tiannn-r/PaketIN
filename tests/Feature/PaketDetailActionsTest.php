<?php

namespace Tests\Feature;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\RiwayatStatus;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PaketDetailActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_detail_paket_menampilkan_label_resi_timeline_dan_langkah_selanjutnya(): void
    {
        $admin = $this->buatUser('admin');
        $paket = $this->buatPaket('Diterima', 0, $admin->id);

        RiwayatStatus::create([
            'id_paket' => $paket->id,
            'status_dari' => null,
            'status_ke' => 'Diterima',
            'tipe_pelaku' => 'Admin',
            'id_pelaku' => $admin->id,
            'catatan' => 'Paket dicatat di loket',
        ]);

        $response = $this->actingAs($admin)->get(route('paket.show', $paket));

        $response->assertOk()
            ->assertSee($paket->no_resi)
            ->assertSee('border-dashed')
            ->assertSee('Langkah selanjutnya:')
            ->assertSee('Ke Transit')
            ->assertDontSee('Set Retur')
            ->assertSee('Lini masa riwayat status paket', false)
            ->assertSee('Paket dicatat di loket')
            ->assertDontSee('<th>Dari</th>', false)
            ->assertDontSee('<th>Ke</th>', false);
    }

    public function test_detail_paket_gagal_kirim_dua_kali_menampilkan_set_retur_dengan_konfirmasi_danger(): void
    {
        $admin = $this->buatUser('admin');
        $paket = $this->buatPaket('Gagal Kirim', 2, $admin->id);

        $response = $this->actingAs($admin)->get(route('paket.show', $paket));

        $response->assertOk()
            ->assertSee('Set Retur')
            ->assertSee('data-confirm-title="Tetapkan status Retur?"', false)
            ->assertSee('bg-danger-bg text-danger-text', false)
            ->assertDontSee('Tugaskan Kurir')
            ->assertDontSee('Ke Transit');
    }

    public function test_manager_tetap_baca_saja_pada_detail_paket(): void
    {
        $admin = $this->buatUser('admin');
        $manager = $this->buatUser('manager');
        $paket = $this->buatPaket('Diterima', 0, $admin->id);

        $this->actingAs($manager)
            ->get(route('paket.show', $paket))
            ->assertOk()
            ->assertSee('Langkah selanjutnya:')
            ->assertDontSee('data-open-package-modal', false);
    }

    public function test_halaman_kurir_memakai_dialog_konfirmasi_tanpa_confirm_bawaan_browser(): void
    {
        $admin = $this->buatUser('admin');
        $kurir = Kurir::create([
            'kode' => 'KUR-01',
            'nama' => 'Budi Kurir',
            'telepon' => '081234567890',
            'password' => Hash::make('rahasia123'),
            'gantipassword' => false,
            'status' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('kurir.index'));

        $response->assertOk()
            ->assertDontSee('confirm(', false)
            ->assertSee("Nonaktifkan kurir {$kurir->kode}?")
            ->assertSee("Reset password {$kurir->kode}?")
            ->assertSee('Reset password')
            ->assertSee('bg-danger-bg text-danger-text', false);
    }

    public function test_simpan_paket_dan_reset_password_kurir_memunculkan_toast_sukses(): void
    {
        $admin = $this->buatUser('admin');
        Tarif::create(['zona' => 1, 'nama_zona' => 'Bandung Raya', 'tarif_per_kg' => 10000]);

        $pelanggan = Pelanggan::create([
            'nama' => 'Toko Jaya',
            'telepon' => '081234567891',
            'alamat' => 'Jl. Braga No. 1',
            'kota' => 'Bandung',
        ]);

        $storeResponse = $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('paket.store'), [
                'id_pelanggan' => $pelanggan->id,
                'nama_penerima' => 'Siti Aminah',
                'telepon_penerima' => '081299988877',
                'alamat_penerima' => 'Jl. Asia Afrika No. 12',
                'kota_tujuan' => 'Bandung',
                'zona_manual' => 1,
                'berat' => 1.5,
                'layanan' => 'Reguler',
                'status_pembayaran' => false,
            ]);

        $storeResponse->assertOk()
            ->assertSee('data-ui-toast', false)
            ->assertSee('berhasil disimpan.');

        $kurir = Kurir::create([
            'kode' => 'KUR-02',
            'nama' => 'Andi Kurir',
            'telepon' => '081234567892',
            'password' => Hash::make('rahasia123'),
            'gantipassword' => false,
            'status' => true,
        ]);

        $resetResponse = $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('kurir.reset', $kurir));

        $resetResponse->assertOk()
            ->assertSee('data-ui-toast', false)
            ->assertSee("Password kurir {$kurir->kode} berhasil direset.")
            ->assertSee('Akun kurir siap dipakai. Catat password sementara ini.');
    }

    private function buatUser(string $role): User
    {
        return User::create([
            'nama' => ucfirst($role).' Test',
            'username' => $role.'_'.uniqid(),
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    private function buatPaket(string $status, int $jumlahGagal, int $adminId): Paket
    {
        $pelanggan = Pelanggan::create([
            'nama' => 'Pengirim Test',
            'telepon' => '081234500001',
            'alamat' => 'Jl. Pengirim No. 1',
            'kota' => 'Bandung',
        ]);

        return Paket::create([
            'no_resi' => 'PKE-'.date('ymd').'-'.rand(1000, 9999),
            'id_pelanggan' => $pelanggan->id,
            'dibuat_oleh' => $adminId,
            'nama_penerima' => 'Penerima Test',
            'telepon_penerima' => '081234500002',
            'alamat_penerima' => 'Jl. Penerima No. 2',
            'kota_tujuan' => 'Surabaya',
            'zona' => 3,
            'status_zona' => false,
            'berat_asli' => 2.0,
            'berat_bulat' => 2,
            'layanan' => 'Reguler',
            'tarif_per_kg' => 20000,
            'ongkir' => 40000,
            'status_pembayaran' => false,
            'nilai_cod' => 0,
            'biaya_cod' => 0,
            'status' => $status,
            'jumlah_gagal' => $jumlahGagal,
            'perlu_verifikasi' => false,
            'tanggal_masuk' => now()->toDateString(),
        ]);
    }
}
