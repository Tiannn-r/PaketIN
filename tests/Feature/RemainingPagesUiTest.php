<?php

namespace Tests\Feature;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RemainingPagesUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_laporan_tarif_karyawan_konsisten_tanpa_header_all_caps(): void
    {
        $admin = $this->buatUser('admin', 'admin_step8');
        $manager = $this->buatUser('manager', 'manager_step8');

        Tarif::create(['zona' => 1, 'nama_zona' => 'Bandung Raya', 'tarif_per_kg' => 10000]);

        $pelanggan = Pelanggan::create([
            'nama' => 'Toko Uji',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Braga No. 1',
            'kota' => 'Bandung',
        ]);

        $kurir = Kurir::create([
            'kode' => 'KUR-01',
            'nama' => 'Budi',
            'telepon' => '081211112222',
            'password' => Hash::make('rahasia123'),
            'status' => true,
        ]);

        Paket::create([
            'no_resi' => 'PKE-261215-0101',
            'id_pelanggan' => $pelanggan->id,
            'id_kurir' => $kurir->id,
            'dibuat_oleh' => $admin->id,
            'nama_penerima' => 'Dina',
            'telepon_penerima' => '081299988877',
            'alamat_penerima' => 'Jl. Dago No. 2',
            'kota_tujuan' => 'Bandung',
            'zona' => 1,
            'status_zona' => false,
            'berat_asli' => 1.0,
            'berat_bulat' => 1,
            'layanan' => 'Reguler',
            'tarif_per_kg' => 10000,
            'ongkir' => 10000,
            'status_pembayaran' => true,
            'nilai_cod' => 50000,
            'biaya_cod' => 2000,
            'status' => 'Terkirim',
            'jumlah_gagal' => 0,
            'perlu_verifikasi' => false,
            'tanggal_masuk' => now()->toDateString(),
        ]);

        $this->actingAs($manager)
            ->get(route('manager.laporan.index', [
                'tanggal_mulai' => now()->subDay()->toDateString(),
                'tanggal_selesai' => now()->addDay()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee('Ringkasan Pengiriman')
            ->assertSee('Jumlah paket')
            ->assertSee('Total pendapatan')
            ->assertSee('COD belum disetor')
            ->assertSee('data-submit-guard', false)
            ->assertDontSee('uppercase tracking-wider', false);

        $this->actingAs($manager)
            ->get(route('manager.tarif.index'))
            ->assertOk()
            ->assertSee('Nama zona')
            ->assertSee('Tarif per kg')
            ->assertSee('Simpan tarif')
            ->assertDontSee('uppercase tracking-wider', false);

        $this->actingAs($admin)
            ->get(route('tarif.lihat'))
            ->assertOk()
            ->assertSee('Bandung Raya')
            ->assertSee('Tarif per kg')
            ->assertDontSee('uppercase tracking-wider', false);

        $this->actingAs($admin)
            ->get(route('staf.index'))
            ->assertOk()
            ->assertSee('admin_step8')
            ->assertSee('manager_step8')
            ->assertDontSee('uppercase tracking-wider', false);
    }

    public function test_halaman_import_csv_untuk_manager_dan_admin_seragam_tanpa_ubah_logika(): void
    {
        $admin = $this->buatUser('admin', 'admin_csv8');
        $manager = $this->buatUser('manager', 'manager_csv8');

        $this->actingAs($admin)
            ->get(route('import.csv.index'))
            ->assertOk()
            ->assertSee('Jenis data yang didukung')
            ->assertSee('Lihat format kolom CSV')
            ->assertSee('Riwayat Paket')
            ->assertDontSee('uppercase tracking-wider', false);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Lihat format kolom CSV')
            ->assertSee('Jenis data yang didukung');

        $csvTarif = "zona,nama_zona,tarif_per_kg\n1,Bandung Raya,12000\n";
        $file = UploadedFile::fake()->createWithContent('tarif.csv', $csvTarif);

        $this->actingAs($manager)
            ->post(route('import.csv.preview'), ['file' => $file])
            ->assertOk()
            ->assertViewIs('import-csv.index')
            ->assertSee('Hasil pemeriksaan')
            ->assertSee('Siap diimpor')
            ->assertSee('Bandung Raya');
    }

    public function test_ganti_password_menampilkan_toggle_password_validasi_dan_toast(): void
    {
        $admin = $this->buatUser('admin', 'admin_pw8');

        $this->actingAs($admin)
            ->get(route('password.ganti'))
            ->assertOk()
            ->assertSee('data-password-toggle', false)
            ->assertSee('data-submit-guard', false)
            ->assertSee('Simpan password');

        $this->actingAs($admin)
            ->from(route('password.ganti'))
            ->post(route('password.ganti'), [
                'password_lama' => 'password-salah',
                'password_baru' => 'baru12345',
                'password_baru_confirmation' => 'baru12345',
            ])
            ->assertRedirect(route('password.ganti'))
            ->assertSessionHasErrors([
                'password_lama' => 'Password lama belum sesuai. Periksa kembali penulisan Anda.',
            ]);

        $this->actingAs($admin)
            ->followingRedirects()
            ->post(route('password.ganti'), [
                'password_lama' => 'password123',
                'password_baru' => 'baru12345',
                'password_baru_confirmation' => 'baru12345',
            ])
            ->assertOk()
            ->assertSee('data-ui-toast', false)
            ->assertSee('Password berhasil diganti.');
    }

    private function buatUser(string $role, string $username): User
    {
        return User::create([
            'nama' => ucfirst($role).' Uji',
            'username' => $username,
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }
}
