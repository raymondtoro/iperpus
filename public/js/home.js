document.addEventListener("DOMContentLoaded", () => {

    // ================= TAB =================
    const tabs = document.querySelectorAll(".nav-menu li a[data-tab]");
    const tabContents = document.querySelectorAll(".tab-content");

    tabs.forEach(tab => {
        tab.addEventListener("click", (e) => {
            e.preventDefault();

            tabs.forEach(t => t.parentElement.classList.remove("active"));
            tab.parentElement.classList.add("active");

            tabContents.forEach(tc => tc.style.display = "none");

            const target = tab.getAttribute("data-tab");
            document.getElementById(target).style.display = "block";
        });
    });


    // ================= FILTER KATEGORI =================
    const buttons = document.querySelectorAll(".kat");
    const cards = document.querySelectorAll(".koleksi-card");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {

            buttons.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const filter = btn.getAttribute("data-filter");

            cards.forEach(card => {
                const kategori = card.getAttribute("data-kategori");

                if (filter === "all" || kategori === filter) {
                    card.style.display = "flex";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });


    // ================= SEARCH =================
    const searchInput = document.getElementById("searchInput");

    searchInput.addEventListener("keyup", () => {
        const keyword = searchInput.value.toLowerCase();

        cards.forEach(card => {
            const title = card.querySelector("h4").textContent.toLowerCase();
            const author = card.querySelector(".penulis").textContent.toLowerCase();
            const genre = card.querySelector(".genre").textContent.toLowerCase();

            if (title.includes(keyword) || author.includes(keyword) || genre.includes(keyword)) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
    });

});
