<?php
session_start();
require 'usuarios.php';
include 'enviar_email.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (isset($usuarios[$user]) && password_verify($senha, $usuarios[$user])) {
        $_SESSION['username'] = $user;
        enviarEmailSucesso($user);
        header('Location: home.php');
        exit;
    } else {
        $erro = 'Usuário ou senha inválidos!.';
    }

    if (isset($_POST['email'])) {
        $email = $_POST['email'];
        enviarRecuperacao($email);
        $erro = 'Instruções de recuperação enviadas para o seu e-mail.';
    }
}

?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login — Sistema</title>
    <style>
        :root{
            --bg:#f3f6fb; --card:#fff; --accent:#2563eb; --muted:#6b7280;
            --danger:#dc2626;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }
        html,body{height:100%}
        body{
            margin:0; background:linear-gradient(180deg,#eef2ff 0%,var(--bg) 100%);
            display:grid; place-items:center; padding:32px;
        }
        .panel{
            width:min(420px,96%); background:var(--card); border-radius:12px;
            box-shadow:0 6px 30px rgba(16,24,40,0.08); padding:28px;
        }
        h1{margin:0 0 8px; font-size:20px}
        p.lead{margin:0 0 18px; color:var(--muted); font-size:14px}
        form{display:grid; gap:12px}
        label{font-size:13px; color:#111827}
        input[type="text"], input[type="email"], input[type="password"]{
            width:100%; padding:10px 12px; border:1px solid #e6e9ef; border-radius:8px;
            font-size:14px; box-sizing:border-box;
        }
        .row{display:flex; justify-content:space-between; align-items:center}
        .link{
            background:none; border:none; color:var(--accent); text-decoration:underline; cursor:pointer;
            padding:0; font-size:13px;
        }
        .actions{display:flex; gap:10px; margin-top:6px}
        button.primary{
            background:var(--accent); color:#fff; border:0; padding:10px 14px; border-radius:8px; cursor:pointer;
            font-weight:600;
        }
        button.ghost{
            background:transparent; border:1px solid #e6e9ef; padding:10px 14px; border-radius:8px; cursor:pointer;
        }
        .muted{font-size:13px; color:var(--muted)}
        .hidden{display:none}
        .notice{font-size:13px; color:var(--muted)}
        .error{color:var(--danger); font-size:13px}
        .center{display:flex; justify-content:center; gap:10px; align-items:center}
        @media (max-width:420px){ .panel{padding:20px} }
    </style>
</head>
<body>

    <main class="panel" aria-live="polite">
        
        <section id="loginView">
            <h1>Entrar</h1>
            <?php
            if ($erro): ?>
                <div class="error" role="alert"><?php echo htmlspecialchars($erro); ?></div>
            <?php endif; ?>
            <p class="lead">Acesse sua conta</p>

            <form method="post" action="">
                <div>
                    <label for="user">Usuário ou E‑mail</label>
                    <input type="text" name="user" required>
                </div>

                <div>
                    <label for="password">Senha</label>
                    <input name="senha" type="password" required>
                </div>

                <div class="row">
                    <div class="muted" id="capsWarning" aria-hidden="true"></div>
                    <button type="button" class="link" id="showForgot">Esqueci a Senha</button>
                </div>

                <div class="actions">
                    <button type="submit"  class="primary">Entrar</button>
                    <button type="reset" class="ghost">Limpar</button>
                </div>

                <div id="loginMsg" role="status" class="notice" aria-live="polite"></div>
            </form>
        </section>

        <section id="forgotView" class="hidden" aria-hidden="true">
            <h1>Recuperar Senha</h1>
            <p class="lead">Insira seu e‑mail cadastrado para receber instruções.</p>

            <form method="post" action="">
                <div>
                    <label for="email">E‑mail de Cadastro</label>
                    <input name="email" type="email" required/>
                </div>

                <div class="actions">
                    <button type="submit" class="primary">Recuperar Senha</button>
                    <button type="button" class="ghost" id="backToLogin">Voltar</button>
                </div>

            </form>
        </section>
    </main>

    <script>
        const showForgot = document.getElementById('showForgot');
        const backToLogin = document.getElementById('backToLogin');

        showForgot.addEventListener('click', () => {
            loginView.classList.add('hidden');
            loginView.setAttribute('aria-hidden', 'true');
            forgotView.classList.remove('hidden');
            forgotView.removeAttribute('aria-hidden');
            document.getElementById('email').focus();
        });

        backToLogin.addEventListener('click', () => {
            forgotView.classList.add('hidden');
            forgotView.setAttribute('aria-hidden', 'true');
            loginView.classList.remove('hidden');
            loginView.removeAttribute('aria-hidden');
            document.getElementById('user').focus();
        });

    </script>
</body>
</html>