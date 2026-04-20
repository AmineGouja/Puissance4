setInterval(() => {
    window.location.reload();
}, 2000);

document.addEventListener("DOMContentLoaded", () => {
    const table = document.getElementById("plateau");
    const joueurURL = new URLSearchParams(window.location.search).get("joueur");

    table.addEventListener("click", function (e) {
        const cell = e.target.closest("td");
        if (!cell) return;

        const colonne = cell.getAttribute("data-col");
        if (colonne !== null) {
            const formData = new FormData();
            formData.append("colonne", colonne);
            fetch(`jouer.php?joueur=${joueurURL}`, {
                method: "POST",
                body: formData,
            })
            .then(() => window.location.reload());
        }
    });
});
