module.exports = class VeiculoDAO {
    #database;

    constructor(databaseDependency) {
        console.log("VeiculoDAO.constructor()");
        this.#database = databaseDependency;
    }

    create = async (objVeiculo) => {
        const SQL = "INSERT INTO veiculos (placa, modelo, cor, idMorador) VALUES (?, ?, ?, ?);";
        const params = [
            objVeiculo.placa,
            objVeiculo.modelo,
            objVeiculo.cor,
            objVeiculo.idMorador
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        if (!resultado.insertId) {
            throw new Error("Falha ao inserir veiculo");
        }
        console.log("VeiculoDAO.create()");
        return resultado.insertId;
    };

    delete = async (objVeiculo) => {
        const SQL = "DELETE FROM veiculos WHERE idVeiculo = ?;";
        const params = [objVeiculo.idVeiculo];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("VeiculoDAO.delete()");
        return resultado.affectedRows > 0;
    };

    update = async (objVeiculo) => {
        const SQL = "UPDATE veiculos SET placa = ?, modelo = ?, cor = ?, idMorador = ? WHERE idVeiculo = ?;";
        const params = [
            objVeiculo.placa,
            objVeiculo.modelo,
            objVeiculo.cor,
            objVeiculo.idMorador,
            objVeiculo.idVeiculo
        ];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("VeiculoDAO.update()");
        return resultado.affectedRows > 0;
    };

    findAll = async () => {
        const SQL = `
            SELECT veiculos.*, moradores.nomeMorador
            FROM veiculos
            JOIN moradores ON moradores.idMorador = veiculos.idMorador
            ORDER BY veiculos.placa;`;
        const [resultado] = await this.#database.execute(SQL);
        console.log("VeiculoDAO.findAll()");
        return resultado;
    };

    findById = async (idVeiculo) => {
        const resultado = await this.findByField("idVeiculo", idVeiculo);
        console.log("VeiculoDAO.findById()");
        return resultado[0] || null;
    };

    findByField = async (field, value) => {
        const allowedFields = ["idVeiculo", "placa", "modelo", "cor", "idMorador"];
        if (!allowedFields.includes(field)) {
            throw new Error("Campo invalido para busca: " + field);
        }
        const SQL = "SELECT * FROM veiculos WHERE " + field + " = ?;";
        const params = [value];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("VeiculoDAO.findByField()");
        return resultado || [];
    };
};
