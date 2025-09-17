<?php
include("connect.php");
include("aheader.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View user - Gadget Hub</title>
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
        .users-container {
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

        /* Users Table */
        .table-container {
            background-color: var(--card-bg);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow-x: auto;
            max-width: 1200px;
            margin: 0 auto;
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



        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-primary);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
            vertical-align: top; /* Changed from middle to top for better address display */
        }

        th {
            background-color: var(--secondary);
            color: var(--accent);
            font-weight: 600;
            text-transform: capitalize;
        }

        tr:hover {
            background-color: rgba(100, 255, 218, 0.05);
        }

        /* Address styling to appear on next line */
        .address-cell {
            white-space: normal !important;
            word-break: break-word;
        }

        /* Other cells to stay in one line */
        td:not(.address-cell) {
            white-space: nowrap;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            table {
                display: block;
                overflow-x: auto;
            }
        }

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
                display: block;
                width: 100%;
                white-space: normal !important;
            }
            
            tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 2px solid var(--accent);
            }
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <section class="users-container">
        <h3 class="section-title">View Users</h3>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Birthdate</th>
                        <th>City</th>
                        <th>Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q = "SELECT *, DATE_FORMAT(birthdate, '%Y-%m-%d') AS formatted_birthdate FROM user";
                    $rs = mysqli_query($cn, $q);
                    while($row = mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td><?php print htmlspecialchars($row['name']); ?></td>
                        <td><?php print htmlspecialchars($row['email']); ?></td>
                        <td><?php print $row['formatted_birthdate']; ?></td>
                        <td><?php print htmlspecialchars($row['city']); ?></td>
                        <td class="address-cell"><?php print nl2br(htmlspecialchars($row['address'])); ?></td>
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