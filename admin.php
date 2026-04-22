<?php
session_start();
require_once 'config.php';

$titulo_pagina = 'Admin';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header("Location: index.php");
    exit;
}

setcookie('admin_ultimo_acesso', date('d/m/Y H:i:s'), time() + 86400 * 30, "/");

// Pedidos personalizados dos clientes (privados)
$pedidos = $pdo->query("SELECT p.*, u.nome as cliente_nome FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id ORDER BY FIELD(p.status,'aguardando_preco','preco_definido'), p.data_pedido DESC")->fetchAll();

// Produtos publicados na loja (verificar se tabela existe)
try {
    $produtos = $pdo->query("SELECT * FROM produtos ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $produtos = [];
}

$msg_nao_lidas = $pdo->query("SELECT COUNT(*) as total FROM mensagens WHERE lida = 0")->fetch()['total'] ?? 0;

include 'includes/header.php';
?>
<div class="container">
    <h2>Painel Administrativo</h2>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value"><?php echo (int)$msg_nao_lidas; ?></div>
            <div class="stat-label">Mensagens não lidas</div>
        </div>
    </div>

    <div class="card">
        <h3>Pedidos Personalizados dos Clientes</h3>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td>#<?php echo (int)$p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['cliente_nome']); ?></td>
                        <td>
                            <?php if (!empty($p['produto_imagem'])): ?>
                                <img src="<?php echo htmlspecialchars($p['produto_imagem']); ?>"
                                     class="img-fullscreen"
                                     style="width:40px;height:40px;object-fit:cover;border-radius:8px;margin-right:8px;">
                            <?php endif; ?>
                            <?php echo htmlspecialchars($p['produto_nome']); ?>
                        </td>
                        <td>
                            <?php echo $p['preco_admin']
                                ? number_format((float)$p['preco_admin'], 2, ',', '.') . ' MZN'
                                : '---'; ?>
                        </td>
                        <td>
                            <span class="status status-<?php echo htmlspecialchars($p['status']); ?>">
                                <?php echo strtoupper(str_replace('_', ' ', htmlspecialchars($p['status']))); ?>
                            </span>
                        </td>
                        <td>
                            <a href="editar_pedido.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-primary">Editar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Produtos Publicados na Loja</h3>
        <a href="publicar_produto.php" class="btn btn-primary" style="margin-bottom:20px;">+ Publicar Novo Produto</a>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Data</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos as $prod): ?>
                    <tr>
                        <td>#<?php echo (int)$prod['id']; ?></td>
                        <td>
                            <?php if (!empty($prod['imagem'])): ?>
                                <img src="<?php echo htmlspecialchars($prod['imagem']); ?>"
                                     class="img-fullscreen"
                                     style="width:40px;height:40px;object-fit:cover;border-radius:8px;">
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($prod['nome']); ?></td>
                        <td><?php echo number_format((float)$prod['preco'], 2, ',', '.'); ?> MZN</td>
                        <td><?php echo date('d/m/Y', strtotime($prod['created_at'])); ?></td>
                        <td>
                            <a href="editar_produto.php?id=<?php echo (int)$prod['id']; ?>" class="btn btn-primary">Editar</a>
                            <a href="excluir_produto.php?id=<?php echo (int)$prod['id']; ?>"
                               class="btn btn-danger"
                               onclick="return confirm('Tem certeza que deseja excluir este produto?')">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Mensagens de Contato</h3>
        <?php
        $mensagens = $pdo->query("SELECT * FROM mensagens ORDER BY data_envio DESC")->fetchAll();
        if (empty($mensagens)):
            echo "<p>Nenhuma mensagem.</p>";
        else: ?>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Mensagem</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mensagens as $msg): ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($msg['data_envio'])); ?></td>
                        <td><?php echo htmlspecialchars($msg['nome']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars(substr($msg['mensagem'], 0, 60))); ?>…</td>
                        <td>
                            <?php echo $msg['lida'] ? '✅ Lida' : '🟡 Não lida'; ?><br>
                            <?php echo $msg['respondida'] ? '✉️ Respondida' : '⏳ Sem resposta'; ?>
                        </td>
                        <td>
                            <a href="responder_mensagem.php?id=<?php echo (int)$msg['id']; ?>" class="btn btn-primary">Responder</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>