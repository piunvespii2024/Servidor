<?php
include __DIR__ . '/api/conexao.php';

// Últimos dados
$nivel = $conn->query("SELECT nivel FROM reservatorio ORDER BY timestamp DESC LIMIT 1")->fetch_assoc()['nivel'] ?? 'N/A';
$bomba = $conn->query("SELECT status FROM bomba ORDER BY timestamp DESC LIMIT 1")->fetch_assoc()['status'] ?? 'N/A';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Horta</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        async function carregarUmidade() {
            const resp = await fetch('api/list.php');
            const dados = await resp.json();

            const labels = dados.sensores_umidade.map(item => item.timestamp);
            const valores = dados.sensores_umidade.map(item => item.media);

            const ctx = document.getElementById('umidadeChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels.reverse(),
                    datasets: [{
                        label: 'Umidade Média',
                        data: valores.reverse(),
                        borderColor: 'green',
                        backgroundColor: 'rgba(0, 128, 0, 0.2)',
                        fill: true
                    }]
                }
            });
        }

        async function carregarAlertas() {
            const resp = await fetch('api/alertas.php');
            const dados = await resp.json();

            const div = document.getElementById('alertas');
            div.innerHTML = '';
            dados.forEach(alerta => {
                const p = document.createElement('p');
                p.textContent = `[${alerta.timestamp}] ${alerta.tipo}: ${alerta.mensagem}`;
                div.appendChild(p);
            });
        }

        window.onload = () => {
            carregarUmidade();
            carregarAlertas();
        };
    </script>
</head>
<body>
    <header>
        <h1>🌱 Dashboard da Horta Automatizada</h1>
    </header>

    <main>
        <div class="card">
            <h2>Nível do Reservatório</h2>
            <p class="status"><?= $nivel ?></p>
        </div>

        <div class="card">
            <h2>Status da Bomba</h2>
            <p class="status"><?= $bomba ?></p>
        </div>

        <div class="card">
            <h3>Gráfico de Umidade</h3>
            <canvas id="umidadeChart"></canvas>
        </div>

        <div class="card">
            <h3>Alertas Recentes</h3>
            <div id="alertas"></div>
        </div>
    </main>

    <footer>
        <p>IoTec &copy; 2026 - Automação da Horta</p>
    </footer>
</body>
</html>
