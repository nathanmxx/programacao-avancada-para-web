<?php
namespace Api\DAO;
use Api\Models\Apartamento;
use Api\Database\MysqlDatabase;
use Exception;

class ApartamentoDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(Apartamento $obj): Apartamento {
        $sql = "INSERT INTO apartamentos (numero, bloco, andar, area) VALUES (:numero, :bloco, :andar, :area)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':numero' => $obj->getNumero(), ':bloco' => $obj->getBloco(), ':andar' => $obj->getAndar(), ':area' => $obj->getArea()]);
        $obj->setIdApartamento((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM apartamentos");
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $lista = [];
        foreach ($rows as $row) {
            $a = new Apartamento();
            $a->setIdApartamento((int) $row['idApartamento']);
            $a->setNumero($row['numero']);
            $a->setBloco($row['bloco']);
            $a->setAndar((int) $row['andar']);
            $a->setArea((float) $row['area']);
            $lista[] = $a;
        }
        return $lista;
    }

    public function findById(int $id): ?Apartamento {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM apartamentos WHERE idApartamento = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        $a = new Apartamento();
        $a->setIdApartamento((int) $row['idApartamento']);
        $a->setNumero($row['numero']);
        $a->setBloco($row['bloco']);
        $a->setAndar((int) $row['andar']);
        $a->setArea((float) $row['area']);
        return $a;
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idApartamento', 'numero', 'bloco'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM apartamentos WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $lista = [];
        foreach ($rows as $row) {
            $a = new Apartamento();
            $a->setIdApartamento((int) $row['idApartamento']);
            $a->setNumero($row['numero']);
            $a->setBloco($row['bloco']);
            $a->setAndar((int) $row['andar']);
            $a->setArea((float) $row['area']);
            $lista[] = $a;
        }
        return $lista;
    }

    public function update(Apartamento $obj): bool {
        $sql = "UPDATE apartamentos SET numero = :numero, bloco = :bloco, andar = :andar, area = :area WHERE idApartamento = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':numero' => $obj->getNumero(), ':bloco' => $obj->getBloco(), ':andar' => $obj->getAndar(), ':area' => $obj->getArea(), ':id' => $obj->getIdApartamento()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(Apartamento $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM apartamentos WHERE idApartamento = :id");
        $stmt->execute([':id' => $obj->getIdApartamento()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $stmt = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM apartamentos");
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }
}
