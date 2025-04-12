Ejecutar comandos con privilegios
Para habilitar la ejecucion de comandos con privilegios en el sistema se debe de
realizar una modificacion en el visudo

> sudo visudo
> Agregar la siguiente linea con tu script
> daemon ALL=(root) NOPASSWD: /opt/lampp/htdocs/proyectofinal/scripts/gestion_servicios.sh
> Guardarlo con ctrl + o

Ahora ese scipt se puede ejecutar con root sin pedir contraseña...
por ejemplo

> sudo /opt/lampp/htdocs/proyectofinal/scripts/gestion_servicios.sh systemctl start cron

Automatizacion de push de logs

Para automatizar el push existe el script push_logs el cual cuenta con las siguientes banderas
-d (directorio donde esta ubicada la carpeta)
-m (mensaje que se va a escribir en el commit)
-i (intervalo de tiempo en el que se va a realizar un auto-push)
-o (solo se ejecutara una vez el autopush)

sus valores por defectos del script son

AUTOMATIC=true //Modo automatico (se estara actualizando cada tiempo)
INTERVALE=3600 //intervalo de una hora entre cada auto-push
DIR="." //Directorio donde se esta ejecutando el script
MESSAGE=$(date'+%Y-%m-%d %H:%M:%S') //El mensaje del commit sera la fecha

**Consideraciones, he estado pensando en implementar cron para esto y que se ejecute esto cada que el cron decida
**Se requiere de la configuracion por ssh key, crear una llave,habilitarla y configurarla para que no pida contraseña

Si quieres ejecutar el script por el sistema como un boton es necesario
saber el usuario desde donde se va a ejecutar
por ejemplo en php:

> exec(script);

el script se va a ejecuta con el usuario de php, puede ser daemon o www-data o cualquier otro

como en el script va a utilizar git es necesario que el git este configurado para ese usuario

Configuracion inicial
en el index existe una constante la cual se llama BASE_PATH
esta constante debe corresponer a la URI del servidor el cual se esta utilizando

la URI es lo que va despues del dominio
por ejemplo teniendo la pagina:
https://zapataframe.me/proyectofinalso/

la URI donde se aloja el proyecto seria
/proyectofinalso

Base de datos
En la carpeta de configuracion existe un archivo llamado DatabaseConfig.php
la cual contendra las constantes que deben de ser modificadas para acceder
correctamente a la base de datos y tendras que modificarla segun sea necesario

const HOST = 'localhost';
const USERNAME = 'root';
const PASSWORD = '';
const NAME = 'proyectofinal_bd';


