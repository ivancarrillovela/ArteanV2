<?php
/**
 * Script de depuración para verificar el estado de la sesión
 */

require_once __DIR__ . '/utils/SessionHelper.php';

SessionHelper::startSessionIfNotStarted();

echo "<h2>Debug de Sesión</h2>";
echo "<p><strong>Session Status:</strong> " . session_status() . "</p>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session Data:</strong></p>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<p><strong>LoggedIn:</strong> " . (SessionHelper::loggedIn() ? 'true' : 'false') . "</p>";

if (isset($_SESSION['user'])) {
    echo "<p><strong>Usuario actual:</strong> " . $_SESSION['user'] . "</p>";
} else {
    echo "<p><strong>No hay usuario en sesión</strong></p>";
}

echo '<br><a href="index.php">Ir al Index</a>';
echo '<br><a href="app/login.php">Ir a Login</a>';
echo '<br><a href="app/signup.php">Ir a Registro</a>';
?>