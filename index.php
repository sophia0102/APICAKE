<?php
// IMPORTAÇÃO DE ARQUIVOS
require_once __DIR__ . '/vendor/autoload.php';

use Controller\MonitoramentoController;
$monitoramentoController = new MonitoramentoController();

// ARMAZENA O MÉTODO HTTP
$method = $_SERVER['REQUEST_METHOD'];

// VERIFICAR O MÉTODO E EXECUTAR UMA AÇÃO
switch ($method) {
    case 'GET':
        $monitoramentoController->getBolo();
        break;
    case 'POST':
        $monitoramentoController->createBolo();
        break;
    case 'PUT':
        $monitoramentoController->updateBolo();
        break;
    case 'DELETE':
        $monitoramentoController->deleteBolo();
        break;
    default:
        echo json_encode(["message" => "Metodo não permitido"]);
        break;
}
?>