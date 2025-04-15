var END_POINT_UPLOAD_TO_REPO = `${BASE_PATH}/view-logs/upload-to-repo`;

async function uploadToRepo() {

  const loader = Swal.fire({
    title: "Procesando",
    html: "Realizando push al repositorio...",
    allowOutsideClick: false,
    didOpen: () => {
      Swal.showLoading();
    },
  });

  try {
    const response = await fetch(END_POINT_UPLOAD_TO_REPO, {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
      },
    });
    const res = await response.json();
    await Swal.close();
    if (res.success) {
      alertSuccess(res.message);
    } else {
      alertError(res.message);
    }
  } catch (error) {
    console.log("el error es" + error);
    alertError("Hubo un error, intente mas tarde");
    return false;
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
  });
}

async function filterLogs() {
  var type_select = document.getElementById("type-select");
  var lastest_select = document.getElementById("lastest-select");

  var type = type_select.value;
  var lastest = lastest_select.value;

  location.replace(`?type=${type}&lastest=${lastest}`);
}
