<?php
namespace Config;
class LogsConfig
{
    // le puedes poner otra ruta que no sea del proyecto si asi lo deseas
    const ABSOLUTE_LOGS_PATH = APP_ROOT . '/logs/';
    const RETENTION_DAYS = 1;
    const FORMAT = "[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t%s\n";
}
?>