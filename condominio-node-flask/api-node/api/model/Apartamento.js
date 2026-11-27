module.exports = class Apartamento {
    #idApartamento;
    #numero;
    #bloco;
    #andar;
    #area;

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

    get numero() {
        return this.#numero;
    }
    set numero(value) {
        if (typeof value !== "string") {
            throw new Error("numero deve ser uma string.");
        }
        const numero = value.trim();
        if (numero.length < 1 || numero.length > 10) {
            throw new Error("numero deve ter de 1 a 10 caracteres.");
        }
        this.#numero = numero;
    }

    get bloco() {
        return this.#bloco;
    }
    set bloco(value) {
        if (typeof value !== "string") {
            throw new Error("bloco deve ser uma string.");
        }
        const bloco = value.trim();
        if (bloco.length < 1 || bloco.length > 10) {
            throw new Error("bloco deve ter de 1 a 10 caracteres.");
        }
        this.#bloco = bloco;
    }

    get andar() {
        return this.#andar;
    }
    set andar(value) {
        const parsed = Number(value);
        if (!Number.isInteger(parsed)) {
            throw new Error("andar deve ser um numero inteiro.");
        }
        if (parsed < 0) {
            throw new Error("andar nao pode ser negativo.");
        }
        this.#andar = parsed;
    }

    get area() {
        return this.#area;
    }
    set area(value) {
        const parsed = Number(value);
        if (Number.isNaN(parsed)) {
            throw new Error("area deve ser um numero.");
        }
        if (parsed <= 0) {
            throw new Error("area deve ser maior que zero.");
        }
        this.#area = parsed;
    }
}
