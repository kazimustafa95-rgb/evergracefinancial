<?php 
    
// Database configuration  
define('DB_HOST', 'localhost');  
define('DB_USERNAME', 'u648135259_evergrace');  
define('DB_PASSWORD', '0#D[T@Qc');  
define('DB_NAME', 'u648135259_evergrace');
// Connect with the database  
$db = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);  
  
// Display error if failed to connect  
if ($db->connect_errno) {  
    printf("Connect failed: %s\n", $db->connect_error);  
    exit();  
}else{

} 

                                                  
$Q="SELECT * FROM payment_gateways WHERE gateway_name='paypal' limit 1";
$re=mysqli_query($db,$Q);
if(mysqli_num_rows($re)>0){
    $paypal_details=mysqli_fetch_assoc($re);

}
                                       
// Product Details 
$itemNumber = "DP12345"; 
$itemName = "Demo Product"; 
$itemPrice = 75;  
$currency = "USD"; 
 
/* PayPal REST API configuration 
 * You can generate API credentials from the PayPal developer panel. 
 * See your keys here: https://developer.paypal.com/dashboard/ 
 */ 
 if($paypal_details){
    if($paypal_details['mode']=='test'){
        define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production    
    }else{
        define('PAYPAL_SANDBOX', false); //TRUE=Sandbox | FALSE=Production  
    }
    define('PAYPAL_SANDBOX_CLIENT_ID', $paypal_details['t_pk']); 
    define('PAYPAL_SANDBOX_CLIENT_SECRET', $paypal_details['t_sk']); 
    define('PAYPAL_PROD_CLIENT_ID', $paypal_details['public_key']); 
    define('PAYPAL_PROD_CLIENT_SECRET', $paypal_details['secret_key']); 
 }else{
    define('PAYPAL_SANDBOX', TRUE); //TRUE=Sandbox | FALSE=Production 
    define('PAYPAL_SANDBOX_CLIENT_ID', ''); 
    define('PAYPAL_SANDBOX_CLIENT_SECRET', ''); 
    define('PAYPAL_PROD_CLIENT_ID', ''); 
    define('PAYPAL_PROD_CLIENT_SECRET', ''); 
 }

 
 
?>