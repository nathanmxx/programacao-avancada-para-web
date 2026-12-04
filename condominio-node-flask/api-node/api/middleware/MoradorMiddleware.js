const ErrorResponse = require("../http/ErrorResponse");

module.exports = class MoradorMiddleware {
    validateBody = (request, response, next) => {
        console.log('MoradorMiddleware.validateBody()');
        const body = request.body;

        if (!body.morador) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'morador' e obrigatorio!" });
        }

        const morador = body.morador;
        if (morador.nomeMorador === undefined || String(morador.nomeMorador).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'nomeMorador' e obrigatorio!" });
        }
        if (morador.cpf === undefined || String(morador.cpf).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'cpf' e obrigatorio!" });
        }
        if (morador.email === undefined || String(morador.email).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'email' e obrigatorio!" });
        }
        if (morador.idApartamento === undefined || String(morador.idApartamento).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'idApartamento' e obrigatorio!" });
        }

        next();
    }

    validateIdParam = (request, response, next) => {
        console.log('MoradorMiddleware.validateIdParam()');
        const idMorador = request.params.idMorador;

        if (!idMorador) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O parametro 'idMorador' e obrigatorio!" });
        }

        next();
    }
}
