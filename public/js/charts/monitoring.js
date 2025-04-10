// SE REQUIERE DE UNA VARIABLE DE AFUERA BASE_PATH
const END_POINT_METRICS = `${BASE_PATH}/get-metrics`;
const UPDATE_INTERVAL = 5000; //tiempo por cada cuanto hacer fetch

// para el togke refresh
let isAutoRefreshOn = true;

// Inicialización de gráficas
const cpuChart = new MetricsChart("cpuChart", "cpu");
const memoryChart = new MetricsChart("memoryChart", "memory");
const diskChart = new MetricsChart("diskChart", "disk");

let refreshIntervalId;
startAutoRefresh();

// Función para obtener y actualizar datos
async function fetchData() {
  try {
    const response = await fetch(END_POINT_METRICS);
    if (!response.ok) throw new Error("Error en la respuesta del servidor");

    const metrics = await response.json();

    // Actualizar gráficas
    cpuChart.updateChart(metrics.cpu.usage);
    memoryChart.updateChart(metrics.memory.usage);
    diskChart.updateChart(metrics.disk.usage);

    // Actualizar la UI
    updateMetricsUI(metrics);
  } catch (error) {
    console.error("Error al fetch data", error);
  }
}

// intercambia el estado del trackeo
function togleRefresh() {
  isAutoRefreshOn = !isAutoRefreshOn;

  if (isAutoRefreshOn) {
    startAutoRefresh();
  } else {
    stopAutoRefresh();
  }

  updateButtonState();
}

//   inicia el trackeo
function startAutoRefresh(interval = UPDATE_INTERVAL) {
  stopAutoRefresh();
  fetchData();
  refreshIntervalId = setInterval(fetchData, interval);
}
// detiene el trackeo
function stopAutoRefresh() {
  if (refreshIntervalId) {
    clearInterval(refreshIntervalId);
    refreshIntervalId = null;
  }
}
// actualiza el boton para que se muestre conforme el estado
function updateButtonState() {
  const toggleRefreshBtn = document.getElementById("toggle-refresh");
  const icon = toggleRefreshBtn.querySelector(".icon i");
  const textSpan = toggleRefreshBtn.querySelector(".text");

  if (isAutoRefreshOn) {
    icon.className = "fas fa-pause";
    textSpan.textContent = "Pause monitoring";
    toggleRefreshBtn.classList.remove("btn-primary");
    toggleRefreshBtn.classList.add("btn-danger");
  } else {
    icon.className = "fas fa-sync-alt";
    textSpan.textContent = "Resume monitoring";
    toggleRefreshBtn.classList.remove("btn-danger");
    toggleRefreshBtn.classList.add("btn-primary");
  }
}

// ACtualiz las metricas de la vista
function updateMetricsUI(metrics) {
  // Small cards
  updateSmallCard("disk", metrics.disk.usage, metrics.disk.color);
  updateSmallCard("memory", metrics.memory.usage, metrics.memory.color);
  updateSmallCard("cpu", metrics.cpu.usage, metrics.cpu.color);

  // Actualiza los badges
  updateBadge("disk", metrics.disk.color, metrics.disk.status);
  updateBadge("memory", metrics.memory.color, metrics.memory.status);
  updateBadge("cpu", metrics.cpu.color, metrics.cpu.status);

  // Disco
  document.getElementById("disk_used").textContent = metrics.disk.used;
  document.getElementById("disk_free").textContent = metrics.disk.free;
  document.getElementById("disk_total").textContent = metrics.disk.total;
  document.getElementById("disk_usage").textContent = metrics.disk.usage;

  // Memoria
  document.getElementById("memory_used").textContent = metrics.memory.used;
  document.getElementById("memory_free").textContent = metrics.memory.free;
  document.getElementById("memory_cached").textContent = metrics.memory.cached;
  document.getElementById("memory_shared").textContent = metrics.memory.shared;
  document.getElementById("memory_total").textContent = metrics.memory.total;
  document.getElementById("memory_usage").textContent = metrics.memory.usage;

  // CPU
  document.getElementById("cpu_usage").textContent = metrics.cpu.usage;
  document.getElementById("cpu_cores").textContent = metrics.cpu.cores;
}
// Actualizar smallcard
function updateSmallCard(type, value, colorClass) {
  // actualizar valor
  const valueElement = document.getElementById(`${type}_value`);
  valueElement.textContent = `${value}%`;

  // Actualizar barra de progreso
  const progressBar = document.getElementById(`${type}_progress`);
  progressBar.style.width = `${value}%`;
  progressBar.className = `progress-bar bg-${colorClass}`;

  // Actualizar color del título y
  const colorElement = document.getElementById(`${type}_color`);

  colorElement.className = colorElement.className.replace(
    /border-left-\w+/,
    `border-left-${colorClass}`
  );
}
// actualiza badge
function updateBadge(metricName, metricColor, metricStatus) {
  const badges = document.querySelectorAll(`span[name="${metricName}_badge"]`);
  console.log(badges);
  badges.forEach((badge) => {
    badge.className = `badge badge-${metricColor}`;
    badge.textContent = metricStatus;
  });
}
