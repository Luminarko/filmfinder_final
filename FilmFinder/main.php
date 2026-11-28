<?php

require_once "db/db_conn.php";
require_once "data/movies.php";

$db_conn = (new Database())->connect();
$movie = new Movie($db_conn);
$all_movies = $movie->get_data();

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Vyhledávání a filtry
$search = trim($_GET["q"] ?? "");
$genre = $_GET["genre"] ?? "";
$sort = $_GET["sort"] ?? "";

// Dostupné žánry
$genres = [];

foreach ($all_movies as $item) {
    $genres[] = $item["genre"];
}

$genres = array_unique($genres);
sort($genres);

// Vybraný film
$selected_movie = null;

if (isset($_GET["page"])) {
    foreach ($all_movies as $item) {
        if ((string)$item["id"] === (string)$_GET["page"]) {
            $selected_movie = $item;
            break;
        }
    }
}

// Filtrování katalogu
$movie_data = [];

foreach ($all_movies as $item) {

    $matches_search = $search === "" ||
        stripos($item["name"], $search) !== false ||
        stripos($item["author"], $search) !== false;

    $matches_genre = $genre === "" ||
        $item["genre"] === $genre;

    if ($matches_search && $matches_genre) {
        $movie_data[] = $item;
    }
}

// Řazení podle ČSFD
if ($sort === "highest") {
    usort($movie_data, function ($a, $b) {
        return (float)$b["csfd"] <=> (float)$a["csfd"];
    });
} elseif ($sort === "lowest") {
    usort($movie_data, function ($a, $b) {
        return (float)$a["csfd"] <=> (float)$b["csfd"];
    });
}

?>

<!DOCTYPE html>
<html lang="cs">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FILMFINDER</title>

    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" type="image/x-icon" href="pic/favicon/favicon.ico">

</head>

<body>

<header class="navbar">

    <div class="nav-left">
        <button class="hamburger"
                id="hamburger"
                type="button"
                aria-label="Otevřít nabídku"
                aria-expanded="false"
                onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <a href="main.php" class="logo">FILM<span>FINDER</span></a>
    </div>

    <div class="nav-right">

        <?php if ($selected_movie === null): ?>

            <button class="nav-icon random-icon"
                    type="button"
                    onclick="toggleRandomMovie()"
                    aria-label="Náhodný film"
                    title="Náhodný film">
                🎲
            </button>

            <button class="nav-icon search-icon"
                    type="button"
                    onclick="toggleSearch()"
                    aria-label="Hledat"
                    title="Hledat">
                <span class="search-symbol"></span>
            </button>

        <?php endif; ?>

    </div>

</header>


<!-- VÝBĚROVÁ NABÍDKA -->

<nav class="menu-panel" id="menuPanel">

    <div class="menu-heading">
        <span>FILMFINDER</span>
        <h2>FILTRY A ŘAZENÍ</h2>
    </div>

    <form method="GET" action="main.php" class="filter-form">

        <label for="genre">Žánr filmu</label>

        <select name="genre" id="genre">
            <option value="">Všechny žánry</option>

            <?php foreach ($genres as $item): ?>
                <option value="<?= e($item) ?>"
                    <?= $genre === $item ? "selected" : "" ?>>
                    <?= e($item) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="sort">Řadit podle hodnocení ČSFD</label>

        <select name="sort" id="sort">
            <option value="">Výchozí pořadí</option>
            <option value="highest" <?= $sort === "highest" ? "selected" : "" ?>>
                Nejlépe hodnocené
            </option>
            <option value="lowest" <?= $sort === "lowest" ? "selected" : "" ?>>
                Nejhůře hodnocené
            </option>
        </select>

        <input type="hidden" name="q" value="<?= e($search) ?>">

        <button type="submit" class="primary-button">
            POUŽÍT FILTRY
        </button>

        <a href="main.php" class="reset-link">Zrušit filtry</a>

    </form>

</nav>


<!-- VYHLEDÁVÁNÍ -->

<div class="search-panel" id="searchPanel">

    <form method="GET" action="main.php">

        <input
            type="search"
            name="q"
            id="movieSearch"
            placeholder="Hledat film nebo režiséra..."
            value="<?= e($search) ?>"
            list="movieSuggestions"
            autocomplete="off"
        >

        <datalist id="movieSuggestions">
            <?php foreach ($all_movies as $item): ?>
                <option value="<?= e($item["name"]) ?>">
            <?php endforeach; ?>
        </datalist>

        <input type="hidden" name="genre" value="<?= e($genre) ?>">
        <input type="hidden" name="sort" value="<?= e($sort) ?>">

        <button type="submit" class="primary-button">HLEDAT</button>

    </form>

</div>


<!-- RULETA NÁHODNÝCH FILMŮ -->

<?php if ($selected_movie === null): ?>

<div class="random-panel" id="randomPanel">

    <div class="random-heading">
        <span>FILMFINDER FUNKCE</span>
        <h2>🎲 NÁHODNÝ FILM</h2>
        <p>Nemůžeš se rozhodnout? Nech výběr na nás!</p>
    </div>

    <button type="button"
            id="rouletteButton"
            class="roulette-button">
        VYBRAT NÁHODNÝ FILM
    </button>

    <div id="rouletteResult" class="roulette-result" aria-live="polite">

        <div class="roulette-placeholder">
            <span>?</span>
            <p>Tvůj další film čeká na objevení.</p>
        </div>

    </div>

</div>

<script>
window.rouletteMovies = <?= json_encode(
    array_values(array_map(function ($m) {
        return [
            "id" => (int)$m["id"],
            "name" => $m["name"],
            "year" => $m["make_year"],
            "genre" => $m["genre"],
            "csfd" => $m["csfd"],
            "pic" => $m["pic"]
        ];
    }, $all_movies)),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;
</script>

<?php endif; ?>


<main class="main-content">

<?php if ($selected_movie !== null): ?>

    <!-- DETAIL FILMU -->

    <a href="main.php" class="back-link">← ZPĚT DO KATALOGU</a>

    <section class="movie-detail">

        <div class="detail-poster">
            <img src="pic/<?= rawurlencode(basename($selected_movie["pic"])) ?>"
                 alt="<?= e($selected_movie["name"]) ?>">
        </div>

        <div class="detail-info">

            <span class="detail-label">FILM V KATALOGU</span>

            <h1><?= e($selected_movie["name"]) ?></h1>

            <div class="detail-rating">
                ★ <?= e($selected_movie["csfd"]) ?> % <span>ČSFD</span>
            </div>

            <div class="detail-divider"></div>

            <p><strong>Režisér:</strong> <?= e($selected_movie["author"]) ?></p>
            <p><strong>Rok vydání:</strong> <?= e($selected_movie["make_year"]) ?></p>
            <p><strong>Žánr:</strong> <?= e($selected_movie["genre"]) ?></p>

            <div class="description">
                <h3>O FILMU</h3>
                <p><?= nl2br(e($selected_movie["desc"])) ?></p>
            </div>

        </div>

    </section>

<?php else: ?>

    <!-- HLAVNÍ KATALOG --> 


    <?php if ($search !== "" || $genre !== "" || $sort !== ""): ?>

        <div class="active-filters">
            <span>Aktivní výběr:</span>

            <?php if ($search !== ""): ?>
                <span class="filter-tag">Hledání: <?= e($search) ?></span>
            <?php endif; ?>

            <?php if ($genre !== ""): ?>
                <span class="filter-tag"><?= e($genre) ?></span>
            <?php endif; ?>

            <?php if ($sort === "highest"): ?>
                <span class="filter-tag">Nejlépe hodnocené</span>
            <?php elseif ($sort === "lowest"): ?>
                <span class="filter-tag">Nejhůře hodnocené</span>
            <?php endif; ?>

            <a href="main.php">Vymazat vše ×</a>
        </div>

    <?php endif; ?>


    <?php if (count($movie_data) > 0): ?>

        <section class="movie_list">

            <?php foreach ($movie_data as $item): ?>

                <a href="?page=<?= e($item["id"]) ?>"
                   class="movie_button">

                    <div class="poster-wrapper">

                        <img
                            src="pic/<?= rawurlencode(basename($item["pic"])) ?>"
                            alt="<?= e($item["name"]) ?>"
                            loading="lazy"
                        >

                        <div class="poster-overlay">

                            <span class="overlay-rating">
                                ★ <?= e($item["csfd"]) ?> %
                            </span>

                            <span class="overlay-title">
                                <?= e($item["name"]) ?>
                            </span>

                            <span class="overlay-more">
                                ZOBRAZIT DETAIL →
                            </span>

                        </div>

                    </div>

                    <div class="movie-card-info">
                        <h3><?= e($item["name"]) ?></h3>
                        <p><?= e($item["make_year"]) ?> · <?= e($item["genre"]) ?></p>
                    </div>

                </a>

            <?php endforeach; ?>

        </section>

    <?php else: ?>

        <div class="empty-state">
            <span>:(</span>
            <h2>ŽÁDNÉ FILMY NENALEZENY</h2>
            <p>Zkus změnit hledání nebo vybrané filtry.</p>
            <a href="main.php" class="primary-button">ZOBRAZIT VŠECHNY FILMY</a>
        </div>

    <?php endif; ?>

<?php endif; ?>

</main>


<footer class="footer">
    <a href="main.php" class="footer-logo">FILM<span>FINDER</span></a>
    <p>Tvůj filmový svět na jednom místě.</p>
    <span>© <?= date("Y") ?> FILMFINDER</span>
</footer>


<script src="js/script.js"></script>

</body>
</html>