<?php
include("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - Gadget Hub</title>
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

        /* Header Styles */
        header {
            background-color: var(--secondary);
            padding: 1rem 5%;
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

        /* Payment Section Styles */
        .payment-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }

        .payment-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }


        .section-title {
            font-size: 1.8rem;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .payment-container {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- header -->
    <?php 
    include("menu.php");
    $gtotal=intval($_SESSION['gtotal']);
    $u_id = isset($_SESSION['u_id']) ? $_SESSION['u_id'] : 0;

    $q="delete from rent_pending";
    mysqli_query($cn,$q);
    $q= "SELECT * FROM rentorder WHERE u_id = '$u_id'";
    $rs=mysqli_query($cn,$q);
    while($row=mysqli_fetch_array($rs)) {
        $r_id=$row['r_id'];
        $p_id=$row['p_id'];
        $start_date=$row['start_date'];
        $end_date=$row['end_date'];
        $u_id=$row['u_id'];
        $q="insert into rent_pending(r_id,p_id,start_date,end_date,u_id)values('$r_id','$p_id','$start_date','$end_date','$u_id')";
        mysqli_query($cn,$q);
    }
    ?>
    
    <!-- Payment Section -->
    <section class="payment-section">
        <div class="payment-container">
            <h2 class="section-title">Complete Your Booking</h2>
            
            <form id="redirectForm" method="post" action="rent_request.php">
                <div class="form-group">
                    <label>Rent ID:</label>
                    <input class="form-control" name="orderId" value="<?php echo"RENT".rand(111,999);?>" readonly />
                </div>
                
                <div class="form-group">
                    <label>Rent Amount:</label>
                    <input class="form-control" name="orderAmount" value="<?php echo $gtotal;?>" readonly />
                </div>
                
                <div class="form-group">
                    <label>Rent Note:</label>
                    <input class="form-control" name="orderNote" placeholder="Enter order note (e.g., Test order)" required />
                </div>    
                
                <div class="form-group">
                    <label>Name:</label>
                    <input class="form-control" name="customerName" placeholder="Enter your name (e.g., John Doe)" required />
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="customerEmail" placeholder="Enter your email (e.g., johndoe@example.com)" required />
                </div>
                
                <div class="form-group">
                    <label>Phone:</label>
                    <input type="tel" class="form-control" name="customerPhone" placeholder="Enter your phone number (e.g., 9876543210)" required />
                </div>
                
                <input type="hidden" class="form-control" name="orderCurrency" value="INR" />
                <input type="hidden" class="form-control" name="returnUrl" value="http://localhost/gadget_shop/rent_response.php" />
                <input type="hidden" class="form-control" name="appId" value="TEST1041276579bf61c30bb20b3d390e56721401" />
                <input type="hidden" class="form-control" name="notifyUrl" value="http://localhost/gadget_shop/rent_response.php" />
                
                <button type="submit" class="btn-submit" value="Pay">Proceed to Payment</button>
            </form>
        </div>
    </section>

    <?php include("footer.php"); ?>

    <script>
        // Mobile Menu Toggle
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                hamburger.querySelector('i').classList.toggle('fa-times');
            });
        }
    </script>
</body>
</html>