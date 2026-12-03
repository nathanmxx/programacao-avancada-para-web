module.exports = class ApartamentoControl {
    #apartamentoService;

    constructor(apartamentoServiceDependency) {
        console.log("ApartamentoControl.constructor()");
        this.#apartamentoService = apartamentoServiceDependency;
    }

    store = async (request, response, next) => {
        console.log("ApartamentoControl.store()");
        try {
            const apartamentoBodyRequest = request.body.apartamento;
            const novoId = await this.#apartamentoService.createApartamento(apartamentoBodyRequest);

            const objResposta = {
                success: true,
                message: "Cadastro realizado com sucesso",
                data: {
                    apartamentos: [{
                        idApartamento: novoId,
                        numero: apartamentoBodyRequest.numero,
                        bloco: apartamentoBodyRequest.bloco,
                        andar: apartamentoBodyRequest.andar,
                        area: apartamentoBodyRequest.area
                    }]
                }
            };

            if (novoId) {
                response.status(200).send(objResposta);
            } else {
                throw new Error("Falha ao cadastrar novo Apartamento");
            }
        } catch (error) {
            next(error);
        }
    }

    index = async (request, response, next) => {
        console.log("ApartamentoControl.index()");
        try {
            const arrayApartamentos = await this.#apartamentoService.findAll();
            response.status(200).send({
                success: true,
                message: "Busca realizada com sucesso",
                data: {
                    apartamentos: arrayApartamentos
                }
            });
        } catch (error) {
            next(error);
        }
    }

    show = async (request, response, next) => {
        console.log("ApartamentoControl.show()");
        try {
            const idApartamento = request.params.idApartamento;
            const apartamento = await this.#apartamentoService.findById(idApartamento);
            response.status(200).send({
                success: true,
                message: "Executado com sucesso",
                data: {
                    apartamentos: apartamento
                }
            });
        } catch (error) {
            next(error);
        }
    }

    update = async (request, response, next) => {
        console.log("ApartamentoControl.update()");
        try {
            const idApartamento = request.params.idApartamento;
            const jsonApartamento = request.body.apartamento;
            const alterou = await this.#apartamentoService.updateApartamento(idApartamento, jsonApartamento);

            if (!alterou) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Apartamento com id " + idApartamento
                });
            }

            response.status(200).send({
                success: true,
                message: "Apartamento atualizado com sucesso",
                data: {
                    apartamentos: [{
                        idApartamento: parseInt(idApartamento),
                        numero: jsonApartamento.numero,
                        bloco: jsonApartamento.bloco,
                        andar: jsonApartamento.andar,
                        area: jsonApartamento.area
                    }]
                }
            });
        } catch (error) {
            next(error);
        }
    }

    destroy = async (request, response, next) => {
        console.log("ApartamentoControl.destroy()");
        try {
            const idApartamento = request.params.idApartamento;
            const excluiu = await this.#apartamentoService.deleteApartamento(idApartamento);

            if (!excluiu) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Apartamento com id " + idApartamento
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
