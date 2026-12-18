document.addEventListener("DOMContentLoaded", () => {
    // Navbar Scroll Effect
    const navbar = document.getElementById("mainNav");
    if (navbar) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 50) {
                navbar.classList.add("scrolled");
            } else {
                navbar.classList.remove("scrolled");
            }
        });
        if (window.scrollY > 50) {
            navbar.classList.add("scrolled");
        }
    }

    // Scroll Reveal Animation
    const revealElements = document.querySelectorAll(
        ".reveal-up, .reveal-left, .reveal-right",
    );
    if (revealElements.length > 0) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("active");
                    }
                });
            },
            { threshold: 0.15, rootMargin: "0px 0px -50px 0px" },
        );
        revealElements.forEach((el) => revealObserver.observe(el));
    }

    // Counter Animation
    const counters = document.querySelectorAll(".counter");
    let hasCounted = false;
    const countUp = () => {
        counters.forEach((counter) => {
            const target = +counter.getAttribute("data-target");
            const duration = 2000;
            const increment = target / (duration / 16);
            let current = 0;
            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.innerText =
                        Math.ceil(current).toLocaleString("id-ID");
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.innerText = target.toLocaleString("id-ID");
                }
            };
            updateCounter();
        });
    };
    const statsSection = document.querySelector(".stats-section");
    if (statsSection) {
        const statsObserver = new IntersectionObserver(
            (entries) => {
                if (entries[0].isIntersecting && !hasCounted) {
                    countUp();
                    hasCounted = true;
                }
            },
            { threshold: 0.5 },
        );
        statsObserver.observe(statsSection);
    }

    // Smooth Scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", function (e) {
            e.preventDefault();
            const targetId = this.getAttribute("href");
            if (targetId === "#") return;
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const navbarEl = document.querySelector(".navbar");
                const navbarHeight = navbarEl ? navbarEl.offsetHeight : 0;
                const targetPosition =
                    targetElement.getBoundingClientRect().top +
                    window.pageYOffset -
                    navbarHeight;
                window.scrollTo({ top: targetPosition, behavior: "smooth" });

                const navbarCollapse = document.getElementById("navbarNav");
                if (
                    navbarCollapse &&
                    navbarCollapse.classList.contains("show")
                ) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            }
        });
    });

    // Clone marquee content
    const marqueeContent = document.querySelector(".marquee-content");
    const marqueeWrapper = document.querySelector(".marquee-wrapper");
    if (marqueeContent && marqueeWrapper) {
        const clone = marqueeContent.cloneNode(true);
        marqueeWrapper.appendChild(clone);
        marqueeWrapper.style.display = "flex";
    }

    // Status Check Form Logic
    // const statusForm = document.getElementById("statusForm");
    // if (statusForm) {
    //     statusForm.addEventListener("submit", (e) => {
    //         e.preventDefault();
    //         const btnText = document.getElementById("btnText");
    //         const btnSpinner = document.getElementById("btnSpinner");
    //         const resultContainer = document.getElementById("resultContainer");
    //         const regNumber = document.getElementById("regNumber")?.value;
    //         const resNoHeader = document.getElementById("resNoHeader");

    //         if (btnText && btnSpinner && resultContainer) {
    //             btnText.classList.add("d-none");
    //             btnSpinner.classList.remove("d-none");
    //             resultContainer.classList.add("d-none");

    //             setTimeout(() => {
    //                 btnText.classList.remove("d-none");
    //                 btnSpinner.classList.add("d-none");
    //                 if (resNoHeader)
    //                     resNoHeader.innerText = regNumber || "332101234567890";
    //                 resultContainer.classList.remove("d-none");
    //                 const revealEls =
    //                     resultContainer.querySelectorAll(".reveal-up");
    //                 revealEls.forEach((el) => {
    //                     el.classList.remove("active");
    //                     setTimeout(() => el.classList.add("active"), 50);
    //                 });
    //                 resultContainer.scrollIntoView({
    //                     behavior: "smooth",
    //                     block: "nearest",
    //                 });
    //             }, 1500);
    //         }
    //     });
    // }

    // Show/Hide Password Toggle (event delegation → aman walau DOM berubah)
    document.addEventListener("click", function (e) {
        const toggle = e.target.closest(".toggle-password");
        if (toggle) {
            const group = toggle.closest(".input-group");
            const input = group.querySelector(".password-field");
            const icon = toggle.querySelector("i");

            if (input && icon) {
                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.replace("fa-eye-slash", "fa-eye");
                } else {
                    input.type = "password";
                    icon.classList.replace("fa-eye", "fa-eye-slash");
                }
            }
        }
    });

    // Back to Top Button
    const backToTopBtn = document.getElementById("backToTop");
    if (backToTopBtn) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                backToTopBtn.classList.add("show");
            } else {
                backToTopBtn.classList.remove("show");
            }
        });
        backToTopBtn.addEventListener("click", (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    }
});
