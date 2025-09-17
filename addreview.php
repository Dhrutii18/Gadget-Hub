<?php     include("connect.php");
    if(!isset($_SESSION['u_id'])) {
        echo 'unauth';die;
    }
    if(isset($_POST['p_id']))
        $p_id=$_POST['p_id'];
    if(isset($_POST['msg']))
        $msg=$_POST['msg'];
    $date = date("Y-m-d H:i:s");
    //echo $msg;

    $user_id = get_loggedin_id();
$q="insert into reviews()values('$date','$p_id','$msg')";
$query=mysqli_query($cn,$q);

$insert_query = "INSERT INTO reviews (revdate,p_id, user_id,msg) 
VALUES (?, ?, ?, ?)";
$stmt = $cn->prepare($insert_query);
$stmt->bind_param("siis",
$date,
$p_id,
$user_id,
$msg,
);

if (!$stmt->execute()) {
    throw new Exception('Registration failed: ' . $stmt->error);
}else{
    echo "success";
}

?>