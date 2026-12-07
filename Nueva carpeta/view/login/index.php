<?php
session_start();
if (isset($_SESSION["usu_id"])) {
    header("Location: ../HOME/");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Inicio de Sesión - Sistema de Ventas</title>
    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
  </head>
  <body>
    <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">
      <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
        <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal">[</span> Sistema Ventas <span class="tx-normal">]</span></div>
        <div class="tx-center mg-b-30">Inicio de Sesión</div>

        <form id="login_form" method="post">
          <div class="form-group">
            <input type="text" id="usu_sesion" name="usu_sesion" class="form-control" placeholder="Usuario (Nombre de sesión)" required>
          </div>
          <div class="form-group">
            <input type="password" id="usu_clave" name="usu_clave" class="form-control" placeholder="Contraseña" required>
          </div>
          <button type="submit" class="btn btn-info btn-block">Iniciar Sesión</button>
        </form>
      </div>
    </div>

    <script src="../../public/lib/jquery/jquery.js"></script>
    <script src="../../public/lib/popper.js/popper.js"></script>
    <script src="../../public/lib/bootstrap/bootstrap.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
      $("#login_form").on("submit", function(e) {
        e.preventDefault();
        $.ajax({
          url: "../../controller/usuario.php?op=login",
          type: "POST",
          data: $(this).serialize(),
          dataType: "json",
          success: function(res) {
            if (res.status === "ok") {
              window.location.href = "../HOME/";
            } else {
              swal.fire("Error de acceso", res.msg, "error");
            }
          }
        });
      });
    </script>
  </body>
</html>