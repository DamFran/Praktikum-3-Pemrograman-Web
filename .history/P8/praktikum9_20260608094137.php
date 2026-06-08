$url = 
"https://jsonplaceholder.typicode.com/posts"; 
$curl = 
curl_init(); 
curl_setopt( 
 $curl, 
 CURLOPT_URL, 
 $url 
); 
curl_setopt( 
 $curl, 
 CURLOPT_RETURNTRANSFER, 
 true 
); 
$response = 
curl_exec($curl); 
curl_close($curl); 
$data = 
json_decode($response); 
echo $data[0]->title; 
?> 
