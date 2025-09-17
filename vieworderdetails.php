<?php
include("connect.php");
include("aheader.php");

$order_id = isset($_REQUEST['orderid']) ? $_REQUEST['orderid'] : 0;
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
            padding: 1rem;
            border-radius: 5px;
            margin: 1rem 5%;
        }

        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }

        /* Main Content */
        .order-section {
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

        /* Order Table */
        .order-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow-x: auto;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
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
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
        }

        td {
            color: var(--text-secondary);
        }

        tr:hover td {
            color: var(--text-primary);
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


        /* Responsive Design */
        @media (max-width: 768px) {
            .breadcrumb {
                margin: 1rem;
            }
            
            .order-section {
                padding: 1rem;
            }
            
            .order-container {
                padding: 1rem;
            }
            
            th, td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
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
    <!-- <nav class="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Orders</li>
        </ol>
    </nav> -->

    <!-- Order Section -->

    <?php 
    $q = "select order_table_from from orders  WHERE id = '$order_id' LIMIT 1";
    $rs = mysqli_query($cn, $q);
    $order_obj = mysqli_fetch_array($rs);
    $order_table_from = isset($order_obj['order_table_from']) ? $order_obj['order_table_from'] : 'product';
    ?>
    <section class="order-section">
        <h5 class="section-title">
            View Orders Details
        </h5>
        <a href="vieworder.php">Back</a>
        <div class="order-container">
            <table>
                <thead>
                    <tr>
                        <th>Product </th>
                        <?php if($order_table_from == 'rent') { ?>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <?php  }else{ ?>
                        <th>Qty</th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "select oi.*,p.name as product_name from order_items oi INNER JOIN product p ON p.p_id = oi.product_id WHERE order_id = '$order_id' ORDER BY oi.id DESC";
                    $rs = mysqli_query($cn, $q);
                    $cnt = mysqli_num_rows($rs);
                    while($row = mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php print $row['product_name']; ?></td>
                        <?php if($order_table_from == 'product') { ?>
                            <td><?php print $row['qty']; ?></td>
                        <?php }else{ ?>
                            <td><?php print date('d-M-Y',strtotime($row['start_date'])); ?></td>
                            <td><?php print date('d-M-Y',strtotime($row['end_date'])); ?></td>
                            <?php } ?>

                    </tr>
                    <?php } ?>
                    <?php  
                    if ($cnt == 0) { ?>
                    <tr>
                        <td colspan="2">No Product Found!!</td>
                    </tr>
                   <?php  } ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>
</html>