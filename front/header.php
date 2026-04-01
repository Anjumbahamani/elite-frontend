<?php include "dba.php";

// Fetch categories
$sql = "SELECT * FROM combo_category WHERE deleted_at IS NULL ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Elite World</title>
    <meta name="description" content="Elite World">
    <meta name="author" content="7 Crore Technologies">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="https://eliteworldpro.com/assets/imgs/Elite-favicon.png">
    <!-- CSS here -->
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/vendor/animate.min.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/plugins/swiper.min.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/vendor/magnific-popup.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/vendor/fontawesome-pro.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/vendor/spacing.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/plugins/odometer-theme-default.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/plugins/carouselTicker.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/plugins/image-reveal-hover.css">
    <link rel="stylesheet" href="https://eliteworldpro.com/assets/css/main.css">
    <!-- Pro CDN (only if you have access) -->
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v6.4.0/css/all.css">

</head>
<style>
.img-fluid {
        height: 90px;
    }
</style>
<body class="body-1">

 

    <!-- preloader start -->
    <div class="loading-form">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!-- preloader end -->

    <!-- Backtotop start -->
    <div id="scroll-percentage">
        <span id="scroll-percentage-value"></span>
    </div>
    <!-- Backtotop end -->

    <!-- cursorAnimation start -->
    <div class="cursor-wrapper relative">
        <div class="cursor"></div>
        <div class="cursor-follower"></div>
    </div>
    <!-- cursorAnimation end -->

    <!-- search popup start -->
    <div class="search__popup">
        <div class="container">
            <div class="row gx-30">
                <div class="col-xxl-12">
                    <div class="search__wrapper">
                        <div class="search__top d-flex justify-content-between align-items-center">
                            <div class="search__logo">
                                <a href="https://eliteworldpro.com/">
                                    <img src="https://eliteworldpro.com/assets/imgs/logo/logo-white.svg" alt="img" loading="lazy">
                                </a>
                            </div>
                            <div class="search__close">
                                <button type="button" class="search__close-btn search-close-btn">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                                        <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="search__form">
                            <form action="#">
                                <div class="search__input">
                                    <input class="search-input-field" type="text" placeholder="Type here to search...">
                                    <span class="search-focus-border"></span>
                                    <button type="submit">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                            <path
                                                d="M9.55 18.1C14.272 18.1 18.1 14.272 18.1 9.55C18.1 4.82797 14.272 1 9.55 1C4.82797 1 1 4.82797 1 9.55C1 14.272 4.82797 18.1 9.55 18.1Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M19.0002 19.0002L17.2002 17.2002" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- search popup end -->

    <!-- Offcanvas area start -->
    <div class="fix">
        <div class="offcanvas__area">
            <div class="offcanvas__wrapper">
                <div class="offcanvas__content">
                    <div class="offcanvas__top d-flex justify-content-between align-items-center">
                        <div class="offcanvas__logo">
                            <a href="https://eliteworldpro.com/">
                                <img src="https://eliteworldpro.com/assets/imgs/Elite-favicon.png" alt="logo not found" loading="lazy">
                            </a>
                        </div>
                        <div class="offcanvas__close">
                            <button class="offcanvas-close-icon animation--flip">
                                <span class="offcanvas-m-lines">
                                    <span class="offcanvas-m-line line--1"></span><span
                                        class="offcanvas-m-line line--2"></span><span
                                        class="offcanvas-m-line line--3"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                    <div class="mobile-menu fix"></div>
                    <div class="offcanvas__social">
                        <h4 class="offcanvas__title mb-20">Subscribe & Follow</h4>
                        <p class="mb-30">Stay ahead with other updates, Subscribe to our newsletter to receive the
                            latest news, exclusive content, and offers.
                            Follow our journey and connect with uson social media</p>
                        <ul class="header-top-socail-menu d-flex">
                            <li><a href="https://www.facebook.com/people/Elite-World/61579218570154/"><i
                                        class="fab fa-facebook-f"></i></a></li>
                            <li><a
                                    href="https://www.linkedin.com/authwall?trk=bf&trkInfo=AQF4kRzJL7xU6AAAAZiIswtg6n0vaCyYg9w-DUU7Td3oxRiaS7iD9UYc31SkLRO2EeXadWGzDxsmB6McP1203LGLOkv3VYJ5dKeKnWImXr_-jeLKqep00NO-GCdhU-1bmQe5RKk=&original_referer=&sessionRedirect=https%3A%2F%2Fwww.linkedin.com%2Fin%2Felite-world-71368a379%2F"><i
                                        class="fa-brands fa-linkedin-in"></i></a></li>
                            <li><a href="https://x.com/EliteWorld_in"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="https://www.instagram.com/eliteworld.pro/"><i
                                        class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                    <div class="offcanvas__btn">
                        <div class="header__btn-wrap">
                            <a href="https://eliteworldpro.com/" class="rr-btn__header d-sm-none mb-10 w-100">
                                <span class="btn-wrap">
                                    <span class="text-one">Get Started</span>
                                    <span class="text-two">Get Started</span>
                                </span>
                            </a>
                            <a href="products.php" class="rr-btn__header w-100">
                                <span class="btn-wrap">
                                    <span class="text-one">Purchase Now</span>
                                    <span class="text-two">Purchase Now</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas__overlay"></div>
    <div class="offcanvas__overlay-white"></div>
    <!-- Offcanvas area start -->

    <!-- Header area start -->
    <header>
        <div id="header-sticky" class="header__area header-3">
            <div class="container">
                <div class="mega__menu-wrapper p-relative">
                    <div class="header__main">
                        <div class="header__logo">
                            <a href="https://eliteworldpro.com/">
                                <div class="logo">
                                    <img class="img-fluid" src="https://eliteworldpro.com/assets/imgs/logo/Header Logo.png" alt="logo not found"
                                        loading="lazy">
                                </div>
                            </a>
                        </div>

                        <div class="mean__menu-wrapper d-none d-lg-block">
                            <div class="main-menu main-menu-3">
                                <nav id="mobile-menu">
                                    <ul>
                                        <li class="">
                                            <a href="https://eliteworldpro.com/">Home</a>
                                        </li>
                                        <li><a href="https://eliteworldpro.com/about-us.php">About us</a></li>
                                        <li class="has-dropdown ">
                                            <a href="javascript:void(0)">Pages</a>
                                            <ul class="submenu">
                                                <li><a href="https://eliteworldpro.com/vision-mission.php">Vision & Mission</a></li>
                                                <li><a>Our Team</a></li>
                                                 <!--<li><a href="https://eliteworldpro.com/team.php">Our Team</a></li>-->
                                                <li><a href="https://eliteworldpro.com/distributors.php">Distributors</a></li>
                                                <li><a href="https://eliteworldpro.com/blog.php">Testimonials</a></li>
                                                <li><a href="https://eliteworldpro.com/upcomingproducts.php">Upcoming Products</a></li>
                                                <li><a href="https://eliteworldpro.com/contact.php">Contact Us</a></li>
                                            </ul>
                                        </li>
                                        <li class="has-dropdown">
    <a href="javascript:void(0)">Products</a>
    <ul class="submenu">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <li>
                    <?php 
                        // Condition: Redirect only if ID is 1, otherwise disable the link
                        $url = ($row['id'] == 1) 
                               ? "https://eliteworldpro.com/category/?" . (int)$row['id'] 
                               : "javascript:void(0);";
                    ?>
                    <a href="<?= $url ?>">
                        <?= htmlspecialchars($row['name']) ?>
                    </a>
                </li>
            <?php endwhile; ?>
        <?php else: ?>
            <li><a href="javascript:void(0)">No Categories available</a></li>
        <?php endif; ?>
    </ul>
</li>
                                        <li class="has-dropdown">
                                            <a href="javascript:void(0)">Career</a>
                                            <ul class="submenu">
                                                <li><a href="https://eliteworldpro.com/service-details.php">Distributors</a></li>
                                                <li><a href="https://eliteworldpro.com/service.php">Jobs</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="https://eliteworldpro.com/contact.php">Contact Us</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <div class="header__right">
                            <div class="header__action d-flex align-items-center">
                                <div class="header__btn-wrap align-items-center d-inline-flex">
                                    <div class="rr-header-icon-search d-none d-sm-flex"></div>

                                    <div class="rr-header-contact-btn d-flex align-items-center">
                                        <a id="registerLoginLink" href="#" class="rr-btn__header">
                                            <span class="btn-wrap">
                                                <span class="text-one">Login</span>
                                                <span class="text-two">Login</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>

                                <div class="header__hamburger ml-30 d-xl-none">
                                    <div class="sidebar__toggle">
                                        <a class="bar-icon" href="javascript:void(0)">
                                            <span></span>
                                            <span></span>
                                            <span></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Offcanvas Menu -->
        <div class="offcanvas offcanvas-end" id="mobileMenuOffcanvas">
            <div class="offcanvas-header">
                <a href="https://eliteworldpro.com/" class="offcanvas-logo">
                    <img src="https://eliteworldpro.com/assets/imgs/logo/elite-svg.svg" alt="Logo" loading="lazy">
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <nav class="mobile-menu">
                    <ul>
                        <li><a href="https://eliteworldpro.com/">Home</a></li>
                        <li><a href="https://eliteworldpro.com/about-us.php">About us</a></li>
                        <li class="menu-item-has-children">
                            <a href="javascript:void(0)">Pages</a>
                            <ul class="sub-menu">
                                <li><a href="https://eliteworldpro.com/vision-mission.php">Vision & Mission</a></li>
                                <li><a href="">Team</a></li>
                                <!--<li><a href="https://eliteworldpro.com/team.php">Team</a></li>-->
                                <li><a href="https://eliteworldpro.com/products.php">Products</a></li>
                                <li><a href="https://eliteworldpro.com/upcomingproducts.php">Upcoming products</a></li>
                                <li><a href="https://eliteworldpro.com/distributors.php">Distributors</a></li>
                                <li><a href="https://eliteworldpro.com/blog.php">Testimonials</a></li>
                                <li><a href="https://eliteworldpro.com/upcomingproducts.php">Upcoming Products</a></li>
                                <li><a href="https://eliteworldpro.com/contact.php">Contact Us</a></li>
                            </ul>
                        </li>
                        <li class="menu-item-has-children">
                        <a href="javascript:void(0)">Products</a>
                        <ul class="sub-menu">
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li>
                <?php 
                    // Check if the ID is 1 to determine the link destination
                    $link = ($row['id'] == 1) 
                            ? "https://eliteworldpro.com/category.php?slug=" . htmlspecialchars($row['slug']) 
                            : "javascript:void(0);";
                ?>
                <a href="<?= $link ?>">
                    <?= htmlspecialchars($row['name']) ?>
                </a>
            </li>
        <?php endwhile; ?>
    <?php else: ?>
        <li><a href="#">No Categories</a></li>
    <?php endif; ?>
</ul>
                    </li>
                        <li><a href="https://eliteworldpro.com/contact.php">Contact</a></li>
                    </ul>
                </nav>

                <div class="mobile-register-btn">
                    <a id="registerLoginLink" href="#" class="rr-btn__header1">
                        <span class="btn-wrap">
                            <span class="text-one">Login</span>
                            <span class="text-two">Login</span>
                        </span>
                    </a>
                </div>

                <div class="mobile-contact-info">
                    <div class="mobile-contact-item">
                        <a
                            href="https://www.google.com/maps/place/ROYS+EMIPRE+PVT+LTD/@15.3496742,75.1451155,17z/data=!3m1!4b1!4m6!3m5!1s0x3bb8d7b2936dc8e3:0xaa6d42c2377838c3!8m2!3d15.3496742!4d75.1451155!16s%2Fg%2F11w37j9nvx?entry=ttu&g_ep=EgoyMDI1MDczMC4wIKXMDSoASAFQAw%3D%3D">
                            <i class="fas fa-map-marker-alt"></i>
                            # 46, 3rd Floor, Galaxy Mall, J C Nagar, Hubali - 580020
                        </a>
                    </div>
                    <div class="mobile-contact-item">
                        <a href="mailto:roysempire@gmail.com">
                            <i class="fas fa-envelope"></i>
                            roysempire@gmail.com
                        </a>
                    </div>
                    <div class="mobile-social-links">
                        <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://twitter.com/"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Header area end -->