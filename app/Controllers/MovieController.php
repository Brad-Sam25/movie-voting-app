<?php

class MovieController {
    private Movie $movieModel;

    public function __construct(Movie $movieModel)
    {
        $this->movieModel = $movieModel;
    }

    public function index()
    {
        $movies = $this->movieModel->getAllMovies();

        // we are making the movies available to the view
        require __DIR__ . '/../../views/movies/index.php';
    }
}