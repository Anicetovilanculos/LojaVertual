<?php
require_once 'config.php';
$titulo_pagina = 'Cadastro';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome']; $email = $_POST['email']; $senha = $_POST['senha'];
    $telefone = $_POST['telefone']; $endereco = $_POST['endereco'];
    try {
        $sql = "INSERT INTO usuarios (nome, email, senha, telefone, endereco, tipo) VALUES (:nome,:email,:senha,:telefone,:endereco,'cliente')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(compact('nome','email','senha','telefone','endereco'));
        $sucesso = "Conta criada! Faça login.";
    } catch(PDOException $e) { $erro = "E-mail já cadastrado!"; }
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 600px; margin: 60px auto;">
    <div class="card">
        <h1>Criar Conta</h1>
        <?php if(isset($sucesso)): ?>
            <div class="alert alert-success"><?php echo $sucesso; ?></div>
            <a href="index.php" class="btn btn-primary">Fazer Login</a>
        <?php else: ?>
            <?php if(isset($erro)) echo '<div class="alert alert-error">'.$erro.'</div>'; ?>
            <form method="POST">
                <div class="form-group"><label>Nome completo</label><input type="text" name="nome" required></div>
                <div class="form-group"><label>E-mail</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Senha</label><input type="password" name="senha" required></div>
                <div class="form-group"><label>Telefone</label><input type="text" name="telefone"></div>
                <div class="form-group"><label>Endereço</label><textarea name="endereco" rows="3"></textarea></div>
                <button type="submit" class="btn btn-primary">Criar Conta</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>