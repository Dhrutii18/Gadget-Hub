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

        /* Breadcrumbs */
        .breadcrumb-container {
            background-color: var(--secondary);
            padding: 1rem 5%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .breadcrumb {
            margin: 0;
            padding: 0;
            background-color: transparent;
        }

        .breadcrumb-item {
            color: var(--text-secondary);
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
            color: var(--text-primary);
        }


        /* Login Section */
        .login-section {
            min-height: calc(100vh - 180px);
            padding: 2rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            max-width: 500px;
            width: 100%;
        }

        .login-card {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2.5rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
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

        .error-message {
            color: var(--highlight);
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }

        .login-form {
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
            margin-top: 1rem;
        }

        .btn-login:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }
        .login-link {
    color: var(--text-secondary);
    font-size: 0.9rem;
}

.text-link {
    color: var(--accent);
    text-decoration: none;
    font-weight: 500;
    margin-left: 0.3rem;
    transition: all 0.3s ease;
}

.text-link:hover {
    color: var(--highlight);
    text-decoration: underline;
}

.text-link i {
    margin-right: 0.3rem;
}


        /* Responsive Design */
        @media (max-width: 768px) {
            .login-card {
                padding: 1.5rem;
            }
            
            .section-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .breadcrumb-container {
                padding: 0.8rem 5%;
            }
            
            .login-section {
                padding: 1.5rem 5%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <?php include("menu.php"); ?>
    
    
    <!-- Login Section -->
    <section class="login-section">
        <div class="login-container">
            <div class="login-card">
                <h2 class="section-title">Admin Login</h2>
                
                <?php if(isset($_GET['msg'])): ?>
                    <div class="error-message">Invalid Email or Password</div>
                <?php endif; ?>
                
                <form action="adminlogin_code.php" method="post" class="login-form">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required autocomplete="off"
                               pattern="[^@]+@[^@]+\.[a-zA-Z]{2,6}" title="Please enter a valid email address">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" id="password" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn-login">Login</button>
                    <div class="text-center" style="color: #fff;">
                        </div>
                </br>
                        <div class="login-link" style="color: var(--text-secondary);">
        
        <a href="index.php" class="text-link" style="color: var(--accent); text-decoration: none; font-weight: 500; margin-left: 0.3rem; transition: all 0.3s ease;">
            <i  style="margin-right: 0.3rem;"></i>User Login
        </a>
    </div>

                </form>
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

        
    </script>
</body>
</html>