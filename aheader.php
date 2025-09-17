<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadget Hub - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        }

        /* Header Styles */
        header {
            background-color: var(--secondary);
            padding: 1rem 5%;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 2;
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
        }

        .nav-container {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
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
            padding: 0.5rem 0;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .dropdown-menu {
            background-color: var(--card-bg);
            border: 1px solid var(--accent);
            border-radius: 5px;
            padding: 0.5rem 0;
            min-width: 200px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1001;
            display: none;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }

        .dropdown-item {
            color: var(--text-primary);
            padding: 0.5rem 1.5rem;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
        }

        .dropdown-item:hover {
            background-color: var(--secondary);
            color: var(--accent);
        }

        .hamburger {
            display: none;
            cursor: pointer;
            color: var(--text-primary);
            font-size: 1.5rem;
            z-index: 2;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .nav-links {
                gap: 1rem;
            }
        }

        @media (max-width: 992px) {
            .nav-container {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background-color: var(--secondary);
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 2rem;
                transition: all 0.5s ease;
                z-index: 999;
                transform: none;
            }

            .nav-container.active {
                left: 0;
            }

            .nav-links {
                flex-direction: column;
                align-items: center;
            }

            .dropdown-menu {
                position: static;
                transform: none;
                margin-top: 0.5rem;
                box-shadow: none;
                background-color: transparent;
                border-left: 2px solid var(--accent);
                border-top: none;
                border-right: none;
                border-bottom: none;
                display: none;
            }

            .dropdown:hover .dropdown-menu {
                display: none;
            }

            .dropdown.active .dropdown-menu {
                display: block;
            }

            .hamburger {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="navbar">
            <div class="logo">
                <i class="fas fa-robot"></i>
                <h1>Gadget Hub - Admin</h1>
            </div>
            
            <div class="nav-container" id="navContainer">
                <ul class="nav-links" id="navLinks">
                    <li><a href="adminhome.php">Home</a></li>
                    
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Category <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <a href="add_category.php" class="dropdown-item">Add Category</a>
                            <a href="viewcategroy.php" class="dropdown-item">View Categories</a>
                        </div>
                    </li>
                    
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle">Product <i class="fas fa-chevron-down"></i></a>
                        <div class="dropdown-menu">
                            <a href="add_product.php" class="dropdown-item">Add Product</a>
                            <a href="viewproduct.php" class="dropdown-item">View Products</a>
                        </div>
                    </li>
                    
                    <li><a href="viewuser.php">Users</a></li>
                    <li><a href="viewfeedback.php">Feedback</a></li>
                    <li><a href="vieworder.php">Orders</a></li>
                    <!-- <li><a href="viewrent.php">Rentals</a></li> -->
                    <li><a href="logout.php" class="text-danger">Logout</a></li>
                </ul>
            </div>
            
            <div class="hamburger" id="hamburger">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <script>
        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const navContainer = document.getElementById('navContainer');
        const dropdowns = document.querySelectorAll('.dropdown');

        hamburger.addEventListener('click', () => {
            navContainer.classList.toggle('active');
            const icon = hamburger.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Dropdown functionality for mobile
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        });

        // Close dropdowns when clicking outside (desktop)
        document.addEventListener('click', (e) => {
            if (window.innerWidth > 992 && !e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.style.display = 'none';
                });
            }
        });

        // Show dropdown on hover (desktop)
        if (window.innerWidth > 992) {
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', () => {
                    dropdown.querySelector('.dropdown-menu').style.display = 'block';
                });
                
                dropdown.addEventListener('mouseleave', () => {
                    dropdown.querySelector('.dropdown-menu').style.display = 'none';
                });
            });
        }
    </script>
</body>
</html>