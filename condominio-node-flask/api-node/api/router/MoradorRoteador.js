const express = require("express");

module.exports = class MoradorRoteador {
    #router;
    #jwtMiddleware;
    #moradorMiddleware;
    #moradorControl;

    constructor(jwtMiddleware, moradorMiddleware, moradorControl) {
        console.log('MoradorRoteador.constructor()');
        this.#router = express.Router();
        this.#jwtMiddleware = jwtMiddleware;
        this.#moradorMiddleware = moradorMiddleware;
        this.#moradorControl = moradorControl;
    }

    createRoutes = () => {
        console.log('MoradorRoteador.createRoutes()');

        this.#router.post("/",
            this.#jwtMiddleware.validateToken,
            this.#moradorMiddleware.validateBody,
            this.#moradorControl.store
        );

        this.#router.get("/",
            this.#jwtMiddleware.validateToken,
            this.#moradorControl.index
        );

        this.#router.get("/:idMorador",
            this.#jwtMiddleware.validateToken,
            this.#moradorMiddleware.validateIdParam,
            this.#moradorControl.show
        );

        this.#router.put("/:idMorador",
            this.#jwtMiddleware.validateToken,
            this.#moradorMiddleware.validateIdParam,
            this.#moradorMiddleware.validateBody,
            this.#moradorControl.update
        );

        this.#router.delete("/:idMorador",
            this.#jwtMiddleware.validateToken,
            this.#moradorMiddleware.validateIdParam,
            this.#moradorControl.destroy
        );

        return this.#router;
    }
}
