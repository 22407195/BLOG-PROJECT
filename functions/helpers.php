<?php

//config

define('BaseUrl',"http://localhost/BLOG-PROJECT/");


function redirect($url){
    header('Location: ' . trim(BaseUrl,"/ ") . '/' . trim($url,"/ ") . "/");
    exit;
}

function asset($file){
    return trim(BaseUrl,"/ ") . '/' . trim($file,"/ ");
}

function url($url){
    return trim(BaseUrl,"/ ") . '/' . trim($url,"/ ") ;
}

function dd($var){
    echo '<pre>';
    var_dump($var);
    exit;

}