<?php
include_once '../../model/Contactos.php';

if (isset($_POST)){
    $contact = new Contactos();
    echo json_encode($contact->getAllRecord(), JSON_UNESCAPED_UNICODE);
}

?>