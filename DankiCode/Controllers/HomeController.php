<?php
	
	namespace DankiCode\Controllers;

	class HomeController{


		public function index(){

			if(isset($_GET['loggout'])){
				session_unset();
				session_destroy();

				\DankiCode\Utilidades::redirect(INCLUDE_PATH);
			}

			if(isset($_SESSION['login'])){
				//Existe Pedido de Amizade?
				if(isset($_GET['recusarAmizade'])){
					$idEnviou = (int) $_GET['recusarAmizade'];
					\DankiCode\Models\UsuariosModel::atualizarPedidoAmizade($idEnviou,0);
					\DankiCode\Utilidades::alerta('Recusou a Amizade.');
					\DankiCode\Utilidades::redirect(\INCLUDE_PATH);
				
				}else if(isset($_GET['aceitarAmizade'])){
					$idEnviou = (int) $_GET['aceitarAmizade'];
					if(\DankiCode\Models\UsuariosModel::atualizarPedidoAmizade($idEnviou,1)){
						\DankiCode\Utilidades::alerta('Aceitou a Amizade.');
						\DankiCode\Utilidades::redirect(\INCLUDE_PATH);
					}else{
						\DankiCode\Utilidades::alerta('Ops... um erro ocorreu!');
						\DankiCode\Utilidades::redirect(\INCLUDE_PATH);
					}
					
				}
				
				//Existe postagem no feed
				if(isset($_POST['post_feed'])){
					if($_POST['post_content'] == ''){
						\DankiCode\Utilidades::alerta('Não permitimos posts vazio');
						\DankiCode\Utilidades::redirect(\INCLUDE_PATH);
					}
					//Estamos postando alguma coisa
					\DankiCode\Models\HomeModel::postFeed($_POST['post_content']);
					\DankiCode\Utilidades::alerta('Post feito com sucesso');
					\DankiCode\Utilidades::redirect(\INCLUDE_PATH);
				}

				//Renderiza a home do usuário.
				\DankiCode\Views\MainView::render('home');
			}else{
				//Renderizar para criar conta.

				if(isset($_POST['login'])){
					$user = $_POST['user'];
					$senha = $_POST['senha'];

					//Verificar no banco de dados.
					$verifica = \DankiCode\MySql::connect()->prepare("SELECT * FROM usuarios WHERE email = ?");
					$verifica->execute(array($user));
					
					if($verifica->rowCount() == 0){
						//Não existe o usuário!
						\DankiCode\Utilidades::alerta('Não existe nenhum usuário com este e-mail...');
						\DankiCode\Utilidades::redirect(INCLUDE_PATH);
					}else{
						$dados = $verifica->fetch();
						$senhaBanco = $dados['senha'];
						if(\DankiCode\Bcrypt::check($senha,$senhaBanco)){
							//Usuário logado com sucesso
							$_SESSION['login'] = $dados['email'];
							$_SESSION['id'] = $dados['id'];
							$_SESSION['nome'] = explode(' ',$dados['nome'])[0];
							$_SESSION['img'] = $dados['img'];
							\DankiCode\Utilidades::alerta('Logado com sucesso!');
							\DankiCode\Utilidades::redirect(INCLUDE_PATH);
						}else{
							\DankiCode\Utilidades::alerta('Senha incorreta....');
							\DankiCode\Utilidades::redirect(INCLUDE_PATH);
						}
					}
					

				}

				\DankiCode\Views\MainView::render('login');
			}

		}

	}

/*    namespace DankiCode\Controllers;
    
    class HomeController
    {
        
        
        public function index(){
            if(isset($_GET['loggout'])){                
                \session_unset();
                \session_destroy();
                \DankiCode\Utilidades::redirect(INCLUDE_PATH); 
                
            }
            if(isset($_SESSION['login'])){                
                //Renderiza a home do usuario.
                \DankiCode\Views\MainView::render('home');
            }else{
                //Renderiza para criar conta
                if(isset($_POST['login'])){
                //Renderiza a home do usuario.
                    $user = $_POST['user'];
                    $senha = $_POST['senha'];

                    //Verificar no banco de dados
                    $verifica = \DankiCode\MySql::connect()->prepare("SELECT * FROM usuarios WHERE email = ?");
                    $verifica->execute(array($user));

                    if($verifica->rowCount()==0){
                        //Não existe o usuário!
                        \DankiCode\Utilidades::alerta('Este usuário não existe no banco de dados!');
                        \DankiCode\Utilidades::redirect(INCLUDE_PATH); 
                    }else{
                        $dados = $verifica->fetch();
                        $senhaBanco = $dados['senha'];
                        if(\DankiCode\Bcrypt::check($senha,$senhaBanco)){
                            $_SESSION['login'] = $dados['email'];
                            $_SESSION['nome'] = explode(' ',$dados['nome'])[0];

                            \DankiCode\Utilidades::alerta('Logado com sucesso!');
                            \DankiCode\Utilidades::redirect(INCLUDE_PATH); 
                        }else{
                        \DankiCode\Utilidades::alerta('Senha incorreta!');
                        \DankiCode\Utilidades::redirect(INCLUDE_PATH); 
                        }
                    }
                }    
                \DankiCode\Views\MainView::render('login');
            }
            
        }
    }*/
?>