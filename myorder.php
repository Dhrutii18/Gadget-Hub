<?php include("connect.php"); ?>
<!DOCTYPE html>
<html lang="en">
<?php
include("menu.php");

if (!isset($_SESSION['u_id'])) {
    header("Location:userlogin.php");
}
?>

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

        /* Breadcrumbs */

        /* Orders Section */
        .orders-section {
            min-height: calc(100vh - 180px);
            padding: 2rem 5%;
        }

        .orders-container {
            max-width: 1200px;
            margin: 0 auto;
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
            width: 50px;
            height: 3px;
            background-color: var(--accent);
        }

        .orders-table-container {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow-x: auto;
        }


        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .orders-table th {
            background-color: var(--secondary);
            color: var(--accent);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            position: sticky;
            top: 0;
        }

        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
            color: var(--text-secondary);
        }

        .orders-table tr:last-child td {
            border-bottom: none;
        }

        .orders-table tr:hover td {
            background-color: rgba(100, 255, 218, 0.05);
        }

        .product-image {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 5px;
            background-color: var(--secondary);
            transition: transform 0.3s ease;
        }

        .product-image:hover {
            transform: scale(1.1);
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
            .orders-table-container {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
            
            .orders-table th, 
            .orders-table td {
                padding: 0.8rem;
                font-size: 0.9rem;
            }
            
            .product-image {
                width: 60px;
                height: 60px;
            }
        }

        @media (max-width: 576px) {
            .breadcrumb-container {
                padding: 0.8rem 5%;
            }
            
            .orders-section {
                padding: 1.5rem 5%;
            }
        }
    </style>
</head>

<body>
    <!-- Breadcrumbs -->
    </div>

    <!-- Orders Section -->
    <section class="orders-section">
        <!-- <div class="orders-container">
            <h2 class="section-title">My Orders</h2>
            
            <div class="orders-table-container">
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Sr No</th>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Photo</th>
                            <th>Quantity</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $c = 0;
                        $u_id = $_SESSION['u_id'];
                        $q = "SELECT o.p_id, o.qty, p.name, p.detail, p.photo, p.price 
                              FROM ordermaster o 
                              JOIN product p ON o.p_id=p.p_id 
                              WHERE u_id='$u_id'";
                        $rs = mysqli_query($cn, $q);
                        while ($row = mysqli_fetch_array($rs)) {
                            $c++;
                        ?>
                            <tr>
                                <td><?php print $c; ?></td>
                                <td><?php print $row['p_id'] ?></td>
                                <td><?php print $row['name'] ?></td>
                                <td>
                                    <img src="<?php print $row['photo'] ?>" alt="<?php print $row['name'] ?>" class="product-image">
                                </td>
                                <td><?php print $row['qty'] ?></td>
                                <td>₹<?php print $row['price'] ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div> -->

        <div class="orders-container">
        <div class="orders-table-container">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order Number</th>
                        <th>Payment Mode</th>
                        <!-- <th>Customer</th>
                        <th>Email</th> -->
                        <!-- <th>City</th>
                        <th>Address</th> -->
                        <th>Order Amount</th>
                        <th>Status</th>
                        <th>Order Type</th>
                        <th>Transaction ID</th>
                        <th>View Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $user_id = get_loggedin_id();
                    $q = "select o.*,u.name as name,u.email from orders o INNER JOIN user u ON u.u_id = o.user_id WHERE user_id = '$user_id' ORDER BY o.id DESC";
                    $rs = mysqli_query($cn, $q);
                    while($row = mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php print $row['order_number']; ?></td>
                        <td><?php print $row['payment_mode']; ?></td>
                        <!-- <td><?php print $row['name']; ?></td> -->
                        <!-- <td><?php print $row['email']; ?></td> -->
                        <!-- <td><?php print $row['city']; ?></td>
                        <td><?php print $row['address']; ?></td> -->
                        <td><?php print $row['order_amount']; ?></td>
                        <td><?php print $row['status']; ?></td>
                        <td><?php print $row['order_table_from']; ?></td>
                        <td><?php print $row['payment_transaction_id']; ?></td>
                        <td><a href="myorderdetails.php?orderid=<?php echo $row['id'] ?>">View Details</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
                    </div>
    </section>

    <?php include("footer.php"); ?>

    <script>
        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        if (hamburger && navLinks) {
            hamburger.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                const icon = hamburger.querySelector('i');
                icon.classList.toggle('fa-bars');
                icon.classList.toggle('fa-times');
            });
        }

        // Auto close alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>