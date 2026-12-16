from flask import request, jsonify


class VeiculoControl:
    def __init__(self, veiculo_service):
        print("VeiculoControl.__init__()")
        self.__veiculo_service = veiculo_service

    def store(self):
        print("VeiculoControl.store()")

        veiculo_body_request = request.json.get("veiculo")
        novo_id = self.__veiculo_service.createVeiculo(veiculo_body_request)

        return jsonify({
            "success": True,
            "message": "Cadastro realizado com sucesso",
            "data": {
                "veiculos": [{
                    "idVeiculo": novo_id,
                    "placa": veiculo_body_request.get("placa"),
                    "modelo": veiculo_body_request.get("modelo"),
                    "cor": veiculo_body_request.get("cor"),
                    "idMorador": veiculo_body_request.get("idMorador")
                }]
            }
        }), 200

    def index(self):
        print("VeiculoControl.index()")

        array_veiculos = self.__veiculo_service.findAll()

        return jsonify({
            "success": True,
            "message": "Busca realizada com sucesso",
            "data": {"veiculos": array_veiculos}
        }), 200

    def show(self):
        print("VeiculoControl.show()")

        idVeiculo = request.view_args.get("idVeiculo")
        veiculo = self.__veiculo_service.findById(idVeiculo)

        return jsonify({
            "success": True,
            "message": "Executado com sucesso",
            "data": {"veiculos": veiculo}
        }), 200

    def update(self):
        print("VeiculoControl.update()")

        idVeiculo = request.view_args.get("idVeiculo")
        json_veiculo = request.json.get("veiculo")
        alterou = self.__veiculo_service.updateVeiculo(idVeiculo, json_veiculo)

        if not alterou:
            return jsonify({
                "success": False,
                "message": "Nao existe Veiculo com id " + str(idVeiculo)
            }), 404

        return jsonify({
            "success": True,
            "message": "Veiculo atualizado com sucesso",
            "data": {
                "veiculos": [{
                    "idVeiculo": int(idVeiculo),
                    "placa": json_veiculo.get("placa"),
                    "modelo": json_veiculo.get("modelo"),
                    "cor": json_veiculo.get("cor"),
                    "idMorador": json_veiculo.get("idMorador")
                }]
            }
        }), 200

    def destroy(self):
        print("VeiculoControl.destroy()")

        idVeiculo = request.view_args.get("idVeiculo")
        excluiu = self.__veiculo_service.deleteVeiculo(idVeiculo)

        if not excluiu:
            return jsonify({
                "success": False,
                "message": "Nao existe Veiculo com id " + str(idVeiculo)
            }), 404

        return jsonify({
            "success": True,
            "message": "Excluido com sucesso"
        }), 200
