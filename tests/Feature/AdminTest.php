<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\Profile;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsAdmin(): User
    {
        config([
            'admin.email' => 'admin.bahasa@test.local',
            'admin.password' => 'rahasia-uji-123',
            'admin.name' => 'Staf Admin UPT',
        ]);

        $this->seed(AdminUserSeeder::class);

        $user = User::query()->where('email', 'admin.bahasa@test.local')->firstOrFail();
        $this->post(route('login.store'), [
            'email' => 'admin.bahasa@test.local',
            'password' => 'rahasia-uji-123',
        ])->assertRedirect(route('admin.dashboard'));

        return $user;
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.jadwal-tes.index'))->assertRedirect(route('login'));
    }

    public function test_admin_seeder_skips_when_credentials_are_empty(): void
    {
        config(['admin.email' => '', 'admin.password' => '']);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_can_view_all_admin_pages(): void
    {
        $this->loginAsAdmin();
        $this->seed();

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Admin');
        $this->get(route('admin.jadwal-tes.index'))->assertOk()->assertSee('Kelola Jadwal Tes');
        $this->get(route('admin.jadwal-tes.create'))->assertOk()->assertSee('Form Tambah Jadwal Tes Baru');
        $this->get(route('admin.jadwal-tes.edit', LanguageTest::firstOrFail()))->assertOk()->assertSee('Form Ubah Jadwal Tes');
        $this->get(route('admin.berita.index'))->assertOk()->assertSeeText('Berita & Pengumuman');
        $this->get(route('admin.berita.create'))->assertOk()->assertSee('Form Tambah Konten Baru');
        $this->get(route('admin.berita.edit', Post::firstOrFail()))->assertOk()->assertSee('Form Ubah Konten');
        $this->get(route('admin.program-studi.index'))->assertOk()->assertSee('Program Studi');
        $this->get(route('admin.program-studi.create'))->assertOk()->assertSee('Form Tambah Program Studi');
        $this->get(route('admin.program-studi.edit', StudyProgram::firstOrFail()))->assertOk()->assertSee('Form Ubah Program Studi');
        $this->get(route('admin.fasilitas.index'))->assertOk()->assertSee('Fasilitas');
        $this->get(route('admin.fasilitas.create'))->assertOk()->assertSee('Form Tambah Fasilitas');
        $this->get(route('admin.fasilitas.edit', Facility::firstOrFail()))->assertOk()->assertSee('Form Ubah Fasilitas');
        $this->get(route('admin.profil.edit'))->assertOk()->assertSee('Konten Teks Halaman Publik');
    }

    public function test_admin_can_manage_jadwal_tes_with_validation(): void
    {
        $this->loginAsAdmin();

        $payload = [
            'name' => 'TOEFL ITP Sesi 099',
            'type' => 'TOEFL ITP',
            'test_date' => '2027-03-10',
            'start_time' => '08:00',
            'end_time' => '11:30',
            'location' => 'Lab Bahasa Lt. 3',
            'fee' => 550000,
            'quota' => 40,
            'registered_count' => 12,
            'registration_deadline' => '2027-03-01',
            'status' => LanguageTest::STATUS_OPEN,
            'description' => 'Sesi ujian reguler.',
        ];

        $this->post(route('admin.jadwal-tes.store'), $payload)
            ->assertRedirect(route('admin.jadwal-tes.index'));
        $this->assertDatabaseHas('language_tests', ['name' => 'TOEFL ITP Sesi 099']);

        $test = LanguageTest::query()->where('name', 'TOEFL ITP Sesi 099')->firstOrFail();

        $this->put(route('admin.jadwal-tes.update', $test), [...$payload, 'registered_count' => 41])
            ->assertSessionHasErrors('registered_count');
        $this->put(route('admin.jadwal-tes.update', $test), [...$payload, 'status' => LanguageTest::STATUS_CLOSED])
            ->assertRedirect(route('admin.jadwal-tes.index'));
        $this->assertDatabaseHas('language_tests', ['id' => $test->id, 'status' => LanguageTest::STATUS_CLOSED]);

        $this->delete(route('admin.jadwal-tes.destroy', $test))
            ->assertRedirect(route('admin.jadwal-tes.index'));
        $this->assertDatabaseMissing('language_tests', ['id' => $test->id]);
    }

    public function test_admin_can_update_profil_and_logout(): void
    {
        $this->loginAsAdmin();
        $this->seed();

        $this->put(route('admin.profil.update'), [
            'hero_judul' => 'Judul Hero Baru',
            'hero_deskripsi' => Profile::value('hero_deskripsi'),
            'sambutan_nama' => Profile::value('sambutan_nama'),
            'sambutan_jabatan' => Profile::value('sambutan_jabatan'),
            'sambutan_pesan' => Profile::value('sambutan_pesan'),
            'visi' => Profile::value('visi'),
            'misi' => Profile::value('misi'),
        ])->assertRedirect(route('admin.profil.edit'));

        $this->assertSame('Judul Hero Baru', Profile::value('hero_judul'));

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
    }
}
