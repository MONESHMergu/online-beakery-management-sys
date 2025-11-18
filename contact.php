<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection
require_once 'db_connect.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $user_id = $_SESSION['user_id'] ?? null;

        // If a user ID is in the session, verify it's a valid user in the database.
        if (!empty($user_id)) {
            $stmt_check = $conn->prepare("SELECT id FROM sw_users WHERE id = ?");
            $stmt_check->bind_param("i", $user_id);
            $stmt_check->execute();
            $result = $stmt_check->get_result();
            if ($result->num_rows === 0) {
                // The user_id from session is invalid (e.g., deleted user), so treat as guest.
                $user_id = null;
            }
            $stmt_check->close();
        }

        $stmt = $conn->prepare("INSERT INTO sw_contact_messages (user_id, name, email, subject, message) VALUES (?, ?, ?, ?, ?)");
        
        if ($stmt === false) {
            // This will catch the error if prepare() fails, instead of crashing.
            error_log("Prepare failed: " . $conn->error);
            $error_message = 'Sorry, our system is currently experiencing issues. Please try again later.';
        } else {
            $stmt->bind_param("issss", $user_id, $name, $email, $subject, $message);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Thank you for your message. We will get back to you soon!';
                // Redirect to the same page to prevent form resubmission
                header("Location: contact.php");
                exit();
            } else {
                $error_message = 'Sorry, there was an error sending your message. Please try again later.';
            }
            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - SweetWhisk</title>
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
        .contact-hero {
            text-align: center;
            padding: 4rem 1rem 2rem 1rem;
            margin-top: 120px;
        }
        .contact-hero h1 {
            font-family: 'Lobster', cursive;
            font-size: 2.5rem;
            color: #c2185b;
            margin-bottom: 1rem;
        }
        .contact-hero p {
            font-family: 'Nunito', sans-serif;
            color: #7b5e57;
            font-size: 1.15rem;
            max-width: 600px;
            margin: 0 auto 2rem auto;
        }
        .contact-main {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            gap: 3rem;
            max-width: 1100px;
            margin: 0 auto 3rem auto;
        }
        .contact-form {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.5rem;
            flex: 1 1 400px;
            max-width: 500px;
            display: flex;
            flex-direction: column;
        }
        .contact-form h2 {
            font-family: 'Lobster', cursive;
            font-size: 2rem;
            color: #c2185b;
            margin-top: 0;
            margin-bottom: 2rem;
            text-align: center;
        }
        .contact-form .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }
        .contact-form .input-group i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #c2185b;
            transition: color 0.3s;
        }
        .contact-form .input-group textarea ~ i {
            top: 1.5rem;
        }
        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 1.2rem 1.2rem 1.2rem 50px;
            border-radius: 14px;
            border: 1px solid #ffd6e0;
            font-family: 'Nunito', sans-serif;
            font-size: 1rem;
            background: var(--primary-cream);
            resize: none;
            transition: border-color 0.3s, box-shadow 0.3s;
            box-sizing: border-box;
            margin-bottom: 0;
        }
        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 4px rgba(255, 224, 130, 0.4);
        }
        .contact-form input:focus ~ i,
        .contact-form textarea:focus ~ i {
             color: var(--text-dark);
        }
        .contact-form textarea {
            min-height: 120px;
            padding-top: 1.2rem;
        }
        .contact-form button {
            background: linear-gradient(90deg, var(--primary-gold), var(--primary-pink));
            color: var(--text-dark);
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-weight: 700;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 182, 193, 0.4);
            width: 100%;
            margin-top: 1rem;
        }
        .contact-form button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 182, 193, 0.6);
        }
        .contact-card {
            background: var(--primary-white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 1.2rem;
            flex: 1 1 400px;
            max-width: 500px;
        }
        .contact-card h2 {
            font-family: 'Lobster', cursive;
            font-size: 2rem;
            color: #c2185b;
            margin-top: 0;
            margin-bottom: 2rem;
            text-align: center;
            width: 100%;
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
        .contact-card a {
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
        .contact-card a:hover {
            background: linear-gradient(90deg, var(--primary-pink), var(--primary-gold));
            color: var(--text-dark);
            box-shadow: 0 6px 24px var(--highlight-gold);
        }
        @media (max-width: 900px) {
            .contact-main {
                flex-direction: column;
                gap: 2rem;
                max-width: 98vw;
            }
            .contact-form, .contact-card {
                max-width: 100%;
                min-width: 0;
            }
        }
    </style>
</head>
<body>
    <?php 
    if (isset($_SESSION['success_message'])) {
        echo '<script>alert("' . addslashes($_SESSION['success_message']) . '");</script>';
        unset($_SESSION['success_message']);
    }
    include 'includes/header.php'; 
    ?>
    <section class="contact-hero">
        <h1>Get in Touch</h1>
        <p>Have a question or a special request? Drop us a line! We're always happy to help make your sweet dreams come true.</p>
    </section>
    
    <main class="contact-main">
        <form class="contact-form" method="POST" action="contact.php">
            <h2>Send us a Message</h2>
            <div class="input-group">
                <input type="text" id="name" name="name" placeholder="Your Name" required>
                <i class="fas fa-user"></i>
            </div>
            <div class="input-group">
                <input type="email" id="email" name="email" placeholder="Your Email" required>
                <i class="fas fa-envelope"></i>
            </div>
            <div class="input-group">
                <input type="text" id="subject" name="subject" placeholder="Subject" required>
                <i class="fas fa-tag"></i>
            </div>
            <div class="input-group">
                <textarea id="message" name="message" placeholder="Your Message" required></textarea>
                <i class="fas fa-comment-dots"></i>
            </div>
            <button type="submit">Send Message</button>
        </form>
        <div class="contact-card">
            <h2>Contact Info</h2>
            <div class="contact-item"><i class="fas fa-map-marker-alt"></i>123 Cake Lane, Sweet City, India</div>
            <div class="contact-item"><i class="fas fa-phone"></i>+91 98765 43210</div>
            <div class="contact-item"><i class="fas fa-envelope"></i>hello@sweetwhisk.com</div>
            <a href="https://goo.gl/maps/xyz" target="_blank">View on Map</a>
        </div>
    </main>

    <?php include 'includes/footer_new.php'; ?>
</body>
</html> 