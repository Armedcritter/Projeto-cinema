<?php
// config.php - funções comuns
session_start();


// Credenciais de demonstração (em produção, use DB + password_hash)
define('USER_LOGIN','admin');
define('USER_PASS','senha123');


define('DATA_FILE', __DIR__ . '/data/reservations.json');


function ensure_data_file(){
    if(!file_exists(DATA_FILE)){
        if(!is_dir(dirname(DATA_FILE))) mkdir(dirname(DATA_FILE), 0755, true);
    file_put_contents(DATA_FILE, json_encode([]));
    }
}


function load_reservations(){
    ensure_data_file();
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}


function save_reservations($arr){
    $fp = fopen(DATA_FILE, 'c+');
    if(!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    $written = fwrite($fp, json_encode(array_values($arr), JSON_PRETTY_PRINT));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $written !== false;
}


function require_login(){
    if(!isset($_SESSION['user'])){
    header('Location: index.php');
    exit;
    }
}


function find_reservation($id){
    $arr = load_reservations();
    foreach($arr as $r){ if($r['id'] == $id) return $r; }
    return null;
}


function seat_taken($seat){
    $arr = load_reservations();
    foreach($arr as $r) if(strtoupper($r['seat']) === strtoupper($seat)) return true;
    return false;
}


?>