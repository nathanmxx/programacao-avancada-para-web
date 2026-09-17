<?php
namespace Api\DAO;
use Api\Models\Ocorrencia;
use Api\Database\MysqlDatabase;
use Exception;

class OcorrenciaDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(Ocorrencia $obj): Ocorrencia {
        $sql = "INSERT INTO ocorrencias (titulo, descricao, dataOcorrencia, status, idMorador) VALUES (:titulo, :descricao, :dataOcorrencia, :status, :idMorador)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':titulo' => $obj->getTitulo(), ':descricao' => $obj->getDescricao(), ':dataOcorrencia' => $obj->getDataOcorrencia(), ':status' => $obj->getStatus(), ':idMorador' => $obj->getIdMorador()]);
        $obj->setIdOcorrencia((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM ocorrencias");
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?Ocorrencia {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM ocorrencias WHERE idOcorrencia = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return $this->hydrateOne($row);
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idOcorrencia', 'idMorador', 'status'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM ocorrencias WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function update(Ocorrencia $obj): bool {
        $sql = "UPDATE ocorrencias SET titulo = :titulo, descricao = :descricao, dataOcorrencia = :dataOcorrencia, status = :status, idMorador = :idMorador WHERE idOcorrencia = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':titulo' => $obj->getTitulo(), ':descricao' => $obj->getDescricao(), ':dataOcorrencia' => $obj->getDataOcorrencia(), ':status' => $obj->getStatus(), ':idMorador' => $obj->getIdMorador(), ':id' => $obj->getIdOcorrencia()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(Ocorrencia $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM ocorrencias WHERE idOcorrencia = :id");
        $stmt->execute([':id' => $obj->getIdOcorrencia()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $row = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM ocorrencias")->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }

    private function hydrateOne(array $row): Ocorrencia {
        $o = new Ocorrencia();
        $o->setIdOcorrencia((int) $row['idOcorrencia']);
        $o->setTitulo($row['titulo']);
        $o->setDescricao($row['descricao']);
        $o->setDataOcorrencia($row['dataOcorrencia']);
        $o->setStatus($row['status']);
        $o->setIdMorador((int) $row['idMorador']);
        return $o;
    }

    private function hydrate(array $rows): array {
        $lista = [];
        foreach ($rows as $row) $lista[] = $this->hydrateOne($row);
        return $lista;
    }
}
