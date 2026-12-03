const open = document.getElementById("openBtn");
const close = document.getElementById("closeBtn");
const burger = document.getElementById("sideNav");

open.addEventListener('click', function() {
    burger.classList.add("open");
    open.setAttribute("aria-expanded", "true");
});

close.addEventListener('click', function() {
    burger.classList.remove("open");
    open.setAttribute("aria-expanded", "false");
});