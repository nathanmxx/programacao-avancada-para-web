module.exports = class Veiculo {
    #idVeiculo;
    #placa;
    #modelo;
    #cor;
    #idMorador;

    get idVeiculo() {
        return this.#idVeiculo;
    }
    set idVeiculo(value) {
        const parsed = Number(value);
        if (!Number.isInteger(parsed)) {
            throw new Error("idVeiculo deve ser um numero inteiro.");
        }
        if (parsed <= 0) {
            throw new Error("idVeiculo deve ser maior que zero.");
        }
        this.#idVeiculo = parsed;
    }

    get placa() {
        return this.#placa;
    }
    set placa(value) {
        if (typeof value !== "string") {
            throw new Error("placa deve ser uma string.");
        }
        const placa = value.trim().toUpperCase();
        if (placa.length < 7 || placa.length > 10) {
            throw new Error("placa deve ter de 7 a 10 caracteres.");
        }
        this.#placa = placa;
    }

    get modelo() {
        return this.#modelo;
    }
    set modelo(value) {
        if (typeof value !== "string") {
            throw new Error("modelo deve ser uma string.");
        }
        const modelo = value.trim();
        if (modelo.length < 2) {
            throw new Error("modelo deve ter pelo menos 2 caracteres.");
        }
        this.#modelo = modelo;
    }

    get cor() {
        return this.#cor;
    }
    set cor(value) {
        if (typeof value !== "string") {
            throw new Error("cor deve ser uma string.");
        }
        const cor = value.trim();
        if (cor.length < 3) {
            throw new Error("cor deve ter pelo menos 3 caracteres.");
        }
        this.#cor = cor;
    }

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
}
