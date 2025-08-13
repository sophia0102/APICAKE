<?php
namespace Controller;

use Model\Monitoramento;

require_once __DIR__ . '/../Config/configuration.php';

class MonitoramentoController
{
    // Função para pegar todos os bolos
    public function getBolo()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : null;

        $bolo = new Monitoramento();
        $bolos = $bolo->getBolo($id);

        if ($bolos) {
            // Envia a resposta JSON
            header('Content-Type: application/json', true, 200);
            echo json_encode($bolos);
        } else {
            header('Content-Type: application/json', true, 404);
            echo json_encode(["message" => "Bolo não encontrado"]);
        }
    }

    // Função para criar
    public function createBolo()
    {
        // Obtém os dados da requisição
        $data = json_decode(file_get_contents("php://input"));

        if (isset($data->sabor) && isset($data->tamanho) && isset($data->recheio)) {
            $bolo = new Monitoramento();
            $bolo->sabor = $data->sabor;
            $bolo->tamanho = $data->tamanho;
            $bolo->recheio = $data->recheio;
            if ($bolo->createBolo()) {
                header('Content-Type: application/json', true, 201);
                echo json_encode(["message" => "Bolo criado com sucesso"]);
            } else {
                header('Content-Type: application/json', true, 500);
                echo json_encode(["message" => "Falha ao criar bolo"]);
            }
        } else {
            header('Content-Type: application/json', true, 400);
            echo json_encode(["message" => "Informação inválida"]);
        }
    }

    // Função para editar
    public function updateBolo()
    {
        // Obtém os dados da requisição
        $data = json_decode(file_get_contents("php://input"));

        if (isset($data->sabor) && isset($data->tamanho) && isset($data->recheio) && isset($data->id)) {
            $bolo = new Monitoramento();
            $bolo->id = $data->id;
            $bolo->sabor = $data->sabor;
            $bolo->tamanho = $data->tamanho;
            $bolo->recheio = $data->recheio;

            if ($bolo->updateBolo()) {
                header('Content-Type: application/json', true, 200);
                echo json_encode(["message" => "Bolo atualizado com sucesso"]);
            } else {
                header('Content-Type: application/json', true, 500);
                echo json_encode(["message" => "Falha ao atualizar Bolo"]);
            }
        } else {
            header('Content-Type: application/json', true, 400);
            echo json_encode(["message" => "Informação invalida"]);
        }
    }

    // Função para excluir
    public function deleteBolo()
    {
        // Obtém os dados da requisição
        $id = $_GET['id'] ?? null; // Verifica se o ID foi passado na URL

        if ($id) {
            $bolo = new Monitoramento();
            $bolo->id = $id;

            if ($bolo->deleteBolo()) {
                header('Content-Type: application/json', true, 200);
                echo json_encode(["message" => "bolo excluído com sucesso"]);
            } else {
                header('Content-Type: application/json', true, 500);

                echo json_encode(["message" => "Falha ao excluir bolo"]);
            }
        } else {
            header('Content-Type: application/json', true, 400);
            echo json_encode(["message" => "ID invalido"]);
        }

    }
}

?>