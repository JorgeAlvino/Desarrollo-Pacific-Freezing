<form class="mdl-grid" name="LO_frmDesaprobarOrdenPago" id="LO_frmEjecutarOrdenPago" action="/programacion/wsg/procesos-listado-ordenes-pago/ejecutar-orden-pago" method="POST">
	
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">

    	<div class="mdl-cell mdl-cell--12-col">
        <h5>Ingresar comprobante(s) de pago</h5>
      </div>

      <input type="hidden" name="LO_iptIdOrdenPago" id="LO_iptIdOrdenPago" value="{{ idOrdenPago }}" />

      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input name="LO_iptArchivo" id="LO_iptArchivo" type="file"/>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%" id="contenidoArchivosCargados">
          {{ listadoArchivosCargados }}
        </table>
      </div>

    </div>
  </div>

</form>

<script type="text/javascript" charset="utf-8">

	$("#LO_iptArchivo").kendoUpload({
    async: {
      saveUrl: "/programacion/wsg/procesos-listado-ordenes-pago/cargar-archivo/",
      removeUrl: "/programacion/wsg/procesos-listado-ordenes-pago/remover-archivo/",
      autoUpload: true
    },
    multiple: true,
    showFileList: false,
    localization: {
      select: "Seleccione archivo"
    },
    select: function(e){
      $.each(e.files, function(index,value){
        if(value.extension != '.pdf' && value.extension != '.png' && value.extension != '.jpg')
        {
          MainDialog({
            tipo: 'alert',
            titulo: 'Advertencia!',
            contenido: 'Solo se pueden adjuntar imagenes con extensión .pdf, .png o .jpg',
            idDialog: '#BP_DialogAlert',
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogAceptar',
                click: function(){
                  console.log('hizo click en aceptar');
                }            
              } 
            }
          });
          e.preventDefault();
          return false;
        }
      });
    },
    success: function (e){        
      $('#contenidoArchivosCargados').load('/programacion/wsg/procesos-listado-ordenes-pago/cargar-lista-archivos');
    }
  });

  $(document).on('click', '.LO_btnBorrarArchivo', function(e){
    e.preventDefault();
      
    var _archivo = $(this).data('nombrearchivo');
      
    MainDialog({
      tipo: 'confirm',
      titulo: '¡Confirmar!',
      contenido: 'Esta por eliminar el archivo: .¿Desea procesar la acción?',
      idDialog: '#BP_DialogConfirm',
      botones: {
        aceptar: {
          idAceptar: '#BP_btnDialogConfirmar',
          click: function(){
            $.ajax({
              method: 'POST',
              url: '/programacion/wsg/procesos-listado-ordenes-pago/borrar-archivo',
              data: {archivo: _archivo}
            })
            .done(function(jsn){
              $('#contenidoArchivosCargados').load('/programacion/wsg/procesos-listado-ordenes-pago/cargar-lista-archivos');
            });
          }
        },
        cancelar: {
          idCancelar: '#BP_btnDialogCancelar'
        }
      }
    });
  });

</script>