<?php
namespace App\Models;

class SystemMetrics
{

    public function getMetrics()
    {
        $metrics = [
            'memory' => $this->getMemoryMetrics(),
            'cpu' => $this->getCpuMetrics(),
            'disk' => $this->getDiskMetrics(),
            'net' => $this->getConectionMetrics()
        ];
        return $metrics;
    }
    public function getMetricsJson()
    {
        echo json_encode($this->getMetrics());
    }
    private function getMemoryMetrics()
    {
        // Linux MEM
        $free = shell_exec('free');
        $free = (string) trim($free);
        $free_arr = explode("\n", $free);
        $mem = explode(" ", $free_arr[1]);
        $mem = array_filter($mem, function ($value) {
            return ($value !== null && $value !== false && $value !== '');
        }); // removes nulls from array
        $mem = array_merge($mem); // puts arrays back to [0],[1],[2] after 
        $memtotal = round($mem[1] / 1000000, 2);
        $memused = round($mem[2] / 1000000, 2);
        $memfree = round($mem[3] / 1000000, 2);
        $memshared = round($mem[4] / 1000000, 2);
        $memcached = round($mem[5] / 1000000, 2);
        $memusage = round(($memused / $memtotal) * 100);

        $color = $this->calculateColor($memusage);
        $status = $this->calculateStatus($memusage);

        return [
            'total' => $memtotal,
            'used' => $memused,
            'free' => $memfree,
            'shared' => $memshared,
            'cached' => $memcached,
            'usage' => $memusage,
            'color' => $color,
            'status' => $status
        ];
    }
    private function getCpuMetrics()
    {
        /**
         * top - 13:37:32 up 15 days, 10:46,  2 users,  load average: 0.01, 0.06, 0.02
         * Tasks: 108 total,   1 running, 107 sleeping,   0 stopped,   0 zombie
         * %Cpu(s):  9.1 us,  0.0 sy,  0.0 ni, 90.9 id,  0.0 wa,  0.0 hi,  0.0 si,  0.0 st 
         * MiB Mem :   1967.5 total,     98.0 free,    956.9 used,   1207.0 buff/cache     
         * MiB Swap:      0.0 total,      0.0 free,      0.0 used.   1010.5 avail Mem  
         * 
         */
        
         //mas preciso pero mas lento evita que se redonde a 0
        //$cpu_used = trim(shell_exec("top -bn2 | grep '%Cpu' | tail -1 | awk '{print $2}'"));

        // otra buena opcion pero sin decimales
        $cpu_used = trim(shell_exec("vmstat 1 1 | tail -1 | awk '{print 100 - $15}'"));
        
        // rapido pero redondea para abajo, si esta muy bajo se aloca
        //$cpu_used = trim(shell_exec("top -bn1 | grep 'Cpu(s)' | awk '{print $2}'"));
        
        $cpu_count = shell_exec('nproc');

        $color = $this->calculateColor($cpu_used);
        $status = $this->calculateStatus($cpu_used);

        return [
            'usage' => $cpu_used,
            'cores' => $cpu_count,
            'color' => $color,
            'status' => $status
        ];

    }
    private function getDiskMetrics()
    {
        $diskfree = round(disk_free_space(".") / 1000000000);
        $disktotal = round(disk_total_space(".") / 1000000000);
        $diskused = round($disktotal - $diskfree);
        $diskusage = round($diskused / $disktotal * 100);

        $color = $this->calculateColor($diskusage);
        $status = $this->calculateStatus($diskusage);

        return [
            'free' => $diskfree,
            'total' => $disktotal,
            'used' => $diskused,
            'usage' => $diskusage,
            'color' => $color,
            'status' => $status
        ];
    }
    private function getConectionMetrics()
    {
        // Linux Connections
        $connections = `netstat -ntu | grep -E ':80 |443 ' | grep ESTABLISHED | grep -v LISTEN | awk '{print $5}' | cut -d: -f1 | sort | uniq -c | sort -rn | grep -v 127.0.0.1 | wc -l`;
        $totalconnections = `netstat -ntu | grep -E ':80 |443 ' | grep -v LISTEN | awk '{print $5}' | cut -d: -f1 | sort | uniq -c | sort -rn | grep -v 127.0.0.1 | wc -l`;
        return [
            'count' => $connections,
            'total' => $totalconnections
        ];
    }

    /**
     * Funcion para ver que nivel de salud esta actualmente
     * @param string $usage usage .... porcentaje de uso
     * @return string color de bootsrap
     */
    private function calculateColor($usage)
    {
        // transforma a float
        $usage = (float) $usage;
        return match (true) {
            $usage >= 90 => 'danger',
            $usage >= 80 => 'warning',
            $usage >= 60 => 'info',
            default => 'success',
        };
    }
    private function calculateStatus($usage)
    {
        $usage = (float) $usage;
        return match (true) {
            $usage >= 90 => 'Emergency',
            $usage >= 80 => 'Warning',
            $usage >= 60 => 'Good',
            default => 'Excellent',
        };
    }
}

?>