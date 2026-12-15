<?php

namespace Tests\Feature;

use App\Models\Paket;
use App\Models\Tarif;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaketEstimasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_endpoint_estimasi_hanya_dapat_diakses_admin(): void
    {
        $manager = User::create([
            'nama' => 'Manager',
            'username' => 'manager_est',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

        $this->postJson('/paket/estimasi', [
            'kota_tujuan' => 'Bandung',
            'berat' => 1.5,
            'layanan' => 'Reguler',
        ])->assertUnauthorized();

        $this->actingAs($manager)
            ->postJson('/paket/estimasi', [
                'kota_tujuan' => 'Bandung',
                'berat' => 1.5,
                'layanan' => 'Reguler',
            ])->assertForbidden();
    }

    public function test_estimasi_ongkir_dan_cod_sama_dengan_perhitungan_tarif_kalkulator_tanpa_menyimpan_data(): void
    {
        $admin = $this->buatAdmin();
        Tarif::create(['zona' => 1, 'nama_zona' => 'Bandung Raya', 'tarif_per_kg' => 10000]);
        Tarif::create(['zona' => 2, 'nama_zona' => 'Jawa Barat lainnya', 'tarif_per_kg' => 15000]);

        config(['services.wilayah.url' => 'https://wilayah.test', 'services.wilayah.key' => 'test-key']);

        Http::fake([
            'https://wilayah.test/wilayah*' => Http::response(['zona' => 2], 200),
        ]);

        // Berat 1.2 kg -> bulatkan ke 2 kg; Express -> 15000 * 2 * 1.5 = 45000
        // COD 200000 -> 2% = 4000; Total loket = 49000
        $this->actingAs($admin)
            ->postJson('/paket/estimasi', [
                'kota_tujuan' => 'Garut',
                'berat' => 1.2,
                'layanan' => 'Express',
                'status_pembayaran' => true,
                'nilai_cod' => 200000,
            ])
            ->assertOk()
            ->assertJson([
                'perlu_zona_manual' => false,
                'zona' => 2,
                'nama_zona' => 'Jawa Barat lainnya',
                'status_zona_manual' => false,
                'berat_bulat' => 2,
                'tarif_per_kg' => 15000,
                'layanan' => 'Express',
                'ongkir' => 45000,
                'biaya_cod' => 4000,
                'total_loket' => 49000,
            ]);

        $this->assertSame(0, Paket::query()->count());
    }

    public function test_estimasi_mengarahkan_ke_zona_manual_saat_wilayah_tidak_merespons_dan_menghitung_saat_zona_manual_dipilih(): void
    {
        $admin = $this->buatAdmin();
        Tarif::create(['zona' => 3, 'nama_zona' => 'Luar Jawa Barat', 'tarif_per_kg' => 25000]);

        config(['services.wilayah.url' => 'https://wilayah.test', 'services.wilayah.key' => 'test-key']);

        Http::fake([
            'https://wilayah.test/wilayah*' => Http::response([], 500),
        ]);

        $this->actingAs($admin)
            ->postJson('/paket/estimasi', [
                'kota_tujuan' => 'Surabaya',
                'berat' => 0.4,
                'layanan' => 'Reguler',
            ])
            ->assertOk()
            ->assertJson([
                'perlu_zona_manual' => true,
            ]);

        // Setelah admin memilih zona_manual = 3 -> berat_bulat 1 kg, ongkir 25000
        $this->actingAs($admin)
            ->postJson('/paket/estimasi', [
                'kota_tujuan' => 'Surabaya',
                'berat' => 0.4,
                'layanan' => 'Reguler',
                'zona_manual' => 3,
            ])
            ->assertOk()
            ->assertJson([
                'perlu_zona_manual' => false,
                'zona' => 3,
                'nama_zona' => 'Luar Jawa Barat',
                'status_zona_manual' => true,
                'berat_bulat' => 1,
                'ongkir' => 25000,
                'biaya_cod' => 0,
                'total_loket' => 25000,
            ]);
    }

    public function test_estimasi_memvalidasi_berat_dan_layanan(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->postJson('/paket/estimasi', [
                'kota_tujuan' => 'Bandung',
                'berat' => 0,
                'layanan' => 'Kilat',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['berat', 'layanan']);
    }

    private function buatAdmin(): User
    {
        return User::create([
            'nama' => 'Admin',
            'username' => 'admin_est',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
