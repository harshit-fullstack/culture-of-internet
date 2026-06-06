<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <title>BMW - Roaring on Roads, Ruling the Digital World</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" /> 
    <link href="images/favicon_coi.png" rel="icon" />
    <link href="css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/plugin.min.css" rel="stylesheet" />
    <link href="cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&amp;family=Poppins:wght@300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
    <link href="css/style.css" rel="stylesheet" />
    <link href="css/responsive.css" rel="stylesheet" />
    <link href="css/darkmode.css" rel="stylesheet" />

    <style>
        :root {
            --primary-color: #1e40af;
            --secondary-color: #0c2d99;
            --accent-color: #ffffff;
            --primary-dark: #0a1a3d;
            --text-primary: #000000;
            --text-secondary: #1f2937;
            --bg-light: #ffffff;
            --bg-cream: #f9fafb;
            --bg-lighter: #fefefe;
            --gradient-primary: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            --gradient-secondary: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --shadow-sm: 0 2px 10px rgba(30, 64, 175, 0.15);
            --shadow-md: 0 4px 20px rgba(30, 64, 175, 0.2);
            --shadow-lg: 0 8px 30px rgba(30, 64, 175, 0.25);
            --border-radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.7;
            color: var(--text-primary);
            background: var(--bg-light);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            transition: var(--transition);
            border-bottom: 1px solid rgba(30, 64, 175, 0.1);
        }

        .header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: var(--shadow-sm);
        }

        .nav-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary-color);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            color: var(--text-primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .nav-links a:hover {
            color: var(--primary-color);
        }

        /* Sticky Promo */
        #promoBox {
            position: sticky;
            top: 109px;
            right: 1rem;
            transition: top 0.3s ease;
        }

        .sticky-container {
            position: relative;
            display: flex;
            justify-content: flex-end;
            align-items: flex-start;
        }

        .sticky-promo-wrapper {
            position: relative;
            width: 300px;
            max-width: 90vw;
            margin-left: 1rem;
            flex-shrink: 0;
            height: fit-content;
        }

        .sticky-promo {
            width: 300px;
            max-width: 90vw;
            background: var(--bg-cream);
            border-radius: var(--border-radius);
            padding: 1rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-primary);
            border: 1.5px solid #cbd5e1;
        }

        .sticky-promo h3 {
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text-primary);
            text-align: center;
        }

        .sticky-promo img {
            width: 100%;
            border-radius: var(--border-radius);
            margin-bottom: 1rem;
            border: 1.5px solid #cbd5e1;
        }

        .sticky-promo p {
            font-size: 1rem;
            color: var(--text-primary);
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 600;
        }

        .sticky-promo a.btn-promo {
            display: block;
            background: #1e40af;
            color: var(--accent-color);
            text-align: center;
            padding: 0.85rem 1rem;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: var(--transition);
            border: 1.5px solid #1e40af;
        }

        .sticky-promo a.btn-promo:hover {
            background: #0c2d99;
            border-color: #0c2d99;
        }

        /* Hero Section */
        .hero-section-1 {
            background: var(--bg-light);
            color: var(--text-primary);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
            border-radius: var(--border-radius);
            margin-bottom: 3rem;
            box-shadow: var(--shadow-sm);
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 2.75rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
        }

        .hero-highlight {
            color: #1e40af;
            position: relative;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            color: var(--text-primary);
            max-width: 600px;
        }

        .hero-image {
            border-radius: var(--border-radius);
            overflow: hidden;
            transform: perspective(1000px) rotateY(-5deg);
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .hero-image:hover {
            transform: perspective(1000px) rotateY(0deg) scale(1.03);
        }

        .hero-image img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: var(--border-radius);
            filter: drop-shadow(0 0 5px rgba(30, 64, 175, 0.15));
        }

        .btn-hero {
            background: #1e40af;
            border: none;
            color: var(--accent-color);
            font-weight: 700;
            padding: 1rem 2.25rem;
            border-radius: 14px;
            transition: var(--transition);
            margin: 0.5rem;
            cursor: pointer;
            font-size: 1.1rem;
            box-shadow: var(--shadow-sm);
        }

        .btn-hero:hover {
            background: #0c2d99;
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        /* Main Layout */
        .mai-container {
            padding-top: 2rem;
            width: 100vw;
            max-width: 100vw;
            margin-right: calc(50% - 50vw);
            padding-bottom: 150px;
            min-height: 75vh;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            margin: 0 auto;
            padding: 0px;
        }

        .content-wrapper {
            display: flex;
            gap: 2rem;
            max-width: 100vw;
            width: 100vw;
            margin: 0 auto;
            padding: 0 1rem;
            align-items: flex-start;
        }

        .content-main {
            flex: 1 1 auto;
            max-width: calc(100% - 320px);
        }

        /* Content Sections */
        .content-section {
            margin-bottom: 3rem;
            position: relative;
            color: var(--text-primary);
        }

        .content-section p {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            color: var(--text-primary);
            line-height: 1.6;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            margin-top: 2rem;
            text-align: center;
            position: relative;
            color: var(--text-primary);
        }

        .section-subtitle {
            text-align: center;
            color: var(--text-secondary);
            font-size: 1rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 600;
        }

        /* Stats Cards */
        .stat-card {
            background: var(--bg-lighter);
            border-radius: var(--border-radius);
            text-align: center;
            transition: var(--transition);
            border: 1.5px solid #e2e8f0;
            position: relative;
            overflow: hidden;
            color: var(--text-primary);
            padding: 2rem 1.5rem;
        }

        .stat-card:hover {
            transform: translateY(-9px);
            border-color: #1e40af;
            box-shadow: var(--shadow-md);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--accent-color);
            font-size: 1.7rem;
            background: #1e40af;
            box-shadow: var(--shadow-sm);
        }

        .stat-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e40af;
            margin-bottom: 0.5rem;
        }

        /* Strategy Cards */
        .strategy-card {
            margin-bottom: 4rem;
        }

        .strategy-header {
            display: flex;
            align-items: center;
            margin-bottom: 2rem;
        }

        .strategy-icon {
            width: 60px;
            height: 60px;
            background: #1e40af;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            color: var(--accent-color);
            font-size: 1.7rem;
            box-shadow: var(--shadow-sm);
        }

        .strategy-title {
            font-size: 1.85rem;
            font-weight: 700;
            margin: 0;
            color: var(--text-primary);
        }

        .strategy-list {
            list-style: none;
            padding: 0;
            color: var(--text-primary);
            font-weight: 400;
        }

        .strategy-list li {
            display: flex;
            align-items: flex-start;
            padding: 0.85rem;
        }

        .strategy-list li i {
            color: #1e40af;
            margin-right: 1.25rem;
            margin-top: 0.3rem;
            flex-shrink: 0;
            font-size: 1rem;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #1e40af;
            transform: translateX(-50%);
            box-shadow: 0 0 10px rgba(30, 64, 175, 0.3);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 3rem;
            width: 50%;
            transition: all 0.4s ease;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
            padding-right: 2rem;
        }

        .timeline-item:nth-child(even) {
            left: 50%;
            padding-left: 2rem;
        }

        .timeline-content {
            background: var(--bg-cream);
            padding: 1rem;
            border-radius: var(--border-radius);
            position: relative;
            color: var(--text-primary);
            border: 1.5px solid #cbd5e1;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .timeline-year {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: #1e40af;
            color: var(--accent-color);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            z-index: 10;
            box-shadow: var(--shadow-sm);
        }

        .timeline-item:nth-child(odd) .timeline-year {
            right: -95px;
            left: auto;
            box-shadow: 0 0 15px rgba(30, 64, 175, 0.4);
        }

        .timeline-item:nth-child(even) .timeline-year {
            left: -35px;
            box-shadow: 0 0 15px rgba(30, 64, 175, 0.4);
        }

        /* Author Section */
        .author-section {
            background: var(--bg-cream);
            border-radius: var(--border-radius);
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1.5px solid #e2e8f0;
            color: var(--text-primary);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .author-info {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-right: 1rem;
            object-fit: cover;
            border: 3px solid #1e40af;
            box-shadow: var(--shadow-sm);
        }

        .audio-player {
            background: var(--bg-lighter);
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            border: 1.5px solid #e2e8f0;
            color: var(--text-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .audio-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            background: #1e40af;
            color: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 1.3rem;
            box-shadow: var(--shadow-sm);
        }

        .audio-btn:hover {
            transform: scale(1.15);
            box-shadow: var(--shadow-md);
        }

        /* Digital Marketing Table */
        .digital-table {
            background: var(--bg-lighter);
            border-radius: var(--border-radius);
            overflow: hidden;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin: 2rem 0;
        }

        .digital-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .digital-table th {
            background: #1e40af;
            color: var(--accent-color);
            padding: 1rem;
            font-weight: 700;
            text-align: left;
        }

        .digital-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            color: var(--text-primary);
        }

        .digital-table tr:hover {
            background: rgba(30, 64, 175, 0.05);
        }

        /* Custom List Styles */
        .custom-list {
            list-style: none;
            padding: 0;
            color: var(--text-primary);
            font-weight: 600;
        }

        .custom-list li {
            display: flex;
            align-items: flex-start;
            padding: 0.85rem;
        }

        .custom-list li i {
            color: #1e40af;
            margin-right: 1.25rem;
            margin-top: 0.3rem;
            flex-shrink: 0;
            font-size: 1.2rem;
        }

        /* Explore Course Section */
        .explore-course-section {
            background: var(--bg-light);
            color: var(--text-primary);
            text-align: center;
            position: relative;
            overflow: hidden;
            padding: 4rem 1rem;
            border-radius: var(--border-radius);
            margin-top: 3rem;
            box-shadow: var(--shadow-sm);
            border: 1.5px solid #e2e8f0;
        }

        .explore-course-content {
            position: relative;
            z-index: 2;
            margin: 0 auto;
            max-width: 100%;
        }

        .explore-course-section h2 {
            color: var(--text-primary);
            font-size: 2.75rem;
            margin-bottom: 1rem;
            font-weight: 800;
        }

        .explore-course-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            margin-left: auto;
            margin-right: auto;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .course-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            margin-left: auto;
            margin-right: auto;
        }

        .course-item {
            background: #f3f4f6;
            border-radius: 12px;
            padding: 1rem;
            width: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease;
            color: var(--text-primary);
            text-decoration: none;
            border: 1.5px solid #d1d5db;
        }

        .course-item:hover {
            background: #e0e7ff;
            border-color: #1e40af;
            transform: translateY(-3px);
        }

        .course-item img {
            width: 100%;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }

        .course-item:hover img {
            transform: scale(1.07);
        }

        .course-item span {
            color: var(--text-primary);
            text-align: center;
            font-size: 1.1rem;
        }

        /* WhatsApp Button */
        .whatsapp-button {
            position: fixed;
            bottom: 4.5rem;
            right: 1rem;
            z-index: 1100;
            background: #1e40af;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 10px #1e40af;
            text-decoration: none;
        }

        .whatsapp-button i {
            color: var(--accent-color);
            font-size: 1.8rem;
        }

        /* Loading Animation */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .content-wrapper {
                flex-direction: column;
            }

            .sticky-promo-wrapper {
                position: relative;
                width: 100%;
                max-width: 100%;
                margin: 2rem auto 0 auto;
            }

            .sticky-promo {
                position: relative !important;
                top: auto !important;
                right: auto !important;
                width: 100% !important;
                max-width: 100% !important;
                margin-left: 0 !important;
            }

            .content-main {
                max-width: 100%;
            }

            .nav-links {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .content-section {
                padding: 2rem 1.5rem;
            }

            .section-title {
                font-size: 2.25rem;
            }

            .strategy-header {
                flex-direction: column;
                text-align: center;
            }

            .strategy-icon {
                margin-right: 0;
                margin-bottom: 1rem;
            }

            .timeline::before {
                left: 20px;
            }

            .timeline-item {
                width: 100%;
                left: 0 !important;
                padding-left: 3rem !important;
                padding-right: 0 !important;
            }

            .timeline-year {
                left: 19px !important;
            }

            .digital-table {
                overflow-x: auto;
            }
        }

        @media (max-width: 576px) {
            .hero-section-1 {
                padding: 100px 0 60px;
            }

            .hero-title {
                font-size: 2rem;
            }

            .content-section {
                padding: 1.5rem 1rem;
            }

            .course-item {
                width: 45%;
            }
        }
    </style>
</head>

<body>
   

    <!-- Header -->
    <?php include_once('includes/header.php'); ?>

    <!--Start sidebar -->
    <div class="niwaxofcanvas offcanvas offcanvas-end" tabindex="-1" id="offcanvasExample">
        <div class="offcanvas-body">
            <div class="cbtn animation">
                <div class="btnclose"> <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button></div>
            </div>
            <div class="form-block sidebarform">
                <h4>Contact Us</h4>

                <form method="post" id="form" class="mt-20">
                    <div id="res" style="color:gold;font-size:16px; margin-bottom:1%;"></div>
                    <div class="row">
                        <div class="col-lg-12">
                            <input placeholder="Enter Full Name*" name="name" required class="form-control mb-2" type="text">

                        </div>
                        <div class="col-lg-12">
                            <input placeholder="Enter Email Address*" name="email" required class="form-control mb-2" type="email">

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <!-- CHANGES IN TELEPHONE NO. -->
                            <input placeholder="Enter Phone Number*" name="phone" required class="form-control mb-2" type="tel" pattern="[0-9]{10}">

                        </div>

                        <div class="col-lg-12">
                            <label><input type="radio" name="mode" value="online"><span></span>Online</label>
                            <label><input type="radio" name="mode" value="classroom"><span></span>Classroom</label>
                        </div>

                        <div class="col-lg-12" style="margin-top: 2%;">
                            <select name="courses">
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


                        </div>
                        <div class="col-lg-12">
                            <button name="btn" class="btn lnk btn-main bg-btn form-control mb-2">Submit <span
                                    class="circle"></span></button>
                        </div>
                    </div>
                </form>

            </div>
            <div class="getintouchblock mt30">
                <h4>Contact us</h4>

                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/whatsapp.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a
                            href="https://wa.me/8130840080?text=Hello%2C%20I%20have%20a%20question%2C%20can%20you%20help%20me%3F">+91-81308-40080<span>Mon-Fri
                                9:30am - 7:30pm</span></a>
                    </div>
                </div>
                <div class="media mt15">
                    <div class="icondive"><img src="images/icons/phone-svgrepo-com.svg" alt="icon"></div>
                    <div class="media-body getintouchinfo">
                        <a href="tel:8130840080">8130840080</a>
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
    <!--end sidebar -->

    <a class="whatsapp-button" href="https://wa.me/918130840080?text=Hi%20there,%20I%20need%20assistance%20with%20your%20services." target="_blank" aria-label="Contact via WhatsApp" style="position: fixed; bottom: 4.5rem; right: 1rem; z-index: 1100; background: #1e40af; border-radius: 50%; width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 10px #1e40af;">
        <i class="ri-whatsapp-fill" style="color: var(--accent-color); font-size: 1.8rem;"></i>
    </a>

    <!-- Sticky container wrapping hero and main content with sticky promo on right -->
    <div style="max-width: 100%; margin: 0 auto;">
        <div class="sticky-container">
            <div style="flex: 1 1 0; min-width: 0;">
                <!-- Hero Section -->
                <section class="hero-section-1" id="top" aria-label="Hero Section">
                    <div class="container" style="max-width: 100% !important;">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content fade-in">
                                    <h1 class="hero-title">
                                        Lamborghini <br>
                                        <span class="hero-highlight">From Farmer's Wheels to Billionaire Dreams</span>
                                    </h1>
                                    <p class="hero-subtitle">
                                        A comprehensive analysis of how the iconic Italian supercar brand Lamborghini evolved its marketing strategy to ignite passion, command attention, and dominate the luxury automotive market worldwide.
                                    </p>
                                    <div class="hero-buttons">
                                        <button class="btn btn-hero" type="button">Explore Strategy</button>
                                        <button class="btn btn-hero" type="button">View Timeline</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image fade-in">
                                  <img alt="Lamborghini showroom with supercars displayed in a sleek, modern environment" src="https://cdn4.iguzzini.com/getmedia/d00f433d-4cd0-4464-a641-0f0cb72c775d/Lamborghini_01?height=1000&width=1500" />


                                </div>
                            </div>
                        </div>
                    </div>
                </section>

    <!-- Main Container -->
    <div style="max-width: 100%; margin: 0 auto;">
        <div class="sticky-container">
            <div style="flex: 1 1 0; min-width: 0;">
                <!-- Hero Section -->
                <section class="hero-section-1" id="top" aria-label="Hero Section">
                    <div class="container" style="max-width: 100% !important;">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content fade-in">
                                    <h1 class="hero-title">
                                        BMW <br>
                                        <span class="hero-highlight">Roaring on Roads, Ruling the Digital World</span>
                                    </h1>
                                    <p class="hero-subtitle">
                                        You don't just drive a BMW — you feel it. Discover how BMW transformed from aircraft engines to becoming the ultimate driving machine and digital marketing powerhouse.
                                    </p>
                                    <div class="hero-buttons">
                                        <button class="btn btn-hero" type="button" onclick="document.getElementById('digital').scrollIntoView({behavior: 'smooth'})">Digital Strategy</button>
                                        <button class="btn btn-hero" type="button" onclick="document.getElementById('history').scrollIntoView({behavior: 'smooth'})">View Timeline</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image fade-in">
                                    <img alt="BMW luxury car in modern showroom with sleek lighting and premium design" src="https://images.pexels.com/photos/170811/pexels-photo-170811.jpeg?auto=compress&cs=tinysrgb&w=1500&h=1000&fit=crop" />
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Main Content -->
                <div class="mai-container">
                    <div class="content-wrapper">
                        <!-- Main Content Area -->
                        <main class="content-main">
                            <!-- Overview Section -->
                            <section class="content-section fade-in" id="overview" aria-label="Company Overview">
                                <h2 class="section-title">BMW: From Sky to Road</h2>
                                <p class="section-subtitle">Understanding how BMW evolved from aircraft engines to becoming the ultimate driving machine.</p>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div>
                                            <h4>
                                                <i class="fas fa-plane" style="color: #1e40af;"></i>
                                                Where It All Started
                                            </h4>
                                            <p>
                                                Back in <b>1916</b>, in the middle of a world at war, a company was born in Munich. Its name? <b>Bayerische Motoren Werke</b> — or, as we know it now, BMW. They weren't building cars back then — they were building aircraft engines. Powerful ones. Engines that soared.
                                            </p>
                                            <p>
                                                But when World War I ended, so did the company's right to make airplane engines. Just like that, BMW had to figure out a new identity. So they pivoted — first to motorcycles in the early 1920s, and then to cars by the end of that decade. That first car? The humble <b>BMW 3/15</b>. Far from the luxury rides we see today, but a beginning nonetheless.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div>
                                            <h4>
                                                <i class="fas fa-crown" style="color: #1e40af;"></i>
                                                Where They Stand Today
                                            </h4>
                                            <p>
                                                Fast-forward more than 100 years and BMW is no longer figuring itself out. It's one of the biggest names in luxury cars on the planet. From the smooth, stylish 3 Series to the high-performance M models, BMW has created a name that stands for quality, power, and performance.
                                            </p>
                                            <p>
                                                They've also expanded their world — owning Mini, Rolls-Royce, and building motorcycles through BMW Motorrad. Whether it's a city car, a sports coupe, an electric SUV, or a beast on two wheels, BMW has its hand in just about everything that moves.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="author-section">
                                    <div class="author-info">
                                        <img
                                            alt="Portrait of automotive industry expert and digital marketing strategist"
                                            class="author-avatar"
                                            src="https://images.pexels.com/photos/3184339/pexels-photo-3184339.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&fit=crop" />
                                        <div>
                                            <h5 style="margin-bottom: 0.25rem;">Dr. Marcus Weber</h5>
                                            <p style="color: var(--text-secondary); margin: 0;">Automotive Industry Expert &amp; Digital Marketing Strategist</p>
                                        </div>
                                    </div>
                                    <div class="audio-player" role="region" aria-label="Audio player for BMW's Digital Evolution">
                                        <button class="audio-btn" aria-pressed="false" aria-label="Play audio">
                                            <i class="fas fa-play"></i>
                                        </button>
                                        <div>
                                            <strong>Listen: BMW's Digital Evolution</strong>
                                            <p style="margin: 0; color: var(--text-secondary);">6:12 • Expert insights on BMW's digital transformation</p>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- Performance Metrics -->
                            <section class="content-section fade-in" id="performance" aria-label="Market Performance Metrics">
                                <h2 class="section-title">Why People Love BMW</h2>
                                <p class="section-subtitle">What sets BMW apart isn't just the badge. It's the feeling.</p>
                                
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <div class="stat-card">
                                            <div class="stat-icon"><i class="fas fa-car"></i></div>
                                            <div class="stat-number">100+ Years</div>
                                            <h5>Legacy</h5>
                                            <p>Over a century of automotive excellence</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-4">
                                        <div class="stat-card">
                                            <div class="stat-icon"><i class="fas fa-globe"></i></div>
                                            <div class="stat-number">30+</div>
                                            <h5>Production Plants</h5>
                                            <p>Worldwide manufacturing network</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-4">
                                        <div class="stat-card">
                                            <div class="stat-icon"><i class="fas fa-bolt"></i></div>
                                            <div class="stat-number">Ultimate</div>
                                            <h5>Driving Machine</h5>
                                            <p>The tagline that defines excellence</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 mb-4">
                                        <div class="stat-card">
                                            <div class="stat-icon"><i class="fas fa-award"></i></div>
                                            <div class="stat-number">Premium</div>
                                            <h5>Brand Status</h5>
                                            <p>Top luxury automotive brand globally</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <h4 style="color: #1e40af; margin: 2rem 0 1rem 0;">The BMW Experience:</h4>
                                        <ul class="custom-list">
                                            <li>
                                                <i class="fas fa-steering-wheel"></i>
                                                <div>
                                                    <strong>"The Ultimate Driving Machine"</strong> - It's not just a slogan. BMW puts driver experience first. Everything is tuned for balance, response, and connection.
                                                </div>
                                            </li>
                                            <li>
                                                <i class="fas fa-heart"></i>
                                                <div>
                                                    <strong>The Feeling</strong> - The moment you sit behind the wheel, you know it's not like other cars. There's a certain sharpness in the handling, a control that makes even a basic drive feel special.
                                                </div>
                                            </li>
                                            <li>
                                                <i class="fas fa-road"></i>
                                                <div>
                                                    <strong>Built to Last</strong> - Some brands go for plush comfort, others for flashy tech. BMW? It gives you the thrill while maintaining legendary reliability.
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </section>

                            <!-- Historical Journey -->
                            <section class="content-section fade-in" id="history" aria-label="Historical Journey">
                                <h2 class="section-title">100 Years and Still Going</h2>
                                <p class="section-subtitle">A lot of companies don't make it past their first few decades. BMW's survived two world wars, multiple economic crises, oil shortages, and global competition.</p>
                                
                                <div class="timeline" aria-label="Timeline of BMW's evolution">
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>Aircraft Engines</h4>
                                            <p>Founded as Bayerische Motoren Werke, BMW started by building powerful aircraft engines during World War I.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1916">1916</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>First Motorcycle</h4>
                                            <p>After the war ended aircraft production, BMW pivoted to motorcycles with the R 32, establishing their two-wheel legacy.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1923">1923</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>First Car - BMW 3/15</h4>
                                            <p>BMW entered the automotive world with the 3/15, a modest beginning that would lead to automotive greatness.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1928">1928</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>Post-War Recovery</h4>
                                            <p>After WWII, BMW rebuilt and focused on creating vehicles that emphasized driving pleasure and performance.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1945">1945</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>3 Series Launch</h4>
                                            <p>The iconic 3 Series debuted, becoming BMW's best-selling model and defining the sports sedan category.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1975">1975</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>M Division Born</h4>
                                            <p>BMW M GmbH was established, creating high-performance versions that became legends on road and track.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="1972">1972</div>
                                    </div>
                                    <div class="timeline-item">
                                        <div class="timeline-content">
                                            <h4>Digital Age & Electric Future</h4>
                                            <p>BMW embraced digital marketing and electric vehicles with the i-series, leading the luxury EV revolution.</p>
                                        </div>
                                        <div class="timeline-year" aria-label="2010">2010</div>
                                    </div>
                                </div>
                            </section>

                            <!-- Digital Marketing Strategy -->
                            <section class="content-section fade-in" id="digital" aria-label="Digital Marketing Strategy">
                                <h2 class="section-title">BMW's Smooth Ride Through Digital Marketing</h2>
                                <p class="section-subtitle">BMW is not just some fancy four-wheeler. It's a dream for a lot of us. But the real thing? BMW is not just building cars, they're building connections — and most of it is happening online.</p>

                                <div class="strategy-card">
                                    <div class="strategy-header">
                                        <div class="strategy-icon"><i class="fab fa-instagram"></i></div>
                                        <h3 class="strategy-title">Instagram – Their Playground</h3>
                                    </div>
                                    <ul class="strategy-list">
                                        <li>
                                            <i class="fas fa-camera"></i>
                                            <div>
                                                <strong>Clean, Bold Photos:</strong> Full of stunning visuals. Reels that make you stop scrolling. Cars cruising on mountains, in cities, even slow-mo shots that just feel cinematic.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-heart"></i>
                                            <div>
                                                <strong>Premium Vibes:</strong> No shouting, no cheap tricks — just pure, premium vibes that resonate with their target audience.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-chart-line"></i>
                                            <div>
                                                <strong>Results:</strong> In 2024, they got 18% more love on social media — likes, comments, saves, everything.
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="strategy-card">
                                    <div class="strategy-header">
                                        <div class="strategy-icon"><i class="fab fa-youtube"></i></div>
                                        <h3 class="strategy-title">YouTubers = Trust Builders</h3>
                                    </div>
                                    <ul class="strategy-list">
                                        <li>
                                            <i class="fas fa-users"></i>
                                            <div>
                                                <strong>Real People, Real Reviews:</strong> They don't throw ads at your face. Instead, they let real people — YouTubers, car lovers — take the car out, drive it, review it their way.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-handshake"></i>
                                            <div>
                                                <strong>Authentic Trust:</strong> Feels real, sounds real, looks real. And that's what people trust now.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-car"></i>
                                            <div>
                                                <strong>Test Drive Impact:</strong> Result? Test drive bookings went up 22%.
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="strategy-card">
                                    <div class="strategy-header">
                                        <div class="strategy-icon"><i class="fab fa-google"></i></div>
                                        <h3 class="strategy-title">Google Loves BMW Too</h3>
                                    </div>
                                    <ul class="strategy-list">
                                        <li>
                                            <i class="fas fa-search"></i>
                                            <div>
                                                <strong>SEO Excellence:</strong> Search anything like "best luxury sedan" or "BMW vs Audi" — chances are, BMW is right there on top.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-blog"></i>
                                            <div>
                                                <strong>Content Strategy:</strong> Proper blogs, FAQs, smart keywords — all done right.
                                            </div>
                                        </li>
                                        <li>
                                            <i class="fas fa-chart-bar"></i>
                                            <div>
                                                <strong>Organic Growth:</strong> That gave them 30% more visitors to their website, without even spending on ads.
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Digital Marketing Results Table -->
                                <div class="digital-table">
                                    <h4 style="padding: 1rem; margin: 0; background: #f8fafc; color: #1e40af;">BMW's Digital Game – At a Glance</h4>
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>What BMW Did</th>
                                                <th>Where It Happened</th>
                                                <th>What It Achieved (2024)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Posted classy content</td>
                                                <td>Instagram, Facebook</td>
                                                <td>+18% engagement</td>
                                            </tr>
                                            <tr>
                                                <td>Partnered with creators</td>
                                                <td>YouTube, Blogs</td>
                                                <td>+22% test drives</td>
                                            </tr>
                                            <tr>
                                                <td>SEO game on point</td>
                                                <td>Google, Blog posts</td>
                                                <td>+30% organic traffic</td>
                                            </tr>
                                            <tr>
                                                <td>Smart ad targeting</td>
                                                <td>Google, Meta</td>
                                                <td>25% ROI on ads</td>
                                            </tr>
                                            <tr>
                                                <td>Clean video content</td>
                                                <td>BMW YouTube Channel</td>
                                                <td>12M+ views</td>
                                            </tr>
                                            <tr>
                                                <td>Email updates</td>
                                                <td>Direct mailers</td>
                                                <td>19% open rate</td>
                                            </tr>
                                            <tr>
                                                <td>Virtual experience</td>
                                                <td>BMW website, app</td>
                                                <td>+17% interest in buying</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </section>

                            <!-- Key Insights -->
                            <section class="content-section fade-in" id="insights" aria-label="Strategic Insights">
                                <h2 class="section-title">Challenges? Oh, Plenty.</h2>
                                <p class="section-subtitle">It hasn't been smooth roads all the way. But BMW didn't panic.</p>

                                <h4 style="color: #1e40af; margin: 2rem 0 1rem 0;">Major Challenges & Smart Solutions:</h4>
                                <ul class="custom-list">
                                    <li>
                                        <i class="fas fa-bolt"></i>
                                        <div>
                                            <strong style="color:red;">Challenge:</strong> EV competition heating up, especially from Tesla<br>
                                            <strong style="color: blue;">Solution:</strong> Doubled down on research, ramped up EV development with i-series, and pledged to go fully electric in coming decades.
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-microchip"></i>
                                        <div>
                                            <strong style="color:red;">Challenge:</strong> Chip shortage and supply chain issues hit production hard<br>
                                            <strong style="color: blue;">Solution:</strong> Diversified suppliers, invested in local production, and built stronger partnerships with tech companies.
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-leaf"></i>
                                        <div>
                                            <strong style="color:red;">Challenge:</strong> New emission rules and sustainability demands<br>
                                            <strong style="color: blue;">Solution:</strong> Invested in cleaner tech, better batteries, and smarter factories while maintaining performance standards.
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-users-cog"></i>
                                        <div>
                                            <strong style="color:red;">Challenge:</strong> Changing consumer preferences and digital expectations<br>
                                            <strong style="color: blue;">Solution:</strong> Enhanced digital experience, virtual showrooms, and personalized customer journeys.
                                        </div>
                                    </li>
                                </ul>

                                <h2 class="section-title mt-5">How They Got Big (And Stayed That Way)</h2>
                                <p class="section-subtitle">BMW didn't become a giant overnight. It built its empire step by step:</p>

                                <ul class="custom-list">
                                    <li>
                                        <i class="fas fa-cogs"></i>
                                        <div>
                                            <strong>Starting with solid engineering</strong> - From aircraft engines to precision automotive engineering
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-palette"></i>
                                        <div>
                                            <strong>Investing in design and performance</strong> - Creating vehicles that are both beautiful and thrilling to drive
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-expand-arrows-alt"></i>
                                        <div>
                                            <strong>Expanding slowly, but smartly</strong> - With Mini, Rolls-Royce, and Motorrad acquisitions
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-heart"></i>
                                        <div>
                                            <strong>Building a loyal fanbase</strong> - That loves what the brand stands for
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-road"></i>
                                        <div>
                                            <strong>Staying true to their promise</strong> - Driving pleasure above all else
                                        </div>
                                    </li>
                                </ul>

                                <h2 class="section-title mt-5">In the End – BMW Just Gets It</h2>
                                <ul class="custom-list">
                                    <li>
                                        <i class="fas fa-heart-pulse"></i>
                                        <div>
                                            BMW isn't just selling cars. They're selling a feeling — the thrill of driving, the joy of seeing your dream in your garage, the connection you feel when you touch that steering wheel.
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-wifi"></i>
                                        <div>
                                            And the best part? They know where people are — online. And they're showing up there, smartly, stylishly, without trying too hard.
                                        </div>
                                    </li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <div>
                                            That's why BMW still feels fresh, relevant, and honestly... a whole damn vibe.
                                        </div>
                                    </li>
                                </ul>
                            </section>

                            <!-- Explore Course Section -->
                            <section aria-label="Explore BMW Digital Marketing Strategy Course" class="explore-course-section fade-in">
                                <div class="explore-course-content">
                                    <h2>Master Digital Marketing Like BMW</h2>
                                    <p>Learn from BMW's digital marketing success story. Join our comprehensive courses to master the strategies that made BMW rule the digital world.</p>
                                    <div aria-label="List of available courses" class="course-list">
                                        <a class="course-item" href="#" title="Digital Marketing" aria-label="Digital Marketing Course">
                                            <img alt="Digital Marketing Course" src="https://images.pexels.com/photos/265087/pexels-photo-265087.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>Digital Marketing</span>
                                        </a>
                                        <a class="course-item" href="#" title="Social Media Marketing" aria-label="Social Media Marketing Course">
                                            <img alt="Social Media Marketing Course" src="https://images.pexels.com/photos/267389/pexels-photo-267389.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>Social Media Marketing</span>
                                        </a>
                                        <a class="course-item" href="#" title="Content Strategy" aria-label="Content Strategy Course">
                                            <img alt="Content Strategy Course" src="https://images.pexels.com/photos/196644/pexels-photo-196644.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>Content Strategy</span>
                                        </a>
                                        <a class="course-item" href="#" title="SEO Mastery" aria-label="SEO Mastery Course">
                                            <img alt="SEO Mastery Course" src="https://images.pexels.com/photos/270348/pexels-photo-270348.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>SEO Mastery</span>
                                        </a>
                                        <a class="course-item" href="#" title="Video Marketing" aria-label="Video Marketing Course">
                                            <img alt="Video Marketing Course" src="https://images.pexels.com/photos/3153198/pexels-photo-3153198.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>Video Marketing</span>
                                        </a>
                                        <a class="course-item" href="#" title="Brand Strategy" aria-label="Brand Strategy Course">
                                            <img alt="Brand Strategy Course" src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=160&h=100&fit=crop" />
                                            <span>Brand Strategy</span>
                                        </a>
                                    </div>
                                </div>
                            </section>
                        </main>
                    </div>
                </div>
            </div>

            <!-- Sticky Promo -->
            <aside id="promoBox" class="sticky-promo-wrapper sticky d-none d-lg-block" aria-label="Promotional Section" role="complementary">
                <div class="sticky-promo">
                    <h3>BMW Digital Mastery</h3>
                    <img alt="BMW digital marketing course promotional banner with modern design" src="https://images.pexels.com/photos/3184338/pexels-photo-3184338.jpeg?auto=compress&cs=tinysrgb&w=300&h=200&fit=crop" />
                    <p>Learn BMW's digital strategies that drove 30% more traffic and 22% more test drives!</p>
                    <a aria-label="Learn More About BMW Digital Strategy Course" class="btn-promo" href="#">Learn More</a>
                </div>
            </aside>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Smooth scrolling and animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px',
        };

        const fadeObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.content-section, .stat-card, .strategy-card, .timeline-item')
            .forEach((el) => fadeObserver.observe(el));

        // Timeline animation
        const timelineItems = document.querySelectorAll('.timeline-item');
        const timelineObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.3 });

        timelineItems.forEach((item) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'all 0.6s ease-in-out';
            timelineObserver.observe(item);
        });

        // Header scroll effects
        let lastScrollTop = 0;
        const header = document.getElementById("mainHeader");

        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            
            if (header) {
                if (scrollY > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }
            
            lastScrollTop = scrollY;
        });

        // Audio player functionality
        const audioBtn = document.querySelector('.audio-btn');
        if (audioBtn) {
            audioBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                const isPlaying = this.getAttribute('aria-pressed') === 'true';
                
                if (isPlaying) {
                    icon.classList.remove('fa-pause');
                    icon.classList.add('fa-play');
                    this.setAttribute('aria-pressed', 'false');
                    this.setAttribute('aria-label', 'Play audio');
                } else {
                    icon.classList.remove('fa-play');
                    icon.classList.add('fa-pause');
                    this.setAttribute('aria-pressed', 'true');
                    this.setAttribute('aria-label', 'Pause audio');
                }
            });
        }
    </script>
</body>
</html>