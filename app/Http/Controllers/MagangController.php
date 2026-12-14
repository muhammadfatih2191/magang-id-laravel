<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\Internship;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MagangController extends Controller
{
    public function index()
    {
        $internships = Internship::with('company')->latest()->get();
        $companies = Company::withCount('internships')->where('status', 'verified')->get();
        $categories = Category::all();

        // Data Mahasiswa (gunakan user login jika ada, atau akun demo mahasiswa@magang.id)
        $student = Auth::check() && Auth::user()->role === 'candidate'
            ? Auth::user()
            : User::where('email', 'mahasiswa@magang.id')->first();

        $candidateProfile = $student?->candidateProfile;
        $candidateApplications = $student
            ? Application::with('internship.company')->where('user_id', $student->id)->latest()->get()
            : collect();
        $savedJobIds = $student
            ? SavedJob::where('user_id', $student->id)->pluck('internship_id')->toArray()
            : [];

        // Data Perusahaan (gunakan user login jika ada, atau akun demo perusahaan@magang.id)
        $hrUser = Auth::check() && Auth::user()->role === 'company'
            ? Auth::user()
            : User::where('email', 'perusahaan@magang.id')->first();
        $myCompany = $hrUser?->company;
        $companyApplicants = $myCompany
            ? Application::with(['user.candidateProfile', 'internship'])
                ->whereHas('internship', fn($q) => $q->where('company_id', $myCompany->id))
                ->latest()
                ->get()
            : collect();

        // Data Admin
        $pendingCompanies = Company::latest()->get();

        return view('magang', compact(
            'internships',
            'companies',
            'categories',
            'student',
            'candidateProfile',
            'candidateApplications',
            'savedJobIds',
            'myCompany',
            'companyApplicants',
            'pendingCompanies'
        ));
    }

    // Quick Login Simulasi / Role Switcher
    public function switchRole(string $role)
    {
        $emailMap = [
            'candidate' => 'mahasiswa@magang.id',
            'company'   => 'perusahaan@magang.id',
            'admin'     => 'admin@magang.id',
        ];

        if (isset($emailMap[$role])) {
            $user = User::where('email', $emailMap[$role])->first();
            if ($user) {
                Auth::login($user);
            }
        }

        return redirect()->route('home', ['tab' => $role])
            ->with('success', 'Berhasil masuk sebagai ' . strtoupper($role));
    }

    // Mahasiswa: Lamar Lowongan
    public function applyJob(Request $request, Internship $internship)
    {
        $request->validate([
            'cover_letter' => 'required|string|max:2000',
        ]);

        $student = Auth::check() && Auth::user()->role === 'candidate'
            ? Auth::user()
            : User::where('email', 'mahasiswa@magang.id')->first();

        $exists = Application::where('user_id', $student->id)
            ->where('internship_id', $internship->id)
            ->exists();

        if ($exists) {
            return redirect()->route('home', ['tab' => 'jobs'])
                ->with('info', 'Kamu sudah melamar pada posisi ini sebelumnya.');
        }

        Application::create([
            'internship_id'   => $internship->id,
            'user_id'         => $student->id,
            'cover_letter'    => $request->cover_letter,
            'status'          => 'pending',
            'recruiter_notes' => 'Lamaran berhasil diterima sistem. Menunggu review HRD.',
        ]);

        return redirect()->route('home', ['tab' => 'candidate'])
            ->with('success', "Lamaran untuk {$internship->title} berhasil dikirim!");
    }

    // Mahasiswa: Simpan / Hapus Bookmark Lowongan
    public function toggleSaveJob(Internship $internship)
    {
        $student = Auth::check() && Auth::user()->role === 'candidate'
            ? Auth::user()
            : User::where('email', 'mahasiswa@magang.id')->first();

        $saved = SavedJob::where('user_id', $student->id)
            ->where('internship_id', $internship->id)
            ->first();

        if ($saved) {
            $saved->delete();
            $msg = 'Lowongan dihapus dari daftar tersimpan.';
        } else {
            SavedJob::create([
                'user_id'       => $student->id,
                'internship_id' => $internship->id,
            ]);
            $msg = 'Lowongan berhasil disimpan ke dashboard mahasiswa!';
        }

        return redirect()->route('home', ['tab' => 'jobs'])->with('success', $msg);
    }

    // Mahasiswa: Update Profil & Upload CV PDF
    public function updateCandidateProfile(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'university'    => 'required|string|max:255',
            'major'         => 'required|string|max:255',
            'semester'      => 'required|integer|min:1|max:14',
            'gpa'           => 'required|string|max:10',
            'portfolio_url' => 'nullable|url',
            'cv_file'       => 'nullable|mimes:pdf|max:2048',
        ]);

        $student = Auth::check() && Auth::user()->role === 'candidate'
            ? Auth::user()
            : User::where('email', 'mahasiswa@magang.id')->first();

        $student->update(['name' => $request->name]);

        $profile = CandidateProfile::firstOrCreate(['user_id' => $student->id]);
        $data = $request->only(['university', 'major', 'semester', 'gpa', 'portfolio_url']);

        if ($request->hasFile('cv_file')) {
            $data['cv_path'] = $request->file('cv_file')->store('cvs', 'public');
        }

        $profile->update($data);

        return redirect()->route('home', ['tab' => 'candidate'])
            ->with('success', 'Profil akademik & CV mahasiswa berhasil diperbarui!');
    }

    // Perusahaan: Buat Lowongan Baru
    public function storeInternship(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'required|string',
            'work_type'    => 'required|in:WFH,WFO,Hybrid',
            'city'         => 'required|string|max:100',
            'allowance'    => 'required|string|max:100',
            'skills'       => 'required|string',
            'description'  => 'nullable|string',
            'requirements' => 'nullable|string',
        ]);

        $hrUser = Auth::check() && Auth::user()->role === 'company'
            ? Auth::user()
            : User::where('email', 'perusahaan@magang.id')->first();

        $skillsArray = array_values(array_filter(array_map('trim', explode(',', $request->skills))));

        Internship::create([
            'company_id'   => $hrUser->company->id,
            'title'        => $request->title,
            'category'     => $request->category,
            'city'         => $request->city,
            'work_type'    => $request->work_type,
            'is_paid'      => true,
            'allowance'    => $request->allowance,
            'duration'     => '4 Bulan',
            'deadline'     => '15 Jan 2027',
            'skills'       => $skillsArray,
            'description'  => $request->description ?: 'Lowongan magang resmi yang dipublikasikan melalui Dashboard Perusahaan.',
            'requirements' => $request->requirements ?: 'Mahasiswa aktif yang antusias belajar dan siap berkolaborasi dalam tim.',
        ]);

        return redirect()->route('home', ['tab' => 'company'])
            ->with('success', 'Lowongan baru berhasil dipublikasikan ke database!');
    }

    // Perusahaan: Ubah Status Pelamar
    public function updateApplicationStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,interview,accepted,rejected',
        ]);

        $application->update([
            'status'          => $request->status,
            'recruiter_notes' => 'Status diperbarui oleh HRD menjadi: ' . strtoupper($request->status) . '.',
        ]);

        return redirect()->route('home', ['tab' => 'company'])
            ->with('success', "Status {$application->user->name} diubah menjadi " . strtoupper($request->status));
    }

    // Admin: Verifikasi Perusahaan
    public function verifyCompany(Request $request, Company $company)
    {
        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);

        $company->update(['status' => $request->status]);

        return redirect()->route('home', ['tab' => 'admin'])
            ->with('success', "Status verifikasi {$company->name} diperbarui!");
    }

    // Admin: Tambah Kategori Master
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        Category::create(['name' => $request->name]);

        return redirect()->route('home', ['tab' => 'admin'])
            ->with('success', 'Kategori baru berhasil ditambahkan ke master data!');
    }
}