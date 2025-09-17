<?php
include("connect.php");
include("aheader.php");

if(isset($_GET['f_id'])) {
    $f_id=$_GET['f_id'];
    $qd="delete from feedback where f_id='$f_id'";
    mysqli_query($cn,$qd);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View feedback- Gadget Hub</title>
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


        /* Main Content */
        .feedback-container {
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

        /* Feedback Table */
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

        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-primary);
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(136, 146, 176, 0.2);
            vertical-align: top;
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

        /* Message cell styling */
        .message-cell {
            white-space: normal;
            word-break: break-word;
            max-width: 400px;
        }

        /* Action Links */
        .action-link {
            color: var(--accent);
            text-decoration: none;
            margin: 0 0.3rem;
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
            
            .message-cell {
                max-width: 300px;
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
            }
            
            tr {
                display: block;
                margin-bottom: 1rem;
                border-bottom: 2px solid var(--accent);
            }
            
            td::before {
                content: attr(data-label);
                font-weight: bold;
                display: inline-block;
                width: 120px;
                color: var(--accent);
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
            <li class="breadcrumb-item active" aria-current="page">Feedback</li>
        </ol>
    </nav> -->

    <!-- Main Content -->
    <section class="feedback-container">
        <h3 class="section-title">View Feedback</h3>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $q="select *, DATE_FORMAT(date, '%Y-%m-%d') as formatted_date from feedback";
                    $rs=mysqli_query($cn,$q);
                    while($row=mysqli_fetch_array($rs)) {
                    ?>
                    <tr>
                        <td data-label="Name"><?php print htmlspecialchars($row['name']); ?></td>
                        <td data-label="Email"><?php print htmlspecialchars($row['email']); ?></td>
                        <td class="message-cell" data-label="Message"><?php print nl2br(htmlspecialchars($row['msg'])); ?></td>
                        <td data-label="Date"><?php print $row['formatted_date']; ?></td>
                        <td data-label="Actions">
                            <a href="viewfeedback.php?f_id=<?php print $row['f_id']; ?>" class="action-link delete" title="Delete" onclick="return confirm('Are you sure you want to delete this feedback?');">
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

</body>
</html>