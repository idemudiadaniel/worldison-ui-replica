<?php

/**
 * Worldison Academy
 * Public Header
 *
 * Responsibilities:
 * - Start the session when necessary
 * - Determine the current page
 * - Determine authentication state
 * - Load public assets using root-relative URLs
 * - Render the public navigation
 *
 * IMPORTANT:
 * This header is for public HTML pages only.
 * Do NOT include it in:
 *
 * - Paystack callback
 * - Paystack webhook
 * - Paystack API endpoints
 * - Other PHP-only processing endpoints
 */


/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/*
|--------------------------------------------------------------------------
| Application Base Path
|--------------------------------------------------------------------------
|
| Worldison Academy is currently installed at the domain root:
|
| https://academy.worldison.org/
|
| Therefore:
|
| /assets/
| /admin/
| /login.php
|
| are all root-relative paths.
|
| If the application is later moved into a subdirectory,
| change this one value.
|
*/

$basePath = '';

/*
|--------------------------------------------------------------------------
| Current Page
|--------------------------------------------------------------------------
*/

$current_page = basename(
    $_SERVER['PHP_SELF'] ?? ''
);


/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

$is_logged_in = !empty(
    $_SESSION['user_id']
);


/*
|--------------------------------------------------------------------------
| Page Title
|--------------------------------------------------------------------------
|
| Individual pages can define $page_title before including
| this header.
|
*/

$page_title = $page_title ?? 'Worldison Academy';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') ?>
    </title>


    <!--
    |--------------------------------------------------------------------------
    | SEO
    |--------------------------------------------------------------------------
    -->

    <meta
        name="description"
        content=""
    >

    <meta
        name="keywords"
        content=""
    >


    <!--
    |--------------------------------------------------------------------------
    | Favicons
    |--------------------------------------------------------------------------
    -->

    <link
        rel="icon"
        href="<?= $basePath ?>/assets/img/favicon.png"
    >

    <link
        rel="apple-touch-icon"
        href="<?= $basePath ?>/assets/img/apple-touch-icon.png"
    >


    <!--
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >


    <!--
    |--------------------------------------------------------------------------
    | Bootstrap Icons
    |--------------------------------------------------------------------------
    -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
        rel="stylesheet"
    >


    <!--
    |--------------------------------------------------------------------------
    | Vendor CSS
    |--------------------------------------------------------------------------
    -->

    <link
        rel="stylesheet"
        href="<?= $basePath ?>/assets/vendor/bootstrap/css/bootstrap.min.css"
    >

    <link
        rel="stylesheet"
        href="<?= $basePath ?>/assets/vendor/aos/aos.css"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css"
    >


    <!--
    |--------------------------------------------------------------------------
    | Main CSS
    |--------------------------------------------------------------------------
    -->

    <link
        rel="stylesheet"
        href="<?= $basePath ?>/assets/css/main.css"
    >

</head>


<body
    class="<?= htmlspecialchars(
        str_replace('.php', '', $current_page),
        ENT_QUOTES,
        'UTF-8'
    ) ?>"
>


<!--
|--------------------------------------------------------------------------
| Header
|--------------------------------------------------------------------------
-->

<header
    id="header"
    class="header d-flex align-items-center sticky-top"
>

    <div
        class="container-fluid container-xl position-relative d-flex align-items-center"
    >


        <!--
        |--------------------------------------------------------------------------
        | Logo
        |--------------------------------------------------------------------------
        -->

<a
    href="<?= $basePath ?>/index.php"
    class="logo d-flex align-items-center me-auto"
>
    <img
        src="<?= $basePath ?>/assets/img/logo.png"
        alt="Worldison Academy"
        class="site-logo"
    >

    <h1 class="sitename mb-0">
        Worldison Academy
    </h1>
</a>

        


        <!--
        |--------------------------------------------------------------------------
        | Navigation
        |--------------------------------------------------------------------------
        -->

        <nav
            id="navmenu"
            class="navmenu"
        >

            <ul>

                <li>

                    <a
                        href="<?= $basePath ?>/index.php"
                        class="<?= $current_page === 'index.php' ? 'active' : '' ?>"
                    >
                        Home
                    </a>

                </li>


                <li>

                    <a
                        href="<?= $basePath ?>/about.php"
                        class="<?= $current_page === 'about.php' ? 'active' : '' ?>"
                    >
                        About
                    </a>

                </li>


                <li>

                    <a
                        href="<?= $basePath ?>/courses.php"
                        class="<?= $current_page === 'courses.php' ? 'active' : '' ?>"
                    >
                        Courses
                    </a>

                </li>


                <li>

                    <a
                        href="<?= $basePath ?>/contact.php"
                        class="<?= $current_page === 'contact.php' ? 'active' : '' ?>"
                    >
                        Contact
                    </a>

                </li>

            </ul>


            <!--
            |--------------------------------------------------------------------------
            | Mobile Navigation Toggle
            |--------------------------------------------------------------------------
            -->

            <i
                class="mobile-nav-toggle d-xl-none bi bi-list"
            ></i>

        </nav>


        <!--
        |--------------------------------------------------------------------------
        | Authentication Button
        |--------------------------------------------------------------------------
        -->

        <?php if ($is_logged_in): ?>

            <a
                class="btn-getstarted"
                href="<?= $basePath ?>/admin/dashboard.php"
            >
                Dashboard
            </a>

        <?php else: ?>

            <a
                class="btn-getstarted"
                href="<?= $basePath ?>/login.php"
            >
                Login / Signup
            </a>

        <?php endif; ?>


    </div>

</header>


<!--
|--------------------------------------------------------------------------
| Main Content Begins
|--------------------------------------------------------------------------
-->