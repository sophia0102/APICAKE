<?php
namespace Model;

use PDO;
use Model\Connection;

class Monitoramento
{
    private $conn;

    public $id;
    public $sabor;
    public $tamanho;
    public $recheio;

    public function __construct()
    {
        $this->conn = Connection::getConnection();
    }

    // Método para obter bolos
    public function getBolo($id = null){

        if($id){
        $sql = 'SELECT * FROM monitoramento git WHERE id = :id';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        } else {
            $sql =  'SELECT * FROM monitoramento';
            $stmt = $this->conn->prepare($sql);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para criar um novo bolo
    public function createBolo()
    {
        $sql = "INSERT INTO monitoramento (sabor, tamanho, recheio) VALUES (:sabor, :tamanho, :recheio)";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":sabor", $this->sabor, PDO::PARAM_STR);
        $stmt->bindParam(":tamanho", $this->tamanho, PDO::PARAM_STR);
        $stmt->bindParam(":recheio", $this->recheio, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Método para editar 
    public function updateBolo()
    {
        $sql = "UPDATE monitoramento SET sabor = :sabor, tamanho = :tamanho, recheio = :recheio WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
        $stmt->bindParam(":sabor", $this->sabor, PDO::PARAM_STR);
        $stmt->bindParam(":tamanho", $this->tamanho, PDO::PARAM_STR);
        $stmt->bindParam(":recheio", $this->recheio, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Método para excluir 
    public function deleteBolo()
    {
        $sql = "DELETE FROM monitoramento WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}

?>