from flask import request, jsonify


class UsuarioControl:
    def __init__(self, usuario_service):
        print("UsuarioControl.__init__()")
        self.__usuario_service = usuario_service

    def login(self):
        print("UsuarioControl.login()")

        usuario_body_request = request.json.get("usuario")
        resultado = self.__usuario_service.loginUsuario(usuario_body_request)

        if resultado is None:
            return jsonify({
                "success": False,
                "message": "Email ou senha invalidos"
            }), 401

        return jsonify({
            "success": True,
            "message": "Login realizado com sucesso",
            "data": {
                "usuario": [resultado["user"]],
                "token": resultado["token"]
            }
        }), 200

    def store(self):
        print("UsuarioControl.store()")

        usuario_body_request = request.json.get("usuario")
        novo_id = self.__usuario_service.createUsuario(usuario_body_request)

        return jsonify({
            "success": True,
            "message": "Cadastro realizado com sucesso",
            "data": {
                "usuarios": [{
                    "idUsuario": novo_id,
                    "nomeUsuario": usuario_body_request.get("nomeUsuario"),
                    "email": usuario_body_request.get("email")
                }]
            }
        }), 200

    def index(self):
        print("UsuarioControl.index()")

        array_usuarios = self.__usuario_service.findAll()

        return jsonify({
            "success": True,
            "message": "Busca realizada com sucesso",
            "data": {"usuarios": array_usuarios}
        }), 200

    def show(self):
        print("UsuarioControl.show()")

        idUsuario = request.view_args.get("idUsuario")
        usuario = self.__usuario_service.findById(idUsuario)

        return jsonify({
            "success": True,
            "message": "Executado com sucesso",
            "data": {"usuarios": usuario}
        }), 200

    def update(self):
        print("UsuarioControl.update()")

        idUsuario = request.view_args.get("idUsuario")
        json_usuario = request.json.get("usuario")
        alterou = self.__usuario_service.updateUsuario(idUsuario, json_usuario)

        if not alterou:
            return jsonify({
                "success": False,
                "message": "Nao existe Usuario com id " + str(idUsuario)
            }), 404

        return jsonify({
            "success": True,
            "message": "Usuario atualizado com sucesso",
            "data": {
                "usuarios": [{
                    "idUsuario": int(idUsuario),
                    "nomeUsuario": json_usuario.get("nomeUsuario"),
                    "email": json_usuario.get("email")
                }]
            }
        }), 200

    def destroy(self):
        print("UsuarioControl.destroy()")

        idUsuario = request.view_args.get("idUsuario")
        excluiu = self.__usuario_service.deleteUsuario(idUsuario)

        if not excluiu:
            return jsonify({
                "success": False,
                "message": "Nao existe Usuario com id " + str(idUsuario)
            }), 404

        return jsonify({
            "success": True,
            "message": "Excluido com sucesso"
        }), 200
