<?php

use App\Models\Category;

function indianTime()
{
    date_default_timezone_set("Asia/Calcutta");
    return $date = date('Y-m-d H:i:s');   
}

function utcTime() {
    date_default_timezone_set('UTC');
    return $date = date('Y-m-d H:i:s');
}

function getNextValue(array $values, $lastValue) {
    $lastIndex = array_search($lastValue, $values);
    $nextIndex = ($lastIndex + 1) % count($values);
    return $values[$nextIndex];
}