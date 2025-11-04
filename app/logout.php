<?php
/**
 * @title: Proyecto integrador Ev01 - Salir sistema.
 * @description:  Script para salir borrando la sesión
 *
 * @version    0.2
 *
 * @author     Ander Frago & Miguel Goyena <miguel_goyena@cuatrovientos.org>
 */

//TODO completa los requiere que necesites
$dir = __DIR__;

require_once $dir . '/../templates/header.php';
require_once $dir . '/../utils/SessionHelper.php';


if (isset($_SESSION['user']))
{
  SessionHelper::destroySession();
  echo "<div class='main'>Has salido de tu sesión. " ;
  // redirección a la pantalla principal
  header('Location: /AplicacionesWeb/ArteanV2/index.php');
  exit(); // Importante: detener la ejecución después de la redirección
}
else echo "<div class='main'><br>" .
  "No puedes salir de sesión por que no estas registrado";
?>
<br><br></div>
</body>
</html>