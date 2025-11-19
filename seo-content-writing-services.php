<?php 
    $meta_title = "SEO-Friendly Content Writing Services That Drive Results";
    $meta_description = "Get expert SEO content that ranks and converts. Our writing services create engaging, optimized content to boost traffic, improve visibility, and grow your business.";
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Meta Title -->
    <title><?= $meta_title ?></title>
    <meta property="og:title" content="<?= $meta_title ?>" />
    <meta property="og:description" content="<?= $meta_description ?>" />
    <!-- Meta Description -->
    <meta name="description" content="<?= $meta_description ?>" />
    <meta property="og:url" content="https://www.urapptech.com/content-writing" />
    <!-- Canonical Tag -->
    <link rel="canonical" href="https://www.urapptech.com/content-writing" /> 

    <meta property="og:image" content="https://www.urapptech.com/assets/images/product-images/content-writing/banner-4.webp" />
    <?php require('template/head.php') ?>

</head>

<body class="is-u-laundry solutions careers services mad salon mvp fitness ai chatbot consult automation ios android hybrid flutter enterprise digital-marketing seo sem smm content-writing">
    <?php require('template/header_black.php') ?>
    <section class="main-banner">
        <!-- <video autoplay muted loop id="myVideo">
            <source src="assets/images/product-images/ai/ai-bg.mp4" type="video/mp4">
        </video> -->
        <div class="service---art">
            <img src="assets/images/product-images/ai-bot/ai-bot-mark.svg" alt="urapp-art" width="1100" height="320">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="service-wrapper">
                        <span style="opacity: 0;">Services</span>

                    </div>
                </div>
            </div>
            <div class="service-row">

                <div class="col-md-6">
                    <div class="banner-wrapper px-3">
                        <div class="u-logo">

                        </div>
                        <div class="u-title">
                            <h1>Affordable Content Writing  Services For Small Business
                            </h1>
                        </div>
                        <div class="sec-btns">
                            <div class="u-p-action">
                                <a href="contact-us">
                                    Get a qoute
                                </a>
                            </div>
                            <!-- <div class="u-p-action sec">
                              
                            </div> -->
                        </div>

                    </div>
                </div>
                <div class="col-md-6 ">
                    <div class="banner-wrapper lft">
                        <div class="forms-wrap">
                            <div class="f-title">
                                Book a Free consultation
                            </div>
                             <form id="contactForm" method="post" action="<?php echo 'backend/post_form' ?>">

                                <?php
                if (isset($_SESSION['error'])) {
                    echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
                    unset($_SESSION['error']); // Clear it after displaying
                }
                ?>
                                <label for="fullname">Full Name</label>
                                <input type="text" id='first_name' name="first_name" required>
                                <input type="hidden" name="last_name" id="last_name" value="ai">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" required>

                                <label for="number">Number</label>
                                <input type="number" id="phone" name="phone" required>

                                <label for="description">Describe Your Project Need</label>
                                <textarea id="comment" name="comment" rows="2" required></textarea>

                                <div class="checkbox-label">
                                    <input type="checkbox" id="agree" name="agree" required>
                                    <label for="agree" style="margin: 0;">By submitting this form, you agree to our privacy policy.</label>
                                </div>

                                <!-- Hidden input to store the reCAPTCHA token -->
                                <input type="hidden" name="recaptcha_token" id="ai-recaptchaToken">
                                <button type="submit">Get In Touch</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </section>

   
    <section class="counter-wrapper">
        <div class="container">
            <div class="counter-head py-5">
                <div class="counter-title">
                   Shape Visibility With Proven SEO Content Writing Service
                </div>
                <div class="counter-subtitle">
                    Lorem ipsum dolor sit amet consectetur.
                </div>
            </div>
            <div class="timer-wrap">
                <div class="time-col">
                    <div class="digits" data-target="58" data-suffix="%">0</div>
                    <span class="time-title">Revenue Business</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="117" data-suffix="k">0</div>
                    <span class="time-title">In Annual Revenue</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="85" data-suffix="k">0</div>
                    <span class="time-title">Months of Runaway</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="200" data-suffix="+">0</div>
                    <span class="time-title">Worldwide clients</span>
                </div>
            </div>
        </div>
    </section>

    <section class="development-service">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="ds-banner">
                        <img src="assets/images/product-images/content-writing/banner-2.webp" alt="banner" width="520"
                            height="477">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ds-content">
                        <h3>Why Smart Brands Choose Our SEO Content Writing</h3>
                        <p>
                            Smart brands choose our SEO content writing service because clarity and structure decide how your message performs online. We write with intent, shape content around search patterns and guide users through every word. 
                        </p>

                        <p>
                            We understand content must reflect voice, purpose and user interest. Our writers focus on balance, not buzzwords. As one of the few who value meaning over noise, we build pages that support growth and trust. Each sentence speaks clearly, adds relevance and helps search engines find exactly what your audience wants to read.
                        </p>

                        <div class="u-p-action rs">
                            <a href="contact-us">
                                Let's talk
                            </a>

                        </div>
                    </div>
                </div>
            </div>
        </div>
   
   
    </section>


    <section class="fitness-structure salon-covers adc kdc con">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">
                        Content Writing Services
                    </h2>
                    <p class="text-center context-subline d-none">
                        Effortlessly Manage Bookings and Client Records with <strong>Our Salon Management
                            System</strong>
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-1.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Article and Blog Writing</h4>
                        <p>
                            We write informative, SEO optimized blogs and articles. Our SEO content writing service helps your brand gain visibility while sharing real value with your audience.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-2.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Product Descriptions</h4>
                        <p>
                            We craft ecommerce content writing that explains products clearly. Each description supports buying decisions through easy language, benefits focused structure and natural keyword placement.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-3.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Copy and Website Content</h4>
                        <p>
                            We build content writing for websites that guides users and reflects your tone. As the best content writing company, we match intent with clear structure and relevance.
                        </p>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-4.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>SEO Writing</h4>
                        <p>
                            We create SEO friendly content writing services that use keywords meaningfully. Every line supports visibility goals while keeping the reader engaged and informed.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-5.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Social Media Content</h4>
                        <p>
                            We write platform specific content that reflects brand voice. Our posts support interaction, maintain clarity and remain consistent with your overall messaging approach.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/content-writing/cw-6.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Email Marketing Content</h4>
                        <p>
                            We write conversion focused emails with clean copy and clear purpose. Every message supports outreach, lead nurturing or updates without overwhelming your audience.
                        </p>
                    </div>
                </div>

                <div class="u-p-action rs">
                    <a href="contact-us">
                        Contact us
                    </a>

                </div>
            </div>
        </div>
    </section>


    <section class="process--wrapper">
        <div class="row">
            <div class="col-md-6 pb">
                <div class="process--banner">
                    <img src="assets/images/product-images/content-writing/banner-4.webp" alt="banner" width="725" height="710">
                </div>
            </div>
            <div class="col-md-6 ps">
                   <h3 class="slider--teaser">Content Writing</h3>
                <div class="process--slider">
                 
                    <div class="owl-carousel owl-theme owl-process owl-loaded owl-drag">



                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We match every word with what your audience actually searches. This helps your content show up naturally and speak clearly without sounding robotic or off the track.
                                        </p>
                                    </div>
                                </div>

                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We write content that guides real users with ease. Every sentence serves a purpose and adds value across pages, emails or product sections without unnecessary complexity.
                                        </p>
                                    </div>
                                </div>
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We structure every piece to support visibility, trust and flow. From SEO writing to social media content, we keep your brand consistent across all formats.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="u-p-action rs">
                    <a href="contact-us">
                        Contact us

                    </a>

                </div>
                </div>
            </div>
        </div>
    </section>


    <section class="target-wrap ">
        <div class="container">
            <div class="row">
                <div class="col-12">

                <h3>
                    Our Marketing Process
                </h3>
            

                </div>
            </div>
            <div class="target-grid row mx-auto">
                <div class="col-12 d-flex">
                <div class="flex-fill">
                    <div class="target--box">
                    <div class="target-media">
                        <img src="assets/images/product-images/seo/mp-1.svg" alt="services" width="108" height="108">
                    </div>
                    <span>Audit</span>
                    </div>
                </div>

                <div class="flex-fill">
                    <div class="target--box">
                    <div class="target-media">
                        <img src="assets/images/product-images/seo/mp-2.svg" alt="services" width="108" height="108">
                    </div>
                    <span>Research</span>
                    </div>
                </div>
                <div class="flex-fill">
                    <div class="target--box">
                    <div class="target-media">
                        <img src="assets/images/product-images/seo/mp-3.svg" alt="services" width="108" height="108">
                    </div>
                    <span>Optimization</span>
                    </div>
                </div>
                <div class="flex-fill">
                    <div class="target--box">
                    <div class="target-media">
                        <img src="assets/images/product-images/seo/mp-4.svg" alt="services" width="108" height="108">
                    </div>
                    <span>Technical</span>
                    </div>
                </div>
                <div class="flex-fill">
                    <div class="target--box">
                    <div class="target-media">
                        <img src="assets/images/product-images/seo/mp-5.svg" alt="services" width="108" height="108">
                    </div>
                    <span>Reporting</span>
                    </div>
                </div>
                
                </div>
            </div>
        </div>
  </section>

    <section class="fitness-structure salon-covers">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">
                        Industries That Rely on Us for Results
                    </h2>

                </div>
            </div>
            <div class="owl-carousel owl-theme owl-gridds">
                <div class="item">
                    <div class="row">

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-1.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Construction</h4>
                                <p>
                                    We support construction firms through SEO content writing services that explain services with clarity. Our content builds trust and strengthens visibility on project pages and local search results.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-2.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Retail & Ecommerce</h4>
                                <p>
                                    We offer ecommerce content writing that highlights product value and meets buyer intent. Our approach improves clarity, enhances engagement and supports SEO for better discovery and conversions.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-3.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Travel & Hospitality</h4>
                                <p>
                                    We deliver destination focused content that informs and inspires. Our SEO friendly content writing services improve rankings for travel packages, booking pages and regional experiences.
                            </div>
                        </div>


                    </div>
                </div>
                <div class="item">
                    <div class="row">


                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-4.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Health</h4>
                                <p>
                                    We create health-based content that builds trust and explains services precisely. Our team supports clarity in treatments and wellness content through structured SEO writing.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-5.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Fintech</h4>
                                <p>
                                    We provide content writing for websites that simplify financial services and explain solutions clearly. Our work targets key decision makers and strengthens visibility in regulated markets.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/seo/indus-6.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Insurance</h4>
                                <p>
                                    We offer SEO content writing services tailored for insurance providers. Each piece explains plans and benefits with clarity while supporting long term search visibility and industry credibility.
                                </p>
                            </div>
                        </div>





                    </div>
                </div>
            </div>
            <div class="u-p-action rs">
                <a href="contact-us">
                    Contact us

                </a>

            </div>

        </div>
    </section>


    <!-- Testimonial Wrapper -->
    <section class="testimonial-wrapper new-tsm">
        <div class="testimonial-module">
            <div class="testm-bg-anime">
                <img src="assets/images/testimonial-arts.png" alt="draw-art" width="2200" height="330">
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="testimonial--content">
                        <div class="tm-title">
                            <h3>Every client has a success story!</h3>
                        </div>

                        <div class="tm-action-btn">
                            <a href="contact-us"> 
                                Get a Free Consultation
                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="58" height="10" viewBox="0 0 58 10"
                                        fill="none">
                                        <path
                                            d="M57.4596 5.45962C57.7135 5.20578 57.7135 4.79422 57.4596 4.54038L53.323 0.403806C53.0692 0.149965 52.6576 0.149965 52.4038 0.403806C52.15 0.657647 52.15 1.0692 52.4038 1.32304L56.0808 5L52.4038 8.67696C52.15 8.9308 52.15 9.34235 52.4038 9.59619C52.6576 9.85003 53.0692 9.85003 53.323 9.59619L57.4596 5.45962ZM0 5.65H57V4.35H0V5.65Z"
                                            fill="#D091FF"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
           <!-- new start -->
        <div class="container-fluid py-3">
            <div class="row">
                <div class="col-md-12">

                    <div class="owl-carousel owl-theme owl-w-horizontal owl-loaded owl-drag">
                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                <!-- test-1 -->
                                <div class="owl-item">
                                    <div class="item slide">
                                        <div class="testimonial-box">
                                            <div class="box--icon">
                                                <img src="assets/images/product-images/testimonials/quote-test-icon.svg"
                                                    alt="testimonial-media" width="62" height="62" />
                                            </div>
                                            <div class="box-details">
                                                <p> UrAppTech exceeded our expectations with their custom app
                                                    development service. Their professionalism and attention to detail
                                                    were truly impressive!.</p>
                                            </div>
                                            <div class="box-bottom">
                                                <div class="client-img">
                                                    <img src="assets/images/avatars/tm-avatar-01.png"
                                                        alt="testimonial-media" width="50" height="50" />
                                                </div>
                                                <div class="tm-client-name">Sarah P.</div>
                                            </div>




                                        </div>
                                    </div>
                                </div>
                                <!-- test-2 -->
                                <div class="owl-item">
                                    <div class="item slide">
                                        <div class="testimonial-box">
                                            <div class="box--icon">
                                                <img src="assets/images/product-images/testimonials/quote-test-icon.svg"
                                                    alt="testimonial-media" width="62" height="62" />
                                            </div>
                                            <div class="box-details">
                                                <p> Working with UrAppTech was a fantastic experience. They delivered a
                                                    high-quality custom app on time, meeting all our requirements!</p>
                                            </div>
                                            <div class="box-bottom">
                                                <div class="client-img">
                                                    <img src="assets/images/avatars/tm-avatar-02.png"
                                                        alt="testimonial-media" width="50" height="50" />
                                                </div>
                                                <div class="tm-client-name"> John M.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- test-3 -->
                                <div class="owl-item">
                                    <div class="item slide">
                                        <div class="testimonial-box">
                                            <div class="box--icon">
                                                <img src="assets/images/product-images/testimonials/quote-test-icon.svg"
                                                    alt="testimonial-media" width="62" height="62" />
                                            </div>
                                            <div class="box-details">
                                                <p> UrAppTech transformed our ideas into a fully functional app. Their
                                                    knowledge and commitment made the process easy and exciting!</p>
                                            </div>
                                            <div class="box-bottom">
                                                <div class="client-img">
                                                    <img src="assets/images/avatars/tm-avatar-01.png"
                                                        alt="testimonial-media" width="50" height="50" />
                                                </div>
                                                <div class="tm-client-name"> Emily R.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>




                            </div>
                        </div>
                        <div class="owl-nav disabled"><button type="button" role="presentation" class="owl-prev"><span
                                    aria-label="Previous">‹</span></button><button type="button" role="presentation"
                                class="owl-next"><span aria-label="Next">›</span></button></div>
                        <div class="owl-dots disabled"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- new end -->
    </section>

    <section class="faq-wrapper pt-4">
        <div class="container">
            <div class="faq-title">
                FAQ'S
            </div>
            <button class="accordion">1. How do you ensure the content matches our brand?</button>
            <div class="panel">
                <p>
                    We write content after we study your tone guidelines and business goals in order to write content that aligns with your voice and speaks directly to your target audience.
                </p>
                <br>
            </div>

            <button class="accordion">2. Do you optimize content for search engines?</button>
            <div class="panel">

                <p>
                    Yes. We use keyword research, structure and clarity to create content that supports visibility while we stay helpful and natural for human readers.
                </p>
                <br>
            </div>

            <button class="accordion">3. What industries do you serve with content?</button>
            <div class="panel">
                <p>
                    We work with businesses in fintech, health, travel, ecommerce, insurance and construction. Our experience helps us tailor content for each industry's specific audience and goals.
                </p>
                <br>
            </div>

            <button class="accordion">4. Can you write content for a new website?</button>
            <div class="panel">

                <p>
                    Yes. We plan and write full website content from scratch. This includes home, about, service and product pages with a focus on clarity and SEO.
                </p>
                <br>
            </div>



        </div>
    </section>


    <!-- Contact Section -->
    <?php require('template/contact-component.php') ?>


    <!-- Modal -->

    <?php require('template/footer-only.php') ?>
    <script>
        function openCity(evt, cityName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tabcontent");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tablinks");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(cityName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Get the element with id="defaultOpen" and click on it
        document.getElementById("defaultOpen").click();
    </script>
    <script>
        var owl = $('.tech-client-slider');
        owl.owlCarousel({
            margin: 10,
            nav: false,
            dots: false,
            loop: true,
            // stagePadding: 50,
            autoplay: true, // Enable autoplay
            autoplayTimeout: 2000,
            autoplayHoverPause: true,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2,
                    margin: 20,
                },
                900: {
                    items: 3
                },
                1200: {
                    items: 4
                }
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            // Owl Carousel
            var owl6 = $('.owl-processes');
            owl6.owlCarousel({
                margin: 10,
                nav: false,
                dots: true,
                loop: true,
                // stagePadding: 50,
                autoplay: true, // Enable autoplay
                autoplayTimeout: 2000,
                autoplayHoverPause: true,

                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 1
                    },
                    800: {
                        items: 2
                    },
                    1400: {
                        items: 3
                    },


                }
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            // Owl Carousel
            var owl8 = $('.owl-gridds');
            owl8.owlCarousel({
                margin: 10,
                nav: false,
                dots: true,
                loop: true,
                // stagePadding: 50,
                autoplay: true, // Enable autoplay
                autoplayTimeout: 4000,
                autoplayHoverPause: true,

                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 1
                    },
                    800: {
                        items: 1
                    },
                    1400: {
                        items: 1
                    },


                }
            });
        });
    </script>
    <script>
        var owl = $('.tech-client-slider');
        owl.owlCarousel({
            margin: 10,
            nav: false,
            dots: false,
            loop: true,
            // stagePadding: 50,
            autoplay: true, // Enable autoplay
            autoplayTimeout: 2000,
            autoplayHoverPause: true,

            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2,
                    margin: 20,
                },
                900: {
                    items: 3
                },
                1200: {
                    items: 4
                }
            }
        });
    </script>
</body>

</html>