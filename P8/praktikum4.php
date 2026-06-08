<?php 
$url = "https://fakestoreapi.com/products"; 
$response = file_get_contents($url); 
$products = json_decode($response); 
foreach($products as $product) 
{ 
?> 
<div style="width:300px;border:1px solid #ccc;padding:10px;margin:10px;"> 
<img src="<?= $product->image ?>" 
width="150"> 
<h3><?= $product->title ?></h3> 
<p>$<?= $product->price ?></p> 
</div> 
<?php 
} 
?>
