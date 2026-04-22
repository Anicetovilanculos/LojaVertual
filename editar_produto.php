<?php
require_once 'config.php';
$titulo_pagina = 'Editar Produto';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']!='admin') header("Location: index.php");
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute(['id'=>$id]);
$produto = $stmt->fetch();
if(!$produto) header("Location: admin.php");
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = str_replace(',', '.', $_POST['preco']);
    $imagem_path = $produto['imagem'];
    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['jpg','jpeg','png','gif'])) {
            $nome_arquivo = time().'_'.uniqid().'.'.$ext;
            $imagem_path = $pasta_uploads.$nome_arquivo;
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem_path);
        }
    }
    $sql = "UPDATE produtos SET nome=:nome, descricao=:descricao, preco=:preco, imagem=:imagem WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nome'=>$nome, 'descricao'=>$descricao, 'preco'=>$preco, 'imagem'=>$imagem_path, 'id'=>$id]);
    $sucesso = "Produto atualizado!";
    header("Location: admin.php");
    exit;
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h2>Editar Produto</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group"><label>Nome</label><input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required></div>
            <div class="form-group"><label>Descrição</label><textarea name="descricao" rows="4"><?php echo htmlspecialchars($produto['descricao']); ?></textarea></div>
            <div class="form-group"><label>Preço</label><input type="number" name="preco" step="0.01" value="<?php echo $produto['preco']; ?>" required></div>
            <div class="form-group"><label>Imagem atual</label><br><?php if($produto['imagem']) echo '<img src="'.$produto['imagem'].'" style="max-width:150px;"><br>'; ?><input type="file" name="imagem" accept="image/*"></div>
            <button type="submit" class="btn btn-primary">Salvar</button>
            <a href="admin.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>