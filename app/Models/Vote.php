<?php

class Vote
{
    private PDO $connection;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function saveVote($userId, $movieId, $voteType)
    {
        $sql = "
            INSERT INTO votes (user_id, movie_id, vote_type) 
            VALUES (:user_id, :movie_id, :vote_type)
            ON DUPLICATE KEY UPDATE
                vote_type = VALUES(vote_type),
                updated_at = CURRENT_TIMESTAMP
        ";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId,
            ':movie_id' => $movieId,
            ':vote_type' => $voteType
        ]);

        return true;
    }
}