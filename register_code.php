<?php
include("connect.php");

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate inputs
        $required = ['name', 'email', 'password', 'birthdate', 'city', 'address'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                throw new Exception(ucfirst($field) . ' is required!');
            }
        }

        $email = trim($_POST['email']);
        $password = trim($_POST['password']);

        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format!');
        }

        // Check if email exists
        $check_query = "SELECT email FROM user WHERE email = ?";
        $stmt = $cn->prepare($check_query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            throw new Exception('Email already registered!');
        }
       // $stmt->close();

        // if (mysqli_stmt_num_rows($stmt) > 0) {
        //     throw new Exception('Email already registered!');
        // }

        // Hash password securely
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        if ($hashed_password === false) {
            throw new Exception('Failed to hash password!');
        }

        // Insert user
        $insert_query = "INSERT INTO user (name, email, password, birthdate, city, address) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $cn->prepare($insert_query);
        $stmt->bind_param("ssssss",
            $_POST['name'],
            $email,
            $hashed_password,
            $_POST['birthdate'],
            $_POST['city'],
            $_POST['address']
        );

        if (!$stmt->execute()) {
            throw new Exception('Registration failed: ' . $stmt->error);
        }
       // $stmt->close();

        $response = [
            'success' => true,
            'message' => 'Registration successful!'
        ];

    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        $cn->close();
    }
}

echo json_encode($response);
exit;
?>