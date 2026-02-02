const buttons = document.querySelectorAll(".menu-btn");
const sections = document.querySelectorAll(".content-box");

buttons.forEach(function(button) {
    button.addEventListener("click", function() {

        if (button.classList.contains("logout")) {
            window.location.href = "login.html";
            return;
        }

        buttons.forEach(function(btn) {
            btn.classList.remove("active-btn");
        });

        sections.forEach(function(section) {
            section.classList.remove("active");
        });
        button.classList.add("active-btn");

        const target = button.getAttribute("data-target");
        if (target) {
            document.getElementById(target).classList.add("active");
        }
    });
});
