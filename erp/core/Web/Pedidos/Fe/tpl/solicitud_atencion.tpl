<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--6-col">
        <h4>Ficha de Pedido N°: {{ rsPedido['ped_codigo'] }} </h4>
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
          <span class="{{ rsPedido['ped_tipo_class'] }}">{{ rsPedido['ped_tipo_format'] }}</span>: <span>{{ rsPedido['ped_estado_format'] }}</span>
        </h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Desde:</strong></small>
        <h5>{{ rsEmpresaOrigen['emp_nombre'] }}</h5>
        {% if rsPedido['ped_equipo_emergencia'] == 1 %}
          <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>            
        {% else %}            
          {% if rsPedido['ped_tipo_asignacion'] == 2 %}
            <h6>{{ rsEmpresaAreaOrigen['ema_area'] }}</h6>
          {% endif %}
        {% endif %}
        
        <br />
        <small><strong>Hecho por:</strong></small>
        <div class"mdl-list">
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
      </div>
      <div class="mdl-cell mdl-cell--6-col">
        <small><strong>Hacia:</strong></small>
        <h5>{{ rsEmpresaDestino['emp_nombre'] }}</h5>
        <h6>{{ rsEmpresaOrganizacionDestino['emo_organizacion'] }}</h6>
        <br />
        <small><strong>Aprobado por:</strong></small>
        <div class"mdl-list">
        {%if rsPedido['ped_estado'] >= 2 %}
        {%for personaSub in rsPersonasSup %}
          <div class"mdl-list">
            <div class="mdl-list__item mdl-list__item--three-line">
              <span class="mdl-list__item-primary-content">
                <i class="material-icons mdl-list__item-avatar">person</i>
                <span>{{ personaSub['prs_nombres'] }} {{ personaSub['prs_apellido_paterno'] }} {{ personaSub['prs_apellido_materno'] }}</span>
                <span class="mdl-list__item-text-body">
                  {{personaSub['ema_area']}} - {{personaSub['emc_cargo']}}
                  <br/>
                  <small><strong>Aprobado el:</strong></small>
                  {{personaSub['aprobacion_fecha_format']}} {{personaSub['aprobacion_hora_format']}}
                </span>
              </span>
            </div>
          </div>  
        {%endfor%}
        {%endif%}
        </div>
      </div>


      <div class="mdl-cell mdl-cell--6-col">
        <p><small><strong>Realizado el:</strong></small></p>
        <p>{{ rsPedido['ped_fecha_registro_format'] }} a las {{ rsPedido['ped_hora_registro_format'] }}</p>      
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

      <form class="mdl-cell mdl-cell--12-col" id="SA_frmSolicitudAtencion" method="POST"> 
        <input type="hidden" name="SA_idPedido" id="SA_idPedido" value="{{rsPedido['ped_id']}}" />
        <input type="hidden" name="SA_iptIdColaborador" id="SA_iptIdColaborador">
        <table class="mdl-data-table mdl-js-data-table" width="100%">
            <thead>
              <tr>
                <th>
                  {%if rsPedido['ped_estado'] == 2 or rsPedido['ped_estado'] == 3 %}
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="SA_iptIdDetalleAll">
                    <input type="checkbox" id="SA_iptIdDetalleAll" class="mdl-checkbox__input" checked>
                  </label>
                  {%endif%}
                </th>
                <th class="mdl-data-table__cell--non-numeric">Código</th>
                <th class="mdl-data-table__cell--non-numeric">Producto</th>
                <th class="mdl-data-table__cell--non-numeric">U.Medida</th>
                <th class="mdl-data-table__cell--non-numeric">C.Costo</th>
                <th>Solicitado</th>
                {#<th class="mdl-data-table__cell--non-numeric">Descontar</th>
                <th>Cuota</th>#}
                <th class="mdl-data-table__cell--non-numeric">Atentido</th>
                <th class="mdl-data-table__cell--non-numeric">Stock</th>            
                <th>&nbsp;</th>
              </tr>
            </thead>
            <tbody>
          {% for itemDetalleAgrupado in rsPedidoDetalleAgrupado %}
              <tr>
                <td class="mdl-data-table__cell--non-numeric" colspan="9">
                  <div class="mdl-list mdl-list--grid-_ext">
                    <div class="mdl-list__item">
                      <span class="mdl-list__item-primary-content">
                        <i class="material-icons mdl-list__item-avatar">person</i>
                        <span>{{ itemDetalleAgrupado['colaborador'] }}</span>
                      </span>
                    </div>
                  </div>
                </td>
              </tr>
            {% for itemDetalle in itemDetalleAgrupado['pedidos'] %}
            {% if itemDetalle['det_format_nuevo'] != '' %}
              {% if itemDetalle['det_es_nuevo'] == 1 %}              
              <tr class="tr-highlight-producto-nuevo-_ext">
              {% else %}
              {% if itemDetalle['det_es_reposicion'] == 1%}                
              <tr class="tr-highlight-producto-reposicion-_ext">
              {% else %}
              <tr>
              {% endif %}
              {% endif %}
                <td class="mdl-data-table__cell--non-numeric">
                  {%if itemDetalle['det_estado'] == 2 or itemDetalle['det_estado'] == 3 %}
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="SA_iptIdDetalle{{itemDetalle['det_id']}}">
                    <input type="checkbox" name="SA_iptIdDetalle[]" id="SA_iptIdDetalle{{itemDetalle['det_id']}}" class="mdl-checkbox__input list-checkbox" value="{{itemDetalle['det_id']}}" {% if itemDetalle['det_format_nuevo']['articulo_disponible'] == 0 %}disabled{%else%}checked{% endif %} >
                  </label>
                  {%endif%}
                </td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_codigo'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_nombre'] }} <br /> <i>{{ itemDetalle['articulo_nombre'] }}</i></td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_format_nuevo']['articulo_medida'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_cc_codigo'] }}</td>
                <td>{{ itemDetalle['det_format_nuevo']['det_cantidad'] }}</td>
                <td>{{ itemDetalle['det_format_nuevo']['det_atendido'] }}</td>
                <td>{{ itemDetalle['det_format_nuevo']['articulo_disponible'] }}</td>
                <td>              
                  {%if itemDetalle['det_estado'] == 2 or itemDetalle['det_estado'] == 3 %}
                  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
                    <input data-atendido="{{ itemDetalle['det_format_nuevo']['det_atendido'] }}" data-predeterminado="{{ itemDetalle['det_format_nuevo']['det_atender'] }}" {% if itemDetalle['det_format_nuevo']['articulo_disponible'] == 0 %}disabled{% endif %} class="mdl-textfield__input" type="text" name="SA_iptCantAtencion[{{ itemDetalle['det_id'] }}]" id="SA_iptCantAtencion{{ itemDetalle['det_id'] }}" value="{{ itemDetalle['det_format_nuevo']['det_atender'] }}">
                    <label class="mdl-textfield__label" for="SA_iptCantAtencion{{ itemDetalle['det_id'] }}">Atender</label>
                  </div>
                  {%else%}
                    {%if itemDetalle['det_estado'] == 4 %}
                      Atendido
                    {%endif%}
                    {%if itemDetalle['det_estado'] == 0 or itemDetalle['det_estado'] == 1 %}
                      Falta aprobación
                    {%endif%}
                  {%endif%}
                </td>
              </tr>
            {% else %}
              {% if itemDetalle['det_es_nuevo'] == 1 %}              
              <tr class="tr-highlight-producto-nuevo-_ext">
              {% else %}
              {% if itemDetalle['det_es_reposicion'] == 1%}                
              <tr class="tr-highlight-producto-reposicion-_ext">
              {% else %}
              <tr>
              {% endif %}
              {% endif %}
                <td class="mdl-data-table__cell--non-numeric">
                {%if itemDetalle['det_estado'] == 2 or itemDetalle['det_estado'] == 3 %}
                  {% if itemDetalle['det_es_reposicion'] == 1 %}
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="SA_iptIdDetalle{{itemDetalle['det_id']}}">
                    <input type="checkbox" name="SA_iptIdDetalle[]" id="SA_iptIdDetalle{{itemDetalle['det_id']}}" class="mdl-checkbox__input list-checkbox" value="{{itemDetalle['det_id']}}" checked>
                  </label>
                  {% else %}
                  <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="SA_iptIdDetalle{{itemDetalle['det_id']}}">
                    <input type="checkbox" name="SA_iptIdDetalle[]" id="SA_iptIdDetalle{{itemDetalle['det_id']}}" class="mdl-checkbox__input list-checkbox" value="{{itemDetalle['det_id']}}" {% if itemDetalle['articulo_disponible'] == 0 %}disabled{%else%}checked{% endif %} >
                  </label>
                  {% endif %}
                {%endif%}
                </td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_codigo'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_nombre'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['articulo_medida'] }}</td>
                <td class="mdl-data-table__cell--non-numeric">{{ itemDetalle['det_cc_codigo'] }}</td>
                <td>{{ itemDetalle['det_cantidad'] }}</td>
                <td>{{ itemDetalle['det_atendido'] }}</td>
                <td>{{ itemDetalle['articulo_disponible'] }}</td>
                <td>              
                {%if itemDetalle['det_estado'] == 2 or itemDetalle['det_estado'] == 3 %}
                  {% if itemDetalle['det_es_reposicion'] == 1 %}
                  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
                    <input data-atendido="{{ itemDetalle['det_atendido'] }}" data-predeterminado="{{ itemDetalle['det_atender'] }}" {% if itemDetalle['articulo_disponible'] == 0 %}disabled{% endif %} class="mdl-textfield__input" type="text" name="SA_iptCantAtencion[{{ itemDetalle['det_id'] }}]" id="SA_iptCantAtencion{{ itemDetalle['det_id'] }}" value="{{ itemDetalle['det_atender'] }}">
                    <label class="mdl-textfield__label" for="SA_iptCantAtencion{{ itemDetalle['det_id'] }}">Atender</label>
                  </div>
                  {% else %}
                  <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label" style="width:80px;">
                    <input data-atendido="{{ itemDetalle['det_atendido'] }}" data-predeterminado="{{ itemDetalle['det_atender'] }}" {% if itemDetalle['articulo_disponible'] == 0 %}disabled{% endif %} class="mdl-textfield__input" type="text" name="SA_iptCantAtencion[{{ itemDetalle['det_id'] }}]" id="SA_iptCantAtencion{{ itemDetalle['det_id'] }}" value="{{ itemDetalle['det_atender'] }}">
                    <label class="mdl-textfield__label" for="SA_iptCantAtencion{{ itemDetalle['det_id'] }}">Atender</label>
                  </div>
                  {% endif %}
                {%else%}
                  {%if itemDetalle['det_estado'] == 4 %}
                    Atendido
                  {%endif%}
                  {%if itemDetalle['det_estado'] == 0 or itemDetalle['det_estado'] == 1 %}
                    Falta aprobación
                  {%endif%}
                {%endif%}
                </td>
              </tr>
            {% endif %}
            {% endfor %}
          {% endfor %}
            </tbody>
        </table>
      </form>

      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectColaborador"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaColaborador"><i class="material-icons">settings</i></button>
          </span>
        </div>        
        <p class="mdl-color-error-_ext" id="OA_msgIdColaborador"></p>      
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right mdl-cell--middle">
      {%if rsPedido['ped_estado'] == 2 or rsPedido['ped_estado'] == 3 %}        
        <button id="SA_btnGenerarSolicitud" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">library_books</i> Generar solicitud</button>
        {% if rsPedido['ped_estado'] == 3 %}
        <!--<button id="SA_btnReImprimirSolicitudAtencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Re - Imprimir</button>     -->
        <button id="SA_btnImprimirSolicitudAtencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" disabled><i class="material-icons">print</i> Imprimir</button> 
        {% else %}
        <button id="SA_btnImprimirSolicitudAtencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored" disabled><i class="material-icons">print</i> Imprimir</button> 
        {% endif %}
        <input type="hidden" name="SA_iptIdPedidoSolicitud" id="SA_iptIdPedidoSolicitud" value="">
        <input type="hidden" name="SA_iptlinkPdf" id="SA_iptlinkPdf" value="">        
      {%endif%}
      {%if rsPedido['ped_estado'] == 4 %}
        <button id="SA_btnReImprimirSolicitudAtencion" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Re - Imprimir</button>     
        <input type="hidden" name="SA_iptIdPedidoSolicitud" id="SA_iptIdPedidoSolicitud" value="">
        <input type="hidden" name="SA_iptlinkPdf" id="AP_iptlinkPdf" value="">
      {%endif%}
      </div>

    </div>
  </div>

</div>
<input type="hidden" name="AP_idPedido" id="AP_idPedido" value="{{rsPedido['ped_id']}}" />
<script type="text/javascript">
  var _idPedido = {{ rsPedido['ped_id']}};
	var startPage = function(){

    $('#SA_iptIdDetalleAll').change(function(){
      var idParent = $(this).val();

      if($(this).is(':checked'))
      {
        var listChild = $('.list-checkbox');
        listChild.each(function(index){
          if(!$(this).is(':disabled'))
          {
            SetValMDL('#'+$(this).attr('id'),'', false);
            SetValMDL('#SA_iptCantAtencion'+$(this).val(), $('#SA_iptCantAtencion'+$(this).val()).data('predeterminado'), false);
            ClsDsblMDL('#SA_iptCantAtencion'+$(this).val());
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
            SetDsblMDL('#SA_iptCantAtencion'+$(this).val());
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
          SetValMDL('#SA_iptCantAtencion'+$(this).val(), $('#SA_iptCantAtencion'+$(this).val()).data('predeterminado'), false);
          ClsDsblMDL('#SA_iptCantAtencion'+$(this).val());
        }
      }
      else
      {
        if(!$(this).is(':disabled'))
        {
          RtrMDL('#'+$(this).attr('id'));
          SetDsblMDL('#SA_iptCantAtencion'+$(this).val());
        }
      }
    });

    $('#OA_btnConfigListaColaborador').click(function(e){
      e.preventDefault();
      MainDialog({
        tipo: 'prompt',
        titulo: 'Configuración de listado Colaborador',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/pedidos/ws/configuracion-busqueda-colaborador',
          datos: {tipo: 'SA_COLABORADOR', origen: 'SA_'},
          success: function(){
            UpdateMDL();
              
            $("#LC_iptFiltroTipoTrabajador").kendoMultiSelect({
              dataBound: function(e) {
                SetKNDtoMDL('#LC_iptFiltroTipoTrabajador', 'multiselect');
              }
            }).data("kendoMultiSelect");
          },
          frmAjx: {
            idFrm: '#LC_frmConfiguracionListadoColaborador',
             success: function (data){

            }
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            texto: 'Asignar',
            visible: true
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar',
            texto: 'Cerrar'
          }
        }
      });
    });

    $('#OA_btnDalogSelectColaborador').click(function(e){
      e.preventDefault();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Seleccione al colaborador',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/pedidos/ws/lista-colaboradores/',
          datos: {tipo: 'SA_COLABORADOR', origen: 'SA_'},
          success: function(){
            var options = {
              valueNames: [ 'nombre', 'dni' ]
            };

            var hackerList = new List('OA_dialogContentSelectColaborador', options);

            UpdateMDL();
              
            $('#OA_iptBuscarColaborador').focus();

            $('.OA_btnSelectColaborador').click(function(e){
              e.preventDefault();
              var _nombres = $(this).data('nombres');
              var _dni = $(this).data('dni');
              var _area = $(this).data('area');
              var _cargo = $(this).data('cargo');
              var _id = $(this).data('id');

              $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
              AJS.dialog2("#BP_DialogPromptMedium").hide();
              $('#SA_iptIdColaborador').val(_id);
              ClsErrMDL('#SA_iptIdColaborador', false);              
            });
          }
        },
        botones: {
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

    $('#SA_btnGenerarSolicitud').click(function (e){
      e.preventDefault();

      MainDialog({
        tipo: 'confirm',
        titulo: '¡Atento con la acción!',
        contenido: 'Estas por procesar una solicitud de "artículos / insumos / productos". <br /> ¿Desea procesar la acción?',
        idDialog: '#BP_DialogConfirm',
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogConfirmar',
            click: function(){
              $.ajax({
                method: 'POST',
                url: '/pedidos/wsg/procesos-listado-pedido/generar-solicitud',
                  data: $('#SA_frmSolicitudAtencion').serializeArray(),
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
                    $('#SA_btnImprimirSolicitudAtencion').prop('href', '/svc/get-file/file-solicitud_atencion-' + rsp.datos['file'] + '//inline');
                    $('#SA_iptlinkPdf').val('/svc/get-file/file-solicitud_atencion-' + rsp.datos['file'] + '//inline');
                    $('#SA_btnGenerarSolicitud').prop('disabled', true);
                    $('#SA_btnImprimirSolicitudAtencion').prop('disabled', false);
                    $('#SA_iptIdPedidoSolicitud').val(rsp.datos);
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

    $('#SA_btnImprimirSolicitudAtencion').click(function (e){
      e.preventDefault();
      var _idPedidoAtencion = $('#SA_iptIdPedidoSolicitud').val();
      var _linkDescargaPdf = $('#SA_iptlinkPdf').val();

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
    });

    $('#SA_btnReImprimirSolicitudAtencion').click(function (e){
      e.preventDefault();
      var _idPedido = $('#AP_idPedido').val();
      $.ajax({
        method: 'POST',
        url: '/pedidos/wsg/procesos-listado-pedido/re-impresion-documento-solicitud-atencion',
        data: {idPedido: _idPedido}
      })
      .done(function(rsp){
        console.log(rsp.status);
        if(rsp.status == 2)
        {
          if(rsp.datos['file'] !== undefined && rsp.datos['file'] != '')
          {
            //$('#AP_btnImprimirAtencionPedido').prop('href', '/svc/get-file/file-orden_atencion-' + rsp.datos['file'] + '//inline');
            $('#SA_iptlinkPdf').val('/svc/get-file/file-solicitud_atencion-' + rsp.datos['file'] + '//inline');                        
            $('#SA_iptIdPedidoSolicitud').val(rsp.datos);

            var _linkDescargaPdf = $('#SA_iptlinkPdf').val();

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
  }
  </script>