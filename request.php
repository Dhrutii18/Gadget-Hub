<?php include_once('connect.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Cashfree - Signature Generator</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body onload="document.frm1.submit()">


<?php 

$user_id = get_loggedin_id();
$q= "SELECT p_id,qty FROM addtocart WHERE reg_id = $user_id";		
$rs=mysqli_query($cn,$q);
$cartDetails=[];

if(mysqli_num_rows($rs) > 0 ) {
  while($row=mysqli_fetch_array($rs,MYSQLI_ASSOC)) {
    $cartDetails[] = $row;
  }
}
extract($_POST);
$order_number = $orderId;
$order_table_from = 'product';
$order_id = 0;
$insert_query = "INSERT INTO orders (user_id,order_number, order_table_from, order_amount, city, address) 
VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $cn->prepare($insert_query);
$stmt->bind_param("ississ",
$user_id,
$order_number,
$order_table_from,
$orderAmount,
$city,
$address
);
if ($stmt->execute()) {
  $order_id = $stmt->insert_id;
  if(isset($cartDetails) && is_array($cartDetails) && sizeof($cartDetails)) {
    foreach($cartDetails as $cart){
      // print_r($cart);
      $insert_query = "INSERT INTO order_items (order_id, product_id, qty) 
          VALUES (?, ?, ?)";
          $stmt = $cn->prepare($insert_query);
          $stmt->bind_param("iii",
          $order_id,
          $cart['p_id'],
          $cart['qty'],
          );
          $stmt->execute();
    }
  }
  
} else {
  echo "Error inserting order: " . $cn->error;
}


$mode = "TEST"; //<------------ Change to TEST for test server, PROD for production

  $secretKey = "cfsk_ma_test_6212cd74fa64ec04a46cc81513520fae_5181b7aa";
  $orderId = $orderId.'_'.$order_id;
  $postData = array( 
  "appId" => $appId, 
  "orderId" => $orderId, 
  "orderAmount" => $orderAmount, 
  "orderCurrency" => $orderCurrency, 
  "orderNote" => $orderNote, 
  "customerName" => $customerName, 
  "customerPhone" => $customerPhone,  
  "customerEmail" => $customerEmail,
  "returnUrl" => $returnUrl, 
  "notifyUrl" => $notifyUrl,
  "product"=>json_encode($cartDetails)
 
);
// echo $orderId; die;
ksort($postData);
$signatureData = "";
foreach ($postData as $key => $value){
    $signatureData .= $key.$value;
}
$signature = hash_hmac('sha256', $signatureData, $secretKey,true);
$signature = base64_encode($signature);

if ($mode == "PROD") {
  $url = "https://www.cashfree.com/checkout/post/submit";
} else {
  $url = "https://test.cashfree.com/billpay/checkout/post/submit";
}


?>
  <form action="<?php echo $url; ?>" name="frm1" method="post">
      <p>Please wait.......</p>
      <input type="hidden" name="signature" value='<?php echo $signature; ?>'/>
      <input type="hidden" name="orderNote" value='<?php echo $orderNote; ?>'/>
      <input type="hidden" name="orderCurrency" value='<?php echo $orderCurrency; ?>'/>
      <input type="hidden" name="customerName" value='<?php echo $customerName; ?>'/>
      <input type="hidden" name="customerEmail" value='<?php echo $customerEmail; ?>'/>
      <input type="hidden" name="customerPhone" value='<?php echo $customerPhone; ?>'/>
      <input type="hidden" name="orderAmount" value='<?php echo $orderAmount; ?>'/>
      <input type ="hidden" name="notifyUrl" value='<?php echo $notifyUrl; ?>'/>
      <input type ="hidden" name="returnUrl" value='<?php echo $returnUrl; ?>'/>
      <input type ="hidden" name="product" value='<?php echo json_encode($cartDetails); ?>'/>
      <input type="hidden" name="appId" value='<?php echo $appId; ?>'/>
      <input type="hidden" name="orderId" value='<?php echo $orderId; ?>'/>
      
      
  </form>
</body>
</html>
