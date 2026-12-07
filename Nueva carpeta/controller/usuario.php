<?php
require_once("../config/conexion.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();

switch ($_GET["op"]) {

    case "listar":
        $datos = $usuario->get_usuario();
        $data = array();

        foreach ($datos as $row) {
            $sub_array = array();
            $sub_array[] = $row["usu_nom"];
            $sub_array[] = $row["usu_sesion"];
            $sub_array[] = '<button type="button" onClick="editar(' . $row["usu_id"] . ');" id="' . $row["usu_id"] . '" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>';
            $sub_array[] = '<button type="button" onClick="eliminar(' . $row["usu_id"] . ');" id="' . $row["usu_id"] . '" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>';
            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case "guardaryeditar":
        $usu_id = trim($_POST["usu_id"] ?? "");
        $usu_nom = trim($_POST["usu_nom"] ?? "");
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave = $_POST["usu_clave"] ?? "";

        if (empty($usu_nom) || empty($usu_sesion) || (empty($usu_id) && empty($usu_clave))) {
            echo json_encode(["status" => "error", "msg" => "Complete todos los campos obligatorios."]);
            break;
        }

        if ($usuario->existe_usuario_sesion($usu_sesion, $usu_id)) {
            echo json_encode(["status" => "error", "msg" => "El nombre de sesión ya está registrado."]);
            break;
        }

        if (empty($usu_id)) {
            $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
            echo json_encode(["status" => "ok", "msg" => "Usuario registrado correctamente."]);
        } else {
            $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);
            echo json_encode(["status" => "ok", "msg" => "Usuario actualizado correctamente."]);
        }
        break;

    case "mostrar":
        $datos = $usuario->get_usuario_x_id($_POST["usu_id"]);
        if (is_array($datos) && count($datos) > 0) {
            foreach ($datos as $row) {
                $output["usu_id"] = $row["usu_id"];
                $output["usu_nom"] = $row["usu_nom"];
                $output["usu_sesion"] = $row["usu_sesion"];
            }
            echo json_encode($output);
        }
        break;

    case "eliminar":
        $usuario->delete_usuario($_POST["usu_id"]);
        break;

    case "login":
        session_start();
        $usu_sesion = trim($_POST["usu_sesion"] ?? "");
        $usu_clave = $_POST["usu_clave"] ?? "";

        if (empty($usu_sesion) || empty($usu_clave)) {
            echo json_encode(["status" => "error", "msg" => "Ingrese usuario y contraseña."]);
            break;
        }

        $datos = $usuario->login($usu_sesion);
        if ($datos && password_verify($usu_clave, $datos["usu_clave"])) {
            $_SESSION["usu_id"] = $datos["usu_id"];
            $_SESSION["usu_nom"] = $datos["usu_nom"];
            $_SESSION["usu_sesion"] = $datos["usu_sesion"];
            echo json_encode(["status" => "ok"]);
        } else {
            echo json_encode(["status" => "error", "msg" => "Usuario o contraseña incorrectos, o usuario inactivo."]);
        }
        break;
}
?>