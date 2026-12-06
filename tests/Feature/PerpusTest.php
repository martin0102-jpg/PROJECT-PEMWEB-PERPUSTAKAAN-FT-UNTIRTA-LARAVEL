<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kunjungan;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use App\Services\PeringkatService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpusTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function mahasiswa(): User
    {
        return User::factory()->create();
    }

    private function peminjamanDisetujui(User $mhs, Buku $buku, int $jatuhTempoHariLalu = 0): Peminjaman
    {
        return Peminjaman::create([
            'user_id' => $mhs->id, 'buku_id' => $buku->id, 'tanggal_pinjam' => today()->subDays(10),
            'tanggal_jatuh_tempo' => today()->subDays($jatuhTempoHariLalu), 'status' => 'approved',
        ]);
    }

    public function test_halaman_depan_bisa_dibuka_tamu(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/mahasiswa')->assertRedirect(route('login'));
    }

    public function test_registrasi_membuat_mahasiswa_dan_role_tidak_bisa_diubah_dari_form(): void
    {
        $this->post('/daftar', ['nim' => '3337229999', 'nama' => 'Budi', 'password' => 'rahasia1', 'password_confirmation' => 'rahasia1', 'role' => 'admin'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', ['username' => '3337229999', 'role' => 'mahasiswa']);
    }

    public function test_nim_ganda_dan_password_pendek_ditolak(): void
    {
        $this->mahasiswa()->update(['username' => '3337220001']);

        $this->post('/daftar', ['nim' => '3337220001', 'nama' => 'X', 'password' => '123', 'password_confirmation' => '123'])
            ->assertSessionHasErrors(['nim', 'password']);
    }

    public function test_login_gagal_menampilkan_pesan_dan_login_berhasil_ke_dashboard(): void
    {
        $this->post('/masuk', ['username' => 'tidak-ada', 'password' => 'salah'])->assertSessionHasErrors('username');

        $mhs = $this->mahasiswa();
        $this->post('/masuk', ['username' => $mhs->username, 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($mhs);
    }

    public function test_role_dibatasi(): void
    {
        $this->actingAs($this->mahasiswa())->get(route('admin.dashboard'))->assertRedirect(route('mahasiswa.dashboard'));
        $this->actingAs($this->admin())->get(route('mahasiswa.dashboard'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_stok_baru_berkurang_saat_disetujui_dan_jatuh_tempo_terisi(): void
    {
        $mhs = $this->mahasiswa();
        $buku = Buku::factory()->create(['stok' => 3]);

        $this->actingAs($mhs)->post(route('mahasiswa.peminjaman.store'), ['buku_id' => $buku->id]);
        $this->assertSame(3, $buku->fresh()->stok, 'Stok belum boleh berkurang saat masih menunggu');

        $p = Peminjaman::firstOrFail();
        $this->actingAs($this->admin())->post(route('admin.peminjaman.setujui', $p));

        $this->assertSame(2, $buku->fresh()->stok);
        $this->assertSame('approved', $p->fresh()->status);
        $this->assertSame(today()->addDays(config('perpus.lama_pinjam_hari'))->toDateString(), $p->fresh()->tanggal_jatuh_tempo->toDateString());
    }

    public function test_peminjaman_disetujui_dua_kali_tidak_mengurangi_stok_dua_kali(): void
    {
        $mhs = $this->mahasiswa();
        $buku = Buku::factory()->create(['stok' => 3]);
        $p = Peminjaman::create(['user_id' => $mhs->id, 'buku_id' => $buku->id, 'tanggal_pinjam' => today(), 'status' => 'pending']);
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.peminjaman.setujui', $p));
        $this->actingAs($admin)->post(route('admin.peminjaman.setujui', $p));

        $this->assertSame(2, $buku->fresh()->stok);
    }

    public function test_hanya_satu_pengajuan_pending_dan_stok_habis_ditolak(): void
    {
        $mhs = $this->mahasiswa();
        $buku = Buku::factory()->create(['stok' => 2]);
        $habis = Buku::factory()->create(['stok' => 0]);

        $this->actingAs($mhs)->post(route('mahasiswa.peminjaman.store'), ['buku_id' => $buku->id]);
        $this->actingAs($mhs)->post(route('mahasiswa.peminjaman.store'), ['buku_id' => $buku->id])->assertSessionHas('error');
        $this->assertSame(1, Peminjaman::count());

        $lain = $this->mahasiswa();
        $this->actingAs($lain)->post(route('mahasiswa.peminjaman.store'), ['buku_id' => $habis->id])->assertSessionHas('error');
    }

    public function test_tidak_bisa_meminjam_saat_ada_buku_terlambat(): void
    {
        $mhs = $this->mahasiswa();
        $this->peminjamanDisetujui($mhs, Buku::factory()->create(), 1);

        $this->actingAs($mhs)->post(route('mahasiswa.peminjaman.store'), ['buku_id' => Buku::factory()->create()->id])
            ->assertSessionHas('error');
        $this->assertSame(1, Peminjaman::count());
    }

    public function test_denda_dihitung_lalu_dibekukan_dan_stok_bertambah(): void
    {
        $mhs = $this->mahasiswa();
        $buku = Buku::factory()->create(['stok' => 1]);
        $p = $this->peminjamanDisetujui($mhs, $buku, 3);
        $g = Pengembalian::create(['peminjaman_id' => $p->id, 'tanggal_kembali' => today(), 'status' => 'pending']);

        $this->actingAs($this->admin())->post(route('admin.pengembalian.setujui', $g));

        $g->refresh();
        $this->assertSame('approved', $g->status);
        $this->assertSame(3, $g->hari_terlambat);
        $this->assertSame(3 * config('perpus.denda_per_hari'), $g->denda);
        $this->assertSame(2, $buku->fresh()->stok);
    }

    public function test_pengembalian_ditolak_bisa_diajukan_ulang_dengan_baris_yang_sama(): void
    {
        $mhs = $this->mahasiswa();
        $p = $this->peminjamanDisetujui($mhs, Buku::factory()->create(), 0);
        Pengembalian::create(['peminjaman_id' => $p->id, 'tanggal_kembali' => today()->subDay(), 'status' => 'rejected']);

        $this->actingAs($mhs)->post(route('mahasiswa.pengembalian.store'), ['peminjaman_id' => $p->id])->assertSessionHas('sukses');

        $this->assertSame(1, Pengembalian::count());
        $this->assertSame('pending', Pengembalian::first()->status);
    }

    public function test_mahasiswa_tidak_bisa_mengembalikan_peminjaman_orang_lain(): void
    {
        $pemilik = $this->mahasiswa();
        $p = $this->peminjamanDisetujui($pemilik, Buku::factory()->create(), 0);

        $this->actingAs($this->mahasiswa())->post(route('mahasiswa.pengembalian.store'), ['peminjaman_id' => $p->id])->assertSessionHas('error');
        $this->assertSame(0, Pengembalian::count());
    }

    public function test_satu_kunjungan_per_hari(): void
    {
        $mhs = $this->mahasiswa();

        $this->actingAs($mhs)->post(route('mahasiswa.kunjungan.store'))->assertSessionHas('sukses');
        $this->actingAs($mhs)->post(route('mahasiswa.kunjungan.store'))->assertSessionHas('error');
        $this->assertSame(1, Kunjungan::count());
    }

    public function test_buku_yang_pernah_dipinjam_tidak_bisa_dihapus(): void
    {
        $buku = Buku::factory()->create();
        $this->peminjamanDisetujui($this->mahasiswa(), $buku, 0);

        $this->actingAs($this->admin())->delete(route('admin.buku.destroy', $buku))->assertSessionHas('error');
        $this->assertDatabaseHas('buku', ['id' => $buku->id]);

        $kosong = Buku::factory()->create();
        $this->actingAs($this->admin())->delete(route('admin.buku.destroy', $kosong));
        $this->assertDatabaseMissing('buku', ['id' => $kosong->id]);
    }

    public function test_reset_password_mewajibkan_ganti_lalu_ganti_password_berhasil(): void
    {
        $mhs = $this->mahasiswa();
        $this->actingAs($this->admin())->post(route('admin.mahasiswa.reset', $mhs))->assertSessionHas('penting');
        $this->assertTrue($mhs->fresh()->wajib_ganti_password);

        $this->actingAs($mhs->fresh())->get(route('mahasiswa.dashboard'))->assertRedirect(route('akun.edit'));

        // Password sementara tidak diketahui di tes, jadi ditetapkan manual lalu diganti lewat formulir
        $mhs->update(['password' => 'sementara1']);
        $this->actingAs($mhs->fresh())->put(route('akun.password'), ['password_lama' => 'sementara1', 'password' => 'barubaru1', 'password_confirmation' => 'barubaru1'])
            ->assertRedirect(route('dashboard'));

        $this->assertFalse($mhs->fresh()->wajib_ganti_password);
    }

    public function test_admin_tidak_bisa_direset_lewat_antarmuka(): void
    {
        $this->actingAs($this->admin())->post(route('admin.mahasiswa.reset', $this->admin()))->assertNotFound();
    }

    public function test_peringkat_hanya_menghitung_kunjungan_terverifikasi(): void
    {
        [$a, $b, $c] = [$this->mahasiswa(), $this->mahasiswa(), $this->mahasiswa()];
        $awal = today()->startOfMonth();

        foreach ([[$a, 0, 'verified'], [$a, 1, 'verified'], [$b, 0, 'verified'], [$c, 0, 'pending'], [$c, 1, 'rejected']] as [$u, $hari, $status]) {
            Kunjungan::create(['user_id' => $u->id, 'tanggal' => $awal->copy()->addDays($hari)->toDateString(), 'jam_submit' => '08:00:00', 'status' => $status]);
        }

        $hasil = app(PeringkatService::class)->daftar($awal->format('Y-m'));

        $this->assertCount(2, $hasil);
        $this->assertEquals($a->id, $hasil->first()->id);
        $this->assertSame(2, (int) $hasil->first()->jumlah);
    }
}
