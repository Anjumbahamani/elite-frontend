<?php include "header.php"; ?>
    <main>
        <!-- Banner area start -->
<section class="banner overflow-hidden">
    <div class="swiper banner__slider">
        <div class="swiper-wrapper">
            <?php
            // Fetch banners from database
            $bannerQuery = "SELECT * FROM banners WHERE status = 'active' AND deleted_at IS NULL ORDER BY sort_order ASC";
            $bannerResult = mysqli_query($conn, $bannerQuery);
            
            if (mysqli_num_rows($bannerResult) > 0) {
                while ($banner = mysqli_fetch_assoc($bannerResult)) {
            ?>
            <div class="swiper-slide">
                <div class="banner__item banner__space theme-bg-heading-primary">
                    <div class="banner__item-bg" data-background="<?= htmlspecialchars("https://eliteworldpro.com/assets/imgs/banner/".$banner['background_image']) ?>"></div>
                    <div class="container rr-shape-p-c_1">
                        <div class="banner__item-shape-1 rr-shape-p-s_1 rr-upDown"><img
                                src="assets/imgs/banner/shape-1.png" alt="" loading="lazy"></div>
                        <div class="banner__item-shape-2 rr-shape-p-s_1 rr-upDown"><img
                                src="assets/imgs/banner/shape-2.png" alt="" loading="lazy"></div>
                        <div class="banner__item-shape-3 rr-shape-p-s_1 rr-upDown"><img
                                src="assets/imgs/banner/shape-3.png" alt="" loading="lazy"></div>
                        <div class="banner__item-shape-4 rr-shape-p-s_1 rr-upDown"><img
                                src="assets/imgs/banner/shape-4.png" alt="" loading="lazy"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="banner__item-content">
                                    <?php if (!empty($banner['subtitle'])): ?>
                                    <h4 class="banner__item-sub-title color-white rr-fw-sbold text-decoration-underline mb-25">
                                        <?= htmlspecialchars($banner['subtitle']) ?>
                                    </h4>
                                    <?php endif; ?>
                                    
                                    <h1 class="banner__item-title h1-70 rr-fw-bold color-white mb-10 rr-br-hidden-lg">
                                        <?= htmlspecialchars($banner['title']) ?>
                                    </h1>
                                    <?php if (!empty($banner['sub_subtitle'])): ?>
                                    <h4  style="text-decoration:none !important;"  class="banner__item-sub-title color-white rr-fw-sbold text-decoration-underline mb-25">
                                        <?= htmlspecialchars($banner['sub_subtitle']) ?>
                                    </h4>
                                    <?php endif; ?>
                                    <?php if (!empty($banner['description'])): ?>
                                    <p class="des color-white rr-br-hidden-lg mb-35">
                                        <?= htmlspecialchars($banner['description']) ?>
                                    </p>
                                    <?php endif; ?>

                                    <?php if (!empty($banner['button_link'])): ?>
                                    <div class="banner__item-content-link d-flex align-items-center flex-wrap">
                                        <a href="<?= htmlspecialchars($banner['button_link']) ?>" target="_blank" class="rr-btn">
                                            <span class="btn-wrap">
                                                <span class="text-one"><?= htmlspecialchars($banner['button_text']) ?></span>
                                                <span class="text-two"><?= htmlspecialchars($banner['button_text']) ?></span>
                                            </span>
                                        </a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                // Fallback if no banners in database
            ?>
            <div class="swiper-slide">
                <div class="banner__item banner__space theme-bg-heading-primary">
                    <div class="banner__item-bg" data-background="assets/imgs/banner/default.jpg"></div>
                    <div class="container rr-shape-p-c_1">
                        <div class="row">
                            <div class="col-12">
                                <div class="banner__item-content">
                                    <h1 class="banner__item-title h1-70 rr-fw-bold color-white mb-10">
                                        Default Banner
                                    </h1>
                                    <p class="des color-white mb-35">
                                        Please add banners through the admin panel.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="banner__slider__controller-view">
            <div class="swiper-pagination"></div>
            <div class="timer-swiper">
                <div class="timer-swiperAfter"></div>
            </div>
        </div>
        <div class="banner__slider__arrow">
            <button class="banner__slider__arrow-prev">
                <svg width="20" height="11" viewBox="0 0 20 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 5.5L1 5.5" stroke="white" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M6.25 1L1 5.5L6.25 10" stroke="white" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
            <button class="banner__slider__arrow-next">
                <svg width="20" height="11" viewBox="0 0 20 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 5.5L19 5.5" stroke="white" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M13.75 1L19 5.5L13.75 10" stroke="white" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</section>
<!-- Banner area end -->

        <!-- about us  1-->
        <section class="about-us-2 section-space overflow-hidden">
            <div class="container">
                <div class="row flex-column-reverse flex-xl-row">
                    <div class="col-xl-6">
                        <div class="about-us-2__media">

                            <div class="about-us-2__star-shape rr-downUp">
                                <img src="./assets/imgs/about-us-2/star-shape.png" alt="image not found" loading="lazy">
                            </div>

                            <div class="about-us-2__left-shape rr-downUp">
                                <img src="./assets/imgs/about-us-2/bulet-shape.png" alt="image not found"
                                    loading="lazy">
                            </div>
                            <div class="about-us-2__right-shape rr-downUp">
                                <img src="./assets/imgs/about-us-2/circle-shape.png" alt="image not found"
                                    loading="lazy">
                            </div>
                            <div class="about-us-2__thumb-1 wow clip-t-b">
                                <img src="./assets/imgs/about-us-2/office 01.jpg" alt="image not found" loading="lazy">
                            </div>
                            <div class="about-us-2__thumb-2 wow clip-t-b">
                                <img src="./assets/imgs/about-us-2/Team.jpg" alt="image not found" loading="lazy">
                            </div>

                            <div class="about-us-2__customer">
                                <!-- <div class="about-us-2__customer-shape">
                                    <img src="./assets/imgs/about-us-2/count-shape.png" alt="image not found">
                                </div> -->
                                <h3><span class="odometer" data-count="180">0</span>+</h3>
                                <h6>Distributors in Karnataka</h6>

                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="about-us-2__content">
                            <div class="section__title-wrapper">
                                <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                        class="left-separetor"></span>Who We Are</span>
                                <h2 class="section__title title-animation text-capitalize mb-15 mb-xs-10 rr-br-hidden-md"
                                    data-cursor="-opaque"> We Build Your Dream <br> With Passion.</h2>
                                <p class="mb-40 mb-xs-30">Elite World is a purpose-driven platform that goes beyond
                                    business. We are rooted in ethical practices, offering transparent pricing and
                                    dependable service while ensuring that every customer and partner feels valued. With
                                    a diverse range of trusted products available on a single, user-friendly platform.
                                </p>
                            </div>

                            <ul class="about-us__list mb-25">
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Ethical Business
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Dignity Leadership
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Equal Opportunity
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Reliable Growth
                                </li>
                            </ul>
                            <div class="about-us-2__btn-box">
                                <a href="about-us.php" class="rr-btn">
                                    <span class="btn-wrap">
                                        <span class="text-one">Discover More</span>
                                        <span class="text-two">Discover More</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about us-->

        <!-- home 1-->


        <!-- latest-project area start -->
        <!-- latest-project area end -->
        <section class="what-we-do-2 section-space1 section-bg-2 overflow-hidden">
            <div class="container rr-shape-p-c_1">
                <div class="rr-upDown">
                    <div class="what-we-do-2__text rr-shape-p-s_1">Categories</div>
                </div>
                <!-- <div class="what-we-do-2__shape-1 rr-shape-p-s_1 rr-upDown">
                    <img src="assets/imgs/what-we-do-2/shape-2.png" alt="" />
                </div> -->
                <div class="what-we-do-2__shape-2 rr-shape-p-s_1 rr-downUp">
                    <img src="assets/imgs/what-we-do-2/shape-3.png" alt="" loading="lazy" />
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                            <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                    class="left-separetor"></span>Solutions We
                                Give<span data-width="40px" class="right-separetor"></span></span>
                            <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                                data-cursor="-opaque">
                                Our Categories
                            </h2>
                        </div>
                    </div>
                </div>

          <?php
// 1. Database Query
$sql = "SELECT * FROM combo_category WHERE deleted_at IS NULL ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<div class="row mb-minus-30">
    <?php 
    if ($result && mysqli_num_rows($result) > 0): 
        mysqli_data_seek($result, 0); 

        while ($row = mysqli_fetch_assoc($result)): 
            // Prepare dynamic data
            $cat_id    = $row['id']; // Keep as raw value for comparison
            $cat_name  = htmlspecialchars($row['name']);
            
            // LOGIC: Only allow link if ID is 1
            if ($cat_id == 1) {
                $cat_link = "category.php?" . htmlspecialchars($cat_id);
                $is_clickable = true;
            } else {
                $cat_link = "javascript:void(0)";
                $is_clickable = false;
            }
            
            $image_file = !empty($row['image_url']) ? $row['image_url'] : 'default.jpg';
            $cat_image  = "https://eliteworldpro.com/roys-backend-api/public/storage/" . $image_file;
    ?>
        <div class="col-lg-4 col-md-6">
            <div class="latest-project__item mb-30">
                <div class="latest-project__item-thumb">
                    <img src="<?= $cat_image ?>" alt="<?= $cat_name ?>" loading="lazy">
                </div>
                <div class="latest-project__item-content">
                    <div class="icon__wrapper">
                        <a href="<?= $cat_link ?>" class="icon" <?= !$is_clickable ? 'style="cursor: default;"' : '' ?>>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z" fill="white" />
                            </svg>
                        </a>
                    </div>

                    <div class="text">
                        <h4 class="title color-white">
                            <?php if ($is_clickable): ?>
                                <a href="<?= $cat_link ?>"><?= $cat_name ?></a>
                            <?php else: ?>
                                <?= $cat_name ?> <?php endif; ?>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    <?php 
        endwhile; 
    endif; 
    ?>
</div>

                <!----------------------------------------------------------------------  -->
                
            </div>
        </section>

        <!-- our-project area start -->
        <section class="our-project our-project__down our-project__space theme-bg-heading-primary overflow-hidden mt-5">
            <div class="container position-relative z-1 b-t__scroll-container">
                <!--data-target="b-t__scroll-container"-->
                <div class="big-text__scroll-3 b-t__scroll" data-target=".b-t__scroll-container"
                    data-target-height="-30" style="margin-left: -160px;">PRODUCTS</div>

                <div class="row align-items-lg-end align-items-center">
                    <div class="col-xl-6">
                        <div class="section__title-wrapper text-center text-xl-start">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Our Products</span>
                            <h2 class="section__title title-animation text-capitalize color-white mb-0 rr-br-hidden-md"
                                data-cursor="-opaque">Explore Recent Products</h2>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div
                            class="d-flex justify-content-xl-end mt-xs-20 mt-sm-20 mt-md-20 mt-lg-20 justify-content-center rr-mb-13-hide-xl">
                            <a href="https://eliteworldpro.com/category/?1" class="rr-btn">
                                <span class="btn-wrap">
                                    <span class="text-one">View All Products</span>
                                    <span class="text-two">View All Products</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="our-project overflow-hidden position-relative z-9">
            <div class="swiper our-project__slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img1.jpg" alt="" loading="
                                lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img2.jpg" alt="" loading="lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img3.jpg" alt="" loading="lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img4.jpg" alt="" loading="lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img5.jpg" alt="" loading="lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="our-project__slider-item">
                            <div class="our-project__slider-item-thumbnail">
                                <img src="assets/imgs/project__slider/img6.jpg" alt="" loading="lazy">
                            </div>
                            <div class="our-project__slider-item-content text-center">
                                <div class="icon">
                                    <a href="https://eliteworldpro.com/category/?1">
                                        <svg width="34" height="30" viewBox="0 0 34 30" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M32.8798 13.8798L20.0526 1.05263C19.4492 0.449229 18.468 0.449134 17.8647 1.05241C17.2614 1.65569 17.2615 2.63695 17.8649 3.24034L28.0464 13.4218L2.21887 13.4226C1.36359 13.4226 0.670816 14.1153 0.670899 14.9706C0.670982 15.8259 1.36389 16.5188 2.21918 16.5189L28.0467 16.5181L17.8672 26.6976C17.2639 27.3009 17.264 28.2822 17.8674 28.8855C18.4708 29.4889 19.4521 29.489 20.0553 28.8858L32.8767 16.0644C33.4833 15.4644 33.4832 14.4832 32.8798 13.8798Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>
                                <h4 class="title color-white mb-0 mt-35"><a href="https://eliteworldpro.com/category/?1">All Your Needs, One
                                        Platform</a></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- our-project area end -->

        <!-- my section -->
<!-- 
        <section class="weather-section mt-35">
            <h2>Why Choose Our Smart Weather Station</h2>
            <p class="subtext">
                Empowering farmers with AI-powered insights and precision
                climate monitoring
            </p>

            <div class="content-container">
                
                <div class="image-container">
                    <img src="assets/imgs/weather-images/img1.png" alt="Smart Weather Station" loading="lazy">
                   
                    <p class="caption">Smart Weather Station in operation</p>
                </div>

               
                <div class="features">
                    <div class="feature-box">
                        <div class="icon red"><i class="fas fa-wave-square"></i></div>
                        <div class="text">
                            <h3>Real-Time Data Accuracy</h3>
                            <p>Delivers hyperlocal, minute-by-minute updates on weather and soil conditions for timely
                                decisions.</p>
                        </div>
                    </div>

                    <div class="feature-box">
                        <div class="icon red"><i class="fas fa-chart-line"></i></div>
                        <div class="text">
                            <h3>AI-Driven Insights</h3>
                            <p>Transforms raw sensor data into actionable recommendations to improve crop health and
                                yield.</p>
                        </div>
                    </div>

                    <div class="feature-box">
                        <div class="icon red"><i class="fas fa-mobile-alt"></i></div>
                        <div class="text">
                            <h3>Remote Accessibility</h3>
                            <p>Access historical and live weather data anytime, anywhere through mobile or web app.</p>
                        </div>
                    </div>

                    <div class="feature-box">
                        <div class="icon red"><i class="fas fa-exclamation-triangle"></i></div>
                        <div class="text">
                            <h3>Disaster Risk Reduction</h3>
                            <p>Early warnings for droughts, storms, or frost conditions to help prevent major crop
                                losses.</p>
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div
                            class="d-flex justify-content-xl-end mt-xs-20 mt-sm-20 mt-md-20 mt-lg-20 justify-content-center rr-mb-13-hide-xl">
                            <a href="agri_vsence.php" class="rr-btn">
                                <span class="btn-wrap">
                                    <span class="text-one">Know More</span>
                                    <span class="text-two">Know More</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </section> -->
        <!-- my sectionend -->


        <!-- mission area start -->
        <section class="mission section-space__bottom overflow-hidden mt-5">
            <div class="container rr-shape-p-c_1">
                <div class="mission-bg rr-shape-p-s_1 leftRight"
                    data-background="assets/imgs/mission/elite-pattern.jpg"></div>
                <div class="row mb-60 mb-sm-40 mb-xs-35 align-items-center">
                    <div class="col-lg-6">
                        <div class="section__title-wrapper text-center text-lg-start">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Mission</span>
                            <h2 class="section__title title-animation text-capitalize mb-15 rr-br-hidden-md"
                                data-cursor="-opaque">Elite world is empowering Business with Ethics and Values
                            </h2>
                            <p class="rr-br-hidden-md mb-0">where every distributor, customer, and associate becomes a
                                valued contributor to our shared mission</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div
                            class="d-flex justify-content-xl-end mt-xs-25 mt-sm-25 mt-md-25 mt-lg-25 justify-content-center pl-110 rr-pl-none-xl">
                            <div class="skill-one__progress">
                                <div class="skill-one__progress-single">
                                    <h6 class="skill-one__progress-title mb-10">Sustainable Growth</h6>
                                    <div class="bar">
                                        <div class="count-text">95%</div>
                                        <div class="bar-inner count-bar counted" data-percent="95%"></div>
                                    </div>
                                </div>

                                <div class="skill-one__progress-single">
                                    <h6 class="skill-one__progress-title mb-10">Digital Connectivity</h6>
                                    <div class="bar">
                                        <div class="count-text">98%</div>
                                        <div class="bar-inner count-bar counted" data-percent="98%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="mission__video">
                            <!-- <div class="mission__video-bg" data-background="assets/imgs/mission/shape-1.png">

                            </div> -->
                            <img src="./assets/imgs/mission/Home.svg" alt="image not found" loading="lazy">
                            <a href="https://www.youtube.com/watch?v=oecLQ6UZrdo" class="popup-video"
                                data-effect="mfp-move-from-top vertical-middle" data-magnetic
                                data-magnetic-distance="100" data-magnetic-attraction=".9" data-magnetic-zoom="1.1">
                                <div class="icon">
                                    <svg width="23" height="28" viewBox="0 0 23 28" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M22.5 13.134C23.1667 13.5189 23.1667 14.4811 22.5 14.866L1.5 26.9904C0.833332 27.3753 0 26.8942 0 26.1244V1.87564C0 1.10584 0.833333 0.624719 1.5 1.00962L22.5 13.134Z"
                                            fill="var(--rr-theme-primary)" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- mission area end -->

        <!-- team area start -->
        <!-- <section class="team section-space__top1 d-none d-md-block">
            <div class="container">
                <div class="col-12">
                    <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                        <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                class="left-separetor"></span>Working People<span data-width="40px"
                                class="right-separetor"></span></span>
                        <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                            data-cursor="-opaque">Our Awesome Creative Best
                            <br> Team Members
                        </h2>
                    </div>
                </div>
                <div class="row mb-minus-30">
                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/Team 02  (1).jpg" alt="image not found" class="img-fluid"
                                    loading="lazy">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt="" loading="lazy"></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt="" loading="lazy"></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""
                                            loading="lazy"></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg" alt=""
                                            loading="lazy"></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details.php">Anil Goshwani</a></h4>
                                    <span class="team__item-subtitle color-white">Operations Manager</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt="" loading="lazy"></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details1.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/Team 01 (1).jpg" alt="image not found" class="img-fluid"
                                    loading="lazy">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt="" loading="lazy"></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt=""></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""
                                            loading="lazy"></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg" alt=""
                                            loading="lazy"></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details1.php">Soumya kapoor</a></h4>
                                    <span class="team__item-subtitle color-white">Production Manager</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt="" loading="lazy"></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details2.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/Team 03 (1).jpg" alt="image not found" class="img-fluid">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt="" loading="lazy"></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt="" loading="lazy"></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""
                                            loading="lazy"></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg" alt=""
                                            loading="lazy"></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details2.php">Dharmaraj Pandit</a></h4>
                                    <span class="team__item-subtitle color-white">Chief Marketing</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt="" loading="lazy"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- team area end -->

        <!-- client -->
        <div class="clients-testimonial theme-bg-heading-primary overflow-hidden section-space mt-5"
            data-background="./assets/imgs/clients-testimonial/Client_Testomonials.jpg">
            <div class="container">
                <div class="clients-testimonial__shape">
                    <img src="./assets/imgs/clients-testimonial/shape.png" alt="" loading="lazy">
                </div>
                <div class="row">
                    <div class="col-xl-6">
                        <div class="clients-testimonial__content">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Clients Testimonials</span>
                            <h2 class="section__title title-animation text-white text-capitalize mb-15 rr-br-hidden-md"
                                data-cursor="-opaque">What People Say About OurCompany</h2>
                            <p>Our results are best reflected in the voices of those we serve. From distributors to end
                                users, Elite World has empowered thousands through ethical service, reliable access, and
                                inclusive growth. Heres what our clients have to say about their journey with us.</p>
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div class="clients-testimonial__slider-wrapper position-relative">
                            <div class="swiper clients-testimonial__slider">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="clients-testimonial__item">
                                            <div class="clients-testimonial__rating">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                            </div>

                                            <p class="mb-0">User-Friendly Platform: Navigating your website was a
                                                breeze. The layout is intuitive, making it easy to find what I was
                                                looking for. The checkout process was seamless and secure. This smooth
                                                and effortless user experience is a huge factor in why I'll be
                                                returning.
                                            </p>
                                            <div class="clients-testimonial__wrapper">
                                                <div class="clients-testimonial__author">
                                                    <img src="./assets/imgs/clients-testimonial/Artboard 42.svg"
                                                        alt="image not found" loading="lazy">
                                                </div>
                                                <div class="clients-testimonial__text">
                                                    <h6>Prakash Reddy</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="clients-testimonial__item">
                                            <div class="clients-testimonial__rating">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                                <img src="./assets/imgs/clients-testimonial/star.png"
                                                    alt="image not found" loading="lazy">
                                            </div>

                                            <p class="mb-0">I had a wonderful experience on your website EliteWorld, The
                                                product is fantastic, the service was fast and efficient, and the
                                                platform is very easy to use. I appreciate the high quality and smooth
                                                process you provide. Thank you!</p>
                                            <div class="clients-testimonial__wrapper">
                                                <div class="clients-testimonial__author">
                                                    <img src="./assets/imgs/clients-testimonial/Artboard 42 copy.svg"
                                                        alt="image not found" loading="lazy">
                                                </div>
                                                <div class="clients-testimonial__text">
                                                    <h6>Sonia Narang</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clients-testimonial__slider__arrow">
                                <button class="clients-testimonial__slider__arrow-prev">
                                    <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 6L1 6" stroke="#15181B" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path d="M5.66667 11L1 6L5.66667 1" stroke="#15181B" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                                <button class="clients-testimonial__slider__arrow-next">
                                    <svg width="18" height="12" viewBox="0 0 18 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.999999 6L17 6" stroke="#15181B" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M12.3333 11L17 6L12.3333 1" stroke="#15181B" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- client -->
        <!-- our-professional -->
        <!-- <section class="our-professional section-space1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                            <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                    class="left-separetor"></span>Our Professionals<span data-width="40px"
                                    class="right-separetor"></span></span>
                            <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                                data-cursor="-opaque">Experienced & Professional Distributors</h2>
                        </div>
                    </div>
                </div>

                <div class="row mb-minus-30">
                    <div class="col-xl-3 col-md-6">
                        <div class="our-professional__item mb-30">
                            <div class="our-professional__item-media d-block">
                                <img src="assets/imgs/our-professional/03.jpg" alt="image not found" class="img-fluid">
                            </div>

                            <div class="our-professional__item-socail d-flex flex-wrap flex-column">
                                <a href="https://www.instagram.com/"><img
                                        src="assets/imgs/our-professional/instagram.svg" alt="" loading="lazy"></a>
                                <a href=""><img src="assets/imgs/our-professional/linkedin.svg" alt=""></a>
                                <a href="https://dribbble.com/"><img src="./assets/imgs/our-professional/twitter.svg"
                                        alt="" loading="lazy"></a>
                                <a href="https://www.facebook.com"><img src="assets/imgs/our-professional/facebook.svg"
                                        alt="" loading="lazy"></a>
                            </div>
                            <div
                                class="our-professional__item__content d-flex align-items-center justify-content-center text-center">

                                <div class="our-professional__item-text">
                                    <h4 class="our-professional__item-title text-center rr-fw-bold  mb-0">Robert Rafel
                                    </h4>
                                    <span class="our-professional__item-subtitle text-center">DHARWAD</span>
                                </div>
                            </div>
                            <div class="our-professional__item-to-plus">
                                <button>+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="our-professional__item mb-30">
                            <div class="our-professional__item-media d-block">
                                <img src="assets/imgs/our-professional/04.jpg" alt="image not found" class="img-fluid">
                            </div>

                            <div class="our-professional__item-socail d-flex flex-wrap flex-column">
                                <a href="https://www.instagram.com/"><img
                                        src="assets/imgs/our-professional/instagram.svg" alt=""></a>
                                <a href=""><img src="assets/imgs/our-professional/linkedin.svg" alt=""></a>
                                <a href="https://dribbble.com/"><img src="./assets/imgs/our-professional/twitter.svg"
                                        alt=""></a>
                                <a href="https://www.facebook.com"><img src="assets/imgs/our-professional/facebook.svg"
                                        alt=""></a>
                            </div>
                            <div
                                class="our-professional__item__content d-flex align-items-center justify-content-center text-center">

                                <div class="our-professional__item-text">
                                    <h4 class="our-professional__item-title text-center rr-fw-bold  mb-0">Mohit Jain
                                    </h4>
                                    <span class="our-professional__item-subtitle text-center">BELGAVI</span>
                                </div>
                            </div>
                            <div class="our-professional__item-to-plus">
                                <button>+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="our-professional__item mb-30">
                            <div class="our-professional__item-media d-block">
                                <img src="assets/imgs/our-professional/01.jpg" alt="image not found" class="img-fluid" >
                            </div>

                            <div class="our-professional__item-socail d-flex flex-wrap flex-column">
                                <a href="https://www.instagram.com/"><img
                                        src="assets/imgs/our-professional/instagram.svg" alt=""></a>
                                <a href=""><img src="assets/imgs/our-professional/linkedin.svg" alt=""></a>
                                <a href="https://dribbble.com/"><img src="./assets/imgs/our-professional/twitter.svg"
                                        alt=""></a>
                                <a href="https://www.facebook.com"><img src="assets/imgs/our-professional/facebook.svg"
                                        alt=""></a>
                            </div>
                            <div
                                class="our-professional__item__content d-flex align-items-center justify-content-center text-center">

                                <div class="our-professional__item-text">
                                    <h4 class="our-professional__item-title text-center rr-fw-bold  mb-0">Rohini Patil
                                    </h4>
                                    <span class="our-professional__item-subtitle text-center">KALBURGI</span>
                                </div>
                            </div>
                            <div class="our-professional__item-to-plus">
                                <button>+</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="our-professional__item mb-30">
                            <div class="our-professional__item-media d-block">
                                <img src="assets/imgs/our-professional/02.jpg" alt="image not found" class="img-fluid">
                            </div>

                            <div class="our-professional__item-socail d-flex flex-wrap flex-column">
                                <a href="https://www.instagram.com/"><img
                                        src="assets/imgs/our-professional/instagram.svg" alt="" loading="lazy"></a>
                                <a href=""><img src="assets/imgs/our-professional/linkedin.svg" alt=""
                                        loading="lazy"></a>
                                <a href="https://dribbble.com/"><img src="./assets/imgs/our-professional/twitter.svg"
                                        alt="" loading="lazy"></a>
                                <a href="https://www.facebook.com"><img src="assets/imgs/our-professional/facebook.svg"
                                        alt="" loading="lazy"></a>
                            </div>
                            <div
                                class="our-professional__item__content d-flex align-items-center justify-content-center text-center">

                                <div class="our-professional__item-text">
                                    <h4 class="our-professional__item-title text-center rr-fw-bold  mb-0">Zaid Mulla
                                    </h4>
                                    <span class="our-professional__item-subtitle text-center">Raichur</span>
                                </div>
                            </div>
                            <div class="our-professional__item-to-plus">
                                <button>+</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- our-professional -->

        <!-- text-slider area start -->
        <section class="text-slider text-slider__section-space position-relative theme-bg-primary overflow-hidden mt-5">
            <div class="text-slider__slider carouselTicker carouselTicker-nav">
                <ul class="carouselTicker__list">
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                           The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>

                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                            The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                           The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                           The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">ELITE WORLD</h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                    <li>
                        <h3 data-cursor="-opaque" class="title">
                           The way of Dignity
                        </h3>
                    </li>
                    <li>
                        <h4 class="title bar">//</h4>
                    </li>
                </ul>
            </div>
        </section>
        <!-- text-slider area end -->

        <!-- about-us area start -->
        <!-- <section class="about-us section-space overflow-hidden">
            <div class="container rr-shape-p-c_1">
                <div class="about-us__shape-1 rr-shape-p-s_1"><img src="assets/imgs/about-us/shape-1.png" alt=""></div>
                <div class="about-us__shape-2 rr-shape-p-s_1 upDown"></div>
                <div class="about-us__shape-3 rr-shape-p-s_1 downUp"></div>
                <div class="row align-items-center flex-column-reverse flex-xl-row">
                    <div class="col-xl-6">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="about-us__media-video-wrapper mb-xs-30 wow clip-a-z">
                                    <div class="about-us__media img3">
                                        <img src="assets/imgs/about-us/about-media-3.jpg" alt="">
                                    </div>
                                    <a href="https://www.youtube.com/watch?v=mbwuj58UEPg" class="popup-video"
                                        data-effect="mfp-move-from-top vertical-middle">
                                        <div class="icon">
                                            <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M18.833 10.1341C19.4997 10.519 19.4997 11.4812 18.833 11.8661L1.83301 21.6811C1.16634 22.066 0.333008 21.5848 0.333008 20.815V1.18513C0.333008 0.415326 1.16634 -0.0657985 1.83301 0.319102L18.833 10.1341Z"
                                                    fill="#15181B" />
                                            </svg>
                                        </div>
                                    </a>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="about-us__media img1 mb-30 wow clip-a-z">
                                    <img src="assets/imgs/about-us/about-media-1.jpg" alt="">
                                </div>
                                <div class="about-us__media-circle__wraper">
                                    <div class="about-us__media img2 wow clip-a-z">
                                        <img src="assets/imgs/about-us/about-media-2.jpg" alt="">
                                    </div>
                                    <div class="about-us__box">
                                        <div class="circle">
                                            <div class="logo">
                                                <img src="assets/imgs/about-us/25-experice.svg" alt="">
                                            </div>
                                            <div class="c-text">
                                                <p>
                                                    .25 YEARS OF EXPERIENCE .25 YEARS OF EXPERIENCE
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="section__title-wrapper text-center text-xl-start pl-30 rr-pl-none-lg rr-mb-60-lg">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>About Us</span>
                            <h2 class="section__title title-animation text-capitalize mb-15 mb-xs-10 rr-br-hidden-md"
                                data-cursor="-opaque">A Company To Change <br> The World We're Driller Industrial.</h2>
                            <p class="mb-45 mb-xs-30">Proactively pontificate client-centered relationships vis-a-vis
                                process centric leadership skills. Credibly maintain focused internal or organic
                                sources rather than vertical alignments.</p>

                            <ul class="about-us__list mb-25">
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Market Research
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Industrial manufacturing
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Pre-construction services
                                </li>
                                <li><span><svg width="17" height="12" viewBox="0 0 17 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M16.002 1L5.22195 11L1.00195 6.5" stroke="#3eb6ff"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg></span>
                                    Building and construction
                                </li>
                            </ul>

                            <a href="about-us.php" class="rr-btn">
                                <span class="btn-wrap">
                                    <span class="text-one">More About Us</span>
                                    <span class="text-two">More About Us</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- about-us area end -->


        <!--experience-->
        <!-- <section class="experience theme-bg-heading-primary section-space-100 position-relative z-1 overflow-hidden">
            <div class="experience__bg" data-background="assets/imgs/experience/experience.jpg"></div>
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="experience__box d-flex flex-wrap justify-content-sm-between">
                            <div class="experience__item d-flex flex-wrap align-items-center">
                                <div class="experience__item-icon">
                                    <img src="assets/imgs/experience/experience__item-1.png" alt="">
                                </div>
                                <div class="experience__item-text">
                                    <h2 class="experience__item-text-title color-white"><span class="odometer"
                                            data-count="1.2">0</span>m+</h2>
                                    <h4 class="color-white rr-fw-sbold mb-0">Projects Done</h4>
                                </div>
                            </div>

                            <div class="experience__item d-flex flex-wrap align-items-center">
                                <div class="experience__item-icon">
                                    <img src="assets/imgs/experience/experience__item-2.png" alt="">
                                </div>
                                <div class="experience__item-text">
                                    <h2 class="experience__item-text-title color-white"><span class="odometer"
                                            data-count="51">0</span>k+</h2>
                                    <h4 class="color-white rr-fw-sbold mb-0">Satisfied Clients</h4>
                                </div>
                            </div>

                            <div class="experience__item d-flex flex-wrap align-items-center">
                                <div class="experience__item-icon">
                                    <img src="assets/imgs/experience/experience__item-3.png" alt="">
                                </div>
                                <div class="experience__item-text">
                                    <h2 class="experience__item-text-title color-white"><span class="odometer"
                                            data-count="25">0</span> +</h2>
                                    <h4 class="color-white rr-fw-sbold mb-0">Years Experience</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!--experience-->

        <!-- latest-project area start -->
        <!-- <section class="latest-project section-space">
            <div class="container">
                <div class="row mb-60 mb-sm-40 mb-xs-35 align-items-lg-end align-items-center">
                    <div class="col-xl-7">
                        <div class="section__title-wrapper text-center text-xl-start">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Latest Projects</span>
                            <h2 class="section__title title-animation text-capitalize mb-0 rr-br-hidden-md"
                                data-cursor="-opaque">Explore Our Case Studies &
                                <br> Latest Success Stories
                            </h2>
                        </div>
                    </div>
                    <div class="col-xl-5">
                        <div
                            class="d-flex flex-column justify-content-xl-end mt-xs-20 mt-sm-20 mt-md-20 mt-lg-20 justify-content-center text-center text-xl-start">
                            <p class="mb-30 mb-xs-20">It’s always a joy to hear that the work I do has positively
                                impacted our clients and that they are happy to share their experience.</p>
                            <a class="rr-a-16 justify-content-center justify-content-xl-start"
                                href="project.php">Explore Case Studies <img src="assets/imgs/icon/arrow-right.svg"
                                    alt=""></a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="latest-project__tab masonary-menu d-flex flex-wrap mb-35 mb-xs-30">
                            <button class="active" data-filter="*">All</button>
                            <button data-filter=".design ">Design</button>
                            <button data-filter=".develop">Development</button>
                            <button data-filter=".idea">Ideas</button>
                            <button data-filter=".technology">Technology</button>
                        </div>
                    </div>
                </div>

                <div class="row grid mb-minus-30">
                    <div class="col-lg-4 col-md-6 grid-item design">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-1.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 grid-item design develop technology">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-2.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 grid-item design develop idea">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-3.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 grid-item idea">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-5.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 grid-item design develop idea">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-4.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 grid-item idea technology">
                        <div class="latest-project__item mb-30">
                            <div class="latest-project__item-thumb wow clip-a-z ">
                                <img src="assets/imgs/latest-project/latest-project__item-6.jpg" alt="">
                            </div>
                            <div class="latest-project__item-content">
                                <div class="icon__wrapper">
                                    <a href="project-details.php" class="icon">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M22.4574 0H4.31707C3.46373 0 2.76981 0.693784 2.76981 1.54695C2.76981 2.40012 3.46373 3.0939 4.31707 3.0939H18.7159L0.453626 21.3573C-0.151209 21.962 -0.151209 22.9417 0.453626 23.5465C1.05846 24.1512 2.03839 24.1512 2.64322 23.5465L20.9055 5.28307V19.6791C20.9055 20.5323 21.5994 21.226 22.4527 21.226C23.3061 21.226 24 20.5323 24 19.6791V1.54695C24.0047 0.693784 23.3107 0 22.4574 0Z"
                                                fill="white" />
                                        </svg>
                                    </a>
                                </div>

                                <div class="text">
                                    <span class="subtitle color-white d-block">Residencial</span>
                                    <h4 class="title color-white"><a href="project-details.php">Home Construction</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- latest-project area end -->

        <!-- our-skill-more area start -->
        <!-- <section class="our-skill-more section-space section-bg-1 overflow-hidden">
            <div class="container rr-shape-p-c_1">
                <div class="our-skill-more__shape-1 rr-shape-p-s_1 rr-upDown"><img src="assets/imgs/our-skill/x.png"
                        alt=""></div>
                <div class="our-skill-more__shape-2 rr-shape-p-s_1 rr-downUp"><img
                        src="assets/imgs/our-skill/shape-1.png" alt=""></div>
                <div class="row align-items-center">
                    <div class="col-xl-6">
                        <div class="section__title-wrapper text-center text-xl-start rr-mb-60-lg">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Our Skill More</span>
                            <h2 class="section__title title-animation text-capitalize mb-15 mb-xs-10 rr-br-hidden-md"
                                data-cursor="-opaque">This Bulding Skill Member <br> Meet On Rent.</h2>
                            <p class="mb-30 mb-xs-20">If you are going to use a passage of Lorem Ipsu, you need this be
                                sure there isn't anything embarrassing hidden in the best middle of text. All the Lorem
                                Ipsum generators.</p>

                            <div class="skill-one__progress mb-40 mb-xs-30 text-start">
                                <div class="skill-one__progress-single">
                                    <h6 class="skill-one__progress-title mb-10">+ Bulding Creat Website</h6>
                                    <div class="bar">
                                        <div class="count-text">75%</div>
                                        <div class="bar-inner count-bar counted" data-percent="75%"></div>
                                    </div>
                                </div>

                                <div class="skill-one__progress-single">
                                    <h6 class="skill-one__progress-title mb-10">+ Luxury Homes</h6>
                                    <div class="bar">
                                        <div class="count-text">85%</div>
                                        <div class="bar-inner count-bar counted" data-percent="85%"></div>
                                    </div>
                                </div>
                            </div>

                            <a href="about-us.php" class="rr-btn">
                                <span class="btn-wrap">
                                    <span class="text-one">More About Us</span>
                                    <span class="text-two">More About Us</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="our-skill-more__media d-flex align-items-center align-items-xl-end flex-column">
                            <div class="our-skill-more__media-img img1"
                                data-background="assets/imgs/our-skill/bg-shape.png"><img
                                    src="assets/imgs/our-skill/our-skill-2.jpg" alt=""></div>
                            <div class="our-skill-more__media-img img2"><img src="assets/imgs/our-skill/our-skill-1.jpg"
                                    alt=""></div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- our-skill-more area end -->

        <!-- team area start -->
        <!-- <section class="team section-space">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                            <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                    class="left-separetor"></span>Working People<span data-width="40px"
                                    class="right-separetor"></span></span>
                            <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                                data-cursor="-opaque">Our Awesome Creative Best
                                <br> Team Members
                            </h2>
                        </div>
                    </div>
                </div>

                <div class="row mb-minus-30">
                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/team-item-1.jpg" alt="image not found" class="img-fluid">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt=""></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt=""></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg"
                                            alt=""></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details.php">James Williams</a></h4>
                                    <span class="team__item-subtitle color-white">Operations Manager</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt=""></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/team-item-2.jpg" alt="image not found" class="img-fluid">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt=""></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt=""></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg"
                                            alt=""></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details.php">Anthony Notson</a></h4>
                                    <span class="team__item-subtitle color-white">Production Manager</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt=""></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-6">
                        <div class="team__item mb-30">
                            <a href="team-details.php" class="team__item-media d-block" data-cursor-text="View">
                                <img src="assets/imgs/team/team-item-3.jpg" alt="image not found" class="img-fluid">
                            </a>

                            <div class="team__item-text d-flex align-items-center justify-content-between">
                                <div class="team__item-socail d-flex flex-wrap flex-column">
                                    <a href="https://www.instagram.com/"><img src="assets/imgs/team/instagram.svg"
                                            alt=""></a>
                                    <a href=""><img src="assets/imgs/team/linkedin.svg" alt=""></a>
                                    <a href="https://dribbble.com/"><img src="assets/imgs/team/twitter.png" alt=""></a>
                                    <a href="https://www.facebook.com"><img src="assets/imgs/team/facebook.svg"
                                            alt=""></a>
                                </div>

                                <div class="team__item-text__left">
                                    <h4 class="team__item-title rr-fw-bold color-white mb-0"><a
                                            href="team-details.php">Joseph Crawford</a></h4>
                                    <span class="team__item-subtitle color-white">Chief Marketing</span>
                                </div>
                                <div class="team__item-text__right">
                                    <button><img src="assets/imgs/icon/share.svg" alt=""></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- team area end -->

        <!-- contact-list area start -->
        <!-- <section class="contact-list contact-list__space contact-list__background theme-bg-heading-primary"
            data-background="assets/imgs/request-quote/request-quote.png">
            <div class="container">
                <div class="row mb-minus-30">
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="contact-list__item d-flex align-items-center justify-content-center mb-30">
                            <div class="contact-list__item-icon">
                                <img src="assets/imgs/request-quote/phone.svg" alt="">
                            </div>
                            <div class="contact-list__item-text">
                                <h4 class="title">Phone Number</h4>
                                <a href="tel:556545455418">(+55) 654 - 545 - 5418</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="contact-list__item d-flex align-items-center justify-content-center mb-30">
                            <div class="contact-list__item-icon">
                                <img src="assets/imgs/request-quote/mail.svg" alt="">
                            </div>
                            <div class="contact-list__item-text">
                                <h4 class="title">Email Address</h4>
                                <a href="mailto:info@ribuild.com">info@ribuild.com</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="contact-list__item d-flex align-items-center justify-content-center mb-30">
                            <div class="contact-list__item-icon">
                                <img src="assets/imgs/request-quote/location.svg" alt="">
                            </div>
                            <div class="contact-list__item-text">
                                <h4 class="title">Our Location</h4>
                                <a href="https://maps.app.goo.gl/1pAfbZwztHjEGrG88">4821, Anchor St, USA.</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="contact-list__item d-flex align-items-center justify-content-center mb-30">
                            <div class="contact-list__item-icon">
                                <img src="assets/imgs/request-quote/time.svg" alt="">
                            </div>
                            <div class="contact-list__item-text">
                                <h4 class="title">Opening Hour </h4>
                                <span>Mon - Fri: 09am - 07pm</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- contact-list area end -->

        <!-- request-a-quote area start -->
        <!-- <section class="request-a-quote">
            <div class="container">
                <div class="col-12">
                    <div
                        class="request-a-quote__box request-a-quote__box-up d-flex flex-column flex-xl-row align-items-center">
                        <div class="request-a-quote__left">
                            <div class="request-a-quote__left-bg rr-upDown"
                                data-background="assets/imgs/request-quote/bg.png"></div>
                            <div class="section__title-wrapper text-center text-xl-start">
                                <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                        class="left-separetor"></span>Lets Talk</span>
                                <h2 class="section__title title-animation mb-20 rr-br-hidden-md" data-cursor="-opaque">
                                    Have a Project in Mind?
                                    Contact With Us</h2>
                                <p class="des mb-35">If you are going to use a passage of Lorem Ipsu, you need this be
                                    sure there isn't anything embarrassing hidden</p>

                                <div
                                    class="request-a-quote__meta d-flex align-items-center justify-content-center justify-content-xl-start">
                                    <div class="request-a-quote__meta-img">
                                        <img src="assets/imgs/request-quote/author-img.jpg" alt="">
                                    </div>

                                    <div class="request-a-quote__meta-content">
                                        <h5 class="title">Hozian Smith</h5>
                                        <span class="position">Support Manager</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="request-a-quote__right">
                            <form id="request-a-quote__form" class="request-a-quote__form" method="POST">
                                <h3 class="text-center mb-30">Request A Quote</h3>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="request-a-quote__form-input">
                                            <div class="validation__wrapper-up position-relative">
                                                <svg width="14" height="16" viewBox="0 0 14 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M13 15V13.4445C13 12.6194 12.6839 11.828 12.1213 11.2446C11.5587 10.6612 10.7956 10.3334 10 10.3334H4C3.20435 10.3334 2.44129 10.6612 1.87868 11.2446C1.31607 11.828 1 12.6194 1 13.4445V15"
                                                        stroke="#6A6A6A" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M7 7.22222C8.65685 7.22222 10 5.82933 10 4.11111C10 2.39289 8.65685 1 7 1C5.34315 1 4 2.39289 4 4.11111C4 5.82933 5.34315 7.22222 7 7.22222Z"
                                                        stroke="#6A6A6A" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <input name="name" id="name" type="text" placeholder="Name">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="request-a-quote__form-input">
                                            <div class="validation__wrapper-up position-relative">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M9.67161 3.67583C10.3263 3.80331 10.9279 4.12286 11.3995 4.59359C11.8712 5.06432 12.1913 5.66481 12.319 6.3182M9.67161 1C11.0317 1.15081 12.3 1.75871 13.2683 2.72391C14.2365 3.6891 14.8472 4.95421 15 6.31151M14.3298 11.6498V13.6567C14.3305 13.843 14.2923 14.0274 14.2175 14.1981C14.1427 14.3688 14.033 14.522 13.8955 14.648C13.758 14.7739 13.5956 14.8698 13.4187 14.9295C13.2419 14.9892 13.0546 15.0113 12.8686 14.9946C10.8062 14.7709 8.8251 14.0675 7.08449 12.9409C5.46509 11.9138 4.09211 10.5434 3.06307 8.92713C1.93035 7.18196 1.22544 5.19502 1.00544 3.12728C0.988691 2.94229 1.01072 2.75585 1.07012 2.57982C1.12952 2.4038 1.22499 2.24204 1.35046 2.10486C1.47592 1.96768 1.62863 1.85808 1.79886 1.78303C1.96909 1.70798 2.15312 1.66913 2.33921 1.66896H4.34993C4.6752 1.66576 4.99053 1.78072 5.23716 1.99242C5.48379 2.20411 5.64488 2.49809 5.6904 2.81956C5.77527 3.4618 5.93266 4.0924 6.15957 4.69933C6.24974 4.93876 6.26926 5.19898 6.2158 5.44915C6.16235 5.69932 6.03816 5.92895 5.85796 6.11083L5.00676 6.9604C5.96088 8.63517 7.35021 10.0218 9.02818 10.9741L9.87939 10.1246C10.0616 9.94471 10.2917 9.82076 10.5423 9.76741C10.793 9.71405 11.0537 9.73353 11.2936 9.82354C11.9017 10.05 12.5335 10.2071 13.177 10.2918C13.5025 10.3376 13.7999 10.5013 14.0124 10.7517C14.225 11.0021 14.3379 11.3217 14.3298 11.6498Z"
                                                        stroke="#6A6A6A" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <input name="tel" id="tel" type="tel" placeholder="Phone Number">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="request-a-quote__form-input">
                                            <div class="validation__wrapper-up position-relative">
                                                <svg width="19" height="16" viewBox="0 0 19 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M2.7 1H16.3C17.235 1 18 1.7875 18 2.75V13.25C18 14.2125 17.235 15 16.3 15H2.7C1.765 15 1 14.2125 1 13.25V2.75C1 1.7875 1.765 1 2.7 1Z"
                                                        stroke="#6A6A6A" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path d="M18 2.75L9.5 8.875L1 2.75" stroke="#6A6A6A"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <input name="email" id="email" type="email" placeholder="Email Address">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="request-a-quote__form-input">
                                            <div class="validation__wrapper-up position-relative">
                                                <input name="inquiries" id="inquiries" type="text"
                                                    placeholder="Work Inquiries">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="request-a-quote__form-input textarea">
                                            <div class="validation__wrapper-up position-relative">
                                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M8 15H15" stroke="#6A6A6A" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path
                                                        d="M11.5 1.50805C11.8094 1.18275 12.2291 1 12.6667 1C12.8833 1 13.0979 1.04487 13.2981 1.13204C13.4982 1.21921 13.6801 1.34698 13.8333 1.50805C13.9865 1.66912 14.1081 1.86034 14.191 2.07079C14.2739 2.28124 14.3166 2.5068 14.3166 2.73459C14.3166 2.96238 14.2739 3.18794 14.191 3.39839C14.1081 3.60884 13.9865 3.80006 13.8333 3.96113L4.11111 14.1823L1 15L1.77778 11.7292L11.5 1.50805Z"
                                                        stroke="#6A6A6A" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                <textarea name="textarea" id="textarea"
                                                    placeholder="Project Details"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button type="submit" class="rr-btn">
                                            <span class="btn-wrap">
                                                <span class="text-one">Sumit Message</span>
                                                <span class="text-two">Sumit Message</span>
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- request-a-quote area end -->

        <!-- testimonial area start -->
        <!-- <section class="testimonial section-space__top overflow-hidden">
            <div class="container position-relative b-t__scroll-container-2">
                <div class="big-text__scroll-2 b-t__scroll" data-target=".b-t__scroll-container-2"
                    data-target-height="30">RIBUILD</div>
                <div class="row position-relative z-99">
                    <div class="col-12">
                        <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                            <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                    class="left-separetor"></span>Testimonial<span data-width="40px"
                                    class="right-separetor"></span></span>
                            <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                                data-cursor="-opaque">What The People Thinks About Us</h2>
                        </div>

                        <div class="swiper testimonial__slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div
                                        class="testimonial__item d-flex flex-column flex-lg-row justify-content-center">
                                        <div class="testimonial__item-media">
                                            <img src="assets/imgs/testimonial/testimonial__item-1.jpg" alt="">
                                        </div>

                                        <div class="testimonial__item-content__wrapper">
                                            <div class="testimonial__item-icon">
                                                <img src="assets/imgs/testimonial/qotetion.png" alt="">
                                            </div>
                                            <div class="testimonial__item-content">
                                                <p class="mb-20 mb-xs-15">We are an architecture firm with a focus on
                                                    beautiful but functional design. At its heart, we believe design is
                                                    about usability and accessibility  these are the guiding principles
                                                    for our work. Read projects, our process and our team below.</p>

                                                <div class="testimonial__item-author d-flex align-items-center">
                                                    <div class="testimonial__item-author-content d-flex flex-column">
                                                        <ul
                                                            class="testimonial__item-rating d-flex flex-wrap flex-row mb-10">
                                                            <li><img src="assets/imgs/testimonial/start.png"
                                                                    alt="image not found"></li>
                                                            <li><img src="assets/imgs/testimonial/start.png"
                                                                    alt="image not found"></li>
                                                            <li><img src="assets/imgs/testimonial/start.png"
                                                                    alt="image not found"></li>
                                                            <li><img src="assets/imgs/testimonial/start.png"
                                                                    alt="image not found"></li>
                                                            <li><img src="assets/imgs/testimonial/start.png"
                                                                    alt="image not found"></li>
                                                        </ul>
                                                        <h4 class="testimonial__item-author-title">Carlton Trapp</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="testimonial__slider__arrow">
                                <button class="testimonial__slider__arrow-prev">
                                    <svg width="7" height="13" viewBox="0 0 7 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M0.0719888 6.69445L5.55761 12.9194C5.65227 13.0269 5.80579 13.0269 5.90045 12.9194L6.929 11.7523C7.02367 11.6447 7.02367 11.4706 6.929 11.3632L2.64342 6.5L6.929 1.6368C7.02367 1.52937 7.02367 1.35517 6.929 1.24775L5.90045 0.0805682C5.80579 -0.0268561 5.65227 -0.0268561 5.55761 0.0805682L0.0719888 6.30555C-0.0239957 6.41447 -0.0239957 6.58568 0.0719888 6.6946L0.0719888 6.69445Z"
                                            fill="#3eb6ff" />
                                    </svg>
                                </button>
                                <button class="testimonial__slider__arrow-next">
                                    <svg width="8" height="13" viewBox="0 0 8 13" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M7.91773 6.69445L1.64845 12.9194C1.54026 13.0269 1.36481 13.0269 1.25663 12.9194L0.0811411 11.7523C-0.0270477 11.6447 -0.0270477 11.4706 0.0811411 11.3632L4.97895 6.5L0.0811415 1.6368C-0.0270473 1.52937 -0.0270473 1.35517 0.0811416 1.24775L1.25663 0.0805683C1.36482 -0.026856 1.54026 -0.026856 1.64845 0.0805683L7.91773 6.30555C8.02742 6.41447 8.02742 6.58568 7.91773 6.6946L7.91773 6.69445Z"
                                            fill="#3eb6ff" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- testimonial area end -->

        <!-- blog area start -->
        <!-- <section class="blog section-space">
            <div class="container">
                <div class="row mb-60 mb-sm-40 mb-xs-35 align-items-lg-end align-items-center">
                    <div class="col-xl-6">
                        <div class="section__title-wrapper text-center text-xl-start">
                            <span class="section__subtitle justify-content-start mb-13"><span data-width="40px"
                                    class="left-separetor"></span>Trending Topics</span>
                            <h2 class="section__title title-animation text-capitalize mb-0 rr-br-hidden-md"
                                data-cursor="-opaque">Latest Articles & Blog Posts</h2>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div
                            class="d-flex justify-content-xl-end mt-xs-25 mt-sm-25 mt-md-25 mt-lg-25 justify-content-center">
                            <div
                                class="blog__slider__arrow rr-mb-13-hide-xl d-flex justify-content-xl-end justify-content-center">
                                <button
                                    class="blog__slider__arrow-prev d-flex align-items-center justify-content-center wow clip-t-b">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 9H0.999999" stroke="var(--rr-heading-primary)" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 1L1 9L9 17" stroke="var(--rr-heading-primary)" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>

                                <button
                                    class="blog__slider__arrow-next d-flex align-items-center justify-content-center wow clip-t-b">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 9H17" stroke="var(--rr-heading-primary)" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M9 1L17 9L9 17" stroke="var(--rr-heading-primary)" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-minus-60 mt-minus-60">
                    <div class="col-12">
                        <div class="swiper blog__slider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="blog__item mb-60 mt-60">
                                        <a href="blog-details.php" data-cursor-text="View"
                                            class="blog__item-media d-block">
                                            <img src="assets/imgs/blog/blog-1.jpg" alt="image not found"
                                                class="img-fluid">
                                        </a>
                                        <div class="blog__item-text">
                                            <div class="blog__item-meta mb-10">
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M14 14.9999V13.4444C14 12.6192 13.6576 11.8279 13.0481 11.2445C12.4386 10.661 11.612 10.3333 10.75 10.3333H4.25C3.38805 10.3333 2.5614 10.661 1.9519 11.2445C1.34241 11.8279 1 12.6192 1 13.4444V14.9999"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path
                                                            d="M7.5 7.22222C9.29493 7.22222 10.75 5.82933 10.75 4.11111C10.75 2.39289 9.29493 1 7.5 1C5.70507 1 4.25 2.39289 4.25 4.11111C4.25 5.82933 5.70507 7.22222 7.5 7.22222Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    By Admin</a>
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12.5556 2.3999H2.44444C1.6467 2.3999 1 3.0267 1 3.7999V13.5999C1 14.3731 1.6467 14.9999 2.44444 14.9999H12.5556C13.3533 14.9999 14 14.3731 14 13.5999V3.7999C14 3.0267 13.3533 2.3999 12.5556 2.3999Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M10.3887 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M4.61133 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M1 6.6001H14" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    26 January, 2024</a>
                                            </div>

                                            <h4 class="blog__item-title mb-25 mb-xs-15 rr-fw-bold text-capitalize"><a
                                                    href="blog-details.php">Construction Begins On New Office
                                                    Building.</a></h4>

                                            <a class="blog__item-readmore" href="blog-details.php">Read More
                                                <svg width="20" height="11" viewBox="0 0 20 11" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 5.5L19 5.5" stroke="#6A6A6A" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M13.75 1L19 5.5L13.75 10" stroke="#6A6A6A"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="blog__item mb-60 mt-60">
                                        <a href="blog-details.php" data-cursor-text="View"
                                            class="blog__item-media d-block">
                                            <img src="assets/imgs/blog/blog-2.jpg" alt="image not found"
                                                class="img-fluid">
                                        </a>
                                        <div class="blog__item-text">
                                            <div class="blog__item-meta mb-10">
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M14 14.9999V13.4444C14 12.6192 13.6576 11.8279 13.0481 11.2445C12.4386 10.661 11.612 10.3333 10.75 10.3333H4.25C3.38805 10.3333 2.5614 10.661 1.9519 11.2445C1.34241 11.8279 1 12.6192 1 13.4444V14.9999"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path
                                                            d="M7.5 7.22222C9.29493 7.22222 10.75 5.82933 10.75 4.11111C10.75 2.39289 9.29493 1 7.5 1C5.70507 1 4.25 2.39289 4.25 4.11111C4.25 5.82933 5.70507 7.22222 7.5 7.22222Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    By Admin</a>
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12.5556 2.3999H2.44444C1.6467 2.3999 1 3.0267 1 3.7999V13.5999C1 14.3731 1.6467 14.9999 2.44444 14.9999H12.5556C13.3533 14.9999 14 14.3731 14 13.5999V3.7999C14 3.0267 13.3533 2.3999 12.5556 2.3999Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M10.3887 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M4.61133 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M1 6.6001H14" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    26 January, 2024</a>
                                            </div>

                                            <h4 class="blog__item-title mb-25 mb-xs-15 rr-fw-bold text-capitalize"><a
                                                    href="blog-details.php">Safety Essential Protocols for Construction
                                                    Sites.</a></h4>

                                            <a class="blog__item-readmore" href="blog-details.php">Read More
                                                <svg width="20" height="11" viewBox="0 0 20 11" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 5.5L19 5.5" stroke="#6A6A6A" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M13.75 1L19 5.5L13.75 10" stroke="#6A6A6A"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="blog__item mb-60 mt-60">
                                        <a href="blog-details.php" data-cursor-text="View"
                                            class="blog__item-media d-block">
                                            <img src="assets/imgs/blog/blog-3.jpg" alt="image not found"
                                                class="img-fluid">
                                        </a>
                                        <div class="blog__item-text">
                                            <div class="blog__item-meta mb-10">
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M14 14.9999V13.4444C14 12.6192 13.6576 11.8279 13.0481 11.2445C12.4386 10.661 11.612 10.3333 10.75 10.3333H4.25C3.38805 10.3333 2.5614 10.661 1.9519 11.2445C1.34241 11.8279 1 12.6192 1 13.4444V14.9999"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path
                                                            d="M7.5 7.22222C9.29493 7.22222 10.75 5.82933 10.75 4.11111C10.75 2.39289 9.29493 1 7.5 1C5.70507 1 4.25 2.39289 4.25 4.11111C4.25 5.82933 5.70507 7.22222 7.5 7.22222Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                    By Admin</a>
                                                <a href="blog-details.php">
                                                    <svg width="15" height="16" viewBox="0 0 15 16" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M12.5556 2.3999H2.44444C1.6467 2.3999 1 3.0267 1 3.7999V13.5999C1 14.3731 1.6467 14.9999 2.44444 14.9999H12.5556C13.3533 14.9999 14 14.3731 14 13.5999V3.7999C14 3.0267 13.3533 2.3999 12.5556 2.3999Z"
                                                            stroke="#3eb6ff" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                        <path d="M10.3887 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M4.61133 1V3.8" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M1 6.6001H14" stroke="#3eb6ff" stroke-width="1.5"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    26 January, 2024</a>
                                            </div>

                                            <h4 class="blog__item-title mb-25 mb-xs-15 rr-fw-bold text-capitalize"><a
                                                    href="blog-details.php">From Blueprint to The Art of Architectural
                                                    Design.</a></h4>

                                            <a class="blog__item-readmore" href="blog-details.php">Read More
                                                <svg width="20" height="11" viewBox="0 0 20 11" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 5.5L19 5.5" stroke="#6A6A6A" stroke-width="1.5"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path d="M13.75 1L19 5.5L13.75 10" stroke="#6A6A6A"
                                                        stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- blog area end -->

        <!-- our-clients area start -->
        <!-- <section class="our-clients section-space section-bg-1">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section__title-wrapper text-center mb-60 mb-sm-40 mb-xs-35">
                            <span class="section__subtitle justify-content-center mb-13 ml-0"><span data-width="40px"
                                    class="left-separetor"></span>Our Clients<span data-width="40px"
                                    class="right-separetor"></span></span>
                            <h2 class="section__title title-animation text-capitalize rr-br-hidden-md"
                                data-cursor="-opaque">Award winning clients</h2>
                        </div>

                        <div class="swiper brand__active">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="brand__item text-center">
                                        <a href="http://themeforest.net"
                                            class="brand__thumb brand__thumb-hover-secondary">
                                            <img class="img-fluid" src="assets/imgs/brand/brand-1.png"
                                                alt="image not found">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand__item text-center">
                                        <a href="http://themeforest.net"
                                            class="brand__thumb brand__thumb-hover-secondary">
                                            <img class="img-fluid" src="assets/imgs/brand/brand-2.png"
                                                alt="image not found">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand__item text-center">
                                        <a href="http://themeforest.net"
                                            class="brand__thumb brand__thumb-hover-secondary">
                                            <img class="img-fluid" src="assets/imgs/brand/brand-3.png"
                                                alt="image not found">
                                        </a>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand__item text-center">
                                        <a href="http://themeforest.net"
                                            class="brand__thumb brand__thumb-hover-secondary">
                                            <img class="img-fluid" src="assets/imgs/brand/brand-4.png"
                                                alt="image not found">
                                        </a>
                                    </div>Our Categories
                                </div>
                                <div class="swiper-slide">
                                    <div class="brand__item text-center">
                                        <a href="http://themeforest.net"
                                            class="brand__thumb brand__thumb-hover-secondary">
                                            <img class="img-fluid" src="assets/imgs/brand/brand-5.png"
                                                alt="image not found">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> -->
        <!-- our-clients area end -->
    </main>
    <script>
     document.addEventListener("DOMContentLoaded", () => {
    const observerOptions = {
        threshold: 0.5 // Starts the animation when 50% of the section is visible
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = entry.target;
                const countTo = parseInt(target.getAttribute('data-count'));
                const duration = 2000; // Animation duration in milliseconds
                const stepTime = Math.abs(Math.floor(duration / countTo));
                
                let startTime = null;

                const step = (currentTime) => {
                    if (!startTime) startTime = currentTime;
                    const progress = Math.min((currentTime - startTime) / duration, 1);
                    target.innerText = Math.floor(progress * countTo);
                    
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        target.innerText = countTo; // Ensure it ends on the exact number
                    }
                };

                window.requestAnimationFrame(step);
                observer.unobserve(target); // Stop observing once animation is done
            }
        });
    }, observerOptions);

    // Target all elements with the 'odometer' class
    document.querySelectorAll('.odometer').forEach(counter => {
        counterObserver.observe(counter);
    });
});
    </script>
    
<?php include "footer.php"; ?>