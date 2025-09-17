<?php
include("aheader.php");
include("connect.php");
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
        .rent-section {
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

        /* Rent Table Container */
        .rent-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow-x: auto;
        }


        /* Table Styles */
        .rent-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .rent-table th, 
        .rent-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
        }

        .rent-table th {
            background-color: var(--secondary);
            color: var(--accent);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            position: sticky;
            top: 0;
        }

        .rent-table td {
            color: var(--text-secondary);
            vertical-align: middle;
        }

        .rent-table tr:hover td {
            color: var(--text-primary);
            background-color: rgba(100, 255, 218, 0.05);
        }

        /* Date Highlight */
        .date-cell {
            font-weight: 500;
            color: var(--accent);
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
        @media (max-width: 992px) {
            .rent-container {
                padding: 1.5rem;
            }
            
            .rent-table th, 
            .rent-table td {
                padding: 0.8rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 768px) {
            .breadcrumb {
                padding: 1rem;
            }
            
            .rent-section {
                padding: 1rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .section-title {
                font-size: 1.5rem;
            }
            
            .rent-table th, 
            .rent-table td {
                padding: 0.6rem;
                font-size: 0.8rem;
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
            <li class="breadcrumb-item active" aria-current="page">Rent</li>
        </ol>
    </nav> -->

    <!-- Rent Section -->
    <section class="rent-section">
        <h5 class="section-title">
            View Rent
        </h5>
        
        <div class="rent-container">
            <table class="rent-table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Customer</th>
                        <th>City</th>
                        <th>Address</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "select r.*,u.*,p.name as pname from rentmaster r, user u,product p where u.u_id=r.u_id and p.p_id=r.p_id";
                    $rs = mysqli_query($cn, $q);
                    while($row = mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php print $row['pname']; ?></td>
                        <td><?php print $row['name']; ?></td>
                        <td><?php print $row['city']; ?></td>
                        <td><?php print $row['address']; ?></td>
                        <td class="date-cell"><?php print $row['start_date']; ?></td>
                        <td class="date-cell"><?php print $row['end_date']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>