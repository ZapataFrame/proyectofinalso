// el base path se tiene que definir antes de importar el js
const END_POINT_REGISTER = `${BASE_PATH}/servicios/control`;
async function controlServicio(service, action) {
  console.log("Entro aqui " + service + " " + action);
  // enviar los datos
  try {
    const formData = new URLSearchParams();
    formData.append("service", service);
    formData.append("action", action);

    const response = await fetch(END_POINT_REGISTER, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
      body: formData.toString(),
    });
    console.log(await response);
    const res = await response.json();
    if (res.success) {
      alertSuccess("Se realizo la acción");
    } else {
      alertError(res.message);
    }
  } catch (error) {
    console.log("Error = " + error);
    alertError("Hubo un error, intente mas tarde");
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
