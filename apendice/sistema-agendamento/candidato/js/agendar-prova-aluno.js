$(document).ready(function () {
    // Carregar provas
    $.getJSON("/wp-content/themes/boxshop/sistema-agendamento/obter-provas.php", function (dados) {
        let options = '<option value="">Selecione</option>';
        $.each(dados, function (i, item) {
            options += `<option value="${item.Id}">${item.Nome}</option>`;
        });
        $("#prova").html(options);
    });

    // Carregar unidades
    $.getJSON("/wp-content/themes/boxshop/sistema-agendamento/obter-unidades.php", function (dados) {
        let options = '<option value="">Selecione</option>';
        $.each(dados, function (i, item) {
            options += `<option value="${item.id}">${item.nome}</option>`;
        });
        $("#unidade").html(options);
    });

    // Carregar datas disponíveis ao selecionar prova + unidade
    $("#prova, #unidade").on("change", function () {
        const prova = $("#prova").val();
        const unidade = $("#unidade").val();

        if (unidade) {
            $.getJSON("/wp-content/themes/boxshop/sistema-agendamento/obter-datas-disponiveis.php", { unidade }, function (datas) {
                flatpickr("#data", {
                    dateFormat: "Y-m-d",
                    enable: datas,
                    onChange: function (selectedDates, dateStr) {
                        $("#horario").html('<option value="">Carregando horários...</option>');
                        $.getJSON("/wp-content/themes/boxshop/sistema-agendamento/obter-horarios-disponiveis.php", {
                            unidade,
                            data: dateStr
                        }, function (horarios) {
                            let options = '<option value="">Selecione</option>';
                            $.each(horarios, function (i, h) {
                                options += `<option value="${h}">${h}</option>`;
                            });
                            $("#horario").html(options);
                        });
                    }
                });
            });
        }
    });

    // Submeter agendamento
    $("#formAgendamento").on("submit", function (e) {
        e.preventDefault();
        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-agendamento-aluno.php",
            method: "POST",
            data: {
                prova: $("#prova").val(),
                unidade: $("#unidade").val(),
                data: $("#data").val(),
                horario: $("#horario").val()
            },
            dataType: "json",
            success: function (res) {
                const cls = res.status === "ok" ? "alert-success"
                    : res.status === "pendente" ? "alert-warning"
                        : "alert-danger";
                $("#mensagem").html(`<div class="alert ${cls}">${res.mensagem}</div>`);
                if (res.status === "ok") {
                    $("#formAgendamento")[0].reset();
                    $("#data").flatpickr().clear();
                    $("#horario").html('<option value="">Selecione a data primeiro</option>');
                }
            },
            error: function () {
                $("#mensagem").html(`<div class="alert alert-danger">Erro na solicitação.</div>`);
            }
        });
    });
});
