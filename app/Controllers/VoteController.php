<?php

class VoteController
{
    // There wasn't any requirement for auth so I just defaulted to user 1
    private int $demoUser = 1;

    private Vote $voteModel;
    private Movie $movieModel;

    public function __construct(Vote $voteModel, Movie $movieModel)
    {
        $this->voteModel = $voteModel;
        $this->movieModel = $movieModel;
    }

    public function store(array $data)
    {
        header('Content-Type: application/json');

        if(!$this->movieModel->findWithTotals($data['movie_id'])) {
            http_response_code(404);
            echo json_encode(['error' => 'Movie not found']);
            return;
        }

        $this->voteModel->saveVote($this->demoUser, $data['movie_id'], $data['vote_type']);

        $movie = $this->movieModel->findWithTotals($data['movie_id']);

        echo json_encode([
            // mysql resolves SUM() as string through PDO hence (int)
            'movie_id' => (int) $movie['id'],
            'thumbs_up' => (int) $movie['thumbs_up'],
            'thumbs_down' => (int) $movie['thumbs_down']
        ]);
    }
}

