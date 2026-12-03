<?php

require __DIR__ . '/../Database/Database.php';
require __DIR__ . '/../Models/Movie.php';

class MovieController {
    private Movie $movieModel;

    public function __construct()
    {
        $db = new Database();

        $this->movieModel = new Movie($db->getConnection());
    }

    public function index()
    {
        $movies = $this->movieModel->getAllMovies();

        // we are making the movies available to the view
        require __DIR__ . '/../../views/movies/index.php';
    }
}