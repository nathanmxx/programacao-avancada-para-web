<?php
namespace Api\Services;
use Api\DAO\ApartamentoDAO;
use Api\Models\Apartamento;
use Api\Http\ErrorResponse;
use stdClass;

class ApartamentoService
{
    private ApartamentoDAO $dao;

    public function __construct(ApartamentoDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): Apartamento {
        $a = new Apartamento();
        $a->setNumero($body->apartamento->numero);
        $a->setBloco($body->apartamento->bloco);
        $a->setAndar((int) $body->apartamento->andar);
        $a->setArea((float) $body->apartamento->area);
        $existe = $this->dao->findByField('numero', $a->getNumero());
        if (count($existe) > 0) throw new ErrorResponse(400, "Apartamento já existe", ["message" => "O apartamento {$a->getNumero()} já está cadastrado."]);
        return $this->dao->create($a);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?Apartamento {
        $a = $this->dao->findById($id);
        if (!$a) throw new ErrorResponse(404, "Apartamento não encontrado", ["message" => "Não existe apartamento com id $id"]);
        return $a;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $a = new Apartamento();
        $a->setIdApartamento($id);
        $a->setNumero($body->apartamento->numero);
        $a->setBloco($body->apartamento->bloco);
        $a->setAndar((int) $body->apartamento->andar);
        $a->setArea((float) $body->apartamento->area);
        return $this->dao->update($a);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $a = new Apartamento();
        $a->setIdApartamento($id);
        return $this->dao->delete($a);
    }
}
