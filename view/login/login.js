$(document).ready(function() {
    $("#login_form").on("submit", function(e) {
        e.preventDefault();
        login();
    });
});

function login() {
    $.ajax({
        url: "../../controller/usuario.php?op=login",
        type: "POST",
        data: $("#login_form").serialize(),
        dataType: "json",
        success: function(res) {
            if (res.status === "ok") {
                window.location.href = "../HOME/";
            } else {
                swal.fire("Error de acceso", res.msg, "error");
            }
        },
        error: function(xhr, status, error) {
            console.log("Error AJAX:", xhr.responseText);
            swal.fire("Error del servidor", "Revisa la consola (F12). Detalle: " + status, "error");
        }
    });
}
