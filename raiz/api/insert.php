<?php
include __DIR__ . '/conexao.php';

// Recebe dados via POST (JSON)
$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    // Extrai os valores do JSON
    $s1     = $data['umidade1'] ?? null;
    $s2     = $data['umidade2'] ?? null;
    $s3     = $data['umidade3'] ?? null;
    $media  = $data['media'] ?? null;
    $nivel  = $data['nivel'] == 0 ? 'Cheio' : 'Vazio';
    $bomba  = $data['status_bomba'] ?? 'Desligada';

    // Insere na tabela sensores_umidade
    $conn->query("INSERT INTO sensores_umidade (umidade1, umidade2, umidade3, media) 
                  VALUES ('$s1', '$s2', '$s3', '$media')");

    // Insere na tabela reservatorio
    $conn->query("INSERT INTO reservatorio (nivel) VALUES ('$nivel')");

    // Insere na tabela bomba
    $conn->query("INSERT INTO bomba (status) VALUES ('$bomba')");

    // Alerta automático
    if ($nivel === 'Vazio') {
        $conn->query("INSERT INTO alertas (tipo, mensagem) 
                      VALUES ('Reservatório', 'Nível de água muito baixo!')");
    }

    echo json_encode(["message" => "Dados inseridos com sucesso!"]);
} else {
    echo json_encode(["error" => "JSON inválido ou não recebido."]);
}
?>
