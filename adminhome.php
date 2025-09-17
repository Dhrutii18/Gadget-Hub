<?php
include("connect.php");
include("aheader.php");

if(isset($_GET['c_id'])) {
    $c_id=$_GET['c_id'];
    $qd="delete from category where c_id='$c_id'";
    mysqli_query($cn,$qd);
}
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

        /* Breadcrumbs */
        .breadcrumb {
            background-color: var(--secondary);
            padding: 1rem 5%;
            margin: 0;
            border-radius: 0;
            list-style: none;
            display: flex;
            flex-wrap: wrap;
        }

        .breadcrumb-item {
            margin-right: 0.5rem;
        }

        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--text-primary);
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }


        /* Main Content */
        .dashboard-container {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 2rem;
            color: var(--accent);
            position: relative;
            padding-bottom: 0.5rem;
            text-align: center;
        }

        .section-title span {
            color: var(--highlight);
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--accent);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            transition: all 0.3s ease;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }


        .stat-icon {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .stat-title {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .quick-link {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(136, 146, 176, 0.1);
        }

        .quick-link:hover {
            background-color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(100, 255, 218, 0.1);
            border-color: var(--accent);
        }

        .quick-link i {
            font-size: 1.8rem;
            color: var(--accent);
            margin-bottom: 1rem;
            display: block;
        }
        .dropdown-menu {
            background-color: var(--primary) !important; /* Set to primary color */
            border: 1px solid var(--accent) !important;
            color: var(--text-primary) !important;
        }
        
        .dropdown-item {
            color: var(--text-primary) !important;
        }
        
        .dropdown-item:hover {
            background-color: var(--secondary) !important;
            color: var(--accent) !important;
        }

        /* Category Section */
        .category-section {
            min-height: calc(100vh - 150px);
            padding: 2rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .category-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            max-width: 600px;
            width: 100%;
        }


        .section-title {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
            position: relative;
            padding-bottom: 0.5rem;
            text-align: center;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background-color: var(--accent);
        }

        .category-form {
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

        .btn-add {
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

        .btn-add:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        @media (max-width: 768px) {
            .category-card {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .stat-card {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Breadcrumbs -->
    <!-- <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="admin_dashboard.php">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav> -->

    <!-- Main Content -->
    <section class="dashboard-container">
        <h3 class="section-title">Admin Dashboard</h3>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h4 class="stat-title">Total Categories</h4>
                <div class="stat-value">
                    <?php 
                    $q="Select * from category";
                    $rs=mysqli_query($cn,$q);
                    $cat=mysqli_num_rows($rs);
                    print $cat;
                    ?>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h4 class="stat-title">Total Products</h4>
                <div class="stat-value">
                    <?php 
                    $qp="Select * from product";
                    $rsp=mysqli_query($cn,$qp);
                    $product=mysqli_num_rows($rsp);
                    print $product;
                    ?>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="stat-title">Total Users</h4>
                <div class="stat-value">
                    <?php 
                    $qu="Select * from user";
                    $rsu=mysqli_query($cn,$qu);
                    $user=mysqli_num_rows($rsu);
                    print $user;
                    ?>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h4 class="stat-title">Total Orders</h4>
                <div class="stat-value">
                    <?php 
                    $qo="Select * from ordermaster";
                    $rso=mysqli_query($cn,$qo);
                    $order=mysqli_num_rows($rso);
                    print $order;
                    ?>
                </div>
            </div>
        </div>
        
        <div class="quick-links">
            <a href="viewcategroy.php" class="quick-link">
                <i class="fas fa-tags"></i>
                Manage Categories
            </a>
            <a href="viewproduct.php" class="quick-link">
                <i class="fas fa-box-open"></i>
                Manage Products
            </a>
            <a href="viewuser.php" class="quick-link">
                <i class="fas fa-users"></i>
                Manage Users
            </a>
            <a href="vieworder.php" class="quick-link">
                <i class="fas fa-shopping-cart"></i>
                View Orders
            </a>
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