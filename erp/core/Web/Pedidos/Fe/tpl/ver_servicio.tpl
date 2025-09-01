<script type="text/javascript">
  var startPage = function(){}
</script>
<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <h4>Ficha de orden de servicio N°: {{ rsServicio['ser_codigo'] }} </h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="{{ rsPedido['ped_tipo_class'] }}"><span>{{ rsServicio['ser_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Desde:</strong></small>
        <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
        <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>
        <br />
        <small><strong>Hecho por:</strong></small>
        <div class="mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ rsUsuarioPersona['prs_nombres'] }} {{ rsUsuarioPersona['prs_apellido_paterno'] }} {{ rsUsuarioPersona['prs_apellido_materno'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsUsuarioPersona['ema_area']}} - {{rsUsuarioPersona['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>
        
        <p><small><strong>Realizado el:</strong></small></p>
        <p>{{ rsServicio['ser_fecha_registro_format'] }} a las {{ rsServicio['ser_hora_registro_format'] }}</p>
        

      </div>
      <div class="mdl-cell mdl-cell--6-col">
        {% if rsServicio['ser_pds_id'] > 0 %}
          <p><small><strong>Semana de solicitud del servicio</strong></small></p>
          <p>Semana N°: {{ rsPeriodoSemana['pds_numero'] }} (De {{ rsPeriodoSemana['pds_fecha_inicio_format'] }} al {{ rsPeriodoSemana['pds_fecha_fin_format'] }})</p>
        {% endif %}

        {%if listaPersonaAcciones is not empty %}
        <br />
        <small><strong>Acciones:</strong></small>
        <div class="mdl-list">
        {%for personaAccion in listaPersonaAcciones %}
          <div class"mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
                <i class="material-icons mdl-list__item-avatar">person</i>
                <span>{{ personaAccion['prs_nombres'] }} {{ personaAccion['prs_apellido_paterno'] }} {{ personaAccion['prs_apellido_materno'] }}</span>
                <span class="mdl-list__item-text-body">
                  <small><strong>{{ personaAccion['sea_tipo_format'] }} el:</strong></small>
                  {{personaAccion['sea_fecha_registro_format']}} {{personaAccion['sea_hora_registro_format']}}
                </span>
              </span>
            </div>
          </div>  
        {%endfor%}
        </div>
        {%endif%}
      </div>

      <div class="mdl-cell mdl-cell--6-col">
      {% if rsPedido['ped_motivo'] != '' %}
        <p><small><strong>Motivo:</strong></small></p>
        <p>{{ rsPedido['ped_motivo'] }}</p>
      {% endif %}
      {% if rsPedido['ped_comentario'] != '' %}
        <p><small><strong>Comentario:</strong></small></p>
        <p>{{ rsPedido['ped_comentario'] }}</p>
      {% endif %}
      </div>

      {% if rsPedido['ped_prs_id_supervisor'] != 0 %}
      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Supervisor encargado:</strong></small>
        <div class"mdl-list">
          <div class="mdl-list__item mdl-list__item--three-line">
            <span class="mdl-list__item-primary-content">
              <i class="material-icons mdl-list__item-avatar">person</i>
              <span>{{ rsPersonaEncargado['prs_apellido_paterno'] }} {{ rsPersonaEncargado['prs_apellido_materno'] }} {{ rsPersonaEncargado['prs_nombres'] }}</span>
              <span class="mdl-list__item-text-body">
                {{rsPersonaEncargado['ema_area']}} - {{rsPersonaEncargado['emc_cargo']}}
              </span>
            </span>
          </div>
        </div>      
      </div>
      {% endif %}

      {% if rsPedido['ped_equipo_emergencia'] == 1 %}      
      <div class="mdl-cell mdl-cell--6-col mdl-cell--middle">
        <h5>El pedido contiene equipos de protección o emergencia</h5>
      </div>
      {% endif %}

      <div class="mdl-cell mdl-cell--12-col">
        <small><strong>Comentario:</strong></small>
        <p>{{ rsServicio['ser_comentario']|nl2br }}</p>
      </div>

      <div class="mdl-cell mdl-cell--12-col">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
          <thead>
            <tr>
            <th class="mdl-data-table__cell--non-numeric">Servicio</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Cod. C.Costo</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>C. Costo</th>
            <th class="mdl-data-table__cell--non-numeric" nowrap>Moneda</th>            
            <th class="" nowrap>Importe</th>            
          </thead>
          <tbody>
          {% for itemServicio in rsServicioDetalle %}            
            <tr>
              <td class="mdl-data-table__cell--non-numeric">
                {{ itemServicio['sed_itm_nombre'] }}
                {% if itemServicio['sed_comentario'] != '' %}
                  <br />
                  <small><i>{{ itemServicio['sed_comentario'] }}</i></small>
                {% endif %}

                {% if itemServicio['adicionales'] == 1 %}                  
                  <div class="icon material-icons mdl-button--flat-_ext VS_btnVerDatosAdicionales" data-idserviciodetalle="{{itemServicio['sed_id']}}">archive</div>
                {% endif %}
              </td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemServicio['ecc_codigo'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemServicio['ecc_descripcion'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" nowrap>{{ itemServicio['tim_descripcion'] }}</td>
              <td class="" nowrap>{{ itemServicio['sed_itm_precio'] }}</td>
            </tr>
          {% endfor %}
          </tbody>
        </table>
      </div>

      <div class="mdl-cell mdl-cell--12-col">

        <button type="button" id="VS_btnVolver" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"> <i class="material-icons">undo</i>Volver</button>
      {#  
      	<button type="button" id="VS_btnEditarServicio" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">mode_edit</i> Editar servicio</button>
        <button type="button" id="VS_btnIngresarServicio" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">assignment_turned_in</i> Ingresar</button>
        <button type="button" id="VS_btnEliminarServicio" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">delete</i> Eliminar</button>      
      #}
      </div>
    </div>
  </div>

</div>
<input type="hidden" name="AP_idPedido" id="AP_idPedido" value="{{rsPedido['ped_id']}}" />

<script type="text/javascript">

  var _idServicio = {{ rsServicio['ser_id']}};
  
  var startPage = function(){

    $('#VS_btnVolver').click(function(e){
      e.preventDefault();
      location.href = '/#pedidos/listado-servicios';
    });

    $('#VS_btnEditarServicio').click(function(e){
      e.preventDefault();
      location.href = '/#pedidos/modificar-servicio/' + _idServicio;
    });

    $('#VS_btnEliminarServicio').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-servicios/eliminar-servicio';        
        _dataPost = {idServicio: _idServicio};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la oden de servicio?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
                  location.href = '/#pedidos/listado-servicios';
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });
      
    $('#VP_btnEnAprobacionPedido').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-pedido/en-aprobacion-pedido';
        _dataPost = {idPedido: _idPedido};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
                  location.reload();
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });
      
    $('#VP_btnAprobarPedido').click(function(e){
        e.preventDefault();
        _urlPost = '/pedidos/wsg/procesos-listado-pedido/aprobar-pedido';
        _dataPost = {idPedido: _idPedido};
        MainDialog({
          tipo: 'confirm',
          titulo: 'Precaución!',
          contenido: 'Esta por autorizar el pedido. ¿Desea continuar?',
          idDialog: '#BP_DialogConfirm',
          botones:{
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: _urlPost,
                  data: _dataPost
                })
                .done(function(jsn){
                  location.reload();                     
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
    });

    $('#VP_btnImprimirCargoPedido').click(function (e){
        e.preventDefault();
        var _idPedido = $('#AP_idPedido').val();
        $.ajax({
          method: 'POST',
          url: '/pedidos/ws/impresion-cargo-pedido',
          data: {idPedido: _idPedido}
        })
        .done(function(rsp){
          console.log(rsp.status);
          if(rsp.status == 2)
         {
            if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
            {
              //$('#AP_btnImprimirAtencionPedido').prop('href', '/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
              $('#AP_iptlinkPdf').val('/svc/get-file/file-cargo_pedido-' + rsp.datos['file'] + '//inline');                        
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
    });

    $('.VS_btnVerDatosAdicionales').click(function(e){
      e.preventDefault();
      
      var _idServicioDetalle = $(this).data('idserviciodetalle');

      MainDialog({
        tipo: 'prompt',
        titulo: 'Ver datos adicionales',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido:{
          url: '/pedidos/wsg/procesos-listado-servicios/ver-datos-adicionales/',
          datos: {idServicioDetalle: _idServicioDetalle},
        },
        botones:{
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });
  }
</script>