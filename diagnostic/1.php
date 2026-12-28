<?php
    $prices = [8000, 5000, 15000, 3000, 12000];
    $i = 0;
    $total = 0;
    $count = 0;
    while($i < count($prices)){
        if($prices[$i] > 7000){
            $count++;
            }
        $total += $prices[$i];
        $i++;
    }
    echo "Total: $total ";
    echo "Count: $count";