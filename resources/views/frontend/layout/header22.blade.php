@php
    $current_page = basename(request()->path());
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- ## CHARACTER ENCODING & VIEWPORT ## -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- ## SEO META TAGS ## -->
    <meta name="description" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI - Create professional resumes in minutes with AI assistance. Explore job opportunities and enhance your skills with our integrated learning management system.">
    <meta name="keywords" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI, resume builder, hiring process, recruitment, artificial intelligence, job application">
    <meta name="author" content="Talent-Hub Team">
    <meta name="robots" content="index, follow">

    <!-- ## THEME & MOBILE OPTIMIZATION ## -->
    <meta name="theme-color" content="#4285f4">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <!-- ## CANONICAL URL ## -->
    <link rel="canonical" href="https://example.com" />

    <!-- ## OPEN GRAPH META TAGS ## -->
    <meta property="og:title" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI" />
    <meta property="og:description"
        content="Create stunning CVs in minutes with AI assistance and streamline your hiring process with intelligent automation." />
    <meta property="og:image" content="assets/images/og-image.png" />
    <meta property="og:image:alt" content="Talent-Hub Platform Preview" />
    <meta property="og:url" content="https://example.com" />
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="Talent-Hub" />
    <meta property="og:locale" content="en_US" />

    <!-- ## TWITTER CARD META TAGS ## -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI">
    <meta name="twitter:description"
        content="Create stunning CVs in minutes with AI assistance and streamline your hiring process.">
    <meta name="twitter:image" content="assets/images/twitter-card.png">
    <meta name="twitter:creator" content="@wrapppernetwork">

    <!-- ## STRUCTURED DATA (JSON-LD) ## -->


    <!-- ## PAGE TITLE ## -->
    <title>Talent-Hub: Build Smart Resumes, Land Jobs & Upgrade Skills with AI</title>

    <!-- ## FAVICON & APPLE TOUCH ICONS ## -->
    <link rel="icon" href="assets/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="assets/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/favicon-16x16.png">
    <link rel="manifest" href="assets/site.webmanifest">

    <!-- ## PRECONNECT FOR PERFORMANCE ## -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">

    <!-- ## GOOGLE FONTS ## -->


    <!-- ## FONT AWESOME 6 ICONS ## -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- ## BOOTSTRAP 5.3+ CSS ## -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- ## CUSTOM STYLES ## -->

    <link rel="stylesheet" href="{{ asset('css/animation.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">



</head>

<body>
    <!-- Top Bar -->
    @include('layouts.partials.topbar')
    <!-- end top bar -->

    <!-- =========================
    NAVIGATION HEADER SECTION
    ========================== -->

    <div class="offcanvas offcanvas-start p-4" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions"
        aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <!-- Header -->
            <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">Your Cart</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <!-- Body with items -->
        <div class="cart-body">
            <!-- First Cart Item -->
            <div class="cart-item mb-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="item-info">
                        <h5 class="item-title">Standard</h5>
                        <p class="item-details mb-2">Plan Duration: Monthly</p>
                        <a href="#" class="remove-link">Remove</a>
                    </div>
                    <div class="price">
                        <button class="btn-remove-item" aria-label="Remove item"><i
                                class="fa-solid fa-xmark"></i></button>
                        <div class="item-price pt-4">$12 USD</div>
                    </div>
                </div>
            </div>

            <!-- Second Cart Item -->
            <div class="cart-item">

                <div class="d-flex justify-content-between align-items-start">
                    <div class="item-info">
                        <h5 class="item-title">Standard</h5>
                        <p class="item-details mb-2">Plan Duration: Monthly</p>
                        <a href="#" class="remove-link">Remove</a>
                    </div>
                    <div class="price">
                        <button class="btn-remove-item" aria-label="Remove item"><i
                                class="fa-solid fa-xmark"></i></button>
                        <div class="item-price pt-4">$12 USD</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer with Summary and Checkout Button -->
        <div class="cart-footer">
            <div class="cart-summary mb-3">
                <!-- Subtitle Row -->
                <div class="summary-row d-flex justify-content-between">
                    <span>Subtitle:</span>
                    <span>$ 24.00 USD</span>
                </div>
                <hr>
                <!-- Total Row -->
                <div class="total-row d-flex justify-content-between">
                    <span>Your Total Shopping</span>
                    <span>$ 24.00 USD</span>
                </div>
            </div>

            <div class="theme-btn w-100">
                <a href="review.php">Continue to Checkout</a>
            </div>
        </div>
    </div>
    <header>
        <!-- nav bar -->
        @include('layouts.partials.navbar')
        <!-- end nav bar -->
    </header>
    <!-- =========================
    END NAVIGATION HEADER
    ========================== -->

    <!-- ## MAIN CONTENT AREA ## -->
