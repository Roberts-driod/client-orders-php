<?php

$servername = "172.29.144.1";
$username = "store_client_2026_2";
$password = "password";
$dbname = "store_2026_07_04";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  // echo "Connected successfully";

  $stmt = $conn->query("Select * from Clients");  
  $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach($clients as $client){
    echo("<div>");
    foreach($client as  $key => $value){
      echo("<br>");
      echo ("<p><strong>$key:</strong> $value</p>");
    }
    echo("</div>");
  }

  // print_r($clients);

} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}


?>