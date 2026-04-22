<?php
require_once 'config.php';
$titulo_pagina = 'Novo Pedido';
if(!isset($_SESSION['usuario_id'])) header("Location: index.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produto_nome = $_POST['produto_nome'];
    $produto_descricao = $_POST['produto_descricao'];
    $usuario_id = $_SESSION['usuario_id'];
    $imagem_path = '';
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['jpg','jpeg','png','gif'])) {
            $nome_arquivo = time().'_'.uniqid().'.'.$ext;
            $imagem_path = $pasta_uploads.$nome_arquivo;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem_path);
        }
    }
    $sql = "INSERT INTO pedidos (usuario_id, produto_nome, produto_descricao, produto_imagem, status) VALUES (:usuario_id,:produto_nome,:produto_descricao,:produto_imagem,'aguardando_preco')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['usuario_id'=>$usuario_id, 'produto_nome'=>$produto_nome, 'produto_descricao'=>$produto_descricao, 'produto_imagem'=>$imagem_path]);
    $sucesso = "Pedido enviado! Aguarde o administrador.";
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h2>Fazer Pedido Personalizado</h2>
        <?php if(isset($sucesso)): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?></div>
            <a href="dashboard.php" class="btn btn-primary">Ver meus pedidos</a>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Nome do Produto</label><input type="text" name="produto_nome" required></div>
                <div class="form-group"><label>Descrição</label><textarea name="produto_descricao" rows="4"></textarea></div>
                <div class="form-group"><label>Imagem (opcional)</label><input type="file" name="imagem" accept="image/*"></div>
                <button type="submit" class="btn btn-primary">Enviar Pedido</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>