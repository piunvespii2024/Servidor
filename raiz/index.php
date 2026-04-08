<?php
include __DIR__ . '/api/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Automação da Horta</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>🌱 Bem-vindo à Automação da Horta</h1>
    </header>

    <main>
        <div class="card">
            <h2>Início</h2>
            <p>Este sistema monitora a umidade do solo, o nível do reservatório e o status da bomba em tempo real.</p>
            <p><a href="dashboard.php" class="status">Ir para o Dashboard</a></p>
        </div>
    </main>

    <footer>
        <p>IoTec &copy; 2026 - Automação da Horta</p>
    </footer>
</body>
</html>
