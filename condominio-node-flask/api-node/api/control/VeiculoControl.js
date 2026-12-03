module.exports = class VeiculoControl {
    #veiculoService;

    constructor(veiculoServiceDependency) {
        console.log("VeiculoControl.constructor()");
        this.#veiculoService = veiculoServiceDependency;
    }

    store = async (request, response, next) => {
        console.log("VeiculoControl.store()");
        try {
            const veiculoBodyRequest = request.body.veiculo;
            const novoId = await this.#veiculoService.createVeiculo(veiculoBodyRequest);

            const objResposta = {
                success: true,
                message: "Cadastro realizado com sucesso",
                data: {
                    veiculos: [{
                        idVeiculo: novoId,
                        placa: veiculoBodyRequest.placa,
                        modelo: veiculoBodyRequest.modelo,
                        cor: veiculoBodyRequest.cor,
                        idMorador: veiculoBodyRequest.idMorador
                    }]
                }
            };

            if (novoId) {
                response.status(200).send(objResposta);
            } else {
                throw new Error("Falha ao cadastrar novo Veiculo");
            }
        } catch (error) {
            next(error);
        }
    }

    index = async (request, response, next) => {
        console.log("VeiculoControl.index()");
        try {
            const arrayVeiculos = await this.#veiculoService.findAll();
            response.status(200).send({
                success: true,
                message: "Busca realizada com sucesso",
                data: {
                    veiculos: arrayVeiculos
                }
            });
        } catch (error) {
            next(error);
        }
    }

    show = async (request, response, next) => {
        console.log("VeiculoControl.show()");
        try {
            const idVeiculo = request.params.idVeiculo;
            const veiculo = await this.#veiculoService.findById(idVeiculo);
            response.status(200).send({
                success: true,
                message: "Executado com sucesso",
                data: {
                    veiculos: veiculo
                }
            });
        } catch (error) {
            next(error);
        }
    }

    update = async (request, response, next) => {
        console.log("VeiculoControl.update()");
        try {
            const idVeiculo = request.params.idVeiculo;
            const jsonVeiculo = request.body.veiculo;
            const alterou = await this.#veiculoService.updateVeiculo(idVeiculo, jsonVeiculo);

            if (!alterou) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Veiculo com id " + idVeiculo
                });
            }

            response.status(200).send({
                success: true,
                message: "Veiculo atualizado com sucesso",
                data: {
                    veiculos: [{
                        idVeiculo: parseInt(idVeiculo),
                        placa: jsonVeiculo.placa,
                        modelo: jsonVeiculo.modelo,
                        cor: jsonVeiculo.cor,
                        idMorador: jsonVeiculo.idMorador
                    }]
                }
            });
        } catch (error) {
            next(error);
        }
    }

    destroy = async (request, response, next) => {
        console.log("VeiculoControl.destroy()");
        try {
            const idVeiculo = request.params.idVeiculo;
            const excluiu = await this.#veiculoService.deleteVeiculo(idVeiculo);

            if (!excluiu) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Veiculo com id " + idVeiculo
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
