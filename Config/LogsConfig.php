<?php
namespace Config;
class LogsConfig
{
    // le puedes poner otra ruta que no sea del proyecto si asi lo deseas
    // const ABSOLUTE_LOGS_PATH = '/home/zapata/Escritorio/logs/';
    const ABSOLUTE_LOGS_PATH = APP_ROOT . '/logs/';
    const RETENTION_DAYS = 1;
    const FORMAT = "[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t%s\n";
    const USER_GIT_PUSH = 'zapata'; //usuario con el cual vamos a ejecutar el script de hacer push para guardar los logs
}
?>