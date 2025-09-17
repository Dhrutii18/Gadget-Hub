<?php 
include("connect.php");


if (!isset($_SESSION['u_id'])) {

}

$p_id = $_GET['p_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Gadget Hub</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Add Bootstrap CSS for dropdown functionality -->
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
        .navbar-custom {
            background-color: var(--secondary);
            padding: 1rem 5%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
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


        /* Login Section Styles */
        .login-section {
            min-height: calc(100vh - 150px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 5%;
        }

        .login-container {
            max-width: 500px;
            width: 100%;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background-color: var(--accent);
        }

        .login-title {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .login-title h2 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--accent);
        }

        .login-title p {
            color: var(--text-secondary);
        }

        .login-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background-color: var(--accent);
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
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

        .form-check {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .form-check-input {
            margin-right: 0.5rem;
            background-color: var(--secondary);
            border-color: rgba(136, 146, 176, 0.3);
        }

        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .form-check-label {
            color: var(--text-secondary);
        }

        .btn-login {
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
        }

        .btn-login:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        .login-links {
            text-align: center;
            margin-top: 1.5rem;
        }

        .login-links a {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
            margin: 0 0.5rem;
        }

        .login-links a:hover {
            text-decoration: underline;
            transform: translateY(-2px);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--text-secondary);
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid rgba(136, 146, 176, 0.3);
        }

        .divider::before {
            margin-right: 1rem;
        }

        .divider::after {
            margin-left: 1rem;
        }

        /* Breadcrumb styling */
        .breadcrumb {
            background-color: transparent;
            padding: 0.5rem 0;
        }

        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                padding: 2rem;
            }
        }

        @media (max-width: 576px) {
            .login-title h2 {
                font-size: 1.8rem;
            }
            
            .login-container {
                padding: 1.5rem;
            }
        }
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

        /* Header Styles (from template) */
        header {
            background-color: var(--secondary);
            padding: 1rem -1%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        }

        /* Product Section Styles */
        .product-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }

        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .product-images {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }


        .product-image-main {
            width: 100%;
            height: 300px;
            object-fit: contain;
            margin-bottom: 1rem;
        }

        .product-details {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }


        .product-title {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: var(--accent);
        }

        .product-price {
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
        }

        .product-description {
            margin-bottom: 2rem;
            line-height: 1.6;
            color: var(--text-secondary);
        }

        .product-form {
            margin-top: 2rem;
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

        .btn-add-to-cart {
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

        .btn-add-to-cart:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        /* Reviews Section */
        .reviews-section {
            max-width: 1200px;
            margin: 3rem auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .reviews-container, .review-form {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }


        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--accent);
        }

        .review-item {
            padding: 1rem 0;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        }

        .review-item:last-child {
            border-bottom: none;
        }

        .review-text {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .btn-submit-review {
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
        }

        .btn-submit-review:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        /* Footer Styles (from template) */
        footer {
            background-color: var(--secondary);
            padding: 5rem 5% 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-col h3 {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--accent);
        }

        .footer-col p {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-links a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--card-bg);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background-color: var(--accent);
            color: var(--primary);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(136, 146, 176, 0.2);
            color: var(--text-secondary);
        }
        .product-images {
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: var(--card-bg);
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        position: relative;
        overflow: hidden;
        min-height: 400px; /* Adjust as needed */
    }

    .product-image-main {
        max-width: 100%;
        max-height: 350px;
        object-fit: contain;
        margin: 0 auto;
        display: block;
    }
    

    /* Scrollable reviews section */
    .reviews-container {
        background-color: var(--card-bg);
        border-radius: 10px;
        padding: 2rem;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        position: relative;
        height: 500px; /* Fixed height for scroll */
        overflow-y: auto;
    }

    /* Custom scrollbar for reviews */
    .reviews-container::-webkit-scrollbar {
        width: 8px;
    }

    .reviews-container::-webkit-scrollbar-track {
        background: var(--secondary);
        border-radius: 10px;
    }

    .reviews-container::-webkit-scrollbar-thumb {
        background: var(--accent);
        border-radius: 10px;
    }

    .reviews-container::-webkit-scrollbar-thumb:hover {
        background: #4dffc8;
    }

    /* Review item styling */
    .review-item {
        padding: 1rem 0;
        border-bottom: 1px solid rgba(136, 146, 176, 0.2);
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .reviewer-name {
        color: var(--accent);
        font-size: 0.9rem;
        margin-top: 0.5rem;
        font-style: italic;
    }
    /* Custom Scrollbar for Description Container */
.description-container::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.description-container::-webkit-scrollbar-track {
    background: var(--secondary);
    border-radius: 10px;
    margin: 5px 0;
}

.description-container::-webkit-scrollbar-thumb {
    background: var(--accent);
    border-radius: 10px;
    border: 2px solid var(--secondary);
}

.description-container::-webkit-scrollbar-thumb:hover {
    background: #4dffc8;
}

/* Custom Scrollbar for Reviews Container */
.reviews-container::-webkit-scrollbar {
    width: 10px;
}

.reviews-container::-webkit-scrollbar-track {
    background: var(--secondary);
    border-radius: 10px;
    margin: 10px 0;
    box-shadow: inset 0 0 5px rgba(0,0,0,0.2);
}

.reviews-container::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, var(--accent), #4dffc8);
    border-radius: 10px;
    border: 2px solid var(--secondary);
}

.reviews-container::-webkit-scrollbar-thumb:hover {
    background: var(--accent);
}

/* Add a subtle animation to the scrollbar thumb */
.reviews-container::-webkit-scrollbar-thumb {
    transition: background 0.3s ease;
}


        /* Responsive Design */
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
            }
            
            .reviews-section {
                grid-template-columns: 1fr;
            }
            
            .product-images, .product-details, .reviews-container, .review-form {
                padding: 1.5rem;
            }
        
        }

        @media (max-width: 576px) {
            .product-title {
                font-size: 1.8rem;
            }
            
            .product-price {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <?php 
    include("menu.php"); ?>
    <!-- Product Section -->
    <section class="product-section">
        <div class="product-container">
            <?php
            $q = "select * from product where p_id='$p_id'";
            $rs = mysqli_query($cn, $q);
            while ($row = mysqli_fetch_array($rs)) {
            ?>
                <div class="product-images">
                    <img src="<?php print $row['photo']; ?>" alt="<?php print $row['name']; ?>" class="product-image-main">
                </div>

                <div class="product-details">
                    <h1 class="product-title"><?php print $row['name']; ?></h1>
                    <div class="product-price">₹<?php print $row['price']; ?></div>
                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php print $row['detail']; ?></p>
                    </div>
                    
                    <form action="addtocart_code.php" method="post" class="product-form">
                        <input type="hidden" name="p_id" value="<?php print $p_id; ?>">
                        <div class="form-group">
                            <label for="qty">Quantity</label>
                            <input type="number" class="form-control" id="qty" name="qty" min="1" value="1" required>
                        </div>
                        <button type="submit" name="btn" class="btn-add-to-cart">Add To Cart</button>
                    </form>
                </div>
            <?php } ?>
        </div>
        
        <!-- Reviews Section -->
        <div class="reviews-section">
        <div class="reviews-container">
    <h3 class="section-title">Customer Reviews</h3>
    <div class="reviews-content">
        <?php
        $q = "select r.*, u.name as user_name from reviews r LEFT JOIN user u on u.u_id = r.user_id where r.p_id='$p_id' ORDER BY r.r_id DESC";
        $data = mysqli_query($cn, $q);
        while ($row = mysqli_fetch_array($data)) { 
        ?>
            <div class="review-item">
                <p class="review-text"><?php print $row['msg']; ?></p>
                <?php if(isset($row['user_name']) && $row['user_name']!='') { ?>
                    <p class="reviewer-name">- <?php print ucfirst(strtolower($row['user_name'])); ?></p>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</div>
            
            <div class="review-form">
                <h3 class="section-title">Write a Review</h3>
                <form method="post" id="reviewForm">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id; ?>">
                    <div class="form-group">
                        <label for="msg">Your Review</label>
                        <textarea class="form-control" name="msg" id="msg" rows="5" required></textarea>
                    </div>
                    <button type="submit" id="review" name="review" class="btn-submit-review">Submit Review</button>
                </form>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>

    <script>
         
        // Review form submission
        $(document).ready(function() {
        // Mobile Menu Toggle (from template)
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                hamburger.querySelector('i').classList.toggle('fa-times');
            });
        }

        // Auto close alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
      
        
            $("#reviewForm").submit(function(e) {
                e.preventDefault();
                
                var msg = $("#msg").val();
                var p_id = $("#p_id").val();
                
                $.ajax({
                    url: "addreview.php",
                    type: "POST",
                    data: {p_id: p_id, msg: msg},
                    success: function(result) {
                        // Reload the page to show the new review
                        // location.reload();
                        if(result == 'unauth') {
                            window.location.href = 'index.php';
                        }else{
                            location.reload();
                        }
                        // console.log('result',result);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error submitting review:", error);
                    }
                });    
            }); 
        });
    </script>
</body>
</html>