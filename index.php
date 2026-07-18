<?php
// Seeded PRNG for background placement matching React implementation
function randRange(&$seedVal, $min, $max) {
    $seedVal = ($seedVal * 9301 + 49297) % 233280;
    $x = $seedVal / 233280.0;
    return $min + $x * ($max - $min);
}
function randInt(&$seedVal, $min, $max) {
    return floor(randRange($seedVal, $min, $max + 1));
}

// Generate deterministic background elements
$iconSeed = 42;
$floatingIcons = [];
$iconPool = ["camera", "aperture", "video", "film", "image", "target", "sparkles", "sliders", "eye", "focus", "scan", "circle-dot"];
$lightColors = ["text-primary/[0.08]", "text-secondary/[0.08]", "text-accent/[0.06]", "text-muted-foreground/[0.07]"];
$darkColors = ["text-primary/[0.10]", "text-secondary/[0.08]", "text-accent/[0.07]", "text-muted-foreground/[0.06]"];
$anims = ["animate-float-drift", "animate-float-pulse", "animate-float-swirl", "animate-float-1", "animate-float-2", "animate-float-3"];

for ($i = 0; $i < 22; $i++) {
    $icon = $iconPool[randInt($iconSeed, 0, count($iconPool) - 1)];
    $x = randRange($iconSeed, 3, 97);
    $y = randRange($iconSeed, 2, 98);
    $size = randInt($iconSeed, 20, 52);
    $animClass = $anims[randInt($iconSeed, 0, count($anims) - 1)];
    $duration = randInt($iconSeed, 28, 55);
    $delay = randInt($iconSeed, -30, 0);
    $parallax = randRange($iconSeed, 0.02, 0.07);
    $lc = $lightColors[randInt($iconSeed, 0, count($lightColors) - 1)];
    $dc = $darkColors[randInt($iconSeed, 0, count($darkColors) - 1)];
    
    $floatingIcons[] = [
        'icon' => $icon,
        'x' => $x,
        'y' => $y,
        'size' => $size,
        'animClass' => $animClass,
        'duration' => $duration,
        'delay' => $delay,
        'parallax' => $parallax,
        'lightColor' => $lc,
        'darkColor' => $dc
    ];
}

$geoSeed = 200;
$geoShapes = [];
$shapeTypes = ["circle", "ring", "hexagon", "diamond"];
$geoAnims = ["animate-float-drift", "animate-float-pulse", "animate-float-swirl", "animate-rotate-slow"];

for ($i = 0; $i < 12; $i++) {
    $x = randRange($geoSeed, 5, 95);
    $y = randRange($geoSeed, 5, 95);
    $size = randInt($geoSeed, 40, 120);
    $rotation = randInt($geoSeed, 0, 360);
    $shape = $shapeTypes[randInt($geoSeed, 0, count($shapeTypes) - 1)];
    $animClass = $geoAnims[randInt($geoSeed, 0, count($geoAnims) - 1)];
    $duration = randInt($geoSeed, 40, 90);
    $delay = randInt($geoSeed, -40, 0);
    $parallax = randRange($geoSeed, 0.01, 0.04);
    
    $geoShapes[] = [
        'x' => $x,
        'y' => $y,
        'size' => $size,
        'rotation' => $rotation,
        'shape' => $shape,
        'animClass' => $animClass,
        'duration' => $duration,
        'delay' => $delay,
        'parallax' => $parallax
    ];
}

$shimmerSeed = 500;
$shimmerLines = [];
for ($i = 0; $i < 5; $i++) {
    $shimmerLines[] = [
        'x' => randRange($shimmerSeed, -10, 110),
        'y' => randRange($shimmerSeed, 10, 90),
        'width' => randInt($shimmerSeed, 100, 300),
        'angle' => randInt($shimmerSeed, -30, 30),
        'delay' => randInt($shimmerSeed, 0, 15),
        'duration' => randInt($shimmerSeed, 12, 20)
    ];
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roshedh S U - Photography & Videography Portfolio</title>
    <meta name="description" content="Professional Photographer, Videographer, and Content Creator specializing in candid, portrait, event, and scenery photography" />
    <meta name="author" content="Roshedh S U" />
    <link rel="icon" type="image/png" sizes="512x512" href="logo.png" />
    <link rel="apple-touch-icon" sizes="512x512" href="logo.png" />
    
    <!-- External Typography Stylesheets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <!-- Combined and optimized project stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <meta property="og:title" content="Roshedh S U - Photography Portfolio" />
    <meta property="og:description" content="Professional Photographer, Videographer, and Content Creator" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="logo.png" />
    
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@Roshedh" />
    <meta name="twitter:image" content="logo.png" />
</head>
<body class="bg-background text-foreground font-sans antialiased selection:bg-primary selection:text-white transition-colors duration-500 min-h-screen relative">

    <!-- ── A. Cinematic Shutter Loader ────────────────────────────── -->
    <div id="shutter-loader" class="fixed inset-0 z-[100] flex overflow-hidden font-mono text-xs select-none">
        <!-- Left Panel Shutter -->
        <div id="shutter-left" class="absolute inset-y-0 left-0 w-1/2 bg-black border-r border-white/5 flex flex-col justify-between p-8 md:p-12 transition-transform duration-1000 ease-in-out">
            <div class="flex flex-col gap-2 opacity-50">
                <div class="flex items-center gap-2 text-primary">
                    <span class="h-2 w-2 rounded-full bg-primary animate-pulse"></span>
                    <span>REC: ROSHEDH S U</span>
                </div>
                <div>FRAME_SYNC: ONLINE</div>
            </div>
            <div class="flex flex-col gap-2">
                <div class="text-[10px] text-muted-foreground tracking-widest uppercase">Initialize Boot Sequence</div>
                <div id="loader-log-val" class="text-sm font-semibold tracking-wider text-white h-5 overflow-hidden">
                    ROSHEDH_VISUALS_CORE_v1.0.0
                </div>
            </div>
        </div>
        <!-- Right Panel Shutter -->
        <div id="shutter-right" class="absolute inset-y-0 right-0 w-1/2 bg-black border-l border-white/5 flex flex-col justify-between items-end p-8 md:p-12 transition-transform duration-1000 ease-in-out">
            <div class="flex flex-col items-end gap-2 opacity-50">
                <div>LOC: KERALA, IN</div>
                <div>FPS: 60 / HDR_ON</div>
            </div>
            <div class="flex flex-col items-end">
                <div class="text-7xl md:text-9xl font-display font-light text-white tracking-tighter flex items-baseline">
                    <span id="loader-progress-val">00</span>
                    <span class="text-xl md:text-2xl font-mono text-primary ml-1">%</span>
                </div>
            </div>
        </div>
        <!-- Center Shutter Circle ring -->
        <div id="shutter-ring" class="absolute inset-0 pointer-events-none flex items-center justify-center transition-all duration-1000">
            <div class="relative w-48 h-48 md:w-64 md:h-64 rounded-full border border-white/10 flex items-center justify-center">
                <div class="absolute inset-2 rounded-full border border-dashed border-white/20 animate-[spin_20s_linear_infinite]"></div>
                <div class="absolute inset-8 rounded-full border border-white/5 flex items-center justify-center">
                    <div class="w-12 h-12 rounded-full bg-primary/10 border border-primary/20 backdrop-blur-md flex items-center justify-center">
                        <span class="h-3 w-3 rounded-full bg-primary animate-ping"></span>
                    </div>
                </div>
                <!-- Shutter blades outlines -->
                <svg class="absolute inset-0 w-full h-full opacity-10" viewBox="0 0 100 100">
                    <path d="M50 0 L50 40 L60 30 Z" fill="currentColor" class="text-white" />
                    <path d="M100 50 L60 50 L70 60 Z" fill="currentColor" class="text-white" />
                    <path d="M50 100 L50 60 L40 70 Z" fill="currentColor" class="text-white" />
                    <path d="M0 50 L40 50 L30 40 Z" fill="currentColor" class="text-white" />
                </svg>
            </div>
        </div>
    </div>

    <!-- ── B. Custom Interactive Cursor ───────────────────────────── -->
    <div id="custom-cursor-dot" class="fixed top-0 left-0 w-2 h-2 -ml-1 -mt-1 bg-primary rounded-full z-[9999] pointer-events-none custom-cursor-glow transition-transform duration-100 ease-out opacity-0" style="transform: translate3d(-100px, -100px, 0);"></div>
    <div id="custom-cursor-ring" class="fixed top-0 left-0 flex items-center justify-center rounded-full z-[9998] pointer-events-none transition-all duration-300 ease-out border w-8 h-8 -ml-4 -mt-4 border-black/30 dark:border-white/40 bg-transparent scale-100 opacity-0" style="transform: translate3d(-100px, -100px, 0);">
        <span class="text-[9px] uppercase font-mono tracking-widest text-primary font-bold animate-[pulse_1.5s_infinite] hidden"></span>
    </div>

    <!-- ── C. Core Content Wrapper (Revealed after Shutter Loader completes) ── -->
    <div id="main-content" class="transition-opacity duration-1000 opacity-0 pointer-events-none relative z-10">

        <!-- ── 1. Themed Background (Ambient & Grid System) ──────────── -->
        <div class="fixed inset-0 w-full h-full z-0 overflow-hidden pointer-events-none select-none">
            <!-- Noise texture layer -->
            <div class="absolute inset-0 bg-noise-light dark:bg-noise-dark opacity-100"></div>

            <!-- Dynamic grid lines and dots layers -->
            <div id="bg-dot-grid" class="absolute inset-0 [mask-image:radial-gradient(ellipse_85%_85%_at_50%_50%,#000_50%,transparent_100%)]" style="background-image: radial-gradient(circle, hsla(20, 90%, 58%, 0.06) 1px, transparent 1px), radial-gradient(circle, hsla(210, 100%, 60%, 0.04) 1px, transparent 1px); background-size: 40px 40px, 64px 64px; background-position: 0 0, 20px 20px;"></div>
            <div id="bg-line-grid" class="absolute inset-0 [mask-image:radial-gradient(ellipse_80%_80%_at_50%_50%,#000_40%,transparent_100%)]" style="background-image: linear-gradient(to right, hsla(0, 0%, 100%, 0.025) 1px, transparent 1px), linear-gradient(to bottom, hsla(0, 0%, 100%, 0.025) 1px, transparent 1px); background-size: 128px 128px;"></div>

            <!-- Parallax blur radial gradients washes -->
            <div id="bg-wash-primary" class="absolute rounded-full transition-transform ease-out blur-[100px]" style="top: -8%; left: -8%; width: 50vw; height: 50vw; background: radial-gradient(circle, hsla(20, 90%, 58%, 0.12) 0%, hsla(20, 90%, 58%, 0.04) 40%, transparent 70%); transition-duration: 2000ms;"></div>
            <div id="bg-wash-secondary" class="absolute rounded-full transition-transform ease-out blur-[100px]" style="bottom: -8%; right: -8%; width: 50vw; height: 50vw; background: radial-gradient(circle, hsla(210, 100%, 60%, 0.10) 0%, hsla(210, 100%, 60%, 0.03) 40%, transparent 70%); transition-duration: 2000ms;"></div>
            <div id="bg-wash-accent" class="absolute rounded-full transition-transform ease-out blur-[120px]" style="top: 35%; right: 5%; width: 40vw; height: 40vw; background: radial-gradient(circle, hsla(330, 100%, 65%, 0.07) 0%, hsla(330, 100%, 65%, 0.02) 45%, transparent 70%); transition-duration: 2000ms;"></div>
            
            <div class="absolute rounded-full transition-transform ease-out blur-[110px]" style="top: 60%; left: 10%; width: 35vw; height: 35vw; background: radial-gradient(circle, hsla(30, 100%, 50%, 0.06) 0%, transparent 60%); transition-duration: 2000ms;"></div>
            <div class="absolute rounded-full transition-transform ease-out blur-[90px]" style="top: 5%; right: 15%; width: 30vw; height: 30vw; background: radial-gradient(circle, hsla(260, 80%, 60%, 0.05) 0%, transparent 55%); transition-duration: 2000ms;"></div>

            <!-- Deterministic geometric SVG shapes generator (PHP) -->
            <?php foreach ($geoShapes as $idx => $shape): ?>
                <?php
                $s = $shape['size'];
                $half = $s / 2;
                ?>
                <div class="absolute geo-shape-container" data-parallax="<?php echo $shape['parallax']; ?>" data-rotation="<?php echo $shape['rotation']; ?>" style="left: <?php echo $shape['x']; ?>%; top: <?php echo $shape['y']; ?>%;">
                    <div class="<?php echo $shape['animClass']; ?>" style="--drift-duration: <?php echo $shape['duration']; ?>s; --pulse-duration: <?php echo $shape['duration'] * 0.7; ?>s; --swirl-duration: <?php echo $shape['duration'] * 0.9; ?>s; animation-delay: <?php echo $shape['delay']; ?>s;">
                        <?php if ($shape['shape'] === "circle"): ?>
                            <svg width="<?php echo $s; ?>" height="<?php echo $s; ?>" viewBox="0 0 <?php echo $s; ?> <?php echo $s; ?>">
                                <circle cx="<?php echo $half; ?>" cy="<?php echo $half; ?>" r="<?php echo $half - 1; ?>" fill="none" stroke="currentColor" stroke-width="0.5" class="dark:stroke-primary/[0.07] stroke-primary/[0.04]" />
                            </svg>
                        <?php elseif ($shape['shape'] === "ring"): ?>
                            <svg width="<?php echo $s; ?>" height="<?php echo $s; ?>" viewBox="0 0 <?php echo $s; ?> <?php echo $s; ?>">
                                <circle cx="<?php echo $half; ?>" cy="<?php echo $half; ?>" r="<?php echo $half - 3; ?>" fill="none" stroke="currentColor" stroke-width="0.5" stroke-dasharray="4 6" class="dark:stroke-secondary/[0.08] stroke-secondary/[0.04]" />
                                <circle cx="<?php echo $half; ?>" cy="<?php echo $half; ?>" r="<?php echo $half - 8; ?>" fill="none" stroke="currentColor" stroke-width="0.3" class="dark:stroke-accent/[0.05] stroke-accent/[0.03]" />
                            </svg>
                        <?php elseif ($shape['shape'] === "hexagon"): ?>
                            <?php
                            $pts = [];
                            for ($p = 0; $p < 6; $p++) {
                                $angle = (pi() / 3) * $p - pi() / 6;
                                $pts[] = ($half + ($half - 2) * cos($angle)) . "," . ($half + ($half - 2) * sin($angle));
                            }
                            $ptsString = implode(" ", $pts);
                            ?>
                            <svg width="<?php echo $s; ?>" height="<?php echo $s; ?>" viewBox="0 0 <?php echo $s; ?> <?php echo $s; ?>">
                                <polygon points="<?php echo $ptsString; ?>" fill="none" stroke="currentColor" stroke-width="0.5" class="dark:stroke-primary/[0.06] stroke-primary/[0.03]" />
                            </svg>
                        <?php elseif ($shape['shape'] === "diamond"): ?>
                            <svg width="<?php echo $s; ?>" height="<?php echo $s; ?>" viewBox="0 0 <?php echo $s; ?> <?php echo $s; ?>">
                                <polygon points="<?php echo $half; ?>,2 <?php echo $s - 2; ?>,<?php echo $half; ?> <?php echo $half; ?>,<?php echo $s - 2; ?> 2,<?php echo $half; ?>" fill="none" stroke="currentColor" stroke-width="0.5" class="dark:stroke-secondary/[0.06] stroke-secondary/[0.03]" />
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Shimmer Light streak lines -->
            <?php foreach ($shimmerLines as $idx => $line): ?>
                <div class="absolute overflow-hidden" style="left: <?php echo $line['x']; ?>%; top: <?php echo $line['y']; ?>%; width: <?php echo $line['width']; ?>px; height: 1px; transform: rotate(<?php echo $line['angle']; ?>deg);">
                    <div class="h-full w-1/3 dark:bg-gradient-to-r dark:from-transparent dark:via-primary/[0.06] dark:to-transparent bg-gradient-to-r from-transparent via-primary/[0.04] to-transparent" style="animation: shimmer-line <?php echo $line['duration']; ?>s ease-in-out <?php echo $line['delay']; ?>s infinite;"></div>
                </div>
            <?php endforeach; ?>

            <!-- Floating camera icons loop -->
            <?php foreach ($floatingIcons as $idx => $el): ?>
                <div class="absolute icon-container" style="left: <?php echo $el['x']; ?>%; top: <?php echo $el['y']; ?>%; transform: translate3d(0, 0, 0);">
                    <div class="flex items-center justify-center transition-transform duration-300 ease-out <?php echo $el['animClass'] . ' ' . $el['lightColor'] . ' dark:' . $el['darkColor']; ?>"
                         style="width: <?php echo $el['size']; ?>px; height: <?php echo $el['size']; ?>px; --drift-duration: <?php echo $el['duration']; ?>s; --pulse-duration: <?php echo $el['duration'] * 0.75; ?>s; --swirl-duration: <?php echo $el['duration'] * 0.85; ?>s; animation-delay: <?php echo $el['delay']; ?>s;">
                        <i data-lucide="<?php echo $el['icon']; ?>" class="w-full h-full stroke-[0.75]"></i>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- Vignette shadow layout overlay -->
            <div class="absolute inset-0" style="background: radial-gradient(ellipse 75% 75% at 50% 50%, transparent 0%, rgba(0,0,0,0.15) 100%);"></div>
        </div>

        <!-- ── 2. Navigation Header ───────────────────────────────────── -->
        <nav id="navigation-bar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-transparent py-5">
            <div class="container mx-auto flex items-center justify-between px-6">
                <!-- Brand logo button (Magnetic) -->
                <div class="magnetic inline-block" data-range="40" data-strength="0.35">
                    <button onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" class="nav-logo text-base font-bold tracking-[0.2em] font-mono flex items-center gap-2.5 transition-colors duration-300 text-white">
                        <div class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0 ring-2 ring-primary/50 shadow-[0_0_10px_rgba(249,115,22,0.4)]">
                            <img src="assets/img/logo.png" alt="Roshedh Visuals" class="h-full w-full object-cover scale-110">
                        </div>
                        ROSHEDH VISUALS
                    </button>
                </div>

                <!-- Desktop Menu list -->
                <div class="desktop-menu-list hidden md:flex items-center gap-8 font-mono text-[11px] tracking-[0.15em] uppercase transition-colors duration-300 text-white/80">
                    <div class="magnetic inline-block" data-range="30" data-strength="0.3">
                        <button data-scroll-to="about" class="hover:text-primary transition-colors duration-300 py-1">// Profile</button>
                    </div>
                    <div class="magnetic inline-block" data-range="30" data-strength="0.3">
                        <button data-scroll-to="portfolio" class="hover:text-primary transition-colors duration-300 py-1">// Showcase</button>
                    </div>
                    <div class="magnetic inline-block" data-range="30" data-strength="0.3">
                        <button data-scroll-to="contact" class="hover:text-primary transition-colors duration-300 py-1">// Comms_link</button>
                    </div>
                    <!-- Desktop theme toggler -->
                    <div class="magnetic inline-block" data-range="25" data-strength="0.25">
                        <button id="theme-toggle-desktop" class="theme-toggle-border p-2.5 rounded-full border bg-muted/40 hover:bg-muted transition-all duration-300 cursor-pointer border-white/20 text-white" aria-label="Toggle Theme" data-cursor="theme">
                            <i data-lucide="moon" class="h-3.5 w-3.5 text-secondary"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile Header Menu Actions -->
                <div class="flex items-center gap-4 md:hidden">
                    <button id="theme-toggle-mobile" class="theme-toggle-border p-2.5 rounded-full border bg-muted/40 hover:bg-muted transition-all duration-300 border-white/20 text-white" aria-label="Toggle Theme">
                        <i data-lucide="moon" class="h-3.5 w-3.5 text-secondary"></i>
                    </button>
                    <button id="menu-toggle-btn" class="border transition-all duration-300 text-white border-white/20 hover:bg-white/5 p-2 rounded-md">
                        <i data-lucide="menu" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer panel -->
            <div id="mobile-menu" class="hidden md:hidden bg-background/95 backdrop-blur-2xl border-b border-border animate-fade-in font-mono text-xs tracking-widest uppercase">
                <div class="container mx-auto px-6 py-8 flex flex-col gap-6 text-muted-foreground">
                    <button data-scroll-to="about" class="text-left py-2 border-b border-border hover:text-primary transition-colors">// About Profile</button>
                    <button data-scroll-to="portfolio" class="text-left py-2 border-b border-border hover:text-primary transition-colors">// Portfolio Showcase</button>
                    <button data-scroll-to="contact" class="text-left py-2 border-b border-border hover:text-primary transition-colors">// Initiate Contact Link</button>
                </div>
            </div>
        </nav>

        <!-- ── 3. Hero Slideshow Section ──────────────────────────────── -->
        <section class="relative h-screen w-full overflow-hidden bg-black flex items-center justify-center">
            <div class="absolute inset-0 z-0">
                <!-- Slides matching BACKGROUND_SLIDES array in Hero.tsx -->
                <div class="hero-background-slide absolute inset-0 opacity-80 transition-opacity duration-[1500ms] ease-in-out">
                    <div class="hero-bg-image absolute inset-0 bg-cover bg-center transition-transform ease-out scale-105 duration-[5500ms]" style="background-image: url('assets/img/fire-performance-1.jpg');"></div>
                </div>
                <div class="hero-background-slide absolute inset-0 opacity-0 transition-opacity duration-[1500ms] ease-in-out">
                    <div class="hero-bg-image absolute inset-0 bg-cover bg-center transition-transform ease-out scale-100 duration-[5500ms]" style="background-image: url('assets/img/portrait-bw.jpg');"></div>
                </div>
                <div class="hero-background-slide absolute inset-0 opacity-0 transition-opacity duration-[1500ms] ease-in-out">
                    <div class="hero-bg-image absolute inset-0 bg-cover bg-center transition-transform ease-out scale-100 duration-[5500ms]" style="background-image: url('assets/img/concert-performance.jpg');"></div>
                </div>
                <div class="hero-background-slide absolute inset-0 opacity-0 transition-opacity duration-[1500ms] ease-in-out">
                    <div class="hero-bg-image absolute inset-0 bg-cover bg-center transition-transform ease-out scale-100 duration-[5500ms]" style="background-image: url('assets/img/umbrella-blue.jpg');"></div>
                </div>
                <div class="hero-background-slide absolute inset-0 opacity-0 transition-opacity duration-[1500ms] ease-in-out">
                    <div class="hero-bg-image absolute inset-0 bg-cover bg-center transition-transform ease-out scale-100 duration-[5500ms]" style="background-image: url('assets/img/cultural-red.jpg');"></div>
                </div>
                
                <!-- Black overlay mesh -->
                <div class="absolute inset-0 bg-black/35 z-10 pointer-events-none"></div>
            </div>

            <!-- Hero layout content -->
            <div class="relative z-20 max-w-5xl mx-auto px-6 text-center flex flex-col items-center">
                <!-- Mini-tag -->
                <div class="scroll-reveal reveal-hidden mb-6 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/20 bg-white/10 backdrop-blur-md text-[10px] uppercase tracking-[0.25em] text-primary font-mono select-none drop-shadow-[0_2px_4px_rgba(0,0,0,0.5)]" style="transition-delay: 200ms;">
                    <i data-lucide="sparkles" class="h-3 w-3 animate-pulse text-primary"></i>
                    <span>Creative Visual Studio</span>
                </div>

                <!-- Headline -->
                <div class="scroll-reveal reveal-hidden mb-4" style="transition-delay: 400ms; transition-duration: 1200ms;">
                    <h1 class="text-5xl sm:text-7xl md:text-9xl font-display font-extrabold tracking-tight select-none drop-shadow-[0_4px_16px_rgba(0,0,0,0.85)]">
                        <span class="block bg-gradient-to-b from-white via-white to-white bg-clip-text text-transparent">
                            ROSHEDH S U
                        </span>
                    </h1>
                </div>

                <!-- Role subtitle -->
                <div class="scroll-reveal reveal-hidden mb-8" style="transition-delay: 600ms;">
                    <p class="font-mono text-xs sm:text-sm tracking-[0.35em] text-white/90 uppercase font-medium select-none drop-shadow-[0_2px_8px_rgba(0,0,0,0.7)]">
                        Photographer <span class="text-primary">•</span> Videographer <span class="text-secondary">•</span> Content Creator
                    </p>
                </div>

                <!-- Philosophy quote -->
                <div class="scroll-reveal reveal-hidden mb-12" style="transition-delay: 800ms;">
                    <p class="max-w-xl text-sm sm:text-base italic text-white/85 font-normal leading-relaxed select-none drop-shadow-[0_2px_8px_rgba(0,0,0,0.7)]">
                        "Creating memories, colorfulness, and happiness through my lens."
                    </p>
                </div>

                <!-- Action links buttons -->
                <div class="scroll-reveal reveal-hidden" style="transition-delay: 1000ms;">
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <div class="magnetic inline-block">
                            <button data-scroll-to="portfolio" class="relative h-12 px-8 rounded-full bg-white text-black font-semibold text-xs tracking-wider uppercase transition-all duration-300 hover:bg-primary hover:text-white hover:shadow-glow border border-white" data-cursor="view">
                                Explore Work
                            </button>
                        </div>
                        <div class="magnetic inline-block">
                            <button data-scroll-to="contact" class="relative h-12 px-8 rounded-full bg-transparent text-white font-medium text-xs tracking-wider uppercase transition-all duration-300 hover:bg-white/10 border border-white/20 backdrop-blur-sm">
                                Initiate Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom scroll indicator -->
            <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center gap-2 select-none">
                <span class="font-mono text-[9px] uppercase tracking-[0.2em] text-white/80 font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.5)]">
                    Scroll Down
                </span>
                <div class="magnetic inline-block" data-range="40">
                    <button data-scroll-to="about" class="w-10 h-10 rounded-full border border-white/10 bg-white/5 backdrop-blur-md flex items-center justify-center transition-all hover:border-primary hover:text-primary animate-bounce cursor-pointer" aria-label="Scroll to content">
                        <i data-lucide="chevron-down" class="h-4 w-4"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- ── 4. About Section ──────────────────────────────────────── -->
        <section id="about" class="relative py-32 px-6 bg-transparent overflow-hidden transition-colors duration-500">
            <!-- Lens grids, loops outlines and HUDs (rec icon, meters, stats) -->
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_80%_80%_at_50%_50%,#000_60%,transparent_100%)] pointer-events-none" style="background-image: radial-gradient(circle, hsla(20, 90%, 58%, 0.07) 1px, transparent 1px), linear-gradient(to_right, hsla(210, 100%, 60%, 0.025) 1px, transparent 1px), linear-gradient(to_bottom, hsla(210, 100%, 60%, 0.025) 1px, transparent 1px); background-size: 28px 28px, 96px 96px, 96px 96px;"></div>
            
            <!-- Lens concentric SVG circles -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none select-none opacity-[0.04] dark:opacity-[0.06]">
                <svg width="600" height="600" viewBox="0 0 600 600" fill="none" class="animate-rotate-slow" style="animation-duration: 120s;">
                    <circle cx="300" cy="300" r="280" stroke="hsla(20, 90%, 58%, 0.5)" stroke-width="0.5" stroke-dasharray="8 12" />
                    <circle cx="300" cy="300" r="220" stroke="hsla(210, 100%, 60%, 0.4)" stroke-width="0.5" stroke-dasharray="4 8" />
                    <circle cx="300" cy="300" r="160" stroke="hsla(330, 100%, 65%, 0.3)" stroke-width="0.5" />
                    <circle cx="300" cy="300" r="100" stroke="hsla(20, 90%, 58%, 0.25)" stroke-width="0.5" stroke-dasharray="2 6" />
                    <!-- Aperture blades -->
                    <?php for ($i = 0; $i < 6; $i++): ?>
                        <?php
                        $angle = ($i * 60 * pi()) / 180;
                        $cx = 300 + 130 * cos($angle);
                        $cy = 300 + 130 * sin($angle);
                        ?>
                        <circle cx="<?php echo $cx; ?>" cy="<?php echo $cy; ?>" r="18" stroke="hsla(20, 90%, 58%, 0.2)" stroke-width="0.5" fill="none" />
                    <?php endfor; ?>
                </svg>
            </div>

            <!-- Topological Curves SVG -->
            <div class="absolute inset-0 z-0 opacity-[0.07] dark:opacity-[0.04] pointer-events-none select-none">
                <svg class="w-full h-full min-h-[800px]" viewBox="0 0 1440 800" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                    <path d="M-100 200 C300 100, 600 600, 1000 300 C1200 200, 1400 400, 1600 300" stroke="currentColor" stroke-width="2.5" class="text-primary" />
                    <path d="M-100 250 C300 150, 600 650, 1000 350 C1200 250, 1400 450, 1600 350" stroke="currentColor" stroke-width="2" class="text-secondary" />
                    <path d="M-100 150 C400 300, 500 100, 900 400 C1100 500, 1300 200, 1600 400" stroke="currentColor" stroke-width="1.5" class="text-accent" />
                    <path d="M-100 400 C200 500, 600 200, 1000 600 C1200 700, 1400 500, 1600 600" stroke="currentColor" stroke-width="2" stroke-dasharray="6 6" class="text-muted-foreground" />
                    <path d="M-200 600 C100 400, 500 700, 800 450 C1000 350, 1300 550, 1700 350" stroke="currentColor" stroke-width="1" stroke-dasharray="3 8" class="text-primary" />
                    <path d="M1600 100 C1200 200, 900 -50, 500 150 C300 250, 100 100, -100 250" stroke="currentColor" stroke-width="1" class="text-secondary" />
                </svg>
            </div>

            <!-- Viewport Corners -->
            <div class="absolute top-10 left-10 w-14 h-14 border-t-2 border-l-2 border-primary/25 dark:border-primary/35 pointer-events-none rounded-tl-sm"></div>
            <div class="absolute top-10 right-10 w-14 h-14 border-t-2 border-r-2 border-secondary/25 dark:border-secondary/35 pointer-events-none rounded-tr-sm"></div>
            <div class="absolute bottom-10 left-10 w-14 h-14 border-b-2 border-l-2 border-secondary/25 dark:border-secondary/35 pointer-events-none rounded-bl-sm"></div>
            <div class="absolute bottom-10 right-10 w-14 h-14 border-b-2 border-r-2 border-primary/25 dark:border-primary/35 pointer-events-none rounded-br-sm"></div>

            <!-- Viewfinder HUD -->
            <div class="absolute top-6 left-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></span>
                <span class="font-semibold">REC [●]</span>
                <span class="text-muted-foreground/25">|</span>
                <span>4K HDR</span>
            </div>
            <div class="absolute top-6 right-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-3">
                <span>AUDIO CH1/CH2 [I I I I I I I I I ○ ○ ○]</span>
                <span class="text-muted-foreground/25">|</span>
                <span>100% [🔋]</span>
            </div>
            <div class="absolute bottom-6 left-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-3">
                <span>F1.8</span>
                <span>1/125s</span>
                <span>±0.0ev</span>
            </div>
            <div class="absolute bottom-6 right-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-3">
                <span>ISO 100</span>
                <span>5500K</span>
                <span>AF-S</span>
            </div>

            <!-- Section content container -->
            <div class="container mx-auto max-w-7xl relative z-10">
                <!-- Safe Area guides brackets -->
                <div class="absolute -top-6 -left-6 w-8 h-8 border-t border-l border-primary/30 pointer-events-none"></div>
                <div class="absolute -top-6 -right-6 w-8 h-8 border-t border-r border-primary/30 pointer-events-none"></div>
                <div class="absolute -bottom-6 -left-6 w-8 h-8 border-b border-l border-primary/30 pointer-events-none"></div>
                <div class="absolute -bottom-6 -right-6 w-8 h-8 border-b border-r border-primary/30 pointer-events-none"></div>

                <div class="absolute -top-16 left-0 font-mono text-[8px] tracking-[0.25em] text-muted-foreground/30 select-none uppercase pointer-events-none hidden sm:block">
                    // SECTION: CREATIVE_PROFILE // FRAME_MODE: ACTIVE
                </div>

                <div class="scroll-reveal reveal-hidden text-center mb-24">
                    <h2 class="text-4xl md:text-6xl font-display font-bold mb-4 tracking-tight">Creative Profile</h2>
                    <div class="h-1 w-20 bg-primary mx-auto rounded-full"></div>
                </div>

                <!-- Grid columns layout -->
                <div class="grid gap-12 lg:grid-cols-12 items-start">
                    <!-- Left: Bio & Milestones -->
                    <div class="lg:col-span-7 space-y-12">
                        <!-- Who I Am -->
                        <div class="scroll-reveal reveal-hidden" style="transition-delay: 100ms;">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-8 md:p-10">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(249, 115, 22, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10">
                                    <h3 class="mb-6 text-3xl font-display font-semibold text-foreground tracking-wide">Who I Am</h3>
                                    <p class="leading-relaxed text-muted-foreground text-sm sm:text-base mb-6">
                                        I am a passionate Photographer, Videographer, and Content Creator specializing in capturing candid, portrait, event, and scenery photography. My creative lens focuses on freeze-framing emotions, vibrant coloring, and high-fidelity visual storytelling.
                                    </p>
                                    <p class="leading-relaxed text-muted-foreground text-sm sm:text-base">
                                        Photography has been my primary source of inspiration since childhood. Over the years, I've transformed this passion into a professional craft through active coverage of cultural festivals, concerts, and workshops, serving as the Publicity Head and Media Head for college-wide campaigns.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Milestones -->
                        <div class="scroll-reveal reveal-hidden" style="transition-delay: 300ms;">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-6 md:p-8">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(14, 165, 233, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10">
                                    <h3 class="mb-8 text-2xl font-display font-semibold text-foreground flex items-center gap-3">
                                        <i data-lucide="calendar" class="text-primary h-5 w-5"></i>
                                        Creative Milestones
                                    </h3>
                                    <div class="relative border-l border-border ml-3 space-y-8 pb-2">
                                        <!-- Item 1 -->
                                        <div class="relative pl-8">
                                            <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-primary shadow-[0_0_10px_#f97316]"></span>
                                            <span class="font-mono text-[10px] text-primary tracking-widest uppercase block mb-1">Leadership</span>
                                            <h4 class="text-base font-semibold text-foreground">Media Head & Publicity Lead</h4>
                                            <p class="text-xs text-muted-foreground mt-1 leading-relaxed">
                                                Orchestrated professional content coverage, posters, promotional campaigns, and video reels for core college activities, coordinating multi-member creation teams.
                                            </p>
                                        </div>
                                        <!-- Item 2 -->
                                        <div class="relative pl-8">
                                            <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-secondary shadow-[0_0_10px_#0ea5e9]"></span>
                                            <span class="font-mono text-[10px] text-secondary tracking-widest uppercase block mb-1">Event Coverage</span>
                                            <h4 class="text-base font-semibold text-foreground">Concerts & Festival Documentation</h4>
                                            <p class="text-xs text-muted-foreground mt-1 leading-relaxed">
                                                Captured technical symposiums, cultural shows, live music concerts, DJ performances, and family events, producing professional high-resolution output under low light conditions.
                                            </p>
                                        </div>
                                        <!-- Item 3 -->
                                        <div class="relative pl-8">
                                            <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-primary shadow-[0_0_10px_#f97316]"></span>
                                            <span class="font-mono text-[10px] text-primary tracking-widest uppercase block mb-1">Education</span>
                                            <h4 class="text-base font-semibold text-foreground">Photography & Videography Workshops</h4>
                                            <p class="text-xs text-muted-foreground mt-1 leading-relaxed">
                                                Conducted interactive visual workshops for college juniors, sharing theoretical foundations, framing guides, editing shortcuts, and shooting techniques.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Technical Skills & Gear -->
                    <div class="lg:col-span-5 space-y-12">
                        <!-- Expertise -->
                        <div class="scroll-reveal reveal-hidden" style="transition-delay: 200ms;">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-8">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(14, 165, 233, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10">
                                    <h3 class="mb-6 text-2xl font-display font-semibold text-foreground">Technical Expertise</h3>
                                    <div class="space-y-6">
                                        <!-- Photography -->
                                        <div class="flex items-start gap-4">
                                            <div class="p-2 rounded-lg bg-primary/10 border border-primary/20 text-primary">
                                                <i data-lucide="camera" class="h-5 w-5"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-semibold text-foreground">Photography</h4>
                                                <p class="text-xs text-muted-foreground mt-1">Portraiture, Travel, Event Action, Studio lighting, Fashion shoots</p>
                                            </div>
                                        </div>
                                        <!-- Videography -->
                                        <div class="flex items-start gap-4">
                                            <div class="p-2 rounded-lg bg-secondary/10 border border-secondary/20 text-secondary">
                                                <i data-lucide="video" class="h-5 w-5"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-semibold text-foreground">Videography</h4>
                                                <p class="text-xs text-muted-foreground mt-1">Storyboarding, Cinematography, Motion framing, Audio synchronization</p>
                                            </div>
                                        </div>
                                        <!-- Software -->
                                        <div class="flex items-start gap-4">
                                            <div class="p-2 rounded-lg bg-muted border border-border text-foreground">
                                                <i data-lucide="layers" class="h-5 w-5"></i>
                                            </div>
                                            <div>
                                                <h4 class="text-sm font-semibold text-foreground">Software & Post-Processing</h4>
                                                <p class="text-xs text-muted-foreground mt-1">Lightroom, Premiere Pro, After Effects, CapCut, Figma, Canva</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gear Manifest -->
                        <div class="scroll-reveal reveal-hidden" style="transition-delay: 400ms;">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-gradient-to-br from-black/[0.01] dark:from-white/[0.02] to-transparent p-8">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(249, 115, 22, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                
                                <div class="absolute right-0 bottom-0 opacity-10 pointer-events-none select-none translate-x-1/4 translate-y-1/4 hidden dark:block">
                                    <img src="assets/img/sony-alpha-camera.png" alt="Camera" class="w-56 h-auto">
                                </div>

                                <div class="relative z-10">
                                    <h3 class="mb-6 text-2xl font-display font-semibold text-foreground flex items-center gap-3">
                                        <i data-lucide="cpu" class="text-primary h-5 w-5"></i>
                                        Gear Manifest
                                    </h3>
                                    <div class="space-y-4 font-mono text-[11px] text-muted-foreground">
                                        <div class="flex justify-between border-b border-border pb-2">
                                            <span class="text-foreground font-semibold">CAMERA SYSTEM:</span>
                                            <span>Sony Alpha Mirrorless Series</span>
                                        </div>
                                        <div class="flex justify-between border-b border-border pb-2">
                                            <span class="text-foreground font-semibold">PRIME OPTICS:</span>
                                            <span>85mm f/1.4 | 50mm f/1.8 | 35mm</span>
                                        </div>
                                        <div class="flex justify-between border-b border-border pb-2">
                                            <span class="text-foreground font-semibold">ZOOM GLASS:</span>
                                            <span>24-70mm f/2.8 G-Master</span>
                                        </div>
                                        <div class="flex justify-between pb-2">
                                            <span class="text-foreground font-semibold">STABILIZERS:</span>
                                            <span>3-Axis Gimbal System, ND filters</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Philosophy -->
                        <div class="scroll-reveal reveal-hidden" style="transition-delay: 500ms;">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-6">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-white), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10">
                                    <h3 class="mb-3 text-lg font-display font-semibold text-foreground flex items-center gap-2">
                                        <i data-lucide="sliders" class="text-primary h-4.5 w-4.5"></i>
                                        The Creative Philosophy
                                    </h3>
                                    <p class="text-xs text-muted-foreground leading-relaxed font-light">
                                        My visual voice values clean minimalism, precision exposure, custom color grades, and fluid transitions. I prioritize natural details combined with rich color balance to transform ordinary settings into cinematic frames.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Badges -->
                <div class="scroll-reveal reveal-hidden mt-20 pt-8 border-t border-border" style="transition-delay: 600ms;">
                    <div class="text-center mb-10">
                        <h4 class="font-display text-xl text-foreground">Client Collaboration Standards</h4>
                    </div>
                    <div class="grid gap-6 md:grid-cols-3">
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-black/[0.01] dark:bg-white/[0.01] border border-black/5 dark:border-white/5 hover:border-black/10 dark:hover:border-white/10 smooth-transition">
                            <i data-lucide="check-circle" class="text-primary h-5 w-5 shrink-0"></i>
                            <span class="text-xs text-muted-foreground font-medium">High fidelity cinematic image quality</span>
                        </div>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-black/[0.01] dark:bg-white/[0.01] border border-black/5 dark:border-white/5 hover:border-black/10 dark:hover:border-white/10 smooth-transition">
                            <i data-lucide="check-circle" class="text-primary h-5 w-5 shrink-0"></i>
                            <span class="text-xs text-muted-foreground font-medium">Rigorous, transparent, and structured communications</span>
                        </div>
                        <div class="flex items-center gap-3 p-4 rounded-xl bg-black/[0.01] dark:bg-white/[0.01] border border-black/5 dark:border-white/5 hover:border-black/10 dark:hover:border-white/10 smooth-transition">
                            <i data-lucide="check-circle" class="text-primary h-5 w-5 shrink-0"></i>
                            <span class="text-xs text-muted-foreground font-medium">Flexible, adaptive on-site shoot structures</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 5. Portfolio Section ──────────────────────────────────── -->
        <section id="portfolio" class="relative py-32 px-6 bg-transparent transition-colors duration-500 overflow-hidden">
            <!-- Overlay and film roll HUDs -->
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_85%_75%_at_50%_30%,#000_55%,transparent_100%)] pointer-events-none" style="background-image: radial-gradient(circle, hsla(20, 90%, 58%, 0.05) 1px, transparent 1px), linear-gradient(to_right, hsla(0, 0%, 100%, 0.02) 1px, transparent 1px), linear-gradient(to_bottom, hsla(0, 0%, 100%, 0.02) 1px, transparent 1px); background-size: 32px 32px, 120px 120px, 120px 120px;"></div>
            
            <!-- Left sprocket strip -->
            <div class="absolute top-0 left-4 w-6 h-full pointer-events-none select-none opacity-[0.05] dark:opacity-[0.08] hidden lg:block">
                <div class="flex flex-col items-center gap-3 pt-20">
                    <?php for ($i = 0; $i < 30; $i++): ?>
                        <div class="w-4 h-3 rounded-sm border border-primary/40 dark:border-primary/50 bg-primary/[0.02]"></div>
                    <?php endfor; ?>
                </div>
            </div>
            <!-- Right sprocket strip -->
            <div class="absolute top-0 right-4 w-6 h-full pointer-events-none select-none opacity-[0.05] dark:opacity-[0.08] hidden lg:block">
                <div class="flex flex-col items-center gap-3 pt-20">
                    <?php for ($i = 0; $i < 30; $i++): ?>
                        <div class="w-4 h-3 rounded-sm border border-secondary/40 dark:border-secondary/50 bg-secondary/[0.02]"></div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- view registration coordinates marks -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none select-none opacity-[0.03] dark:opacity-[0.05]">
                <div class="w-20 h-20 border border-muted-foreground/30 rounded-full flex items-center justify-center">
                    <div class="w-1.5 h-1.5 bg-muted-foreground/30 rounded-full"></div>
                </div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-[1px] bg-muted-foreground/20"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[1px] h-32 bg-muted-foreground/20"></div>
            </div>

            <div class="absolute top-10 left-10 w-10 h-10 border-t-2 border-l-2 border-primary/20 dark:border-primary/30 pointer-events-none rounded-tl"></div>
            <div class="absolute top-10 right-10 w-10 h-10 border-t-2 border-r-2 border-secondary/20 dark:border-secondary/30 pointer-events-none rounded-tr"></div>
            <div class="absolute bottom-10 left-10 w-10 h-10 border-b-2 border-l-2 border-secondary/20 dark:border-secondary/30 pointer-events-none rounded-bl"></div>
            <div class="absolute bottom-10 right-10 w-10 h-10 border-b-2 border-r-2 border-primary/20 dark:border-primary/30 pointer-events-none rounded-br"></div>

            <div class="absolute top-6 left-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/40 select-none pointer-events-none uppercase hidden md:flex items-center gap-2">
                <span class="h-1.5 w-1.5 rounded-full bg-primary animate-pulse"></span>
                <span>GALLERY_MODE: ACTIVE</span>
            </div>
            <div class="absolute top-6 right-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/40 select-none pointer-events-none uppercase hidden md:flex items-center gap-3">
                <span>FRAMES: 12+</span>
                <span class="text-muted-foreground/20">|</span>
                <span>RENDER: OK</span>
            </div>

            <!-- Content container -->
            <div class="container mx-auto max-w-7xl relative z-10">
                <div class="scroll-reveal reveal-hidden text-center mb-20">
                    <h2 class="text-4xl md:text-6xl font-display font-bold mb-4 tracking-tight">Creative Showcase</h2>
                    <p class="text-muted-foreground text-sm uppercase tracking-[0.25em] font-mono">A Curated Log of Captured Realities</p>
                    <div class="h-1 w-20 bg-primary mx-auto mt-6 rounded-full"></div>
                </div>

                <!-- Tabs triggers -->
                <div class="w-full">
                    <div class="bg-muted border border-border rounded-full p-1 h-14 w-full max-w-md mx-auto flex mb-16 shadow-2xl backdrop-blur-md select-none">
                        <button data-tab-target="photography" data-state="active" class="tab-active-primary rounded-full text-xs font-mono uppercase tracking-wider py-3 flex-1 transition-all duration-300 text-white shadow-lg">
                            Photography
                        </button>
                        <button data-tab-target="videography" class="rounded-full text-xs font-mono uppercase tracking-wider py-3 flex-1 transition-all duration-300 text-muted-foreground hover:text-foreground">
                            Videography
                        </button>
                        <button data-tab-target="content" class="rounded-full text-xs font-mono uppercase tracking-wider py-3 flex-1 transition-all duration-300 text-muted-foreground hover:text-foreground">
                            Projects & Specs
                        </button>
                    </div>

                    <!-- Tab Contents Panes -->
                    <!-- 1. Photography Pane -->
                    <div data-tab-pane="photography" class="outline-none">
                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            <!-- Photography items -->
                            <?php
                            $photoItems = [
                                ['src' => 'assets/img/fire-performance-1.jpg', 'title' => 'Fire Performance I', 'category' => 'Events', 'exif' => 'SONY A6100 • 50mm • f/1.8 • 1/500s • ISO 500'],
                                ['src' => 'assets/img/fire-performance-2.jpg', 'title' => 'Fire Dance', 'category' => 'Events', 'exif' => 'SONY A6100 • 50mm • f/1.8 • 1/400s • ISO 400'],
                                ['src' => 'assets/img/portrait-bw.jpg', 'title' => 'Classic Portrait', 'category' => 'Portrait', 'exif' => 'SONY A6100 • 85mm • f/1.4 • 1/200s • ISO 100'],
                                ['src' => 'assets/img/umbrella-blue.jpg', 'title' => 'Blue Conceptual Mood', 'category' => 'Creative', 'exif' => 'SONY A6100 • 35mm • f/1.8 • 1/125s • ISO 800'],
                                ['src' => 'assets/img/cultural-red.jpg', 'title' => 'Cultural Heritage Red', 'category' => 'Events', 'exif' => 'SONY A6100 • 50mm • f/2.8 • 1/250s • ISO 640'],
                                ['src' => 'assets/img/temple-sculpture.jpg', 'title' => 'Temple Architecture', 'category' => 'Travel', 'exif' => 'SONY A6100 • 20mm • f/5.6 • 1/800s • ISO 100'],
                                ['src' => 'assets/img/statue-light.jpg', 'title' => 'Sacred Silhouette', 'category' => 'Travel', 'exif' => 'SONY A6100 • 35mm • f/1.4 • 1/160s • ISO 200'],
                                ['src' => 'assets/img/drums-blue.jpg', 'title' => 'Rhythm & Neon', 'category' => 'Events', 'exif' => 'SONY A6100 • 85mm • f/1.8 • 1/250s • ISO 1250'],
                                ['src' => 'assets/img/_DSC0539.jpg', 'title' => 'Valley & Mountains', 'category' => 'Travel', 'exif' => 'SONY A6100 • 24-105mm • f/8.0 • 1/640s • ISO 100'],
                                ['src' => 'assets/img/dj-performance.jpg', 'title' => 'DJ Performance Highs', 'category' => 'Events', 'exif' => 'SONY A6100 • 24-70mm • f/2.8 • 1/160s • ISO 1600'],
                                ['src' => 'assets/img/concert-performance.jpg', 'title' => 'Concert Lights Live', 'category' => 'Events', 'exif' => 'SONY A6100 • 24-70mm • f/2.8 • 1/200s • ISO 2000'],
                                ['src' => 'assets/img/fire-performance-1.jpg', 'title' => 'Fire Show Showcase', 'category' => 'Events', 'exif' => 'SONY A6100 • 85mm • f/1.4 • 1/500s • ISO 320']
                            ];
                            foreach ($photoItems as $idx => $item):
                            ?>
                                <div class="scroll-reveal reveal-hidden aspect-[4/5]" style="transition-delay: <?php echo ($idx % 3) * 100; ?>ms;">
                                    <div class="photography-grid-item group relative h-full w-full overflow-hidden rounded-2xl cursor-pointer border border-border bg-card" data-src="<?php echo $item['src']; ?>" data-title="<?php echo $item['title']; ?>" data-category="<?php echo $item['category']; ?>" data-exif="<?php echo $item['exif']; ?>" data-cursor="view">
                                        <img src="<?php echo $item['src']; ?>" alt="<?php echo $item['title']; ?>" loading="lazy" class="h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105 group-hover:brightness-95">
                                        
                                        <!-- hover shades -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6"></div>
                                        
                                        <!-- info cards overlay -->
                                        <div class="absolute bottom-0 left-0 right-0 p-6 z-10 translate-y-6 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100 flex flex-col gap-1.5">
                                            <div class="flex items-center gap-2 text-white">
                                                <span class="px-2 py-0.5 rounded bg-primary/20 text-[9px] font-mono tracking-widest text-primary uppercase border border-primary/20">
                                                    <?php echo $item['category']; ?>
                                                </span>
                                                <span class="w-1.5 h-1.5 rounded-full bg-white/40"></span>
                                                <i data-lucide="eye" class="w-3.5 h-3.5 text-white/50"></i>
                                            </div>
                                            <h3 class="text-lg font-display font-semibold text-white tracking-wide"><?php echo $item['title']; ?></h3>
                                            <p class="text-[10px] text-muted-foreground font-mono tracking-tighter mt-1">
                                                <?php echo $item['exif']; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2. Videography Pane -->
                    <div data-tab-pane="videography" class="outline-none hidden">
                        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                            <!-- Video cards -->
                            <?php
                            $videoItems = [
                                ['src' => 'assets/video/DJ.mp4', 'title' => 'DJ Performance Reel', 'category' => 'Events', 'desc' => 'High-octane sound and light coverage of club festivals.'],
                                ['src' => 'assets/video/concert.mp4', 'title' => 'Live Concert Highlights', 'category' => 'Events', 'desc' => 'Energy synchronization, crowd capturing and dynamic stage coverage.'],
                                ['src' => 'assets/video/dance.mp4', 'title' => 'Cultural Art Performance', 'category' => 'Events', 'desc' => 'Detailed documenting of traditional folk dances and performances.'],
                                ['src' => 'assets/video/event.mp4', 'title' => 'Dragon Fest Coverage', 'category' => 'Events', 'desc' => 'Multi-camera team production showing high speed team motion.'],
                                ['src' => 'assets/video/kalari.mp4', 'title' => 'Kalaripayattu Martial Art', 'category' => 'Events', 'desc' => 'Focus tracking, slow motion, and action flow documentation.']
                            ];
                            foreach ($videoItems as $idx => $item):
                            ?>
                                <div class="scroll-reveal reveal-hidden" style="transition-delay: <?php echo ($idx % 3) * 100; ?>ms;">
                                    <div class="videography-grid-item videography-card group relative aspect-video overflow-hidden rounded-2xl cursor-pointer border border-border bg-card flex flex-col" data-src="<?php echo $item['src']; ?>" data-title="<?php echo $item['title']; ?>" data-cursor="play">
                                        <video src="<?php echo $item['src']; ?>" muted loop playsinline preload="metadata" class="absolute inset-0 h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105"></video>
                                        
                                        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent z-10"></div>
                                        
                                        <!-- Play button overlay -->
                                        <div class="absolute inset-0 flex items-center justify-center z-20 pointer-events-none">
                                            <div class="w-12 h-12 rounded-full border border-white/20 bg-black/60 backdrop-blur-md flex items-center justify-center transition-all duration-300 group-hover:scale-110 group-hover:border-secondary group-hover:bg-secondary/20">
                                                <i data-lucide="play" class="h-4 w-4 text-white group-hover:text-secondary fill-white ml-0.5"></i>
                                            </div>
                                        </div>

                                        <div class="absolute bottom-0 left-0 right-0 p-6 z-20 flex flex-col gap-1 text-white">
                                            <span class="text-[9px] font-mono tracking-widest text-secondary uppercase">
                                                <?php echo $item['category']; ?>
                                            </span>
                                            <h3 class="text-base font-semibold text-white tracking-wide"><?php echo $item['title']; ?></h3>
                                            <p class="text-[11px] text-muted-foreground font-light leading-relaxed truncate opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <?php echo $item['desc']; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p class="text-center text-xs font-mono text-muted-foreground mt-12 italic tracking-wide select-none">
                            * Hover to trigger loop previews • Click to open custom cinematic video engine *
                        </p>
                    </div>

                    <!-- 3. Projects & Specs Pane -->
                    <div data-tab-pane="content" class="outline-none hidden">
                        <div class="grid gap-6 md:grid-cols-2">
                            <!-- Social Media card -->
                            <div class="scroll-reveal reveal-hidden h-full">
                                <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-8 h-full flex flex-col justify-between">
                                    <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(249, 115, 22, 0.15), transparent 80%);"></div>
                                    <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                    <div class="relative z-10 flex flex-col justify-between h-full">
                                        <div>
                                            <span class="text-[10px] font-mono tracking-widest text-primary uppercase block mb-2">Platform Strategy</span>
                                            <h3 class="mb-4 text-2xl font-display font-semibold text-foreground">Social Media Content</h3>
                                            <p class="text-sm text-muted-foreground leading-relaxed font-light mb-6">
                                                Engineered high-engagement visual narratives for Instagram, YouTube and creative websites. Specializing in event highlights, cinematic TikTok/Reels edits, color-graded story grids, and promotional media teasers.
                                            </p>
                                        </div>
                                        <div class="grid grid-cols-3 gap-4 border-t border-border pt-6 font-mono text-center">
                                            <div>
                                                <div class="text-lg font-bold text-foreground">15K+</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Organic Reach</div>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-foreground">100+</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Video Reels</div>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-primary">96%</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Engagement</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Event capture Card -->
                            <div class="scroll-reveal reveal-hidden h-full">
                                <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-8 h-full flex flex-col justify-between">
                                    <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(14, 165, 233, 0.15), transparent 80%);"></div>
                                    <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                    <div class="relative z-10 flex flex-col justify-between h-full">
                                        <div>
                                            <span class="text-[10px] font-mono tracking-widest text-secondary uppercase block mb-2">Production Logs</span>
                                            <h3 class="mb-4 text-2xl font-display font-semibold text-foreground">Event Documentation</h3>
                                            <p class="text-sm text-muted-foreground leading-relaxed font-light mb-6">
                                                Full-scale documentary-style capturing for massive multi-day events, college festivals, concert sets, and team publicities. Implementing color matching, multi-lens configurations, and premium sound sync logs.
                                            </p>
                                        </div>
                                        <div class="grid grid-cols-3 gap-4 border-t border-border pt-6 font-mono text-center">
                                            <div>
                                                <div class="text-lg font-bold text-foreground">10+</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Mega Concerts</div>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-foreground">5+</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Workshops Conducted</div>
                                            </div>
                                            <div>
                                                <div class="text-lg font-bold text-secondary">100%</div>
                                                <div class="text-[9px] text-muted-foreground uppercase">Retention</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 6. Contact Section ────────────────────────────────────── -->
        <section id="contact" class="relative py-32 px-6 bg-transparent overflow-hidden font-mono transition-colors duration-500">
            <!-- Telemetry SVG curves & breathe rings -->
            <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_75%_65%_at_50%_50%,#000_60%,transparent_100%)] pointer-events-none" style="background-image: radial-gradient(circle, hsla(210, 100%, 60%, 0.07) 1px, transparent 1px), linear-gradient(to_right, hsla(20, 90%, 58%, 0.02) 1px, transparent 1px), linear-gradient(to_bottom, hsla(20, 90%, 58%, 0.02) 1px, transparent 1px); background-size: 28px 28px, 96px 96px, 96px 96px;"></div>

            <!-- SVG curves -->
            <div class="absolute inset-0 z-0 opacity-[0.07] dark:opacity-[0.04] pointer-events-none select-none">
                <svg class="w-full h-full min-h-[600px]" viewBox="0 0 1440 600" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                    <path d="M100 500 C400 400, 500 100, 900 300 C1100 400, 1300 100, 1500 200" stroke="currentColor" stroke-width="2" class="text-secondary" />
                    <path d="M100 450 C400 350, 500 50, 900 250 C1100 350, 1300 50, 1500 150" stroke="currentColor" stroke-width="1.5" class="text-primary" />
                    <path d="M-100 100 C300 300, 700 200, 1100 400 C1300 500, 1500 300, 1700 400" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4" class="text-muted-foreground" />
                    <path d="M-50 550 C200 400, 600 500, 900 200 C1100 100, 1300 350, 1600 250" stroke="currentColor" stroke-width="1" stroke-dasharray="6 10" class="text-accent" />
                    <path d="M1600 450 C1300 350, 1000 550, 700 300 C500 200, 200 400, -100 300" stroke="currentColor" stroke-width="1" class="text-secondary" />
                </svg>
            </div>

            <!-- Signal breathe rings -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none select-none opacity-[0.04] dark:opacity-[0.06]">
                <svg width="500" height="500" viewBox="0 0 500 500" fill="none">
                    <circle cx="250" cy="250" r="60" stroke="hsla(210, 100%, 60%, 0.4)" stroke-width="0.5" class="animate-breathe" />
                    <circle cx="250" cy="250" r="120" stroke="hsla(210, 100%, 60%, 0.25)" stroke-width="0.5" stroke-dasharray="4 8" class="animate-breathe" style="animation-delay: 1s;" />
                    <circle cx="250" cy="250" r="180" stroke="hsla(20, 90%, 58%, 0.15)" stroke-width="0.5" stroke-dasharray="2 10" class="animate-breathe" style="animation-delay: 2s;" />
                    <circle cx="250" cy="250" r="240" stroke="hsla(330, 100%, 65%, 0.1)" stroke-width="0.5" stroke-dasharray="3 12" class="animate-breathe" style="animation-delay: 3s;" />
                </svg>
            </div>

            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 pointer-events-none select-none opacity-[0.04] dark:opacity-[0.07] z-0">
                <div class="w-36 h-36 border border-foreground/30 rounded-full flex items-center justify-center">
                    <div class="w-20 h-20 border border-foreground/20 rounded-full flex items-center justify-center">
                        <div class="w-2.5 h-2.5 bg-foreground/40 rounded-full"></div>
                    </div>
                </div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-52 h-[1px] bg-foreground/15"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[1px] h-52 bg-foreground/15"></div>
            </div>

            <div class="absolute top-10 left-10 w-12 h-12 border-t-2 border-l-2 border-secondary/25 dark:border-secondary/35 pointer-events-none rounded-tl"></div>
            <div class="absolute top-10 right-10 w-12 h-12 border-t-2 border-r-2 border-primary/25 dark:border-primary/35 pointer-events-none rounded-tr"></div>
            <div class="absolute bottom-10 left-10 w-12 h-12 border-b-2 border-l-2 border-primary/25 dark:border-primary/35 pointer-events-none rounded-bl"></div>
            <div class="absolute bottom-10 right-10 w-12 h-12 border-b-2 border-r-2 border-secondary/25 dark:border-secondary/35 pointer-events-none rounded-br"></div>

            <div class="absolute top-6 left-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-red-500 animate-pulse"></span>
                <span class="font-semibold">REC [●]</span>
                <span class="text-muted-foreground/25">|</span>
                <span>STANDBY</span>
            </div>
            <div class="absolute top-6 right-12 font-mono text-[9px] tracking-[0.2em] text-muted-foreground/45 select-none pointer-events-none uppercase hidden md:flex items-center gap-3">
                <span>AUDIO [I I I I I I I I ○ ○ ○ ○]</span>
                <span class="text-muted-foreground/25">|</span>
                <span>99% [🔋]</span>
            </div>

            <div class="absolute top-4 left-6 font-mono text-[8px] tracking-[0.3em] text-muted-foreground/30 select-none uppercase pointer-events-none hidden sm:block">
                SYS_RECON: 09 // PORT_GRID_TRANSMIT
            </div>
            <div class="absolute top-4 right-6 font-mono text-[8px] tracking-[0.3em] text-muted-foreground/30 select-none uppercase pointer-events-none hidden sm:block">
                COORD: 9.9312° N, 76.2673° E
            </div>

            <!-- Content container -->
            <div class="container mx-auto max-w-6xl relative z-10">
                <div class="absolute -top-6 -left-6 w-8 h-8 border-t border-l border-secondary/30 pointer-events-none"></div>
                <div class="absolute -top-6 -right-6 w-8 h-8 border-t border-r border-secondary/30 pointer-events-none"></div>
                <div class="absolute -bottom-6 -left-6 w-8 h-8 border-b border-l border-secondary/30 pointer-events-none"></div>
                <div class="absolute -bottom-6 -right-6 w-8 h-8 border-b border-r border-secondary/30 pointer-events-none"></div>

                <div class="scroll-reveal reveal-hidden text-center mb-24">
                    <h2 class="text-3xl md:text-5xl font-display font-bold text-foreground tracking-tight mb-4">
                        Let’s create something visually unforgettable together
                    </h2>
                    <p class="text-xs uppercase tracking-widest text-primary/80 font-mono mt-2">
                        Feel Free to Execute a Message Transmission.
                    </p>
                </div>

                <!-- Contact form / links columns -->
                <div class="grid gap-12 lg:grid-cols-12 items-stretch">
                    <!-- Left: direct links -->
                    <div class="lg:col-span-4">
                        <div class="scroll-reveal reveal-hidden h-full">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 h-full p-8 flex flex-col justify-start gap-8">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(249, 115, 22, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10 flex flex-col justify-start gap-8">
                                    <div>
                                        <h3 class="text-lg font-bold text-foreground mb-2">Direct Channels</h3>
                                        <p class="text-xs text-muted-foreground leading-relaxed">
                                            Feel free to reach out via any of the secure communication links below, or use the message console.
                                        </p>
                                    </div>

                                    <div class="flex flex-col gap-3">
                                        <!-- Email link -->
                                        <a href="mailto:roshrosh881@gmail.com" class="p-4 rounded-xl border border-border hover:border-primary/50 bg-muted/40 hover:bg-primary/5 transition-all flex items-center gap-4 group cursor-pointer">
                                            <i data-lucide="mail" class="h-5 w-5 text-muted-foreground group-hover:text-primary transition-colors"></i>
                                            <div>
                                                <span class="text-[9px] font-semibold tracking-wider text-foreground block uppercase">Email</span>
                                                <span class="text-[10px] text-muted-foreground">roshrosh881@gmail.com</span>
                                            </div>
                                        </a>
                                        <!-- LinkedIn link -->
                                        <a href="https://www.linkedin.com/in/roshedhsu" target="_blank" rel="noopener noreferrer" class="p-4 rounded-xl border border-border hover:border-secondary/50 bg-muted/40 hover:bg-secondary/5 transition-all flex items-center gap-4 group cursor-pointer">
                                            <i data-lucide="linkedin" class="h-5 w-5 text-muted-foreground group-hover:text-secondary transition-colors"></i>
                                            <div>
                                                <span class="text-[9px] font-semibold tracking-wider text-foreground block uppercase">LinkedIn</span>
                                                <span class="text-[10px] text-muted-foreground">linkedin.com/in/roshedhsu</span>
                                            </div>
                                        </a>
                                        <!-- GitHub link -->
                                        <a href="https://github.com/Roshedh" target="_blank" rel="noopener noreferrer" class="p-4 rounded-xl border border-border hover:border-foreground/50 bg-muted/40 hover:bg-muted transition-all flex items-center gap-4 group cursor-pointer">
                                            <i data-lucide="github" class="h-5 w-5 text-muted-foreground group-hover:text-foreground transition-colors"></i>
                                            <div>
                                                <span class="text-[9px] font-semibold tracking-wider text-foreground block uppercase">GitHub</span>
                                                <span class="text-[10px] text-muted-foreground">github.com/Roshedh</span>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: form console -->
                    <div class="lg:col-span-8">
                        <div class="scroll-reveal reveal-hidden h-full">
                            <div class="glow-card group relative overflow-hidden rounded-2xl border border-black/10 dark:border-white/10 bg-black/[0.01] dark:bg-white/[0.03] backdrop-blur-md transition-all duration-300 p-8 h-full flex flex-col justify-between terminal-scanlines">
                                <div class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: radial-gradient(350px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), rgba(14, 165, 233, 0.15), transparent 80%);"></div>
                                <div class="pointer-events-none absolute -inset-px rounded-2xl opacity-0 transition-opacity duration-300 group-hover:opacity-100 border border-black/15 dark:border-white/15" style="background: radial-gradient(200px circle at var(--mouse-x, 0px) var(--mouse-y, 0px), var(--glow-border), transparent 60%); -webkit-mask-image: linear-gradient(black, black); mask-image: linear-gradient(black, black);"></div>
                                <div class="relative z-10 w-full">
                                    <form id="contact-message-form" class="space-y-6">
                                        <!-- Name -->
                                        <div class="space-y-2 relative">
                                            <label class="text-[10px] uppercase text-foreground/80 tracking-wider flex items-center justify-between font-mono">
                                                <span>[01] FULL_NAME_INPUT //</span>
                                                <span class="active-stream-label text-secondary animate-pulse opacity-0 transition-opacity">ACTIVE STREAM</span>
                                            </label>
                                            <input type="text" name="name" required placeholder="E.g., Jane Doe" class="w-full bg-background border border-border rounded-xl px-4 py-3 text-xs text-foreground focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/20 placeholder:text-muted-foreground/60 tracking-wide transition-all">
                                        </div>
                                        
                                        <!-- Email -->
                                        <div class="space-y-2 relative">
                                            <label class="text-[10px] uppercase text-foreground/80 tracking-wider flex items-center justify-between font-mono">
                                                <span>[02] EMAIL_ADDR_LINK //</span>
                                                <span class="active-stream-label text-secondary animate-pulse opacity-0 transition-opacity">ACTIVE STREAM</span>
                                            </label>
                                            <input type="email" name="email" required placeholder="E.g., jane@example.com" class="w-full bg-background border border-border rounded-xl px-4 py-3 text-xs text-foreground focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/20 placeholder:text-muted-foreground/60 tracking-wide transition-all">
                                        </div>

                                        <!-- Subject -->
                                        <div class="space-y-2 relative">
                                            <label class="text-[10px] uppercase text-foreground/80 tracking-wider flex items-center justify-between font-mono">
                                                <span>[03] SUBJECT_HEADER //</span>
                                                <span class="active-stream-label text-secondary animate-pulse opacity-0 transition-opacity">ACTIVE STREAM</span>
                                            </label>
                                            <input type="text" name="subject" placeholder="Collaboration / Job Opportunity" class="w-full bg-background border border-border rounded-xl px-4 py-3 text-xs text-foreground focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/20 placeholder:text-muted-foreground/60 tracking-wide transition-all">
                                        </div>

                                        <!-- Message -->
                                        <div class="space-y-2 relative">
                                            <label class="text-[10px] uppercase text-foreground/80 tracking-wider flex items-center justify-between font-mono">
                                                <span>[04] MESSAGE_BODY_STREAM //</span>
                                                <span class="active-stream-label text-secondary animate-pulse opacity-0 transition-opacity">ACTIVE STREAM</span>
                                            </label>
                                            <textarea name="message" required rows="5" placeholder="Tell me about your work, team, or ideas..." class="w-full bg-background border border-border rounded-xl px-4 py-3 text-xs text-foreground focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary/20 placeholder:text-muted-foreground/60 tracking-wide transition-all resize-none"></textarea>
                                        </div>

                                        <!-- Submit button (Magnetic) -->
                                        <div class="pt-2">
                                            <div class="magnetic inline-block w-full" data-strength="0.3">
                                                <button type="submit" class="w-full h-12 flex items-center justify-center gap-2 rounded-xl text-xs font-semibold tracking-widest uppercase border bg-foreground text-background border-foreground hover:bg-secondary hover:text-white hover:border-secondary hover:shadow-[0_0_20px_rgba(14,165,233,0.3)] transition-all duration-300">
                                                    <i data-lucide="send" class="h-4 w-4"></i>
                                                    <span>EXECUTE TRANSMISSION</span>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ── 7. Luxury Footer ──────────────────────────────────────── -->
        <footer class="border-t border-border py-12 bg-background/80 font-mono text-center text-[10px] tracking-[0.25em] text-muted-foreground select-none uppercase transition-colors duration-500">
            <div class="container mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    © <?php echo date("Y"); ?> ROSHEDH S U. All rights reserved.
                </div>
                <div class="flex gap-4 text-[9px] text-muted-foreground/45">
                    <span>VER_NODE: 1.0.0</span>
                </div>
            </div>
        </footer>

    </div> <!-- End Core Content Wrapper -->

    <!-- ── D. Photography Lightbox Modal ────────────────────────────── -->
    <div id="photo-lightbox" class="fixed inset-0 z-50 flex flex-col bg-black/95 backdrop-blur-xl p-4 md:p-8 justify-between hidden">
        <!-- Header -->
        <div class="flex justify-between items-center w-full z-10 border-b border-white/10 pb-4">
            <div>
                <span id="photo-lightbox-category" class="px-2 py-0.5 rounded bg-primary/20 text-[10px] font-mono tracking-widest text-primary uppercase"></span>
                <h4 id="photo-lightbox-title" class="text-white font-display text-lg font-bold mt-1"></h4>
            </div>
            <button id="close-photo-lightbox" class="p-2.5 rounded-full border border-white/10 bg-white/5 text-white hover:text-primary hover:border-primary transition-all duration-300">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>
        </div>

        <!-- Image frame area -->
        <div class="flex items-center justify-between w-full h-[70vh]">
            <button id="prev-photo-lightbox" class="p-3.5 rounded-full border border-white/5 bg-white/[0.02] text-white hover:bg-white/10 transition-all select-none">
                <i data-lucide="arrow-left" class="h-5 w-5"></i>
            </button>
            <div class="max-h-full max-w-[80vw] flex items-center justify-center overflow-hidden">
                <img id="photo-lightbox-img" src="" alt="Selected Frame" class="max-h-[65vh] max-w-full object-contain rounded-lg shadow-[0_0_50px_rgba(255,255,255,0.05)] animate-[scaleUp_0.4s_cubic-bezier(0.16,1,0.3,1)]">
            </div>
            <button id="next-photo-lightbox" class="p-3.5 rounded-full border border-white/5 bg-white/[0.02] text-white hover:bg-white/10 transition-all select-none">
                <i data-lucide="arrow-right" class="h-5 w-5"></i>
            </button>
        </div>

        <!-- Footer -->
        <div class="border-t border-white/10 pt-4 flex flex-col md:flex-row justify-between items-center w-full font-mono text-xs text-muted-foreground gap-2">
            <div id="photo-lightbox-count"></div>
            <div id="photo-lightbox-exif" class="text-center font-medium text-white tracking-widest uppercase"></div>
            <div class="text-right">SYSTEM: OPERATIONAL</div>
        </div>
    </div>

    <!-- ── E. Videography Lightbox Video Engine Modal ───────────────── -->
    <div id="video-lightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-xl p-4 md:p-8 hidden">
        <div class="w-full max-w-5xl border border-white/10 rounded-2xl bg-[#090909] overflow-hidden flex flex-col shadow-2xl relative">
            <!-- Header bar -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-white/5 bg-black/40 z-10">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    <span id="video-lightbox-title" class="text-xs font-mono uppercase tracking-widest text-secondary font-bold"></span>
                </div>
                <button id="close-video-lightbox" class="p-1.5 rounded-full hover:bg-white/10 border border-transparent hover:border-white/10 text-white transition-all">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>

            <!-- Video view window -->
            <div class="relative aspect-video w-full bg-black group/controls flex items-center justify-center">
                <video id="video-lightbox-element" playsinline class="h-full w-full object-contain cursor-pointer"></video>
                
                <!-- Large center click play prompt overlay -->
                <div id="video-in-overlay" class="absolute inset-0 flex items-center justify-center bg-black/30 cursor-pointer" style="display: none;">
                    <div class="w-16 h-16 rounded-full bg-white/10 border border-white/20 flex items-center justify-center backdrop-blur-sm animate-ping">
                        <i data-lucide="play" class="h-6 w-6 text-white fill-white ml-1"></i>
                    </div>
                </div>

                <!-- Custom playback control bar -->
                <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/80 to-transparent flex flex-col gap-3 opacity-0 group-hover\/controls:opacity-100 transition-opacity duration-300">
                    <!-- Progress seek timeline -->
                    <div id="video-control-timeline" class="w-full h-1 bg-white/20 rounded-full cursor-pointer hover:h-2 transition-all relative overflow-hidden">
                        <div id="video-control-progress" class="absolute top-0 left-0 h-full bg-secondary rounded-full shadow-[0_0_8px_#0ea5e9]" style="width: 0%;"></div>
                    </div>
                    
                    <!-- Buttons and parameters info -->
                    <div class="flex items-center justify-between text-white">
                        <div class="flex items-center gap-4 select-none">
                            <button id="video-control-play" class="text-xs font-mono tracking-wider hover:text-secondary transition-all">PAUSE</button>
                            <span class="text-white/20 text-xs font-mono">|</span>
                            <button id="video-control-mute" class="hover:text-secondary transition-all">
                                <i data-lucide="volume-2" class="h-4 w-4 text-white"></i>
                            </button>
                        </div>
                        <div class="text-[10px] font-mono text-muted-foreground uppercase hidden sm:block">
                            Format: H264 MP4 • AUDIO_DRIVE: ENABLED
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── F. Script Loaders ───────────────────────────────────────── -->
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Site core engine -->
    <script src="assets/js/main.js"></script>

</body>
</html>
