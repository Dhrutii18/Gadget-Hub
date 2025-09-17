<?php
include("aheader.php");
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
        }

        .breadcrumb-item.active {
            color: var(--text-primary);
        }

        /* Dropdown Styles */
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
    </style>
</head>
<body>
    <!-- Category Section -->
    <section class="category-section">
        <div class="category-card">
            <h2 class="section-title">Add Category</h2>
            
            <form action="addcat_code.php" method="post" class="category-form">
                <div class="form-group">
                    <label for="cname">Category Name</label>
                    <input type="text" class="form-control" name="cname" id="cname" 
                           pattern="[a-zA-Z ]*$" title="Only letters and spaces allowed" required>
                </div>
                <button type="submit" class="btn-add">Add</button>
            </form>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>