const Usuario = require("../model/Usuario");
const MeuTokenJWT = require("../http/MeuTokenJWT");
const ErrorResponse = require("../http/ErrorResponse");

module.exports = class UsuarioService {
    #usuarioDAO;

    constructor(usuarioDAODependency) {
        console.log("UsuarioService.constructor()");
        this.#usuarioDAO = usuarioDAODependency;
    }

    createUsuario = async (usuarioBodyRequest) => {
        console.log("UsuarioService.createUsuario()");

        const usuario = new Usuario();
        usuario.nomeUsuario = usuarioBodyRequest.nomeUsuario;
        usuario.email = usuarioBodyRequest.email;
        usuario.senha = usuarioBodyRequest.senha;

        const porEmail = await this.#usuarioDAO.findByField("email", usuario.email);
        if (porEmail.length > 0) {
            throw new ErrorResponse(
                400,
                "Usuario ja existe",
                { message: "Ja existe usuario com o email " + usuario.email }
            );
        }

        return this.#usuarioDAO.create(usuario);
    }

    findAll = async () => {
        console.log("UsuarioService.findAll()");
        return this.#usuarioDAO.findAll();
    }

    findById = async (idUsuario) => {
        console.log("UsuarioService.findById()");
        const usuario = new Usuario();
        usuario.idUsuario = idUsuario;
        return this.#usuarioDAO.findById(usuario.idUsuario);
    }

    updateUsuario = async (idUsuario, jsonUsuario) => {
        console.log("UsuarioService.updateUsuario()");

        const usuario = new Usuario();
        usuario.idUsuario = idUsuario;
        usuario.nomeUsuario = jsonUsuario.nomeUsuario;
        usuario.email = jsonUsuario.email;

        if (jsonUsuario.senha) {
            usuario.senha = jsonUsuario.senha;
        }

        return this.#usuarioDAO.update(usuario);
    }

    deleteUsuario = async (idUsuario) => {
        console.log("UsuarioService.deleteUsuario()");
        const usuario = new Usuario();
        usuario.idUsuario = idUsuario;
        return this.#usuarioDAO.delete(usuario);
    }

    loginUsuario = async (usuarioBodyRequest) => {
        console.log("UsuarioService.loginUsuario()");

        const usuario = new Usuario();
        usuario.email = usuarioBodyRequest.email;
        usuario.senha = usuarioBodyRequest.senha;

        const encontrado = await this.#usuarioDAO.login(usuario);

        if (encontrado === null) {
            return null;
        }

        const user = {
            usuario: {
                idUsuario: encontrado.idUsuario,
                nomeUsuario: encontrado.nomeUsuario,
                email: encontrado.email,
                role: "sindico"
            }
        };

        const jwt = new MeuTokenJWT();

        return {
            user: user,
            token: jwt.gerarToken({
                email: user.usuario.email,
                role: user.usuario.role,
                name: user.usuario.nomeUsuario,
                idUsuario: user.usuario.idUsuario
            })
        };
    }
}
