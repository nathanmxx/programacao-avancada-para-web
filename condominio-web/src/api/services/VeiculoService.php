<?php
namespace Api\Services;
use Api\DAO\VeiculoDAO;
use Api\Models\Veiculo;
use Api\Http\ErrorResponse;
use stdClass;

class VeiculoService
{
    private VeiculoDAO $dao;

    public function __construct(VeiculoDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): Veiculo {
        $v = new Veiculo();
        $v->setPlaca($body->veiculo->placa);
        $v->setModelo($body->veiculo->modelo);
        $v->setCor($body->veiculo->cor);
        $v->setIdMorador((int) $body->veiculo->idMorador);
        if (count($this->dao->findByField('placa', $v->getPlaca())) > 0) throw new ErrorResponse(400, "Placa já cadastrada", ["message" => "A placa {$v->getPlaca()} já está cadastrada."]);
        return $this->dao->create($v);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?Veiculo {
        $v = $this->dao->findById($id);
        if (!$v) throw new ErrorResponse(404, "Veículo não encontrado", ["message" => "Não existe veículo com id $id"]);
        return $v;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $v = new Veiculo();
        $v->setIdVeiculo($id);
        $v->setPlaca($body->veiculo->placa);
        $v->setModelo($body->veiculo->modelo);
        $v->setCor($body->veiculo->cor);
        $v->setIdMorador((int) $body->veiculo->idMorador);
        return $this->dao->update($v);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $v = new Veiculo();
        $v->setIdVeiculo($id);
        return $this->dao->delete($v);
    }
}
