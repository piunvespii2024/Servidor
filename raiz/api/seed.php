<?php
include __DIR__ . '/conexao.php';

// Função para gerar valores aleatórios de umidade (0–100%)
function gerarUmidade() {
    return rand(30, 90); // simulando valores plausíveis
}

// Função para gerar nível do reservatório
function gerarNivel() {
    $niveis = ['baixo', 'medio', 'alto'];
    return $niveis[array_rand($niveis)];
}

// Função para status da bomba
function gerarBomba() {
    $status = ['ligada', 'desligada'];
    return $status[array_rand($status)];
}

// Inserir leituras de sensores
for ($i = 1; $i <= 3; $i++) {
    $valor = gerarUmidade();
    $conn->query("INSERT INTO sensores_umidade (sensor_id, valor) VALUES ($i, '$valor')");
}

// Inserir nível do reservatório
$nivel = gerarNivel();
$conn->query("INSERT INTO reservatorio (nivel) VALUES ('$nivel')");

// Inserir status da bomba
$bomba = gerarBomba();
$conn->query("INSERT INTO bomba (status) VALUES ('$bomba')");

// Inserir alerta fictício
if ($nivel === 'baixo') {
    $conn->query("INSERT INTO alertas (tipo, mensagem) VALUES ('Reservatório', 'Nível de água baixo detectado')");
}

echo "Dados fictícios inseridos com sucesso!";
?>
