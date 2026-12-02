const Veiculo = require("../model/Veiculo");
const ErrorResponse = require("../http/ErrorResponse");

module.exports = class VeiculoService {
    #veiculoDAO;
    #moradorDAO;

    constructor(veiculoDAODependency, moradorDAODependency) {
        console.log("VeiculoService.constructor()");
        this.#veiculoDAO = veiculoDAODependency;
        this.#moradorDAO = moradorDAODependency;
    }

    createVeiculo = async (veiculoBodyRequest) => {
        console.log("VeiculoService.createVeiculo()");

        const veiculo = new Veiculo();
        veiculo.placa = veiculoBodyRequest.placa;
        veiculo.modelo = veiculoBodyRequest.modelo;
        veiculo.cor = veiculoBodyRequest.cor;
        veiculo.idMorador = veiculoBodyRequest.idMorador;

        const morador = await this.#moradorDAO.findById(veiculo.idMorador);
        if (!morador) {
            throw new ErrorResponse(
                400,
                "Morador inexistente",
                { message: "Nao existe morador com id " + veiculo.idMorador }
            );
        }

        const porPlaca = await this.#veiculoDAO.findByField("placa", veiculo.placa);
        if (porPlaca.length > 0) {
            throw new ErrorResponse(
                400,
                "Veiculo ja existe",
                { message: "Ja existe veiculo com a placa " + veiculo.placa }
            );
        }

        return this.#veiculoDAO.create(veiculo);
    }

    findAll = async () => {
        console.log("VeiculoService.findAll()");
        return this.#veiculoDAO.findAll();
    }

    findById = async (idVeiculo) => {
        console.log("VeiculoService.findById()");
        const veiculo = new Veiculo();
        veiculo.idVeiculo = idVeiculo;
        return this.#veiculoDAO.findById(veiculo.idVeiculo);
    }

    updateVeiculo = async (idVeiculo, jsonVeiculo) => {
        console.log("VeiculoService.updateVeiculo()");

        const veiculo = new Veiculo();
        veiculo.idVeiculo = idVeiculo;
        veiculo.placa = jsonVeiculo.placa;
        veiculo.modelo = jsonVeiculo.modelo;
        veiculo.cor = jsonVeiculo.cor;
        veiculo.idMorador = jsonVeiculo.idMorador;

        const morador = await this.#moradorDAO.findById(veiculo.idMorador);
        if (!morador) {
            throw new ErrorResponse(
                400,
                "Morador inexistente",
                { message: "Nao existe morador com id " + veiculo.idMorador }
            );
        }

        return this.#veiculoDAO.update(veiculo);
    }

    deleteVeiculo = async (idVeiculo) => {
        console.log("VeiculoService.deleteVeiculo()");
        const veiculo = new Veiculo();
        veiculo.idVeiculo = idVeiculo;
        return this.#veiculoDAO.delete(veiculo);
    }
}
