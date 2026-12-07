const express = require("express");

module.exports = class UsuarioRoteador {
    #router;
    #jwtMiddleware;
    #usuarioMiddleware;
    #usuarioControl;

    constructor(jwtMiddleware, usuarioMiddleware, usuarioControl) {
        console.log("UsuarioRoteador.constructor()");
        this.#router = express.Router();
        this.#jwtMiddleware = jwtMiddleware;
        this.#usuarioMiddleware = usuarioMiddleware;
        this.#usuarioControl = usuarioControl;
    }

    createRoutes = () => {
        console.log("UsuarioRoteador.createRoutes()");

        this.#router.post("/login",
            this.#usuarioMiddleware.validateLoginBody,
            this.#usuarioControl.login
        );

        this.#router.post("/",
            this.#jwtMiddleware.validateToken,
            this.#usuarioMiddleware.validateBody,
            this.#usuarioControl.store
        );

        this.#router.get("/",
            this.#jwtMiddleware.validateToken,
            this.#usuarioControl.index
        );

        this.#router.get("/:idUsuario",
            this.#jwtMiddleware.validateToken,
            this.#usuarioMiddleware.validateIdParam,
            this.#usuarioControl.show
        );

        this.#router.put("/:idUsuario",
            this.#jwtMiddleware.validateToken,
            this.#usuarioMiddleware.validateIdParam,
            this.#usuarioMiddleware.validateBody,
            this.#usuarioControl.update
        );

        this.#router.delete("/:idUsuario",
            this.#jwtMiddleware.validateToken,
            this.#usuarioMiddleware.validateIdParam,
            this.#usuarioControl.destroy
        );

        return this.#router;
    }
}
