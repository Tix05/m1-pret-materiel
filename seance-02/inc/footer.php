<footer class="border-t mt-20 p-4">
    <p class="text-center text-sm text-gray-500">© 2026 ITUniversity</p>
</footer>
<script>
    const bouton = document.getElementById("theme-toggle");

    if (localStorage.getItem("theme") === "dark") {
        document.documentElement.classList.add("dark");
    }

    function actualiserBouton() {
        const sombre = document.documentElement.classList.contains("dark");
        bouton.textContent = sombre ? "Mode clair" : "Mode sombre";
    }

    actualiserBouton();

    bouton.addEventListener("click", function() {
        const sombre = document.documentElement.classList.toggle("dark");
        localStorage.setItem("theme", sombre ? "dark" : "light");
        actualiserBouton();
    });
</script>
</body>