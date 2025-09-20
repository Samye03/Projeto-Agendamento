<?php
include 'includes/db.php';
include 'includes/auth.php';
check_login();

// redireciona admin
if (isset($_SESSION['user_tipo']) && $_SESSION['user_tipo'] === 'admin') {
    header("Location: view/admin.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Criar reserva */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'create') {
    $area_id = intval($_POST['area_id']);
    $data = $_POST['data_reserva'];
    $inicio = $_POST['hora_inicio'];
    $fim = $_POST['hora_fim'];

    $stmt = $conn->prepare("INSERT INTO reservas (user_id, area_id, data_reserva, hora_inicio, hora_fim) VALUES (?,?,?,?,?)");
    $stmt->bind_param("iisss", $user_id, $area_id, $data, $inicio, $fim);
    $stmt->execute();
}

/* Editar reserva */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'edit') {
    $id = intval($_POST['edit_id']);
    $data = $_POST['data_reserva'];
    $inicio = $_POST['hora_inicio'];
    $fim = $_POST['hora_fim'];
    $stmt = $conn->prepare("UPDATE reservas SET data_reserva=?, hora_inicio=?, hora_fim=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sssii", $data, $inicio, $fim, $id, $user_id);
    $stmt->execute();
}

/* Excluir reserva */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete') {
    $id = intval($_POST['delete_id']);
    $stmt = $conn->prepare("DELETE FROM reservas WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
}

/* Feedback */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'feedback') {
    $id = intval($_POST['feedback_id']);
    $feedback = $_POST['feedback'];
    $stmt = $conn->prepare("UPDATE reservas SET feedback=? WHERE id=? AND user_id=?");
    $stmt->bind_param("sii", $feedback, $id, $user_id);
    $stmt->execute();
}

/* Consultas */
$avisos = $conn->query("SELECT * FROM avisos ORDER BY criado_em DESC");
$reservas = $conn->query("SELECT r.id, r.data_reserva, r.hora_inicio, r.hora_fim, r.feedback, a.nome_area 
                          FROM reservas r
                          JOIN areas a ON a.id=r.area_id
                          WHERE r.user_id=$user_id
                          ORDER BY r.data_reserva DESC");
$areas = $conn->query("SELECT * FROM areas");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
  <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['user_name']) ?></h1>

  <img src="assets/img/condominio.jpeg" alt="Área" class="banner">

  <h2>Agendar Área</h2>
  <div class="flex">
    <form method="post">
      <input type="hidden" name="action" value="create">
      <label>Área:</label>
      <select name="area_id" required>
        <?php while($a=$areas->fetch_assoc()): ?>
          <option value="<?= $a['id']?>"><?= $a['nome_area']?></option>
        <?php endwhile; ?>
      </select>
      <label>Data:</label>
      <input type="date" name="data_reserva" required>
      <label>Hora início:</label>
      <input type="time" name="hora_inicio" required>
      <label>Hora fim:</label>
      <input type="time" name="hora_fim" required>
      <button type="submit" class="success">Reservar</button>
    </form>
    <img src="assets/img/condominio.jpeg" alt="Miniatura" class="thumb">
  </div>

  <h2>Avisos do Condomínio</h2>
  <div class="avisos-box">
    <?php if ($avisos->num_rows > 0): ?>
      <ul>
        <?php while($av=$avisos->fetch_assoc()): ?>
          <li>
            <b><?= $av['titulo'] ?></b><br>
            <?= nl2br($av['mensagem']) ?><br>
            <small><i>Publicado em: <?= $av['criado_em'] ?></i></small>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p>Não há avisos no momento.</p>
    <?php endif; ?>
  </div>

  <h2>Minhas Reservas</h2>
  <div class="reservas-box">
    <?php if ($reservas->num_rows > 0): ?>
      <table>
        <tr>
          <th>Data</th><th>Início</th><th>Fim</th><th>Área</th><th>Ações</th>
        </tr>
        <?php while($r=$reservas->fetch_assoc()): ?>
          <tr>
            <td><?= $r['data_reserva']?></td>
            <td><?= $r['hora_inicio']?></td>
            <td><?= $r['hora_fim']?></td>
            <td><?= $r['nome_area']?></td>
            <td>
              <!-- Editar -->
              <form method="post" style="margin-bottom:5px;">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="edit_id" value="<?= $r['id'] ?>">
                <input type="date" name="data_reserva" value="<?= $r['data_reserva']?>" required>
                <input type="time" name="hora_inicio" value="<?= $r['hora_inicio']?>" required>
                <input type="time" name="hora_fim" value="<?= $r['hora_fim']?>" required>
                <button type="submit" class="neutral">✏️ Atualizar</button>
              </form>
              <!-- Excluir -->
              <form method="post" onsubmit="return confirm('Excluir reserva?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="delete_id" value="<?= $r['id'] ?>">
                <button type="submit" class="danger">🗑️ Excluir</button>
              </form>
              <!-- Feedback -->
              <form method="post">
                <input type="hidden" name="action" value="feedback">
                <input type="hidden" name="feedback_id" value="<?= $r['id'] ?>">
                <textarea name="feedback" placeholder="Deixe seu feedback..."><?= $r['feedback']?></textarea>
                <button type="submit" class="success">💬 Enviar Feedback</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>Você ainda não fez nenhuma reserva.</p>
    <?php endif; ?>
  </div>

  <p><a href="view/logout.php">Sair</a></p>
</div>
</body>
</html>

