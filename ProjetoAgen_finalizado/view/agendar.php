<?php
include '../includes/db.php';
include '../includes/auth.php';
check_login();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $area=$_POST['area_id'];$data=$_POST['data_reserva'];$uid=$_SESSION['user_id'];
    $stmt=$conn->prepare("INSERT INTO reservas (user_id,area_id,data_reserva) VALUES(?,?,?)");
    $stmt->bind_param("iis",$uid,$area,$data);
    $stmt->execute();
}
$areas=$conn->query("SELECT * FROM areas");
$reservas=$conn->query("SELECT r.data_reserva,a.nome_area,u.nome FROM reservas r JOIN areas a ON r.area_id=a.id JOIN users u ON u.id=r.user_id ORDER BY r.data_reserva DESC");
?>
<!DOCTYPE html><html><head><title>Agendar</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><header><h1>Agendar Área</h1></header>
<div class="container">
<form method="post">
<select name="area_id" required>
<option value="">Selecione</option>
<?php while($a=$areas->fetch_assoc()){echo "<option value='".$a['id']."'>".$a['nome_area']."</option>";} ?>
</select>
<input type="date" name="data_reserva" required>
<button type="submit">Agendar</button>
</form>
<h2>Reservas</h2>
<ul>
<?php while($r=$reservas->fetch_assoc()){echo "<li>".$r['data_reserva']." - ".$r['nome_area']." (".$r['nome'].")</li>";} ?>
</ul>
<p><a href="../dashboard.php">Dashboard</a> | <a href="logout.php">Sair</a></p>
</div>
<footer><p>&copy; 2025 Projeto Agen - Todos os direitos reservados</p></footer>
</body></html>