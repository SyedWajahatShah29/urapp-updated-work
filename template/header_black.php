<?php
include_once getcwd(). DIRECTORY_SEPARATOR ."backend". DIRECTORY_SEPARATOR ."url.php";
?>
<a id="scButton">
</a>
<section class="header-wrapper">
  <div class="container">
    <header>
      <nav class="sticky navbar navbar-expand-lg nav-desk ">
        <div class="container">
          <div class="custom-col-1">
            <a class="navbar-brand" href="/">
              <img src="/assets/images/logo-white.svg" width="80" height="41" alt="main-logo" class="img-responsive">
            </a>
          </div>

          <div class="custom-col-2">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
              aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <!-- <li class="nav-item">
                  <a class="nav-link nav-btn-text text-capitalize" href="our-story">Our Story</a>
                </li> -->
                <li class="nav-item dropdown service">
                  <a class="nav-link dropdown-toggle nav-btn-text text-capitalize" href="services" id="navbarDropdown"
                    role="button"  aria-expanded="false">
                    Services
                  </a>
                  <ul class="dropdown-menu w-100 mega--menus" aria-labelledby="navbarDropdown">

                    <div class="container">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="menu-image">
                            <img src="/assets/images/product-images/banners/menu-banner.webp" alt="menu-media" width="482"
                              height="371" />
                          </div>
                        </div>
                        <div class="col-md-8 mega-tabs">

                          <div class="tab">
                            <button class="tablinks" onmouseover="openCity(event, 'London')">
                              <div class="link-box">
                                <a href="/mobile-app-development" class="link-title">Mobile App Development</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'Paris')">
                              <div class="link-box">
                                <a href="/game-and-nft-development" class="link-title"> Game & NFT development</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'Tokyo')">
                              <div class="link-box">
                                <a href="/emerging-technology" class="link-title">Emerging Technologies</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'Miami')">
                              <div class="link-box">
                                <a href="/web-and-software-development" class="link-title">Web & Software Development</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'Newyork')">
                              <div class="link-box">
                                <a href="/digital-marketing" class="link-title">Digital Marketing</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'mvp')">
                              <div class="link-box">
                                <a href="/mvp" class="link-title">Minimum Viable Product</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                              <!-- <button class="tablinks" onmouseover="openCity(event, 'dm')">
                                <div class="link-box">
                                  <a href="/artificial-intelligence" class="link-title">Artificial Intelligence</a>
                                  <p class="link-description">
                                    <br>
                                  </p>
                                </div>
                            </button> -->

                            <button class="tablinks" onmouseover="openCity(event, 'ai')">
                              <div class="link-box">
                                <a href="/artificial-intelligence-development-services" class="link-title">Artificial Intelligence</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'it-staff-augmentation-services')">
                              <div class="link-box">
                                <a href="/it-staff-augmentation-services" class="link-title">It Staff Augmentation</a>
                                <p class="link-description">
                                  <!-- <br> -->
                                </p>
                              </div>
                            </button>

                            <button class="tablinks" onmouseover="openCity(event, 'dallas')">
                              <div class="link-box serv">
                                <a href="/services" class="link-title d-none">View all Services</a>
                                
                              </div>
                            </button>

                          </div>

                          <div class="tabs--content">
                            <div id="London" class="tabcontent">
                              <div class="sub-link-title">
                                Mobile Application
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ios-app-development">IOS App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>android-app-development">Android App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>hybrid-app-development">Hybrid App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>flutter-app-development">Flutter App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>enterprise-app-development">Enterprise App Development</a>
                                </li>
                              </ul>
                            </div>
                            <div id="Paris" class="tabcontent">
                              <div class="sub-link-title">
                              Game & NFT development
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>mobile-game-development-services">Game Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>nft-game-development">NFT Game Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>2d-game-development">2D Game Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>3d-game-development">3D Game Development</a>
                                </li>

                              </ul>
                            </div>
                            <div id="Tokyo" class="tabcontent">
                              <div class="sub-link-title">
                                Emerging Technologies
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>augmented-reality">Augmented Reality</a>
                                </li>
                                <!-- <li class="no-bullets">
                                  <a href="<?= url() ?>artificial-intelligence">Artificial Intelligence</a>
                                </li> -->
                                <li class="no-bullets">
                                  <a href="<?= url() ?>iot-development">Internet of Things (IOT) Development</a>
                                </li>

                              </ul>
                            </div>
                            <div id="Miami" class="tabcontent">
                              <div class="sub-link-title">
                                Web & Software Development
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>web-development">Web Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>software-development">Software Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>progressive-web-apps">Progressive Web Apps</a>
                                </li>
                               
                              </ul>
                            </div>
                            <div id="Newyork" class="tabcontent">
                              <div class="sub-link-title">
                                Digital Marketing
                              </div>

                              <ul class="tab-sub-links">
                                  <li class="no-bullets">
                                    <a href="<?= url() ?>affordable-seo-services-small-business">SEO</a>
                                  </li>
                                  <li class="no-bullets">
                                    <a href="<?= url() ?>search-engine-marketing-service">SEM</a>
                                  </li>
                                  <li class="no-bullets">
                                    <a href="<?= url() ?>best-social-media-marketing-company">SMM</a>
                                  </li>
                                  <li class="no-bullets">
                                    <a href="<?= url() ?>seo-content-writing-services">Content Writing</a>
                                  </li>
                                </ul>
                            </div>
                            <div id="ai" class="tabcontent">
                              <div class="sub-link-title">
                                Artificial Intelligence
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ai-chatbot-development">AI Chatbot Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>Ai-business-process-automation">AI Process Automation</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ai-consulting">AI Consulting</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ai-voice-agents">AI Voice Agents</a>
                                </li>
                              </ul>
                            </div>
                            <div id="dallas" class="tabcontent">
                              <div class="sub-link-title">
                               
                              </div>

                              <ul class="tab-sub-links">
                               
                              </ul>
                            </div>
                          </div>

                        </div>

                      </div>
                    </div>
                  </ul>
                  <div class="w-100 d-none">
                    <div class="container">
                      <div class="row">
                        <div class="col-md-4">
                          <img src="/assets/images/carers-cover.png" width="300" height="300" alt="image-cvier" />
                        </div>
                        <div class="col-md-3"></div>
                        <div class="col-md-5"></div>
                      </div>
                    </div>
                  </div>
                </li>

                <li class="nav-item dropdown service">
                  <a class="nav-link dropdown-toggle nav-btn-text text-capitalize" href="#" id="navbarDropdown"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Products
                  </a>
                  <ul class="dropdown-menu w-100 mega--menus" aria-labelledby="navbarDropdown">

                    <div class="container">
                      <div class="row">
                        <div class="col-md-4">
                          <div class="menu-image">
                            <img src="/assets/images/product-images/banners/menu-banner.webp" alt="menu-media" width="482"
                              height="371" />
                          </div>
                        </div>
                        <div class="col-md-8 mega-tabs">

                        <div class="tab">
                            <button class="tablinks" onmouseover="openCity(event, 'London')">
                              <div class="link-box">
                                <a href="ur-laundry" class="link-title">Ur Laundry</a>
                                <p class="link-description">
                                Efficient laundry management with automated operations.
                                </p>
                              </div>
                            </button>
                            <button class="tablinks" onmouseover="openCity(event, 'Paris')">
                              <div class="link-box">
                                <a href="ur-salon" class="link-title">Ur Salon</a>
                                <p class="link-description">
                                Streamline beauty centers with smart automation.
                                </p>
                              </div>
                            </button>
                            <button class="tablinks" onmouseover="openCity(event, 'Tokyo')">
                              <div class="link-box">
                                <a href="ur-fitness" class="link-title">Ur Fitness</a>
                                <p class="link-description">
                                Personalized fitness management for guaranteed success.
                                </p>
                              </div>
                            </button>
                            <button class="tablinks" onmouseover="openCity(event, 'realState')">
                              <div class="link-box">
                                <a href="ur-real-estate" class="link-title">Ur Real Estate</a>
                                <p class="link-description">
                                Simplify real estate management with advanced tools.
                                </p>
                              </div>
                            </button>
                                <button class="tablinks" onmouseover="openCity(event, 'London')">
                              <div class="link-box">
                                <a href="periscope-ai-employee-monitoring" class="link-title">Periscope AI</a>
                                <p class="link-description">
                                 Boost Factory Floor Efficiency with Real-Time AI Employee Monitoring
                                </p>
                              </div>
                            </button>
                          </div>
                          <div class="tabs--content">
                            <div id="London" class="tabcontent">
                              <div class="sub-link-title">
                                Mobile Application
                              </div>

                              <ul class="tab-sub-links d-none">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ios-app-development">IOS App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>android-development">Android App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>Hybrid-app-development">Hybrid App Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>flutter-app-development">Flutter App Development</a>
                                </li>
                              </ul>
                            </div>

                            <div id="Paris" class="tabcontent">
                              <div class="sub-link-title">
                              Game & NFT development
                              </div>

                              <ul class="tab-sub-links d-none">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>game-development">Game Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>nft-game-development">NFT Game Development</a>
                                </li>

                              </ul>
                            </div>

                            <div id="Tokyo" class="tabcontent">
                              <div class="sub-link-title">
                                Emerging Technologies
                              </div>

                              <ul class="tab-sub-links d-none">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>augmented-reality">Augmented Reality</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>artificial-intelligence">Artificial Intelligence</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>iot-development">Internet of Things (IOT) Development</a>
                                </li>

                              </ul>
                            </div>
                            <div id="Miami" class="tabcontent">
                              <div class="sub-link-title">
                                Web & Software Development
                              </div>

                              <ul class="tab-sub-links d-none">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>web-development">Web Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>software-development">Software Development</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>progressive-web-apps">Progressive Web Apps</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>enterprise-development">Enterprise App Development</a>
                                </li>
                              </ul>
                            </div>
                            <div id="realState" class="tabcontent">
                              <div class="sub-link-title">
                                Ur Real Estate
                              </div>

                              <ul class="tab-sub-links">
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ur-realtors">Realtors</a>
                                </li>
                                <li class="no-bullets">
                                  <a href="<?= url() ?>ur-mortgage-brokers">Mortgage Brokers</a>
                                </li>
                              </ul>
                            </div>
                          </div>

                        </div>

                      </div>
                    </div>
                  </ul>
                  <div class="w-100 d-none">
                    <div class="container">
                      <div class="row">
                        <div class="col-md-4">
                          <img src="/assets/images/carers-cover.png" width="300" height="300" alt="image-cvier" />
                        </div>
                        <div class="col-md-3"></div>
                        <div class="col-md-5"></div>
                      </div>
                    </div>
                  </div>
                </li>

                <!-- <li class="nav-item">
                  <a class="nav-link nav-btn-text text-capitalize" href="solutions">Solutions</a>
                </li> -->
                
                <!-- <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle nav-btn-text text-capitalize" href="#" id="navbarDropdown"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Real Estate
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="u-realtors">Realtors</a></li>
                    <li><a class="dropdown-item" href="ur-mortgage-brokers">Mortgage Brokers</a></li>

                  </ul>
                </li> -->
    

                <li class="nav-item">
                  <a class="nav-link nav-btn-text text-capitalize" href="portfolio">Portfolio</a>
                </li>

                <!-- <li class="nav-item">
                  <a class="nav-link nav-btn-text text-capitalize" href="/blogs">Blogs</a>
                </li> -->

                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle nav-btn-text text-capitalize" href="#" id="navbarDropdown"
                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Resources
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="https://www.urapptech.com/blogs" target="_blank">Blogs</a></li>
                    <li><a class="dropdown-item" href="https://www.urapptech.com/wedwise" target="_blank">Case Study</a></li>
                  </ul>
                </li>

                <li class="nav-item">
                  <a class="nav-link nav-btn-text text-capitalize" href="contact-us">contact</a>
                </li>

                <li class="nav-item">
                  <div class="nav-phone text-white">
                    <span class="h-black">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none" >
                    <path d="M9.46755 13.9619C8.39264 13.9465 7.45457 13.606 6.57723 13.0736C5.34523 12.3259 4.34157 11.3234 3.42374 10.2275C2.66341 9.32056 1.99255 8.35536 1.52453 7.2602C1.17675 6.44683 0.960955 5.6039 1.00589 4.7128C1.06379 3.56339 1.50266 2.58807 2.37555 1.82207C2.59337 1.63098 2.81429 1.44339 3.03831 1.25931C3.46018 0.914367 3.91403 0.902626 4.28934 1.29008C4.94158 1.96337 5.45899 2.73504 5.74321 3.63829C5.89139 4.10834 5.78369 4.55045 5.41122 4.89337C5.15332 5.12981 4.88044 5.35087 4.60473 5.56666C4.17719 5.90189 4.02982 6.25007 4.20229 6.77032C4.32283 7.14 4.49134 7.49226 4.70352 7.81811C5.31081 8.73229 6.01973 9.56428 6.92136 10.2068C7.1412 10.3631 7.40274 10.4724 7.65943 10.5627C8.0315 10.6943 8.35782 10.5748 8.63677 10.3048C8.84487 10.1023 9.05054 9.89789 9.27079 9.71004C9.8963 9.17723 10.3234 9.11812 11.0323 9.53959C11.7271 9.9458 12.3388 10.4798 12.8352 11.1133C13.1996 11.5821 13.1538 12.0267 12.7137 12.4182C12.2222 12.8562 11.7566 13.3275 11.1348 13.5996C10.6089 13.8307 10.0419 13.9539 9.46755 13.9619Z" fill="white"/>
                    </svg>
                    </span>
                    <a href="tel:+18886684981" class="nav-link nav-btn-text text-capitalize">
                      888-668-4981
                    </a>
                  </div>
                 
                </li>

                <li class="nav-item">
                  <a href="contact-us" class="btn  text-capitalize nav-btn-text quote-btn">get a
                    quote</a>
                </li>
              </ul>

            </div>
          </div>
        </div>
      </nav>


      <nav class="mobile-menu menu--left" role="navigation">
        <div id="myNav" class="overlay">
          <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
          <div class="overlay-content">
            <div class="menu-container d-flex align-items-center justify-content-center">
              <ul id="mainMenu" class="nav flex-column text-center">
                <!-- <li class="nav-item">
                  <a href="our-story" class="nav-link" id="ourStoryLink">Our Story</a>
                </li> -->
                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#services">Services<i class="bi bi-arrow-right"></i></a>
                </li>

                <!-- <li class="nav-item">
                  <a href="#" class="nav-link" id="solutionsLink">Solutions</a>
                </li> -->
                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#products-menu">Products<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <!-- <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#resources">Resources<i class="bi bi-arrow-right"></i></a>
                </li> -->
                <li class="nav-item">
                  <a href="portfolio" class="nav-link" id="portfolioLink">Portfolio</a>
                </li>

                <!-- <li class="nav-item">
                  <a href="/blogs" class="nav-link" >Blogs</a>
                </li> -->

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#resources">Resources<i class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="contact-us" class="nav-link" id="contactLink">Contact</a>
                </li>
              </ul>

              <ul id="services" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#mobileDevelopment">Mobile App Development<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#gameDevelopment">Game Development<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#emerging">Emerging Technologies<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#web">Web & Software<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="#" class="nav-link" data-target="#dm" >Digital Marketing<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="mvp" class="nav-link">Minimum Viable Product</a>
                </li>

                <li class="nav-item">
                  <a href="artificial-intelligence" class="nav-link" data-target="#aiD">Artificial Intelligence<i
                      class="bi bi-arrow-right"></i></a>
                </li>

                <li class="nav-item">
                  <a href="it-staff-augmentation-services" class="nav-link">It Staff Augmentation</a>
                </li>
              </ul>

              <ul id="products-menu" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="ur-laundry" class="nav-link" >Ur laundry</a>
                </li>

                <li class="nav-item">
                  <a href="ur-salon" class="nav-link" >Ur Salon</a>
                </li>

                <li class="nav-item">
                  <a href="ur-fitness" class="nav-link">Ur Fitness</i></a>
                </li>

                <li class="nav-item">
                    <a href="periscope-ai-employee-monitoring" class="d-inline-block">Periscope AI</a>
                </li>

                <li class="nav-item">
                  <div class="nav-link">
                    <a href="ur-real-estate" class="d-inline-block">Ur Real Estate
                      </a>
                    <a href="#"  data-target="#realEstate" class="d-inline-block  ps-0"><i class="bi bi-arrow-right"></i></a>
                  </div>
                </li>
              </ul>

              <ul id="mobileDevelopment" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="mobile-app-development" class="nav-link">Mobile</a>
                </li>

                <li class="nav-item">
                  <a href="ios-app-development" class="nav-link">iOS</a>
                </li>

                <li class="nav-item">
                  <a href="android-app-development" class="nav-link">Android</a>
                </li>

                <li class="nav-item">
                  <a href="hybrid-app-development" class="nav-link">Hybrid</a>
                </li>

                <li class="nav-item">
                  <a href="flutter-app-development" class="nav-link">Flutter</a>
                </li>
              </ul>

              <ul id="gameDevelopment" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="game-and-nft-development" class="nav-link">Game & NFT Development</a>
                </li>

                <li class="nav-item">
                  <a href="mobile-game-development-services" class="nav-link">Game Development</a>
                </li>

                <li class="nav-item">
                  <a href="nft-game-development" class="nav-link">NFT Game Development</a>
                </li>

                <li class="nav-item">
                  <a href="2d-game-development" class="nav-link">2D Game Development</a>
                </li>

                <li class="nav-item">
                  <a href="3d-game-development" class="nav-link">3D Game Development</a>
                </li>
              </ul>

              <ul id="emerging" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="emerging-technology" class="nav-link">Emerging Technology</a>
                </li>

                <li class="nav-item">
                  <a href="augmented-reality" class="nav-link">Augmented Reality</a>
                </li>

                <!-- <li class="nav-item">
                  <a href="artificial-intelligence" class="nav-link">Artificial Intelligence</a>
                </li> -->
                <li class="nav-item">
                  <a href="iot-development" class="nav-link">(IOT) Development</a>
                </li>
              </ul>

              <ul id="web" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="web-and-software-development" class="nav-link">web & software development</a>
                </li>

                <li class="nav-item">
                  <a href="web-development" class="nav-link">Web Development</a>
                </li>

                <li class="nav-item">
                  <a href="software-development" class="nav-link">Software Development</a>
                </li>

                <li class="nav-item">
                  <a href="progressive-web-apps" class="nav-link">PWA</a>
                </li>

                <li class="nav-item">
                  <a href="enterprise-app-development" class="nav-link">Enterprise App Development</a>
                </li>
              </ul>

              <ul id="dm" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="affordable-seo-services-small-business" class="nav-link">SEO</a>
                </li>

                <li class="nav-item">
                  <a href="search-engine-marketing-service" class="nav-link">SEM</a>
                </li>

                <li class="nav-item">
                  <a href="best-social-media-marketing-company" class="nav-link">SMM</a>
                </li>

                <li class="nav-item">
                  <a href="seo-content-writing-services" class="nav-link">Content Writing</a>
                </li>
              </ul>

              <ul id="aiD" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="artificial-intelligence-development-services" class="nav-link">Artificial Intelligence</a>
                </li>

                <li class="nav-item">
                  <a href="ai-chatbot-development" class="nav-link">AI Chatbot Development</a>
                </li>

                <li class="nav-item">
                  <a href="Ai-business-process-automation" class="nav-link">AI Process Automation</a>
                </li>

                <li class="nav-item">
                  <a href="ai-consulting" class="nav-link">AI Consulting</a>
                </li>

                <li class="nav-item">
                  <a href="ai-voice-agents" class="nav-link">AI Voice Agents</a>
                </li>
              </ul>

              <ul id="realEstate" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="ur-realtors" class="nav-link">Realtors</a>
                </li>

                <li class="nav-item">
                  <a href="ur-mortgage-brokers" class="nav-link">Mortgage Brokers</a>
                </li>
              </ul>

              <ul id="resources" class="submenu text-center">
                <li class="nav-item">
                  <a href="#" class="nav-link back-btn"><i class="bi bi-arrow-left"></i>Back</a>
                </li>

                <li class="nav-item">
                  <a href="https://www.urapptech.com/blogs" target="_blank" class="nav-link">Blogs</a>

                </li>
                <li class="nav-item">
                  <a href="https://www.urapptech.com/wedwise" target="_blank" class="nav-link">Case Study</a>
                </li>
              </ul>

            </div>
          </div>
        </div>

        <span style="font-size: 30px; cursor: pointer" onclick="openNav()"><img
          src="/assets/images/icons/ic-hamburger.svg" alt="menu" width="40px" height="40px" />
        </span>

      </nav>
    </header>

  </div>
</section>