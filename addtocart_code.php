<?php
include("connect.php");

if (get_loggedin_id() == 0) {
    echo "<script>window.location.href = 'index.php'</script>"; die;
}
$p_id=$_POST['p_id'];
$qty=$_POST['qty'];
$reg_id=$_SESSION['u_id'];
$q="insert into addtocart(p_id,reg_id,qty)values('$p_id','$reg_id','$qty')";
mysqli_query($cn,$q);
print $q;

header("location:vcart.php");
?>