<?php
require_once 'config.php';
$titulo_pagina = 'Ver Loja';
$produtos = $pdo->query("SELECT * FROM produtos ORDER BY created_at DESC")->fetchAll();
include 'includes/header.php';
?>
<div class="container">
    <div class="card text-center">
        <h1>Nossa Loja</h1>
        <p>Produtos disponíveis para compra imediata.</p>
    </div>
    <?php if(empty($produtos)): ?>
        <div class="card text-center"><p>Nenhum produto publicado ainda.</p></div>
    <?php else: ?>
    <div class="produtos-grid">
        <?php foreach($produtos as $prod): ?>
        <div class="produto-card">
            <?php if($prod['imagem']): ?>
                <img src="<?php echo htmlspecialchars($prod['imagem']); ?>" class="img-fullscreen produto-imagem">
            <?php else: ?>
                <div class="produto-imagem-placeholder">📷</div>
            <?php endif; ?>
            <div class="produto-info">
                <h3 class="produto-nome"><?php echo htmlspecialchars($prod['nome']); ?></h3>
                <p class="produto-descricao"><?php echo nl2br(htmlspecialchars(substr($prod['descricao'],0,100))); ?>…</p>
                <div class="produto-preco"><?php echo number_format($prod['preco'],2,',','.'); ?> MZN</div>
                <a href="https://wa.me/<?php echo $whatsapp_admin; ?>?text=Olá, quero comprar: <?php echo urlencode($prod['nome']); ?> (Produto #<?php echo $prod['id']; ?>)" target="_blank" class="btn btn-success btn-comprar">Comprar via WhatsApp</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<style>
.produtos-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 24px; margin-top: 20px; }
.produto-card { background: var(--bg-card); border-radius: var(--border-radius-xl); overflow: hidden; transition: 0.3s; border: 1px solid var(--border-color); }
.produto-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-xl); }
.produto-imagem { width: 100%; height: 220px; object-fit: cover; }
.produto-imagem-placeholder { width: 100%; height: 220px; background: var(--bg-secondary); display: flex; align-items: center; justify-content: center; font-size: 48px; }
.produto-info { padding: 20px; }
.produto-nome { font-size: 18px; font-weight: 700; margin-bottom: 10px; }
.produto-descricao { font-size: 14px; color: var(--text-secondary); margin-bottom: 15px; }
.produto-preco { font-size: 22px; font-weight: 800; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 15px; }
.btn-comprar { width: 100%; text-align: center; background: linear-gradient(135deg, #25d366, #128C7E); }
</style>
<?php include 'includes/footer.php'; ?>