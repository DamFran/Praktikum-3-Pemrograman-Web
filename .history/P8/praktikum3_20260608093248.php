<?php  
$url = "https://fakestoreapi.com/products";  
$response = file_get_contents($url);  
$products = json_decode($response);  
foreach($products as $product) 
{  
 echo "<h3>".$product->title."</h3>";  
 echo "Harga : $".$product->price;  
 echo "<hr>";  
}  
?> 
?> 