<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\MovieService;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    protected $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index()
    {
        $movies = $this->movieService->getPaginatedMovies(4);
        return view('homepage', compact('movies'));
    }

    public function detail($id)
    {
        $movie = $this->movieService->getMovieById($id);
        return view('detail', compact('movie'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('input', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if ($request->hasFile('foto_sampul')) {
            $file = $request->file('foto_sampul');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['foto_sampul'] = $filename;
        }
        $this->movieService->createMovie($data);
        return redirect('/movies/data')->with('success', 'Movie berhasil ditambahkan!');
    }

    // --- PERBAIKAN DI SINI ---
    public function data()
    {
        // Gunakan getPaginatedMovies agar {{ $movies->links() }} tidak error
        $movies = $this->movieService->getPaginatedMovies(10); 
        return view('data-movies', compact('movies'));
    }

    public function form_edit($id)
    {
        $movie = $this->movieService->getMovieById($id);
        $categories = Category::all();
        return view('form-edit', compact('movie', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();
        if ($request->hasFile('foto_sampul')) {
            $file = $request->file('foto_sampul');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $filename);
            $data['foto_sampul'] = $filename;
        }
        $this->movieService->updateMovie($id, $data);
        return redirect('/movies/data')->with('success', 'Movie berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->movieService->deleteMovie($id);
        return redirect('/movies/data')->with('success', 'Movie berhasil dihapus!');
    }
}