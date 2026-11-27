module.exports = class Morador {
    #idMorador;
    #nomeMorador;
    #cpf;
    #email;
    #telefone;
    #idApartamento;

    get idMorador() {
        return this.#idMorador;
    }
    set idMorador(value) {
        const parsed = Number(value);
        if (!Number.isInteger(parsed)) {
            throw new Error("idMorador deve ser um numero inteiro.");
        }
        if (parsed <= 0) {
            throw new Error("idMorador deve ser maior que zero.");
        }
        this.#idMorador = parsed;
    }

    get nomeMorador() {
        return this.#nomeMorador;
    }
    set nomeMorador(value) {
        if (typeof value !== "string") {
            throw new Error("nomeMorador deve ser uma string.");
        }
        const nome = value.trim();
        if (nome.length < 3) {
            throw new Error("nomeMorador deve ter pelo menos 3 caracteres.");
        }
        this.#nomeMorador = nome;
    }

    get cpf() {
        return this.#cpf;
    }
    set cpf(value) {
        if (typeof value !== "string") {
            throw new Error("cpf deve ser uma string.");
        }
        const cpf = value.trim();
        if (cpf.length < 11) {
            throw new Error("cpf deve ter pelo menos 11 caracteres.");
        }
        this.#cpf = cpf;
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

    get telefone() {
        return this.#telefone;
    }
    set telefone(value) {
        if (value === null || value === undefined || value === "") {
            this.#telefone = "";
            return;
        }
        if (typeof value !== "string") {
            throw new Error("telefone deve ser uma string.");
        }
        this.#telefone = value.trim();
    }

    get idApartamento() {
        return this.#idApartamento;
    }
    set idApartamento(value) {
        const parsed = Number(value);
        if (!Number.isInteger(parsed)) {
            throw new Error("idApartamento deve ser um numero inteiro.");
        }
        if (parsed <= 0) {
            throw new Error("idApartamento deve ser maior que zero.");
        }
        this.#idApartamento = parsed;
    }
}
