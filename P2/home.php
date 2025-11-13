<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>Home — Sistema</title>
        <style>
            :root{
                --bg:#f3f6fb; --card:#fff; --accent:#2563eb; --muted:#6b7280;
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
                text-align:center;
            }
            h1{margin:0 0 8px; font-size:20px}
            p.lead{margin:0 0 18px; color:var(--muted); font-size:14px}
            button.primary{
                background:var(--accent); color:#fff; border:0; padding:10px 14px; border-radius:8px; cursor:pointer;
                font-weight:600;
            }
        </style>
    </head>
    <body>
        <main class="panel">
            <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
            <p class="lead">Você está logado no sistema.</p>
            <form action="logout.php" method="post">
                <button type="submit" class="primary">Sair</button>
            </form>
        </main>
        </body>
</html>