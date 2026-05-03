<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MovieService {

    protected $movieRepo;

    public function __construct(MovieRepositoryInterface $movieRepo) {
        $this->movieRepo = $movieRepo;
    }

    public function getMovies($search) {
        return $this->movieRepo->getAll($search);
    }

    public function getMovie($id) {
        return $this->movieRepo->find($id);
    }

    public function createMovie($data, $file) {
        $fileName = $this->handleUpload($file);
        $data['foto_sampul'] = $fileName;

        return $this->movieRepo->create($data);
    }

    public function updateMovie($id, $data, $file = null) {
        $movie = $this->movieRepo->find($id);

        if ($file) {
            $this->deleteFile($movie->foto_sampul);
            $data['foto_sampul'] = $this->handleUpload($file);
        }

        return $this->movieRepo->update($id, $data);
    }

    public function deleteMovie($id) {
        $movie = $this->movieRepo->find($id);

        $this->deleteFile($movie->foto_sampul);

        return $this->movieRepo->delete($id);
    }

    private function handleUpload($file) {
        $name = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('images'), $name);
        return $name;
    }

    private function deleteFile($fileName) {
        $path = public_path('images/' . $fileName);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}