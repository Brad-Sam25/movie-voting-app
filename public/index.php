<?php

require __DIR__ . '/../app/Database/Database.php';
require __DIR__ . '/../app/Models/Movie.php';


$connection = new Database();
$db = $connection->getConnection();

// test to check db connects correctly
$movieModel = new Movie($db);

$movies = $movieModel->getAllMovies();

echo json_encode($movies);