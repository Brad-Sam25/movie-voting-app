# Movie Voting App
Small PHP & MySQL app for voting "thumbs up" or "thumbs down" on movies. No PHP or JS frameworks used and votes are submitted via AJAX

# Setup
1. Copy the contents of `.env.example` into a `.env` file and fill values 
2. Run `docker compose up --build` from the root of the project.
3. Finally you can navigate to `http://localhost:<APP_PORT>`.

The schema and seed data load automatically the first time the db starts. If you ever need to reset the db just run `docker compose down -v`

# Achitecture
I decided to go with the MVC architecture because I was most familiar with it (through my use of laravel). The MVC design pattern separates an apps concerns into Model (retrieves, updates, deletes, or reads data from the db), Views (Renders the UI) Controllers (receives the request from the client and dictates which model to send the request to and what view to send back to the client)

- `public/index.php`: This is the single entry point to the application
- `app/bootstrap`: Creates the one PDO connection and wires up models, controllers, and routes
- `Routing/Router.php`: Checks the HTTP method & path, runs middleware on votes, dispatches to the controller
    - ## Request Flow
        - `GET /`: `index.php` -> Router -> MovieController -> Movie Model -> view
        - `POST /votes`: `app.js`(AJAX) -> `index.php` -> Router -> VoteMiddleware -> VoteController -> Vote/Movie model -> JSON
- `VoteMiddleware`: We simply validate the vote input before it reaches the controller
- **Controllers**: Coordinates models and responses
- **Models**: All the SQL lives here with preparation and execution
- **Views**: Renders the HTML

# Extra Notes
- The decision to add the bootstrap file aided alot in the issue with re-instantiating the PDO connection in the Movie and Vote models. With that addition, only one single PDO connection is injected
- The decision for the unique `user_id` and `movie_id` constraint aided in avoiding duplicate entries in db after a user changes a vote
- The `FallbackResource` in the `.htaccess` was introduced for the apache url issue. My route `/votes` is not a file so Apache returns it's own 404
- I didn't see any asks for auth so I left it out and just default the votes to user 1