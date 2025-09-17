<?php
include("connect.php");

if (!isset($_SESSION['u_id'])) {

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - Gadget Hub</title>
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

        .breadcrumb-item + .breadcrumb-item::before {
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

        /* Checkout Section Styles */
        .checkout-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }

        .checkout-container {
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
        header {
            background-color: var(--secondary);
            padding: 1rem -1%;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .checkout-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include("menu.php"); ?>
    <?php $ordertotal = intval($_SESSION['ordertotal']); ?>
    <?php $u_id = $_SESSION['u_id']; ?>

    <!-- Checkout Section -->
    <section class="checkout-section">
        <div class="checkout-container">
            <h3 class="section-title">Order</h3>
            
            <form id="cashForm" method="post" action="vcashcode.php">
                <div class="form-group">
                    <label for="orderId">Order ID</label>
                    <input type="text" class="form-control" id="orderId" name="orderId" value="<?php echo "ORDER".rand(111,999); ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="orderAmount">Order Amount</label>
                    <input type="text" class="form-control" id="orderAmount" name="orderAmount" value="<?php echo $ordertotal; ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="orderNote">Order Note</label>
                    <input type="text" class="form-control" id="orderNote" name="orderNote" placeholder="Enter order notes (e.g., Special instructions)" required>
                </div>
                
                <div class="form-group">
                    <label for="customerName">Full Name</label>
                    <input type="text" class="form-control" id="customerName" name="customerName" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="customerEmail">Email Address</label>
                    <input type="email" class="form-control" id="customerEmail" name="customerEmail" placeholder="Enter your email address" required>
                </div>
                
                <button type="submit" class="btn-submit">Complete Order</button>
            </form>
        </div>
    </section>

    <?php include("footer.php"); ?>

    <script>
        // Auto close alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>