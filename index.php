<?php
include("connect.php");
?>

<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadget Hub - Latest Tech & Electronics</title>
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

        /* Hero Section */
        .hero {
            height: 80vh;
            background: linear-gradient(rgba(10, 25, 47, 0.9), rgba(10, 25, 47, 0.9)), 
                        url('https://images.unsplash.com/photo-1518770660439-4636190af475?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 0 5%;
            position: relative;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero h2 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero p {
            color: var(--text-secondary);
            margin-bottom: 2rem;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .hero-btns {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.8rem 1.8rem;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: var(--accent);
            color: var(--primary);
        }

        .btn-primary:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
        }

        .btn-secondary:hover {
            background-color: var(--accent);
            color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        /* Section Titles */
        .section-title {
            text-align: center;
            margin: 5rem 0 3rem;
            position: relative;
        }

        .section-title h2 {
            font-size: 2.5rem;
            display: inline-block;
            position: relative;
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

        /* Products */
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            padding: 0 5%;
            margin-bottom: 5rem;
        }

        .product-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--highlight);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .product-img-container {
            height: 250px;
            position: relative;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-actions {
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem;
            background-color: rgba(10, 25, 47, 0.8);
            transition: all 0.3s ease;
            z-index: 2;
        }

        .product-card:hover .product-actions {
            bottom: 0;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--secondary);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn:hover {
            background-color: var(--accent);
            color: var(--primary);
            transform: translateY(-5px);
        }

        .product-content {
            padding: 1.5rem;
        }

        .product-category {
            color: var(--accent);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .product-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
        }

        .product-price {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .current-price {
            font-size: 1.3rem;
            font-weight: 700;
        }

        .old-price {
            color: var(--text-secondary);
            text-decoration: line-through;
            font-size: 1rem;
        }

        .product-rating {
            color: #ffc107;
            margin-bottom: 1rem;
        }

        .add-to-cart {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--accent);
            color: var(--primary);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .add-to-cart:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
        }

        /* Services */
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 16px;
            background-color: var(--card-bg);
            border: none;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .service-icon i {
            background-color: var(--secondary);
            padding: 18px;
            border-radius: 50%;
            transition: background 0.3s ease;
            color: var(--accent);
        }

        .service-icon i:hover {
            background-color: var(--accent);
            color: var(--primary);
        }

        .card-title {
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        /* Modal Styles */
        .modal-content {
            background-color: var(--card-bg);
            color: var(--text-primary);
            border: 1px solid var(--accent);
        }

        .modal-header {
            border-bottom: 1px solid var(--secondary);
        }

        .modal-footer {
            border-top: 1px solid var(--secondary);
        }

        .modal-title {
            color: var(--accent);
        }

        .close {
            color: var(--text-primary);
            opacity: 1;
        }

        /* Login Modal Specific Styles */
        .login-modal .login-title {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .login-modal .login-title h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--accent);
        }

        .login-modal .login-title p {
            color: var(--text-secondary);
        }

        .login-modal .login-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--accent);
        }

        .login-modal .form-group {
            margin-bottom: 1.5rem;
        }

        .login-modal .form-control {
            background-color: var(--secondary);
            border: 1px solid rgba(136, 146, 176, 0.3);
            color: var(--text-primary);
        }

        .login-modal .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.25rem rgba(100, 255, 218, 0.25);
        }

        .login-modal .btn-login {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--accent);
            color: var(--primary);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-modal .btn-login:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
        }

        .login-modal .login-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .login-modal .login-links a {
            color: var(--accent);
            text-decoration: none;
        }

        .login-modal .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--text-secondary);
        }

        .login-modal .divider::before,
        .login-modal .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(136, 146, 176, 0.3);
        }

        .login-modal .divider::before {
            margin-right: 1rem;
        }

        .login-modal .divider::after {
            margin-left: 1rem;
        }

        /* Form Styles */
        .form-label {
            color: var(--text-primary);
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--text-secondary);
            color: var(--text-primary);
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: var(--accent);
            color: var(--text-primary);
            box-shadow: 0 0 0 0.25rem rgba(100, 255, 218, 0.25);
        }

        .invalid-feedback {
            color: var(--highlight);
        }
        
        .title-underline {
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 3px;
            width: 60%;
            margin: 0 auto;
            background: linear-gradient(90deg, transparent, var(--accent), var(--accent), transparent);
            background-size: 200% 100%;
            background-position: 100% 0;
            transition: all 0.6s ease;
        }

        .modal-title:hover .title-underline {
            background-position: 0 0;
            width: 100%;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h2 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .hero {
                height: 70vh;
            }
            
            .hero h2 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .hero {
                height: 60vh;
                justify-content: center;
                text-align: center;
                align-items: center;
            }
            
            .hero h2 {
                font-size: 2rem;
            }

            .hero-btns {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .section-title h2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include("menu.php"); ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>Discover The Future of Technology</h2>
            <p>Explore our curated collection of cutting-edge gadgets and electronics that will revolutionize your digital lifestyle.</p>
            <div class="hero-btns">
                <a href="vproduct.php" class="btn btn-primary">Shop Now</a>
                <a href="#featured-products" class="btn btn-secondary">Explore</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon mb-3">
                                <i class="fas fa-sync-alt fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-semibold">30 Days Replacement</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon mb-3">
                                <i class="fas fa-gift fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Gift Card</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon mb-3">
                                <i class="fas fa-lock fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Secure Payments</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 service-card">
                        <div class="card-body">
                            <div class="service-icon mb-3">
                                <i class="fas fa-shipping-fast fa-2x"></i>
                            </div>
                            <h5 class="card-title fw-semibold">Free Shipping</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products" id="featured-products">
        <div class="section-title">
            <h2>New Arrivals</h2>
        </div>
        
        <div class="products">
            <?php
            $q = "SELECT * FROM product  ORDER BY p_id DESC LIMIT 6";
            $rs = mysqli_query($cn, $q);
            while($row = mysqli_fetch_array($rs)) {
            ?>
                <div class="product-card">
                    <?php if($row['price'] < $row['price'] + 150): ?>
                        <span class="product-badge">10% OFF</span>
                    <?php endif; ?>
                    
                    <div class="product-img-container">
                        <img src="<?php echo htmlspecialchars($row['photo']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-img">
                    </div>
                    <div class="product-content">
                        <h3 class="product-title"><?php echo htmlspecialchars($row['name']); ?></h3>
                        <div class="product-price">
                            <span class="current-price">Rs<?php echo number_format($row['price'], 2); ?></span>
                            <?php if($row['price'] + 150 > $row['price']): ?>
                                <span class="old-price">Rs<?php echo number_format($row['price'] + 150, 2); ?></span>
                            <?php endif; ?>
                        </div>
                        <a href="vproductdetail.php?p_id=<?php echo $row['p_id']; ?>" class="add-to-cart">
                            <i class="fas fa-shopping-cart"></i> View Details
                        </a>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </section>

    <!-- Registration Modal -->
    <div class="modal fade" id="registrationModal" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header position-relative">
                    <h5 class="modal-title text-center mx-auto position-relative d-inline-block" id="registrationModalLabel">
                        Create Your Account
                        <span class="title-underline"></span>
                    </h5>
                    <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="register_code.php" method="post" id="registrationForm" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" pattern="[a-zA-Z ]+" name="name" id="modalName" required>
                                <div class="invalid-feedback">Please enter a valid name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="modalEmail" required autocomplete="off">
                                <div class="invalid-feedback">Enter a valid email address.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" id="modalPassword" minlength="6" required autocomplete="new-password">
                                <div class="invalid-feedback">Password must be at least 6 characters.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="modalConfirmPassword" required>
                                <div class="invalid-feedback">Passwords do not match.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="birthdate" class="form-label">Birthdate</label>
                                <input type="date" class="form-control" name="birthdate" id="modalBirthdate" required>
                                <div class="invalid-feedback">Please enter your birthdate.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" pattern="[a-zA-Z ]+" name="city" id="modalCity" required>
                                <div class="invalid-feedback">City must contain only letters.</div>
                            </div>
                            <div class="col-12">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" rows="3" name="address" id="modalAddress" required></textarea>
                                <div class="invalid-feedback">Please enter your address.</div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer d-flex flex-column align-items-center">
                    <button type="submit" form="registrationForm" class="btn btn-primary mb-2">Register</button>
                    <div class="text-center" style="color: #fff;">
                        Already have an account?
                        <a href="#" class="text-decoration-none fw-semibold" style="color: #fff;" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal fade login-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header position-relative">
                    <h5 class="modal-title text-center mx-auto position-relative d-inline-block" id="loginModalLabel">
                        User Login
                        <span class="title-underline"></span>
                    </h5>
                    <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div style="color:red;text-align: center;margin-bottom: 1.5rem;font-weight: 500;" id="loginErrorMessage"></div>
                    <form action="userlogin_code.php" method="post" id="userloginform" autocomplete="off">
                        <div class="form-group">
                            <label for="loginEmail">Email</label>
                            <input type="email" class="form-control" name="email" id="loginEmail" required autocomplete="off">
                        </div>
                        
                        <div class="form-group">
                            <label for="loginPassword">Password</label>
                            <input type="password" class="form-control" name="password" id="loginPassword" required autocomplete="new-password">
                        </div>
                        
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn-login">Login</button>
                        
                        <div class="divider">or</div>
                        
                        <div class="login-links">
                            Don't have an account? 
                            <a href="#" data-bs-toggle="modal" data-bs-target="#registrationModal" data-bs-dismiss="modal">Register here</a>
                            <br>
                            <a href="admin_login.php">Admin Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
         document.addEventListener("DOMContentLoaded", function () {
        // Product card hover effect
        const productCards = document.querySelectorAll('.product-card');

        productCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.querySelector('.product-actions').style.bottom = '0';
            });
            
            card.addEventListener('mouseleave', () => {
                card.querySelector('.product-actions').style.bottom = '-50px';
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

    })

        // Form Validation for registration modal
        document.addEventListener("DOMContentLoaded", function () {
            const form = document.getElementById("registrationForm");
            const password = document.getElementById("modalPassword");
            const confirmPassword = document.getElementById("modalConfirmPassword");

            form.addEventListener("submit", function (e) {
                if (password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity("Passwords do not match");
                } else {
                    confirmPassword.setCustomValidity("");
                }

                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                form.classList.add("was-validated");
            });


            // login form 
            const userloginForm = document.getElementById('userloginform');
            const userloginSubmitBtn = document.getElementById('loginSubmitBtn');
            const userloginErrorMessage = document.getElementById('loginErrorMessage');

            userloginForm.addEventListener('submit', function(event) {
                event.preventDefault(); // Prevent the default form submission

                const formData = new FormData(userloginForm);

                fetch('userlogin_code.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('datadata',data.success);
                    if (data.success) {
                       
                         window.location.href = 'index.php'; 
                    } else {
                       
                        userloginErrorMessage.textContent = data.message;
                        userloginErrorMessage.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('There was an error during login:', error);
                    userloginErrorMessage.textContent = 'An unexpected error occurred. Please try again.';
                    userloginErrorMessage.style.display = 'block';
                });
            });
        });

        // Function to show registration modal
        function showRegistrationModal() {
            const registrationModal = new bootstrap.Modal(document.getElementById('registrationModal'));
            registrationModal.show();
        }

        // Function to show login modal
        function showLoginModal() {
            const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        }
    </script>
    <script>
      // Form Validation and AJAX submission for registration modal
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registrationForm");
    const password = document.getElementById("modalPassword");
    const confirmPassword = document.getElementById("modalConfirmPassword");
    
    // Create a notification div
    const notificationDiv = document.createElement('div');
    notificationDiv.className = 'position-fixed top-0 end-0 p-3';
    notificationDiv.style.zIndex = '9999';
    document.body.appendChild(notificationDiv);

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity("Passwords do not match");
            form.classList.add("was-validated");
            return;
        } else {
            confirmPassword.setCustomValidity("");
        }

        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add("was-validated");
            return;
        }

        // Submit form via AJAX
        const formData = new FormData(form);
        
        fetch('register_code.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Show notification
            const alertType = data.success ? 'alert-success' : 'alert-danger';
            const alertHTML = `
                <div class="alert ${alertType} alert-dismissible fade show" role="alert">
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
            
            notificationDiv.innerHTML = alertHTML;
            
            // Hide modal if successful
            if (data.success) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('registrationModal'));
                modal.hide();
                form.reset();
                form.classList.remove("was-validated");
                
                // Auto-dismiss after 3 seconds
                setTimeout(() => {
                    const alert = notificationDiv.querySelector('.alert');
                    if (alert) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                    window.location.reload();
                }, 1000);
            }
        })
        .catch(error => {
            notificationDiv.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    An error occurred: ${error}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        });
    });
});
</script>
<script>
  // Login Form Handling
//   document.getElementById('loginForm').addEventListener('submit', async function(e) {
//     e.preventDefault();
    
//     const submitBtn = this.querySelector('button[type="submit"]');
//     const originalText = submitBtn.innerHTML;
//     const notificationDiv = document.getElementById('loginNotification') || createNotificationDiv();

//     // Show loading state
//     submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Logging in...';
//     submitBtn.disabled = true;

//         const formData = new FormData(this);
//         fetch('userlogin_code.php', {
//             method: 'POST',
//             body: formData
//         })
//         .then(response => response.json())
//         .then(data => {
//             // Show notification
//             const alertType = data.success ? 'alert-success' : 'alert-danger';
//             const alertHTML = `
//                 <div class="alert ${alertType} alert-dismissible fade show" role="alert">
//                     ${data.message}
//                     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//                 </div>
//             `;
            
//             notificationDiv.innerHTML = alertHTML;
            
//             // Hide modal if successful
//             if (data.success) {
//                 const modal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
//                 modal.hide();
//                 form.reset();
//                 form.classList.remove("was-validated");
                
//                 // Auto-dismiss after 3 seconds
//                 setTimeout(() => {
//                     const alert = notificationDiv.querySelector('.alert');
//                     if (alert) {
//                         const bsAlert = new bootstrap.Alert(alert);
//                         bsAlert.close();
//                     }
//                 }, 3000);
//             }
//         })
//         .catch(error => {
//             notificationDiv.innerHTML = `
//                 <div class="alert alert-danger alert-dismissible fade show" role="alert">
//                     An error occurred: ${error}
//                     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
//                 </div>
//             `;
//         });
//     });

// Helper functions
function createNotificationDiv() {
    const div = document.createElement('div');
    div.id = 'loginNotification';
    div.className = 'position-fixed top-0 end-0 p-3';
    div.style.zIndex = '9999';
    document.body.appendChild(div);
    return div;
}

function showNotification(container, type, message) {
    container.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}  </script>
    
    <?php include('footer.php'); ?>
</body>
</html> 