<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SweetWhisk</title>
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
        h1, h2, h3, h4, .about-hero h1, .team-card h4, .values h3 {
            font-family: 'Lobster', cursive;
            font-weight: 400;
        }
        .about-hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 55vh;
            text-align: center;
            padding: 4rem 1rem 2rem 1rem;
            margin-top: 120px;
            background: linear-gradient(120deg, var(--primary-pink) 0%, var(--primary-gold) 100%);
            border-bottom-left-radius: 80px;
            border-bottom-right-radius: 80px;
            position: relative;
            overflow: hidden;
        }
        .about-hero .cake-illustration {
            font-size: 7rem;
            margin-bottom: 1.5rem;
            color: var(--highlight-gold);
            text-shadow: 0 4px 16px #fff8f0;
            z-index: 2;
        }
        .about-hero h1 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            z-index: 2;
            position: relative;
        }
        .about-hero h1::after {
            content: '';
            display: block;
            width: 80px;
            height: 6px;
            background: linear-gradient(90deg, var(--highlight-gold), var(--primary-pink));
            border-radius: 3px;
            margin: 0.7rem auto 0 auto;
        }
        .about-hero p {
            font-size: 1.3rem;
            margin-bottom: 2.2rem;
            color: #7b5e57;
            z-index: 2;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }
        .about-story {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            max-width: 900px;
            margin: 4rem auto 2rem auto;
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .about-story h2 {
            font-size: 2rem;
            color: #c2185b;
            margin-bottom: 1.2rem;
        }
        .about-story p {
            font-family: 'Nunito', sans-serif;
            color: #6d4c41;
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 0;
        }
        .values {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2.5rem;
            margin: 4rem auto 2rem auto;
            max-width: 1100px;
            align-items: flex-start;
        }
        .value-card {
            background: var(--primary-pink);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.2rem 1.5rem;
            text-align: center;
            width: 240px;
            min-width: 180px;
            transition: box-shadow 0.2s, transform 0.2s;
            position: relative;
        }
        .value-card:hover {
            box-shadow: 0 8px 32px rgba(255,182,193,0.18);
            transform: translateY(-6px) scale(1.03);
        }
        .value-card .icon {
            font-size: 2.7rem;
            margin-bottom: 1rem;
            color: #fff;
            background: linear-gradient(135deg, var(--primary-gold), var(--primary-pink));
            border-radius: 50%;
            padding: 0.7rem;
            box-shadow: 0 2px 8px var(--primary-pink);
            display: inline-block;
        }
        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
            font-weight: 700;
            letter-spacing: 0.5px;
            position: relative;
        }
        .value-card h3::after {
            content: '';
            display: block;
            width: 32px;
            height: 4px;
            background: var(--highlight-gold);
            border-radius: 2px;
            margin: 0.5rem auto 0 auto;
        }
        .value-card p {
            font-family: 'Nunito', sans-serif;
            color: #7b5e57;
            font-size: 1rem;
            margin-bottom: 0;
        }
        .team-section {
            background: var(--primary-cream);
            padding: 3rem 1rem 4rem 1rem;
            border-top-left-radius: 60px;
            border-top-right-radius: 60px;
            margin-top: 3rem;
        }
        .team-title {
            font-family: 'Playfair Display', serif;
            text-align: center;
            font-size: 1.7rem;
            font-weight: 700;
            color: #c2185b;
            margin-bottom: 2rem;
            letter-spacing: 0.5px;
            position: relative;
        }
        .team-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }
        .team-card {
            background: #fff;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 1.5rem 1rem;
            max-width: 320px;
            text-align: center;
            border: 1px solid transparent;
            transition: all 0.3s ease;
        }
        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(255, 182, 193, 0.25);
            border-color: var(--primary-pink);
        }
        .team-card .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid var(--primary-pink);
        }
        .team-card .name {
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
        .team-card .role {
            font-family: 'Nunito', sans-serif;
            color: #6d4c41;
            font-size: 1rem;
            font-style: italic;
            margin-bottom: 0.5rem;
        }
        .team-card .bio {
            font-family: 'Nunito', sans-serif;
            color: #7b5e57;
            font-size: 1rem;
        }
        @media (max-width: 700px) {
            .values {
                flex-direction: column;
                gap: 1.2rem;
            }
            .about-hero h1 {
                font-size: 2.1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <section class="about-hero">
        <h1>About SweetWhisk</h1>
        <p>SweetWhisk is more than just a cake shop – it's a celebration of flavor, creativity, and joy. Our passion is to craft beautiful, delicious cakes and desserts that make every moment special.</p>
    </section>
    <section class="about-story">
        <h2>Our Story</h2>
        <p>Founded in 2020, SweetWhisk began as a small family bakery with a big dream: to bring happiness to every celebration. From classic cakes to custom creations, we pour our heart into every bake. Our team of talented bakers and decorators use only the finest ingredients, ensuring every bite is a delight. Over the years, we've grown into a beloved local brand, known for our quality, creativity, and customer care.</p>
    </section>
    <section class="values">
        <div class="value-card">
            <div class="icon"><i class="fas fa-ice-cream"></i></div>
            <h3>Fresh Ingredients</h3>
            <p>We use only the finest, freshest ingredients for every cake and dessert.</p>
        </div>
        <div class="value-card">
            <div class="icon"><i class="fas fa-palette"></i></div>
            <h3>Creative Designs</h3>
            <p>Our cakes are as beautiful as they are delicious, with custom designs for every occasion.</p>
        </div>
        <div class="value-card">
            <div class="icon"><i class="fas fa-heart"></i></div>
            <h3>Customer Love</h3>
            <p>We care deeply about our customers and strive to make every order perfect.</p>
        </div>
    </section>
    <section class="team-section">
        <div class="team-title">Meet Our Team</div>
        <div class="team-list">
            <div class="team-card">
                <img src="images/pic1.jpg" class="avatar" alt="Founder">
                <div class="name">Aarav S.</div>
                <div class="role">Founder & Head Baker</div>
                <div class="bio">Aarav's passion for baking and eye for design are the heart of SweetWhisk. He loves experimenting with new flavors and making every cake a work of art.</div>
            </div>
            <div class="team-card">
                <img src="images/pic2.jpg" class="avatar" alt="Decorator">
                <div class="name">Priya M.</div>
                <div class="role">Lead Decorator</div>
                <div class="bio">Priya brings cakes to life with her creative touch and attention to detail. She specializes in custom designs and loves making customers' visions a reality.</div>
            </div>
            <div class="team-card">
                <img src="images/pic3.jpg" class="avatar" alt="Customer Care">
                <div class="name">Rahul K.</div>
                <div class="role">Customer Care</div>
                <div class="bio">Rahul ensures every customer has a sweet experience, from order to delivery. He's always ready to help and make your day brighter.</div>
            </div>
        </div>
    </section>
    <?php include 'includes/footer_new.php'; ?>
</body>
</html> 