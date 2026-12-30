<?php

function formatPrix($input){
    return str_replace(",","",$input);
}
function validerAccessoire($data){
    $errs = [];
    if(strlen($data['nom']) < 2 || strlen($data['nom']) > 40){
        $errs[] = "Name must be between 2 and 40 characters.";
    }
    if(filter_var($data['prix_jour'], FILTER_VALIDATE_INT) === false || $data['prix_jour'] < 500 || $data['prix_jour'] > 10000){
        $errs[] = "Price must be a whole number between 500 and 10000.";
    }
    if(filter_var($data['stock'], FILTER_VALIDATE_INT) === false || $data['stock'] < 0){
        $errs[] = "Stock must be a whole number, 0 or more.";
    }
    return $errs;
}