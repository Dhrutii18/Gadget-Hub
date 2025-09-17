<?php
include_once("connect.php");
?>

<!DOCTYPE html>
<html lang="en">
<?php
if(isset($_GET['r_id']))
{
    $r_id=$_GET['r_id'];
    $qd="delete from rentorder where r_id='$r_id'";
    mysqli_query($cn,$qd);
}
?>

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book - Gadget Hub</title>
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

        /* Main Content Styles */
        .rent-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }

        .rent-container {
            max-width: 1200px;
            margin: 0 auto;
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
        

        /* Rent Table Styles */
        .rent-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background-color: var(--card-bg);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .rent-table th {
            background-color: var(--secondary);
            color: var(--accent);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        .rent-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
            color: var(--text-secondary);
        }

        .rent-table tr:last-child td {
            border-bottom: none;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-danger {
            background-color: #ff2d75;
            color: white;
            border: none;
        }

        .btn-danger:hover {
            background-color: transparent;
            color: #ff2d75;
            outline: 2px solid #ff2d75;
        }

        .btn-primary {
            background-color: var(--accent);
            color: var(--primary);
            border: none;
        }

        .btn-primary:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        .empty-cart {
            background-color: var(--card-bg);
            padding: 2rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }

        .empty-cart h3 {
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .total-row {
            font-weight: 600;
            color: var(--text-primary);
        }

        .checkout-row {
            background-color: var(--secondary);
        }

        .checkout-row td {
            text-align: center;
            padding: 1.5rem !important;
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


        /* Footer Styles */
        footer {
            background-color: var(--secondary);
            padding: 5rem 5% 2rem;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .rent-table {
                display: block;
                overflow-x: auto;
            }
            
            .rent-table th, 
            .rent-table td {
                padding: 0.8rem;
            }
            
            .product-img {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>

<body>
    <!-- header -->
    <?php include("menu.php"); ?>
    <?php
    $u_id = intval($_SESSION['u_id']); 
    ?>
    
    <!-- Rent Cart Section -->
    <section class="rent-section">
        <div class="rent-container">
            <h2 class="section-title">Your Rent Cart</h2>
            
            <div class="checkout-right">
                <?php
                $c=0;
                $gtotal=0;
                $total=1;
                $q="select r.*,p.* from rentorder r , product p where p.p_id=r.p_id and r.u_id=$u_id";
                $rs=mysqli_query($cn,$q);
                if (mysqli_num_rows($rs)>0){
                ?>
                <table class="rent-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Rent</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        while($row=mysqli_fetch_array($rs)) {
                            $total=$total+ $row['rent'];
                            $start_date=new DateTime($row['start_date']);
                            $end_date=new DateTime($row['end_date']);
                            $interval = date_diff($start_date, $end_date);
                            $days = $interval->days;
                            $days=$days+1;
                            $_SESSION["start_date"] =$row['start_date'];
                            $_SESSION["end_date"] = $row['end_date'];
                            $_SESSION["days"] = $days;
                            $total=$days * $row['rent'];   
                            $_SESSION["total"] = $total; 
                            $c++;
                    ?>
                        <tr>
                            <td><?php print $c;?></td>
                            <td>
                                <img src="<?php print $row['photo']?>" alt="<?php print $row['name']?>" class="product-img">
                            </td>
                            <td><?php print $row['name']?></td>
                            <td><?php print $row['start_date']?></td>
                            <td><?php print $row['end_date']?></td>
                            <td><?php print $days?></td>
                            <td>₹<?php print $total?></td>
                            <td>
                                <a href="bookrent.php?r_id=<?php print $row['r_id'];?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php
                        $gtotal=$gtotal+$total;
                        }
                    ?>
                        <tr class="total-row">
                            <td colspan="5"></td>
                            <td><strong>Total:</strong></td>
                            <td><strong>₹<?php print $gtotal;?></strong></td>
                            <td></td>
                        </tr>
                    <?php
                        $_SESSION['gtotal']=$gtotal;
                        $_SESSION['days']=$days;
                        $_SESSION['total']=$total;
                    ?>
                        <tr class="checkout-row">
                            <td colspan="8">
                                <a href="rentpayment.php" class="btn btn-primary">Proceed to Payment</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <?php
                } else {
                ?>
                <div class="empty-cart">
                    <h3>Your Rent Cart is Empty</h3>
                    <p>Browse our products to add items to your rent cart</p>
                </div>
                <?php
                }
                ?>   
            </div>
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