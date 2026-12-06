<?php
class Usuario extends Conectar
{
    public function get_usuario()
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_usuario WHERE est = 1";
        $sql = $conectar->prepare($sql);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function get_usuario_x_id($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est FROM tm_usuario WHERE usu_id = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id);
        $sql->execute();
        return $sql->fetchAll();
    }

    public function existe_usuario_sesion($usu_sesion, $usu_id = null)
    {
        $conectar = parent::conexion();
        parent::set_names();
        if (empty($usu_id)) {
            $sql = "SELECT COUNT(*) AS total FROM tm_usuario WHERE usu_sesion = ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $usu_sesion);
        } else {
            $sql = "SELECT COUNT(*) AS total FROM tm_usuario WHERE usu_sesion = ? AND usu_id != ?";
            $stmt = $conectar->prepare($sql);
            $stmt->bindValue(1, $usu_sesion);
            $stmt->bindValue(2, $usu_id);
        }
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row["total"] > 0;
    }

    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $clave_hash = password_hash($usu_clave, PASSWORD_DEFAULT);

        $sql = "INSERT INTO tm_usuario (usu_id, usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                VALUES (NULL, ?, ?, ?, now(), NULL, NULL, 1)";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_nom);
        $sql->bindValue(2, $usu_sesion);
        $sql->bindValue(3, $clave_hash);
        $sql->execute();
    }

    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave)
    {
        $conectar = parent::conexion();
        parent::set_names();

        if (!empty($usu_clave)) {
            $clave_hash = password_hash($usu_clave, PASSWORD_DEFAULT);
            $sql = "UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, usu_clave = ?, fech_modi = now() WHERE usu_id = ?";
            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, $clave_hash);
            $sql->bindValue(4, $usu_id);
        } else {
            $sql = "UPDATE tm_usuario SET usu_nom = ?, usu_sesion = ?, fech_modi = now() WHERE usu_id = ?";
            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom);
            $sql->bindValue(2, $usu_sesion);
            $sql->bindValue(3, $usu_id);
        }
        $sql->execute();
    }

    public function delete_usuario($usu_id)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "UPDATE tm_usuario SET est = 0, fech_elim = now() WHERE usu_id = ?";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id);
        $sql->execute();
    }

    public function login($usu_sesion)
    {
        $conectar = parent::conexion();
        parent::set_names();
        $sql = "SELECT * FROM tm_usuario WHERE usu_sesion = ? AND est = 1";
        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}
?>