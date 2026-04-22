<?php
require_once 'config.php';
$titulo_pagina = 'Editar Pedido';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') header("Location: index.php");
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT p.*, u.nome as cliente_nome, u.email as cliente_email, u.telefone FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id WHERE p.id = :id");
$stmt->execute(['id' => $id]);
$pedido = $stmt->fetch();
if(!$pedido) header("Location: admin.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $preco_admin = !empty($_POST['preco_admin']) ? str_replace(',', '.', $_POST['preco_admin']) : null;
    $status = $_POST['status'];
    $stmt_up = $pdo->prepare("UPDATE pedidos SET preco_admin = :preco_admin, status = :status WHERE id = :id");
    $stmt_up->execute(['preco_admin' => $preco_admin, 'status' => $status, 'id' => $id]);
    $sucesso = "Pedido atualizado!";
    $stmt->execute(['id' => $id]);
    $pedido = $stmt->fetch();
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h2>Editar Pedido #<?php echo $pedido['id']; ?></h2>
        <?php if(isset($sucesso)) echo '<div class="alert alert-success">'.$sucesso.'</div>'; ?>
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente_nome']); ?></p>
        <p><strong>Produto:</strong> <?php echo htmlspecialchars($pedido['produto_nome']); ?></p>
        <?php if($pedido['produto_imagem']) echo '<img src="'.$pedido['produto_imagem'].'" class="img-fullscreen" style="max-width:200px;">'; ?>
        <form method="POST">
            <div class="form-group"><label>Preço (MZN)</label><input type="number" name="preco_admin" step="0.01" value="<?php echo $pedido['preco_admin']; ?>"></div>
            <div class="form-group"><label>Status</label>
                <select name="status">
                    <option value="aguardando_preco" <?php echo $pedido['status']=='aguardando_preco'?'selected':''; ?>>Aguardando Preço</option>
                    <option value="preco_definido" <?php echo $pedido['status']=='preco_definido'?'selected':''; ?>>Preço Definido (aguardando cliente)</option>
                    <option value="aprovado" <?php echo $pedido['status']=='aprovado'?'selected':''; ?>>Aprovado</option>
                    <option value="enviado" <?php echo $pedido['status']=='enviado'?'selected':''; ?>>Enviado</option>
                    <option value="entregue" <?php echo $pedido['status']=='entregue'?'selected':''; ?>>Entregue</option>
                    <option value="cancelado" <?php echo $pedido['status']=='cancelado'?'selected':''; ?>>Cancelado</option>
                    <option value="recusado" <?php echo $pedido['status']=='recusado'?'selected':''; ?>>Recusado</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="admin.php" class="btn btn-secondary">Voltar</a>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>