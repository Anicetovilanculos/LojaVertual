<?php
require_once 'config.php';
$titulo_pagina = 'Meus Pedidos';
if(!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo']=='admin') header("Location: index.php");
$usuario_id = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuario_id = :id ORDER BY data_pedido DESC");
$stmt->execute(['id'=>$usuario_id]);
$pedidos = $stmt->fetchAll();
include 'includes/header.php';
?>
<div class="container">
    <h2>Olá, <?php echo $_SESSION['usuario_nome']; ?></h2>
    <div class="card">
        <h3>Meus Pedidos Personalizados</h3>
        <?php if(empty($pedidos)): ?>
            <p>Nenhum pedido ainda. <a href="novo_pedido.php">Fazer primeiro pedido</a></p>
        <?php else: ?>
            <div class="table-container">
                <table class="table">
                    <thead><tr><th>ID</th><th>Produto</th><th>Preço</th><th>Status</th><th>Data</th><th>Ação</th></tr></thead>
                    <tbody>
                        <?php foreach($pedidos as $p): ?>
                        <tr>
                            <td>#<?php echo $p['id']; ?></td>
                            <td><?php if($p['produto_imagem']) echo '<img src="'.$p['produto_imagem'].'" class="img-fullscreen" style="width:40px;height:40px;object-fit:cover;border-radius:8px;margin-right:8px;">'; echo htmlspecialchars($p['produto_nome']); ?></td>
                            <td><?php echo $p['preco_admin'] ? number_format($p['preco_admin'],2,',','.').' MZN' : 'Aguardando'; ?></td>
                            <td><span class="status status-<?php echo $p['status']; ?>"><?php echo strtoupper(str_replace('_',' ',$p['status'])); ?></span></td>
                            <td><?php echo date('d/m/Y',strtotime($p['data_pedido'])); ?></td>
                            <td><?php if($p['status']=='preco_definido') echo '<a href="decidir_pedido.php?id='.$p['id'].'" class="btn btn-primary">Decidir</a>'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>