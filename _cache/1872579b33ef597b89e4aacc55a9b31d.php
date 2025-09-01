<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Atencion de pedido
    </h4>
  </div>
	<div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
	  <div class="mdl-grid mdl-grid-_ext">
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <input class="mdl-textfield__input" name="AP_iptCodigoPedido" id="AP_iptCodigoPedido" type="text" value="<?= $codigoPedido ?>">
          <label class="mdl-textfield__label" for="AP_iptCodigoPedido">Ingrese en código de pedido</label>
        </div>
        <button id="AP_btnBuscarPedido" class="mdl-button mdl-js-button mdl-button--fab mdl-button--mini-fab mdl-button--colored"><i class="material-icons">search</i></button>
      </div>
      <div class="mdl-spinner mdl-js-spinner" id="loading"></div>
    </div>
    
    <div class="mdl-grid mdl-grid-_ext" id="AP_cntAtencionPedido">
	  </div>
    
	</div>
</div>

<script type="text/javascript" charset="utf-8">
	
<?php if ($codigoPedido != '') { ?>
  var codigoPedido = '<?= $codigoPedido ?>';
<?php } else { ?>
  var codigoPedido = '';
<?php } ?>
<?php if ($idEmpresaDestino != '') { ?>
  var idEmpresaDestino = '<?= $idEmpresaDestino ?>';
<?php } else { ?>
  var idEmpresaDestino = '';
<?php } ?>
<?php if ($idEmpresaOrganizacionDestino != '') { ?>
  var idEmpresaOrganizacionDestino = '<?= $idEmpresaOrganizacionDestino ?>';
<?php } else { ?>
	var idEmpresaOrganizacionDestino = '';
<?php } ?>

  var startPage = function(){

    if((codigoPedido !== undefined && codigoPedido != '') && (idEmpresaDestino !== undefined && idEmpresaDestino != '') && (idEmpresaOrganizacionDestino !== undefined && idEmpresaOrganizacionDestino != ''))
    {
      busquedaPedido(codigoPedido, idEmpresaDestino, idEmpresaOrganizacionDestino);
    }

    $('#AP_btnBuscarPedido').click(function(e){
      e.preventDefault();
      var codigoPedido = $('#AP_iptCodigoPedido').val();
      $('#AP_iptCodigoPedido').prop('disabled',true);
      $('#AP_btnBuscarPedido').prop('disabled',true);
      $("#loading").addClass('is-active');
      busquedaPedido(codigoPedido, '', '');
    });

    $('#AP_iptCodigoPedido').keypress(function(event){
      var keycode = (event.keyCode ? event.keyCode : event.which);
      if(keycode == '13'){
        var codigoPedido = $('#AP_iptCodigoPedido').val();
        $('#AP_iptCodigoPedido').prop('disabled',true);
        $('#AP_btnBuscarPedido').prop('disabled',true);
        $("#loading").addClass('is-active');
        busquedaPedido(codigoPedido, '', '');
      }
    });
	}

  function busquedaPedido(_codigoPedido, _idEmpresaDestino, _idEmpresaOrganizacionDestino)
  {
    $('#AP_cntAtencionPedido').load('/pedidos/wsg/procesos-atencion-pedido/obtener-pedido',{codigoPedido: _codigoPedido, idEmpresaDestino: _idEmpresaDestino, idEmpresaOrganizacionDestino: _idEmpresaOrganizacionDestino},function( response, status, xhr ){
      if(status == 'success')
      {
        UpdateMDL();
		$('#AP_iptCodigoPedido').prop('disabled',false);
		$('#AP_btnBuscarPedido').prop('disabled',false);
		$("#loading").removeClass('is-active');
        $('#AP_iptIdDetalleAll').change(function(){
          var idParent = $(this).val();

          if($(this).is(':checked'))
          {
            var listChild = $('.list-checkbox');
            listChild.each(function(index){
              if(!$(this).is(':disabled'))
              {
                SetValMDL('#'+$(this).attr('id'),'', false);
                SetValMDL('#AP_iptCantAtencion'+$(this).val(), $('#AP_iptCantAtencion'+$(this).val()).data('predeterminado'), false);
                ClsDsblMDL('#AP_iptCantAtencion'+$(this).val());
              }
            });
          }
          else
          {
            var listChild = $('.list-checkbox');
            listChild.each(function(index){
              if(!$(this).is(':disabled'))
              {
                RtrMDL('#'+$(this).attr('id'));
                SetDsblMDL('#AP_iptCantAtencion'+$(this).val());
              }
            });
          }
        });

        $('.list-checkbox').change(function(){
          if($(this).is(':checked'))
          {
            if(!$(this).is(':disabled'))
            {
              SetValMDL('#'+$(this).attr('id'),'', false);
              SetValMDL('#AP_iptCantAtencion'+$(this).val(), $('#AP_iptCantAtencion'+$(this).val()).data('predeterminado'), false);
              ClsDsblMDL('#AP_iptCantAtencion'+$(this).val());
            }
          }
          else
          {
            if(!$(this).is(':disabled'))
            {
              RtrMDL('#'+$(this).attr('id'));
              SetDsblMDL('#AP_iptCantAtencion'+$(this).val());
            }
          }
        });
          
        $('#AP_btnAtenderPedido').click(function (e){
          e.preventDefault();

          MainDialog({
            tipo: 'confirm',
            titulo: '¡Atento con la acción!',
            contenido: 'Estas por procesar la entrega de "artículos / insumos / productos". <br /> ¿Desea procesar la acción?',
            idDialog: '#BP_DialogConfirm',
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogConfirmar',
                click: function(){
                  $.ajax({
                    method: 'POST',
                    url: '/pedidos/wsg/procesos-atencion-pedido/atender-pedido',
                    data: $('#AP_frmAtencionPedido').serializeArray(),
                  })
                  .done(function(jsn){
                    var rsp = $.parseJSON(jsn);

                    if(rsp.status == 1)
                    {
                      MainDialog({
                        tipo: 'alert',
                        titulo: 'Advertencia!',
                        contenido: rsp.error,
                        idDialog: '#BP_DialogAlert',
                        botones: {
                          aceptar: {
                            idAceptar: '#BP_btnDialogAceptar'
                          }
                        }
                      });
                    }
                    else if(rsp.status == 2)
                    {
                      if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
                      {
                        $('#AP_btnImprimirAtencionPedido').prop('href', '/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
                        $('#AP_iptlinkPdf').val('/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
                        $('#AP_btnAtenderPedido').prop('disabled', true);
                        $('#AP_btnImprimirAtencionPedido').prop('disabled', false);
                        $('#AP_iptIdPedidoAtencion').val(rsp.datos);
                      }
                      else
                      {
                        alert('ocurrio algo');
                      }
                    }
                  });
                }
              },
              cancelar: {
                idCancelar: '#BP_btnDialogCancelar'
              }
            }
          });          
        });

        $('#AP_btnImprimirAtencionPedido').click(function (e){
          e.preventDefault();
          var _idPedidoAtencion = $('#AP_iptIdPedidoAtencion').val();
          var _linkDescargaPdf = $('#AP_iptlinkPdf').val();

          if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
          {
            newWindow = window.open(_linkDescargaPdf, '_blank');

            if (newWindow == null || typeof(newWindow)=='undefined') {  
              MainDialog({
                tipo: 'alert',
                titulo: 'Advertencia!',
                contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank"></a>',
                idDialog: '#BP_DialogAlert',
                botones: {
                  aceptar: {
                    idAceptar: '#BP_btnDialogAceptar'
                  }
                }
              });                
            }
            else
            {  
              newWindow.focus();
            }
          }


          /*$.ajax({
            method: 'POST',
            url: '/pedidos/wsg/procesos-atencion-pedido/generar-documento-atencion-pedido',
            data: {idPedidoAtencion: _idPedidoAtencion}
          })
          .done(function(jsn){
            console.log(jsn);
            if(jsn.status == 2)
            { 
              window.open('/svc/get-file/file-orden_atencion-' + jsn.file + '//inline', '_blank');
            }
          });*/
        });

        $('#AP_btnReImprimirAtencionPedido').click(function (e){
          e.preventDefault();
          var _idPedido = $('#AP_idPedido').val();
          $.ajax({
            method: 'POST',
            url: '/pedidos/wsg/procesos-atencion-pedido/re-impresion-documento-atencion-pedido',
            data: {idPedido: _idPedido}
          })
          .done(function(rsp){
            console.log(rsp.status);
            if(rsp.status == 2)
            {
              if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
              {
                //$('#AP_btnImprimirAtencionPedido').prop('href', '/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
                $('#AP_iptlinkPdf').val('/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');                        
                $('#AP_iptIdPedidoAtencion').val(rsp.datos);

                var _linkDescargaPdf = $('#AP_iptlinkPdf').val();

                if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
                {
                  newWindow = window.open(_linkDescargaPdf, '_blank');

                  if (newWindow == null || typeof(newWindow)=='undefined') {  
                    MainDialog({
                      tipo: 'alert',
                      titulo: 'Advertencia!',
                      contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank">Link de impresión</a>',
                      idDialog: '#BP_DialogAlert',
                      botones: {
                        aceptar: {
                          idAceptar: '#BP_btnDialogAceptar'
                        }
                      }
                    });                
                  }
                  else
                  {  
                    newWindow.focus();
                  }
                }
              }
              else
              {
                alert('ocurrio algo');
              }
            }
          });
          /*var _idPedidoAtencion = $('#AP_iptIdPedidoAtencion').val();
          var _linkDescargaPdf = $('#AP_iptlinkPdf').val();

          if(_linkDescargaPdf !== undefined || _linkDescargaPdf != '')
          {
            newWindow = window.open(_linkDescargaPdf, '_blank');

            if (newWindow == null || typeof(newWindow)=='undefined') {  
              MainDialog({
                tipo: 'alert',
                titulo: 'Advertencia!',
                contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la impresión: <a href="'+_linkDescargaPdf+'" target="_blank"></a>',
                idDialog: '#BP_DialogAlert',
                botones: {
                  aceptar: {
                    idAceptar: '#BP_btnDialogAceptar'
                  }
                }
              });                
            }
            else
            {  
              newWindow.focus();
            }
          }*/


          /*$.ajax({
            method: 'POST',
            url: '/pedidos/wsg/procesos-atencion-pedido/generar-documento-atencion-pedido',
            data: {idPedidoAtencion: _idPedidoAtencion}
          })
          .done(function(jsn){
            console.log(jsn);
            if(jsn.status == 2)
            { 
              window.open('/svc/get-file/file-orden_atencion-' + jsn.file + '//inline', '_blank');
            }
          });*/
        });
        
         $('.btnSincronizarArticuloPedido').click(function (e){
         	
    	 var _codigoArticulo = $(this).data('articulo');
         var _codigoPedidoDetalle = $(this).data('id');
         
           if(_codigoArticulo == '')
             {
                SetErrMDL('#LA_iptCodigoArticulo', false);
             }
             else
             {
                $('#LA_cntInfoSincronizacion'+_codigoPedidoDetalle).html('<div class="mdl-spinner mdl-js-spinner is-active"></div>');
                
                UpdateMDL();

                $.ajax({
                  method: 'POST',
                  url: '/pedidos/wsg/procesos-listado-articulo/sincronizar-articulo-pedido',
                  data: {codigoArticulo: _codigoArticulo, codigoPedidoDetalle: _codigoPedidoDetalle}
                })
                .done(function(jsn){
                	
                	if(jsn.status == 2){
                		var cod = $('#AP_iptCodigoPedido').val();
    					busquedaPedido(cod, '', '');
                	}
     
                });
                
              }

         	
         });
         
         
      }
    });        
  }
</script>