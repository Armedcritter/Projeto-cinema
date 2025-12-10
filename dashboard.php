<?php
require_once 'config.php';
require_login();


$reservations = load_reservations();


// Configurações do mapa de assentos
$rows = ['A','B','C','D','E'];
$cols = range(1,8); // 8 lugares por fila = 40 lugares no total


function get_reserve_by_seat($seat){
    $arr = load_reservations();
    foreach($arr as $r) if(strtoupper($r['seat']) === strtoupper($seat)) return $r;
    return null;
}


?>

<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - Cinema Reservas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="top">
        <h1>Reservas de Cinema</h1>
        <div>
        Bem-vindo, <?=htmlspecialchars($_SESSION['user'])?> |
        <a href="logout.php">Sair</a>
        </div>
    </header>

    <main class="container">
        <section class="seat-map">
            <h2>Mapa de Assentos</h2>
            <div class="screen">TELA</div>
            <div class="grid">
                <?php foreach($rows as $r): ?>
                <div class="row-label"><?=$r?></div>
                <?php foreach($cols as $c):
                $seat = $r . $c;
                $res = get_reserve_by_seat($seat);
                $class = $res ? 'seat taken' : 'seat free';
                ?>
                <div class="<?=$class?>">
                    <div class="seat-name"><?=$seat?></div>
                        <?php if($res): ?>
                        <div class="small">Reservado por <?=htmlspecialchars($res['name'])?></div>
                        <div class="actions">
                        <a href="update_reservation.php?id=<?=$res['id']?>">Editar</a>
                        <a href="delete_reservation.php?id=<?=$res['id']?>" onclick="return confirm('Remover reserva?')">Remover</a>
                    </div>
                    <?php else: ?>
                    <a class="btn" href="create_reservation.php?seat=<?=$seat?>">Reservar</a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="list">
            <h2>Lista de Reservas</h2>
            <?php if(empty($reservations)): ?>
                <p>Nenhuma reserva ainda.</p>
            <?php else: ?>
            <table>
                <thead><tr><th>ID</th><th>Nome</th><th>Assento</th><th>Email</th><th>Data</th><th>Ações</th></tr></thead>
                <tbody>
                    <?php foreach($reservations as $r): ?>
                    <tr>
                        <td><?=htmlspecialchars($r['id'])?></td>
                        <td><?=htmlspecialchars($r['name'])?></td>
                        <td><?=htmlspecialchars($r['seat'])?></td>
                        <td><?=htmlspecialchars($r['email'])?></td>
                        <td><?=htmlspecialchars($r['created_at'])?></td>
                        <td>
                            <a href="update_reservation.php?id=<?=$r['id']?>">Editar</a> |
                            <a href="delete_reservation.php?id=<?=$r['id']?>" onclick="return confirm('Remover reserva?')">Remover</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>