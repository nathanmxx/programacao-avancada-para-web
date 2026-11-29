module.exports = class MoradorDAO {
    #database;

    constructor(databaseDependency) {
        console.log("MoradorDAO.constructor()");
        this.#database = databaseDependency;
    }

    create = async (objMorador) => {
        const SQL = "INSERT INTO moradores (nomeMorador, cpf, email, telefone, idApartamento) VALUES (?, ?, ?, ?, ?);";
        const params = [
            objMorador.nomeMorador,
            objMorador.cpf,
            objMorador.email,
            objMorador.telefone,
            objMorador.idApartamento
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        if (!resultado.insertId) {
            throw new Error("Falha ao inserir morador");
        }
        console.log("MoradorDAO.create()");
        return resultado.insertId;
    };

    delete = async (objMorador) => {
        const SQL = "DELETE FROM moradores WHERE idMorador = ?;";
        const params = [objMorador.idMorador];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("MoradorDAO.delete()");
        return resultado.affectedRows > 0;
    };

    update = async (objMorador) => {
        const SQL = "UPDATE moradores SET nomeMorador = ?, cpf = ?, email = ?, telefone = ?, idApartamento = ? WHERE idMorador = ?;";
        const params = [
            objMorador.nomeMorador,
            objMorador.cpf,
            objMorador.email,
            objMorador.telefone,
            objMorador.idApartamento,
            objMorador.idMorador
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("MoradorDAO.update()");
        return resultado.affectedRows > 0;
    };

    findAll = async () => {
        const SQL = `
            SELECT moradores.*, apartamentos.numero, apartamentos.bloco
            FROM moradores
            JOIN apartamentos ON apartamentos.idApartamento = moradores.idApartamento
            ORDER BY moradores.nomeMorador;`;
        const [resultado] = await this.#database.execute(SQL);
        console.log("MoradorDAO.findAll()");
        return resultado;
    };

    findById = async (idMorador) => {
        const resultado = await this.findByField("idMorador", idMorador);
        console.log("MoradorDAO.findById()");
        return resultado[0] || null;
    };

    findByField = async (field, value) => {
        const allowedFields = ["idMorador", "nomeMorador", "cpf", "email", "idApartamento"];
        if (!allowedFields.includes(field)) {
            throw new Error("Campo invalido para busca: " + field);
        }
        const SQL = "SELECT * FROM moradores WHERE " + field + " = ?;";
        const params = [value];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("MoradorDAO.findByField()");
        return resultado || [];
    };
};
