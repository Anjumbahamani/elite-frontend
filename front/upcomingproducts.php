<?php include "header.php"; ?>

    <main>
      <!-- Breadcrumb area start  -->
      <div
        class="breadcrumb__area breadcrumb-space overly theme-bg-heading-primary overflow-hidden"
      >
        <div
          class="breadcrumb__background"
          data-background="./assets/imgs/breadcrumb/Homeappliences.svg"
        ></div>
        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-12">
              <div class="breadcrumb__content text-center">
                <h1 class="breadcrumb__title color-white title-animation">
                  Upcoming Products
                </h1>
                <div
                  class="breadcrumb__menu d-inline-flex justify-content-center"
                >
                  <nav>
                    <ul>
                      <li>
                        <span>
                          <a href="index.html">
                            <svg
                              width="15"
                              height="16"
                              viewBox="0 0 15 16"
                              fill="none"
                              xmlns="http://www.w3.org/2000/svg"
                            >
                              <path
                                d="M1 5.9L7.5 1L14 5.9V13.6C14 13.9713 13.8478 14.3274 13.5769 14.5899C13.306 14.8525 12.9386 15 12.5556 15H2.44444C2.06135 15 1.69395 14.8525 1.42307 14.5899C1.15218 14.3274 1 13.9713 1 13.6V5.9Z"
                                stroke="white"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                              />
                              <path
                                d="M5.33398 15V8H9.66732V15"
                                stroke="white"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                              />
                            </svg>

                            Home
                          </a>
                        </span>
                      </li>
                      <li class="active"><span>Upcoming Products</span></li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Breadcrumb area start  -->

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

      <!-- text-slider area start -->
      <section
        class="text-slider text-slider__section-space position-relative theme-bg-primary overflow-hidden mt-5"
      >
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
    </main>
    <?php include "footer.php"; ?>