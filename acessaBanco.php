<?php
function conecta() {
    $con = new PDO('mysql:host=localhost;port=3306;dbname=dbclinica3', 'root', 'root');
    return $con;
}