<?php

// ============================================================================
// PHP Setups
// ============================================================================

function dump($var){
    echo"<br/>";
     echo"<br/>";
    echo "<pre>";       // correct tag
    var_dump($var);
    echo "</pre>";      // correct closing tag
    exit;
}
function Currency($price){
  return number_format($price, 2);
}

function redirect($url) {
    header("Location: $url");
    exit(); // stop further code
}


$host = "database-cafeteria.c3cgw3mpmpmu.us-east-1.rds.amazonaws.com"; 
$user = "admin"; 
$pass = "cafeteria"; 
$dbname = "cafeteria";

try {
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass,
[PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,]);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully!"; // (Optional test)
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}




