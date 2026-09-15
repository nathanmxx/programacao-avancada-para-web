<?php
namespace Api\Services;
use Api\DAO\AreaComumDAO;
use Api\Models\AreaComum;
use Api\Http\ErrorResponse;
use stdClass;

class AreaComumService
{
    private AreaComumDAO $dao;

    public function __construct(AreaComumDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): AreaComum {
        $a = new AreaComum();
        $a->setNomeArea($body->area->nomeArea);
        $a->setCapacidade((int) $body->area->capacidade);
        $a->setDescricao($body->area->descricao ?? '');
        if (count($this->dao->findByField('nomeArea', $a->getNomeArea())) > 0) throw new ErrorResponse(400, "Área já cadastrada", ["message" => "A área {$a->getNomeArea()} já existe."]);
        return $this->dao->create($a);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?AreaComum {
        $a = $this->dao->findById($id);
        if (!$a) throw new ErrorResponse(404, "Área não encontrada", ["message" => "Não existe área com id $id"]);
        return $a;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $a = new AreaComum();
        $a->setIdArea($id);
        $a->setNomeArea($body->area->nomeArea);
        $a->setCapacidade((int) $body->area->capacidade);
        $a->setDescricao($body->area->descricao ?? '');
        return $this->dao->update($a);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $a = new AreaComum();
        $a->setIdArea($id);
        return $this->dao->delete($a);
    }
}
