import ApiService from './ApiService.js';

export default class Sessao {
    getToken() {
        return localStorage.getItem("token");
    }

    getUsuario() {
        const texto = localStorage.getItem("usuario");
        if (texto) {
            return JSON.parse(texto);
        }
        return null;
    }

    exigirLogin() {
        if (!this.getToken()) {
            window.location.href = "login.html";
        }
    }

    criarApi() {
        return new ApiService(this.getToken());
    }

    sair() {
        localStorage.removeItem("token");
        localStorage.removeItem("usuario");
        window.location.href = "login.html";
    }

    verificarAcesso(resposta) {
        if (resposta.success == false && resposta.message == "Acesso não autorizado") {
            alert("Sua sessão expirou. Faça login novamente.");
            this.sair();
            return false;
        }
        return true;
    }

    montarBarra() {
        const usuario = this.getUsuario();
        if (usuario) {
            document.getElementById("nomeUsuario").textContent = usuario.nomeUsuario;
        }
        document.getElementById("btnSair").onclick = () => {
            this.sair();
        };
    }
}
