module.exports = class ApartamentoDAO {
    #database;

    constructor(databaseDependency) {
        console.log("ApartamentoDAO.constructor()");
        this.#database = databaseDependency;
    }

    create = async (objApartamento) => {
        const SQL = "INSERT INTO apartamentos (numero, bloco, andar, area) VALUES (?, ?, ?, ?);";
        const params = [
            objApartamento.numero,
            objApartamento.bloco,
            objApartamento.andar,
            objApartamento.area
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        if (!resultado.insertId) {
            throw new Error("Falha ao inserir apartamento");
        }
        console.log("ApartamentoDAO.create()");
        return resultado.insertId;
    };

    delete = async (objApartamento) => {
        const SQL = "DELETE FROM apartamentos WHERE idApartamento = ?;";
        const params = [objApartamento.idApartamento];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("ApartamentoDAO.delete()");
        return resultado.affectedRows > 0;
    };

    update = async (objApartamento) => {
        const SQL = "UPDATE apartamentos SET numero = ?, bloco = ?, andar = ?, area = ? WHERE idApartamento = ?;";
        const params = [
            objApartamento.numero,
            objApartamento.bloco,
            objApartamento.andar,
            objApartamento.area,
            objApartamento.idApartamento
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("ApartamentoDAO.update()");
        return resultado.affectedRows > 0;
    };

    findAll = async () => {
        const SQL = "SELECT * FROM apartamentos ORDER BY bloco, numero;";
        const [resultado] = await this.#database.execute(SQL);
        console.log("ApartamentoDAO.findAll()");
        return resultado;
    };

    findById = async (idApartamento) => {
        const resultado = await this.findByField("idApartamento", idApartamento);
        console.log("ApartamentoDAO.findById()");
        return resultado[0] || null;
    };

    findByField = async (field, value) => {
        const allowedFields = ["idApartamento", "numero", "bloco", "andar"];
        if (!allowedFields.includes(field)) {
            throw new Error("Campo invalido para busca: " + field);
        }
        const SQL = "SELECT * FROM apartamentos WHERE " + field + " = ?;";
        const params = [value];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("ApartamentoDAO.findByField()");
        return resultado || [];
    };
};
