const Apartamento = require("../model/Apartamento");
const ErrorResponse = require("../http/ErrorResponse");

module.exports = class ApartamentoService {
    #apartamentoDAO;
    #moradorDAO;

    constructor(apartamentoDAODependency, moradorDAODependency) {
        console.log("ApartamentoService.constructor()");
        this.#apartamentoDAO = apartamentoDAODependency;
        this.#moradorDAO = moradorDAODependency;
    }

    createApartamento = async (apartamentoBodyRequest) => {
        console.log("ApartamentoService.createApartamento()");

        const apartamento = new Apartamento();

        apartamento.numero = apartamentoBodyRequest.numero;
        apartamento.bloco = apartamentoBodyRequest.bloco;
        apartamento.andar = apartamentoBodyRequest.andar;
        apartamento.area = apartamentoBodyRequest.area;

        const resultado = await this.#apartamentoDAO.findByField("numero", apartamento.numero);
        if (resultado.length > 0) {
            throw new ErrorResponse(
                400,
                "Apartamento ja existe",
                { message: "Ja existe o apartamento numero " + apartamento.numero }
            );
        }

        return this.#apartamentoDAO.create(apartamento);
    }

    findAll = async () => {
        console.log("ApartamentoService.findAll()");
        return this.#apartamentoDAO.findAll();
    }

    findById = async (idApartamento) => {
        console.log("ApartamentoService.findById()");
        const apartamento = new Apartamento();
        apartamento.idApartamento = idApartamento;
        return this.#apartamentoDAO.findById(apartamento.idApartamento);
    }

    updateApartamento = async (idApartamento, jsonApartamento) => {
        console.log("ApartamentoService.updateApartamento()");

        const apartamento = new Apartamento();
        apartamento.idApartamento = idApartamento;
        apartamento.numero = jsonApartamento.numero;
        apartamento.bloco = jsonApartamento.bloco;
        apartamento.andar = jsonApartamento.andar;
        apartamento.area = jsonApartamento.area;

        return this.#apartamentoDAO.update(apartamento);
    }

    deleteApartamento = async (idApartamento) => {
        console.log("ApartamentoService.deleteApartamento()");

        const apartamento = new Apartamento();
        apartamento.idApartamento = idApartamento;

        const moradores = await this.#moradorDAO.findByField("idApartamento", apartamento.idApartamento);
        if (moradores.length > 0) {
            throw new ErrorResponse(
                400,
                "Apartamento com morador",
                { message: "Nao e possivel excluir: o apartamento tem " + moradores.length + " morador(es) cadastrado(s)." }
            );
        }

        return this.#apartamentoDAO.delete(apartamento);
    }
}
