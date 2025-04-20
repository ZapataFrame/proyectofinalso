// Obtiene el input y output del HTML
const output = document.getElementById("output-terminal");
const input = document.getElementById("input-terminal");

// Obtener el directorio actual
// estas variables se implementan desde el php donde se accede a este javascript antes de su importacion
var directorio_actual = TERMINAL_START_URL;
var BASE_PATH = BASE_PATH;
const historial = new HistorialComandos();

// Función que maneja el evento keypress del input
function keypress_handler(e) {
  if (e.key === "Enter") {
    // Obtener el valor del input
    const command = input.value;

    // Funcionamiento de historial
    historial.add(command);
    // Si está vacío, no realizar una acción
    if (isCommandBlank(command)) {
      return;
    }

    // Si el comando es "clear", limpiar el innerHTML (texto anterior)
    if (isCommandClear(command)) {
      return;
    }

    executeCommand(command);
  }
}

function keydown_handler(e) {
  if (e.key === "ArrowUp" || e.key === "ArrowDown") {
    e.preventDefault();
    if (e.key === "ArrowUp") {
      input.value = historial.last();
      onChange_handler();
    }
    if (e.key === "ArrowDown") {
      input.value = historial.next();
      onChange_handler();
    }
  }
  // aqui se puede agregar la opcion de autocompletar
  if (e.key === "Tab") {
  }
}

function isCommandClear(command) {
  if (command.toUpperCase() == "CLEAR") {
    output.innerHTML = `${directorio_actual} $`;
    input.value = "";
    return true;
  }
  return false;
}

function isCommandBlank(command) {
  if (command.trim() == "") {
    input.value = "";
    return true;
  }
  return false;
}

// Realizar una request para obtener el resultado del comando ingresado
function executeCommand(command) {
  const com = command.split(" ")[0];

  // limpiar el input
  input.value = "";

  fetch(BASE_PATH + `/exucute-command`, {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body:
      "command=" +
      encodeURIComponent(command) +
      "&dir=" +
      encodeURIComponent(directorio_actual),
  })
    .then((response) => response.text())
    .then((result) => {
      output.textContent += `\n`;

      // Checar si el comando es cd para que reciba la respuesta del cd
      if (com == "cd") {
        if (result != "") {
          directorio_actual = result.trim();;
          output.textContent += "Cambiando al directorio . . .";
        } else {
          output.textContent += "No se encontró el directorio . . .";
        }
      }

      output.textContent += `${result}\n\n${directorio_actual} $`;
      output.scrollTop = output.scrollHeight;
    });
}

/** la verdad no se si esto es la manera optima, ya que todo las respuestas de terminal lo va a ir arrastrando,
 va a actualizar todo el contenido del output asi que . . .*/

function onChange_handler() {
  // copia el contenido del output
  const outputActual = output.textContent;
  // obtiene el index del ultimo $ (es lo ultimo que se muestra antes de mostrar el input)
  // aqui si pone en el input un "$" ya valio porque lo va a detectar, ojala nadie haga eso . . .
  const position = outputActual.lastIndexOf("$");
  // Agarramos el todo el texto anterior al ultimo $ ya que sabemos la posicion con un substring
  const lastOutput = outputActual.substring(0, position + 1);
  // asignamos el texto anterior, mas el texto del input
  output.textContent = lastOutput + input.value;
}

// MUCHO COMENTARIO GRRR
// funcion para mostrar el panel de los comandos alado segun el viewport
function setSidePanel(li) {
  // para saber la altura de la pantalla
  const windowHeight = window.innerHeight;
  // agarramos el elemento panel del li
  const panel = li.querySelector(".li-panel");
  // este metodo lo que hace es agarrar la posicion respecto al viewport (pantalla)
  var viewortPos = li.getBoundingClientRect();
  // definimos high agarramos la altura
  high = viewortPos.top;
  // le restamos la altura al tama;o de la pantalla para que de el bottom
  bottom = windowHeight - high;
  // si el bottom es menor a 150 entonces esta muy abajo para que se muestre el panel a sulado
  if (bottom < 150) {
    // mostrar el panel 150px mas arriba del limite inferior de la pantalla
    high = windowHeight - 150;
  }
  //al panel le asignamos en top la misma altura del viewport para que este alado sin importar el scroll
  panel.style.top = `${high}px`;
}

// funcion para que al darle click a un comando se ponga en el input
function onClickExample_handler(example) {
  input.value = example;
  onChange_handler();
}
