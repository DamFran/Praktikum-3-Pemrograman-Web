<form method="GET"> 
<input 
type="text" 
name="negara" 
placeholder="Nama Negara"
value="<?php echo isset($_GET['negara']) ? htmlspecialchars($_GET['negara']) : ''; ?>"> 
<button>Cari</button> 
</form>

<?php 
if(isset($_GET['negara']) && !empty(trim($_GET['negara']))) 
{ 
 $negara = trim($_GET['negara']); 
 $url = "https://restcountries.com/v3.1/name/" . urlencode($negara); 
 
 $options = [
     "http" => [
         "header" => "User-Agent: CountryInfoBrowser/1.0\r\n"
     ]
 ];
 $context = stream_context_create($options);
 $response = @file_get_contents($url, false, $context); 

 if ($response !== false) {
     $data = json_decode($response); 
     if ($data && is_array($data) && count($data) > 0) {
         $country = $data[0];
         $name = isset($country->name->common) ? $country->name->common : '-';
         $population = isset($country->population) ? number_format($country->population) : '-';
         $capital = isset($country->capital) && is_array($country->capital) ? implode(', ', $country->capital) : '-';
         $region = isset($country->region) ? $country->region : '-';
         $subregion = isset($country->subregion) ? $country->subregion : '-';
         $flag = isset($country->flags->png) ? $country->flags->png : '';
         $flag_alt = isset($country->flags->alt) ? $country->flags->alt : "Bendera $name";

         echo "<h2>" . htmlspecialchars($name) . "</h2>"; 
         echo "Populasi: " . htmlspecialchars($population) . "<br>"; 
         echo "Capital City: " . htmlspecialchars($capital) . "<br>"; 
         echo "Region: " . htmlspecialchars($region) . "<br>";
         echo "Sub Region: " . htmlspecialchars($subregion) . "<br>";
         if ($flag) {
             echo "Bendera: <br>";
             echo "<img src=\"" . htmlspecialchars($flag) . "\" alt=\"" . htmlspecialchars($flag_alt) . "\" width=\"150\"><br>";
         }
     } else {
         echo "Negara tidak ditemukan.<br>";
     }
 } else {
     echo "Negara tidak ditemukan.<br>";
 }
}
?>