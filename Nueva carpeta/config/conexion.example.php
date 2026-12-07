<?php
class Conectar {
    protected $dbh;
    public function Conexion() {
        try {
            $this->dbh = new PDO("mysql:host=TU_HOST;dbname=TU_BASE_DE_DATOS;charset=utf8", "TU_USUARIO", "TU_CONTRASEÑA", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            return $this->dbh;
        } catch (Exception $e) {
            echo "Error de conexion de la bd: " . $e->getMessage();
            die();
        }
    }
    public function set_names() {
        return $this->dbh->query("SET NAMES 'utf8'");
    }
}
?>