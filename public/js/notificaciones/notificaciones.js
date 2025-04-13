// Función para cargar notificaciones
END_POINT_NOTIFICATIONS = `${BASE_PATH}/get-notifications`;
END_POINT_MARKASREAD = `${BASE_PATH}/notifications/markasread`;
loadNotifications();
const notification_counter = document.getElementById("notification_counter");
// Función para cargar notificaciones
async function loadNotifications() {
  try {
    // obtener el json del end point
    const response = await fetch(END_POINT_NOTIFICATIONS);
    const notifications = await response.json();

    // obtener el dropdown menu de notificaciones ademas de otras cosas
    const dropdownMenu = document.getElementById("notification-dropdown");
    const header = dropdownMenu.querySelector(".dropdown-header");
    const footer = dropdownMenu.querySelector(".dropdown-item.text-center");
    dropdownMenu.innerHTML = "";

    // le asigna a un numero al indicador de notificaciones si es que tiene
    notification_counter.textContent = notifications.length || "";
    // le agrega el header
    dropdownMenu.appendChild(header);

    notifications.forEach((notification) => {
      const notificationItem = createNotificationElement(notification);
      dropdownMenu.appendChild(notificationItem);
    });

    // le agrega el footer
    dropdownMenu.appendChild(footer);
  } catch (error) {
    console.error("Error cargando notificaciones:", error);
  }
}

// funcion para crear el elemento de la notificacion
function createNotificationElement(notification) {
  // crea un button y le da estilos
  const notificationItem = document.createElement("button");
  notificationItem.className = `dropdown-item d-flex align-items-center ${
    notification.is_read ? "" : "font-weight-bold"
  }`;

  console.log("La notificacion id recibida es " + notification.id);
  notificationItem.dataset.id = notification.id;
  notificationItem.onclick = () => markNotificationAsRead(notification.id);

  const iconClass = getNotificationIconClass(notification.type);
  const icon = getIconByType(notification.type);

  // formato de la plantilla dinamica
  notificationItem.innerHTML = `
    <div class="mr-3">
      <div class="icon-circle ${iconClass}">
        <i class="fas ${icon} text-white"></i>
      </div>
    </div>
    <div>
      <div class="small text-gray-500">${formatDate(
        notification.created_at
      )}</div>
      <span>${notification.message}</span>
    </div>
  `;

  return notificationItem;
}

// Funcion marcar como leido
async function markNotificationAsRead(notificationId) {
  const response = await fetch(END_POINT_MARKASREAD, {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded",
    },
    body: new URLSearchParams({
      id: notificationId,
    }),
  });

  data = await response.json();
  if (data.success) {
    const notificationItem = document.querySelector(
      `button[data-id="${notificationId}"]`
    );
    // le quita estilos para que se vea como si estuviera leido;
    console.log(notificationItem);
    if (notificationItem) {

      // elimina la notificacion
      notificationItem.remove();

      // elimina la clase fonr-weight
      //notificationItem.classList.remove("font-weight-bold");
      
      // le quita el evento onclick
      //notificationItem.onclick = null;

      // le baja al contador de notificaciones
      var cant_noti = notification_counter.textContent - 1;
      notification_counter.textContent = cant_noti != 0 ? cant_noti : "";
    }
  } else {
    console.error("Error en la respuesta del servidor");
  }
}


// obtiene la fecha en formato deseado
function formatDate(dateString) {
  const options = {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "numeric",
    minute: "numeric",
    hour12: true,
  };
  return new Date(dateString).toLocaleDateString("es-ES", options);
}

// obtiene el color del icono
function getNotificationIconClass(type) {
  switch (type) {
    case "ERROR":
      return "bg-danger";
    case "SERVICE":
      return "bg-warning";
    default:
      return "bg-primary";
  }
}
// obtiene la clase del icono fontawesome
function getIconByType(type) {
  switch (type) {
    case "ERROR":
      return "fa-times-circle";
    case "SERVICE":
      return "fa-info-circle";
    default:
      return "fa-bell";
  }
}
