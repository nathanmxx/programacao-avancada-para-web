module.exports = class MoradorControl {
    #moradorService;

    constructor(moradorServiceDependency) {
        console.log("MoradorControl.constructor()");
        this.#moradorService = moradorServiceDependency;
    }

    store = async (request, response, next) => {
        console.log("MoradorControl.store()");
        try {
            const moradorBodyRequest = request.body.morador;
            const novoId = await this.#moradorService.createMorador(moradorBodyRequest);

            const objResposta = {
                success: true,
                message: "Cadastro realizado com sucesso",
                data: {
                    moradores: [{
                        idMorador: novoId,
                        nomeMorador: moradorBodyRequest.nomeMorador,
                        cpf: moradorBodyRequest.cpf,
                        email: moradorBodyRequest.email,
                        telefone: moradorBodyRequest.telefone,
                        idApartamento: moradorBodyRequest.idApartamento
                    }]
                }
            };

            if (novoId) {
                response.status(200).send(objResposta);
            } else {
                throw new Error("Falha ao cadastrar novo Morador");
            }
        } catch (error) {
            next(error);
        }
    }

    index = async (request, response, next) => {
        console.log("MoradorControl.index()");
        try {
            const arrayMoradores = await this.#moradorService.findAll();
            response.status(200).send({
                success: true,
                message: "Busca realizada com sucesso",
                data: {
                    moradores: arrayMoradores
                }
            });
        } catch (error) {
            next(error);
        }
    }

    show = async (request, response, next) => {
        console.log("MoradorControl.show()");
        try {
            const idMorador = request.params.idMorador;
            const morador = await this.#moradorService.findById(idMorador);
            response.status(200).send({
                success: true,
                message: "Executado com sucesso",
                data: {
                    moradores: morador
                }
            });
        } catch (error) {
            next(error);
        }
    }

    update = async (request, response, next) => {
        console.log("MoradorControl.update()");
        try {
            const idMorador = request.params.idMorador;
            const jsonMorador = request.body.morador;
            const alterou = await this.#moradorService.updateMorador(idMorador, jsonMorador);

            if (!alterou) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Morador com id " + idMorador
                });
            }

            response.status(200).send({
                success: true,
                message: "Morador atualizado com sucesso",
                data: {
                    moradores: [{
                        idMorador: parseInt(idMorador),
                        nomeMorador: jsonMorador.nomeMorador,
                        cpf: jsonMorador.cpf,
                        email: jsonMorador.email,
                        telefone: jsonMorador.telefone,
                        idApartamento: jsonMorador.idApartamento
                    }]
                }
            });
        } catch (error) {
            next(error);
        }
    }

    destroy = async (request, response, next) => {
        console.log("MoradorControl.destroy()");
        try {
            const idMorador = request.params.idMorador;
            const excluiu = await this.#moradorService.deleteMorador(idMorador);

            if (!excluiu) {
                return response.status(404).json({
                    success: false,
                    message: "Nao existe Morador com id " + idMorador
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
