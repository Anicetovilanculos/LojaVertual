<?php
require_once 'config.php';
$titulo_pagina = 'Falar com Administrador';
$mensagem_enviada = false;
$erro = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');
    if(empty($nome) || empty($email) || empty($mensagem)) $erro = "Preencha todos os campos obrigatórios.";
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) $erro = "E-mail inválido.";
    else {
        $sql = "INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (:nome, :email, :assunto, :mensagem)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['nome'=>$nome, 'email'=>$email, 'assunto'=>$assunto, 'mensagem'=>$mensagem]);
        $mensagem_enviada = true;
    }
}
include 'includes/header.php';
?>
<div class="container" style="max-width: 700px; margin: 60px auto;">
    <div class="card">
        <h1>Falar com Administrador</h1>
        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
            <a href="https://wa.me/<?php echo $whatsapp_admin; ?>" target="_blank" class="btn btn-success" style="flex:1;">WhatsApp</a>
            <a href="tel:<?php echo $telefone_admin; ?>" class="btn btn-primary" style="flex:1;">Ligação</a>
        </div>
        <hr><h3>Envie uma mensagem</h3>
        <?php if($mensagem_enviada): ?>
            <div class="alert alert-success">Mensagem enviada! Responderemos em breve.</div>
            <a href="index.php" class="btn btn-primary">Voltar</a>
        <?php else: ?>
            <?php if($erro) echo '<div class="alert alert-error">'.$erro.'</div>'; ?>
            <form method="POST">
                <div class="form-group"><label>Seu Nome</label><input type="text" name="nome" required></div>
                <div class="form-group"><label>Seu E-mail</label><input type="email" name="email" required></div>
                <div class="form-group"><label>Assunto</label><input type="text" name="assunto"></div>
                <div class="form-group"><label>Mensagem</label><textarea name="mensagem" rows="5" required></textarea></div>
                <button type="submit" class="btn btn-primary">Enviar</button>
            </form>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>