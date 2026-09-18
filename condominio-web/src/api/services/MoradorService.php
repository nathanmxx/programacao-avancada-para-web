<?php
namespace Api\Services;
use Api\DAO\MoradorDAO;
use Api\Models\Morador;
use Api\Http\ErrorResponse;
use stdClass;

class MoradorService
{
    private MoradorDAO $dao;

    public function __construct(MoradorDAO $dao) { $this->dao = $dao; }

    public function createService(stdClass $body): Morador {
        $m = new Morador();
        $m->setNomeMorador($body->morador->nomeMorador);
        $m->setCpf($body->morador->cpf);
        $m->setEmail($body->morador->email);
        $m->setTelefone($body->morador->telefone ?? '');
        $m->setIdApartamento((int) $body->morador->idApartamento);
        if (count($this->dao->findByField('cpf', $m->getCpf())) > 0) throw new ErrorResponse(400, "CPF já cadastrado", ["message" => "O CPF {$m->getCpf()} já está em uso."]);
        if (count($this->dao->findByField('email', $m->getEmail())) > 0) throw new ErrorResponse(400, "Email já cadastrado", ["message" => "O email {$m->getEmail()} já está em uso."]);
        return $this->dao->create($m);
    }

    public function findAllService(): array { return $this->dao->findAll(); }
    public function countService(): int { return $this->dao->count(); }

    public function findByIdService(int $id): ?Morador {
        $m = $this->dao->findById($id);
        if (!$m) throw new ErrorResponse(404, "Morador não encontrado", ["message" => "Não existe morador com id $id"]);
        return $m;
    }

    public function updateService(int $id, stdClass $body): bool {
        $this->findByIdService($id);
        $m = new Morador();
        $m->setIdMorador($id);
        $m->setNomeMorador($body->morador->nomeMorador);
        $m->setCpf($body->morador->cpf);
        $m->setEmail($body->morador->email);
        $m->setTelefone($body->morador->telefone ?? '');
        $m->setIdApartamento((int) $body->morador->idApartamento);
        return $this->dao->update($m);
    }

    public function deleteService(int $id): bool {
        $this->findByIdService($id);
        $m = new Morador();
        $m->setIdMorador($id);
        return $this->dao->delete($m);
    }
}
