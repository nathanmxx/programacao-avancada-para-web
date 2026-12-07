const express = require("express");

module.exports = class ApartamentoRoteador {
    #router;
    #jwtMiddleware;
    #apartamentoMiddleware;
    #apartamentoControl;

    constructor(jwtMiddleware, apartamentoMiddleware, apartamentoControl) {
        console.log('ApartamentoRoteador.constructor()');
        this.#router = express.Router();
        this.#jwtMiddleware = jwtMiddleware;
        this.#apartamentoMiddleware = apartamentoMiddleware;
        this.#apartamentoControl = apartamentoControl;
    }

    createRoutes = () => {
        console.log('ApartamentoRoteador.createRoutes()');

        this.#router.post("/",
            this.#jwtMiddleware.validateToken,
            this.#apartamentoMiddleware.validateBody,
            this.#apartamentoControl.store
        );

        this.#router.get("/",
            this.#jwtMiddleware.validateToken,
            this.#apartamentoControl.index
        );

        this.#router.get("/:idApartamento",
            this.#jwtMiddleware.validateToken,
            this.#apartamentoMiddleware.validateIdParam,
            this.#apartamentoControl.show
        );

        this.#router.put("/:idApartamento",
            this.#jwtMiddleware.validateToken,
            this.#apartamentoMiddleware.validateIdParam,
            this.#apartamentoMiddleware.validateBody,
            this.#apartamentoControl.update
        );

        this.#router.delete("/:idApartamento",
            this.#jwtMiddleware.validateToken,
            this.#apartamentoMiddleware.validateIdParam,
            this.#apartamentoControl.destroy
        );

        return this.#router;
    }
}
