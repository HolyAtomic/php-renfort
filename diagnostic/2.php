<?php

function formatPrix($centimes){
    return str_replace(',', '', $centimes);
}

echo formatPrix("80,00");