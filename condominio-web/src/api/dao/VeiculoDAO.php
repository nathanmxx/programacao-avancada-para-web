<?php
namespace Api\DAO;
use Api\Models\Veiculo;
use Api\Database\MysqlDatabase;
use Exception;

class VeiculoDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(Veiculo $obj): Veiculo {
        $sql = "INSERT INTO veiculos (placa, modelo, cor, idMorador) VALUES (:placa, :modelo, :cor, :idMorador)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':placa' => $obj->getPlaca(), ':modelo' => $obj->getModelo(), ':cor' => $obj->getCor(), ':idMorador' => $obj->getIdMorador()]);
        $obj->setIdVeiculo((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM veiculos");
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?Veiculo {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM veiculos WHERE idVeiculo = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return $this->hydrateOne($row);
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idVeiculo', 'placa'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM veiculos WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function update(Veiculo $obj): bool {
        $sql = "UPDATE veiculos SET placa = :placa, modelo = :modelo, cor = :cor, idMorador = :idMorador WHERE idVeiculo = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':placa' => $obj->getPlaca(), ':modelo' => $obj->getModelo(), ':cor' => $obj->getCor(), ':idMorador' => $obj->getIdMorador(), ':id' => $obj->getIdVeiculo()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(Veiculo $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM veiculos WHERE idVeiculo = :id");
        $stmt->execute([':id' => $obj->getIdVeiculo()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $row = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM veiculos")->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }

    private function hydrateOne(array $row): Veiculo {
        $v = new Veiculo();
        $v->setIdVeiculo((int) $row['idVeiculo']);
        $v->setPlaca($row['placa']);
        $v->setModelo($row['modelo']);
        $v->setCor($row['cor']);
        $v->setIdMorador((int) $row['idMorador']);
        return $v;
    }

    private function hydrate(array $rows): array {
        $lista = [];
        foreach ($rows as $row) $lista[] = $this->hydrateOne($row);
        return $lista;
    }
}
