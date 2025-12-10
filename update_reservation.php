<?php
require_once 'config.php';
require_login();


$id = $_GET['id'] ?? '';
$record = find_reservation($id);
if(!$record){ header('Location: dashboard.php'); exit; }


$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $seat = strtoupper(trim($_POST['seat'] ?? ''));


    if($name === '' || $email === '' || $seat === ''){
        $err = 'Preencha todos os campos.';
    } else {
        // checar conflito de assento (se mudou de assento)
        $arr = load_reservations();
        foreach($arr as &$r){
            if($r['id'] == $id){
                // se outro já ocupa o assento escolhido
                foreach($arr as $other){ if($other['id'] != $id && strtoupper($other['seat']) === strtoupper($seat)){ $err='Assento já ocupado.'; break; } }
                if($err === ''){
                $r['name']=$name; $r['email']=$email; $r['seat']=$seat; $r['updated_at']=date('Y-m-d H:i:s');
                save_reservations($arr);
                header('Location: dashboard.php'); exit;
                }
            }
        }
    }
}


?>


<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Editar Reserva #<?=htmlspecialchars($record['id'])?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="centered">
    <div class="card">
        <h2>Editar Reserva - <?=htmlspecialchars($record['seat'])?></h2>
        <?php if($err): ?><div class="error"><?=htmlspecialchars($err)?></div><?php endif; ?>
        <form method="post">
            <label>Nome<br><input name="name" value="<?=htmlspecialchars($record['name'])?>"></label>
            <label>Email<br><input name="email" value="<?=htmlspecialchars($record['email'])?>"></label>
            <label>Assento (ex: A1)<br><input name="seat" value="<?=htmlspecialchars($record['seat'])?>"></label>
            <div class="actions">
                <button type="submit">Salvar</button>
                <a class="btn link" href="dashboard.php">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>