<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Role;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Database\Seeder;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // Tahun Ajaran Aktif
        $ta = TahunAjaran::create([
            'nama' => '2025/2026',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);

        // Jurusan (untuk SMK)
        $rpl = Jurusan::create(['kode' => 'RPL', 'nama' => 'Rekayasa Perangkat Lunak']);
        $tkj = Jurusan::create(['kode' => 'TKJ', 'nama' => 'Teknik Komputer dan Jaringan']);

        // Kelas
        $kelasData = [
            ['nama' => 'VII-A', 'tingkat' => '7', 'jurusan_id' => null],
            ['nama' => 'VIII-A', 'tingkat' => '8', 'jurusan_id' => null],
            ['nama' => 'IX-A', 'tingkat' => '9', 'jurusan_id' => null],
            ['nama' => 'X-RPL-1', 'tingkat' => '10', 'jurusan_id' => $rpl->id],
            ['nama' => 'X-RPL-2', 'tingkat' => '10', 'jurusan_id' => $rpl->id],
            ['nama' => 'X-TKJ-1', 'tingkat' => '10', 'jurusan_id' => $tkj->id],
            ['nama' => 'XI-RPL-1', 'tingkat' => '11', 'jurusan_id' => $rpl->id],
            ['nama' => 'XI-TKJ-1', 'tingkat' => '11', 'jurusan_id' => $tkj->id],
            ['nama' => 'XII-RPL-1', 'tingkat' => '12', 'jurusan_id' => $rpl->id],
            ['nama' => 'XII-TKJ-1', 'tingkat' => '12', 'jurusan_id' => $tkj->id],
        ];

        foreach ($kelasData as $k) {
            Kelas::create(array_merge($k, ['tahun_ajaran_id' => $ta->id]));
        }

        // Mata Pelajaran
        $mapels = [
            ['kode' => 'IND', 'nama' => 'Bahasa Indonesia', 'kelompok' => 'A'],
            ['kode' => 'ING', 'nama' => 'Bahasa Inggris', 'kelompok' => 'A'],
            ['kode' => 'MTK', 'nama' => 'Matematika', 'kelompok' => 'A'],
            ['kode' => 'PAI', 'nama' => 'Pend Agama Islam', 'kelompok' => 'A'],
            ['kode' => 'PKN', 'nama' => 'Pend Pancasila', 'kelompok' => 'A'],
            ['kode' => 'IPA', 'nama' => 'Ilmu Pengetahuan Alam', 'kelompok' => 'B'],
            ['kode' => 'IPS', 'nama' => 'Ilmu Pengetahuan Sosial', 'kelompok' => 'B'],
            ['kode' => 'PBO', 'nama' => 'Pemrograman Berorientasi Objek', 'kelompok' => 'C'],
            ['kode' => 'BASDAT', 'nama' => 'Basis Data', 'kelompok' => 'C'],
            ['kode' => 'JARKOM', 'nama' => 'Jaringan Komputer', 'kelompok' => 'C'],
        ];

        foreach ($mapels as $m) {
            MataPelajaran::create($m);
        }

        // Pelanggaran
        $pelanggaran = [
            ['nama' => 'Terlambat', 'poin' => 5, 'kategori' => 'Ringan'],
            ['nama' => 'Tidak berseragam rapi', 'poin' => 5, 'kategori' => 'Ringan'],
            ['nama' => 'Membuang sampah sembarangan', 'poin' => 5, 'kategori' => 'Ringan'],
            ['nama' => 'Membolos', 'poin' => 25, 'kategori' => 'Sedang'],
            ['nama' => 'Merokok', 'poin' => 50, 'kategori' => 'Berat'],
            ['nama' => 'Berkelahi', 'poin' => 100, 'kategori' => 'Berat'],
        ];

        foreach ($pelanggaran as $p) {
            Pelanggaran::create($p);
        }

        // Prestasi
        $prestasi = [
            ['nama' => 'Juara 1 Kelas', 'poin' => 25, 'kategori' => 'Akademik', 'tingkat' => 'sekolah'],
            ['nama' => 'Juara 2 Kelas', 'poin' => 15, 'kategori' => 'Akademik', 'tingkat' => 'sekolah'],
            ['nama' => 'Juara 3 Kelas', 'poin' => 10, 'kategori' => 'Akademik', 'tingkat' => 'sekolah'],
            ['nama' => 'Juara Olimpiade Kab/Kota', 'poin' => 50, 'kategori' => 'Akademik', 'tingkat' => 'kabupaten'],
            ['nama' => 'Juara Olimpiade Provinsi', 'poin' => 75, 'kategori' => 'Akademik', 'tingkat' => 'provinsi'],
            ['nama' => 'Juara Olimpiade Nasional', 'poin' => 100, 'kategori' => 'Akademik', 'tingkat' => 'nasional'],
        ];

        foreach ($prestasi as $p) {
            Prestasi::create($p);
        }

        // Admin User
        $superadminRole = Role::where('name', 'superadmin')->first();

        User::create([
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@yayasan.test',
            'password' => bcrypt('admin123'),
            'role_id' => $superadminRole->id,
            'is_active' => true,
        ]);

        // Contoh Guru
        $guru = Guru::create([
            'nip' => '198501012010011001',
            'nama' => 'Dr. Ahmad Fauzi, S.Pd., M.Pd.',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1985-01-01',
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
            'no_telp' => '081234567890',
            'email' => 'ahmad.fauzi@yayasan.test',
            'pendidikan_terakhir' => 'S2',
            'bidang_studi' => 'Matematika',
        ]);

        // User untuk guru
        $guruRole = Role::where('name', 'guru')->first();
        $guruUser = User::create([
            'name' => $guru->nama,
            'username' => 'ahmad.fauzi',
            'email' => $guru->email,
            'password' => bcrypt('guru123'),
            'role_id' => $guruRole->id,
            'is_active' => true,
        ]);
        $guru->update(['user_id' => $guruUser->id]);
    }
}
