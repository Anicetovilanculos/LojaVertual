<?php
require_once 'config.php';
$titulo_pagina = 'Responder Mensagem';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']!='admin') header("Location: index.php");
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM mensagens WHERE id = :id");
$stmt->execute(['id'=>$id]);
$msg = $stmt->fetch();
if(!$msg) header("Location: admin.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $resposta = $_POST['resposta'];
    $sql = "UPDATE mensagens SET lida = 1, respondida = 1, resposta = :resposta, data_resposta = NOW() WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['resposta'=>$resposta, 'id'=>$id]);
    $sucesso = "Resposta enviada!";
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h2>Responder Mensagem de <?php echo htmlspecialchars($msg['nome']); ?></h2>
        <div style="background:var(--bg-secondary); padding:15px; border-radius:12px;">
            <p><strong>Email:</strong> <?php echo htmlspecialchars($msg['email']); ?></p>
            <p><strong>Mensagem:</strong><br><?php echo nl2br(htmlspecialchars($msg['mensagem'])); ?></p>
        </div>
        <?php if(isset($sucesso)): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?></div>
            <a href="admin.php" class="btn btn-primary">Voltar</a>
        <?php else: ?>
            <form method="POST" style="margin-top:20px;">
                <div class="form-group"><label>Sua resposta</label><textarea name="resposta" rows="5" required></textarea></div>
                <button type="submit" class="btn btn-primary">Enviar Resposta</button>
                <a href="admin.php" class="btn btn-secondary">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>