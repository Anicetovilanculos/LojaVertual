<?php
// ✅ REMOVIDO session_start() — o config.php já o faz com session_status()
require_once 'config.php';

$titulo_pagina = 'Login';

if (isset($_SESSION['usuario_id'])) {
    if ($_SESSION['usuario_tipo'] == 'admin') header("Location: admin.php");
    else header("Location: dashboard.php");
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch();

    // ✅ Suporta senha em texto puro E senha com hash
    $senha_correta = false;
    if ($usuario) {
        if (password_verify($senha, $usuario['senha'])) {
            // Senha com hash (password_hash)
            $senha_correta = true;
        } elseif ($usuario['senha'] === $senha) {
            // Senha em texto puro (utilizadores antigos)
            $senha_correta = true;
            // ✅ Aproveita para actualizar para hash automaticamente
            $hash = password_hash($senha, PASSWORD_BCRYPT);
            $upd  = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
            $upd->execute(['senha' => $hash, 'id' => $usuario['id']]);
        }
    }

    if ($senha_correta) {
        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        if ($usuario['tipo'] == 'admin') {
            setcookie('admin_ultimo_acesso', date('d/m/Y H:i:s'), time() + 86400 * 30, "/");
        }

        header("Location: " . ($usuario['tipo'] == 'admin' ? 'admin.php' : 'dashboard.php'));
        exit;
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}

include 'includes/header.php';
?>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

.login-wrapper {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
}

.login-container {
    display: flex;
    width: 100%;
    min-height: 100vh;
}

.login-left {
    flex: 1;
    position: relative;
    background-image: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=100');
    background-size: cover;
    background-position: center top;
    display: flex;
    align-items: flex-end;
    justify-content: flex-start;
    padding: 50px 48px;
    overflow: hidden;
}

.login-left::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.10) 0%,
        rgba(0,0,0,0.25) 40%,
        rgba(0,0,0,0.75) 100%
    );
    z-index: 0;
}

.login-left .badge-top {
    position: absolute;
    top: 32px;
    left: 40px;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.25);
    color: #fff;
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 8px 18px;
    border-radius: 50px;
    z-index: 2;
}

.welcome-message {
    position: relative;
    z-index: 1;
    color: #fff;
}

.logo-large {
    font-size: 3rem;
    font-weight: 900;
    letter-spacing: 5px;
    color: #fff;
    text-shadow: 0 2px 20px rgba(0,0,0,0.5);
    margin-bottom: 12px;
    line-height: 1;
}

.welcome-message .tagline {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.80);
    font-weight: 300;
    line-height: 1.6;
    max-width: 340px;
    margin-bottom: 20px;
}

.category-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.chip {
    background: rgba(255,255,255,0.18);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255,255,255,0.30);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: 50px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.login-right {
    width: 440px;
    min-width: 380px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 44px;
}

.login-card { width: 100%; }

.login-card .brand {
    font-size: 1.4rem;
    font-weight: 900;
    letter-spacing: 3px;
    color: #111;
    margin-bottom: 6px;
}

.login-card h3 {
    font-size: 1.6rem;
    font-weight: 700;
    color: #111;
    margin-bottom: 6px;
}

.login-card .subtitle {
    font-size: 0.9rem;
    color: #888;
    margin-bottom: 32px;
}

.form-group { margin-bottom: 18px; }

.form-group label {
    display: block;
    color: #444;
    font-size: 0.83rem;
    font-weight: 600;
    margin-bottom: 8px;
    letter-spacing: 0.3px;
}

.form-group input {
    width: 100%;
    padding: 13px 16px;
    background: #f6f7fb;
    border: 1.5px solid #e8e8f0;
    border-radius: 10px;
    color: #111;
    font-size: 0.95rem;
    outline: none;
    transition: border 0.2s, background 0.2s;
}

.form-group input:focus {
    border-color: #4f6ef7;
    background: #fff;
}

.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #4f6ef7 0%, #2847e0 100%);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    margin-top: 10px;
    letter-spacing: 0.5px;
    transition: transform 0.15s, box-shadow 0.15s;
    box-shadow: 0 4px 20px rgba(79,110,247,0.35);
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(79,110,247,0.45);
}

.alert-error {
    background: #fff2f4;
    border: 1.5px solid #ffc5cd;
    color: #d63a52;
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 0.88rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 22px 0;
    color: #bbb;
    font-size: 0.82rem;
}
.divider::before, .divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #eee;
}

.login-footer { text-align: center; margin-top: 28px; }

.login-footer p { color: #888; font-size: 0.9rem; }

.login-footer a {
    color: #4f6ef7;
    text-decoration: none;
    font-weight: 700;
}

.login-footer a:hover { text-decoration: underline; }

@media (max-width: 820px) {
    .login-container { flex-direction: column; }
    .login-left {
        min-height: 280px;
        padding: 30px 24px 40px;
        align-items: flex-end;
    }
    .logo-large { font-size: 2rem; }
    .login-right {
        width: 100%;
        min-width: unset;
        padding: 40px 24px;
    }
}
</style>

<div class="login-wrapper">
    <div class="login-container">

        <div class="login-left">
            <div class="badge-top">🛍️ VILASSTORE</div>
            <div class="welcome-message">
                <h1 class="logo-large">VILASSTORE</h1>
                <p class="tagline">Moda, electrónicos, acessórios e muito mais — tudo num só lugar.</p>
                <div class="category-chips">
                    <span class="chip">📱 Telefones</span>
                    <span class="chip">👗 Roupas</span>
                    <span class="chip">👟 Calçado</span>
                    <span class="chip">💻 Tecnologia</span>
                    <span class="chip">⌚ Acessórios</span>
                </div>
            </div>
        </div>

        <div class="login-right">
            <div class="login-card">
                <div class="brand">VILASSTORE</div>
                <h3>Bem-vindo de volta 👋</h3>
                <p class="subtitle">Faça login para continuar as suas compras.</p>

                <?php if ($erro): ?>
                    <div class="alert-error">⚠️ <?php echo htmlspecialchars($erro); ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" placeholder="seuemail@exemplo.com" required autocomplete="email">
                    </div>
                    <div class="form-group">
                        <label>Senha</label>
                        <input type="password" name="senha" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn-login">Entrar na minha conta →</button>
                </form>

                <div class="divider">ou</div>

                <div class="login-footer">
                    <p>Não tem conta? <a href="cadastro.php">Criar conta grátis</a></p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>