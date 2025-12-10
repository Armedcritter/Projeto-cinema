<?php
require_once 'config.php';
require_login();


$seat = strtoupper(trim($_GET['seat'] ?? ($_POST['seat'] ?? '')));
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $seat = strtoupper(trim($_POST['seat'] ?? ''));


    if($name === '' || $email === '' || $seat === ''){
    $err = 'Preencha todos os campos.';
    } elseif(seat_taken($seat)){
    $err = 'Assento já está reservado.';
    } else {
        $arr = load_reservations();
        $id = time() . rand(100,999);
        $record = [
        'id' => $id,
        'name' => $name,
        'email' => $email,
        'seat' => $seat,
        'created_at' => date('Y-m-d H:i:s')
        ];
        $arr[] = $record;
        if(save_reservations($arr)){
        header('Location: dashboard.php'); exit;
        } else {
        $err = 'Erro ao salvar reserva.';
        }
    }
}


?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservar Assento - <?=$seat?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="centered">
    <div class="card">
        <h2>Reservar Assento <?=htmlspecialchars($seat)?></h2>
        <?php if($err): ?><div class="error"><?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method="post">
        <input type="hidden" name="seat" value="<?=htmlspecialchars($seat)?>">
        <label>Nome<br><input name="name" value=""></label><br>
        <label>Email<br><input name="email" value=""></label>
        <div class="actions">
            <button type="submit">Confirmar Reserva</button>
            <a class="btn link" href="dashboard.php">Cancelar</a>
        </div>
        </form>
    </div>
</body>
</html>