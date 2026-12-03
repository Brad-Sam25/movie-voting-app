<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Voting</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <?php foreach ($movies as $movie): ?>
            <article class="movie-card">
                <h2>
                    <?= htmlspecialchars($movie['title'], ENT_QUOTES, 'UTF-8') ?>
                </h2>
                <p>
                    Release date:
                    <?= htmlspecialchars($movie['release_date'] ?? 'Not Provided', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div>
                    <span>
                        👍 <?= (int) $movie['thumbs_up'] ?>
                    </span>
                    <span>
                        👎 <?= (int) $movie['thumbs_down'] ?>
                    </span>
                </div>
            </article>
        <?php endforeach; ?>
    </main>
</body>
</html>