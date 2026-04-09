<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
  </head>
  <body>

    <h1>Client List</h1>

    <?php $servername = "172.29.144.1"; $username = "store_client_2026_2";
    $password = "password"; $dbname = "store_2026_07_04"; try { $conn = new
    PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $stmt =
    $conn->query("SELECT * FROM Clients"); $clients =
    $stmt->fetchAll(PDO::FETCH_ASSOC); foreach($clients as $client){ echo "
    <div>
      "; foreach($client as $key => $value){ echo "
      <p><strong>$key:</strong> $value</p>
      "; } echo "
    </div>
    <hr />
    "; } } catch(PDOException $e) { echo "Connection failed: " .
    $e->getMessage(); } 
    ?>
    
  </body>
</html>
