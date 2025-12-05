<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estadísticas de Visitantes</title>
  <link rel="stylesheet" href="/Sistema_podio/style/estadistica.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header>
    <h1>📊 Estadísticas de Visitantes</h1>
    <a href="registro.php" class="boton-volver">← Volver a registro</a>
  </header>

  <main>
    <div class="contenedor-estadisticas">
      <div class="bloque-estadistica">
        <div class="cuadro-texto">
          <h3>Piso más visitado (Semanal)</h3>
          <p>
            <?= $piso_semana ? htmlspecialchars($piso_semana['piso_destino']) . " - {$piso_semana['visitas']} visitas" : 'Sin datos disponibles' ?>
          </p>
        </div>
        <div class="bloque-grafico">
          <h2>Distribución semanal por piso</h2>
          <canvas id="graficoSemanal"></canvas>
        </div>
      </div>

      <div class="bloque-estadistica">
        <div class="cuadro-texto">
          <h3>Piso más visitado (Mensual)</h3>
          <p>
            <?= $piso_mes ? htmlspecialchars($piso_mes['piso_destino']) . " - {$piso_mes['visitas']} visitas" : 'Sin datos disponibles' ?>
          </p>
        </div>
        <div class="bloque-grafico">
          <h2>Distribución mensual por piso</h2>
          <canvas id="graficoMensual"></canvas>
        </div>
      </div>
    </div>
  </main>

  <script>
    const semanalCtx = document.getElementById('graficoSemanal').getContext('2d');
    const mensualCtx = document.getElementById('graficoMensual').getContext('2d');

    const chartOptions = {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          padding: 12,
          cornerRadius: 8,
        },
        title: {
          display: true,
          font: { size: 16, weight: '600' },
          color: '#333',
          padding: { bottom: 20 }
        }
      },
      scales: {
        y: { 
          beginAtZero: true,
          grid: { color: 'rgba(0, 0, 0, 0.05)' },
          ticks: { color: '#333' }
        },
        x: { 
          title: { display: true, text: 'Piso destino', color: '#333' },
          grid: { display: false },
          ticks: { color: '#333' }
        }
      }
    };

    const createChart = (ctx, data, title) => {
      return new Chart(ctx, {
        type: 'bar',
        data: {
          labels: data.map(item => item.piso_destino),
          datasets: [{
            label: 'Visitas',
            data: data.map(item => parseInt(item.visitas)),
            backgroundColor: 'rgba(255, 241, 118, 0.8)', /* Pastel Yellow #FFF176 */
            borderColor: '#FBC02D',
            borderWidth: 1,
            borderRadius: 4,
            hoverBackgroundColor: '#FFF59D'
          }]
        },
        options: {
          ...chartOptions,
          plugins: {
            ...chartOptions.plugins,
            title: {
              ...chartOptions.plugins.title,
              text: title
            }
          }
        }
      });
    };

    createChart(semanalCtx, <?= json_encode($datos_grafico_semana) ?>, 'Visitas semanales por piso');
    createChart(mensualCtx, <?= json_encode($datos_grafico) ?>, 'Visitas mensuales por piso');
  </script>
</body>
</html>
