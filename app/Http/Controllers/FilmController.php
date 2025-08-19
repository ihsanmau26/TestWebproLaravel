<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::all();
        return view('films.index', compact('films'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'durasi' => 'required|integer',
            'deskripsi' => 'nullable|string'
        ]);

        Film::create([
            'judul' => $request->judul,
            'durasi' => $request->durasi,
            'deskripsi' => $request->deskripsi
        ]);
        
        return redirect()->route('films.index')->with('success', 'Film created successfully');
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'durasi' => 'required|integer',
            'deskripsi' => 'nullable|string'
        ]);

        $film->update([
            'judul' => $request->judul,
            'durasi' => $request->durasi,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('films.index')->with('success', 'Film updated successfully');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('films.index')->with('success', 'Film deleted successfully');
    }
}
