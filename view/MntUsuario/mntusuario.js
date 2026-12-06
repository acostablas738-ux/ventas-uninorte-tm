var tabla;

function init() {
    $("#usuario_form").on("submit", function (e) {
        guardaryeditar(e);
    });
}

$(document).ready(function () {
    tabla = $('#usuario_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdf'],
        "ajax": {
            url: '../../controller/usuario.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "responsive": true,
        "bInfo": true,
        "iDisplayLength": 10,
        "order": [[0, "asc"]],
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            "sInfo": "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty": "Mostrando un total de 0 registros",
            "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
            "sSearch": "Buscar:",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst": "Primero",
                "sLast": "Último",
                "sNext": "Siguiente",
                "sPrevious": "Anterior"
            }
        }
    }).DataTable();
});

function guardaryeditar(e) {
    e.preventDefault();
    var formData = new FormData($("#usuario_form")[0]);
    $.ajax({
        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (datos) {
            if (datos.status === "ok") {
                $('#usuario_form')[0].reset();
                $("#modalmantenimiento").modal('hide');
                $('#usuario_data').DataTable().ajax.reload();
                swal.fire('¡Correcto!', datos.msg, 'success');
            } else {
                swal.fire('Atención', datos.msg, 'warning');
            }
        }
    });
}

function editar(usu_id) {
    $('#mdltitulo').html('Editar Usuario');
    $('#lbl_clave').html('Nueva Contraseña (dejar en blanco si no desea cambiar)');
    $('#usu_clave').prop('required', false);

    $.post("../../controller/usuario.php?op=mostrar", { usu_id: usu_id }, function (data) {
        data = JSON.parse(data);
        $('#usu_id').val(data.usu_id);
        $('#usu_nom').val(data.usu_nom);
        $('#usu_sesion').val(data.usu_sesion);
        $('#usu_clave').val('');
        $('#modalmantenimiento').modal('show');
    });
}

function eliminar(usu_id) {
    swal.fire({
        title: 'Eliminar',
        text: "¿Desea eliminar el registro?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/usuario.php?op=eliminar", { usu_id: usu_id }, function () {
                $('#usuario_data').DataTable().ajax.reload();
                swal.fire('¡Eliminado!', 'El registro se eliminó correctamente.', 'success');
            });
        }
    });
}

$(document).on("click", "#btnNuevo", function () {
    $('#usu_id').val('');
    $('#usuario_form')[0].reset();
    $('#mdltitulo').html('Nuevo Registro');
    $('#lbl_clave').html('Contraseña *');
    $('#usu_clave').prop('required', true);
    $('#modalmantenimiento').modal('show');
});

init();