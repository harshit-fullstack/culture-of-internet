<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8" />

    <title>Privacy & Policy</title>
    <meta name="description" content=" ">

    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#2e2a8f">

    <link href="images/favicon_coi.png" rel="icon">
        <link rel="canonical" href="https://cultureofinternet.com/privacy-policy" />


    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/plugin.min.css" rel="stylesheet">
    <link href="cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css" rel="stylesheet">
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap"
        rel="stylesheet">

    <link href="css/style.css" rel="stylesheet">
    <link href="css/responsive.css" rel="stylesheet">
    <link href="css/darkmode.css" rel="stylesheet">

    <!-- <meta name="google-site-verification" content="XWIg-VYuuPIIYvUdZ2dxb_V-5eYBG-j4U8qg9kiz5u8" /> -->

    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-8SXNB39SKT"></script> -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        //gtag('config', 'G-8SXNB39SKT');

    </script>

</head>

<body>
    
<?php include_once('includes/header.php');?>


<a href="https://wa.me/918130840080?text=Hi%20there,%20I%20need%20assistance%20with%20your%20services."
      target="_blank" class="whatsapp-button">
      <i class='ri-whatsapp-fill'></i>
   </a>

    <div class="niwaxofcanvas offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample">
        <div class="offcanvas-body">
            <div class="cbtn animation">
                <div class="btnclose"> <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button></div>
            </div>
            <div class="form-block sidebarform">
                <h4>Connect with us</h4>


                <form action="myphp.php" method="post" class="mt-20" novalidate>
                    <div class="row">
                        <div class="col-lg-12">
                            <input placeholder="Enter Full Name*" name="name" required="" class="form-control mb-2"
                                aria-required="true" type="text">
                            <p id="name-error" class="text-error"></p>

                        </div>
                        <div class="col-lg-12">
                            <input placeholder="Enter Email Address*" name="email" class="form-control mb-2" required=""
                                aria-required="true" type="text">
                            <p id="email-error" class="text-error"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
    <!-- CHANGES IN TELEPHONE NO. -->
                            <input placeholder="Enter Phone Number*" name="phone" class="form-control mb-2" required=""
                                aria-required="true" type="tel"   pattern="[0-9]{10}">
                            <p id="phn-error" class="text-error"></p>
                        </div>
                        <div class="col-lg-12">  
                                        <label><input type="radio" name="mode" value="online"><span></span>Online</label>
                                          <label><input type="radio" name="mode" value="classroom"><span></span>Classroom</label>
                                       </div>&nbsp;&nbsp;&nbsp;
                                        <div class="col-lg-12">
                                                <select name="courses" id="options" onchange="toggleOtherInput()" required >
                                                      <option value="">Select a course*</option>
                                                      <option value="Digital Marketing">Digital Marketing</option>
                                                      <option value="Website Designing">Website Designing</option>
                                                      <option value="Graphic Designing">Graphic Designing</option>
                                                      <option value="Full Stack Development">Full Stack Development</option>
                                                      <option value="Data Analysis">Data Analysis</option>
                                                      <option value="Data Science">Data Science</option>
                                                      <option value="Application Development">Application Development</option>
                                                      <option value="Multimedia">Multimedia</option>
                                                      <option value="Others">Others</option>
                                                </select>
                                             <div class="form-group" id="otherInput" style="display: none;">
                                                   <input placeholder="Tell us about your requirements....." type="text" id="coption">     
                                             </div>
                            <p id="service-error" class="text-error"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <input type="text" oncopy='return false' oncut='return false' value="62bd1" id="ran"
                                readonly="readonly" class="captcha mb-2 form-control customize">
                        </div>
                        <div class="col-lg-6">
                            <input type="text" class="form-control mb-2 customize" id="fillcaptcha"
                                placeholder="Enter Captcha" name="fillcaptcha" required autocomplete="off">
                            <p id="fillcaptcha-error" class="text-error " for="fillcaptcha"></p>
                        </div>
                        <div class="col-lg-12">
                            <button type="submit" id="form-submit" onclick="return validation();" name="contact"
                                class="btn lnk btn-main bg-btn">Submit <span class="circle"></span></button>

                        </div>
                    </div>
                </form>
            </div>
            <div class="getintouchblock mt30">
                <h4>Connect with us</h4>

                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/phone-svgrepo-com.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a href="tel:8130840080">8130840080<span>Mon-Fri 9:30am - 7:30pm</span></a>
                    </div>
                </div>
                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/whatsapp.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a
                            href="https://wa.me/8130840080?text=Hello%2C%20I%20have%20a%20question%2C%20can%20you%20help%20me%3F">+91-8130840080
                            <span>Mon-Fri 9:30am - 7:30pm</span></a>
                    </div>
                </div>

                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/mail.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a href="mailto:contactcultureofinternet@gmail.com">contactcultureofinternet@gmail.com</span>
                            <span>Online Support</span></a>
                    </div>
                </div>
                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/map.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a href="https://separateweb.com/cdn-cgi/l/email-protection#0e676068614e796b6c7d677a6b206d6163">Shop
                            no.71,2nd floor, Kingsway Camp, GTB Nagar, New Delhi, Delhi 110009<span>Visit Our
                                Office</span></a>
                    </div>
                </div>
            </div>
            <div class="contact-data mt30">
                <h4>Follow Us On:</h4>
                <div class="social-media-linkz mt10">
                    <a href="https://www.facebook.com/profile.php?id=100091441867518&mibextid=ZbWKwL" target="blank"><i
                            class="fab fa-facebook"></i></a>
                    <a href="https://twitter.com/CultNetInstit" target="blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/cultureof_internet/?igshid=MzRlODBiNWFlZA%3D%3D"
                        target="blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/company/culture-of-internet/" target="blank"><i
                            class="fab fa-linkedin"></i></a>
                    <a href="https://www.youtube.com/channel/UC3NaOy_DAFPLMzNhXQ3PWZA" target="blank"><i
                            class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    <section class="breadcrumb-area banner-1" data-background="images/banner/about-us.png">
        <div class="text-block">
          <div class="container">
            <div class="row">
              <div class="col-lg-12 v-center">
                <div class="bread-inner">
                  <div class="bread-title">
                    <h1 style = "color:white;">Privacy Policy</h1>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <section class="about-agency pad-tb block-1">
        <div class="container">
          <!-- <div class="row">
            <div class="col-lg-6 v-center">
              <div class="about-image">
                <img src="images/about/about-banner.png" alt="about us" class="img-fluid"/>
              </div>
            </div> -->
            <!-- <div class="col-lg-6"> -->
              <div class="common-heading text-l ">
                <!-- <span>Education</span> -->
                <h2 class="privacypolicy">Privacy Policy</h2>
                <p>At Culture of Internet ("COI"), we are dedicated to safeguarding your privacy and ensuring the protection of the personal information you share with us. This policy aims to explain how we collect, use, and disclose your personal information, as well as highlight your rights concerning your personal data.</p>
              </div>
              </div>
            </div>
          </div>
          <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-12">
              <div>
                <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">1. Information Collection and Use: </span></h5>
                    <p>COI collects various information about you, such as your name, email address, postal address, phone number, and payment details ("Personal Information"). We gather this data when you sign up for courses, register for events, subscribe to our newsletter, or interact with our website or services.</p>
                  </div>
                </div>
            <div>
              <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">2. How We Use Personal Information:  </span></h5>
                    <p>We utilize personal information for multiple purposes, including: <br> &nbsp;&nbsp;
                        a. Communicating with clients and students <br>  &nbsp;&nbsp;
                        b. Enhancing coaching services and improving the user experience <br>  &nbsp;&nbsp;
                        c. Complying with legal and regulatory requirements <br> &nbsp;&nbsp;
                        d. Enrollment in Classes and Programs

                    </p>
                    
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">3. Data Retention: </span></h5>
                    <p>Culture Of Internet (COI) retains your Personal Information for as long as necessary to fulfill the purposes for which it was collected or as required by law.</p>
                  </div>
                </div>
           <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">4. Security of Personal Information: </span></h5>
                   <p>COI takes reasonable measures to protect your Personal Information from unauthorized access, theft, or loss. However, it's important to note that no method of electronic transmission or storage is 100% secure, and we cannot guarantee the absolute security of your Personal Information.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">5. Your Rights: </span></h5>
                    <p>You have the right to access, correct, or delete personal information we have collected from you. You also have the right to withdraw consent for us to use your personal information or to object to the processing of your personal information. To exercise these rights, please contact us at <a href = "contactcultureofinternet@gmail.com">contactcultureofinternet@gmail.com.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">6. Changes to this Privacy Policy: </span></h5>
                    <p>Culture of Internet (COI) may update this Privacy Policy periodically. We reserve the right to update or modify this Privacy Policy at any time without notice.
                    </p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">7. Contact Us: </span></h5>
                    <p>If you have any questions, concerns, or complaints regarding this Privacy Policy, please contact us at <a href = "contactcultureofinternet@gmail.com">contactcultureofinternet@gmail.com.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">8. Consent: </span></h5>
                   <p>By using our website, you consent to our Privacy Policy and agree to its Terms and Conditions.</p>
                  </div>
                </div>
            <!-- <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">14. Search Engine Optimization (SEO): </span></h5>
                    <p>Incorporating SEO best practices into the design to improve the website's visibility in search engine results. This includes optimizing meta tags, headings, and site structure.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">15. User Experience (UX) Design: </span></h5>
                    <p>Focusing on the overall user experience, including usability, accessibility, and the emotional response of users to the website.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">16. Testing and Feedback: </span></h5>
                    <p>Conducting usability testing and gathering feedback from users to identify and address any issues with the design.</p>
                  </div>
                </div>
            <div>
                  <div class="timeline-content">
                    <h5><span class="text-radius text-light text-animation bg-b">17. Maintenance and Updates: </span></h5>
                    <p>Planning for ongoing maintenance and updates to keep the website current and secure.</p>
                  </div>
                </div> -->
              </div>
            </div>
          </div>
          </div>
        </section>

        <?php include_once('includes/footer.php');?>

    <script data-cfasync="false" src="cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.html"></script>
    <script src="js/vendor/modernizr-3.5.0.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/plugin.min.js"></script>
    <script src="js/preloader.js"></script>
    <script src="js/dark-mode.js"></script>

    <script src="js/main.js"></script>
    <script src="js/progress-bar.js"></script>
    <script src="js/form.js"></script>
</body>

</html>