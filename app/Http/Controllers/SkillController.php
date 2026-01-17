<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill; // Pastikan kamu sudah membuat model Skill

class SkillController extends Controller
{
    // Menampilkan halaman profil dan daftar skill
    public function index()
    {
        $skills = Skill::all(); 
        return view('profil', compact('skills'));
    }

    // Menyimpan skill baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama_skill' => 'required|string|max:255',
        ]);

        Skill::create([
            'nama_skill' => $request->nama_skill,
        ]);

        return redirect()->back()->with('success', 'Skill berhasil ditambahkan!');
    }

    // Menghapus skill berdasarkan ID
    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return redirect()->back()->with('success', 'Skill berhasil dihapus!');
    }
}