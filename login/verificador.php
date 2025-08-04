<?php

    function VerficarLogin(){
        //Se a sessão ñ estiver iniciada iniciamos uma
        if(!isset($_SESSION)){
            session_start();
        }
        //Verificamos se a var '.Login', ESTÁ CONFIGURADA
        if(!isset($_SESSION['login'])){
            //SENÃO ESTIVER VOLTA PARA PAG DE LOGIN
            header("Location ../login/login.php");
        }
    }

?>
