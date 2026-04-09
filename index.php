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

  $stmt = $conn->query("Select * from Clients");  
  $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach($clients as $client){

  $clientId = $client['client_id'];

  $stmt = $conn->query("SELECT * FROM Orders WHERE client_id = $clientId");
  $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

      echo("<div>");
    foreach($client as  $key => $value){

      echo("<br>");
      echo ("$key: $value \n");
    }
    echo("</div>");

    echo("<div>");
      foreach ($orders as $order) {
        echo("<br>");
        echo "Order ID: " . $order['order_id'] . "\n";
    }
    echo("</div>");
    echo("<hr>");


  }

      // print_r($clients);

  } catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
  }

    ?>

  </body>
</html>
