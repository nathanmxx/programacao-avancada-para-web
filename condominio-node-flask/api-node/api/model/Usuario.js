module.exports = class Usuario {
    #idUsuario;
    #nomeUsuario;
    #email;
    #senha;

    get idUsuario() {
        return this.#idUsuario;
    }
    set idUsuario(value) {
        const parsed = Number(value);
        if (!Number.isInteger(parsed)) {
            throw new Error("idUsuario deve ser um numero inteiro.");
        }
        if (parsed <= 0) {
            throw new Error("idUsuario deve ser maior que zero.");
        }
        this.#idUsuario = parsed;
    }

    get nomeUsuario() {
        return this.#nomeUsuario;
    }
    set nomeUsuario(value) {
        if (typeof value !== "string") {
            throw new Error("nomeUsuario deve ser uma string.");
        }
        const nome = value.trim();
        if (nome.length < 3) {
            throw new Error("nomeUsuario deve ter pelo menos 3 caracteres.");
        }
        this.#nomeUsuario = nome;
    }

    get email() {
        return this.#email;
    }
    set email(value) {
        if (typeof value !== "string") {
            throw new Error("email deve ser uma string.");
        }
        const email = value.trim();
        if (email.length < 5 || email.includes("@") === false) {
            throw new Error("email invalido.");
        }
        this.#email = email;
    }

    get senha() {
        return this.#senha;
    }
    set senha(value) {
        if (typeof value !== "string") {
            throw new Error("senha deve ser uma string.");
        }
        if (value.length < 6) {
            throw new Error("senha deve ter pelo menos 6 caracteres.");
        }
        this.#senha = value;
    }
}
