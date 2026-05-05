<?php
// Database connection
$db_name = 'mysql:host=localhost;dbname=recipie_db'; 
$user_name = 'root';
$user_password = 'root';

try {
    $conn = new PDO($db_name, $user_name, $user_password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function unique_id() {
    // Ye string ke andar sare characters hain jisse random id banegi
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    
    // strlen se us string ka total length nikalte hain
    $charLength = strlen($chars);
    
    // Blank string jisme final result store hoga
    $randomString = '';
    
    // Loop 20 baar chalega (20 characters ka unique id banega)
    for ($i = 0; $i < 20; $i++) {
        // mt_rand() ek random number generate karta hai (0 se total chars tak)
        $randomString .= $chars[mt_rand(0, $charLength - 1)];
    }
    
    // Final unique id return karega
    return $randomString;
}
?>