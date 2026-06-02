<?php 
 
// Product Details 
$itemNumber = "DP".rand(123345,999999); 
$itemName = "Demo Product"; 
$itemPrice = 75;  
$currency = "USD"; 
 
/* PayPal REST API configuration 
 * You can generate API credentials from the PayPal developer panel. 
 * See your keys here: https://developer.paypal.com/dashboard/ 
 */ 
define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production 
define('PAYPAL_SANDBOX_CLIENT_ID', 'AfavUjV2jqxOoHHZkkhr3Ex-juRaSWhsG_XnXW_CukiWxNAUQlPGQ6wdfMRkPeQm9mvv_2C4r0Ynr5lG'); 
define('PAYPAL_SANDBOX_CLIENT_SECRET', 'ELoE6hCutDzSkjyeB8RAApvu4AMVo0WEvvbdHf7N8CJTuegHVoA2fttsYDMtURy_j5Ir6R3IhQJpLfkM'); 
define('PAYPAL_PROD_CLIENT_ID', 'Insert_Live_PayPal_Client_ID_Here'); 
define('PAYPAL_PROD_CLIENT_SECRET', 'Insert_Live_PayPal_Secret_Key_Here'); 
  
// // Database configuration  
// define('DB_HOST', 'localhost');  
// define('DB_USERNAME', 'root');  
// define('DB_PASSWORD', '');  
// define('DB_NAME', 'paypal'); 
 
?>