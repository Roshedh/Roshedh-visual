document.addEventListener("DOMContentLoaded", () => {
    // Initialize Theme
    initTheme();

    // Initialize Shutter Loader
    initLoader(() => {
        // Once loader completes, initialize the rest of the site logic
        initSiteFeatures();
    });
});

/* ── 1. Theme Engine ────────────────────────────────────────────── */
function initTheme() {
    const themeToggleBtnDesktop = document.getElementById("theme-toggle-desktop");
    const themeToggleBtnMobile = document.getElementById("theme-toggle-mobile");
    
    const applyTheme = (theme) => {
        if (theme === "dark") {
            document.documentElement.classList.add("dark");
        } else {
            document.documentElement.classList.remove("dark");
        }
        updateThemeToggleIcons(theme);
    };

    const updateThemeToggleIcons = (theme) => {
        const desktopIcon = themeToggleBtnDesktop ? themeToggleBtnDesktop.querySelector("i") : null;
        const mobileIcon = themeToggleBtnMobile ? themeToggleBtnMobile.querySelector("i") : null;
        
        if (theme === "dark") {
            if (desktopIcon) {
                desktopIcon.setAttribute("data-lucide", "sun");
                desktopIcon.className = "h-3.5 w-3.5 text-primary";
            }
            if (mobileIcon) {
                mobileIcon.setAttribute("data-lucide", "sun");
                mobileIcon.className = "h-3.5 w-3.5 text-primary";
            }
        } else {
            if (desktopIcon) {
                desktopIcon.setAttribute("data-lucide", "moon");
                desktopIcon.className = "h-3.5 w-3.5 text-secondary";
            }
            if (mobileIcon) {
                mobileIcon.setAttribute("data-lucide", "moon");
                mobileIcon.className = "h-3.5 w-3.5 text-secondary";
            }
        }
        if (window.lucide) {
            window.lucide.createIcons();
        }
    };

    // Check saved theme or system preference
    const savedTheme = localStorage.getItem("theme");
    let currentTheme = "dark"; // Default is dark
    if (savedTheme) {
        currentTheme = savedTheme;
    } else {
        const systemPrefersDark = window.matchMedia("(prefers-color-scheme: dark)").matches;
        currentTheme = systemPrefersDark ? "dark" : "light";
    }
    applyTheme(currentTheme);

    const toggleTheme = () => {
        currentTheme = currentTheme === "dark" ? "light" : "dark";
        localStorage.setItem("theme", currentTheme);
        applyTheme(currentTheme);
    };

    if (themeToggleBtnDesktop) themeToggleBtnDesktop.addEventListener("click", toggleTheme);
    if (themeToggleBtnMobile) themeToggleBtnMobile.addEventListener("click", toggleTheme);
}

/* ── 2. Shutter Loader ───────────────────────────────────────────── */
const BOOT_LOGS = [
    "ROSHEDH_VISUALS_CORE_v1.0.0",
    "CALIBRATING OPTICAL SENSORS...",
    "STABILIZING GIMBAL SYSTEM...",
    "SYNCHRONIZING APERTURE...",
    "PARALLAX TRANSITION SYSTEM: READY",
    "ESTABLISHING COMMS TRANSMISSION LINK...",
    "ALL SYSTEMS OPERATIONAL"
];

function initLoader(onComplete) {
    const loader = document.getElementById("shutter-loader");
    if (!loader) {
        onComplete();
        return;
    }

    const progressText = document.getElementById("loader-progress-val");
    const logText = document.getElementById("loader-log-val");
    const leftShutter = document.getElementById("shutter-left");
    const rightShutter = document.getElementById("shutter-right");
    const shutterRing = document.getElementById("shutter-ring");

    const duration = 2200; // 2.2s
    const intervalTime = 30;
    const steps = duration / intervalTime;
    let currentStep = 0;

    const timer = setInterval(() => {
        currentStep++;
        const progress = Math.min(Math.floor((currentStep / steps) * 100), 100);
        
        if (progressText) {
            progressText.innerText = progress.toString().padStart(2, "0");
        }

        const logIndex = Math.min(
            Math.floor((progress / 100) * BOOT_LOGS.length),
            BOOT_LOGS.length - 1
        );
        if (logText) {
            logText.innerText = BOOT_LOGS[logIndex];
        }

        if (progress === 100) {
            clearInterval(timer);
            // Exit animation
            setTimeout(() => {
                if (leftShutter) leftShutter.classList.add("-translate-x-full");
                if (rightShutter) rightShutter.classList.add("translate-x-full");
                if (shutterRing) {
                    shutterRing.classList.add("scale-150", "opacity-0");
                }
                
                setTimeout(() => {
                    loader.style.display = "none";
                    const mainContent = document.getElementById("main-content");
                    if (mainContent) {
                        mainContent.classList.remove("opacity-0", "pointer-events-none");
                        mainContent.classList.add("opacity-100");
                    }
                    onComplete();
                }, 1000); // Shutter slide transition time
            }, 500);
        }
    }, intervalTime);
}

/* ── 3. Site Core Features ──────────────────────────────────────── */
function initSiteFeatures() {
    // 1. Setup Custom Cursor
    initCustomCursor();

    // 2. Setup Scroll listeners (Parallax / Header styles)
    initScrollEffects();

    // 3. Setup Magnetic items
    initMagnetics();

    // 4. Setup Glow cards
    initGlowCards();

    // 5. Setup Scroll reveals
    initScrollReveal();

    // 6. Setup Hero Slideshow
    initHeroSlideshow();

    // 7. Setup Portfolio tabs and interaction
    initPortfolio();

    // 8. Setup Contact transmission and toasts
    initContactForm();

    // Initialize icons
    if (window.lucide) {
        window.lucide.createIcons();
    }
}

/* ── 4. Interactive Custom Cursor ───────────────────────────────── */
function initCustomCursor() {
    // Disable on mobile/touch devices
    if (window.matchMedia("(hover: none) and (pointer: coarse)").matches || window.innerWidth < 768) {
        return;
    }
    const dot = document.getElementById("custom-cursor-dot");
    const ring = document.getElementById("custom-cursor-ring");
    if (!dot || !ring) return;

    let mouseX = -100;
    let mouseY = -100;
    let ringX = -100;
    let ringY = -100;
    let isRunning = false;
    let isHidden = true;
    let idleTimer;

    const startLoop = () => {
        if (isRunning) return;
        isRunning = true;
        
        const render = () => {
            ringX += (mouseX - ringX) * 0.15;
            ringY += (mouseY - ringY) * 0.15;
            ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;

            if (Math.abs(mouseX - ringX) > 0.5 || Math.abs(mouseY - ringY) > 0.5) {
                requestAnimationFrame(render);
            } else {
                isRunning = false;
            }
        };
        requestAnimationFrame(render);
    };

    const updateVisibility = () => {
        if (isHidden) {
            dot.style.opacity = "0";
            ring.style.opacity = "0";
        } else {
            dot.style.opacity = "1";
            ring.style.opacity = "1";
        }
    };

    window.addEventListener("mousemove", (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;

        if (isHidden) {
            isHidden = false;
            updateVisibility();
        }

        dot.style.transform = `translate3d(${mouseX}px, ${mouseY}px, 0)`;

        clearTimeout(idleTimer);
        startLoop();

        // Idle check
        idleTimer = setTimeout(() => {
            isRunning = false;
        }, 2000);
    });

    document.addEventListener("mouseleave", () => {
        isHidden = true;
        updateVisibility();
    });

    // Detect cursor hovers on interactive targets
    document.addEventListener("mouseover", (e) => {
        const target = e.target;
        if (!target) return;

        const interactive = target.closest("[data-cursor], a, button, [role='button']");
        if (interactive) {
            ring.classList.add("cursor-hovered");
            const cursorText = interactive.getAttribute("data-cursor");
            const ringSpan = ring.querySelector("span");
            if (cursorText && ringSpan) {
                ringSpan.innerText = cursorText;
                ringSpan.style.display = "block";
            }
        } else {
            ring.classList.remove("cursor-hovered");
            const ringSpan = ring.querySelector("span");
            if (ringSpan) {
                ringSpan.innerText = "";
                ringSpan.style.display = "none";
            }
        }
    });
}

/* ── 5. Scroll / Navbar / Parallax Effects ────────────────────────── */
function initScrollEffects() {
    const nav = document.getElementById("navigation-bar");
    
    // Set initial scrollbar track bg
    document.documentElement.style.setProperty("--scrollbar-track-bg", "rgba(0, 0, 0, 0.95)");

    // Smooth scroll for nav anchors
    document.querySelectorAll("[data-scroll-to]").forEach(trigger => {
        trigger.addEventListener("click", (e) => {
            e.preventDefault();
            const targetId = trigger.getAttribute("data-scroll-to");
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({ behavior: "smooth" });
            }
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById("mobile-menu");
            if (mobileMenu && !mobileMenu.classList.contains("hidden")) {
                toggleMobileMenu();
            }
        });
    });

    // Mobile menu toggle
    const menuBtn = document.getElementById("menu-toggle-btn");
    if (menuBtn) {
        menuBtn.addEventListener("click", toggleMobileMenu);
    }

    function toggleMobileMenu() {
        const mobileMenu = document.getElementById("mobile-menu");
        const menuBtn = document.getElementById("menu-toggle-btn");
        if (!mobileMenu || !menuBtn) return;
        
        const isClosed = mobileMenu.classList.contains("hidden");
        const icon = menuBtn.querySelector("i");
        
        if (isClosed) {
            mobileMenu.classList.remove("hidden");
            if (icon) icon.setAttribute("data-lucide", "x");
        } else {
            mobileMenu.classList.add("hidden");
            if (icon) icon.setAttribute("data-lucide", "menu");
        }
        if (window.lucide) window.lucide.createIcons();
    }

    // Scroll listeners for Parallax and Navbar class swaps
    const bgWashPrimary = document.getElementById("bg-wash-primary");
    const bgWashSecondary = document.getElementById("bg-wash-secondary");
    const bgWashAccent = document.getElementById("bg-wash-accent");
    const bgDotGrid = document.getElementById("bg-dot-grid");
    const bgLineGrid = document.getElementById("bg-line-grid");
    
    // Parallax geometric shapes
    const geoContainers = document.querySelectorAll(".geo-shape-container");

    let ticking = false;

    window.addEventListener("scroll", () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                const scrollY = window.scrollY;
                
                // Navbar visual toggle
                const isScrolled = scrollY > 50;
                if (nav) {
                    if (isScrolled) {
                        nav.className = "fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-background/60 backdrop-blur-xl border-b border-border shadow-2xl py-3";
                        // Logo button font colors
                        const logo = nav.querySelector(".nav-logo");
                        if (logo) logo.className = "nav-logo text-base font-bold tracking-[0.2em] font-mono flex items-center gap-2.5 transition-colors duration-300 text-foreground";
                        // Menu lists
                        const dMenu = nav.querySelector(".desktop-menu-list");
                        if (dMenu) dMenu.className = "desktop-menu-list hidden md:flex items-center gap-8 font-mono text-[11px] tracking-[0.15em] uppercase transition-colors duration-300 text-muted-foreground";
                        // Toggler borders
                        const themeToggles = nav.querySelectorAll(".theme-toggle-border");
                        themeToggles.forEach(t => t.className = "theme-toggle-border p-2.5 rounded-full border bg-muted/40 hover:bg-muted transition-all duration-300 cursor-pointer border-border text-foreground");
                        // Mobile burger
                        if (menuBtn) menuBtn.className = "border transition-all duration-300 text-foreground border-border hover:bg-muted p-2 rounded-md";
                    } else {
                        nav.className = "fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-transparent py-5";
                        const logo = nav.querySelector(".nav-logo");
                        if (logo) logo.className = "nav-logo text-base font-bold tracking-[0.2em] font-mono flex items-center gap-2.5 transition-colors duration-300 text-white";
                        const dMenu = nav.querySelector(".desktop-menu-list");
                        if (dMenu) dMenu.className = "desktop-menu-list hidden md:flex items-center gap-8 font-mono text-[11px] tracking-[0.15em] uppercase transition-colors duration-300 text-white/80";
                        const themeToggles = nav.querySelectorAll(".theme-toggle-border");
                        themeToggles.forEach(t => t.className = "theme-toggle-border p-2.5 rounded-full border bg-muted/40 hover:bg-muted transition-all duration-300 cursor-pointer border-white/20 text-white");
                        if (menuBtn) menuBtn.className = "border transition-all duration-300 text-white border-white/20 hover:bg-white/5 p-2 rounded-md";
                    }
                }

                // Scrollbar background update
                document.documentElement.style.setProperty(
                    "--scrollbar-track-bg",
                    isScrolled ? "transparent" : "rgba(0, 0, 0, 0.95)"
                );

                // Background gradient washes parallax
                if (bgWashPrimary) {
                    bgWashPrimary.style.transform = `translate3d(${scrollY * 0.03}px, ${scrollY * 0.03}px, 0)`;
                }
                if (bgWashSecondary) {
                    bgWashSecondary.style.transform = `translate3d(${-scrollY * 0.03}px, ${-scrollY * 0.03}px, 0)`;
                }
                if (bgWashAccent) {
                    bgWashAccent.style.transform = `translate3d(0, ${scrollY * 0.025}px, 0)`;
                }
                if (bgDotGrid) {
                    bgDotGrid.style.transform = `translate3d(0, ${scrollY * 0.015}px, 0)`;
                }
                if (bgLineGrid) {
                    bgLineGrid.style.transform = `translate3d(0, ${scrollY * 0.008}px, 0)`;
                }

                // Geometric shapes parallax
                geoContainers.forEach(container => {
                    const parallaxFactor = parseFloat(container.getAttribute("data-parallax") || "0.02");
                    const py = scrollY * parallaxFactor;
                    const rotation = container.getAttribute("data-rotation") || "0";
                    container.style.transform = `translate3d(0, -${py}px, 0) rotate(${rotation}deg)`;
                });

                ticking = false;
            });
            ticking = true;
        }
    });
}

/* ── 6. Magnetic Elements ───────────────────────────────────────── */
function initMagnetics() {
    if (window.matchMedia("(hover: none) and (pointer: coarse)").matches || window.innerWidth < 768) {
        return;
    }
    document.querySelectorAll(".magnetic").forEach(container => {
        const child = container.firstElementChild;
        if (!child) return;

        const range = parseInt(container.getAttribute("data-range") || "60");
        const strength = parseFloat(container.getAttribute("data-strength") || "0.35");

        const handleMouseMove = (e) => {
            const rect = container.getBoundingClientRect();
            const centerX = rect.left + rect.width / 2;
            const centerY = rect.top + rect.height / 2;
            
            const distanceX = e.clientX - centerX;
            const distanceY = e.clientY - centerY;
            const distance = Math.hypot(distanceX, distanceY);

            if (distance < range) {
                const pullX = distanceX * strength;
                const pullY = distanceY * strength;
                child.style.transform = `translate3d(${pullX}px, ${pullY}px, 0)`;
                child.style.transition = "transform 0.1s cubic-bezier(0.25, 1, 0.5, 1)";
            } else {
                resetTranslation();
            }
        };

        const resetTranslation = () => {
            child.style.transform = "translate3d(0px, 0px, 0px)";
            child.style.transition = "transform 0.5s cubic-bezier(0.25, 1, 0.5, 1)";
        };

        window.addEventListener("mousemove", handleMouseMove);
        container.addEventListener("mouseleave", resetTranslation);
    });
}

/* ── 7. Glow Cards ──────────────────────────────────────────────── */
function initGlowCards() {
    document.querySelectorAll(".glow-card").forEach(card => {
        card.addEventListener("mousemove", (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            card.style.setProperty("--mouse-x", `${x}px`);
            card.style.setProperty("--mouse-y", `${y}px`);
        });
    });
}

/* ── 8. Scroll Reveal Animations ────────────────────────────────── */
function initScrollReveal() {
    const reveals = document.querySelectorAll(".scroll-reveal");
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                el.classList.add("reveal-visible");
                observer.unobserve(el); // Only run once
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    });

    reveals.forEach(el => observer.observe(el));
}

/* ── 9. Hero Slideshow ──────────────────────────────────────────── */
function initHeroSlideshow() {
    const slides = document.querySelectorAll(".hero-background-slide");
    if (slides.length === 0) return;

    let currentSlide = 0;

    setInterval(() => {
        // Fade out current slide image
        const currentEl = slides[currentSlide];
        if (currentEl) {
            currentEl.classList.remove("opacity-80");
            currentEl.classList.add("opacity-0");
            const innerImg = currentEl.querySelector(".hero-bg-image");
            if (innerImg) {
                innerImg.classList.remove("scale-105");
                innerImg.classList.add("scale-100");
            }
        }

        // Increment slide
        currentSlide = (currentSlide + 1) % slides.length;

        // Fade in new slide image
        const nextEl = slides[currentSlide];
        if (nextEl) {
            nextEl.classList.remove("opacity-0");
            nextEl.classList.add("opacity-80");
            const innerImg = nextEl.querySelector(".hero-bg-image");
            if (innerImg) {
                innerImg.classList.remove("scale-100");
                innerImg.classList.add("scale-105");
            }
        }
    }, 5500);
}

/* ── 10. Portfolio System (Tabs, Modal Lightboxes) ──────────────── */
function initPortfolio() {
    // 1. Tabs Switcher
    const tabsList = document.querySelectorAll("[data-tab-target]");
    const tabsContents = document.querySelectorAll("[data-tab-pane]");

    tabsList.forEach(trigger => {
        trigger.addEventListener("click", () => {
            const targetVal = trigger.getAttribute("data-tab-target");
            
            // Toggle active classes on buttons
            tabsList.forEach(btn => {
                btn.classList.remove("tab-active-primary", "tab-active-secondary", "tab-active-default");
                btn.removeAttribute("data-state");
            });

            if (targetVal === "photography") {
                trigger.classList.add("tab-active-primary");
            } else if (targetVal === "videography") {
                trigger.classList.add("tab-active-secondary");
            } else {
                trigger.classList.add("tab-active-default");
            }
            trigger.setAttribute("data-state", "active");

            // Hide/Show panes
            tabsContents.forEach(pane => {
                if (pane.getAttribute("data-tab-pane") === targetVal) {
                    pane.classList.remove("hidden");
                } else {
                    pane.classList.add("hidden");
                }
            });
        });
    });

    // 2. Videography Hover Play/Reset Preview
    const hoverVideos = document.querySelectorAll(".videography-card video");
    hoverVideos.forEach(video => {
        const card = video.closest(".videography-card");
        if (!card) return;

        card.addEventListener("mouseenter", () => {
            video.play().catch(() => {});
        });

        card.addEventListener("mouseleave", () => {
            video.pause();
            video.currentTime = 0;
        });
    });

    // 3. Photography Lightbox Modal
    const photoGridItems = document.querySelectorAll(".photography-grid-item");
    const photoLightbox = document.getElementById("photo-lightbox");
    const photoLightboxImg = document.getElementById("photo-lightbox-img");
    const photoLightboxTitle = document.getElementById("photo-lightbox-title");
    const photoLightboxCategory = document.getElementById("photo-lightbox-category");
    const photoLightboxExif = document.getElementById("photo-lightbox-exif");
    const photoLightboxCount = document.getElementById("photo-lightbox-count");
    
    const closePhotoBtn = document.getElementById("close-photo-lightbox");
    const prevPhotoBtn = document.getElementById("prev-photo-lightbox");
    const nextPhotoBtn = document.getElementById("next-photo-lightbox");

    let currentPhotoIndex = null;

    const openPhotoLightbox = (idx) => {
        currentPhotoIndex = idx;
        const item = photoGridItems[idx];
        if (!item) return;

        const src = item.getAttribute("data-src");
        const title = item.getAttribute("data-title");
        const category = item.getAttribute("data-category");
        const exif = item.getAttribute("data-exif");

        if (photoLightboxImg) photoLightboxImg.src = src;
        if (photoLightboxTitle) photoLightboxTitle.innerText = title;
        if (photoLightboxCategory) photoLightboxCategory.innerText = category;
        if (photoLightboxExif) photoLightboxExif.innerText = exif;
        if (photoLightboxCount) photoLightboxCount.innerText = `FILE_NODE: ${idx + 1} / ${photoGridItems.length}`;

        if (photoLightbox) photoLightbox.classList.remove("hidden");
    };

    const closePhotoLightbox = () => {
        if (photoLightbox) photoLightbox.classList.add("hidden");
        currentPhotoIndex = null;
    };

    const prevPhoto = () => {
        if (currentPhotoIndex === null) return;
        let newIdx = currentPhotoIndex - 1;
        if (newIdx < 0) newIdx = photoGridItems.length - 1;
        openPhotoLightbox(newIdx);
    };

    const nextPhoto = () => {
        if (currentPhotoIndex === null) return;
        let newIdx = (currentPhotoIndex + 1) % photoGridItems.length;
        openPhotoLightbox(newIdx);
    };

    photoGridItems.forEach((item, idx) => {
        item.addEventListener("click", () => openPhotoLightbox(idx));
    });

    if (closePhotoBtn) closePhotoBtn.addEventListener("click", closePhotoLightbox);
    if (prevPhotoBtn) prevPhotoBtn.addEventListener("click", prevPhoto);
    if (nextPhotoBtn) nextPhotoBtn.addEventListener("click", nextPhoto);

    // Keyboard navigation
    window.addEventListener("keydown", (e) => {
        if (!photoLightbox || photoLightbox.classList.contains("hidden")) return;
        if (e.key === "Escape") closePhotoLightbox();
        if (e.key === "ArrowRight") nextPhoto();
        if (e.key === "ArrowLeft") prevPhoto();
    });

    // Touch Swipe Navigation & Backdrop tap to close for mobile
    let touchStartX = 0;
    let touchEndX = 0;
    let touchStartY = 0;
    let touchEndY = 0;

    if (photoLightbox) {
        photoLightbox.addEventListener("touchstart", (e) => {
            touchStartX = e.changedTouches[0].screenX;
            touchStartY = e.changedTouches[0].screenY;
        }, { passive: true });

        photoLightbox.addEventListener("touchend", (e) => {
            touchEndX = e.changedTouches[0].screenX;
            touchEndY = e.changedTouches[0].screenY;
            handlePhotoSwipe();
        }, { passive: true });

        // Close on background click/tap outside image and controls
        photoLightbox.addEventListener("click", (e) => {
            if (e.target === photoLightbox || e.target.id === "photo-lightbox") {
                closePhotoLightbox();
            }
        });
    }

    function handlePhotoSwipe() {
        const diffX = touchEndX - touchStartX;
        const diffY = touchEndY - touchStartY;
        // Check horizontal swipe gesture
        if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
            if (diffX < 0) {
                nextPhoto(); // Swipe left -> next
            } else {
                prevPhoto(); // Swipe right -> prev
            }
        }
    }

    // 4. Custom Videography Lightbox Video Engine
    const videoGridItems = document.querySelectorAll(".videography-grid-item");
    const videoLightbox = document.getElementById("video-lightbox");
    const videoElement = document.getElementById("video-lightbox-element");
    const videoTitleEl = document.getElementById("video-lightbox-title");
    const closeVideoBtn = document.getElementById("close-video-lightbox");
    
    // Custom controls elements
    const playPauseBtn = document.getElementById("video-control-play");
    const muteToggleBtn = document.getElementById("video-control-mute");
    const timelineBar = document.getElementById("video-control-timeline");
    const timelineProgress = document.getElementById("video-control-progress");
    const inVideoOverlay = document.getElementById("video-in-overlay");

    const openVideoLightbox = (src, title) => {
        if (!videoLightbox || !videoElement) return;

        videoElement.src = src;
        if (videoTitleEl) videoTitleEl.innerText = `MEDIA PLAYBACK: ${title}`;
        videoLightbox.classList.remove("hidden");
        
        // Reset playback states
        videoElement.muted = false;
        videoElement.play().catch(() => {});
        updatePlayState(true);
        updateMuteState(false);
    };

    const closeVideoLightbox = () => {
        if (!videoLightbox || !videoElement) return;
        videoElement.pause();
        videoElement.src = "";
        videoLightbox.classList.add("hidden");
    };

    const updatePlayState = (isPlaying) => {
        if (!playPauseBtn) return;
        playPauseBtn.innerText = isPlaying ? "PAUSE" : "PLAY";
        if (inVideoOverlay) {
            inVideoOverlay.style.display = isPlaying ? "none" : "flex";
        }
    };

    const updateMuteState = (isMuted) => {
        if (!muteToggleBtn) return;
        const icon = muteToggleBtn.querySelector("i");
        if (icon) {
            icon.setAttribute("data-lucide", isMuted ? "volume-x" : "volume-2");
            if (window.lucide) window.lucide.createIcons();
        }
    };

    videoGridItems.forEach(item => {
        item.addEventListener("click", () => {
            const src = item.getAttribute("data-src");
            const title = item.getAttribute("data-title");
            openVideoLightbox(src, title);
        });
    });

    if (closeVideoBtn) closeVideoBtn.addEventListener("click", closeVideoLightbox);
    
    // Close video lightbox on background tap/click or escape
    if (videoLightbox) {
        videoLightbox.addEventListener("click", (e) => {
            if (e.target === videoLightbox) {
                closeVideoLightbox();
            }
        });
    }
    window.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && videoLightbox && !videoLightbox.classList.contains("hidden")) {
            closeVideoLightbox();
        }
    });

    if (videoElement) {
        // Toggle play on video click
        videoElement.addEventListener("click", () => {
            if (videoElement.paused) {
                videoElement.play().catch(() => {});
                updatePlayState(true);
            } else {
                videoElement.pause();
                updatePlayState(false);
            }
        });

        // Time updates
        videoElement.addEventListener("timeupdate", () => {
            const progress = (videoElement.currentTime / videoElement.duration) * 100 || 0;
            if (timelineProgress) {
                timelineProgress.style.width = `${progress}%`;
            }
        });

        // End of video resets overlay
        videoElement.addEventListener("ended", () => {
            updatePlayState(false);
        });
    }

    if (playPauseBtn && videoElement) {
        playPauseBtn.addEventListener("click", () => {
            if (videoElement.paused) {
                videoElement.play().catch(() => {});
                updatePlayState(true);
            } else {
                videoElement.pause();
                updatePlayState(false);
            }
        });
    }

    if (inVideoOverlay && videoElement) {
        inVideoOverlay.addEventListener("click", () => {
            videoElement.play().catch(() => {});
            updatePlayState(true);
        });
    }

    if (muteToggleBtn && videoElement) {
        muteToggleBtn.addEventListener("click", () => {
            videoElement.muted = !videoElement.muted;
            updateMuteState(videoElement.muted);
        });
    }

    if (timelineBar && videoElement) {
        timelineBar.addEventListener("click", (e) => {
            const rect = timelineBar.getBoundingClientRect();
            const clickX = e.clientX - rect.left;
            const width = rect.width;
            const newTime = (clickX / width) * videoElement.duration;
            videoElement.currentTime = newTime;
        });
    }
}

/* ── 11. Contact Form submission & toasts ────────────────────────── */
function initContactForm() {
    const form = document.getElementById("contact-message-form");
    if (!form) return;

    // Field highlight states
    const inputs = form.querySelectorAll("input, textarea");
    inputs.forEach(input => {
        const streamLabel = input.parentElement.querySelector(".active-stream-label");
        input.addEventListener("focus", () => {
            if (streamLabel) streamLabel.style.opacity = "1";
        });
        input.addEventListener("blur", () => {
            if (streamLabel) streamLabel.style.opacity = "0";
        });
    });

    const submitBtn = form.querySelector("button[type='submit']");
    const submitBtnText = submitBtn ? submitBtn.querySelector("span") : null;
    const submitIcon = submitBtn ? submitBtn.querySelector("i") : null;

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        
        const nameVal = form.name.value.trim();
        const emailVal = form.email.value.trim();
        const subjectVal = form.subject.value.trim();
        const messageVal = form.message.value.trim();

        if (!nameVal || !emailVal || !messageVal) {
            showToast("error", "ERROR: Payload incomplete. Fill required streams.");
            return;
        }

        // Set state to transmitting
        if (submitBtn) submitBtn.disabled = true;
        if (submitBtnText) submitBtnText.innerText = "TRANSMITTING...";
        if (submitIcon) submitIcon.classList.add("animate-bounce");

        try {
            const response = await fetch("https://formsubmit.co/ajax/roshrosh881@gmail.com", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                body: JSON.stringify({
                    name: nameVal,
                    email: emailVal,
                    subject: subjectVal,
                    message: messageVal
                })
            });

            const result = await response.json();

            if (response.ok && (result.success === "true" || result.success === true || result.success)) {
                showToast("success", "TRANSMISSION COMPLETED (Status: 200 OK)", "Your message has been dispatched successfully via FormSubmit.");
                form.reset();
            } else {
                showToast("error", "ERROR: Transmission failed", result.message || "An unknown error occurred during dispatch.");
            }
        } catch (error) {
            console.error("Transmission error:", error);
            showToast("error", "ERROR: Connection offline", "Failed to connect to the mail router endpoint.");
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            if (submitBtnText) submitBtnText.innerText = "EXECUTE TRANSMISSION";
            if (submitIcon) submitIcon.classList.remove("animate-bounce");
        }
    });
}

/* ── 12. Custom Toast System ─────────────────────────────────────── */
function showToast(type, title, description = "") {
    // Create toast container if not exists
    let toastContainer = document.getElementById("custom-toast-container");
    if (!toastContainer) {
        toastContainer = document.createElement("div");
        toastContainer.id = "custom-toast-container";
        toastContainer.className = "fixed bottom-6 right-6 z-[99999] flex flex-col gap-3 max-w-sm w-full pointer-events-none";
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement("div");
    // Styling classes matching sonner / dark theme aesthetics
    toast.className = `p-4 rounded-xl border bg-black/90 backdrop-blur-md shadow-2xl transition-all duration-300 translate-x-12 opacity-0 pointer-events-auto flex flex-col gap-1 font-mono text-xs select-none ${
        type === "success" 
            ? "border-secondary/40 text-white" 
            : "border-primary/40 text-white"
    }`;

    // Header indicator
    const header = document.createElement("div");
    header.className = "flex items-center justify-between font-semibold gap-2";
    
    const titleText = document.createElement("span");
    titleText.innerText = title;
    titleText.className = type === "success" ? "text-secondary" : "text-primary";
    header.appendChild(titleText);

    // Close button
    const closeBtn = document.createElement("button");
    closeBtn.innerText = "×";
    closeBtn.className = "text-muted-foreground hover:text-white text-base leading-none font-bold transition-colors";
    closeBtn.addEventListener("click", () => {
        toast.classList.remove("translate-x-0", "opacity-100");
        toast.classList.add("translate-x-12", "opacity-0");
        setTimeout(() => toast.remove(), 300);
    });
    header.appendChild(closeBtn);
    toast.appendChild(header);

    if (description) {
        const descEl = document.createElement("div");
        descEl.innerText = description;
        descEl.className = "text-[10px] text-muted-foreground leading-normal mt-0.5";
        toast.appendChild(descEl);
    }

    toastContainer.appendChild(toast);

    // Trigger transition
    requestAnimationFrame(() => {
        toast.classList.remove("translate-x-12", "opacity-0");
        toast.classList.add("translate-x-0", "opacity-100");
    });

    // Auto dismiss after 5 seconds
    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.remove("translate-x-0", "opacity-100");
            toast.classList.add("translate-x-12", "opacity-0");
            setTimeout(() => toast.remove(), 300);
        }
    }, 5000);
}

// ── 13. Application Security Hardening ────────────────────────────── 
// Disable context menu and key combination inspection
document.addEventListener('contextmenu', e => e.preventDefault());

document.addEventListener('keydown', e => {
    // Disable F12
    if (e.key === 'F12') {
        e.preventDefault();
    }
    // Disable Ctrl+Shift+I (inspect), Ctrl+Shift+J (console), Ctrl+Shift+C (element select)
    if (e.ctrlKey && e.shiftKey && (e.key === 'I' || e.key === 'J' || e.key === 'C' || e.key === 'i' || e.key === 'j' || e.key === 'c')) {
        e.preventDefault();
    }
    // Disable Ctrl+U (view source)
    if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
        e.preventDefault();
    }
    // Disable Ctrl+S (save page)
    if (e.ctrlKey && (e.key === 's' || e.key === 'S')) {
        e.preventDefault();
    }
});

// Production debugger trap loop (only active outside local environments)
if (window.location.hostname !== 'localhost' && window.location.hostname !== '127.0.0.1') {
    setInterval(() => {
        debugger;
    }, 50);
}
