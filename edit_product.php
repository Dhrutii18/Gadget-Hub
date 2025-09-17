<?php
include("connect.php");
include("aheader.php");


$p_id=$_GET['p_id'];
$q="select * from product where p_id=$p_id";
$rs=mysqli_query($cn,$q);
$row=mysqli_fetch_array($rs);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit product - Gadget Hub</title>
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
            background-color: var(--card-bg);
            padding: 1rem 5%;
            margin: 0;
            border-radius: 0;
        }

        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--highlight);
            transform: translateX(2px);
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }

        /* Main Content */
        .product-section {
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

        /* Form Container */
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
        }


        /* Form Styles */
        .product-form {
            margin-top: 1.5rem;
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

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364ffda' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px 12px;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            padding: 0.8rem 1rem;
            background-color: var(--secondary);
            border: 1px solid rgba(136, 146, 176, 0.3);
            border-radius: 5px;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            border-color: var(--accent);
            color: var(--text-primary);
        }

        .file-input-label i {
            margin-right: 10px;
            color: var(--accent);
        }

        .btn-update {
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

        .btn-update:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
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



        /* Responsive Design */
        @media (max-width: 768px) {
            .breadcrumb {
                padding: 1rem;
            }
            
            .product-section {
                padding: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Breadcrumbs -->
    <!-- <nav aria-label="breadcrumb" class="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Edit Product</li>
        </ol>
    </nav> -->

    <!-- Product Section -->
    <section class="product-section">
        <h5 class="section-title">
                Product
        </h5>
        
        <div class="form-container">
            <form action="editproduct_code.php" method="post" enctype="multipart/form-data" class="product-form">
                <input type="hidden" name="p_id" value="<?php print $p_id?>">
                
                <div class="form-group">
                    <label for="contactusername">Product Name</label>
                    <input value="<?php print $row['name'];?>" type="text" class="form-control" pattern="[a-zA-Z0-9 ]*$" name="name" id="contactusername" required>
                </div>
                
                <div class="form-group">
                    <label for="contactemail">Category</label>
                    <select name="c_id" class="form-control" id="contactemail" required>
                        <?php
                        $q1="select * from category";
                        $rs1=mysqli_query($cn,$q1);
                        while($row1=mysqli_fetch_array($rs1)) {
                        ?>
                        <option value="<?php print $row1[0];?>"><?php print $row1[1];?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Product Image</label>
                    <div class="file-input-wrapper">
                        <label class="file-input-label">
                            <i class="fas fa-image"></i>
                            <span><?php print $row['photo'];?></span>
                        </label>
                        <input type="file" name="photo" class="form-control" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="contactcomment">Product Details</label>
                    <textarea class="form-control" name="detail" rows="5" id="contactcomment" required><?php print $row['detail'];?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="contactusername">Price</label>
                    <input value="<?php print $row['price'];?>" type="text" pattern="[0-9]*$" name="price" class="form-control" id="contactusername" required>
                </div>
                
                <button type="submit" class="btn-update">Update Product</button>
            </form>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>