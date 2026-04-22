<?php
require_once 'config.php';
$titulo_pagina = 'Publicar Produto';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']!='admin') header("Location: index.php");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = str_replace(',', '.', $_POST['preco']);
    $imagem_path = '';
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['jpg','jpeg','png','gif'])) {
            $nome_arquivo = time().'_'.uniqid().'.'.$ext;
            $imagem_path = $pasta_uploads.$nome_arquivo;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem_path);
        }
    }
    $sql = "INSERT INTO produtos (nome, descricao, preco, imagem) VALUES (:nome, :descricao, :preco, :imagem)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nome'=>$nome, 'descricao'=>$descricao, 'preco'=>$preco, 'imagem'=>$imagem_path]);
    $sucesso = "Produto publicado com sucesso!";
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h2>Publicar Produto na Loja</h2>
        <?php if(isset($sucesso)): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?></div>
            <a href="admin.php" class="btn btn-primary">Voltar</a>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Nome do Produto</label><input type="text" name="nome" required></div>
                <div class="form-group"><label>Descrição</label><textarea name="descricao" rows="4"></textarea></div>
                <div class="form-group"><label>Preço (MZN)</label><input type="number" name="preco" step="0.01" required></div>
                <div class="form-group"><label>Imagem</label><input type="file" name="imagem" accept="image/*"></div>
                <button type="submit" class="btn btn-primary">Publicar</button>
                <a href="admin.php" class="btn btn-secondary">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>