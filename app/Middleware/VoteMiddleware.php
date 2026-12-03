<?php

class VoteMiddleware
{
    /**
     * Validate any incoming vote request
     */
    public function validate()
    {
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new InvalidArgumentException('Cannot perform this method request.');
        }

        $movieId = filter_input(
            INPUT_POST,
            'movie_id', 
            FILTER_VALIDATE_INT, 
            ['options' => ['min_range' => 1]]
        );
        $voteType = $_POST['vote_type'] ?? null;

        if(!$movieId) {
            throw new InvalidArgumentException('Invalid movie ID.');
        }

        if(!in_array($voteType, ['up','down'], true)) {
            throw new InvalidArgumentException('Invalid vote type.');
        }

        return [
            'movie_id' => $movieId,
            'vote_type' => $voteType
        ];
    }
}
