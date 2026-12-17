<?php
include_once '../../model/Contactos.php';

if (isset($_POST)){
    $datos = new Contacto();
    echo json_encode($datos->getAllHistorical(), JSON_UNESCAPED_UNICODE);
}

?>