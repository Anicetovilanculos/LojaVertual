<?php
$tema = $_COOKIE['tema'] ?? 'claro';
$titulo_pagina = $titulo_pagina ?? 'VilasStore';
?>
<!DOCTYPE html>
<html lang="pt" data-theme="<?php echo $tema; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo_pagina); ?> - VilasStore</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="logo"><a href="index.php">VILASSTORE</a></div>
            <div class="nav">
                <a href="loja.php">Ver Loja</a>
                <a href="contato_admin.php">Falar com Admin</a>
                <?php if(isset($_SESSION['usuario_id'])): ?>
                    <?php if($_SESSION['usuario_tipo'] == 'admin'): ?>
                        <a href="admin.php">Dashboard</a>
                        <a href="publicar_produto.php">Publicar Produto</a>
                    <?php else: ?>
                        <a href="dashboard.php">Meus Pedidos</a>
                        <a href="novo_pedido.php">Novo Pedido</a>
                        <a href="minhas_mensagens.php">Minhas Mensagens</a>
                    <?php endif; ?>
                    <a href="logout.php">Sair</a>
                <?php else: ?>
                    <a href="index.php">Login</a>
                    <a href="cadastro.php">Cadastro</a>
                <?php endif; ?>
                <button id="toggleTheme" class="theme-toggle"><?php echo $tema == 'escuro' ? '☀️' : '🌙'; ?></button>
            </div>
        </div>
    </div>
    <main>