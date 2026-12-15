<?php

namespace Tests\Feature;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\Pelanggan;
use App\Models\Setoran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_mengakses_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/manager/dashboard')->assertRedirect('/login');
    }

    public function test_akses_dashboard_dibatasi_berdasarkan_role(): void
    {
        $admin = $this->buatUser('admin', 'admin_test');
        $manager = $this->buatUser('manager', 'manager_test');

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/manager/dashboard')->assertForbidden();

        $this->actingAs($manager)->get('/manager/dashboard')->assertOk();
        $this->actingAs($manager)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_dashboard_menampilkan_angka_kosong_yang_ramah_saat_belum_ada_data(): void
    {
        $admin = $this->buatUser('admin', 'admin_empty');
        $manager = $this->buatUser('manager', 'manager_empty');

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('totalPaket', 0)
            ->assertViewHas('dalamPengiriman', 0)
            ->assertViewHas('totalPelanggan', 0)
            ->assertViewHas('kurirAktif', 0)
            ->assertSee('Belum ada paket')
            ->assertSee('Semua pengiriman terkendali')
            ->assertDontSee('>—<', false);

        $this->actingAs($manager)
            ->get('/manager/dashboard')
            ->assertOk()
            ->assertViewHas('totalPaket', 0)
            ->assertSee('Belum ada paket masuk 7 hari terakhir');
    }

    public function test_dashboard_admin_dan_manager_menampilkan_ringkasan_data_agregat_yang_akurat(): void
    {
        $admin = $this->buatUser('admin', 'admin_data');
        $manager = $this->buatUser('manager', 'manager_data');

        $pelanggan1 = Pelanggan::create([
            'nama' => 'Budi Santoso',
            'telepon' => '081234567890',
            'alamat' => 'Jl. Merdeka 1',
            'kota' => 'Bandung',
        ]);
        $pelanggan2 = Pelanggan::create([
            'nama' => 'Siti Aminah',
            'telepon' => '081234567891',
            'alamat' => 'Jl. Asia Afrika 2',
            'kota' => 'Cimahi',
        ]);

        $kurirAktif = Kurir::create([
            'kode' => 'KUR-01',
            'nama' => 'Agus',
            'telepon' => '081111111111',
            'password' => Hash::make('secret123'),
            'status' => true,
        ]);
        Kurir::create([
            'kode' => 'KUR-02',
            'nama' => 'Dodi',
            'telepon' => '081111111112',
            'password' => Hash::make('secret123'),
            'status' => false,
        ]);

        $hariIni = Carbon::now('Asia/Jakarta')->toDateString();
        $kemarin = Carbon::now('Asia/Jakarta')->subDay()->toDateString();

        // 1. Diterima (non-final -> dalam pengiriman, menunggu Transit)
        $this->buatPaket('PKE-261215-0001', $pelanggan1->id, null, 'Diterima', false, 0, $hariIni);
        // 2. Transit (non-final -> dalam pengiriman)
        $this->buatPaket('PKE-261215-0002', $pelanggan1->id, null, 'Transit', false, 0, $hariIni);
        // 3. Dikirim (non-final -> dalam pengiriman)
        $this->buatPaket('PKE-261215-0003', $pelanggan2->id, $kurirAktif->id, 'Dikirim', false, 0, $kemarin);
        // 4. Gagal Kirim (non-final -> dalam pengiriman, perlu perhatian)
        $this->buatPaket('PKE-261215-0004', $pelanggan2->id, $kurirAktif->id, 'Gagal Kirim', false, 0, $kemarin);
        // 5. Terkirim COD BELUM disetor (final)
        $this->buatPaket('PKE-261215-0005', $pelanggan1->id, $kurirAktif->id, 'Terkirim', true, 75000, $hariIni);
        // 6. Terkirim COD SUDAH disetor (final)
        $paketSudahSetor = $this->buatPaket('PKE-261215-0006', $pelanggan2->id, $kurirAktif->id, 'Terkirim', true, 50000, $hariIni);
        Setoran::create([
            'id_paket' => $paketSudahSetor->id,
            'jumlah' => 50000,
            'dicatat_oleh' => $admin->id,
            'disetor_pada' => now(),
        ]);
        // 7. Retur (final)
        $this->buatPaket('PKE-261215-0007', $pelanggan1->id, $kurirAktif->id, 'Retur', false, 0, $kemarin);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('totalPaket', 7)
            ->assertViewHas('dalamPengiriman', 4)
            ->assertViewHas('totalPelanggan', 2)
            ->assertViewHas('kurirAktif', 1)
            ->assertViewHas('paketMenungguTransit', 1)
            ->assertViewHas('paketGagalKirim', 1)
            ->assertViewHas('codBelumDisetor', 1)
            ->assertViewHas('codBelumDisetorNominal', 75000)
            ->assertSee('Rp75.000')
            ->assertSee('PKE-261215-0007')
            ->assertDontSee('PKE-261215-0001'); // hanya 5 paket terbaru (0007..0003)

        $this->actingAs($manager)
            ->get('/manager/dashboard')
            ->assertOk()
            ->assertViewHas('totalPaket', 7)
            ->assertViewHas('dalamPengiriman', 4)
            ->assertViewHas('grafikTujuhHari', fn ($grafik): bool => $grafik->count() === 7 && $grafik->sum('jumlah') === 7)
            ->assertSee('Paket masuk 7 hari terakhir');
    }

    public function test_pratinjau_csv_di_dashboard_admin_tetap_membawa_data_kpi(): void
    {
        $admin = $this->buatUser('admin', 'admin_csv');

        Pelanggan::create([
            'nama' => 'Pelanggan Eksisting',
            'telepon' => '081299988877',
            'alamat' => 'Jl. Braga 10',
            'kota' => 'Bandung',
        ]);

        $csvContent = "nama,telepon,alamat,kota\nRina Putri,081233344455,Jl. Dago 5,Bandung\n";
        $file = UploadedFile::fake()->createWithContent('pelanggan.csv', $csvContent);

        $this->actingAs($admin)
            ->post('/import-csv/pratinjau', ['file' => $file])
            ->assertOk()
            ->assertViewIs('admin.dashboard')
            ->assertViewHas('totalPelanggan', 1)
            ->assertViewHas('totalPaket', 0)
            ->assertViewHas('preview');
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
        ?int $idKurir,
        string $status,
        bool $statusPembayaran,
        int $nilaiCod,
        string $tanggalMasuk,
    ): Paket {
        return Paket::create([
            'no_resi' => $noResi,
            'id_pelanggan' => $idPelanggan,
            'id_kurir' => $idKurir,
            'nama_penerima' => 'Penerima '.$noResi,
            'telepon_penerima' => '08123450000',
            'alamat_penerima' => 'Jl. Contoh No. 1',
            'kota_tujuan' => 'Bandung',
            'zona' => 1,
            'status_zona' => false,
            'berat_asli' => 1.0,
            'berat_bulat' => 1,
            'layanan' => 'Reguler',
            'tarif_per_kg' => 10000,
            'ongkir' => 10000,
            'status_pembayaran' => $statusPembayaran,
            'nilai_cod' => $statusPembayaran ? $nilaiCod : null,
            'biaya_cod' => $statusPembayaran ? 2000 : 0,
            'status' => $status,
            'jumlah_gagal' => $status === 'Gagal Kirim' ? 1 : 0,
            'perlu_verifikasi' => false,
            'tanggal_masuk' => $tanggalMasuk,
        ]);
    }
}
