<?php
include __DIR__ . '/conexao.php';

$response = [];

// Últimas leituras de umidade
$result1 = $conn->query("SELECT * FROM sensores_umidade ORDER BY timestamp DESC LIMIT 10");
$sensores = [];
while ($row = $result1->fetch_assoc()) {
    $sensores[] = $row;
}
$response['sensores_umidade'] = $sensores;

// Últimos registros do reservatório
$result2 = $conn->query("SELECT * FROM reservatorio ORDER BY timestamp DESC LIMIT 5");
$reservatorio = [];
while ($row = $result2->fetch_assoc()) {
    $reservatorio[] = $row;
}
$response['reservatorio'] = $reservatorio;

// Últimos registros da bomba
$result3 = $conn->query("SELECT * FROM bomba ORDER BY timestamp DESC LIMIT 5");
$bomba = [];
while ($row = $result3->fetch_assoc()) {
    $bomba[] = $row;
}
$response['bomba'] = $bomba;

// Últimos alertas
$result4 = $conn->query("SELECT * FROM alertas ORDER BY timestamp DESC LIMIT 5");
$alertas = [];
while ($row = $result4->fetch_assoc()) {
    $alertas[] = $row;
}
$response['alertas'] = $alertas;

// Retorna tudo em JSON
echo json_encode($response);
?>
