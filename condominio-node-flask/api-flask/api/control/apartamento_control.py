from flask import request, jsonify


class ApartamentoControl:
    def __init__(self, apartamento_service):
        print("ApartamentoControl.__init__()")
        self.__apartamento_service = apartamento_service

    def store(self):
        print("ApartamentoControl.store()")

        apartamento_body_request = request.json.get("apartamento")
        novo_id = self.__apartamento_service.createApartamento(apartamento_body_request)

        return jsonify({
            "success": True,
            "message": "Cadastro realizado com sucesso",
            "data": {
                "apartamentos": [{
                    "idApartamento": novo_id,
                    "numero": apartamento_body_request.get("numero"),
                    "bloco": apartamento_body_request.get("bloco"),
                    "andar": apartamento_body_request.get("andar"),
                    "area": apartamento_body_request.get("area")
                }]
            }
        }), 200

    def index(self):
        print("ApartamentoControl.index()")

        array_apartamentos = self.__apartamento_service.findAll()

        return jsonify({
            "success": True,
            "message": "Busca realizada com sucesso",
            "data": {"apartamentos": array_apartamentos}
        }), 200

    def show(self):
        print("ApartamentoControl.show()")

        idApartamento = request.view_args.get("idApartamento")
        apartamento = self.__apartamento_service.findById(idApartamento)

        return jsonify({
            "success": True,
            "message": "Executado com sucesso",
            "data": {"apartamentos": apartamento}
        }), 200

    def update(self):
        print("ApartamentoControl.update()")

        idApartamento = request.view_args.get("idApartamento")
        json_apartamento = request.json.get("apartamento")
        alterou = self.__apartamento_service.updateApartamento(idApartamento, json_apartamento)

        if not alterou:
            return jsonify({
                "success": False,
                "message": "Nao existe Apartamento com id " + str(idApartamento)
            }), 404

        return jsonify({
            "success": True,
            "message": "Apartamento atualizado com sucesso",
            "data": {
                "apartamentos": [{
                    "idApartamento": int(idApartamento),
                    "numero": json_apartamento.get("numero"),
                    "bloco": json_apartamento.get("bloco"),
                    "andar": json_apartamento.get("andar"),
                    "area": json_apartamento.get("area")
                }]
            }
        }), 200

    def destroy(self):
        print("ApartamentoControl.destroy()")

        idApartamento = request.view_args.get("idApartamento")
        excluiu = self.__apartamento_service.deleteApartamento(idApartamento)

        if not excluiu:
            return jsonify({
                "success": False,
                "message": "Nao existe Apartamento com id " + str(idApartamento)
            }), 404

        return jsonify({
            "success": True,
            "message": "Excluido com sucesso"
        }), 200
