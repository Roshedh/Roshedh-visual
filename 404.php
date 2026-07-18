<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Roshedh Visuals</title>
    <link rel="icon" type="image/png" sizes="512x512" href="logo.png" />
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body class="bg-background text-foreground font-sans antialiased min-h-screen flex items-center justify-center relative overflow-hidden">
    <!-- Fine line grid background -->
    <div class="absolute inset-0 [mask-image:radial-gradient(ellipse_80%_80%_at_50%_50%,#000_40%,transparent_100%)] pointer-events-none select-none"
         style="background-image: linear-gradient(to right, hsla(0, 0%, 100%, 0.025) 1px, transparent 1px), linear-gradient(to bottom, hsla(0, 0%, 100%, 0.025) 1px, transparent 1px); background-size: 128px 128px;">
    </div>
    
    <!-- Warm orange blur wash -->
    <div class="absolute top-[30%] left-[35%] w-[400px] h-[400px] bg-primary/10 rounded-full blur-[120px] pointer-events-none select-none"></div>

    <div class="relative z-10 text-center px-6 max-w-md font-mono select-none">
        <div class="mb-6 inline-flex items-center justify-center w-20 h-20 rounded-full border border-primary/20 bg-primary/5 text-primary text-3xl font-bold tracking-tighter">
            !
        </div>
        <h1 class="mb-2 text-6xl font-display font-extrabold tracking-wider text-white">404</h1>
        <div class="text-[10px] text-primary uppercase tracking-[0.25em] mb-4">// ROUTE_FAILED: NOT_FOUND</div>
        <p class="mb-8 text-xs text-muted-foreground leading-relaxed">
            The target visual packet does not exist or has been relocated out of the active transmission stream.
        </p>
        <a href="index.php" class="inline-flex h-11 px-8 items-center justify-center rounded-full bg-white text-black font-semibold text-xs tracking-wider uppercase transition-all duration-300 hover:bg-primary hover:text-white border border-white">
            Return to Core
        </a>
    </div>
</body>
</html>
