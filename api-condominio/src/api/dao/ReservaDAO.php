<?php
namespace Api\DAO;
use Api\Models\Reserva;
use Api\Database\MysqlDatabase;
use Exception;

class ReservaDAO
{
    private MysqlDatabase $database;

    public function __construct(MysqlDatabase $databaseInstance) {
        $this->database = $databaseInstance;
    }

    public function create(Reserva $obj): Reserva {
        $sql = "INSERT INTO reservas (dataReserva, horarioInicio, horarioFim, idMorador, idArea) VALUES (:dataReserva, :horarioInicio, :horarioFim, :idMorador, :idArea)";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':dataReserva' => $obj->getDataReserva(), ':horarioInicio' => $obj->getHorarioInicio(), ':horarioFim' => $obj->getHorarioFim(), ':idMorador' => $obj->getIdMorador(), ':idArea' => $obj->getIdArea()]);
        $obj->setIdReserva((int) $this->database->getConnection()->lastInsertId());
        return $obj;
    }

    public function findAll(): array {
        $stmt = $this->database->getConnection()->query("SELECT * FROM reservas");
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function findById(int $id): ?Reserva {
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM reservas WHERE idReserva = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$row) return null;
        return $this->hydrateOne($row);
    }

    public function findByField(string $field, $value): array {
        $permitidos = ['idReserva', 'idMorador', 'idArea', 'dataReserva'];
        if (!in_array($field, $permitidos)) throw new Exception("Campo inválido.");
        $stmt = $this->database->getConnection()->prepare("SELECT * FROM reservas WHERE $field = :value");
        $stmt->execute([':value' => $value]);
        return $this->hydrate($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }

    public function update(Reserva $obj): bool {
        $sql = "UPDATE reservas SET dataReserva = :dataReserva, horarioInicio = :horarioInicio, horarioFim = :horarioFim, idMorador = :idMorador, idArea = :idArea WHERE idReserva = :id";
        $stmt = $this->database->getConnection()->prepare($sql);
        $stmt->execute([':dataReserva' => $obj->getDataReserva(), ':horarioInicio' => $obj->getHorarioInicio(), ':horarioFim' => $obj->getHorarioFim(), ':idMorador' => $obj->getIdMorador(), ':idArea' => $obj->getIdArea(), ':id' => $obj->getIdReserva()]);
        return $stmt->rowCount() > 0;
    }

    public function delete(Reserva $obj): bool {
        $stmt = $this->database->getConnection()->prepare("DELETE FROM reservas WHERE idReserva = :id");
        $stmt->execute([':id' => $obj->getIdReserva()]);
        return $stmt->rowCount() > 0;
    }

    public function count(): int {
        $row = $this->database->getConnection()->query("SELECT COUNT(*) AS qtd FROM reservas")->fetch(\PDO::FETCH_ASSOC);
        return (int) $row['qtd'];
    }

    private function hydrateOne(array $row): Reserva {
        $r = new Reserva();
        $r->setIdReserva((int) $row['idReserva']);
        $r->setDataReserva($row['dataReserva']);
        $r->setHorarioInicio($row['horarioInicio']);
        $r->setHorarioFim($row['horarioFim']);
        $r->setIdMorador((int) $row['idMorador']);
        $r->setIdArea((int) $row['idArea']);
        return $r;
    }

    private function hydrate(array $rows): array {
        $lista = [];
        foreach ($rows as $row) $lista[] = $this->hydrateOne($row);
        return $lista;
    }
}
