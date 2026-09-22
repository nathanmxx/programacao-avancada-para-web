import Sessao from './Sessao.js';

const sessao = new Sessao();
sessao.exigirLogin();

document.addEventListener("DOMContentLoaded", async () => {
    sessao.montarBarra();
    const api = sessao.criarApi();

    const divBotoes = document.getElementById("divBotoes");
    const divTabela = document.getElementById("divTabela");
    const tituloTabela = document.getElementById("tituloTabela");

    const ENTIDADES = [
        {
            titulo: "Apartamentos", rota: "apartamentos",
            colunas: [["ID", "idApartamento"], ["Número", "numero"], ["Bloco", "bloco"], ["Andar", "andar"], ["Área (m²)", "area"]]
        },
        {
            titulo: "Moradores", rota: "moradores",
            colunas: [["ID", "idMorador"], ["Nome", "nomeMorador"], ["CPF", "cpf"], ["E-mail", "email"], ["Telefone", "telefone"], ["Apartamento", "idApartamento"]]
        },
        {
            titulo: "Áreas Comuns", rota: "areas",
            colunas: [["ID", "idArea"], ["Nome", "nomeArea"], ["Capacidade", "capacidade"], ["Descrição", "descricao"]]
        },
        {
            titulo: "Veículos", rota: "veiculos",
            colunas: [["ID", "idVeiculo"], ["Placa", "placa"], ["Modelo", "modelo"], ["Cor", "cor"], ["Morador", "idMorador"]]
        },
        {
            titulo: "Reservas", rota: "reservas",
            colunas: [["ID", "idReserva"], ["Data", "dataReserva"], ["Início", "horarioInicio"], ["Fim", "horarioFim"], ["Morador", "idMorador"], ["Área", "idArea"]]
        },
        {
            titulo: "Ocorrências", rota: "ocorrencias",
            colunas: [["ID", "idOcorrencia"], ["Título", "titulo"], ["Descrição", "descricao"], ["Data", "dataOcorrencia"], ["Status", "status"], ["Morador", "idMorador"]]
        }
    ];

    const respApartamentos = await api.get("/apartamentos");
    if (!sessao.verificarAcesso(respApartamentos)) return;

    const respMoradores = await api.get("/moradores");
    const respAreas = await api.get("/areas");

    const apartamentos = respApartamentos.data.apartamentos;
    const moradores = respMoradores.data.moradores;
    const areas = respAreas.data.areas;

    function traduzir(campo, valor) {
        if (campo == "idApartamento") {
            const apartamento = apartamentos.find(a => a.idApartamento == valor);
            if (apartamento) return apartamento.numero + " - Bloco " + apartamento.bloco;
        }
        if (campo == "idMorador") {
            const morador = moradores.find(m => m.idMorador == valor);
            if (morador) return morador.nomeMorador;
        }
        if (campo == "idArea") {
            const area = areas.find(a => a.idArea == valor);
            if (area) return area.nomeArea;
        }
        return valor;
    }

    async function carregarTabela(entidade) {
        tituloTabela.textContent = entidade.titulo;
        divTabela.innerHTML = "";

        const resposta = await api.get("/" + entidade.rota);
        if (!sessao.verificarAcesso(resposta)) return;

        const registros = resposta.data[entidade.rota];
        tituloTabela.textContent = entidade.titulo + " (" + registros.length + ")";

        if (registros.length == 0) {
            divTabela.textContent = "Nenhum registro cadastrado.";
            return;
        }

        const table = document.createElement("table");
        table.className = "table table-bordered table-striped";

        const thead = document.createElement("thead");
        thead.className = "table-light";
        const trHead = document.createElement("tr");
        entidade.colunas.forEach(coluna => {
            const th = document.createElement("th");
            th.textContent = coluna[0];
            trHead.appendChild(th);
        });
        thead.appendChild(trHead);
        table.appendChild(thead);

        const tbody = document.createElement("tbody");
        registros.forEach(registro => {
            const tr = document.createElement("tr");
            entidade.colunas.forEach(coluna => {
                const campo = coluna[1];
                const td = document.createElement("td");
                if (coluna[0] == "ID") {
                    td.textContent = registro[campo];
                } else {
                    td.textContent = traduzir(campo, registro[campo]);
                }
                tr.appendChild(td);
            });
            tbody.appendChild(tr);
        });
        table.appendChild(tbody);

        divTabela.appendChild(table);
    }

    let botaoAtivo = null;
    let primeiroBotao = null;

    ENTIDADES.forEach(entidade => {
        const btn = document.createElement("button");
        btn.textContent = entidade.titulo;
        btn.className = "btn btn-outline-primary me-2 mb-2";

        btn.onclick = function () {
            if (botaoAtivo != null) {
                botaoAtivo.className = "btn btn-outline-primary me-2 mb-2";
            }
            btn.className = "btn btn-primary me-2 mb-2";
            botaoAtivo = btn;
            carregarTabela(entidade);
        };

        if (primeiroBotao == null) {
            primeiroBotao = btn;
        }
        divBotoes.appendChild(btn);
    });

    primeiroBotao.onclick();
});
