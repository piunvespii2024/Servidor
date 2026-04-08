document.addEventListener("DOMContentLoaded", function() {
    console.log("Dashboard carregado!");

    // Configuração inicial do gráfico
    const ctx = document.getElementById('umidadeChart').getContext('2d');
    let umidadeChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [], // será preenchido dinamicamente
            datasets: [
                { 
                    label: 'Sensor 1', 
                    data: [], 
                    borderColor: 'blue', 
                    backgroundColor: 'rgba(0, 0, 255, 0.2)', 
                    fill: true, 
                    tension: 0.4 
                },
                { 
                    label: 'Sensor 2', 
                    data: [], 
                    borderColor: 'green', 
                    backgroundColor: 'rgba(0, 128, 0, 0.2)', 
                    fill: true, 
                    tension: 0.4 
                },
                { 
                    label: 'Sensor 3', 
                    data: [], 
                    borderColor: 'red', 
                    backgroundColor: 'rgba(255, 0, 0, 0.2)', 
                    fill: true, 
                    tension: 0.4 
                },
                { 
                    label: 'Média', 
                    data: [], 
                    borderColor: 'orange', 
                    backgroundColor: 'rgba(255, 165, 0, 0.2)', 
                    fill: true, 
                    tension: 0.4 
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top' },
                title: { display: true, text: 'Umidade do Solo (valores brutos)' }
            }
        }
    });

    // Função para atualizar dados do gráfico e alertas
    function atualizarDados() {
        // Atualiza gráfico de umidade
        fetch('api/list.php')
            .then(response => response.json())
            .then(data => {
                umidadeChart.data.labels = [];
                umidadeChart.data.datasets.forEach(ds => ds.data = []);

                // Agora o list.php retorna objetos com umidade1, umidade2, umidade3 e media
                data.sensores_umidade.forEach(item => {
                    umidadeChart.data.labels.push(item.timestamp);
                    umidadeChart.data.datasets[0].data.push(item.umidade1);
                    umidadeChart.data.datasets[1].data.push(item.umidade2);
                    umidadeChart.data.datasets[2].data.push(item.umidade3);
                    umidadeChart.data.datasets[3].data.push(item.media);
                });

                umidadeChart.update();
            });

        // Atualiza alertas
        fetch('api/alertas.php')
            .then(response => response.json())
            .then(alertas => {
                const alertasDiv = document.getElementById('alertas');
                alertasDiv.innerHTML = "";
                alertas.forEach(a => {
                    alertasDiv.innerHTML += `<div class="alert"><strong>${a.tipo}:</strong> ${a.mensagem} (${a.timestamp})</div>`;
                });
            });
    }

    // Atualiza ao carregar
    atualizarDados();

    // Atualiza a cada 30 segundos
    setInterval(atualizarDados, 30000);
});
