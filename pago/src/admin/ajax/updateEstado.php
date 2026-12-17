<?php
include_once '../../model/Contactos.php';

if (isset($_POST)){
    if (isset($_POST['id'])){
        $contact = new Contactos($_POST['id']);
        if ($reg = $contact->updateEstadoContacto()){
            echo 'Información de contacto revisada';
        } else {
            echo 'Error, intente de nuevo';
        }
    }
}
