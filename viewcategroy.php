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
    <title>Categroy - Gadget Hub</title>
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

        /* Main Content */
        .main-container {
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

        /* Table Container */
        .table-container {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }


        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-primary);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        }

        th {
            background-color: var(--secondary);
            color: var(--accent);
            font-weight: 600;
        }

        tr:hover {
            background-color: rgba(100, 255, 218, 0.05);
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




        /* Action Links */
        .action-link {
            color: var(--accent);
            text-decoration: none;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .action-link:hover {
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .action-link.delete {
            color: var(--highlight);
        }

        .action-link.delete:hover {
            color: #ff6b9d;
        }

        /* Add New Button */
        .btn-add-new {
            display: block;
            width: 200px;
            margin: 0 auto 2rem;
            padding: 0.8rem;
            background-color: var(--accent);
            color: var(--primary);
            border: none;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
        }

        .btn-add-new:hover {
            background-color: transparent;
            color: var(--accent);
            outline: 2px solid var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(100, 255, 218, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .table-container {
                padding: 1.5rem;
            }
            
            th, td {
                padding: 0.8rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 1.8rem;
            }
            
            .table-container {
                padding: 1rem;
            }
            
            th, td {
                padding: 0.6rem;
            }
            
            .action-link {
                margin: 0 0.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <section class="main-container">
        <h3 class="section-title">View Categories</h3>
        
        <a href="add_category.php" class="btn-add-new">
            <i class="fas fa-plus"></i> Add New Category
        </a>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q="select * from category";
                    $rs=mysqli_query($cn,$q);
                    while($row=mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php print $row['cname']; ?></td>
                        <td>
                            <a href="edit_category.php?c_id=<?php print $row['c_id']; ?>" class="action-link" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="viewcategroy.php?c_id=<?php print $row['c_id']; ?>" class="action-link delete" title="Delete" onclick="return confirm('Are you sure you want to delete this category?');">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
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