<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
// session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "gadgets_db";

// $cn = mysqli_connect($servername, $username,$password, $database,3308);
// echo "<pre>";print_r($cn);die;
$cn = new mysqli($servername, $username, $password, $database,3310);

if ($cn->connect_error) {
  die("Connection failed: " . $cn->connect_error);
}
$cn->set_charset("utf8");


function get_loggedin_id() {
  return isset($_SESSION['u_id']) ? $_SESSION['u_id'] : 0;
}
//   try {
//   $cn = new PDO("mysql:host=$servername;dbname=gadget_db", $username, $password);
//$cn = new PDO("mysql:host=localhost;port=3307;dbname=gadget_db", $username, $password);
//echo "hello";die;die;
  // set the PDO error mode to exception
  //$cn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//   echo "Connected successfully";
//} //catch(PDOException $e) {
  //echo "Connection failed: " . $e->getMessage();
//}
?>
