#!/bin/bash

dir="$1"
command="$2"

cd "$dir"
# El 2>&1 es para obtener los errores si es que hay
output=$(eval "$command" 2>&1)
if [ $? -eq 0 ]; then
    echo "SUCCESS"
else
    echo "FAILURE"
fi

echo "$output"

# 0 stdin (input)
# 1 stdout (output)
# 2 stderr (error)
# > redirigir (asignacion)

# de esta forma ejecutamos el comando y se muestra en el stdout
# si al ejecutar un comando muestra error (en el stderr) entonces lo manda al stdout
# se guarda el resultado del stdout en la variable output

# $? guarda el estado de lo anterior ejecutado, 0 es sin errores, cualquier otro numero es un tipo de error
# el if verifica que sea igual a 0 con la comparacion -equal to 0