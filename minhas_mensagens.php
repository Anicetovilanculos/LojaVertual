<?php
require_once 'config.php';
$titulo_pagina = 'Minhas Mensagens';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']=='admin') header("Location: index.php");
$email_cliente = $_SESSION['usuario_email'] ?? ''; // precisamos armazenar email na sessão
// Vamos buscar o email do cliente no banco
$stmt = $pdo->prepare("SELECT email FROM usuarios WHERE id = :id");
$stmt->execute(['id'=>$_SESSION['usuario_id']]);
$email_cliente = $stmt->fetchColumn();
$mensagens = $pdo->prepare("SELECT * FROM mensagens WHERE email = :email ORDER BY data_envio DESC");
$mensagens->execute(['email'=>$email_cliente]);
$mensagens = $mensagens->fetchAll();
include 'includes/header.php';
?>
<div class="container">
    <div class="card">
        <h2>Minhas Mensagens</h2>
        <?php if(empty($mensagens)): ?>
            <p>Você ainda não enviou nenhuma mensagem.</p>
        <?php else: ?>
            <?php foreach($mensagens as $msg): ?>
                <div style="border-bottom:1px solid var(--border-color); margin-bottom:20px; padding-bottom:15px;">
                    <p><strong>Assunto:</strong> <?php echo htmlspecialchars($msg['assunto']); ?></p>
                    <p><strong>Minha mensagem:</strong> <?php echo nl2br(htmlspecialchars($msg['mensagem'])); ?></p>
                    <?php if($msg['respondida']): ?>
                        <div style="background: var(--bg-secondary); padding:10px; border-radius:8px; margin-top:10px;">
                            <strong>Resposta do administrador:</strong><br>
                            <?php echo nl2br(htmlspecialchars($msg['resposta'])); ?>
                            <small><br>Respondido em: <?php echo date('d/m/Y H:i',strtotime($msg['data_resposta'])); ?></small>
                        </div>
                    <?php else: ?>
                        <p><em>Aguardando resposta...</em></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>