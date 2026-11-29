const bcrypt = require("bcrypt");
const Usuario = require("../model/Usuario");

module.exports = class UsuarioDAO {
    #database;

    constructor(databaseDependency) {
        console.log("UsuarioDAO.constructor()");
        this.#database = databaseDependency;
    }

    create = async (objUsuario) => {
        const senhaHash = await bcrypt.hash(objUsuario.senha, 12);
        const SQL = "INSERT INTO usuarios (nomeUsuario, email, senha) VALUES (?, ?, ?);";
        const params = [objUsuario.nomeUsuario, objUsuario.email, senhaHash];
        const [resultado] = await this.#database.execute(SQL, params);
        if (!resultado.insertId) {
            throw new Error("Falha ao inserir usuario");
        }
        console.log("UsuarioDAO.create()");
        return resultado.insertId;
    };

    delete = async (objUsuario) => {
        const SQL = "DELETE FROM usuarios WHERE idUsuario = ?;";
        const params = [objUsuario.idUsuario];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("UsuarioDAO.delete()");
        return resultado.affectedRows > 0;
    };

    update = async (objUsuario) => {
        let SQL = "";
        let params = [];

        if (objUsuario.senha) {
            const senhaHash = await bcrypt.hash(objUsuario.senha, 12);
            SQL = "UPDATE usuarios SET nomeUsuario = ?, email = ?, senha = ? WHERE idUsuario = ?;";
            params = [objUsuario.nomeUsuario, objUsuario.email, senhaHash, objUsuario.idUsuario];
        } else {
            SQL = "UPDATE usuarios SET nomeUsuario = ?, email = ? WHERE idUsuario = ?;";
            params = [objUsuario.nomeUsuario, objUsuario.email, objUsuario.idUsuario];
        }

        const [resultado] = await this.#database.execute(SQL, params);
        console.log("UsuarioDAO.update()");
        return resultado.affectedRows > 0;
    };

    findAll = async () => {
        const SQL = "SELECT idUsuario, nomeUsuario, email FROM usuarios ORDER BY nomeUsuario;";
        const [resultado] = await this.#database.execute(SQL);
        console.log("UsuarioDAO.findAll()");
        return resultado;
    };

    findById = async (idUsuario) => {
        const resultado = await this.findByField("idUsuario", idUsuario);
        console.log("UsuarioDAO.findById()");
        return resultado[0] || null;
    };

    findByField = async (field, value) => {
        const allowedFields = ["idUsuario", "nomeUsuario", "email"];
        if (!allowedFields.includes(field)) {
            throw new Error("Campo invalido para busca: " + field);
        }
        const SQL = "SELECT idUsuario, nomeUsuario, email FROM usuarios WHERE " + field + " = ?;";
        const params = [value];
        const [resultado] = await this.#database.execute(SQL, params);
        console.log("UsuarioDAO.findByField()");
        return resultado || [];
    };

    login = async (objUsuario) => {
        const SQL = "SELECT idUsuario, nomeUsuario, email, senha FROM usuarios WHERE email = ?;";
        const params = [objUsuario.email];
        const [resultado] = await this.#database.execute(SQL, params);

        if (resultado.length === 0) {
            console.log("Email nao encontrado");
            return null;
        }

        const usuarioDB = resultado[0];

        const senhaValida = await bcrypt.compare(objUsuario.senha, usuarioDB.senha);
        if (!senhaValida) {
            console.log("Senha invalida");
            return null;
        }

        const usuario = new Usuario();
        usuario.idUsuario = usuarioDB.idUsuario;
        usuario.nomeUsuario = usuarioDB.nomeUsuario;
        usuario.email = usuarioDB.email;

        console.log("UsuarioDAO.login()");
        return usuario;
    };
};
