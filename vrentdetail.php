<?php
include("connect.php");
include("menu.php");

if (!isset($_SESSION['u_id'])) {
    // @header("location:userlogin.php");
    echo "<script>window.location.href = 'index.php'</script>";
}

$p_id = $_GET['p_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rent Details - Gadget Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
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

        /* Product Section */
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

        /* Product Images */
        .product-images {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 400px;
            position: relative;
        }

        .product-image-main {
            max-width: 100%;
            max-height: 350px;
            object-fit: contain;
        }

        /* Product Details */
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

        /* Scrollable Description */
        .description-container {
            max-height: 200px;
            overflow-y: auto;
            margin-bottom: 2rem;
            padding-right: 1rem;
        }

        .description-container::-webkit-scrollbar {
            width: 6px;
        }

        .description-container::-webkit-scrollbar-track {
            background: var(--secondary);
        }

        .description-container::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 3px;
        }

        .product-description {
            line-height: 1.6;
            color: var(--text-secondary);
        }

        /* Rent Form */
        .rent-form {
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

        /* Reviews Section */
        .reviews-section {
            max-width: 1200px;
            margin: 3rem auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .reviews-container {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            height: 500px;
            overflow-y: auto;
        }


        .reviews-container::-webkit-scrollbar {
            width: 8px;
        }

        .reviews-container::-webkit-scrollbar-track {
            background: var(--secondary);
        }

        .reviews-container::-webkit-scrollbar-thumb {
            background: var(--accent);
            border-radius: 4px;
        }

        .review-form {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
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

        .reviewer-name {
            color: var(--accent);
            font-size: 0.9rem;
            margin-top: 0.5rem;
            font-style: italic;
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
                    <div class="product-price">Rent: ₹<?php print $row['rent']; ?></div>
                    
                    <div class="description-container">
                        <h3>Description</h3>
                        <div class="product-description">
                            <p><?php print $row['detail']; ?></p>
                        </div>
                    </div>
                    
                    <form action="bookrent_code.php" method="post" class="rent-form">
                        <input type="hidden" name="p_id" value="<?php print $p_id; ?>">
                        <div class="form-group">
                            <label for="start_date">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required>
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required>
                        </div>
                        <button type="submit" name="btn" class="btn-submit">Book Now</button>
                    </form>
                </div>
            <?php } ?>
        </div>
        
        <!-- Reviews Section -->
        <div class="reviews-section">
            <div class="reviews-container">
                <h3 class="section-title">Customer Reviews</h3>
                <?php
                $q = "select r.*, u.name as user_name from reviews r LEFT JOIN user u ON u.u_id = r.user_id where r.p_id='$p_id' ORDER BY r.r_id DESC";
                $data = mysqli_query($cn, $q);
                while ($row = mysqli_fetch_array($data)) { 
                ?>
                    <div class="review-item">
                        <p class="review-text"><?php print $row['msg']; ?></p>
                        <?php if(isset($row['user_name']) && $row['user_name'] != '') { ?>
                            <p class="reviewer-name">- <?php print ucfirst(strtolower($row['user_name'])); ?></p>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
            
            <div class="review-form">
                <h3 class="section-title">Write a Review</h3>
                <form method="post" id="reviewForm">
                    <input type="hidden" name="p_id" id="p_id" value="<?php echo $p_id; ?>">
                    <div class="form-group">
                        <label for="msg">Your Review</label>
                        <textarea class="form-control" name="msg" id="msg" rows="5" required></textarea>
                    </div>
                    <button type="submit" id="review" name="review" class="btn-submit">Submit Review</button>
                </form>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>

    <script>
        $(document).ready(function() {
            // Review form submission
            $("#reviewForm").submit(function(e) {
                e.preventDefault();
                
                var msg = $("#msg").val();
                var p_id = $("#p_id").val();
                
                $.ajax({
                    url: "addreview.php",
                    type: "POST",
                    data: {p_id: p_id, msg: msg},
                    success: function(result) {
                        location.reload();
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