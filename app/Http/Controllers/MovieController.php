<?php

namespace App\Http\Controllers;

use App\Services\MovieService;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;



class MovieController extends Controller
{
    protected $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index()
    {
        $movies = $this->movieService->getMovies(request('search'));
        return view('homepage', compact('movies'));
    }

    public function detail($id)
    {
        $movie = $this->movieService->getMovie($id);
        return view('detail', compact('movie'));
    }

    public function store(StoreMovieRequest $request)
    {
        $this->movieService->createMovie(
            $request->validated(),
            $request->file('foto_sampul')
        );

        return redirect('/')->with('success', 'Data berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        $this->movieService->updateMovie(
            $id,
            $request->all(),
            $request->file('foto_sampul')
        );

        return redirect('/movies/data')->with('success', 'Data berhasil diperbarui');
    }

    public function delete($id)
    {
        $this->movieService->deleteMovie($id);
        return redirect('/movies/data')->with('success', 'Data berhasil dihapus');
    }
}