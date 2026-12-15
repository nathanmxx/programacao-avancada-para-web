from api.model.morador import Morador
from api.http.error_response import ErrorResponse


class MoradorService:
    def __init__(self, morador_dao_dependency, apartamento_dao_dependency, veiculo_dao_dependency):
        print("MoradorService.__init__()")
        self.__moradorDAO = morador_dao_dependency
        self.__apartamentoDAO = apartamento_dao_dependency
        self.__veiculoDAO = veiculo_dao_dependency

    def createMorador(self, moradorBodyRequest: dict) -> int:
        print("MoradorService.createMorador()")

        morador = Morador()
        morador.nomeMorador = moradorBodyRequest.get("nomeMorador")
        morador.cpf = moradorBodyRequest.get("cpf")
        morador.email = moradorBodyRequest.get("email")
        morador.telefone = moradorBodyRequest.get("telefone")
        morador.idApartamento = moradorBodyRequest.get("idApartamento")

        apartamento = self.__apartamentoDAO.findById(morador.idApartamento)
        if not apartamento:
            raise ErrorResponse(
                400,
                "Apartamento inexistente",
                {"message": "Nao existe apartamento com id " + str(morador.idApartamento)}
            )

        por_cpf = self.__moradorDAO.findByField("cpf", morador.cpf)
        if por_cpf and len(por_cpf) > 0:
            raise ErrorResponse(
                400,
                "Morador ja existe",
                {"message": "Ja existe morador com o CPF " + morador.cpf}
            )

        por_email = self.__moradorDAO.findByField("email", morador.email)
        if por_email and len(por_email) > 0:
            raise ErrorResponse(
                400,
                "Morador ja existe",
                {"message": "Ja existe morador com o email " + morador.email}
            )

        return self.__moradorDAO.create(morador)

    def findAll(self) -> list:
        print("MoradorService.findAll()")
        return self.__moradorDAO.findAll()

    def findById(self, idMorador):
        print("MoradorService.findById()")
        morador = Morador()
        morador.idMorador = idMorador
        return self.__moradorDAO.findById(morador.idMorador)

    def updateMorador(self, idMorador, jsonMorador: dict) -> bool:
        print("MoradorService.updateMorador()")

        morador = Morador()
        morador.idMorador = idMorador
        morador.nomeMorador = jsonMorador.get("nomeMorador")
        morador.cpf = jsonMorador.get("cpf")
        morador.email = jsonMorador.get("email")
        morador.telefone = jsonMorador.get("telefone")
        morador.idApartamento = jsonMorador.get("idApartamento")

        apartamento = self.__apartamentoDAO.findById(morador.idApartamento)
        if not apartamento:
            raise ErrorResponse(
                400,
                "Apartamento inexistente",
                {"message": "Nao existe apartamento com id " + str(morador.idApartamento)}
            )

        return self.__moradorDAO.update(morador)

    def deleteMorador(self, idMorador) -> bool:
        print("MoradorService.deleteMorador()")

        morador = Morador()
        morador.idMorador = idMorador

        veiculos = self.__veiculoDAO.findByField("idMorador", morador.idMorador)
        if veiculos and len(veiculos) > 0:
            raise ErrorResponse(
                400,
                "Morador com veiculo",
                {"message": "Nao e possivel excluir: o morador tem "
                            + str(len(veiculos)) + " veiculo(s) cadastrado(s)."}
            )

        return self.__moradorDAO.delete(morador)
