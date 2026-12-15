from api.model.veiculo import Veiculo
from api.http.error_response import ErrorResponse


class VeiculoService:
    def __init__(self, veiculo_dao_dependency, morador_dao_dependency):
        print("VeiculoService.__init__()")
        self.__veiculoDAO = veiculo_dao_dependency
        self.__moradorDAO = morador_dao_dependency

    def createVeiculo(self, veiculoBodyRequest: dict) -> int:
        print("VeiculoService.createVeiculo()")

        veiculo = Veiculo()
        veiculo.placa = veiculoBodyRequest.get("placa")
        veiculo.modelo = veiculoBodyRequest.get("modelo")
        veiculo.cor = veiculoBodyRequest.get("cor")
        veiculo.idMorador = veiculoBodyRequest.get("idMorador")

        morador = self.__moradorDAO.findById(veiculo.idMorador)
        if not morador:
            raise ErrorResponse(
                400,
                "Morador inexistente",
                {"message": "Nao existe morador com id " + str(veiculo.idMorador)}
            )

        por_placa = self.__veiculoDAO.findByField("placa", veiculo.placa)
        if por_placa and len(por_placa) > 0:
            raise ErrorResponse(
                400,
                "Veiculo ja existe",
                {"message": "Ja existe veiculo com a placa " + veiculo.placa}
            )

        return self.__veiculoDAO.create(veiculo)

    def findAll(self) -> list:
        print("VeiculoService.findAll()")
        return self.__veiculoDAO.findAll()

    def findById(self, idVeiculo):
        print("VeiculoService.findById()")
        veiculo = Veiculo()
        veiculo.idVeiculo = idVeiculo
        return self.__veiculoDAO.findById(veiculo.idVeiculo)

    def updateVeiculo(self, idVeiculo, jsonVeiculo: dict) -> bool:
        print("VeiculoService.updateVeiculo()")

        veiculo = Veiculo()
        veiculo.idVeiculo = idVeiculo
        veiculo.placa = jsonVeiculo.get("placa")
        veiculo.modelo = jsonVeiculo.get("modelo")
        veiculo.cor = jsonVeiculo.get("cor")
        veiculo.idMorador = jsonVeiculo.get("idMorador")

        morador = self.__moradorDAO.findById(veiculo.idMorador)
        if not morador:
            raise ErrorResponse(
                400,
                "Morador inexistente",
                {"message": "Nao existe morador com id " + str(veiculo.idMorador)}
            )

        return self.__veiculoDAO.update(veiculo)

    def deleteVeiculo(self, idVeiculo) -> bool:
        print("VeiculoService.deleteVeiculo()")
        veiculo = Veiculo()
        veiculo.idVeiculo = idVeiculo
        return self.__veiculoDAO.delete(veiculo)
