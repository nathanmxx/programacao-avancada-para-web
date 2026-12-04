const ErrorResponse = require("../http/ErrorResponse");

module.exports = class VeiculoMiddleware {
    validateBody = (request, response, next) => {
        console.log('VeiculoMiddleware.validateBody()');
        const body = request.body;

        if (!body.veiculo) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'veiculo' e obrigatorio!" });
        }

        const veiculo = body.veiculo;
        if (veiculo.placa === undefined || String(veiculo.placa).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'placa' e obrigatorio!" });
        }
        if (veiculo.modelo === undefined || String(veiculo.modelo).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'modelo' e obrigatorio!" });
        }
        if (veiculo.cor === undefined || String(veiculo.cor).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'cor' e obrigatorio!" });
        }
        if (veiculo.idMorador === undefined || String(veiculo.idMorador).trim() === "") {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O campo 'idMorador' e obrigatorio!" });
        }

        next();
    }

    validateIdParam = (request, response, next) => {
        console.log('VeiculoMiddleware.validateIdParam()');
        const idVeiculo = request.params.idVeiculo;

        if (!idVeiculo) {
            throw new ErrorResponse(400, "Erro na validacao de dados", { message: "O parametro 'idVeiculo' e obrigatorio!" });
        }

        next();
    }
}
