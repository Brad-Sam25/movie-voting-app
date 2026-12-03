<?php

class Movie
{
    private PDO $connection;

    public function __construct(PDO $connection) {
        $this->connection = $connection;
    }

    public function getAllMovies()
    {
        $sql = "
            SELECT 
                m.id,
                m.title,
                m.release_date,
                COALESCE(SUM(CASE WHEN v.vote_type = 'up' THEN 1 ELSE 0 END), 0) AS thumbs_up,
                COALESCE(SUM(CASE WHEN v.vote_type = 'down' THEN 1 ELSE 0 END), 0) AS thumbs_down
            FROM movies m
            LEFT JOIN votes v ON m.id = v.movie_id
            GROUP BY m.id, m.title, m.release_date
            ORDER BY m.title ASC
        ";

        $stmt = $this->connection->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll();
    }
}