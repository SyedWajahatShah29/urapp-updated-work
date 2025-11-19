<?php 
    $meta_title = "AI Business Process Automation Services | URAPP Tech";
    $meta_description = "Streamline operations with AI-powered business process automation. URAPP Tech helps you reduce costs, boost efficiency, and automate workflows at scale.";
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Meta Title -->
    <title>
        <?= $meta_title ?>
    </title>
    <meta property="og:title" content="<?= $meta_title ?>" />
    <meta property="og:description" content="<?= $meta_description ?>" />
    <!-- Meta Description -->
    <meta name="description" content="<?= $meta_description ?>" />
    <meta property="og:url" content="https://www.urapptech.com/ai-process-automation" />

     <!-- Canonical Tag -->
    <link rel="canonical" href="https://www.urapptech.com/ai-process-automation"/>
    <meta property="og:image" content="https://www.urapptech.com/assets/images/product-images/ai-auto/ai-auto-bg.webp" />

    <?php require('template/head.php') ?>
    <style>

    </style>
</head>

<body class="is-u-laundry solutions careers services mad salon mvp fitness ai chatbot consult automation">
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
                            <h1>Business Process Automation AI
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

    <section class="tech--wrapper global">
        <div class="container">
            <div class="tech--bar">
                <h4 class="tech-head col-md-12 col-lg-4">Global Clients We Serve</h4>
                <div class="tech-clients col-md-12 col-lg-8">
                    <div class="tech-client-slider owl-carousel owl-theme ">
                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/gov.webp" width="83" height="72" alt="pak" />
                        </div>
                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/bliss.svg" width="83" height="72" alt="bliss" />
                        </div>
                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/psarb.svg" width="83" height="72" alt="psarb" />
                        </div>
                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/enrich.webp" width="83" height="72"
                                alt="Enrich with Accouting" />

                        </div>
                        <div class="tech-client-slider--item">

                            <img src="assets/images/clients/fit-fight.webp" width="83" height="72"
                                alt="fit and Fight" />
                        </div>
                        <div class="tech-client-slider--item">

                            <img src="assets/images/clients/eila-logo.webp" width="83" height="72" alt="eila" />
                        </div>
                        <div class="tech-client-slider--item">

                            <img src="assets/images/clients/gb-law.webp" width="83" height="72" alt="Gb Law" />
                        </div>

                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/ilyas-salon-logo.webp" width="83" height="72"
                                alt="Ilyas Salon" />

                        </div>
                        <div class="tech-client-slider--item">
                            <img src="assets/images/clients/newearth-logo.webp" width="83" height="72"
                                alt="New Earth" />

                        </div>
                        <div class="tech-client-slider--item">

                            <img src="assets/images/clients/peng-white-logo.webp" width="83" height="72" alt="Peng" />
                        </div>
                        <div class="tech-client-slider--item">

                            <img src="assets/images/clients/RAW-FITNESS_LOGO--black.webp" width="83" height="72"
                                alt="Raw Fitness" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="counter-wrapper">
        <div class="container">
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
                        <img src="assets/images/product-images/ai-auto/ai-auto-banner.webp" alt="banner" width="520"
                            height="477">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ds-content">
                        <h3>AI Process Automation That Deliver Results, Not Just Promises</h3>
                        <p>At UrApp Tech, our <strong>business process automation</strong> AI blends intelligence with
                            precision to
                            simplify complex workflows. We help businesses move faster, reduce errors and keep teams
                            focused on what truly matters—not the repetitive stuff.
                        </p>
                        <p>
                            Through <strong>AI process automation</strong>, tasks once handled manually become seamless
                            and scalable.
                            Research shows that companies using intelligent automation see up to 30% cost savings and
                            sharper decision-making. Our approach is flexible, built to align with your operations and
                            designed to grow with you.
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
    <section class="fitness-structure salon-covers adc awards ">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">Awards & Recognitions

                    </h2>
                    <p class="text-center context-subline">
                        Lorem ipsum dolor sit amet consectetur.
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="icons--wraps">
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-07.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-08.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-09.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-10.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-11.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-12.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-13.svg" alt="icons" width="104"
                            height="104">
                    </div>
                    <div class="a-icons">
                        <img src="assets/images/product-images/ai-bot/ai-bot-icon-14.svg" alt="icons" width="104"
                            height="104">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- awards features -->
    <section class="fitness-structure salon-covers adc awards features pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">AI Model We Have Expertise In

                    </h2>
                    <p class="text-center context-subline d-none">
                        Lorem ipsum dolor sit amet consectetur.
                    </p>
                </div>
            </div>
            <div class="row msx">
                <div class="ai-feat-box">
                    <div class="icon--holder">
                        <img src="assets/images/product-images/ai-auto/ai-auto-icon-01.svg" alt="icon" width="80"
                            height="80">
                    </div>
                    <div class="ai-feat-title">
                        Intelligent Workflow Automation
                    </div>
                </div>
                <div class="ai-feat-box">
                    <div class="icon--holder">
                        <img src="assets/images/product-images/ai-auto/ai-auto-icon-02.svg" alt="icon" width="80"
                            height="80">
                    </div>
                    <div class="ai-feat-title">
                        Robotic Process Automation
                    </div>
                </div>
                <div class="ai-feat-box">
                    <div class="icon--holder">
                        <img src="assets/images/product-images/ai-auto/ai-auto-icon-03.svg" alt="icon" width="80"
                            height="80">
                    </div>
                    <div class="ai-feat-title">
                        Seamless System Integration
                    </div>
                </div>
                <div class="ai-feat-box">
                    <div class="icon--holder">
                        <img src="assets/images/product-images/ai-auto/ai-auto-icon-04.svg" alt="icon" width="80"
                            height="80">
                    </div>
                    <div class="ai-feat-title">
                        Real-time Insights
                    </div>
                </div>
                <div class="ai-feat-box">
                    <div class="icon--holder">
                        <img src="assets/images/product-images/ai-auto/ai-auto-icon-05.svg" alt="icon" width="80"
                            height="80">
                    </div>
                    <div class="ai-feat-title">
                        Tailored Solutions
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- stepper section -->
    <section class="stepper-wrapper">
        <div class="container-fluid">
            <div class="row">
                <!-- Left Column: Image -->
                <div class="col-md-5 p-0">
                    <img src="assets/images/product-images/ai-auto/ai-auto-banner-2.webp" alt="Left Image"
                        class="img-fluid w-100 h-100 object-fit-cover">
                    <!-- <div class="cs-video-wrap">
                        <video autoplay="" muted="" loop="" id="myVideo">
                            <source src="assets/images/product-images/ai/video-service.mp4" type="video/mp4">
                        </video>
                    </div> -->

                </div>

                <!-- Right Column: Stepper -->
                <div class="col-md-7 d-flex flex-column justify-content-center p-5">
                    <h2 class="mb-4">AI Business Process Automation Development Process</h2>

                    <div class="stepper position-relative">
                        <!-- Step 01 -->
                        <div class="step d-flex align-items-start mb-4 position-relative">
                            <div class="step-number me-4 position-relative">
                                <span class="circle">01</span>
                            </div>
                            <div class="step-content">
                                <h5>Discovery and Analysis</h5>
                                <p>We begin by understanding your business needs and workflows. This helps us identify
                                    where <strong>AI for process automation</strong> can add the most value and improve
                                    efficiency
                                    without disrupting your existing operations.
                                </p>
                            </div>
                        </div>

                        <!-- Step 02 -->
                        <div class="step d-flex align-items-start mb-4 position-relative">
                            <div class="step-number me-4 position-relative">
                                <span class="circle">02</span>
                            </div>
                            <div class="step-content">
                                <h5>Solution Design</h5>
                                <p>Our team creates a tailored plan integrating <strong>business process automation
                                        AI</strong>. We focus
                                    on designing systems that fit your unique environment while ensuring smooth
                                    interaction between automated tasks and human input.
                                </p>
                            </div>
                        </div>

                        <!-- Step 03 -->
                        <div class="step d-flex align-items-start mb-4 position-relative">
                            <div class="step-number me-4 position-relative">
                                <span class="circle">03</span>
                            </div>
                            <div class="step-content">
                                <h5>Development and Integration</h5>
                                <p>During this phase, we build and integrate <strong>AI process automation</strong>
                                    components. The goal
                                    is to seamlessly connect AI tools with your current infrastructure for consistent
                                    and reliable performance.
                                </p>
                            </div>
                        </div>

                        <!-- Step 04 -->
                        <div class="step d-flex align-items-start mb-4 position-relative">
                            <div class="step-number me-4 position-relative">
                                <span class="circle">04</span>
                            </div>
                            <div class="step-content">
                                <h5>Testing and Optimization</h5>
                                <p>We rigorously test the automation system to identify issues and improve accuracy.
                                    Continuous monitoring allows us to fine-tune <strong>AI business process
                                        automation</strong> for
                                    optimal results and adaptability.
                                </p>
                            </div>
                        </div>

                        <!-- Step 05 -->
                        <div class="step d-flex align-items-start position-relative">
                            <div class="step-number me-4 position-relative">
                                <span class="circle">05</span>
                            </div>
                            <div class="step-content">
                                <h5>Deployment and Support</h5>
                                <p>When the solution is prepared, it is implemented with the least amount of disruption.
                                    Continuous support guarantees that the <strong>AI for process automation</strong>
                                    develops with your
                                    company, maintains productivity and solves new problems as they arise
                                </p>
                            </div>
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
                    <h2 class="context-title">Benefits of AI Process Automation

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
                            <img src="assets/images/product-images/ai-consulting/consult-1.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Boost Efficiency and Productivity</h4>
                        <p>Teams may focus on strategic work by using <strong>AI process automation</strong> to handle
                            daily activities.
                            By boosting productivity and job satisfaction and encouraging innovation and corporate
                            success, this change gives professionals the chance to work on more rewarding projects.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/ai-consulting/consult-2.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Cut Costs and Maximize Resources</h4>
                        <p><strong>AI-powered business process automation</strong> reduces operating expenses by
                            reducing errors and
                            manual labour. Intelligent resource allocation and predictive maintenance help firms reduce
                            costs so they may concentrate more on possible future development

                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/ai-consulting/consult-3.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Enhance Accuracy and Reliability</h4>
                        <p><strong>Process automation AI</strong> eliminates human error to produce accurate and
                            trustworthy results.
                            This reliability is important for tasks like accounting, reporting and compliance as it
                            ensures high-quality output and protects the organization's reputation.
                        </p>
                    </div>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/ai-consulting/consult-4.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Accelerate Smarter Decision-Making</h4>
                        <p>Real-time data analyzes using <strong>AI for process automation</strong> reveals trends and
                            insights. This
                            enables leadership to take rapid, self-assured action and successfully modify plans in
                            response to shifting market conditions for long-term competitive advantage.

                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/ai-consulting/consult-5.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Scale Seamlessly and Adapt Easily</h4>
                        <p><strong>AI business process automation</strong> supports growth by scaling processes without
                            proportional cost
                            increases. It offers the adaptability to smoothly introduce products or enter new markets,
                            guaranteeing that operations stay flexible and effective as demands rise.
                        </p>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                    <div class="fitness-box">
                        <div class="f-icons">
                            <img src="assets/images/product-images/ai-consulting/consult-6.svg" alt="icon" width="50"
                                height="50">
                        </div>
                        <h4>Drive Innovation and Customer Satisfaction</h4>
                        <p><strong>Business process automation AI</strong> changes interactions with customers by
                            providing real-time
                            assistance and personalized experiences. It uses data to find hidden opportunities,
                            fostering innovation and enhancing service quality in order to develop long-term client
                            relationships.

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



    <section class="fitness-structure salon-covers adc awards pt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">AI Model We Have Expertise In

                    </h2>
                    <p class="text-center context-subline d-none">
                        Lorem ipsum dolor sit amet consectetur.
                    </p>
                </div>
            </div>
            <div class="row msx">
                <div class="icons--wraps">
                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-01.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            GPT-3
                        </span>
                    </div>

                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-02.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            Llama
                        </span>
                    </div>

                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-03.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            Palm
                        </span>
                    </div>


                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-04.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            Cloude
                        </span>
                    </div>

                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-05.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            Mistral
                        </span>
                    </div>


                    <div class="a-icon-box">
                        <div class="a-icons">
                            <img src="assets/images/product-images/ai-bot/ai-bot-icon-06.svg" alt="icons" width="104"
                                height="104">
                        </div>

                        <span class="a-icon-name">
                            GPT-4
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="process--wrapper">
        <div class="row">
            <div class="col-md-6 pb">
                <div class="process--banner">
                    <img src="assets/images/product-images/ai-auto/ai-auto-banner-3.webp" alt="banner" width="725"
                        height="710">
                </div>
            </div>
            <div class="col-md-6 ps">
                <h3 class="slider--teaser">Why UrApp Tech Is Your Automation Partner</h3>
                <div class="process--slider">

                    <div class="owl-carousel owl-theme owl-process owl-loaded owl-drag">



                        <div class="owl-stage-outer">
                            <div class="owl-stage">
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            Increase productivity and flexibility by integrating AI with automation
                                            technologies, people and systems in a seamless manner.
                                        </p>
                                    </div>
                                </div>

                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            Enable real-time collaboration in difficult, changing workflows by
                                            empowering decision-making with human-assisted AI.

                                        </p>
                                    </div>
                                </div>
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            Use AI tools that improve modelling, summarization and contextual insights
                                            to speed up process development.


                                        </p>
                                    </div>
                                </div>
                                <div class="owl-item">
                                    <div class="item">

                                        <p class="process-description">
                                            Unify diverse technologies like RPA, enterprise apps and AI for streamlined,
                                            efficient workflows and data use.


                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!-- <div class="u-p-action rs">
                        <a href="contact-us">
                            Contact us

                        </a>

                    </div> -->
                </div>
            </div>
        </div>
    </section>

    <section class="fitness-structure salon-covers">
        <div class="container">
            <div class="row">
                <div class="col-md-12 mb-5">
                    <h2 class="context-title">Smart AI Automation Powering Every Industry

                    </h2>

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
                                <h4>Banking</h4>
                                <p>Our <strong>AI-powered business process automation</strong> solutions improve
                                    compliance and
                                    streamline banking operations while lowering errors. <strong>AI process
                                        automation</strong> improves
                                    customer identification and transaction processing, guaranteeing quicker, safer and
                                    more effective financial services.
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-01.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Insurance</h4>
                                <p><strong>AI business process automation</strong> optimizes claims processing and risk
                                    assessment. With
                                    <strong>AI for process automation</strong>, insurers reduce manual tasks and speed
                                    up customer
                                    service while maintaining accuracy and regulatory compliance.

                                </p>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 mb-5 col-lg-4">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-02.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Supply Chain</h4>
                                <p><strong>Process automation AI </strong>improves supply chain visibility and
                                    efficiency. <strong>AI-powered
                                        business process automation</strong> minimizes delays and increases efficiency
                                    through
                                    real-time tracking, demand forecasting and optimized inventory management.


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
                                <h4>Healthcare</h4>
                                <p><strong>AI process automation</strong> accelerates patient data management and
                                    appointment scheduling.
                                    <strong>Business process automation</strong> AI supports healthcare providers by
                                    enhancing accuracy,
                                    reducing administrative burden and enabling better patient care.

                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-03.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Manufacturing</h4>
                                <p><strong>AI business process automation</strong> streamlines production workflows and
                                    predictive
                                    maintenance. <strong>AI for process automation</strong> boosts efficiency by
                                    automating quality
                                    control and resource allocation, helping manufacturers reduce costs and increase
                                    output.

                                </p>
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6 col-lg-4 mb-5">
                            <div class="fitness-box">
                                <div class="f-icons">
                                    <img src="assets/images/product-images/ai/ai-icon-03.svg" alt="icon" width="50"
                                        height="50">
                                </div>
                                <h4>Customer Success
                                </h4>
                                <p>Customer success teams benefit from AI's ability to perform repetitive tasks and
                                    customize interactions. <strong> AI process automation</strong> makes it easier to
                                    deliver services on
                                    schedule, which boosts client retention and satisfaction.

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

    <section class="fitness-bdrop salon-bd">
        <div class="container">
            <div class="content-dropp">
                <h3>Harness the power of AI for Seamless Automation</h3>

                <div class="u-p-action">
                    <a href="contact-us">
                        Get started today!

                    </a>

                </div>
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
                FAQ's
            </div>
            <button class="accordion">1. What differentiates your business process automation company?</button>
            <div class="panel">

                <p>With our expert-led, customized automation, scalable solutions that align with your business
                    objectives, transparent processes, flexible resources and smooth deployment and training, we
                    guarantee effective operations.
                </p>
                <br>
                <br>
            </div>

            <button class="accordion">2. In what ways may business process automation benefit my company?

            </button>
            <div class="panel">

                <p>By facilitating scalable expansion, effective resource utilization and enhanced customer
                    satisfaction, it benefits both small and large organizations by reducing human work, speeding up
                    processes, removing errors and increasing production.

                </p>
                <br>
            </div>

            <button class="accordion">3. Do you offer custom automation solutions tailored to my business
                needs?</button>
            <div class="panel">

                <p>Yes, we develop AI-powered automation tailored to your workflows, challenges and goals—ensuring
                    operational alignment and improved efficiency across all business sizes.

                </p>
                <br>
            </div>

            <button class="accordion">4. Can you integrate automation solutions with my existing systems?</button>
            <div class="panel">

                <p>Yes, we ensure smooth integration with your current systems using scalable, AI-based solutions that
                    enhance operations without causing disruptions.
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