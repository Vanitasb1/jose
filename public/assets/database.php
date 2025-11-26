$(document).ready(function() {
  // Inicializar DataTables
  let table = $('#tablaPersonas').DataTable({
      "processing": true, // Muestra un indicador de carga
      "serverSide": true, // Habilita el procesamiento del lado del servidor
      "responsive": true,
      "ajax": {
          "url": "<?= base_url('Datatables/listarPersonas') ?>", // Ruta a tu controlador de DataTables
          "type": "POST", // Usa POST para enviar parámetros
          // Puedes personalizar los datos enviados aquí si es necesario
          // "data": function ( d ) {
          //     d.myCustomKey = "myCustomValue";
          // }
      },
      // Define las columnas que DataTables va a dibujar
      // 'data' debe coincidir con las claves del JSON que devuelve tu controlador
      // 'name' es para el ordenamiento y filtrado
      "columns": [
          { "data": "idPersona", "name": "idPersona" },
          { "data": "persona", "name": "persona" },
          { "data": "apellidoP", "name": "apellidoP" },
          { "data": "apellidoM", "name": "apellidoM" },
          { "data": "ci", "name": "ci" },
          { "data": "expedido", "name": "expedido" },
          { "data": "telefono", "name": "telefono" },
          {
              // Columna para botones de acción
              "data": null, 
              "render": function (data, type, row) {
                  // Aquí puedes crear botones para editar, eliminar, ver, etc.
                  // `row` contiene los datos de la fila actual
                  return `
                      <button class="btn btn-sm btn-info" onclick="verDetalles(${row.idPersona})"><i class="fas fa-eye"></i></button>
                      <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ModalEditarUsuarios" id="btnEditar" data-id="${row.idPersona}" title="Editar Usuarios"><i class="fas fa-edit"></i></button>
                      <button class="btn btn-sm btn-danger" onclick="eliminar(${row.idPersona})"><i class="fas fa-trash-alt"></i></button>
                  `;
              },
              "orderable": false, // Deshabilita el ordenamiento para esta columna
              "searchable": true // Deshabilita la búsqueda para esta columna
          }
      ],
      // Opcional: Puedes ajustar la apariencia
      "language": {
          "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json" // Idioma español
      },
      // Si quieres que el servidor maneje la paginación, ordenamiento y filtrado
      "processing": true,
      "serverSide": true,
      // Esto es importante para que DataTables sepa qué columnas usar para ordenar y buscar
      "order": [[0, "asc"]], // Orden por defecto (columna 0, ascendente)
      "columnDefs": [
          // Puedes definir comportamientos específicos para columnas aquí si es necesario
      ]
  });

});