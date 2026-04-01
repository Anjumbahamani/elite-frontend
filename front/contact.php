<?php include "header.php"; ?>

    <main>
      <!-- Breadcrumb area start  -->
      <div
        class="breadcrumb__area breadcrumb-space overly theme-bg-heading-primary overflow-hidden"
      >
        <div
          class="breadcrumb__background"
          data-background="./assets/imgs/breadcrumb/600.png"
        ></div>
        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-12">
              <div class="breadcrumb__content text-center">
                <h1 class="breadcrumb__title color-white title-animation">
                  Contact Us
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
                      <li class="active"><span>Contact Us</span></li>
                    </ul>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Breadcrumb area start  -->

      <!-- "contact-us  area start -->
      <section class="contact-us section-space">
        <div class="container">
          <div class="row mb-minus-30">
            <div class="col-md-6 col-lg-4">
              <div class="contact-us__info-item">
                <div class="contact-us__icon">
                  <img
                    src="./assets/imgs/request-quote/Location2.svg"
                    alt="image not found"
                    height="200px"
                  />
                </div>
                <div class="contact-us__text">
                  <h4 class="text-capitalize mb-10">Our Location</h4>
                  <a
                    href="https://www.google.com/maps/place/ROYS+EMIPRE+PVT+LTD/@15.3496742,75.1451155,17z/data=!3m1!4b1!4m6!3m5!1s0x3bb8d7b2936dc8e3:0xaa6d42c2377838c3!8m2!3d15.3496742!4d75.1451155!16s%2Fg%2F11w37j9nvx?entry=ttu&g_ep=EgoyMDI1MDczMC4wIKXMDSoASAFQAw%3D%3D"
                    >ROYS EMPIRE PRIVATE LIMITED</a
                  >
                  <a
                    href="https://www.google.com/maps/place/Eliteworld/@15.349878,75.1450393,17z/data=!3m1!4b1!4m6!3m5!1s0x3bb8d70059049ddf:0x6c31bf37efc62526!8m2!3d15.349878!4d75.1450393!16s%2Fg%2F11yhkd2sn3?entry=ttu&g_ep=EgoyMDI1MDgxMS4wIKXMDSoASAFQAw%3D%3D"
                  >
                    # 46, 3rd Floor, Galaxy Mall, J C Nagar, Hubali - 580020
                  </a>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-4">
              <div class="contact-us__info-item">
                <div class="contact-us__icon">
                  <img
                    src="./assets/imgs/request-quote/Mail2.svg"
                    alt="image not found"
                    height="200px"
                  />
                </div>
                <div class="contact-us__text">
                  <h4 class="text-capitalize mb-10">Email address</h4>
                  <a href="mailto:info@eliteworldpro.com"
                    >info@eliteworldpro.com</a
                  >
                  <a href="mailto:support@eliteworldpro.com"
                    >support@eliteworldpro.com</a
                  >
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-4">
              <div class="contact-us__info-item">
                <div class="contact-us__icon">
                  <img
                    src="./assets/imgs/request-quote/call (1).svg"
                    alt="image not found"
                    height="200px"
                  />
                </div>
                <div class="contact-us__text">
                  <h4 class="text-capitalize mb-10">Phone number</h4>
                  <a href="tel:919986699336">+91 99866 99336</a>
                  <a href="tel:919986899339">+91 99868 99339</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- "contact-us  area end -->

      <!--contact-map-->
      <section class="get-in-touch get-in-touch__space">
        <div class="container">
          <h2 class="text-center mb-5">Contact Us</h2>
          <div class="row">
            <div class="col-lg-12 text-center">
              <!-- Find Us on Map Button -->
            <button id="showMapBtn" type="button" class="btn btn-primary1 mb-4">
                Find Us on Map
              </button>

              <!-- Map Container (initially hidden) -->
              <div
                id="mapContainer"
                class="get-in-touch__map"
                style="display: none"
              >
                <iframe
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3896.297369469355!2d75.1450393!3d15.349878!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bb8d70059049ddf%3A0x6c31bf37efc62526!2sEliteworld!5e0!3m2!1sen!2sin!4v1692020400000!5m2!1sen!2sin"
                  width="100%"
                  height="450"
                  style="border: 0"
                  allowfullscreen=""
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                >
                </iframe>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--contact-map-->

      <!--get-in-touch-->
      <section class="get-in-touch get-in-touch__space">
        <div class="container">
          <div class="row">
            <div class="col-lg-5">
              <div class="get-in-touch__text">
                <img src="assets/imgs/request-quote/Lets Talk2.svg" alt="" />
                <!-- <h2>Contact Us</h2> -->
              </div>
            </div>
            <div class="col-lg-7">
              <div class="get-in-touch__contact-form">
                <h3 class="mb-20">Get in touch</h3>

                <form id="contactForm" method="POST" action="./mail.php">
                  <div class="row">
                    <div class="col-12">
                      <div class="get-in-touch__form-input">
                        <input
                          name="name"
                          id="name"
                          type="text"
                          placeholder="Full Name*"
                          required
                        />
                      </div>
                    </div>

                    <div class="col-xl-6">
                      <div class="get-in-touch__form-input">
                        <input
                          name="email"
                          id="email"
                          type="email"
                          placeholder="Email here*"
                          required
                        />
                      </div>
                    </div>
                    <div class="col-xl-6">
                      <div
                        class="get-in-touch__form-input-select d-flex flex-column"
                      >
                        <select name="subject" id="subject" required>
                          <option value="">Subject *</option>
                          <option value="Enquiry">Enquiry</option>
                          <option value="Others">Others</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="get-in-touch__form-input">
                        <div class="validation__wrapper-up position-relative">
                          <textarea
                            name="textarea"
                            id="textarea"
                            placeholder="Write your message*"
                            required
                          ></textarea>
                        </div>
                      </div>
                    </div>

                    <div class="col-12">
                      <button type="submit" class="rr-btn">
                        <span class="btn-wrap">
                          <span class="text-one">Send Message</span>
                          <span class="text-two">Send Message</span>
                        </span>
                      </button>
                    </div>
                  </div>
                </form>
                <div id="formMessage" class="mt-3"></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!--get-in-touch-->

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
    
    <script>
  document.addEventListener("DOMContentLoaded", function () {
    const showMapBtn = document.getElementById("showMapBtn");
    const mapContainer = document.getElementById("mapContainer");

    showMapBtn.addEventListener("click", function () {
      if (mapContainer.style.display === "none" || mapContainer.style.display === "") {
        mapContainer.style.display = "block";
        showMapBtn.textContent = "Hide Map";
      } else {
        mapContainer.style.display = "none";
        showMapBtn.textContent = "Find Us on Map";
      }
    });
  });
</script>



    <!-- Footer area start -->
  <?php include "footer.php"; ?>