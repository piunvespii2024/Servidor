<?php
include __DIR__ . '/conexao.php';

// Busca os últimos 5 alertas
$result = $conn->query("SELECT id, tipo, mensagem, timestamp FROM alertas ORDER BY timestamp DESC LIMIT 5");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id"        => $row["id"],
        "tipo"      => $row["tipo"],
        "mensagem"  => $row["mensagem"],
        "timestamp" => $row["timestamp"]
    ];
}

// Retorna em JSON formatado
header('Content-Type: application/json');
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
