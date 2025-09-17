<?php
include("connect.php");

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email =trim($_POST['email']);
    $password = trim($_POST['password']);

    $q = "SELECT * FROM user WHERE email = ?";
    $stmt = $cn->prepare($q);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $rs = $stmt->get_result();

    if ($rs->num_rows == 1) {
        $row = $rs->fetch_assoc();
      if (password_verify($password, $row['password'])) {
            $_SESSION['u_id'] = $row['u_id'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['name'] = $row['name'];

            $response['success'] = true;
            $response['message'] = 'Login successful!';
        } else {
            $response['message'] = 'Incorrect password!';
        }
    } else {
        $response['message'] = 'Email not found!';
    }
}

echo json_encode($response);
exit;
?>