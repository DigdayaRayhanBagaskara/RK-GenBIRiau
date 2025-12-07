<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed jabatan
        DB::table('jabatan')->insert([
            ['nama_jabatan' => 'Administrator','deskripsi' => 'Administrator','created_at' => now(),'updated_at' => now(),],
            ['nama_jabatan' => 'Pembina','deskripsi' => 'Membina dan mengawasi organisasi','created_at' => now(),'updated_at' => now(),],
            ['nama_jabatan' => 'Ketua','deskripsi' => 'Memimpin kegiatan dan organisasi','created_at' => now(),'updated_at' => now(),],
            ['nama_jabatan' => 'Sekretaris','deskripsi' => 'Mengelola administrasi dan surat-menyurat','created_at' => now(),'updated_at' => now(),],
            ['nama_jabatan' => 'Bendahara','deskripsi' => 'Mengelola keuangan organisasi','created_at' => now(),'updated_at' => now(),],
            ['nama_jabatan' => 'Anggota','deskripsi' => 'Pelaksana kegiatan dan partisipan aktif','created_at' => now(),'updated_at' => now(),],
        ]);

        // Seed divisi
        DB::table('divisi')->insert([
            ['nama_divisi' => 'Semua Divisi','deskripsi' => '-','created_at' => now(),'updated_at' => now(),],
            ['nama_divisi' => 'Pendidikan dan Kebudayaan','deskripsi' => 'Bertanggung jawab atas kegiatan pendidikan, pelatihan, dan pelestarian budaya.','created_at' => now(),'updated_at' => now(),],
            ['nama_divisi' => 'Kewirausahaan','deskripsi' => 'Mengelola program kewirausahaan dan pengembangan usaha anggota.','created_at' => now(),'updated_at' => now(),],
            ['nama_divisi' => 'Pengabdian Masyarakat','deskripsi' => 'Fokus pada kegiatan sosial dan pengabdian kepada masyarakat.','created_at' => now(),'updated_at' => now(),],
            ['nama_divisi' => 'Lingkungan Hidup','deskripsi' => 'Menginisiasi aksi pelestarian lingkungan dan kampanye hijau.','created_at' => now(),'updated_at' => now(),],
            ['nama_divisi' => 'Publikasi dan Sosialisasi','deskripsi' => 'Bertugas menyebarkan informasi dan mempublikasikan kegiatan organisasi.','created_at' => now(),'updated_at' => now(),],
        ]);


        // Seed komisariat
        DB::table('komisariat')->insert([
            ['nama_komisariat' => 'Semua Komisariat','lokasi' => '-','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Universitas Riau','lokasi' => 'Kampus Bina Widya KM. 12,5 Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28293','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Universitas Islam Negeri Sultan Syarif Kasim','lokasi' => 'Jl. HR. Soebrantas No.155, Tuah Madani, Kec. Tampan, Kota Pekanbaru, Riau 28293','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Universitas Lancang Kuning','lokasi' => 'Jl. Yos Sudarso KM. 8, Rumbai, Kota Pekanbaru, Riau 28265','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Universitas Muhammadiyah Riau','lokasi' => 'Jl. Tuanku Tambusai, Komplek Perguruan Muhammadiyah, Kota Pekanbaru, Riau 28291','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Politeknik Negeri Bengkalis','lokasi' => 'Jl. Bathin Alam, Desa Sungai Alam, Bengkalis, Riau 28711','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Sekolah Tinggi Teknologi Dumai','lokasi' => 'Jl. HR. Soebrantas No.110, Dumai Kota, Dumai, Riau 28826','created_at' => now(),'updated_at' => now(),],
            ['nama_komisariat' => 'Universitas Islam Riau','lokasi' => 'Jl. Kaharuddin Nasution No.113, Simpang Tiga, Kec. Bukit Raya, Kota Pekanbaru, Riau 28284','created_at' => now(),'updated_at' => now(),],
        ]);


        // Data admin
        DB::table('pengguna')->insert(
            [
                [
                    'nama' => 'Administrator Sistem',
                    'nim' => '2155201000',
                    'jenis_kelamin' => 'Laki-laki',
                    'no_telepon' => '081266239620',
                    'alamat' => 'Jl. Asparagas, Gg. Lestari',
                    'id_jabatan' => 1,
                    'id_divisi' => 1,
                    'id_komisariat' => 1,
                    'peran' => 'Administrator',
                    'password' => Hash::make('admin123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Teguh Ade Putra',
                    'nim' => '2155201001',
                    'jenis_kelamin' => 'Laki-laki',
                    'no_telepon' => '08116922593',
                    'alamat' => 'Jl. Karya 1',
                    'id_jabatan' => 2,
                    'id_divisi' => 1,
                    'id_komisariat' => 1,
                    'peran' => 'Pimpinan',
                    'password' => Hash::make('pimpinan123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Zahra Sri Febrianti',
                    'nim' => '2155201002',
                    'jenis_kelamin' => 'Perempuan',
                    'no_telepon' => '082386587428',
                    'alamat' => 'Jl. Suka Karya, Tarai Bangun',
                    'id_jabatan' => 4,
                    'id_divisi' => 1,
                    'id_komisariat' => 1,
                    'peran' => 'Pengelola',
                    'password' => Hash::make('pengelola123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Venny Putri Anggraini',
                    'nim' => '2155201003',
                    'jenis_kelamin' => 'Perempuan',
                    'no_telepon' => '081270571183',
                    'alamat' => 'Jl. Tegal Sari',
                    'id_jabatan' => 5,
                    'id_divisi' => 3,
                    'id_komisariat' => 4,
                    'peran' => 'Pengguna',
                    'password' => Hash::make('pengguna123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Anisah Febrianti',
                    'nim' => '2155201004',
                    'jenis_kelamin' => 'Perempuan',
                    'no_telepon' => '085263865695',
                    'alamat' => 'Jl. Umban Sari',
                    'id_jabatan' => 5,
                    'id_divisi' => 3,
                    'id_komisariat' => 4,
                    'peran' => 'Pengguna',
                    'password' => Hash::make('pengguna123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => 'Digdaya Rayhan Bagaskara',
                    'nim' => '2155201066',
                    'jenis_kelamin' => 'Laki-laki',
                    'no_telepon' => '081266239620',
                    'alamat' => 'Jl. Asparagas',
                    'id_jabatan' => 5,
                    'id_divisi' => 3,
                    'id_komisariat' => 4,
                    'peran' => 'Pengguna',
                    'password' => Hash::make('pengguna123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]
        );

        DB::table('kontribusi')->insert([
            ['nama_kontribusi' => 'Besar', 'deskripsi' => 'Offline', 'point_kontribusi' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama_kontribusi' => 'Sedang', 'deskripsi' => 'Online Dua Arah', 'point_kontribusi' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_kontribusi' => 'Kecil', 'deskripsi' => 'Online Satu Arah', 'point_kontribusi' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
    }
}
