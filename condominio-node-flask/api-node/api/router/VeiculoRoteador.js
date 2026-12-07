const express = require("express");

module.exports = class VeiculoRoteador {
    #router;
    #jwtMiddleware;
    #veiculoMiddleware;
    #veiculoControl;

    constructor(jwtMiddleware, veiculoMiddleware, veiculoControl) {
        console.log('VeiculoRoteador.constructor()');
        this.#router = express.Router();
        this.#jwtMiddleware = jwtMiddleware;
        this.#veiculoMiddleware = veiculoMiddleware;
        this.#veiculoControl = veiculoControl;
    }

    createRoutes = () => {
        console.log('VeiculoRoteador.createRoutes()');

        this.#router.post("/",
            this.#jwtMiddleware.validateToken,
            this.#veiculoMiddleware.validateBody,
            this.#veiculoControl.store
        );

        this.#router.get("/",
            this.#jwtMiddleware.validateToken,
            this.#veiculoControl.index
        );

        this.#router.get("/:idVeiculo",
            this.#jwtMiddleware.validateToken,
            this.#veiculoMiddleware.validateIdParam,
            this.#veiculoControl.show
        );

        this.#router.put("/:idVeiculo",
            this.#jwtMiddleware.validateToken,
            this.#veiculoMiddleware.validateIdParam,
            this.#veiculoMiddleware.validateBody,
            this.#veiculoControl.update
        );

        this.#router.delete("/:idVeiculo",
            this.#jwtMiddleware.validateToken,
            this.#veiculoMiddleware.validateIdParam,
            this.#veiculoControl.destroy
        );

        return this.#router;
    }
}
