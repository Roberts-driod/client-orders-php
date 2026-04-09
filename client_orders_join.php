<?php

$servername = "172.29.144.1";
$username = "store_client_2026_2";
$password = "password";
$dbname = "store_2026_07_04";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  // echo "Connected successfully";

  $stmt = $conn->query("  SELECT 
    clients.client_id ,
    clients.firstname,
    Orders.order_id 
  FROM Clients
  LEFT JOIN Orders ON Clients.client_id = Orders.client_id
        ");  

  $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $clients = [];

    foreach ($data as $row) {
    $clientId = $row['client_id'];

    if (!isset($clients[$clientId])) {
        $clients[$clientId] = [
        'name' => $row['firstname'],
        'orders' => []
        ];
    }

    if ($row['order_id']) {
        $clients[$clientId]['orders'][] = [
        'order_id' => $row['order_id']
        ];
    }
    }

    foreach($clients as $client){
    print_r("finally --->" . "\n");
    print_r($client);
    }

//    print_r($clients);

} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}


?>