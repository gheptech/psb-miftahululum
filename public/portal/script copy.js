document.addEventListener("DOMContentLoaded", () => {
    // Navbar Scroll Effect
    // const navbar = document.getElementById("mainNav");

    // window.addEventListener("scroll", () => {
    //     if (window.scrollY > 50) {
    //         navbar.classList.add("scrolled");
    //     } else {
    //         navbar.classList.remove("scrolled");
    //     }
    // });

    // // Initial check for scroll position on page load
    // if (window.scrollY > 50) {
    //     navbar.classList.add("scrolled");
    // }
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

    const revealCallback = (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("active");
                // Optional: Stop observing once revealed
                // observer.unobserve(entry.target);
            }
        });
    };

    const revealOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px",
    };

    const revealObserver = new IntersectionObserver(
        revealCallback,
        revealOptions,
    );

    revealElements.forEach((el) => {
        revealObserver.observe(el);
    });

    // Counter Animation
    const counters = document.querySelectorAll(".counter");
    let hasCounted = false;

    const countUp = () => {
        counters.forEach((counter) => {
            const target = +counter.getAttribute("data-target");
            const duration = 2000; // ms
            const increment = target / (duration / 16); // 60fps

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

    // Use Intersection Observer to trigger counter when visible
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
                // Offset for fixed navbar
                const navbarHeight =
                    document.querySelector(".navbar").offsetHeight;
                const targetPosition =
                    targetElement.getBoundingClientRect().top +
                    window.pageYOffset -
                    navbarHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: "smooth",
                });

                // Close mobile menu if open
                const navbarCollapse = document.getElementById("navbarNav");
                if (navbarCollapse.classList.contains("show")) {
                    const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                    bsCollapse.hide();
                }
            }
        });
    });

    // Clone marquee content for seamless looping
    const marqueeContent = document.querySelector(".marquee-content");
    if (marqueeContent) {
        const clone = marqueeContent.cloneNode(true);
        document.querySelector(".marquee-wrapper").appendChild(clone);

        // Update CSS to animate both
        const wrapper = document.querySelector(".marquee-wrapper");
        wrapper.style.display = "flex";
    }

    // Status Check Form Logic (Mock)
    const statusForm = document.getElementById("statusForm");
    if (statusForm) {
        statusForm.addEventListener("submit", (e) => {
            e.preventDefault();
            const btnText = document.getElementById("btnText");
            const btnSpinner = document.getElementById("btnSpinner");
            const resultContainer = document.getElementById("resultContainer");
            const regNumber = document.getElementById("regNumber").value;
            const resNoHeader = document.getElementById("resNoHeader");

            // Show Loading
            btnText.classList.add("d-none");
            btnSpinner.classList.remove("d-none");
            resultContainer.classList.add("d-none");

            // Simulate API Call
            setTimeout(() => {
                // Hide Loading
                btnText.classList.remove("d-none");
                btnSpinner.classList.add("d-none");

                // Update Mock Data
                if (resNoHeader)
                    resNoHeader.innerText = regNumber || "332101234567890";

                // Show Result
                resultContainer.classList.remove("d-none");
                // Re-trigger animation
                const revealEls =
                    resultContainer.querySelectorAll(".reveal-up");
                revealEls.forEach((el) => {
                    el.classList.remove("active");
                    setTimeout(() => el.classList.add("active"), 50);
                });

                // Scroll to result
                resultContainer.scrollIntoView({
                    behavior: "smooth",
                    block: "nearest",
                });
            }, 1500);
        });
    }

    // Show/Hide Password Toggle
    const togglePasswords = document.querySelectorAll(".toggle-password");
    if (togglePasswords.length > 0) {
        togglePasswords.forEach((toggle) => {
            toggle.addEventListener("click", function () {
                const input = this.previousElementSibling;
                const icon = this.querySelector("i");

                if (input.type === "password") {
                    input.type = "text";
                    icon.classList.remove("fa-eye-slash");
                    icon.classList.add("fa-eye");
                } else {
                    input.type = "password";
                    icon.classList.remove("fa-eye");
                    icon.classList.add("fa-eye-slash");
                }
            });
        });
    }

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
            window.scrollTo({
                top: 0,
                behavior: "smooth",
            });
        });
    }
});
