const express = require("express");
const ErrorResponse = require("./api/http/ErrorResponse");
const Logger = require("./api/utils/Logger");

const JwtMiddleware = require("./api/middleware/JwtMiddleware");

const ApartamentoRoteador = require("./api/router/ApartamentoRoteador");
const MoradorRoteador = require("./api/router/MoradorRoteador");
const VeiculoRoteador = require("./api/router/VeiculoRoteador");
const UsuarioRoteador = require("./api/router/UsuarioRoteador");

const ApartamentoMiddleware = require("./api/middleware/ApartamentoMiddleware");
const MoradorMiddleware = require("./api/middleware/MoradorMiddleware");
const VeiculoMiddleware = require("./api/middleware/VeiculoMiddleware");
const UsuarioMiddleware = require("./api/middleware/UsuarioMiddleware");

const ApartamentoControl = require("./api/control/ApartamentoControl");
const MoradorControl = require("./api/control/MoradorControl");
const VeiculoControl = require("./api/control/VeiculoControl");
const UsuarioControl = require("./api/control/UsuarioControl");

const ApartamentoService = require("./api/service/ApartamentoService");
const MoradorService = require("./api/service/MoradorService");
const VeiculoService = require("./api/service/VeiculoService");
const UsuarioService = require("./api/service/UsuarioService");

const ApartamentoDAO = require("./api/dao/ApartamentoDAO");
const MoradorDAO = require("./api/dao/MoradorDAO");
const VeiculoDAO = require("./api/dao/VeiculoDAO");
const UsuarioDAO = require("./api/dao/UsuarioDAO");

const MysqlDatabase = require("./api/database/MysqlDatabase");

module.exports = class Server {
    #porta;
    #app;

    #jwtMiddleware;

    #apartamentoDAO;
    #moradorDAO;
    #veiculoDAO;
    #usuarioDAO;

    constructor(porta) {
        this.#porta = porta ?? 8080;
    }

    init = async () => {
        this.#app = express();

        this.#app.use(express.json());

        this.#app.use(express.static(__dirname + "/../frontend-node"));

        this.beforeRouting();

        this.#jwtMiddleware = new JwtMiddleware();

        const db = await MysqlDatabase.getPool();

        this.#apartamentoDAO = new ApartamentoDAO(db);
        this.#moradorDAO = new MoradorDAO(db);
        this.#veiculoDAO = new VeiculoDAO(db);
        this.#usuarioDAO = new UsuarioDAO(db);

        this.setupApartamento();
        this.setupMorador();
        this.setupVeiculo();
        this.setupUsuario();

        this.errorHandler();
    }

    setupApartamento = () => {
        console.log("Setup Apartamento");

        const apartamentoMiddleware = new ApartamentoMiddleware();

        const apartamentoService = new ApartamentoService(this.#apartamentoDAO, this.#moradorDAO);
        const apartamentoControl = new ApartamentoControl(apartamentoService);

        const apartamentoRoteador = new ApartamentoRoteador(
            this.#jwtMiddleware,
            apartamentoMiddleware,
            apartamentoControl
        );

        this.#app.use("/api/v1/apartamentos", apartamentoRoteador.createRoutes());
    }

    setupMorador = () => {
        console.log("Setup Morador");

        const moradorMiddleware = new MoradorMiddleware();

        const moradorService = new MoradorService(
            this.#moradorDAO,
            this.#apartamentoDAO,
            this.#veiculoDAO
        );
        const moradorControl = new MoradorControl(moradorService);

        const moradorRoteador = new MoradorRoteador(
            this.#jwtMiddleware,
            moradorMiddleware,
            moradorControl
        );

        this.#app.use("/api/v1/moradores", moradorRoteador.createRoutes());
    }

    setupVeiculo = () => {
        console.log("Setup Veiculo");

        const veiculoMiddleware = new VeiculoMiddleware();

        const veiculoService = new VeiculoService(this.#veiculoDAO, this.#moradorDAO);
        const veiculoControl = new VeiculoControl(veiculoService);

        const veiculoRoteador = new VeiculoRoteador(
            this.#jwtMiddleware,
            veiculoMiddleware,
            veiculoControl
        );

        this.#app.use("/api/v1/veiculos", veiculoRoteador.createRoutes());
    }

    setupUsuario = () => {
        console.log("Setup Usuario");

        const usuarioMiddleware = new UsuarioMiddleware();
        const usuarioService = new UsuarioService(this.#usuarioDAO);
        const usuarioControl = new UsuarioControl(usuarioService);

        const usuarioRoteador = new UsuarioRoteador(
            this.#jwtMiddleware,
            usuarioMiddleware,
            usuarioControl
        );

        this.#app.use("/api/v1/usuarios", usuarioRoteador.createRoutes());
    }

    beforeRouting = () => {
        this.#app.use((req, res, next) => {
            console.log("------------------------------------------------------------------");
            next();
        });
    }

    errorHandler = () => {
        this.#app.use((error, req, res, next) => {
            if (error instanceof ErrorResponse) {
                console.log("Server.errorHandler()");
                return res.status(error.httpCode).json({
                    success: false,
                    message: error.message,
                    error: error.error
                });
            }

            const resposta = {
                success: false,
                message: "Ocorreu um erro interno no servidor",
                error: { message: error.message || "Erro interno", code: error.code }
            };
            console.error("Erro capturado:", resposta);
            Logger.log(resposta);
            res.status(500).json(resposta);
        });
    }

    run = () => {
        this.#app.listen(this.#porta, () => {
            console.log("Server rodando em http://localhost:" + this.#porta + "/Login.html");
        });
    }
}
