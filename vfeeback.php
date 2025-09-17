<?php 
include("connect.php");
include("menu.php");
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Gadget Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0a192f;
            --secondary: #172a45;
            --accent: #64ffda;
            --text-primary: #e6f1ff;
            --text-secondary: #8892b0;
            --highlight: #ff2d75;
            --card-bg: #112240;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--primary);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* Feedback Section */
        .feedback-section {
            min-height: calc(100vh - 150px);
            padding: 4rem 5%;
        }

        .feedback-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 3rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        /* .feedback-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background-color: var(--accent);
        } */

        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: var(--accent);
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            background-color: var(--secondary);
            border: 1px solid rgba(136, 146, 176, 0.3);
            border-radius: 5px;
            color: var(--text-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 2px rgba(100, 255, 218, 0.2);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .btn-submit {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--accent);
            color: var(--primary);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        .thank-you-message {
            text-align: center;
            padding: 2rem;
            color: var(--accent);
            font-size: 1.5rem;
            margin-top: 2rem;
            background-color: rgba(100, 255, 218, 0.1);
            border-radius: 5px;
            border-left: 4px solid var(--accent);
        }

        /* Breadcrumbs */
        .product-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }
        

        .breadcrumb {
            background-color: var(--secondary);
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 2rem;
        }

        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }


        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--accent);
        }
                .navbar-custom {
            background-color: var(--secondary);
            padding: 1rem 5%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: var(--accent);
            font-size: 2rem;
        }

        .logo h1 {
            font-size: 1.8rem;
            background: linear-gradient(90deg, var(--accent), #00b4d8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin: 0;
            font-weight: 700;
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
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-icons {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-icons a {
            color: var(--text-primary);
            font-size: 1.3rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .nav-icons a:hover {
            color: var(--accent);
            transform: translateY(-3px);
        }

        .cart-count {
            background-color: var(--highlight);
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
            position: relative;
            top: -10px;
            right: 5px;
        }

        .hamburger {
            display: none;
            cursor: pointer;
            color: var(--text-primary);
            font-size: 1.5rem;
        }

        /* Updated Dropdown Styles to match register.php */
        .dropdown-menu {
            background-color: var(--card-bg);
            border: 1px solid var(--accent);
            border-radius: 5px;
            padding: 0.5rem 0;
            min-width: 200px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .dropdown-item {
            color: var(--text-primary);
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .dropdown-item:hover, .dropdown-item:focus {
            background-color: var(--secondary);
            color: var(--accent);
        }

        .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .dropdown-divider {
            border-color: var(--text-secondary);
            opacity: 0.3;
            margin: 0.5rem 0;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-primary);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            color: var(--accent);
        }

        .dropdown-toggle::after {
            display: none;
        }

        .user-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: var(--accent);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
        }

        @media (max-width: 992px) {
            .nav-links {
                gap: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .hamburger {
                display: block;
            }

            .nav-links {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background-color: var(--secondary);
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 3rem;
                transition: all 0.5s ease;
                z-index: 1000;
            }

            .nav-links.active {
                left: 0;
            }

            .dropdown-menu {
                position: static !important;
                transform: none !important;
                margin-top: 0.5rem;
                box-shadow: none;
                background-color: transparent;
                border-left: 2px solid var(--accent);
                border-top: none;
                border-right: none;
                border-bottom: none;
            }
        }


        /* Responsive Design */
        @media (max-width: 992px) {
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .category-sidebar {
                margin-bottom: 1rem;
            }
            
            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }

        @media (max-width: 576px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
		

        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .feedback-container {
                padding: 2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .feedback-section {
                padding: 2rem;
            }
            
            .feedback-container {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Breadcrumbs -->
    <section class="product-section">
        <div class="container-fluid">
            <!-- Breadcrumbs -->
            <!-- <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Feedback</li>
                </ol>
            </nav> -->

    <!-- Feedback Section -->
    <section class="feedback-section">
        <div class="feedback-container">
            <h3 class="section-title">Feedback</h3>
            
            <?php if(isset($_GET['msg'])): ?>
                <div class="thank-you-message">
                    <i class="fas fa-check-circle"></i> Thank You For Your Feedback!
                </div>
            <?php else: ?>
                <form action="vfeeback_code.php" method="post" class="feedback-form">
                    <div class="form-group">
                        <label for="contactusername">Name</label>
                        <input type="text" class="form-control" name="name" id="contactusername" required>
                    </div>
                    <div class="form-group">
                        <label for="contactemail">Email</label>
                        <input type="email" class="form-control" name="email" id="contactemail" required>
                    </div>
                    <div class="form-group">
                        <label for="contactmessage">Message</label>
                        <textarea class="form-control" name="msg" id="contactmessage" required></textarea>
                    </div>
                    <button type="submit" class="btn-submit">Submit Feedback</button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <?php include("footer.php"); ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>