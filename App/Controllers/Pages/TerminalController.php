<?php
namespace App\Controllers\Pages;

use App\Controllers\Controller;
use Config\Paths;
use Config\Commands;
use App\Models\SystemLogs;
use Config\Terminal;
use Exception;

class TerminalController extends Controller
{
    public function index(){
        return $this->view('terminal');
    }

    // private $logs = new SystemLogs();
    private $SCRIPTS_PATH = Paths::SCRIPTS_PATH;
    private $IS_SUDO_ALLOWED = Terminal::IS_SUDO_ALLOWED;
    
// debo de agregar un verificador si esta autorizado el usuario para enviar post ...
// porque sino cualquiera puede mandar... y no estaria chido que me hicieran un rm (ó﹏ò｡)
// tambien se supone que deberia ser un modelo el que se encargue todo acerca del manejo de comandos y no un controlador
    public static function commandHandler()
    {
        $command = urldecode($_POST["command"]);
        $dir = urldecode($_POST["dir"]);
        $com = explode(" ", $command)[0];

        if (!self::isAllowdCommand($com)) {
            echo 'Comando no permitido';
            return;
        }
        // si el comando es cd
        if ($com == "cd") {
            $path2cd = explode(" ", $command)[1];
            self::handleCD($dir, $path2cd);
            return;
        };
        
        // agregar una comprobacion si despues del comando seguira el flujo la aplicacion tales como shutdown,reboot sudo etc
        // o tambien poner el log antes que se ejecute pero sin el output

        // Para otros comandos, ejecuta el script Bash
        $output = self::executeCommand($dir,$command);

        // dependiendo de como comience el string es el estado asignado
        $status = str_starts_with($output, "SUCCESS") ? "SUCCESS" : "FAILURE";

        // quita los primeros 8 caracteres osea los del Success o Failure
        $output = substr($output, 8);
        // devolver el output
        echo $output;

        // Escribir en el log
        self::logAction($status,$command,$output);
    }
    
    private static function handleCD($dir, $path2cd)
    {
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
    
    private static function isAllowdCommand($com)
    {
        $allowed_commands = array_keys(Commands::COMMANDS_DATA);
        if (!in_array($com, $allowed_commands)) {
            echo "Comando no permitido";
            return false;
        }
        return true;
    }

    private static function logAction($status,$input,$output){
        try {
            $logs = new SystemLogs();
            $logs->logEvent(
                'SHELL',
                'COMMAND',
                $status,
                [
                    'input' => $input,
                    'output' => $output
                ]
            );
        } catch (Exception $e) {
            // echo "Error inesperado al guardar los logs " . $e;
        }
    }
    
    private static function executeCommand($dir,$command){
        $scripts_path = Paths::SCRIPTS_PATH;
        $is_sudo_allowed = Terminal::IS_SUDO_ALLOWED;
        
        // si el sudo esta activo poner sudo al inicio sino no poner nada
        $sudo = $is_sudo_allowed ? "sudo " : "";

        $fullcommand = $sudo . "$scripts_path/ejecutar_comando.sh " . escapeshellarg($dir) . " " . escapeshellarg($command);
        return shell_exec($fullcommand);
    }
}