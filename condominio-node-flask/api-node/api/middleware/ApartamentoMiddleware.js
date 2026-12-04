const ErrorResponse = require("../http/ErrorResponse");

module.exports = class ApartamentoMiddleware {
    validateBody = (request, response, next) => {
        console.log('ApartamentoMiddleware.validateBody()');
        const body = request.body;

        if (!body.apartamento) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'apartamento' e obrigatorio!" });
        }

        const apartamento = body.apartamento;
        if (apartamento.numero === undefined || String(apartamento.numero).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'numero' e obrigatorio!" });
        }
        if (apartamento.bloco === undefined || String(apartamento.bloco).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'bloco' e obrigatorio!" });
        }
        if (apartamento.andar === undefined || String(apartamento.andar).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'andar' e obrigatorio!" });
        }
        if (apartamento.area === undefined || String(apartamento.area).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'area' e obrigatorio!" });
        }

        next();
    }

    validateIdParam = (request, response, next) => {
        console.log('ApartamentoMiddleware.validateIdParam()');
        const idApartamento = request.params.idApartamento;

        if (!idApartamento) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O parametro 'idApartamento' e obrigatorio!" });
        }

        next();
    }
}
