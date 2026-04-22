<?php
require_once 'config.php';
$titulo_pagina = 'Decidir Pedido';
if(!isset($_SESSION['usuario_id'])) header("Location: index.php");
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = :id AND usuario_id = :usuario_id");
$stmt->execute(['id'=>$id, 'usuario_id'=>$_SESSION['usuario_id']]);
$pedido = $stmt->fetch();
if(!$pedido || $pedido['status'] != 'preco_definido') header("Location: dashboard.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if($_POST['decisao'] == 'aceitar') {
        $pdo->prepare("UPDATE pedidos SET status = 'aprovado' WHERE id = :id")->execute(['id'=>$id]);
        $msg = "Olá, aceito o pedido: ".$pedido['produto_nome']." - ".number_format($pedido['preco_admin'],2,',','.')." MZN";
        header("Location: https://wa.me/".$whatsapp_admin."?text=".urlencode($msg));
        exit;
    } else {
        $pdo->prepare("UPDATE pedidos SET status = 'recusado' WHERE id = :id")->execute(['id'=>$id]);
        $recusado = true;
    }
}
include 'includes/header.php';
?>
<div class="container" style="max-width:600px; margin:60px auto;">
    <div class="card">
        <?php if(isset($recusado)): ?>
            <h2>Pedido Recusado</h2>
            <a href="dashboard.php" class="btn btn-primary">Voltar</a>
        <?php else: ?>
            <h2>Decisão do Pedido #<?php echo $pedido['id']; ?></h2>
            <?php if($pedido['produto_imagem']): ?>
                <img src="<?php echo htmlspecialchars($pedido['produto_imagem']); ?>" class="img-fullscreen" style="max-width:100%; border-radius:12px; margin-bottom:20px;">
            <?php endif; ?>
            <p><strong>Produto:</strong> <?php echo htmlspecialchars($pedido['produto_nome']); ?></p>
            <p><strong>Descrição:</strong> <?php echo nl2br(htmlspecialchars($pedido['produto_descricao'])); ?></p>
            <p><strong>Preço proposto:</strong> <?php echo number_format($pedido['preco_admin'],2,',','.'); ?> MZN</p>
            <form method="POST">
                <button type="submit" name="decisao" value="aceitar" class="btn btn-primary">Aceitar</button>
                <button type="submit" name="decisao" value="recusar" class="btn btn-danger">Recusar</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>