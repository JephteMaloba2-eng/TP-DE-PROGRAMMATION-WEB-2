<?php

if(isset($_POST["ENVOYER"])) {
    if(isset($_POST["nom"])) if(isset($_POST["email"]))if(isset($_POST["message"])) {

       if(isset($_POST["nom"]))  if(isset($_POST["email"]))  if(isset($_POST["message"])) {

            $Nom = htmlspecialchars($_POST["nom"]);
            $Email = htmlspecialchars($_POST["email"]);
            $Message = htmlspecialchars($_POST["message"]);

        }

    }


}

    echo  "<style>

    h1{
        fond-size : 40px;
        position : relative;
        top : 50%;
        text-align : center;
   

    </style>
    ";

    echo  "<h1>  VOTRE MESSAGE A ETE ENVOYE AVEC SUCCES !!!</h1>";
?>