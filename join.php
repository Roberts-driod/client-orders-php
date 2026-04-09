<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
  </head>
  <body>

    <h1>Client List</h1>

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

        foreach ($clients as $client) {

        echo "<div>";

        echo "<h2>" . $client['name'] . "</h2>";

        echo "<strong>Orders:</strong><br>";

        if (empty($client['orders'])) {
            echo "This client doesn't have orders<br>";
        } else {
            echo "<ul>";

            foreach ($client['orders'] as $order) {
            echo "<li>Order ID: " . $order['order_id'] . "</li>";
            }

            echo "</ul>";
        }

        echo "</div><hr>";
        }

    echo("\n");

    //    print_r($clients);

} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
    ?>

  </body>
</html>
