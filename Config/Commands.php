<?php
namespace Config;
class Commands
{
    // Comandos permitidos y su descripcion
    const COMMANDS_DATA = [
        'lsblk' => [
            'description' => 'Lista los dispositivos de bloque (discos y particiones).',
            'syntax' => 'lsblk [options] [device...]',
            'examples' => [
                'lsblk -a' => 'muestre también los dispositivos vacíos',
                'lsblk -b' => 'imprime la información del tamaño en bytes'
            ]
        ],
        'cd' => [
            'description' => 'Cambiar directorio',
            'syntax' => 'cd [ruta]',
            'examples' => [
                'cd /' => 'Ir a directorio raíz',
                'cd ~' => 'Ir a directorio home',
                'cd ..' => 'Subir un nivel'
            ]
        ],
        'ls' => [
            'description' => 'Lista archivos y directorios',
            'syntax' => 'ls [opciones] [ruta]',
            'examples' => [
                'ls -l' => 'Muestra lista detallada',
                'ls -a' => 'Muestra archivos ocultos',
                'ls -lh' => 'Muestra tamaños legibles'
            ]
        ],
        'pwd' => [
            'description' => 'Muestra el directorio actual.',
            'syntax' => 'pwd [OPCIÓN]',
            'examples' => [
                'pwd -L' => 'muestra la ruta lógica del directorio actual, sin seguir enlaces simbólicos.',
                'pwd -P' => 'muestra la ruta física del directorio actual, siguiendo enlaces simbólicos si los hay.'
            ]
        ],
        'mkdir' => [
            'description' => 'Crear directorio',
            'syntax' => 'mkdir [nombre_directorio]',
            'examples' => [
                'mkdir docs' => 'Crear directorio docs',
                'mkdir -p dir1/dir2' => 'Crear directorios anidados'
            ]
        ],
        'rmdir' => [
            'description' => 'Elimina un directorio vacío.',
            'syntax' => 'rmdir [opciones] directorio',
            'examples' => [
                'rmdir -r' => 'elimina un directorio y su contenido de forma recursiva, incluidos los subdirectorios y archivos.',
                'rmdir -rf' => 'elimina un directorio y todos sus subdirectorios y archivos sin confirmación'
            ]
        ],
        'rm' => [
            'description' => 'Elimina archivos o directorios (usa -r para directorios).',
            'syntax' => 'rm ... ARCHIVO...',
            'examples' => [
                'rm -i' => 'solicita confirmación al usuario antes de eliminar cada archivo',
                'rm -f' => 'Elimina el archivo a la fuerza'
            ]
        ],
        'cp' => [
            'description' => 'Copia archivos o directorios.',
            'syntax' => 'cp [flags] [source-file] [destination-file]',
            'examples' => [
                'cp -R' => 'copia todos los archivos, incluidos los subdirectorios, en otro directorio.',
                'cp -RT' => 'copia solo los archivos y todos los subdirectorios en lugar del directorio de origen'
            ]
        ],
        'mv' => [
            'description' => 'Mueve o renombra archivos o directorios.',
            'syntax' => 'mv archivo1.txt archivo2.txt',
            'examples' => [
                'mv -n' => 'evita sobrescribir archivos existentes',
                'mv -i' => 'sobrescribe algunos archivos'
            ]
        ],
        'touch' => [
            'description' => 'Crea un archivo vacío o actualiza la marca de tiempo.',
            'syntax' => 'touch document.txt',
            'examples' => [
                'touch -a' => 'cambia el tiempo de acceso de un archivo, en lugar del tiempo de modificación',
                'touch -m' => 'actualiza solo el tiempo de modificación de un archivo.'
            ]
        ],
        'cat' => [
            'description' => 'Muestra el contenido de un archivo.',
            'syntax' => 'cat [OPTION]... [FILE]...',
            'examples' => [
                'cat >>' => 'agrega el contenido a un archivo existente',
                'cat -E' => 've el carácter EOL (fin de línea) en el contenido del archivo.'
            ]
        ],
        'less' => [
            'description' => 'Visualiza archivos página por página.',
            'syntax' => 'less[opciones] nombre_de_archivo',
            'examples' => [
                'less +n' => 'Inicia el archivo desde el número dado'
            ]
        ],
        'more' => [
            'description' => 'Similar a less, pero con menos funcionalidades.',
            'syntax' => 'more [options] file...',
            'examples' => [
                'more -n' => 'especifica el número de líneas que se mostraran en cada página.',
                'more -p' => 'especifica el número de página en la que queremos comenzar a mostrar el archivo.'
            ]
        ],
        'nano' => [
            'description' => 'Editor de texto simple en la terminal.',
            'syntax' => 'nano <Filename>',
            'examples' => [
                'nano <NewFile>' => 'crear un archivo nuevo y escribir en él agregando el nombre del archivo',
                'Ctrl + X' => 'Sale del editor'
            ]
        ],
        'vim' => [
            'description' => 'Editor de texto avanzado en la terminal.',
            'syntax' => 'vim',
            'examples' => [
                'h' => 'Mover el cursor a la izquierda.',
                'u' => 'Deshacer la última acción (Undo). Si lo pulsamos más veces desharemos acciones anteriores.'
            ]
        ],
        'echo' => [
            'description' => 'Muestra texto o variables en la terminal.',
            'syntax' => 'echo [options] [input string]',
            'examples' => [
                'echo -e' => 'permite interpretar los caracteres de escape.',
                'echo -n' => 'Suprimie este carácter de nueva línea'
            ]
        ],
        'man' => [
            'description' => 'Muestra el manual de un comando (ejemplo: man ls).',
            'syntax' => 'man comando',
            'examples' => [
                'man ls' => 'accede al manual del comando ls (usado para enumerar archivos y directorios)',
                'man 5 passwd' => 've la sección 5 del manual del comando passwd'
            ]
        ],
        'whoami' => [
            'description' => 'Muestra el usuario actual.',
            'syntax' => 'whoami [option]',
            'examples' => [
                'whoami' => 'muestra el nombre de usuario actualmente conectado en nuestro sistema',
                '-h, --help' => 'Muestra un mensaje de ayuda y sale.'
            ]
        ],
        'id' => [
            'description' => 'Muestra información del usuario y grupos.',
            'syntax' => 'id [options] [username]',
            'examples' => [
                'id -u' => 'Imprime la identificación de usuario efectiva',
                'id -g' => 'Imprima la identificación del grupo efectivo'
            ]
        ],
        'passwd' => [
            'description' => 'Cambia la contraseña del usuario actual.',
            'syntax' => 'passwd',
            'examples' => [
                'sudo passwd -e' => 'caduca la contraseña del usuario inmediatamente.',
                'sudo passwd -S' => 'verifica el estado de la contraseña de un usuario'
            ]
        ],
        'sudo' => [
            'description' => 'Ejecuta un comando como superusuario o con los privilegios de otro usuario.',
            'syntax' => 'sudo [opciones] comando',
            'examples' => [
                'sudo apt update' => 'Actualiza la lista de paquetes con privilegios de superusuario.',
                'sudo systemctl restart apache2' => 'Reinicia el servicio de Apache como superusuario.'
            ]
        ],
        'apt' => [
            'description' => 'Herramienta de gestión de paquetes en distribuciones basadas en Debian.',
            'syntax' => 'apt [opciones] comando',
            'examples' => [
                'sudo apt update' => 'Actualiza la lista de paquetes disponibles.',
                'sudo apt upgrade' => 'Actualiza los paquetes instalados a sus últimas versiones.'
            ]
        ],
        'dpkg' => [
            'description' => 'Sistema de gestión de paquetes para Debian y sus derivados.',
            'syntax' => 'dpkg [opciones] paquete',
            'examples' => [
                'sudo dpkg -i paquete.deb' => 'Instala el paquete .deb especificado.',
                'dpkg -l' => 'Lista todos los paquetes instalados en el sistema.'
            ]
        ],
        'ps' => [
            'description' => 'Mostrar procesos en ejecución',
            'syntax' => 'ps [opciones]',
            'examples' => [
                'ps aux' => 'Mostrar todos los procesos del sistema',
                'ps -ef' => 'Formato completo de lista de procesos'
            ]
        ],
        'top' => [
            'description' => 'Monitor de procesos en tiempo real',
            'syntax' => 'top [opciones]',
            'examples' => [
                'top' => 'Mostrar procesos en tiempo real',
                'top -u usuario' => 'Mostrar procesos de un usuario específico'
            ]
        ],
        'htop' => [
            'description' => 'Herramienta interactiva para monitorear procesos en tiempo real.',
            'syntax' => 'htop',
            'examples' => [
                'htop' => 'Muestra una interfaz interactiva de los procesos en ejecución.',
                'sudo htop' => 'Ejecuta htop con privilegios de superusuario para ver todos los procesos.'
            ]
        ],
        'kill' => [
            'description' => 'Terminar procesos',
            'syntax' => 'kill [señal] PID',
            'examples' => [
                'kill -9 1234' => 'Forzar terminación del proceso',
                'kill -l' => 'Listar todas las señales disponibles'
            ]
        ],
        'killall' => [
            'description' => 'Termina todos los procesos que coinciden con el nombre especificado.',
            'syntax' => 'killall [opciones] nombre_proceso',
            'examples' => [
                'killall firefox' => 'Termina todas las instancias del navegador Firefox.',
                'killall -9 apache2' => 'Forza la terminación de todos los procesos apache2.'
            ]
        ],
        'df' => [
            'description' => 'Mostrar espacio en disco',
            'syntax' => 'df [opciones]',
            'examples' => [
                'df -h' => 'Mostrar espacio en formato legible',
                'df -i' => 'Mostrar información de inodos'
            ]
        ],
        'du' => [
            'description' => 'Mostrar uso de espacio en directorio',
            'syntax' => 'du [opciones] [ruta]',
            'examples' => [
                'du -sh *' => 'Mostrar tamaño de archivos/directorios',
                'du -h --max-depth=1' => 'Mostrar uso por subdirectorio'
            ]
        ],
        'free' => [
            'description' => 'Muestra información sobre el uso de la memoria en el sistema.',
            'syntax' => 'free [opciones]',
            'examples' => [
                'free -h' => 'Muestra el uso de la memoria en un formato legible para humanos.',
                'free -m' => 'Muestra el uso de la memoria en megabytes.'
            ]
        ],
        'uname' => [
            'description' => 'Imprime información detallada sobre el sistema.',
            'syntax' => 'uname [opciones]',
            'examples' => [
                'uname -a' => 'Muestra toda la información disponible del sistema.',
                'uname -r' => 'Muestra la versión del kernel en uso.'
            ]
        ],
        'uptime' => [
            'description' => 'Muestra el tiempo que el sistema ha estado en funcionamiento.',
            'syntax' => 'uptime',
            'examples' => [
                'uptime' => 'Muestra el tiempo de actividad del sistema y la carga promedio.',
                'uptime -p' => 'Muestra el tiempo de actividad en un formato legible.'
            ]
        ],
        'who' => [
            'description' => 'Muestra una lista de usuarios actualmente conectados al sistema.',
            'syntax' => 'who [opciones]',
            'examples' => [
                'who' => 'Lista todos los usuarios conectados actualmente.',
                'who -b' => 'Muestra la fecha y hora del último arranque del sistema.'
            ]
        ],
        'w' => [
            'description' => 'Muestra información sobre los usuarios que están conectados y sus procesos.',
            'syntax' => 'w [opciones]',
            'examples' => [
                'w' => 'Muestra una lista de usuarios y sus procesos activos.',
                'w -h' => 'Muestra la lista sin encabezado.'
            ]
        ],
        'chmod' => [
            'description' => 'Cambiar permisos de archivos',
            'syntax' => 'chmod [opciones] modo archivo',
            'examples' => [
                'chmod 755 archivo.txt' => 'Dar permisos de lectura, escritura y ejecución al propietario, y lectura y ejecución a otros',
                'chmod +x script.sh' => 'Hacer ejecutable un archivo'
            ]
        ],
        'chown' => [
            'description' => 'Cambia el propietario y el grupo de uno o más archivos o directorios.',
            'syntax' => 'chown [opciones] propietario[:grupo] archivo',
            'examples' => [
                'sudo chown usuario archivo.txt' => 'Cambia el propietario de archivo.txt a "usuario".',
                'sudo chown usuario:grupo directorio/' => 'Cambia el propietario y grupo de "directorio".'
            ]
        ],
        'find' => [
            'description' => 'Buscar archivos en el sistema',
            'syntax' => 'find [ruta] [expresión]',
            'examples' => [
                'find . -name "*.txt"' => 'Buscar archivos .txt',
                'find / -type d -name "docs"' => 'Buscar directorios llamados docs'
            ]
        ],
        'locate' => [
            'description' => 'Busca rápidamente archivos en el sistema utilizando una base de datos indexada.',
            'syntax' => 'locate [opciones] patrón',
            'examples' => [
                'locate archivo.txt' => 'Busca todas las apariciones de "archivo.txt" en el sistema.',
                'locate -i imagen' => 'Busca archivos que contengan "imagen" sin distinguir mayúsculas y minúsculas.'
            ]
        ],
        'grep' => [
            'description' => 'Buscar patrones en archivos',
            'syntax' => 'grep [opciones] patrón [archivo]',
            'examples' => [
                'grep "texto" archivo.txt' => 'Buscar "texto" en archivo',
                'grep -r "palabra" /' => 'Buscar recursivamente en todo el sistema'
            ]
        ],
        'wget' => [
            'description' => 'Descargar archivos de internet',
            'syntax' => 'wget [opciones] [URL]',
            'examples' => [
                'wget https://ejemplo.com/archivo' => 'Descargar archivo',
                'wget -c https://ejemplo.com/archivo' => 'Continuar descarga interrumpida'
            ]
        ],
        'curl' => [
            'description' => 'Herramienta para transferir datos desde o hacia un servidor, utilizando diversos protocolos.',
            'syntax' => 'curl [opciones] [URL]',
            'examples' => [
                'curl https://ejemplo.com' => 'Descarga el contenido de la URL especificada.',
                'curl -O https://ejemplo.com/archivo.zip' => 'Descarga un archivo desde la URL y lo guarda con su nombre original.'
            ]
        ],
        'tar' => [
            'description' => 'Comprimir/descomprimir archivos',
            'syntax' => 'tar [opciones] [archivo]',
            'examples' => [
                'tar -czf archivo.tar.gz directorio/' => 'Comprimir directorio',
                'tar -xzf archivo.tar.gz' => 'Descomprimir archivo'
            ]
        ],
        'zip' => [
            'description' => 'Comprime archivos en un archivo ZIP.',
            'syntax' => 'zip [opciones] archivo.zip archivo1 archivo2 ...',
            'examples' => [
                'zip archivo.zip archivo1.txt archivo2.txt' => 'Comprime archivo1.txt y archivo2.txt en archivo.zip.',
                'zip -r archivos.zip directorio/' => 'Comprime recursivamente el contenido de "directorio" en archivos.zip.'
            ]
        ],
        'unzip' => [
            'description' => 'Extrae archivos de un archivo ZIP.',
            'syntax' => 'unzip [opciones] archivo.zip',
            'examples' => [
                'unzip archivo.zip' => 'Extrae el contenido de archivo.zip en el directorio actual.',
                'unzip -d /ruta/de/destino archivo.zip' => 'Extrae el contenido de archivo.zip en el directorio especificado.'
            ]
        ],
        'shutdown' => [
            'description' => 'Apaga o reinicia el sistema de manera segura.',
            'syntax' => 'shutdown [opciones] [tiempo] [mensaje]',
            'examples' => [
                'sudo shutdown -h now' => 'Apaga el sistema inmediatamente.',
                'sudo shutdown -r +10' => 'Reinicia el sistema después de 10 minutos.'
            ]
        ],
        'reboot' => [
            'description' => 'Reinicia el sistema de inmediato.',
            'syntax' => 'reboot [opciones]',
            'examples' => [
                'sudo reboot' => 'Reinicia el sistema de inmediato.',
                'reboot -f' => 'Fuerza el reinicio del sistema sin apagar limpiamente los procesos.'
            ]
        ],



        // estos de donde salieron ? ? ?. . . .
        // 'sed' => [
        //     'description' => 'Editor de flujo para transformar texto',
        //     'syntax' => 'sed [opciones] comando [archivo]',
        //     'examples' => [
        //         'sed "s/viejo/nuevo/g" archivo' => 'Reemplazar texto en archivo',
        //         'sed -i "1d" archivo' => 'Eliminar primera línea'
        //     ]
        // ],
        // 'awk' => [
        //     'description' => 'Procesamiento de texto por patrones',
        //     'syntax' => 'awk [opciones] programa [archivo]',
        //     'examples' => [
        //         'awk "{print $1}" archivo' => 'Imprimir primera columna',
        //         'awk -F: "{print $1}" /etc/passwd' => 'Listar usuarios del sistema'
        //     ]
        // ],
        // 'netstat' => [
        //     'description' => 'Mostrar conexiones de red',
        //     'syntax' => 'netstat [opciones]',
        //     'examples' => [
        //         'netstat -tulpn' => 'Mostrar puertos en escucha',
        //         'netstat -an' => 'Mostrar todas las conexiones'
        //     ]
        // ],
    ];
}
?>