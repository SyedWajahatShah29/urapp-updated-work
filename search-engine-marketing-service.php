<?php 
    $meta_title = "Search Engine Marketing Services & Expert Consultant Support";
    $meta_description = "Boost your business online with professional search engine marketing services and expert consultant guidance. Drive traffic, leads, and revenue efficiently.";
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
    <meta property="og:url" content="https://www.urapptech.com/sem" />
    <!-- Canonical Tag -->
    <link rel="canonical" href="https://www.urapptech.com/sem" /> 

<meta property="og:image" content="https://www.urapptech.com/assets/images/product-images/sem/banner-4.webp" />
    <?php require('template/head.php') ?>

</head>

<body class="is-u-laundry solutions careers services mad salon mvp fitness ai chatbot consult automation ios android hybrid flutter enterprise digital-marketing seo sem">
    <?php require('template/header_black.php') ?>
    <section class="main-banner">
        <!-- <video autoplay muted loop id="myVideo">
            <source src="assets/images/product-images/ai/ai-bg.mp4" type="video/mp4">
        </video> -->
        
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
                            <h1>Affordable Sem Services For Small Business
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
                   Win Attention with Search Engine Marketing Services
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
                        <img src="assets/images/product-images/sem/banner-2.webp" alt="banner" width="520"
                            height="477">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ds-content">
                        <h3>Search Engine Marketing Done Right with UrApp Tech</h3>
                        <p>
                            UrApp Tech delivers <strong>search engine marketing services</strong> that focus on clarity, relevance and results. We align your goals with user intent, select strong keywords and structure campaigns for meaningful reach. Every step reflects data, not assumptions. We work to place your brand where it matters most, without unnecessary spending or distractions.
                        <p>
                            As a <strong>search engine marketing consultant</strong>, we break down what drives engagement and eliminate what does not. We help businesses understand their audience, improve targeting and build visibility with purpose. Our work supports measurable outcomes without overcomplicating your strategy. 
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
                        Search Engine Marketing Services With Clear Purpose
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
                            <img src="assets/images/product-images/seo/seo-1.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Brand Visibility Strategy</h4>
                        <p>
                            We place your brand across paid search ad elements that include headlines and URLs. This improves recognition through structured search engine marketing services that follow platform-specific best practices.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-2.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Audience-Specific Targeting</h4>
                        <p>
                            We define keywords by user location and behavior. As a search engine marketing consultant, we align ad delivery with demographics that match your service or product reach.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-3.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Campaign Setup Control</h4>
                        <p>
                            We structure campaigns to match your budget, timeline and goals. You monitor adjustments, messaging and pacing under expert guidance from the best search engine marketing company.
                        </p>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-4.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Ad Impact Analysis</h4>
                        <p>
                            We track impressions, clicks and conversion data. Our search engine marketing services provide insight into ad performance that supports strategic planning and long-term visibility improvements.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-5.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Search PPC Integration</h4>
                        <p>
                            We align organic and paid visibility to strengthen your overall presence. This helps businesses use SEO and SEM together for broader reach across search platforms.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-6.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Action Based Spending</h4>
                        <p>
                            We set campaigns to charge only on user actions. This pay-per-click method keeps budgets focused on actual engagement through clear search engine marketing setups.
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
                    <img src="assets/images/product-images/sem/banner-4.webp" alt="banner" width="725" height="710">
                </div>
            </div>
            <div class="col-md-6 ps">
                   <h3 class="slider--teaser">SEM Website Audit</h3>
                <div class="process--slider">
                 
                    <div class="owl-carousel owl-theme owl-process owl-loaded owl-drag">



                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We align campaigns with real business goals.The goal of each approach is to help your adverts reach the right audience at the right time with a focus on user intent and market demand.
                                        </p>
                                    </div>
                                </div>

                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We give you complete control over your budget and timeline. You view clear performance metrics and make informed choices based on results, not assumptions or automated rules.
                                        </p>
                                    </div>
                                </div>
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            We connect paid ads with organic search efforts. This balanced method supports stronger visibility, increases quality traffic and strengthens your overall search presence across platforms.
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
                        Industries We Are Expert In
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
                                    We support construction businesses through search engine marketing services by targeting commercial clients, boost local visibility and increase project inquiries through well-structured keyword and audience strategies.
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
                                    Our team helps ecommerce brands attract buyers through strategic search campaigns. As a top search engine marketing consultant, we focus on product visibility and customer specific targeting.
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
                                    As the best search engine marketing company for global reach, we drive bookings and brand exposure by tailoring campaigns to destination trends, user intent and seasonal behavior.
                                </p>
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
                                    We support healthcare providers with search engine marketing services that build trust, increase appointment volume and improve visibility for specific treatments, specialties and local service areas.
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
                                    We help fintech firms reach decision-makers through focused ads. Our approach combines B2B expertise with data-backed targeting to improve lead quality and brand relevance in complex markets.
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
                                    Our search engine marketing consultant team assists insurance brands with performance driven campaigns that improve visibility, attract qualified leads and highlight key offerings across competitive digital spaces.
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
                FAQS
            </div>
            <button class="accordion">1. What do your search engine marketing services cover</button>
            <div class="panel">
                <p>
                    We include keyword research, ad copy setup, audience targeting, campaign structure and performance reviews to help businesses gain search visibility through paid advertising.
                </p>
                <br>
            </div>

            <button class="accordion">2. How do you choose the right keyword?</button>
            <div class="panel">

                <p>
                    We study industry trends, user intent and search data. This helps us select keywords that match your business goals and reach the right users.
                </p>
                <br>
            </div>

            <button class="accordion">3. Do you manage local and national campaigns?</button>
            <div class="panel">
                <p>
                    Yes, we set up campaigns for both. Whether your focus is city-based or nationwide, we structure ads to match your market and audience.
                </p>
                <br>
            </div>

            <button class="accordion">4. How do you track campaign performance?</button>
            <div class="panel">

                <p>
                    We measure results through click rates, conversions, cost per action and search visibility. These insights support campaign improvement and better decision-making.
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