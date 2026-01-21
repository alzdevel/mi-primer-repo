<?php
require_once 'config.php';
// Mi primer proyecto con GIT
// Proyecto de práctica para aprender control de versiones
echo APP_NAME . ' v' . VERSION . '\n';
echo "Hola, Git!\n";
echo "Fecha: " . date('Y-m-d H:i:s') . "\n";

// Nueva funcionalidad - mostrar día de la semana
echo "Día: " . date('l') . "\n";
