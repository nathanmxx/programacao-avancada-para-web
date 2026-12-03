module.exports = class UsuarioControl {
    #usuarioService;

    constructor(usuarioServiceDependency) {
        console.log("UsuarioControl.constructor()");
        this.#usuarioService = usuarioServiceDependency;
    }

    login = async (request, response, next) => {
        console.log("UsuarioControl.login()");
        try {
            const usuarioBodyRequest = request.body.usuario;
            const resultado = await this.#usuarioService.loginUsuario(usuarioBodyRequest);

            if (resultado === null) {
                return response.status(401).json({
                    success: false,
                    message: "Email ou senha invalidos"
                });
            }

            response.status(200).send({
                success: true,
                message: "Login realizado com sucesso",
                data: {
                    usuario: [resultado.user.usuario],
                    token: resultado.token
                }
            });
        } catch (error) {
            next(error);
        }
    }

    store = async (request, response, next) => {
        console.log("UsuarioControl.store()");
        try {
            const usuarioBodyRequest = request.body.usuario;
            const novoId = await this.#usuarioService.createUsuario(usuarioBodyRequest);

            response.status(200).send({
                success: true,
                message: "Cadastro realizado com sucesso",
                data: {
                    usuarios: [{
                        idUsuario: novoId,
                        nomeUsuario: usuarioBodyRequest.nomeUsuario,
                        email: usuarioBodyRequest.email
                    }]
                }
            });
        } catch (error) {
            next(error);
        }
    }

    index = async (request, response, next) => {
        console.log("UsuarioControl.index()");
        try {
            const arrayUsuarios = await this.#usuarioService.findAll();
            response.status(200).send({
                success: true,
                message: "Busca realizada com sucesso",
                data: {
                    usuarios: arrayUsuarios
                }
            });
        } catch (error) {
            next(error);
        }
    }

    show = async (request, response, next) => {
        console.log("UsuarioControl.show()");
        try {
            const idUsuario = request.params.idUsuario;
            const usuario = await this.#usuarioService.findById(idUsuario);
            response.status(200).send({
                success: true,
                message: "Executado com sucesso",
                data: {
                    usuarios: usuario
                }
            });
        } catch (error) {
            next(error);
        }
    }

    update = async (request, response, next) => {
        console.log("UsuarioControl.update()");
        try {
            const idUsuario = request.params.idUsuario;
            const jsonUsuario = request.body.usuario;
            const alterou = await this.#usuarioService.updateUsuario(idUsuario, jsonUsuario);

            if (!alterou) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Usuario com id " + idUsuario
                });
            }

            response.status(200).send({
                success: true,
                message: "Usuario atualizado com sucesso",
                data: {
                    usuarios: [{
                        idUsuario: parseInt(idUsuario),
                        nomeUsuario: jsonUsuario.nomeUsuario,
                        email: jsonUsuario.email
                    }]
                }
            });
        } catch (error) {
            next(error);
        }
    }

    destroy = async (request, response, next) => {
        console.log("UsuarioControl.destroy()");
        try {
            const idUsuario = request.params.idUsuario;
            const excluiu = await this.#usuarioService.deleteUsuario(idUsuario);

            if (!excluiu) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Usuario com id " + idUsuario
                });
            }

            response.status(200).json({
                success: true,
                message: "Excluido com sucesso"
            });
        } catch (error) {
            next(error);
        }
    }
}
