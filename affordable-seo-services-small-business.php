<?php 
    $meta_title = "Affordable Seo Services For Small Business";
    $meta_description = "Boost your small business online with affordable SEO services. Improve rankings, drive traffic, and grow your brand with expert, cost-effective solutions.";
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
    <meta property="og:url" content="https://www.urapptech.com/seo" />

    <!-- Canonical Tag -->
    <link rel="canonical" href="https://www.urapptech.com/seo" /> 

    <meta property="og:image" content="https://www.urapptech.com/assets/images/product-images/seo/banner-4.webp" />
    <?php require('template/head.php') ?>

</head>

<body class="is-u-laundry solutions careers services mad salon mvp fitness ai chatbot consult automation ios android hybrid flutter enterprise digital-marketing seo">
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
                            <h1>Affordable Seo Services For Small Business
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
                   Trusted SEO Services for Small Business Needs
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

 
    <section class="tools-wrapper py-5">
        <div class="container-fluid">
            <div class="container-wrapper">
                <div class="row">
                    <div class="col-12 text-center">
                        <h2 class="seo-tools-title">We Use Advance SEO Tools</h2>
                        <p class="seo-tools-text">Lorem ipsum dolor sit amet consectetur.</p>
                    </div> 
                </div>

                <div class="row mt-3 gy-5">
                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-1.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-2.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-3.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-4.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-5.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-6.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-7.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-8.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-9.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-10.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-11.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
                    </div>

                    <div class="col-6 col-sm-4 col-md-4 col-lg-3 col-xl-2">
                        <a href="#" class="seo-icon-link">
                            <div class="seo-icon">
                                <img src="assets/images/product-images/seo/tool-12.svg" alt="tools" width="100" height="100">
                            </div>
                        </a>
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
                        Results Begin with Our SEO Services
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
                        <h4>SEO Website Audit</h4>
                        <p>
                            We examine your website structure, content and SEO signals to find out technical gaps and missed opportunities that affect visibility across organic and <strong>B2B SEO services</strong>.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-2.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>On-Page Optimization</h4>
                        <p>
                            We adjust meta tags, headers, internal links and keyword use. Our <strong>SEO services for small businesses</strong> focus on relevance and clarity for both users and search engines.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-3.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Content Creation</h4>
                        <p>
                           We create focused, keyword-aligned content that supports ranking and user intent. <strong>Organic SEO services</strong> improve engagement and help businesses grow trust through valuable, readable information.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-4.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Technical SEO</h4>
                        <p>
                            Our <strong>technical SEO services</strong> fix errors that prevent indexing and slow loading. A clean, optimized backend improves your site's structure and search engine compatibility across all devices.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-5.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Google Business Profile Optimization</h4>
                        <p>
                            We refine business listings with accurate details, service descriptions and visuals. This step strengthens local presence, especially for small businesses seeking growth through location based search visibility.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/seo/seo-6.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Off Page</h4>
                        <p>
                            We support link-building through relevant mentions and placements. This strengthens domain authority, helping our <strong>B2B SEO services</strong> improve search trust and performance across competitive spaces.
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
                    <img src="assets/images/product-images/seo/banner-4.webp" alt="banner" width="725" height="710">
                </div>
            </div>
            <div class="col-md-6 ps">
                   <h3 class="slider--teaser">SEO Website Audit</h3>
                <div class="process--slider">
                 
                    <div class="owl-carousel owl-theme owl-process owl-loaded owl-drag">



                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            UrApp Tech SEO services connect your business with users who already search for what you offer. This targeted reach brings qualified traffic, increases engagement and turns searches into leads without relying on temporary ad spending.
                                        </p>
                                    </div>
                                </div>

                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            Our technical SEO services improve your website’s structure, speed and usability. An optimized site supports better rankings, earns user trust and keeps potential customers engaged long enough to take important action that drives revenue.
                                        </p>
                                    </div>
                                </div>
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            With expertise in organic SEO services and B2B SEO strategies, UrApp Tech helps small businesses grow steadily by reaching the right audience, improving visibility and building credibility through consistent, long term performance in search results.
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
                        Industries We’ve Successfully Worked With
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
                                    We support construction firms with technical SEO services that improve site performance and visibility. Our solutions help showcase services to commercial clients and drive quality traffic effectively.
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
                                    As an organic SEO company, we optimize online stores to attract high-intent buyers. From structured product pages to international reach, we help ecommerce brands grow consistently through search.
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
                                    Our experience as an international SEO company helps travel brands attract global audiences. We optimize multilingual content, booking platforms and search visibility across different markets and regions. 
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
                                    We provide technical SEO services for health-related websites, improving structure, speed and trust. This results in better search rankings and more visibility for critical medical and wellness information.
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
                                    With tailored B2B SEO services, we help fintech companies reach decision-makers and build trust. Our strategies focus on compliant content, organic visibility and consistent lead generation through search.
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
                                    We’ve supported insurance providers as a reliable organic SEO company, improving online discoverability for niche offerings and helping build credibility through well structured content and technically sound websites.    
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
            <button class="accordion">1. What makes your SEO services ideal for small businesses</button>
            <div class="panel">
                <p>
                    We create strategies that match business goals and budgets. Our SEO services for small businesses improve visibility, drive qualified traffic and support steady long-term growth.
                </p>
                <br>
            </div>

            <button class="accordion">2. Do you support SEO for international markets</button>
            <div class="panel">

                <p>
                    Yes, as an international SEO company, we help businesses grow across countries, we optimize multilingual content and build visibility in multiple regions.
                </p>
                <br>
            </div>

            <button class="accordion">3. How do B2B companies benefit from your SEO services</button>
            <div class="panel">
                <p>
                    Our B2B SEO services target the right audience through focused keywords. This brings better leads and helps businesses connect with decision-makers in their industry.
                </p>
                <br>
            </div>

            <button class="accordion">4. What areas do your technical SEO services cover</button>
            <div class="panel">
                <p>
                    We resolve crawl issues, fix page speed problems, enhance site structure and make your website easier for search engines to understand and rank                </p>
                <br>
            </div>



        </div>
    </section>

    <!-- Contact Page -->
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