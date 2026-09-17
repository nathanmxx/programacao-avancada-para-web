<?php
namespace Api\DAO;
use Api\Models\AreaComum;
use Api\Database\MysqlDatabase;
use Exception;

class AreaComumDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(AreaComum $obj): AreaComum {
        $sql = "INSERT INTO areas_comuns (nomeArea, capacidade, descricao) VALUES (:nomeArea, :capacidade, :descricao)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':nomeArea' => $obj->getNomeArea(), ':capacidade' => $obj->getCapacidade(), ':descricao' => $obj->getDescricao()]);
        $obj->setIdArea((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM areas_comuns");
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?AreaComum {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM areas_comuns WHERE idArea = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return $this->hydrateOne($row);
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idArea', 'nomeArea'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM areas_comuns WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function update(AreaComum $obj): bool {
        $sql = "UPDATE areas_comuns SET nomeArea = :nomeArea, capacidade = :capacidade, descricao = :descricao WHERE idArea = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':nomeArea' => $obj->getNomeArea(), ':capacidade' => $obj->getCapacidade(), ':descricao' => $obj->getDescricao(), ':id' => $obj->getIdArea()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(AreaComum $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM areas_comuns WHERE idArea = :id");
        $stmt->execute([':id' => $obj->getIdArea()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $row = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM areas_comuns")->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }

    private function hydrateOne(array $row): AreaComum {
        $a = new AreaComum();
        $a->setIdArea((int) $row['idArea']);
        $a->setNomeArea($row['nomeArea']);
        $a->setCapacidade((int) $row['capacidade']);
        $a->setDescricao($row['descricao'] ?? '');
        return $a;
    }

    private function hydrate(array $rows): array {
        $lista = [];
        foreach ($rows as $row) $lista[] = $this->hydrateOne($row);
        return $lista;
    }
}
