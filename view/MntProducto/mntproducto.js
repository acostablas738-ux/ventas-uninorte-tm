var tabla;

function init() {
    $("#producto_form").on("submit", function (e) {
        guardaryeditar(e);
    });
}

$(document).ready(function () {
    tabla = $('#producto_data').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "ajax": {
            url: '../../controller/producto.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log("Error AJAX:", e.responseText);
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
    var formData = new FormData($("#producto_form")[0]);
    $.ajax({
        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function () {
            $('#producto_form')[0].reset();
            $("#modalmantenimiento").modal('hide');
            $('#producto_data').DataTable().ajax.reload();
            swal.fire('¡Registro!', 'El registro se guardó correctamente.', 'success');
        }
    });
}

function editar(prod_id) {
    $('#mdltitulo').html('Editar Producto');
    $.post("../../controller/producto.php?op=mostrar", { prod_id: prod_id }, function (data) {
        data = JSON.parse(data);
        $('#prod_id').val(data.prod_id);
        $('#prod_nom').val(data.prod_nom);
        $('#modalmantenimiento').modal('show');
    });
}

function eliminar(prod_id) {
    swal.fire({
        title: 'Eliminar',
        text: "¿Desea eliminar el registro?",
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Sí',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../../controller/producto.php?op=eliminar", { prod_id: prod_id }, function () {
                $('#producto_data').DataTable().ajax.reload();
                swal.fire('¡Eliminado!', 'El registro se eliminó correctamente.', 'success');
            });
        }
    });
}

$(document).on("click", "#btnNuevo", function () {
    $('#prod_id').val('');
    $('#producto_form')[0].reset();
    $('#mdltitulo').html('Nuevo Registro');
    $('#modalmantenimiento').modal('show');
});

init();