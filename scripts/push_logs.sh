#!/bin/bash
# Este script esta hecho para trabajar con una conexion ssh y debe de estar inicializado el .git
# si no tienes idea de como hacer eso checar el manual tecnico en el apartado especifico listo para hacer push
#
#OPCIONES POR DEFECTO
AUTOMATIC=true
INTERVALE=3600 #1 hora por defecto
DIR="."
MESSAGE=$(date '+%Y-%m-%d %H:%M:%S')

while getopts "d:i:om:" flag; do
  case "${flag}" in
  d) DIR=${OPTARG} ;;
  o) AUTOMATIC=false ;;
  i) INTERVALE=${OPTARG} ;;
  m) MESSAGE=${OPTARG};;
  esac
done

commit-and-push() {
#verifica si hay cambios
  if ! [[ $(git status) =~ "working tree clean" ]]; then 
    git add .
    git commit -m "$MESSAGE"
    git push origin main #aca podria agregar otro parametro para el origne y la branch
  fi
}

# hace cd al primer parametro (donde estaran los logs)
cd "$DIR"

if $AUTOMATIC; then
  while true; do
    commit-and-push
    sleep "$INTERVALE"
  done
else
  commit-and-push
fi