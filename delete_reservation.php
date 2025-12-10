<?php
require_once 'config.php';
require_login();


$id = $_GET['id'] ?? '';
if($id){
    $arr = load_reservations();
    $new = array_filter($arr, function($r) use($id){ return $r['id'] != $id; });
    save_reservations(array_values($new));
}
header('Location: dashboard.php');
exit;
?>