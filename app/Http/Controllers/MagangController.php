<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\Internship;
use App\Models\SavedJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MagangController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $internships = Internship::with('company')->latest()->get();
        $companies = Company::where('status', 'verified')->withCount('internships')->get();
        $categories = Category::all();

        // Default kosong untuk pengunjung publik (belum login)
        $student = null;
        $candidateProfile = null;
        $candidateApplications = collect();
        $savedJobIds = [];
        $myCompany = null;
        $companyApplicants = collect();
        $pendingCompanies = collect();

        // Data hanya dimuat jika user benar-benar login sesuai rolenya
        if ($user) {
            if ($user->role === 'candidate') {
                $student = $user;
                $candidateProfile = CandidateProfile::where('user_id', $user->id)->first();
                $candidateApplications = Application::with('internship.company')
                    ->where('user_id', $user->id)
                    ->latest()
                    ->get();
                $savedJobIds = SavedJob::where('user_id', $user->id)->pluck('internship_id')->toArray();
            } elseif ($user->role === 'company') {
                $myCompany = Company::with('internships')->where('user_id', $user->id)->first();
                if ($myCompany) {
                    $companyApplicants = Application::with(['user.candidateProfile', 'internship'])
                        ->whereHas('internship', fn ($q) => $q->where('company_id', $myCompany->id))
                        ->latest()
                        ->get();
                }
            } elseif ($user->role === 'admin') {
                $pendingCompanies = Company::latest()->get();
            }
        }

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

    public function applyJob(Request $request, Internship $internship)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'candidate') {
            return redirect()->route('login')->with('info', 'Silakan login sebagai mahasiswa untuk melamar.');
        }

        $request->validate(['cover_letter' => 'required|string|max:2000']);

        $exists = Application::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Kamu sudah pernah melamar lowongan ini.');
        }

        Application::create([
            'user_id' => $user->id,
            'internship_id' => $internship->id,
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
            'recruiter_notes' => 'Lamaran baru diterima, menunggu review HRD.',
        ]);

        return back()->with('success', 'Lamaran berhasil dikirim!');
    }

    public function toggleSaveJob(Internship $internship)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'candidate') {
            return redirect()->route('login');
        }

        $saved = SavedJob::where('user_id', $user->id)
            ->where('internship_id', $internship->id)
            ->first();

        if ($saved) {
            $saved->delete();
            return back()->with('info', 'Lowongan dihapus dari daftar tersimpan.');
        }

        SavedJob::create([
            'user_id' => $user->id,
            'internship_id' => $internship->id,
        ]);

        return back()->with('success', 'Lowongan berhasil disimpan!');
    }

    public function updateCandidateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->role !== 'candidate') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'university' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'semester' => 'nullable|integer|min:1|max:14',
            'gpa' => 'nullable|string|max:10',
            'portfolio_url' => 'nullable|url|max:255',
            'cv_file' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $user->update(['name' => $request->name]);

        $profile = CandidateProfile::firstOrCreate(['user_id' => $user->id]);
        $data = $request->only(['university', 'major', 'semester', 'gpa', 'portfolio_url']);

        if ($request->hasFile('cv_file')) {
            $data['cv_path'] = $request->file('cv_file')->store('cvs', 'public');
        }

        $profile->update($data);

        return redirect()->route('home', ['tab' => 'candidate'])->with('success', 'Profil & CV berhasil diperbarui!');
    }

    public function storeInternship(Request $request)
    {
        $user = Auth::user();
        $company = Company::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'work_type' => 'required|string|max:50',
            'city' => 'required|string|max:100',
            'allowance' => 'required|string|max:100',
            'skills' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $skillsArray = array_map('trim', explode(',', $request->skills));

        Internship::create([
            'company_id' => $company->id,
            'title' => $request->title,
            'category' => $request->category,
            'work_type' => $request->work_type,
            'city' => $request->city,
            'allowance' => $request->allowance,
            'duration' => '3 - 6 Bulan',
            'deadline' => now()->addMonth()->format('d M Y'),
            'is_paid' => true,
            'skills' => $skillsArray,
            'description' => $request->description ?? 'Bergabunglah bersama tim profesional kami dalam program magang terstruktur.',
            'requirements' => 'Mahasiswa aktif minimal semester 5, memiliki semangat belajar tinggi dan portofolio relevan.',
        ]);

        return redirect()->route('home', ['tab' => 'company'])->with('success', 'Lowongan magang baru berhasil dipublikasikan!');
    }

    public function updateApplicationStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,interview,accepted,rejected',
        ]);

        $application->update([
            'status' => $request->status,
            'recruiter_notes' => 'Status diperbarui oleh rekruter menjadi ' . strtoupper($request->status) . '.',
        ]);

        return redirect()->route('home', ['tab' => 'company'])->with('success', 'Status lamaran kandidat diperbarui!');
    }

    public function verifyCompany(Request $request, Company $company)
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);

        $company->update(['status' => $request->status]);

        return redirect()->route('home', ['tab' => 'admin'])->with('success', 'Status verifikasi perusahaan diperbarui!');
    }

    public function storeCategory(Request $request)
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403);
        }

        $request->validate(['name' => 'required|string|max:100|unique:categories,name']);
        Category::create(['name' => $request->name]);

        return redirect()->route('home', ['tab' => 'admin'])->with('success', 'Kategori baru berhasil ditambahkan!');
    }
}