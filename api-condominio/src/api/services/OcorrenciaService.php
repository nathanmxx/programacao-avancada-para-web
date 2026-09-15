<?php
namespace Api\Services;
use Api\DAO\OcorrenciaDAO;
use Api\Models\Ocorrencia;
use Api\Http\ErrorResponse;
use stdClass;

class OcorrenciaService
{
    private OcorrenciaDAO $dao;

    public function __construct(OcorrenciaDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): Ocorrencia {
        $o = new Ocorrencia();
        $o->setTitulo($body->ocorrencia->titulo);
        $o->setDescricao($body->ocorrencia->descricao);
        $o->setDataOcorrencia($body->ocorrencia->dataOcorrencia);
        $o->setStatus($body->ocorrencia->status ?? 'aberta');
        $o->setIdMorador((int) $body->ocorrencia->idMorador);
        return $this->dao->create($o);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?Ocorrencia {
        $o = $this->dao->findById($id);
        if (!$o) throw new ErrorResponse(404, "Ocorrência não encontrada", ["message" => "Não existe ocorrência com id $id"]);
        return $o;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $o = new Ocorrencia();
        $o->setIdOcorrencia($id);
        $o->setTitulo($body->ocorrencia->titulo);
        $o->setDescricao($body->ocorrencia->descricao);
        $o->setDataOcorrencia($body->ocorrencia->dataOcorrencia);
        $o->setStatus($body->ocorrencia->status ?? 'aberta');
        $o->setIdMorador((int) $body->ocorrencia->idMorador);
        return $this->dao->update($o);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $o = new Ocorrencia();
        $o->setIdOcorrencia($id);
        return $this->dao->delete($o);
    }
}
