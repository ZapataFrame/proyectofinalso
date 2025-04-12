//configuracion del chart js que venia en la plantilla
Chart.defaults.global.defaultFontFamily = 'Nunito, -apple-system, system-ui, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';
Chart.defaults.global.defaultFontColor = "#858796";

//Configuguracion predeterminada del sb-admin
function number_format(number, decimals = 2, dec_point = ".", thousands_sep = ",") {
  number = parseFloat(number);
  if (isNaN(number)) return '0.00';
  
  const fixed = number.toFixed(decimals);
  const parts = fixed.split('.');
  parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
  return parts.join(dec_point);
}

// Configuracion predeterminada del sb-admin
const Config = {
  type: "line",
  options: {
    maintainAspectRatio: false,
    layout: { padding: { left: 10, right: 25, top: 25, bottom: 0 } },
    scales: {
      xAxes: [{
        gridLines: { display: false, drawBorder: false },
        ticks: { maxTicksLimit: 7 }
      }],
      yAxes: [{
        ticks: {
          beginAtZero: true,
          max: 100,
          maxTicksLimit: 5,
          padding: 10,
          callback: (value) => `${number_format(value)}%`
        },
        gridLines: {
          color: "rgb(234, 236, 244)",
          zeroLineColor: "rgb(234, 236, 244)",
          drawBorder: false,
          borderDash: [2],
          zeroLineBorderDash: [2]
        }
      }]
    },
    legend: { display: false },
    tooltips: {
      backgroundColor: "rgb(255,255,255)",
      bodyFontColor: "#858796",
      titleMarginBottom: 10,
      titleFontColor: "#6e707e",
      titleFontSize: 14,
      borderColor: "#dddfeb",
      borderWidth: 1,
      xPadding: 15,
      yPadding: 15,
      displayColors: false,
      intersect: false,
      mode: "index",
      caretPadding: 10,
      callbacks: {
        label: (tooltipItem, chart) => {
          const datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || "";
          return `${datasetLabel}: ${number_format(tooltipItem.yLabel)}%`;
        }
      }
    }
  }
};

class MetricsChart {
  /**
   * 
   * @param {string} elementId id del canvas
   * @param {string} metricName nombre de la metrica
   */
    constructor(elementId, metricName) {
      this.ctx = document.getElementById(elementId);
      this.metricName = metricName;
      this.chart = null;
      this.data = {
        labels: [],
        datasets: [{
          label: `${metricName}`,
          lineTension: 0,
          backgroundColor: "rgba(78, 115, 223, 0.05)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 4,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 0.2)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          fill: true,
          backgroundColor: 'rgba(78, 115, 223, 0.4)',
          data: []
        }]
      };
      this.initialize();
    }
  
    initialize() {
      this.chart = new Chart(this.ctx, {
        ...Config,
        data: this.data
      });
    }
  
    updateChart(newData) {
      const now = new Date(); //para mostrar 2 digitos de minutos y 2 de segundos
      const timeLabel = now.toLocaleTimeString([], { minute: '2-digit', second: '2-digit' });
      
      // agregar el nuevo valor a la grafica
      this.data.labels.push(timeLabel);
      this.data.datasets[0].data.push(newData);
      
      // si tiene mas de 15 soltar el mas antiguo
      if (this.data.labels.length > 15) {
        this.data.labels.shift();
        this.data.datasets[0].data.shift();
      }
      
      this.chart.update();
    }
  }