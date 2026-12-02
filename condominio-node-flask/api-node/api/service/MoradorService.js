const Morador = require("../model/Morador");
const ErrorResponse = require("../http/ErrorResponse");

module.exports = class MoradorService {
    #moradorDAO;
    #apartamentoDAO;
    #veiculoDAO;

    constructor(moradorDAODependency, apartamentoDAODependency, veiculoDAODependency) {
        console.log("MoradorService.constructor()");
        this.#moradorDAO = moradorDAODependency;
        this.#apartamentoDAO = apartamentoDAODependency;
        this.#veiculoDAO = veiculoDAODependency;
    }

    createMorador = async (moradorBodyRequest) => {
        console.log("MoradorService.createMorador()");

        const morador = new Morador();
        morador.nomeMorador = moradorBodyRequest.nomeMorador;
        morador.cpf = moradorBodyRequest.cpf;
        morador.email = moradorBodyRequest.email;
        morador.telefone = moradorBodyRequest.telefone;
        morador.idApartamento = moradorBodyRequest.idApartamento;

        const apartamento = await this.#apartamentoDAO.findById(morador.idApartamento);
        if (!apartamento) {
            throw new ErrorResponse(
                400,
                "Apartamento inexistente",
                { message: "Nao existe apartamento com id " + morador.idApartamento }
            );
        }

        const porCpf = await this.#moradorDAO.findByField("cpf", morador.cpf);
        if (porCpf.length > 0) {
            throw new ErrorResponse(
                400,
                "Morador ja existe",
                { message: "Ja existe morador com o CPF " + morador.cpf }
            );
        }

        const porEmail = await this.#moradorDAO.findByField("email", morador.email);
        if (porEmail.length > 0) {
            throw new ErrorResponse(
                400,
                "Morador ja existe",
                { message: "Ja existe morador com o email " + morador.email }
            );
        }

        return this.#moradorDAO.create(morador);
    }

    findAll = async () => {
        console.log("MoradorService.findAll()");
        return this.#moradorDAO.findAll();
    }

    findById = async (idMorador) => {
        console.log("MoradorService.findById()");
        const morador = new Morador();
        morador.idMorador = idMorador;
        return this.#moradorDAO.findById(morador.idMorador);
    }

    updateMorador = async (idMorador, jsonMorador) => {
        console.log("MoradorService.updateMorador()");

        const morador = new Morador();
        morador.idMorador = idMorador;
        morador.nomeMorador = jsonMorador.nomeMorador;
        morador.cpf = jsonMorador.cpf;
        morador.email = jsonMorador.email;
        morador.telefone = jsonMorador.telefone;
        morador.idApartamento = jsonMorador.idApartamento;

        const apartamento = await this.#apartamentoDAO.findById(morador.idApartamento);
        if (!apartamento) {
            throw new ErrorResponse(
                400,
                "Apartamento inexistente",
                { message: "Nao existe apartamento com id " + morador.idApartamento }
            );
        }

        return this.#moradorDAO.update(morador);
    }

    deleteMorador = async (idMorador) => {
        console.log("MoradorService.deleteMorador()");

        const morador = new Morador();
        morador.idMorador = idMorador;

        const veiculos = await this.#veiculoDAO.findByField("idMorador", morador.idMorador);
        if (veiculos.length > 0) {
            throw new ErrorResponse(
                400,
                "Morador com veiculo",
                { message: "Nao e possivel excluir: o morador tem " + veiculos.length + " veiculo(s) cadastrado(s)." }
            );
        }

        return this.#moradorDAO.delete(morador);
    }
}
