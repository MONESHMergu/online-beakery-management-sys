<?php
// Start the session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
require_once 'db_connect.php';

// Get user information
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM sw_users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SweetWhisk - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Nunito:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-pink: #ffd6e0;
            --primary-gold: #ffe082;
            --primary-cream: #fff8f0;
            --primary-white: #fff;
            --highlight-gold: #ffd54f;
            --text-dark: #4e2a3a;
            --text-light: #fff;
            --border-radius: 22px;
            --shadow: 0 8px 32px rgba(255, 182, 193, 0.13);
        }
        body {
            font-family: 'Nunito', 'Quicksand', 'Poppins', sans-serif;
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            color: var(--text-dark);
            margin: 0;
            min-height: 100vh;
        }
        h1, h2, h3, h4, .cake-card h4, .features h3, .testimonials-title, .how-it-works h2, .why-choose-us h2, .contact-us h2 {
            font-family: 'Lobster', cursive;
            font-weight: 400;
        }
        .section-title {
            font-family: 'Lobster', cursive;
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 2.5rem;
            color: var(--text-dark);
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, var(--highlight-gold), var(--primary-pink));
            border-radius: 3px;
            margin: 0.8rem auto 0 auto;
        }
        .cake-showcase {
            max-width: 1200px;
            margin: 6rem auto 2rem auto;
            padding: 0 1rem;
        }
        .cake-card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }
        .cake-card {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2rem 1.2rem 2.5rem 1.2rem;
            text-align: center;
            transition: box-shadow 0.3s, transform 0.3s;
            position: relative;
        }
        .cake-card:hover {
            box-shadow: 0 12px 36px var(--primary-pink);
            transform: translateY(-8px) scale(1.04);
        }
        .cake-card img {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            margin-bottom: 1.1rem;
            border: 5px solid var(--primary-pink);
            background: var(--primary-cream);
            box-shadow: 0 2px 12px var(--primary-pink);
        }
        .cake-card h4 {
            font-family: 'Lobster', cursive;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #c2185b;
            position: relative;
        }
        .cake-card .price {
            color: #b28704;
            background: #fffde7;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            display: inline-block;
            border-radius: 12px;
            padding: 0.2rem 0.8rem;
            box-shadow: 0 2px 8px #ffe08255;
        }
        .cake-card .badge {
            position: absolute;
            top: 1.2rem;
            right: 1.2rem;
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 12px;
            padding: 0.3rem 0.9rem;
            box-shadow: 0 2px 8px #ffd54f33;
            letter-spacing: 0.5px;
        }
        .cake-card .desc {
            font-family: 'Nunito', sans-serif;
            color: #6d4c41;
            font-size: 1rem;
            margin-bottom: 0.5rem;
        }
        .features {
            margin: 6rem auto 2rem auto;
            max-width: 1100px;
            padding: 0 1rem;
        }
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 2.5rem;
        }
        .feature-card {
            background: var(--primary-pink);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.2rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease-in-out;
            position: relative;
            border: 2px solid transparent;
        }
        .feature-card:hover {
            background: var(--primary-cream);
            box-shadow: 0 12px 45px rgba(226, 75, 123, 0.2);
            transform: translateY(-10px);
            border-color: var(--primary-pink);
        }
        .feature-card:hover h3 {
            color: #c2185b;
        }
        .feature-card:hover p {
            color: var(--text-dark);
        }
        .feature-card:hover .icon {
            color: #c2185b;
            background: #fff;
            box-shadow: 0 4px 15px rgba(255, 182, 193, 0.4);
        }
        .feature-card .icon {
            font-size: 2.7rem;
            margin-bottom: 1rem;
            color: #fff;
            background: linear-gradient(135deg, var(--primary-gold), var(--primary-pink));
            border-radius: 50%;
            padding: 0.7rem;
            box-shadow: 0 2px 8px var(--primary-pink);
            display: inline-block;
        }
        .feature-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            font-weight: 700;
            letter-spacing: 0.5px;
            position: relative;
        }
        .feature-card h3::after {
            content: '';
            display: block;
            width: 32px;
            height: 4px;
            background: var(--highlight-gold);
            border-radius: 2px;
            margin: 0.5rem auto 0 auto;
        }
        .feature-card p {
            font-family: 'Nunito', sans-serif;
            color: #7b5e57;
            font-size: 1rem;
            margin-bottom: 0;
        }
        .testimonials {
            background: var(--primary-cream);
            padding: 3rem 1rem 4rem 1rem;
            border-top-left-radius: 60px;
            border-top-right-radius: 60px;
            margin-top: 3rem;
        }
        .testimonials-title {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 1.7rem;
            font-weight: 700;
            color: #c2185b;
            margin-bottom: 2rem;
            letter-spacing: 0.5px;
            position: relative;
        }
        .testimonials-title::before {
            content: '\f10d';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: var(--highlight-gold);
            font-size: 2rem;
            position: absolute;
            left: 50%;
            top: -2.2rem;
            transform: translateX(-50%);
        }
        .testimonial-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            max-width: 1100px;
            margin: 4rem auto 2rem auto;
            box-shadow: 0 4px 24px rgba(255,182,193,0.07);
        }
        .testimonial {
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem 1rem;
            max-width: 320px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .testimonial:hover {
            transform: translateY(-10px);
            box-shadow: 0 16px 35px rgba(255, 182, 193, 0.3);
        }
        .testimonial .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid var(--primary-pink);
        }
        .testimonial .name {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: #b28704;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
            letter-spacing: 0.2px;
            border-bottom: 2px solid var(--highlight-gold);
            display: inline-block;
            padding-bottom: 2px;
        }
        .testimonial .text {
            font-family: 'Nunito', sans-serif;
            color: #6d4c41;
            font-size: 1rem;
            font-style: italic;
        }
        @media (max-width: 700px) {
            .features {
                flex-direction: column;
                gap: 1.2rem;
            }
            .cake-showcase {
                grid-template-columns: 1fr;
            }
        }
        .why-choose-us {
            background: linear-gradient(135deg, var(--primary-pink), var(--primary-gold));
            padding: 5rem 1rem;
            margin: 6rem auto 4rem auto;
            max-width: 1200px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .why-choose-us::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .why-choose-us::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
        }

        .why-choose-us .section-title {
            color: var(--text-dark);
            z-index: 1;
            position: relative;
        }

        .why-choose-us-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            max-width: 1100px;
            margin: 0 auto;
            z-index: 1;
            position: relative;
        }
        .why-card {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.1);
            text-align: center;
            padding: 2.5rem 1.5rem;
            transition: background 0.3s;
        }
        .why-card:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        .why-card .why-icon {
            font-size: 3rem;
            color: #fff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
            margin-bottom: 1rem;
        }
        .why-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        .why-card p {
            font-family: 'Nunito', sans-serif;
            color: var(--text-dark);
            font-size: 1rem;
            line-height: 1.6;
        }
        .contact-us {
            background: linear-gradient(120deg, var(--primary-pink) 60%, var(--primary-gold) 100%);
            padding: 2.5rem 1rem 2rem 1rem;
            border-radius: 40px;
            max-width: 500px;
            margin: 4rem auto 2rem auto;
            box-shadow: 0 8px 32px rgba(161, 136, 127, 0.10);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .contact-us h2 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 2rem;
            margin-bottom: 2rem;
            color: var(--text-dark);
            letter-spacing: 0.5px;
        }
        .contact-card {
            background: var(--primary-white);
            border-radius: 24px;
            box-shadow: 0 4px 24px #ffd6e055;
            padding: 2rem 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1.2rem;
            width: 100%;
            max-width: 400px;
        }
        .contact-card .contact-item {
            display: flex;
            align-items: center;
            font-family: 'Nunito', sans-serif;
            font-size: 1.1rem;
            color: #7b5e57;
            gap: 1rem;
        }
        .contact-card .contact-item i {
            font-size: 1.3rem;
            color: var(--primary-gold);
            min-width: 1.5rem;
        }
        .contact-us a {
            display: inline-block;
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            padding: 0.7rem 1.5rem;
            border-radius: 20px;
            font-weight: 700;
            text-decoration: none;
            margin-top: 1.5rem;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px var(--primary-pink);
        }
        .contact-us a:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            color: var(--text-dark);
            box-shadow: 0 6px 24px var(--highlight-gold);
        }
        footer {
            background: var(--primary-white);
            color: #b28704;
            text-align: center;
            padding: 1.5rem 0 1rem 0;
            font-size: 1rem;
            border-top: 1px solid #ffe082;
            margin-top: 2rem;
        }
        footer div {
            margin-bottom: 0.5rem;
        }
        footer a {
            color: #c2185b;
            margin: 0 0.5rem;
        }
        footer &copy; {
            font-weight: 600;
        }
        .main-content-with-sidebar {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 2.5rem;
            max-width: 1100px;
            margin: 4rem auto 2rem auto;
        }
        .sidebar {
            background: var(--primary-pink);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.2rem 1.5rem;
            min-width: 220px;
            max-width: 260px;
            width: 100%;
        }
        .sidebar-title {
            font-family: 'Lobster', cursive;
            font-size: 1.5rem;
            color: #c2185b;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .sidebar-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-links li {
            margin-bottom: 1.2rem;
        }
        .sidebar-links a {
            text-decoration: none;
            color: #4e2a3a;
            font-family: 'Nunito', sans-serif;
            font-size: 1.08rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.7rem 1.2rem;
            border-radius: 14px;
            transition: background 0.18s, color 0.18s;
        }
        .sidebar-links a:hover {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: #c2185b;
        }
        @media (max-width: 900px) {
            .main-content-with-sidebar {
                flex-direction: column;
                gap: 2rem;
                max-width: 98vw;
            }
            .sidebar {
                max-width: 100%;
                min-width: 0;
                margin-bottom: 1.5rem;
            }
        }
        .welcome-section { margin-top: 120px !important; }
        
        @media (max-width: 1100px) {
            .why-choose-us-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 600px) {
            .why-choose-us-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <section class="cake-showcase">
        <h2 class="section-title">Our Most Loved Cakes</h2>
        <div class="cake-card-grid">
            <div class="cake-card">
                <span class="badge">New!</span>
                <img src="images/cake01.avif" alt="Chocolate Fudge Cake">
                <h4>Chocolate Fudge Cake</h4>
                <div class="price">Starts at ₹549</div>
                <p class="desc">A rich and moist chocolate cake, layered with decadent fudge frosting.</p>
            </div>
            <div class="cake-card">
                <span class="badge">Popular</span>
                <img src="images/cake02.avif" alt="Red Velvet Delight">
                <h4>Red Velvet Delight</h4>
                <div class="price">Starts at ₹599</div>
                <p class="desc">Classic red velvet with a smooth cream cheese frosting, a true delight.</p>
            </div>
            <div class="cake-card">
                <img src="images/cake03.avif" alt="Strawberry Dream">
                <h4>Strawberry Dream</h4>
                <div class="price">Starts at ₹499</div>
                <p class="desc">Light vanilla sponge with fresh strawberries and whipped cream.</p>
            </div>
        </div>
    </section>

    <section class="features">
        <h2 class="section-title">Why You'll Love Us</h2>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="icon"><i class="fas fa-check-circle"></i></div>
                <h3>Freshly Baked</h3>
                <p>We bake fresh every day using only the finest ingredients.</p>
            </div>
            <div class="feature-card">
                <div class="icon"><i class="fas fa-shipping-fast"></i></div>
                <h3>Fast Delivery</h3>
                <p>Get your favorite cakes delivered to your doorstep, fresh and fast.</p>
            </div>
            <div class="feature-card">
                <div class="icon"><i class="fas fa-gift"></i></div>
                <h3>Custom Orders</h3>
                <p>Have a special design in mind? We love creating custom cakes!</p>
            </div>
        </div>
    </section>

    <section class="testimonials">
        <h2 class="testimonials-title">What Our Customers Say</h2>
        <div class="testimonial-list">
            <div class="testimonial">
                <p class="text">"The cake was the star of the party! Absolutely delicious and so beautiful. Will definitely order again."</p>
                <div class="name">- Sarah L.</div>
            </div>
            <div class="testimonial">
                <p class="text">"SweetWhisk made my daughter's birthday so special with their custom unicorn cake. It was magical!"</p>
                <div class="name">- Mike D.</div>
            </div>
             <div class="testimonial">
                <p class="text">"Best red velvet cake I've ever had. And the delivery was right on time. Highly recommended!"</p>
                <div class="name">- Emily R.</div>
            </div>
        </div>
    </section>

    <section class="why-choose-us">
        <h2 class="section-title">What Makes Us Special</h2>
        <div class="why-choose-us-grid">
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-birthday-cake"></i></div>
                <h3>Unforgettable Celebrations</h3>
                <p>Every cake is crafted to make your special moments truly memorable.</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-paint-brush"></i></div>
                <h3>Artistry in Every Bite</h3>
                <p>Our passion is creating cakes that are as beautiful as they are delicious.</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h3>Made with Love</h3>
                <p>We use only the finest ingredients, baked with joy and care.</p>
            </div>
            <div class="why-card">
                <div class="why-icon"><i class="fas fa-wand-magic-sparkles"></i></div>
                <h3>A Touch of Magic</h3>
                <p>From birthdays to weddings, we add a magical touch to every occasion.</p>
            </div>
        </div>
    </section>

    <section class="contact-us">
        <h2>Have a Question?</h2>
        <div class="contact-card">
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <span>+1 (555) 123-4567</span>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <span>contact@sweetwhisk.com</span>
            </div>
        </div>
        <a href="contact.php">Contact Us</a>
    </section>

    <!-- Corrected Footer -->
    <?php include 'includes/footer_new.php'; ?>

    <script>
        // Add smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>