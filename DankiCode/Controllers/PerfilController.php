<?php
    namespace DankiCode\Controllers;
    
    class PerfilController
    {
        public function index(){
            if(isset($_SESSION['login'])){
                \DankiCode\Views\MainView::render('perfil');
                if(isset($_POST['atualizar'])){
                    $pdo = \DankiCode\MySql::connect();
                    $nome = strip_tags($_POST['nome']);
                    $senha = $_POST['senha'];

                    if($nome == '' || \strlen($nome) < 3){
                        \DankiCode\Utilidades::alerta('Não é um nome válido');
                        \DankiCode\Utilidades::redirect(\INCLUDE_PATH.'perfil');
                    }

                    if($senha != ''){
                        $senha = \DankiCode\Bcrypt::hash($senha);
                        $atualizar = $pdo->prepare("UPDATE usuarios SET nome = ?, senha = ? WHERE id = ?");
                        $atualizar->execute(array($nome,$senha,$_SESSION['id']));
                        $_SESSION['nome'] = $nome;

                    }else{
                        $atualizar = $pdo->prepare("UPDATE usuarios SET nome = ? WHERE id = ?");
                        $atualizar->execute(array($nome,$_SESSION['id']));
                        $_SESSION['nome'] = $nome;
                        
                    }
                    
                    if($_FILES['file']['tmp_name'] != ''){
                        
                        \DankiCode\Utilidades::alerta('Entrou no files');
                        $file = $_FILES['file'];
                        $fileExt = explode('.',$file['name']);
                        $fileExt = $fileExt[count($fileExt) - 1];
                        if($fileExt == 'png' || $fileExt == 'jpg' || $fileExt == 'jpeg'){
                            \DankiCode\Utilidades::alerta('Identificou a extensao');
                            $size = intval($file['size']/1024);
                            
                            if($size <= 300){
                                $uniqid = uniqid().'.'.$fileExt;
                                $atualizaImagem = $pdo->prepare("UPDATE usuarios SET  img = ? WHERE id = ?");
                                $atualizaImagem->execute(array($uniqid,$_SESSION['id']));

                                $_SESSION['img'] = $uniqid;
                                move_uploaded_file($file['tmp_name'],'C:\xampp\htdocs\desenvolvimento-web-20-\projeto-rede-social-20-\uploads/'.$uniqid);
                                
                                \DankiCode\Utilidades::alerta('Sua foto foi atualizada!');
                                \DankiCode\Utilidades::redirect(\INCLUDE_PATH.'perfil');
                            
                            } else{
                                \DankiCode\Utilidades::alerta('Imagem acima de 300kb');
                                \DankiCode\Utilidades::redirect(\INCLUDE_PATH.'perfil');
                            }
                        }
                    } else{
                        \DankiCode\Utilidades::alerta('Formato não compatível');
                        \DankiCode\Utilidades::redirect(\INCLUDE_PATH.'perfil');
                    }
                }
            }else{
                \DankiCode\Views\MainView::render('perfil');
            }

        }     
    }

?>