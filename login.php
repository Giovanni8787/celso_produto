<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];


  $mysqli  = new mysqli("localhost", "root", "root", "dsnoite");

  $ResuldadoDoBanco= $mysqli-> query ("SELECT * FROM dsnoite.tb_usuario where email = $usuario");

    if($ResuldadoDoBanco && $ResuldadoDoBanco->num_rows > 0 ){

        $linha = $ResuldadoDoBanco->fetch_assoc();


       if  ($senha == $linha['senha']){
        header("location; menu.php");
        exit;
       }
        
        
    }else{
        echo "errou a senha";{
    }




}

 ?>
]


//$mysqli  = new mysqli("localhost", "root", "root", "dsnoite");

//$ResultadoDoBanco = $mysqli->query("SELECT * FROM dsnoite.tb_usuario");

//if ($ResultadoDoBanco &&  $ResultadoDoBanco->num_rows > 0 ) {

    //$linha = $ResultadoDoBanco->fetch_assoc();

    //echo "a senha que veio do banco e: " . $linha['senha'];

//}else{
//echo " burrao errou a senha";
//}




<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
        
<body>
    <form method="POST">
<div>
    <h1> Bem vindo<h1>
<br>
    <label for="Usuario" name = "usuariodosistema">Usuario</label>
    <input type="text" name="Usuario" required>
<br>
    <label for="Senha">Senha</label>
    <input type="text" name= "Senha" required>
<br>
    <button type="submit">Login</button>
</div>
</form>


</body>
</html>