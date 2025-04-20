# Proyecto final; Administrador de servidor

Este proyecto es un administrador de servidor y en el cual podrasrealizar las siguientes acciones:

1. **Gestionar usuarios:**
   Podras administrar los usuarios, creando, modificando y eliminando usuarios.
2. **Gestionar servicios:**
   Podras Iniciar, detener y reiniciar servicios ademas de obtener estadisticas de estos.
3. **Monitorear servidor:**
   Monitorea los recursos del sistema en timepo real con una interfaz muy bonita.
4. **Registro de actividad:**
   Cuenta con un registro de actividad muy variado en el cual podras filtrar y obtener informacion importante.

## Configuración inicial

Para el funcionamiento de nuestra aplicación web es necesario configurar el proyecto.

### 1. Descarga del proyecto

```
cd /var/www/html/
git clone https://gitlab.com/zapatadev/proyectofinalso
```

### 2. Importar base de datos

#### 2.1 Desde la consola

```sql
CREATE DATABASE proyectofinal_so CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
proyectofinal_so </var/www/html/proyectofinalso/proyectofinal_bd.sql
```

#### 2.2 Desde phpMyAdmin

- Crear una base de datos con el nombre proyectofinalso (codificación utf8mb4)
- Importar el archivo proyectofinal_bd.sql

### 3. Configuración de constantes

#### 3.1 Archivos en /Config:

- DatabaseConfig.php

  ```php
  const HOST = 'localhost';
  const USERNAME = 'root';
  const PASSWORD = '';
  const NAME = 'proyectofinal_bd';
  ```

- LogsConfig.php

  ```php
  const ABSOLUTE_LOGS_PATH = '/home/zapata/Escritorio/logs/';
  const RETENTION_DAYS = 1;
  const FORMAT = "[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t[%s]\t%s\n";
  const USER_GIT_PUSH = 'zapata';
  ```

- Paths.php

  ```php
  const SCRIPTS_PATH = APP_ROOT .'/scripts';
  const BASE_PATH = ‘/proyectofinalso’;
  ```

- Terminal.php

  ```php
  const START_URL = APP_ROOT.'/';
  const IS_SUDO_ALLOWED = true;
  ```

- Commands.php
  ```php
  const COMMANDS_DATA = [
     'lsblk' => [
               'description' => 'Lista los dispositivos de bloque (discos y particiones).',
               'examples' => [
                         'lsblk -a' => 'muestre también los dispositivos vacíos'
                             ]
                 ],
                 ...
      ];
  ```

### 4. Habilitar sudo en los scripts

#### 4.1 Editar sudoers (sudo visudo) y agregar:

```bash
www-data ALL=(root) NOPASSWD: /var/www/html/proyectofinalso/scripts/gestion_servicios.sh
www-data ALL=(root) NOPASSWD: /var/www/html/proyectofinalso/scripts/ejecutar_comando.sh
www-data ALL=(root) NOPASSWD: /var/www/html/proyectofinalso/scripts/push_logs.sh
```

### 5. Auto-push y automatización

#### 5.1 Crear directorio de logs e inicializar git

```bash
git  init
git  checkout  main
git  remote  set-url  origin  git@gitlab.com:zapatadev/proyectofinalso-logs.git
```

#### 5.2 Configuración inicial de git (opcional):

```bash
git  config  –global  user.name  “username”
git  config  –global  user.email  “email@.com”
```

#### 5.3 Permisos para usuario PHP

```bash
sudo  chown  -R  www-data:www-data  {dirlogs}
sudo  chmod  -R  755  {dirlogs}
```

#### 5.4 Generar SSH KEY

```bash
ssh-keygen  -t  ed25519  -C  "email@.com"
cat  ~/.ssh/id_ed25519.pub
#  Pegar  clave  en  GitLab/GitHub
eval  "$(ssh-agent  -s)"  &&  ssh-add  ~/.ssh/id_ed25519
```

#### 5.5 Automatizar push con cron

##### 5.5.1 Editar crontab:

```bash
crontab  -e
```

##### 5.5.2 Agregar línea (ejemplo para ejecución diaria a las 3:00 AM):

```bash
0  3  *  *  *  /ruta/al/push_logs.sh  -d  {dirlogs}
```

Nota: Ajustar ruta y parámetros según necesidad.
