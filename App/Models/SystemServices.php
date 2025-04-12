<?php
namespace App\Models;

use Config\Paths;
use App\Models\SystemLogs;
use Exception;
/*
 *esta clase para que funcione deben de estar instalados los servicios para que puedan ser accedidos con
 *systemctl show, en las maquinas locales con xampp que no tienen instalados estos servicios no funcionara... 
 */
class SystemServices
{
    private $scripts_path;
    private $logs;
    public function __construct()
    {
        $this->scripts_path = "sudo " . Paths::SCRIPTS_PATH . "/gestion_servicios.sh";
        $this->logs = new SystemLogs();
    }
    public function getServices()
    {
        $services = [
            'apache2' => $this->getServiceInfo('apache2'),
            'mysql' => $this->getServiceInfo('mysql'),
            'ftp' => $this->getServiceInfo('vsftpd'),
            'ssh' => $this->getServiceInfo('ssh'),
            'cron' => $this->getServiceInfo('cron')
        ];
        $services['stats'] = $this->stadistics($services);
        return $services;
    }

    public function getServicesJson()
    {
        echo json_encode($this->getServices());
    }

    private function getServiceInfo($serviceName)
    {
        exec("systemctl show {$serviceName} --no-pager", $output, $returnCode);

        if ($returnCode !== 0) {
            return [
                'error' => "Servicio no encontrado",
                'color' => 'danger'
            ];
        }

        $serviceData = [];
        foreach ($output as $line) {
            if (strpos($line, '=') !== false) {
                list($key, $value) = explode('=', $line, 2);
                $serviceData[$key] = $value;
            }
        }

        $activeState = $serviceData['ActiveState'] ?? 'Unknown';

        return [
            'status' => $activeState,
            'status_detail' => $serviceData['SubState'] ?? '',
            'color' => $this->calculateColor($activeState),
            'uptime' => $serviceData['StateChangeTimestamp'] ?? '',
            'description' => $serviceData['Description'] ?? '',
            'memory' => $this->memoryFormat($serviceData['MemoryCurrent'] ?? null),//en mb
        ];
    }

    /* 
     * De bytes a megabytes
     */
    private function memoryFormat($memoryValue)
    {
        if ($memoryValue === null || $memoryValue === '[not set]' || !is_numeric($memoryValue)) {
            return 'N/A';
        }
        $bytes = (int) $memoryValue;
        if ($bytes === 0) {
            return '0 MB';
        }
        $megabytes = round($bytes / (1024 * 1024), 2);
        return $megabytes;
    }

    private function calculateColor($status)
    {
        return $status === 'active' ? 'success' : 'danger';
    }
    private function stadistics(array $services): array
    {
        $stats = [
            'total' => count($services),
            'active' => 0,
            'inactive' => 0,
            'memory' => 0, // en mb
        ];

        foreach ($services as $service) {
            $status = $service['status'] ?? 'unknown';

            if ($status === 'active') {
                $stats['active']++;

                // sumar la memoria si esta activo
                if (isset($service['memory']) && is_numeric($service['memory'])) {
                    $stats['memory'] += $service['memory'];
                }
            } else {
                $stats['inactive']++;
            }
        }

        return $stats;
    }

    // el returncode es el codigo de error es mejor qque como lo estaba manejando antes en la terminal 
    // asi que apartir de ahora se hara asi
    public function controlService(string $service, string $action): bool
    {
        $validActions = ['start', 'stop', 'restart'];
        if (!in_array($action, $validActions)) {
            return false;
        }

        $command = "systemctl $action $service";
        $fullCommand = $this->scripts_path . " " . escapeshellarg($command);

        exec($fullCommand, $output, $returnCode);

        $outputStr = implode("\n", $output);
        $success = $returnCode === 0;
        $message = ($success) ? "SUCCESS" : "FAILURE";
        // registrar el evento
        $this->logs->logEvent('SERVICE', "$action $service", "$message", [
            'output' => $outputStr,
            'return_code' => $returnCode,
            'command' => $command
        ]);

        if (!$success) {
            return false;
        }

        return true;
    }

    // Métodos específicos para mejor semántica
    public function startService(string $service)
    {
        return $this->controlService($service, 'start');
    }

    public function stopService(string $service)
    {
        return $this->controlService($service, 'stop');
    }

    public function restartService(string $service)
    {
        return $this->controlService($service, 'restart');
    }

}