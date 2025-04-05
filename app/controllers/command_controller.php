<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once __DIR__ . '/../../config/constantes.php';
    require_once __DIR__ . '/../../app/models/SystemLogs.php';

    //constantes relacionadas al SystemLogs 
    global $ABSOLUTE_LOGS_PATH;
    global $RETENTION_DAYS;
    global $LOG_FORMAT;

    // constantes relacionadas con los scripts
    global $SCRIPTS_PATH;

    // incluye el SystemLogs y lo inicializa
    $logs = new SystemLogs($ABSOLUTE_LOGS_PATH);


    $command = urldecode($_POST["command"]);
    $dir = urldecode($_POST["dir"]);
    $com = explode(" ", $command)[0];

    $allowed_commands = array_keys($COMMANDS_DATA);
    if (!in_array($com, $allowed_commands)) {
        echo "Comando no permitido";
        return;
    }

    // si el comando es cd 
    if ($com == "cd") {
        $path2cd = explode(" ", $command)[1];

        // si la ruta es absoluta entonces la ruta a cambiar sera solo la ruta absoluta
        if (str_starts_with($path2cd, "/")) {
            $cd_dir = $path2cd;
        } else {
            // si la ruta no es abosoluta(entonces es relativa) anidar a la ruta actual
            $cd_dir = $dir . "/" . $path2cd;
        }

        // hacer la verificacion si existe la ruta que se ingreso
        if (is_dir($cd_dir)) {
            // el echo path elimina todos esos caracteres ../ ./ ~/ etc y solo deja la ruta absoluta
            echo realpath($cd_dir);
        } else {
            echo "";
        }
        return;
    }


    $Sudo = '';
    if ($IS_SUDO_ALLOWED) {
        $Sudo = 'sudo';
    }
    // agregar una comprobacion si despues del comando seguira el flujo la aplicacion tales como shutdown,reboot sudo etc


    // Para otros comandos, ejecuta el script Bash
    $output = shell_exec($Sudo . " $SCRIPTS_PATH/ejecutar_comando.sh " . escapeshellarg($dir) . " " . escapeshellarg($command));

    // dependiendo de como comience el string es el estado asignado
    $status = str_starts_with($output, "SUCCESS") ? "SUCCESS" : "FAILURE";

    // quita los primeros 8 caracteres osea los del Success o Failure
    $output = substr($output, 8);
    // devolver el output
    echo $output;

    // Escribir en el log
    try {
        $input = $command;

        echo "1";
        $logs->logEvent(
            'SHELL',
            'COMMAND',
            $status,
            [
                'input' => $command,
                'output' => $output
            ]
        );

        echo "2";
    } catch (Exception $e) {
        echo "3";
        echo "Error inesperado. . . al guardar los logs" . $e;
    }
}
?>