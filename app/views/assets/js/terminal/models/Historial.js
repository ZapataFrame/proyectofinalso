class HistorialComandos {
  constructor() {
    this.historial_comandos = [];
    this.historial_index = 0;
  }

  // Agregar un comando y limpiar el index
  add(command) {
    this.historial_comandos.push(command);
    this.historial_index = this.historial_comandos.length;
  }

  // disminuir el index y devolver el valor del historial con ese index
  last() {
    if (this.historial_index > 0) {
      this.historial_index--;
    }
    return this.historial_comandos[this.historial_index];
  }

  // aumentar el index y devolver el valor del historial con ese index
  next() {
    if (this.historial_index < this.historial_comandos.length - 1) {
      this.historial_index++;
    }
    return this.historial_comandos[this.historial_index];
  }
}
