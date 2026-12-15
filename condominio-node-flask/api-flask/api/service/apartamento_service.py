from api.model.apartamento import Apartamento
from api.http.error_response import ErrorResponse


class ApartamentoService:
    def __init__(self, apartamento_dao_dependency, morador_dao_dependency):
        print("ApartamentoService.__init__()")
        self.__apartamentoDAO = apartamento_dao_dependency
        self.__moradorDAO = morador_dao_dependency

    def createApartamento(self, apartamentoBodyRequest: dict) -> int:
        print("ApartamentoService.createApartamento()")

        apartamento = Apartamento()
        apartamento.numero = apartamentoBodyRequest.get("numero")
        apartamento.bloco = apartamentoBodyRequest.get("bloco")
        apartamento.andar = apartamentoBodyRequest.get("andar")
        apartamento.area = apartamentoBodyRequest.get("area")

        resultado = self.__apartamentoDAO.findByField("numero", apartamento.numero)
        if resultado and len(resultado) > 0:
            raise ErrorResponse(
                400,
                "Apartamento ja existe",
                {"message": "Ja existe o apartamento numero " + apartamento.numero}
            )

        return self.__apartamentoDAO.create(apartamento)

    def findAll(self) -> list:
        print("ApartamentoService.findAll()")
        return self.__apartamentoDAO.findAll()

    def findById(self, idApartamento):
        print("ApartamentoService.findById()")
        apartamento = Apartamento()
        apartamento.idApartamento = idApartamento
        return self.__apartamentoDAO.findById(apartamento.idApartamento)

    def updateApartamento(self, idApartamento, jsonApartamento: dict) -> bool:
        print("ApartamentoService.updateApartamento()")

        apartamento = Apartamento()
        apartamento.idApartamento = idApartamento
        apartamento.numero = jsonApartamento.get("numero")
        apartamento.bloco = jsonApartamento.get("bloco")
        apartamento.andar = jsonApartamento.get("andar")
        apartamento.area = jsonApartamento.get("area")

        return self.__apartamentoDAO.update(apartamento)

    def deleteApartamento(self, idApartamento) -> bool:
        print("ApartamentoService.deleteApartamento()")

        apartamento = Apartamento()
        apartamento.idApartamento = idApartamento

        moradores = self.__moradorDAO.findByField("idApartamento", apartamento.idApartamento)
        if moradores and len(moradores) > 0:
            raise ErrorResponse(
                400,
                "Apartamento com morador",
                {"message": "Nao e possivel excluir: o apartamento tem "
                            + str(len(moradores)) + " morador(es) cadastrado(s)."}
            )

        return self.__apartamentoDAO.delete(apartamento)
