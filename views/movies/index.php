<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Voting</title>
    <link rel="stylesheet" href="style.css">

    <script src="https://code.jquery.com/jquery-4.0.0.min.js" defer></script>
    <script src="/js/app.js" defer></script>
</head>
<body>
    <main>
        <?php if(empty($movies)):  ?> <p>No movies yet</p> <?php endif; ?>
        <?php foreach ($movies as $movie): ?>
            <article class="movie-card" data-movie-id="<?= (int) $movie['id'] ?>">
                <h2>
                    <?= htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p>
                    Release date:
                    <?= htmlspecialchars($movie['release_date'] ?? 'Not Provided', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div>
                    <button class="vote-btn" data-vote="up">
                        👍 <span class="thumbs-up"><?= (int) $movie['thumbs_up'] ?></span>
                    </button>
                    <button class="vote-btn" data-vote="down">
                        👎 <span class="thumbs-down"><?= (int) $movie['thumbs_down'] ?></span>
                    </button>

                    <p class="vote-error" hidden></p>
                </div>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>