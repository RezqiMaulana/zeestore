function showCategory(category) {
    // remove active tab

    document.querySelectorAll(".tab").forEach((tab) => {
        tab.classList.remove("active");
    });

    // remove active container

    document.querySelectorAll(".price-container").forEach((container) => {
        container.classList.remove("active");
    });

    // active clicked tab

    event.target.classList.add("active");

    // show category

    document.getElementById(category).classList.add("active");
}

const reveals = document.querySelectorAll("section");

window.addEventListener("scroll", () => {
    reveals.forEach((section) => {
        const top = section.getBoundingClientRect().top;

        if (top < window.innerHeight - 100) {
            section.classList.add("active");
        }
    });
});

const menuToggle = document.getElementById("menuToggle");

const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("active");
});

function showLoginPopup() {
    document.getElementById("loginPopup").style.display = "flex";
}

function closeLoginPopup() {
    document.getElementById("loginPopup").style.display = "none";
}
