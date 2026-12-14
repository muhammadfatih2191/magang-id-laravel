<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\Internship;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Kategori Master
        $categories = ['IT & Software', 'Desain & Kreatif', 'Marketing & Bisnis', 'Data & AI', 'Keuangan & Akuntansi'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        // 2. Akun Admin
        User::create([
            'name' => 'Super Admin Magang.id',
            'email' => 'admin@magang.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 3. Akun Mahasiswa (Aulia Zahra)
        $student = User::create([
            'name' => 'Aulia Zahra',
            'email' => 'mahasiswa@magang.id',
            'password' => Hash::make('password'),
            'role' => 'candidate',
        ]);

        CandidateProfile::create([
            'user_id' => $student->id,
            'university' => 'Universitas Syiah Kuala',
            'major' => 'Teknik Informatika',
            'semester' => 6,
            'gpa' => '3.85',
            'portfolio_url' => 'https://github.com/auliazahra-dev',
        ]);

        // 4. Akun Perusahaan Utama (Terverifikasi)
        $hrUser = User::create([
            'name' => 'HRD Nusantara Digital',
            'email' => 'perusahaan@magang.id',
            'password' => Hash::make('password'),
            'role' => 'company',
        ]);

        $company1 = Company::create([
            'user_id' => $hrUser->id,
            'name' => 'PT Nusantara Digital Teknologi',
            'industry' => 'Software & SaaS',
            'city' => 'Jakarta',
            'npwp' => '01.234.567.8-011.000',
            'description' => 'Perusahaan pengembang solusi enterprise cloud dan aplikasi web berskala nasional.',
            'status' => 'verified',
        ]);

        // Perusahaan Mitra Lainnya
        $company2 = Company::create([
            'user_id' => User::create(['name' => 'HRD Kreasi', 'email' => 'hr@kreasi.id', 'password' => Hash::make('password'), 'role' => 'company'])->id,
            'name' => 'Kreasi Digital Studio',
            'industry' => 'UI/UX & Creative Agency',
            'city' => 'Bandung',
            'npwp' => '02.334.112.4-421.000',
            'description' => 'Studio desain produk digital yang membantu startup Asia Tenggara merancang pengalaman pengguna.',
            'status' => 'verified',
        ]);

        $company3 = Company::create([
            'user_id' => User::create(['name' => 'HRD Bank Digital', 'email' => 'hr@bankdigital.id', 'password' => Hash::make('password'), 'role' => 'company'])->id,
            'name' => 'Bank Digital Mandiri Sejahtera',
            'industry' => 'Fintech & Perbankan',
            'city' => 'Jakarta',
            'npwp' => '03.889.123.1-012.000',
            'description' => 'Layanan perbankan digital generasi baru dengan fokus inklusi keuangan anak muda.',
            'status' => 'verified',
        ]);

        // Perusahaan Menunggu Verifikasi Admin
        Company::create([
            'user_id' => User::create(['name' => 'HRD Inovasi', 'email' => 'hr@inovasi.id', 'password' => Hash::make('password'), 'role' => 'company'])->id,
            'name' => 'PT Inovasi Cerdas Nusantara',
            'industry' => 'Artificial Intelligence',
            'city' => 'Jakarta',
            'npwp' => '02.451.889.2-012.000',
            'description' => 'Startup kecerdasan buatan untuk otomasi bisnis.',
            'status' => 'pending',
        ]);

        // 5. Data Lowongan Magang
        $job1 = Internship::create([
            'company_id' => $company1->id,
            'title' => 'Laravel Backend Developer Intern',
            'category' => 'IT & Software',
            'city' => 'Jakarta',
            'work_type' => 'Hybrid',
            'is_paid' => true,
            'allowance' => 'Rp 3.000.000 / bln',
            'duration' => '4 Bulan',
            'deadline' => '25 Des 2026',
            'skills' => ['Laravel', 'MySQL', 'REST API', 'Git'],
            'description' => 'Bergabung bersama tim inti engineering untuk mengembangkan modul REST API dan optimasi database pada platform SaaS nasional.',
            'requirements' => 'Mahasiswa aktif minimal semester 5 jurusan Teknik Informatika/Sistem Informasi, memahami dasar MVC Laravel dan relasi database.',
        ]);

        $job2 = Internship::create([
            'company_id' => $company2->id,
            'title' => 'UI/UX Product Designer Intern',
            'category' => 'Desain & Kreatif',
            'city' => 'Bandung',
            'work_type' => 'WFH',
            'is_paid' => true,
            'allowance' => 'Rp 2.200.000 / bln',
            'duration' => '3 Bulan',
            'deadline' => '28 Des 2026',
            'skills' => ['Figma', 'Design System', 'Wireframing', 'Usability Testing'],
            'description' => 'Membantu merancang antarmuka aplikasi mobile fintech yang ramah pengguna serta melakukan pengujian prototipe.',
            'requirements' => 'Memiliki portofolio desain UI/UX di Figma/Behance, teliti terhadap tipografi dan hierarki visual.',
        ]);

        $job3 = Internship::create([
            'company_id' => $company3->id,
            'title' => 'Data Analyst & BI Intern',
            'category' => 'Data & AI',
            'city' => 'Jakarta',
            'work_type' => 'WFO',
            'is_paid' => true,
            'allowance' => 'Rp 3.500.000 / bln',
            'duration' => '6 Bulan',
            'deadline' => '30 Des 2026',
            'skills' => ['SQL', 'Python', 'Tableau', 'Excel'],
            'description' => 'Mengolah data transaksi harian untuk menghasilkan dashboard insight bisnis bagi tim produk dan manajemen.',
            'requirements' => 'Menguasai query SQL dasar hingga menengah serta visualisasi data.',
        ]);

        // 6. Contoh Lamaran & Lowongan Tersimpan
        Application::create([
            'internship_id' => $job1->id,
            'user_id' => $student->id,
            'cover_letter' => 'Saya memiliki pengalaman membangun proyek web berbasis Laravel dan MySQL.',
            'status' => 'interview',
            'recruiter_notes' => 'Jadwal interview teknis bersama Tech Lead pada Selasa pukul 10.00 WIB.',
        ]);

        SavedJob::create([
            'user_id' => $student->id,
            'internship_id' => $job2->id,
        ]);
    }
}