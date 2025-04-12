<?php
namespace App\Models;

class SystemServices
{

    public function getServices()
    {
        $metrics = [
            'apache2' => $this->getApache2(),
            'mysql' => $this->getMysql(),
            'ftp' => $this->getFtp()
        ];
        return $metrics;
    }
    public function getServicesJson()
    {
        echo json_encode($this->getServices());
    }
    private function getApache2()
    {
        $status = $this->getStatus(80);
        $version = explode(" ", apache_get_version())[0];
        $color = $this->calculateColor($status);
        return [
            'status' => $status,
            'version' => $version,
            'color' => $color
        ];
    }
    private function getMysql()
    {
        $status = $this->getStatus(3306);
        $color = $this->calculateColor($status);
        return [
            'status' => $status,
            'color' => $color
        ];

    }
    private function getFtp()
    {
        $status = $this->getStatus(21);
        $color = $this->calculateColor($status);

        return [
            'status' => $status,
            'color' => $color
        ];
    }

    /**
     * Funcion para ver que color asignar a cada status
     * @param string $usage 
     * @return string
     */
    private function calculateColor($status)
    {
        if ($status == 'Active') {
            return 'success';
        }
        return 'danger';
    }

    private function getStatus($port)
    {
        $fp = @fsockopen("localhost", $port, $_, $_, 1);
        $status = ($fp ? "Active" : "Inactive");
        if ($fp)
            fclose($fp);
        return $status;
    }

}
?>