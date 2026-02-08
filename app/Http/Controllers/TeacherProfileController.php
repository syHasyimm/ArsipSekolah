<?php

namespace App\Http\Controllers;

use App\Models\CareerHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherProfileController extends Controller
{
    /**
     * Display the teacher's own profile
     */
    public function index()
    {
        $user = Auth::user();
        $user->load('careerHistories');
        
        return view('teacher.profile.index', compact('user'));
    }

    /**
     * Show form to edit teacher profile
     */
    public function edit()
    {
        $user = Auth::user();
        return view('teacher.profile.edit', compact('user'));
    }

    /**
     * Update teacher profile
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        $user = Auth::user();
        
        $data = $request->only(['name', 'jabatan', 'golongan', 'tempat_lahir', 'tanggal_lahir']);

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($user->profile_photo) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            
            $data['profile_photo'] = $request->file('profile_photo')->store('profile-photos', 'public');
        }

        $user->update($data);

        return redirect()->route('teacher.profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Show career history list
     */
    public function careerIndex()
    {
        $user = Auth::user();
        $careers = $user->careerHistories;
        
        return view('teacher.career.index', compact('user', 'careers'));
    }

    /**
     * Show form to add career history
     */
    public function careerCreate()
    {
        return view('teacher.career.create');
    }

    /**
     * Store new career history
     */
    public function careerStore(Request $request)
    {
        $request->validate([
            'jabatan' => ['required', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:255'],
            'unit_kerja' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'sk_nomor' => ['nullable', 'string', 'max:255'],
            'sk_tanggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Auth::user()->careerHistories()->create($request->all());

        return redirect()->route('teacher.career.index')->with('success', 'Riwayat jabatan berhasil ditambahkan.');
    }

    /**
     * Show form to edit career history
     */
    public function careerEdit(CareerHistory $career)
    {
        // Ensure the career belongs to the authenticated user
        if ($career->user_id !== Auth::id()) {
            abort(403);
        }

        return view('teacher.career.edit', compact('career'));
    }

    /**
     * Update career history
     */
    public function careerUpdate(Request $request, CareerHistory $career)
    {
        // Ensure the career belongs to the authenticated user
        if ($career->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'jabatan' => ['required', 'string', 'max:255'],
            'golongan' => ['nullable', 'string', 'max:255'],
            'unit_kerja' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'sk_nomor' => ['nullable', 'string', 'max:255'],
            'sk_tanggal' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $career->update($request->all());

        return redirect()->route('teacher.career.index')->with('success', 'Riwayat jabatan berhasil diperbarui.');
    }

    /**
     * Delete career history
     */
    public function careerDestroy(CareerHistory $career)
    {
        // Ensure the career belongs to the authenticated user
        if ($career->user_id !== Auth::id()) {
            abort(403);
        }

        $career->delete();

        return redirect()->route('teacher.career.index')->with('success', 'Riwayat jabatan berhasil dihapus.');
    }
}
