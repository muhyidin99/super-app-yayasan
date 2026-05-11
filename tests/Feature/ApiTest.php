<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_login_returns_token(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'admin@yayasan.test',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role']]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'admin@yayasan.test',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
    }

    public function test_authenticated_user_can_access_dashboard(): void
    {
        $user = User::where('email', 'admin@yayasan.test')->first();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withToken($token)->getJson('/api/dashboard');

        $response->assertStatus(200)
            ->assertJsonStructure(['ringkasan', 'akademik', 'keuangan', 'operasional', 'tahun_ajaran_aktif']);
    }

    public function test_unauthenticated_request_gets_401(): void
    {
        $response = $this->getJson('/api/dashboard');
        $response->assertStatus(401);
    }

    public function test_list_all_endpoints(): void
    {
        $user = User::where('email', 'admin@yayasan.test')->first();
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)->getJson('/api/siswa')->assertStatus(200);
        $this->withToken($token)->getJson('/api/master/guru')->assertStatus(200);
        $this->withToken($token)->getJson('/api/master/kelas')->assertStatus(200);
        $this->withToken($token)->getJson('/api/master/jurusan')->assertStatus(200);
        $this->withToken($token)->getJson('/api/master/mapel')->assertStatus(200);
        $this->withToken($token)->getJson('/api/master/tahun-ajaran')->assertStatus(200);
        $this->withToken($token)->getJson('/api/roles')->assertStatus(200);
        $this->withToken($token)->getJson('/api/permissions')->assertStatus(200);
    }

    public function test_presensi_status_validation(): void
    {
        $user = User::where('email', 'admin@yayasan.test')->first();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withToken($token)->postJson('/api/presensi', [
            'siswa_id' => 999,
            'kelas_id' => 1,
            'tahun_ajaran_id' => 1,
            'tanggal' => '2025-01-01',
            'status' => 'X',
        ]);

        $response->assertStatus(422);
    }
}
