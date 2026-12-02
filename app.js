document.addEventListener("DOMContentLoaded", function () {
    var changed = false;
    var forms = document.querySelectorAll(".dirty-form");
    var sidebarToggle = document.querySelector(".sidebar-toggle");

    if (sidebarToggle) {
        sidebarToggle.addEventListener("click", function () {
            if (window.matchMedia("(max-width: 640px)").matches) {
                document.body.classList.toggle("mobile-nav-open");
                var mobileMenuOpen = document.body.classList.contains("mobile-nav-open");
                sidebarToggle.setAttribute(
                    "aria-expanded",
                    mobileMenuOpen ? "true" : "false"
                );
                sidebarToggle.setAttribute("aria-label", mobileMenuOpen ? "Tutup menu" : "Buka menu");
            } else {
                document.body.classList.toggle("sidebar-collapsed");
                var sidebarCollapsed = document.body.classList.contains("sidebar-collapsed");
                sidebarToggle.setAttribute(
                    "aria-expanded",
                    sidebarCollapsed ? "false" : "true"
                );
                sidebarToggle.setAttribute("aria-label", sidebarCollapsed ? "Perluas navigasi" : "Ciutkan navigasi");
            }
        });
    }

    forms.forEach(function (form) {
        form.addEventListener("input", function () {
            changed = true;
        });
        form.addEventListener("change", function () {
            changed = true;
        });
        form.addEventListener("submit", function () {
            changed = false;
        });
    });

    window.addEventListener("beforeunload", function (event) {
        if (changed) {
            event.preventDefault();
            event.returnValue = "";
        }
    });

    document.querySelectorAll(".notice-close").forEach(function (button) {
        button.addEventListener("click", function () {
            var notice = button.closest(".notice");
            if (notice) {
                notice.remove();
            }
        });
    });
});
