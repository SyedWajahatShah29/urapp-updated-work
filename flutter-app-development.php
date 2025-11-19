<?php 
    $meta_title = "Flutter App Development Company | Hire Flutter Developers";
    $meta_description = "UrApp Technologies specializes in Flutter app development. Hire expert Flutter developers to build high-performance, feature-rich cross-platform apps.";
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
    <meta property="og:url" content="https://www.urapptech.com/flutter-app-development" />

    <!-- Canonical Tag -->
 <link rel="canonical" href="https://www.urapptech.com/flutter-app-development" /> 

    <meta property="og:image" content="https://www.urapptech.com/assets/images/product-images/flutter/banner-1.webp" />


    <?php require('template/head.php') ?>

</head>

<body class="is-u-laundry solutions careers services mad salon mvp fitness ai chatbot consult automation ios android hybrid flutter">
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
                            <h1>Best Flutter App Development Company
                            </h1>
                        </div>
                        <div class="sec-btns">
                            <div class="u-p-action">
                                <a href="contact-us">
                                    Talk to Expert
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
                                Book a free consultation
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

                                <label for="number">Phone Number</label>
                                <input type="number" id="phone" name="phone" required>

                                <label for="description">Describe Your Project Need</label>
                                <textarea id="comment" name="comment" rows="2" required></textarea>

                                <div class="checkbox-label">
                                    <input type="checkbox" id="agree" name="agree" required>
                                    <label for="agree" style="margin: 0;">I agree to the terms</label>
                                </div>

                                <!-- Hidden input to store the reCAPTCHA token -->
                                <input type="hidden" name="recaptcha_token" id="ai-recaptchaToken">
                                <button type="submit">Submit</button>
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
                   Milestones Showcasing Our Commitment To Excellence
                </div>
                <div class="counter-subtitle">
                    Achievements highlighting our growth and expertise.
                </div>
            </div>
            <div class="timer-wrap">
                <div class="time-col">
                    <div class="digits" data-target="200" data-suffix="%">0</div>
                    <span class="time-title">projects</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="50" data-suffix="+">0</div>
                    <span class="time-title">Industries</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="85" data-suffix="%">0</div>
                    <span class="time-title">Clients Return Ratio</span>
                </div>
                <div class="time-col">
                    <div class="digits" data-target="250" data-suffix="+">0</div>
                    <span class="time-title">Digital Transformation</span>
                </div>
            </div>
        </div>
    </section>

    <section class="development-service">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="ds-banner">
                        <img src="assets/images/product-images/flutter/banner-2.webp" alt="banner" width="520"
                            height="477">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ds-content">
                        <h3>Success Starts with Our Flutter App Development Expertise</h3>
                        <p>
                            UrApp Tech builds fast, flexible, and scalable applications for mobile, web, and desktop platforms using Flutter’s powerful single codebase. Our team delivers smooth performance across Android and iOS while maintaining premium design quality and a consistent user experience.
                        </p>
                        <p>
                            We shorten development timelines without compromising on performance. With advanced UI components, fluid animations, and stable 60+ FPS responsiveness, every app is engineered to meet evolving user expectations and future platform updates. Each solution is crafted with precision, reliability, and long-term scalability in mind. 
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
 
  

     <section class="fitness-structure salon-covers adc awards pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">Your Project, Powered by These Technologies

                    </h2>
                    <p class="text-center context-subline  ">
                        Lorem ipsum dolor sit amet consectetur.
                    </p>
                </div>
            </div>
            <div class="row msx">
                <div class="icons--wraps">
                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/android/sqlite.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <!-- <span class="a-icon-name">
                           Objective-C
                        </span> -->
                    </div>

                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/android/relam.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <!-- <span class="a-icon-name">
                            Swift
                        </span> -->
                    </div>

                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/android/firebase.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <!-- <span class="a-icon-name">
                          XCode
                        </span> -->
                    </div>


                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/android/couchabse.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <!-- <span class="a-icon-name">
                           SwiftUI
                        </span> -->
                    </div>

                 


                    <!-- <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-06.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            GPT-4
                        </span>
                    </div> -->
                </div>
            </div>
        </div>
    </section>
    <section class="fitness-structure salon-covers adc kdc con">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">Full-Cycle Flutter Development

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
                            <img src="assets/images/product-images/flutter/flutter-1.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>App Consultation and Ideation</h4>
                        <p>
                            Our team helps validate your app concept using a structured approach. As a flutter mobile app development company, UrApp Tech provides guidance to align technical feasibility with your business goals and user needs.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/flutter/flutter-2.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>App Design Services</h4>
                        <p>
                            We focus on design that merges usability and style. Our flutter app development services include crafting smooth user journeys with clean interfaces that function logically and consistently across platforms, keeping your audience actively engaged
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/flutter/flutter-3.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Cross-Platform App Development</h4>
                        <p>
                            UrApp Tech builds high-performing apps using one codebase for both iOS and Android. As a trusted flutter app development agency, we ensure consistent speed, behavior and performance across all devices and operating systems.
                        </p>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/flutter/flutter-4.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Native App Development</h4>
                        <p>
                            Our team builds truly native-like experiences through Flutter. By leveraging device-specific features, we ensure fluid UI performance and responsiveness, making us the best flutter app development company for reliable, platform-optimized builds.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/flutter/flutter-5.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>App Migration Services</h4>
                        <p>
                            We migrate legacy or native apps into Flutter architecture while preserving key features. UrApp Tech simplifies transition processes as part of our flutter mobile app development services, ensuring compatibility, performance gains and maintainability.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/flutter/flutter-6.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>App Maintenance and Support</h4>
                        <p>
                            Ongoing performance monitoring, timely updates and bug handling keep your app stable. At UrApp Tech, our structured support ensures long-term stability and reliability from one of the most dependable flutter mobile app development company teams.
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



   

<section class="development-service">
        <div class="container">
            <div class="row">
                
                <div class="col-md-6">
                    <div class="ds-content">
                        <h3>Why Smart Brands Trust Our Flutter App Development Team</h3>
                        <p>
                            UrApp Tech is recognized as the best flutter app development company delivering reliable flutter app development services. We focus on clear communication, timely delivery and customized solutions. Our experienced team ensures your app meets business goals, performs smoothly and provides a seamless experience across platforms for lasting success.
                        </p>
                        
                        <div class="u-p-action rs">
                            <a href="contact-us">
                                Let's talk
                            </a>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ds-banner">
                        <img src="assets/images/product-images/flutter/banner-4.webp" alt="banner" width="520" height="477">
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
            Our Development Process
          </h3>
        

        </div>
      </div>
      <div class="target-grid row mx-auto">
        <div class="col-12 d-flex">
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/idea.svg" alt="services" width="108" height="108">
              </div>
              <span>Ideation </span>
            </div>
          </div>

          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/Graphical representation.svg" alt="services" width="108" height="108">
              </div>
              <span>Strategy</span>
            </div>
          </div>
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/columnsummary.svg" alt="services" width="108" height="108">
              </div>
              <span>Design</span>
            </div>
          </div>
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/code-square.svg" alt="services" width="108" height="108">
              </div>
              <span>Development</span>
            </div>
          </div>
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/laptop.svg" alt="services" width="108" height="108">
              </div>
              <span>Testing</span>
            </div>
          </div>
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/wrench.svg" alt="services" width="108" height="108">
              </div>
              <span>Deployment </span>
            </div>
          </div>
          <div class="flex-fill">
            <div class="target--box">
              <div class="target-media">
                <img src="assets/images/product-images/mad/rocket.svg" alt="services" width="108" height="108">
              </div>
              <span>Launch</span>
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
                    <h2 class="context-title">Industries We Serve With Excellence</h2>
                </div>
            </div>
            <div class="owl-carousel owl-theme owl-gridds">
                <div class="item">
                    <div class="row">

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-01.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Construction</h4>
                                <p>
                                    As a trusted flutter mobile app development company, we deliver robust solutions for construction businesses. Our apps improve project management, safety monitoring and communication for seamless workflow and enhanced productivity.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-01.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Retail & Ecommerce</h4>
                                <p>
                                    Our flutter app development agency creates dynamic retail and ecommerce apps. We help businesses offer smooth shopping experiences, secure transactions and real-time inventory management with scalable mobile app solutions.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-02.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Travel & Hospitality</h4>
                                <p>
                                    We provide flutter mobile app development services tailored for travel and hospitality. Our apps simplify bookings, enhance customer engagement and deliver personalized travel experiences across multiple platforms efficiently.
                                </p>
                            </div>
                        </div>





                        <!-- <div class="u-p-action rs">
                            <a href="contact-us">
                                Contact us
    
                            </a>
    
                        </div> -->
                    </div>
                </div>
                <div class="item">
                    <div class="row">


                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-03.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Health</h4>
                                <p>
                                    UrApp Tech offers expert flutter mobile app development company services for healthcare. We build apps that support patient management, telemedicine and health monitoring while ensuring data privacy and user-friendly design.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-03.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Fintech</h4>
                                <p>
                                    Our flutter app development agency specializes in fintech solutions. We develop secure, compliant and intuitive financial apps that simplify transactions, investment tracking and account management for a seamless user experience.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-03.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Insurance</h4>
                                <p>
                                    We provide the insurance industry with dependable Flutter mobile app development services. With improved security and real-time updates, our apps facilitate policy management, claims processing and customer service.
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
            <button class="accordion">1. What is the cost of developing a Flutter application?</button>
            <div class="panel">
                <P>
                    The price of a Flutter app can vary from $25,000 to $200,000 based on its features, complexity and design. UrApp Tech provides customized solutions that effectively meet your project objectives and budget.
                </P>
                <br>
                <br>
            </div>

            <button class="accordion">2. Will Flutter be useful in 2025?</button>
            <div class="panel">

                <p>
                    In 2025, Flutter is still a dependable framework with robust documentation and community support. Flutter is used by UrApp Tech to create dependable, superior programs for contemporary requirements.
                </p>
                <br>
            </div>

            <button class="accordion">3. How much time does it take to create a Flutter application?</button>
            <div class="panel">

                <p>
                    Depending on features, the average time to construct a Flutter app is 6 to 8 months, but it can take up to a year. UrApp Tech produces high-quality apps on schedule.
                </p>
                <br>
            </div>

            <button class="accordion">4. How do I choose a Flutter app development company?</button>
            <div class="panel">

                <p>
                    Check the company’s portfolio and reviews on platforms like Clutch. Contact UrApp Tech to discuss your project, pricing and team expertise for a confident choice.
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