<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo INCLUDE_PATH_STATIC?>styles/style.css">
    <title>Registrar - Rede Social</title>
</head>
<body>
    <div class="sidebar"></div>
    <div class="form-container-login">
        <div class="logo-chamada-login">
            <img src="<?php echo INCLUDE_PATH_STATIC ?>images/logodanki.svg" alt="">
            <p>Conecte-se com seus amigos e expanda seus aprendizados com a rede social Danki Code.</p>
        </div> <!--logo-chamada-login-->

        <div class="form-login">
            <h3 style="text-align: center;">Crie sua Conta!</h3>
            <form method="post">
                <input type="text" name="nome" placeholder="Seu nome...">
                <input type="text" name="email" placeholder="E-mail...">
                <input type="password" name="senha" placeholder="Sua senha...">
                <input type="submit" value="Criar Conta!">
                <input type="hidden" name="registrar" value="registrar">
            </form><!--form-login-->
        </div>
    </div>
</body>
</html>