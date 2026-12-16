from flask import request, jsonify


class MoradorControl:
    def __init__(self, morador_service):
        print("MoradorControl.__init__()")
        self.__morador_service = morador_service

    def store(self):
        print("MoradorControl.store()")

        morador_body_request = request.json.get("morador")
        novo_id = self.__morador_service.createMorador(morador_body_request)

        return jsonify({
            "success": True,
            "message": "Cadastro realizado com sucesso",
            "data": {
                "moradores": [{
                    "idMorador": novo_id,
                    "nomeMorador": morador_body_request.get("nomeMorador"),
                    "cpf": morador_body_request.get("cpf"),
                    "email": morador_body_request.get("email"),
                    "telefone": morador_body_request.get("telefone"),
                    "idApartamento": morador_body_request.get("idApartamento")
                }]
            }
        }), 200

    def index(self):
        print("MoradorControl.index()")

        array_moradores = self.__morador_service.findAll()

        return jsonify({
            "success": True,
            "message": "Busca realizada com sucesso",
            "data": {"moradores": array_moradores}
        }), 200

    def show(self):
        print("MoradorControl.show()")

        idMorador = request.view_args.get("idMorador")
        morador = self.__morador_service.findById(idMorador)

        return jsonify({
            "success": True,
            "message": "Executado com sucesso",
            "data": {"moradores": morador}
        }), 200

    def update(self):
        print("MoradorControl.update()")

        idMorador = request.view_args.get("idMorador")
        json_morador = request.json.get("morador")
        alterou = self.__morador_service.updateMorador(idMorador, json_morador)

        if not alterou:
            return jsonify({
                "success": False,
                "message": "Nao existe Morador com id " + str(idMorador)
            }), 404

        return jsonify({
            "success": True,
            "message": "Morador atualizado com sucesso",
            "data": {
                "moradores": [{
                    "idMorador": int(idMorador),
                    "nomeMorador": json_morador.get("nomeMorador"),
                    "cpf": json_morador.get("cpf"),
                    "email": json_morador.get("email"),
                    "telefone": json_morador.get("telefone"),
                    "idApartamento": json_morador.get("idApartamento")
                }]
            }
        }), 200

    def destroy(self):
        print("MoradorControl.destroy()")

        idMorador = request.view_args.get("idMorador")
        excluiu = self.__morador_service.deleteMorador(idMorador)

        if not excluiu:
            return jsonify({
                "success": False,
                "message": "Nao existe Morador com id " + str(idMorador)
            }), 404

        return jsonify({
            "success": True,
            "message": "Excluido com sucesso"
        }), 200
