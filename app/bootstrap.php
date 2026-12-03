<?php

require __DIR__ . '/Database/Database.php';
require __DIR__ . '/Models/Movie.php';
require __DIR__ . '/Models/Vote.php';
require __DIR__ . '/Controllers/MovieController.php';
require __DIR__ . '/Controllers/VoteController.php';
require __DIR__ . '/Middleware/VoteMiddleware.php';
require __DIR__ . '/Routing/Router.php';

$pdo = (new Database())->getConnection();

$movieModel = new Movie($pdo);
$voteModel = new Vote($pdo);

$movieController = new MovieController($movieModel);
$voteController = new VoteController($voteModel, $movieModel);

$router = new Router();
$router->get('/', [$movieController, 'index']);
$router->post('/votes', [$voteController, 'store'], new VoteMiddleware());

return $router;
