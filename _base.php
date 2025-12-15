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


$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$pass = getenv('DB_PASS');
$dbname = getenv('DB_NAME');

try {
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass,
[PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,]);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully!"; // (Optional test)
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}





