<?php
    namespace DankiCode;

    class MySql{
        private static $pdo;
        
        public static function connect(){
            if(self::$pdo == null){
                try{
                    /* SERVE PARA RODAR LOCAL, NO XAMPP.
                    self::$pdo=new \PDO(
                        'mysql:host=localhost;dbname=dankicode_curso_devweb20',
                        'root',
                        '',
                        array(\PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8"));
                    */
                    
                    self::$pdo=new \PDO(
                        'mysql:host='.$_ENV['MYSQLHOST'].';dbname='.$_ENV['MYSQLDATABASE'],
                        $_ENV['MYSQLUSER'],
                        $_ENV['MYSQLPASSWAORD'],
                        array(\PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8"));
                    
                    self::$pdo->setAttribute(\PDO::ATTR_ERRMODE,\PDO::ERRMODE_EXCEPTION);
                }catch(\Exception $e){
                    echo 'erro ao conectar';
                    error_log($e->getMessage());
                }
            }
            return self::$pdo;
        }

        /*
        public static function connect(){
            if(self::$pdo == null){
                try{
                    self::$pdo=new PDO(
                    'mysql:host='.HOST.';dbname='.DB,
                    USER,
                    PASS,
                    array(PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES UTF8"));
                    self::$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
                }catch(Exception $e){
                    echo 'erro ao conectar';
                    error_log($e->getMessage());
                }
                return self::$pdo;
            }
        }
        */

    }
?>