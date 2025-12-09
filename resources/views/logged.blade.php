@extends('master')

@section('content')

<style>
    body {
        background-color: #f1f3f8;
    }

    .card-custom {
        background: #ffffff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .title-main {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-top: 40px;
    }

    .form-label {
        font-weight: 600;
        margin-top: 10px;
    }

    #logout-btn {
        font-size: 1.3rem;
        margin-right: 50px;
        text-decoration: none;
        font-weight: 600;
        color: black;
    }
</style>

<div class="container">
    <div class="text-end">
        <a href="{{route('logout')}}" class="btn btn-link mt-3 ms-3" id="logout-btn">Logout</a>
    </div>
</div>

<h1 class="title-main">Sistema de Controle de<br>Temperatura para Aquários</h1>
<br><br>

<?php
    $rows = DB::table('historico')
        ->select('temperatura', 'periodo')
        ->orderBy('periodo')
        ->get();

    $temperaturas = $rows->pluck('temperatura')->toArray();
    $periodos = $rows->pluck('periodo')->toArray();
?>

<div class="container mb-5">
    <div class="row justify-content-center gy-4">

        <!-- CONFIGURAÇÃO DO AQUÁRIO -->
        <div class="col-12 col-md-5">
            <div class="card-custom">
                <h4 class="text-center mb-4">Configuração do Aquário</h4>

                <form id="configAquario">
                    <label class="form-label" for="configTemperatura">Temperatura desejada</label>
                    <input type="number" id="configTemperatura" name="configTemperatura" class="form-control" min="0" max="50" required>

                    <label class="form-label" for="configTolerancia">Faixa de Tolerância</label>
                    <input type="number" id="configTolerancia" name="configTolerancia" class="form-control" min="0.1" max="10" step="0.1" required>

                    <div class="text-center mt-4">
                        <button type="submit" id="enviaParaArduino" class="btn btn-primary px-4">Salvar</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- GRÁFICO -->
        <div class="col-12 col-md-5">
            <div class="card-custom">
                <h4 class="text-center mb-4">Gráfico</h4>

                <div class="d-flex justify-content-center gap-4 mb-3">
                    <div>
                        <input type="radio" id="opcaoBarra" name="modoExibicao" value="bar" onchange="ShowGraph(this.value)" checked>
                        <label for="opcaoBarra">Barra</label>
                    </div>

                    <div>
                        <input type="radio" id="opcaoLinha" name="modoExibicao" value="line" onchange="ShowGraph(this.value)">
                        <label for="opcaoLinha">Linha</label>
                    </div>
                </div>

                <form id="formFiltro">
                    <label class="form-label" for="filtroInicio">Data de Início</label>
                    <input type="datetime-local" id="filtroInicio" name="filtroInicio" class="form-control">

                    <label class="form-label" for="filtroFim">Data Final</label>
                    <input type="datetime-local" id="filtroFim" name="filtroFim" class="form-control">

                    <div class="text-center mt-4">
                        <button type="submit" id="submitFiltro" class="btn btn-primary px-4">Salvar</button>
                    </div>
                </form>

                <div class="mt-4">
                    <canvas id="graficoBarras" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ORIGINAL SCRIPTS (UNCHANGED) --}}
<script>
    document.getElementById("configAquario").addEventListener("submit", function(event) {
        event.preventDefault();
        let temperatura = document.getElementById("configTemperatura").value;
        let tolerancia = document.getElementById("configTolerancia").value;
        
        fetch('/send-mqtt', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: `${temperatura};${tolerancia}` })
        })
        .then(response => response.json())
        .then(data => alert(data.status));
    });

    document.getElementById("formFiltro").addEventListener("submit", function(event) {
        event.preventDefault();

        const inicio = new Date(document.getElementById("filtroInicio").value);
        const fim = new Date(document.getElementById("filtroFim").value);

        const labels = @json($periodos);
        const dataValues = @json($temperaturas);

        const labelsFiltrados = [];
        const valuesFiltrados = [];

        labels.forEach((periodo, index) => {
            const data = new Date(periodo);
            if (data >= inicio && data <= fim) {
                labelsFiltrados.push(periodo);
                valuesFiltrados.push(dataValues[index]);
            }
        });

        UpdateGraph(labelsFiltrados, valuesFiltrados);
    });
</script>

<script>
    const emptyMessagePlugin = {
        id: 'emptyMessage',
        afterDraw(chart, args, options) {
            const data = chart.data.datasets[0].data;

            if (!data || data.length === 0) {
                const { ctx, chartArea } = chart;
                ctx.save();
                ctx.font = '20px Arial';
                ctx.fillStyle = 'gray';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(options.message || 'Sem dados para exibir',
                    (chartArea.left + chartArea.right) / 2,
                    (chartArea.top + chartArea.bottom) / 2
                );
                ctx.restore();
            }
        }
    };

    let chartInstance = null;

    function UpdateGraph(labels, dataValues) {
        const modoExibicao = document.querySelector('input[name="modoExibicao"]:checked').value;

        if (chartInstance !== null) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(document.getElementById('graficoBarras'), {
            type: modoExibicao,
            data: {
                labels,
                datasets: [{
                    label: 'Temperatura',
                    data: dataValues,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    emptyMessage: { message: 'Sem dados para exibir' }
                },
                scales: { y: { beginAtZero: true } }
            },
            plugins: [emptyMessagePlugin]
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        <?php 
            date_default_timezone_set('America/Sao_Paulo');
            $hoje = new DateTime();
            $ontem = (clone $hoje)->modify('-1 day');
            $formato = 'Y-m-d\TH:i';
        ?>

        document.getElementById("filtroInicio").value = "{{ $ontem->format($formato) }}";
        document.getElementById("filtroFim").value = "{{ $hoje->format($formato) }}";

        UpdateGraph(@json($periodos), @json($temperaturas));
    });
</script>

@endsection
