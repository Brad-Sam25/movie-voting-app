CREATE DATABASE IF NOT EXISTS movie_voting;
USE movie_voting;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE movies (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    release_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE votes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    vote_type ENUM('up', 'down') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_votes_users
        FOREIGN KEY (user_id) REFERENCES users(id),

    CONSTRAINT fk_votes_movies
        FOREIGN KEY (movie_id) REFERENCES movies(id),

    CONSTRAINT unique_user_movie
        UNIQUE (user_id, movie_id)
);

-- Seed DB
INSERT INTO users (username, email) VALUES 
('Brad', 'brad@testmail.com'),
('John', 'john@testmail.com'),
('Cena', 'cena@testmail.com');

INSERT INTO movies (title, release_date) VALUES
('The Dark Knight', '2008-07-18'),
('Donnie Darko', '2001-01-19'),
('Spirited Away', '2002-08-31'),
('It Follows', '2015-03-27');