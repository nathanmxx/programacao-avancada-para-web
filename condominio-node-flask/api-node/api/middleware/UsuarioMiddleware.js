const ErrorResponse = require("../http/ErrorResponse");

module.exports = class UsuarioMiddleware {
    validateBody = (request, response, next) => {
        console.log("UsuarioMiddleware.validateBody()");
        const body = request.body;

        if (!body.usuario) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'usuario' e obrigatorio!" });
        }

        const usuario = body.usuario;

        if (!usuario.nomeUsuario || usuario.nomeUsuario.trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'nomeUsuario' e obrigatorio!" });
        }

        if (!usuario.email || usuario.email.trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'email' e obrigatorio!" });
        }

        next();
    }

    validateLoginBody = (request, response, next) => {
        console.log("UsuarioMiddleware.validateLoginBody()");
        const body = request.body;

        if (!body.usuario) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'usuario' e obrigatorio!" });
        }

        const usuario = body.usuario;

        if (!usuario.email || usuario.email.trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'email' e obrigatorio!" });
        }

        if (!usuario.senha || usuario.senha.trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'senha' e obrigatorio!" });
        }

        next();
    }

    validateIdParam = (request, response, next) => {
        console.log("UsuarioMiddleware.validateIdParam()");
        const idUsuario = request.params.idUsuario;

        if (!idUsuario) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O parametro 'idUsuario' e obrigatorio!" });
        }

        next();
    }
}
