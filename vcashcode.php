<!DOCTYPE html>
<html>
<head>
	
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<style>
    body {
      background-color: #f4f6f8;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .message-card {
      background-color: #ffffff;
      padding: 30px 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      max-width: 450px;
      text-align:center;
	 
    }

    .message-card h2 {
      color: #2ecc71;
      margin-bottom: 20px;
    }

    .message-card p {
      font-size: 16px;
      color: #333;
      line-height: 1.6;
    }

    .checkmark {
      font-size: 48px;
      color: #2ecc71;
      margin-bottom: 15px;
    }

	.home-btn {
      display: inline-block;
      background-color: #2ecc71;
      color: #fff;
      text-decoration: none;
      padding: 10px 25px;
      border-radius: 8px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .home-btn:hover {
      background-color: #27ae60;
    }
  </style>
</head>
<body>
	

	<?php  
	
	session_start();
	$u_id = $_SESSION['u_id'];
	
	 
	    	include("connect.php");
			$q= "SELECT * FROM addtocart a JOIN user u ON a.reg_id = u.u_id";		
			$rs=mysqli_query($cn,$q);
			while($row=mysqli_fetch_array($rs))
			{
				$reg_id=$row['reg_id'];
				
				$p_id=$row['p_id'];
				$qty=$row['qty'];
				$name = $row['name'];
   				$city = $row['city'];
    			$address = $row['address'];
                echo $reg_id, $p_id; 
				$q="insert into ordermaster(name,city,address,p_id,qty,u_id,payment_mode)values('$name','$city','$address','$p_id','$qty','$reg_id','COD')";
				mysqli_query($cn,$q);
			}
			$qd="DELETE FROM addtocart WHERE reg_id ='$u_id'";
			mysqli_query($cn,$qd);
	       
	 
	 ?>
	<div class="container mx-auto"> 
	<div class="message-card">
    <div class="checkmark">✔️</div>
    <h2>Order Placed Successfully!</h2>
    <p>Thank you for your order. Your Cash on Delivery request has been confirmed.<br>
    We’ll notify you when your package is out for delivery.<br>
    Please keep the payment ready upon arrival.</p>
	<a href="index.php" class="home-btn">Go to Home</a>
  </div>
	<!-- <div class="panel panel-danger">
	
	  <div class="panel-body">
	  	 <div class="container"> 
	 		<table class="table table-hover">
			  
			    
			      <tr>
			        <td>Order Placed Successfully</td>
			      
			      </tr>
			      
				  <tr >
					<td  align="center"><button style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;"
    				onclick="window.location.href='index.php'"> Go to Home</td>
				  </tr>
			    
			</table>
	
	  </div>	
	</div>	 -->
	</div>
	
	

</body>
</html>



