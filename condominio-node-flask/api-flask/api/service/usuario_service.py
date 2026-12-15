from api.model.usuario import Usuario
from api.http.meu_token_jwt import MeuTokenJWT
from api.http.error_response import ErrorResponse


class UsuarioService:
    def __init__(self, usuario_dao_dependency):
        print("UsuarioService.__init__()")
        self.__usuarioDAO = usuario_dao_dependency

    def createUsuario(self, usuarioBodyRequest: dict) -> int:
        print("UsuarioService.createUsuario()")

        usuario = Usuario()
        usuario.nomeUsuario = usuarioBodyRequest.get("nomeUsuario")
        usuario.email = usuarioBodyRequest.get("email")
        usuario.senha = usuarioBodyRequest.get("senha")

        por_email = self.__usuarioDAO.findByField("email", usuario.email)
        if por_email and len(por_email) > 0:
            raise ErrorResponse(
                400,
                "Usuario ja existe",
                {"message": "Ja existe usuario com o email " + usuario.email}
            )

        return self.__usuarioDAO.create(usuario)

    def findAll(self) -> list:
        print("UsuarioService.findAll()")
        return self.__usuarioDAO.findAll()

    def findById(self, idUsuario):
        print("UsuarioService.findById()")
        usuario = Usuario()
        usuario.idUsuario = idUsuario
        return self.__usuarioDAO.findById(usuario.idUsuario)

    def updateUsuario(self, idUsuario, jsonUsuario: dict) -> bool:
        print("UsuarioService.updateUsuario()")

        usuario = Usuario()
        usuario.idUsuario = idUsuario
        usuario.nomeUsuario = jsonUsuario.get("nomeUsuario")
        usuario.email = jsonUsuario.get("email")

        if jsonUsuario.get("senha"):
            usuario.senha = jsonUsuario.get("senha")

        return self.__usuarioDAO.update(usuario)

    def deleteUsuario(self, idUsuario) -> bool:
        print("UsuarioService.deleteUsuario()")
        usuario = Usuario()
        usuario.idUsuario = idUsuario
        return self.__usuarioDAO.delete(usuario)

    def loginUsuario(self, usuarioBodyRequest: dict):
        print("UsuarioService.loginUsuario()")

        usuario = Usuario()
        usuario.email = usuarioBodyRequest.get("email")
        usuario.senha = usuarioBodyRequest.get("senha")

        encontrado = self.__usuarioDAO.login(usuario)

        if encontrado is None:
            return None

        user = {
            "idUsuario": encontrado.idUsuario,
            "nomeUsuario": encontrado.nomeUsuario,
            "email": encontrado.email,
            "role": "sindico"
        }

        meu_token = MeuTokenJWT()
        token = meu_token.gerar_token({
            "email": user["email"],
            "role": user["role"],
            "name": user["nomeUsuario"],
            "idUsuario": user["idUsuario"]
        })

        return {"user": user, "token": token}
