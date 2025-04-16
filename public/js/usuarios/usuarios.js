// el base path se tiene que definir antes de importar el js

// falta implementacion de sweetaler2
const END_POINT_REGISTER = `${BASE_PATH}/register`;
const END_POINT_DELETE = `${BASE_PATH}/delete`;
const END_POINT_UPDATE = `${BASE_PATH}/update-privileges`;
async function register(event) {
  //   pa que no se refresh
  event.preventDefault();
  // obtener datos con los id
  const username = document.getElementById("username_input").value.trim();
  const password = document.getElementById("password_input").value;
  const confirmation = document.getElementById("confirm_input").value;

  //   me dio flojera mejorar la logica pero namas los limpia los input
  document.getElementById("username_input").value = "";
  document.getElementById("password_input").value = "";
  document.getElementById("confirm_input").value = "";

  // validaciones basicas
  if (!username) {
    alertError("Usuario vacio");
    return false;
  }
  if (password.length < 6) {
    alertError("Contraseña debil (minimo 6 caracteres)");
    return false;
  }
  if (password !== confirmation) {
    alertError("Las contraseñas no coinciden");
    return false;
  }

  // enviar los datos
  try {
    const formData = new URLSearchParams();
    formData.append("username", username);
    formData.append("password", password);
    formData.append("confirmation", confirmation);

    const response = await fetch(END_POINT_REGISTER, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: formData.toString(),
    });
    const res = await response.json();
    if (res.success) {
      alertSuccess("Se registro el usuario");
    } else {
      alertError(res.message);
    }
  } catch (error) {
    console.log("el error es" + error);
    alertError("Hubo un error, intente mas tarde");
    return false;
  }
}
async function deleteUser(id) {
  // confirmar si realmente quiere borrar
  const confirmation = await Swal.fire({
    title: "¿Estás seguro?",
    text: "Eliminarás el usuario permanentemente",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#d33",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, eliminar!",
    cancelButtonText: "Cancelar",
  });

  if (!confirmation.isConfirmed) {
    return;
  }

  try {
    const formData = new URLSearchParams();
    formData.append("id", id);
    const response = await fetch(END_POINT_DELETE, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: formData.toString(),
    });
    const res = await response.json();
    if (res.success) {
      alertSuccess(res.message);
    } else {
      alertError(res.message);
    }
  } catch (error) {
    console.log("el error es" + error);
    alertError("Hubo un error, intente mas tarde");
  }
}

async function updatePrivileges(id) {
  // confirmar si realmente quiere cambiar
  const confirmation = await Swal.fire({
    title: "¿Estás seguro?",
    text: "Cambiará los permisos del usuario",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#f8d41c",
    cancelButtonColor: "#3085d6",
    confirmButtonText: "Sí, Cambiar!",
    cancelButtonText: "Cancelar",
  });

  const check = document.getElementById("check_" + id);
  const state = check.checked;
  if (!confirmation.isConfirmed) {
    // regresar al estado anterior
    check.checked = !state;
    return;
  }

  try {
    const formData = new URLSearchParams();
    formData.append("id", id);
    formData.append("privileges", state ? "1" : "0");
    const response = await fetch(END_POINT_UPDATE, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: formData.toString(),
    });
    const res = await response.json();
    if (res.success) {
      alertSuccess(res.message);
    } else {
      alertError(res.message);
      check.checked = !state;
    }
  } catch (error) {
    alertError("Hubo un error, intente más tarde");
    check.checked = !state;
  }
}

function alertError($text) {
  Swal.fire({
    title: "Error!",
    text: $text,
    icon: "error",
    confirmButtonText: "Ok",
  });
}

function alertSuccess(text) {
  Swal.fire({
    title: "Success!",
    text: text,
    icon: "success",
    confirmButtonText: "Ok",
  }).then(() => {
    location.reload();
  });
}
