<?php
class Conectar{
    protected $dbh;
    public function Conexion(){
        try{
            $this->dbh = new PDO("mysql:host=sql107.infinityfree.com;dbname=if0_43631194_ventas;charset=utf8","if0_43631194","PGEoC1LKuZG",[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
            // echo "conexion exitosa";
            return $this->dbh;
        }catch(Exception $e){
            echo "Error de conexion de la bd".$e->getMessage();
            die();
        }
    }
    public function set_names(){
        return $this->dbh->query("SET NAMES 'utf8'");
    }
}
?>