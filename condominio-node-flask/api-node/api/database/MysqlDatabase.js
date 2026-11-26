const mysql = require("mysql2/promise");

module.exports = class MysqlDatabase {
    static #pool;

    static async connect() {
        if (!MysqlDatabase.#pool) {
            MysqlDatabase.#pool = mysql.createPool({
                host: process.env.DB_HOST || "127.0.0.1",
                user: process.env.DB_USER || "root",

                password: process.env.DB_PASSWORD || "",
                database: process.env.DB_NAME || "condominio_db",
                port: Number(process.env.DB_PORT || 3306),
                waitForConnections: true,
                connectionLimit: 25,
                queueLimit: 0
            });

            try {
                const connection = await MysqlDatabase.#pool.getConnection();
                console.log("Conectado ao MySQL com sucesso!");
                connection.release();
            } catch (error) {
                console.error("Falha ao conectar ao MySQL:", error.message);
                console.error("A aplicacao nao pode continuar a execucao.");
                process.exit(1);
            }
        }
        return MysqlDatabase.#pool;
    }

    static async getPool() {
        return await MysqlDatabase.connect();
    }
};
