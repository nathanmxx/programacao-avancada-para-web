<?php
namespace Api\DAO;
use Api\Models\Morador;
use Api\Database\MysqlDatabase;
use Exception;

class MoradorDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(Morador $obj): Morador {
        $sql = "INSERT INTO moradores (nomeMorador, cpf, email, telefone, idApartamento) VALUES (:nome, :cpf, :email, :telefone, :idApartamento)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':nome' => $obj->getNomeMorador(), ':cpf' => $obj->getCpf(), ':email' => $obj->getEmail(), ':telefone' => $obj->getTelefone(), ':idApartamento' => $obj->getIdApartamento()]);
        $obj->setIdMorador((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM moradores");
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?Morador {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM moradores WHERE idMorador = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return $this->hydrateOne($row);
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idMorador', 'cpf', 'email'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM moradores WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function update(Morador $obj): bool {
        $sql = "UPDATE moradores SET nomeMorador = :nome, cpf = :cpf, email = :email, telefone = :telefone, idApartamento = :idApartamento WHERE idMorador = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':nome' => $obj->getNomeMorador(), ':cpf' => $obj->getCpf(), ':email' => $obj->getEmail(), ':telefone' => $obj->getTelefone(), ':idApartamento' => $obj->getIdApartamento(), ':id' => $obj->getIdMorador()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(Morador $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM moradores WHERE idMorador = :id");
        $stmt->execute([':id' => $obj->getIdMorador()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $row = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM moradores")->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }

    private function hydrateOne(array $row): Morador {
        $m = new Morador();
        $m->setIdMorador((int) $row['idMorador']);
        $m->setNomeMorador($row['nomeMorador']);
        $m->setCpf($row['cpf']);
        $m->setEmail($row['email']);
        $m->setTelefone($row['telefone'] ?? '');
        $m->setIdApartamento((int) $row['idApartamento']);
        return $m;
    }

    private function hydrate(array $rows): array {
        $lista = [];
        foreach ($rows as $row) $lista[] = $this->hydrateOne($row);
        return $lista;
    }
}
