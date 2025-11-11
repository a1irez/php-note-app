<?php

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function uriIs($val) {
    return $_SERVER['REQUEST_URI'] === $val;
}

function authorize($condition) {
    if(! $condition) {
        abort(Response::FORBIDDEN);
    }
}