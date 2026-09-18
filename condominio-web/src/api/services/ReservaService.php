<?php
namespace Api\Services;
use Api\DAO\ReservaDAO;
use Api\Models\Reserva;
use Api\Http\ErrorResponse;
use stdClass;

class ReservaService
{
    private ReservaDAO $dao;

    public function __construct(ReservaDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): Reserva {
        $r = new Reserva();
        $r->setDataReserva($body->reserva->dataReserva);
        $r->setHorarioInicio($body->reserva->horarioInicio);
        $r->setHorarioFim($body->reserva->horarioFim);
        $r->setIdMorador((int) $body->reserva->idMorador);
        $r->setIdArea((int) $body->reserva->idArea);
        return $this->dao->create($r);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?Reserva {
        $r = $this->dao->findById($id);
        if (!$r) throw new ErrorResponse(404, "Reserva não encontrada", ["message" => "Não existe reserva com id $id"]);
        return $r;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $r = new Reserva();
        $r->setIdReserva($id);
        $r->setDataReserva($body->reserva->dataReserva);
        $r->setHorarioInicio($body->reserva->horarioInicio);
        $r->setHorarioFim($body->reserva->horarioFim);
        $r->setIdMorador((int) $body->reserva->idMorador);
        $r->setIdArea((int) $body->reserva->idArea);
        return $this->dao->update($r);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $r = new Reserva();
        $r->setIdReserva($id);
        return $this->dao->delete($r);
    }
}
