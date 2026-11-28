function toggleMenu() {
    const menu = document.getElementById("menuPanel");
    const hamburger = document.getElementById("hamburger");

    if (!menu || !hamburger) return;

    const isOpen = menu.classList.toggle("active");

    hamburger.classList.toggle("active", isOpen);
    hamburger.setAttribute("aria-expanded", String(isOpen));

    document.getElementById("searchPanel")?.classList.remove("active");
    document.getElementById("randomPanel")?.classList.remove("active");
}
function toggleSearch() {
    const panel = document.getElementById("searchPanel");

    if (!panel) return;

    panel.classList.toggle("active");

    document.getElementById("menuPanel")?.classList.remove("active");
    document.getElementById("randomPanel")?.classList.remove("active");

    const hamburger = document.getElementById("hamburger");

    if (hamburger) {
        hamburger.classList.remove("active");
        hamburger.setAttribute("aria-expanded", "false");
    }

    if (panel.classList.contains("active")) {
        setTimeout(() => {
            document.getElementById("movieSearch")?.focus();
        }, 100);
    }
}
function toggleRandomMovie() {
    const panel = document.getElementById("randomPanel");

    if (!panel) return;

    panel.classList.toggle("active");

    document.getElementById("menuPanel")?.classList.remove("active");
    document.getElementById("searchPanel")?.classList.remove("active");

    const hamburger = document.getElementById("hamburger");

    if (hamburger) {
        hamburger.classList.remove("active");
        hamburger.setAttribute("aria-expanded", "false");
    }
}
document.addEventListener("click", function(event) {

    const menu = document.getElementById("menuPanel");
    const search = document.getElementById("searchPanel");
    const random = document.getElementById("randomPanel");

    const hamburger = document.getElementById("hamburger");
    const searchButton = event.target.closest(".search-icon");
    const randomButton = event.target.closest(".random-icon");

    if (menu &&
        !menu.contains(event.target) &&
        !event.target.closest("#hamburger")) {

        menu.classList.remove("active");

        if (hamburger) {
            hamburger.classList.remove("active");
            hamburger.setAttribute("aria-expanded", "false");
        }
    }

    if (search &&
        !search.contains(event.target) &&
        !searchButton) {

        search.classList.remove("active");
    }

    if (random &&
        !random.contains(event.target) &&
        !randomButton) {

        random.classList.remove("active");
    }
});
document.addEventListener("DOMContentLoaded", function() {

    const rouletteButton = document.getElementById("rouletteButton");
    const rouletteResult = document.getElementById("rouletteResult");

    if (!rouletteButton || !rouletteResult) return;

    rouletteButton.addEventListener("click", function() {

        const movies = window.rouletteMovies || [];

        if (movies.length === 0) {
            rouletteResult.innerHTML =
                '<div class="roulette-placeholder"><p>Pro tento výběr nejsou dostupné žádné filmy.</p></div>';

            rouletteResult.classList.add("show");
            return;
        }

        rouletteButton.disabled = true;
        rouletteButton.textContent = "🎲 VYBÍRÁM FILM...";

        rouletteResult.classList.remove("show");

        setTimeout(function() {

            const randomIndex = Math.floor(Math.random() * movies.length);
            const movie = movies[randomIndex];

            const card = document.createElement("div");
            card.className = "roulette-card";

            const poster = document.createElement("img");
            poster.src = "pic/" + encodeURIComponent(movie.pic);
            poster.alt = movie.name;

            const info = document.createElement("div");
            info.className = "roulette-info";

            const label = document.createElement("span");
            label.className = "roulette-label";
            label.textContent = "NÁHODNÝ TIP";

            const title = document.createElement("h3");
            title.textContent = movie.name;

            const details = document.createElement("p");
            details.textContent = movie.year + " · " + movie.genre;

            const rating = document.createElement("div");
            rating.className = "roulette-rating";
            rating.textContent = "★ " + movie.csfd + " % ČSFD";

            const link = document.createElement("a");
            link.href = "?page=" + encodeURIComponent(movie.id);
            link.textContent = "ZOBRAZIT FILM →";
            link.className = "roulette-link";

            info.append(label, title, details, rating, link);
            card.append(poster, info);

            rouletteResult.replaceChildren(card);
            rouletteResult.classList.add("show");

            rouletteButton.disabled = false;
            rouletteButton.textContent = "VYBRAT ZNOVU";

        }, 600);

    });

});