#!/bin/bash

command="$1"

# El 2>&1 es para obtener los errores si es que hay
output=$(eval "$command" 2>&1)
exit_code=$?
echo "$output"
exit $exit_code