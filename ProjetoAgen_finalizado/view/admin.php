<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();

if ($_SESSION['user_tipo'] !== 'admin') {
    die("Acesso negado!");
}

/* Excluir reserva */
if (isset($_GET['del_reserva'])) {
    $id = intval($_GET['del_reserva']);
    $stmt = $conn->prepare("DELETE FROM reservas WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* Excluir aviso */
if (isset($_GET['del_aviso'])) {
    $id = intval($_GET['del_aviso']);
    $stmt = $conn->prepare("DELETE FROM avisos WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

/* Publicar aviso */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['titulo'])) {
    $titulo = $_POST['titulo'];
    $mensagem = $_POST['mensagem'];
    $stmt = $conn->prepare("INSERT INTO avisos (titulo, mensagem) VALUES (?,?)");
    $stmt->bind_param("ss", $titulo, $mensagem);
    $stmt->execute();
}

/* Consultas */
$reservas = $conn->query("SELECT r.id, r.data_reserva, r.hora_inicio, r.hora_fim, r.feedback, a.nome_area, u.nome 
                          FROM reservas r
                          JOIN areas a ON a.id=r.area_id
                          JOIN users u ON u.id=r.user_id
                          ORDER BY r.data_reserva DESC");
$avisos = $conn->query("SELECT * FROM avisos ORDER BY criado_em DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Administração</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Painel do Administrador</h1>

  <h2>Escrever Aviso</h2>
  <form method="post">
    <input type="text" name="titulo" placeholder="Título" required>
    <textarea name="mensagem" placeholder="Mensagem" required></textarea>
    <button type="submit" class="success">Publicar</button>
  </form>

  <h2>Avisos Publicados</h2>
  <div class="avisos-box">
    <?php if ($avisos->num_rows > 0): ?>
      <ul>
        <?php while($a=$avisos->fetch_assoc()): ?>
          <li>
            <b><?= $a['titulo'] ?></b><br>
            <?= nl2br($a['mensagem']) ?><br>
            <small><i><?= $a['criado_em']?></i></small><br>
            <a href="?del_aviso=<?= $a['id']?>" onclick="return confirm('Excluir este aviso?')">❌ Excluir</a>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p>Não há avisos cadastrados.</p>
    <?php endif; ?>
  </div>

  <h2>Reservas dos Usuários</h2>
  <div class="reservas-box">
    <table>
      <tr><th>Data</th><th>Início</th><th>Fim</th><th>Área</th><th>Usuário</th><th>Feedback</th><th>Ação</th></tr>
      <?php while($r=$reservas->fetch_assoc()): ?>
        <tr>
          <td><?= $r['data_reserva']?></td>
          <td><?= $r['hora_inicio']?></td>
          <td><?= $r['hora_fim']?></td>
          <td><?= $r['nome_area']?></td>
          <td><?= $r['nome']?></td>
          <td><?= $r['feedback'] ?: '<em>Sem feedback</em>' ?></td>
          <td><a href="?del_reserva=<?= $r['id']?>" onclick="return confirm('Excluir reserva?')">🗑️ Excluir</a></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <p><a href="logout.php">Sair</a></p>
</div>
</body>
</html>
