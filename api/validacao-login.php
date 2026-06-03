<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

$dadosBrutos = file_get_contents("php://input");
$data = json_decode($dadosBrutos);

if (!$data || !isset($data->user) || !isset($data->senha) || !isset($data->nivel)) {
    echo json_encode(["success" => false, "message" => "Dados inválidos."]);
    exit;
}

$user = $conn->real_escape_string(trim($data->user));
$senha = trim($data->senha);
$nivel = (int)$data->nivel;

$sql = "SELECT id, usuario, senha, nivel
        FROM usuarios 
        WHERE usuario = '$user' 
        LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if ($senha === $user['senha'] && $nivel === (int) $user['nivel']) {

        echo json_encode(["success" => true, "nivel" => $user['nivel']]);
        exit;
    } else {
        echo json_encode(["success" => false, "message" => "Senha incorreta ou nível de acesso inválido."]);
        exit;
    }
}

    else {
        echo json_encode(["success" => false, "message" => "Usuário não encontrado."]);
        exit;  } 
