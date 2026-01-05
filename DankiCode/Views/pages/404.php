<h2>Opss... A página não existe!</h2>
<?php 
    print_r($_GET);
    foreach ($_GET as $key => $value) {
        echo '<br>'.$key.' : '.$value.'<br>';
    }
?>