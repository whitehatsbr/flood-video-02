<?php

session_start();

if (isset($_SESSION['token'])) {

    if ($_POST['token']==$_SESSION['token']) {

        unset($_SESSION['token']);

        if ($_POST['login']=='test') {
            if ($_POST['password']=='123') {
                echo 'Success';
            } else {
                echo 'Login or password incorrect';
            }
        } else {
            echo 'Login or password incorrect';
        }

    } else {
        echo 'Token inválido';
}
} else {
    echo 'Token vazio';
}