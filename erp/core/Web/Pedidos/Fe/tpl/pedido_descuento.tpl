<div class="mdl-grid">
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <h4>Listado de descuentos semana: {{rsPeriodoSemanaActual['pds_numero']}} ({{rsPeriodoSemanaActual['pds_fecha_inicio_format']}} - {{rsPeriodoSemanaActual['pds_fecha_fin_format']}})</h4>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
          <select class="mdl-textfield__input" name="PD_iptNroSemana" id="PD_iptNroSemana">              
            {% for itemPeriodo in rsPeridosSemana %}
              <option value="{{ itemPeriodo['pds_id'] }}" {{ itemPeriodo['selected'] }}>{{ itemPeriodo['pds_numero'] }} ({{itemPeriodo['pds_fecha_inicio_format']}} - {{itemPeriodo['pds_fecha_fin_format']}})</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="PD_iptNroSemana">Nro Semana</label>
            <span class="mdl-textfield__error">Seleccione un número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right mdl-cell--middle">
        <button id="PD_btnDescargarExcel" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">file_download</i> Descargar listado</button>
      </div>
      <div class="mdl-cell mdl-cell--12-col">
        
        <table class="mdl-data-table mdl-js-data-table">
          <thead>
            <tr>
              <th class="mdl-data-table__cell--non-numeric">DNI</th>
              <th class="mdl-data-table__cell--non-numeric">Colaborador</th>
              <th class="mdl-data-table__cell--non-numeric">Pedido</th>
              <th class="mdl-data-table__cell--non-numeric">Relizado</th>
              <th class="mdl-data-table__cell--non-numeric">Código</th>
              <th class="mdl-data-table__cell--non-numeric">Artículo</th>
              <th>Cantidad</th>
              <th>Precio</th>
              <th>Cuota</th>
              <th>Dscto</th>
              <th>&nbsp;</th>
            </tr>
          </thead>
          <tbody>
          {% for itemDescuento in rsPersonasDescuentos %}            
            <tr>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['prs_doi_numero'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['prs_apellido_paterno'] }} {% if itemDescuento['prs_apellido_materno'] != '' %}{{ itemDescuento['prs_apellido_materno'] }} {% endif %}{{ itemDescuento['prs_nombres'] }}</td>
              <td class="mdl-data-table__cell--non-numeric" style="white-space: nowrap">{{ itemDescuento['ped_codigo'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['ped_fecha_registro_format'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['art_codigo'] }}</td>
              <td class="mdl-data-table__cell--non-numeric">{{ itemDescuento['art_nombre'] }}</td>
              <td>{{ itemDescuento['pdd_cantidad'] }}</td>
              <td>{{ itemDescuento['ars_precio_venta'] }}</td>
              <td>{{ itemDescuento['pdc_nro_cuota'] }} / {{ itemDescuento['pdc_nro_cuota_total'] }}</td>
              <td>{{ itemDescuento['pdc_monto_dscto'] }}</td>
              <td><button class="mdl-button mdl-js-button mdl-button--icon mdl-button--colored btnReConfigurarDescuentos" data-idpedido="{{ itemDescuento['ped_id'] }}" data-idpedidodetalle="{{ itemDescuento['pdd_id'] }}" data-idpersona="{{itemDescuento['prs_id']}}" title="Configurar descuentos"><i class="material-icons">device_hub</i></button></td>
              {#<td><button class="mdl-button mdl-js-button mdl-button--icon mdl-button--fab mdl-button--mini-fab mdl-button--colored"><i class="material-icons">exposure</i></button></td>#}
            </tr>
          {% endfor %}
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script type="text/javascript">
	var startPage = function(){
    $('#PD_btnDescargarExcel').click(function (e){
      e.preventDefault();
      var _linkDescargaXls = '/pedidos/wsg/procesos-pedido-descuento/descargar-excel-descuentos/' + $('#PD_iptNroSemana').val();

      if(_linkDescargaXls !== undefined || _linkDescargaXls != '')
      {
        newWindow = window.open(_linkDescargaXls, '_blank');

        if (newWindow == null || typeof(newWindow)=='undefined') {  
          MainDialog({
            tipo: 'alert',
            titulo: 'Advertencia!',
            contenido: 'Al parecer su navegador tiene bloqueado las ventanas emergentes.<br/><br/> Pruebe abriendo el siguiente link para la descarga: <a href="'+_linkDescargaXls+'" target="_blank"></a>',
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

    //$(document).on('click', '.btnReConfigurarDescuentos', function(e){
      $('.btnReConfigurarDescuentos').click(function(e){
      e.preventDefault();
      var _idPedido = $(this).data('idpedido');
      var _idPedidoDetalle = $(this).data('idpedidodetalle');
      var _idPersona = $(this).data('idpersona');
      var _idPeriodo = $('#PD_iptNroSemana').val();

      MainDialog({
        tipo: 'prompt',
        titulo: 'Modificar descuentos',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptXlarge',
        contenido: {
          url: '/pedidos/wsg/procesos-pedido-descuento/get-lista-descuentos',
          datos: {idPedido: _idPedido, idPedidoDetalle: _idPedidoDetalle, idPersona: _idPersona, idPeriodo: _idPeriodo},
          /*frmAjx:{
            idFrm: '#MD_frmDescuentosConfigurar',
            success: function (data){              
              if (data.status == 1){
                if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
                {
                  SetErrMDL('OA_iptCantidadEdit', false);
                }
                if(data.error.OA_iptNroCuotaEdit !== undefined && data.error.OA_iptNroCuotaEdit != '')
                {
                  SetErrMDL('OA_iptNroCuotaEdit', false);
                }
                //location.href = '/#pedidos/listado-pedido';
              }
            }
          },*/
          success: function(){
            UpdateMDL();
            $('#MD_frmDescuentosConfigurar').unbind('submit');
            $('#MD_frmDescuentosConfigurar').submit(function(e){
              e.preventDefault();
              $.ajax({
                type: 'POST',
                url: $(this).attr('action'),
                data: $(this).serialize()
              }).done(function(data){
                console.log(data);
                if(data.status == 2)
                {
                  //location.href = '/#pedidos/pedido-descuento';
                  location.reload(); 
                }
              });
            });
          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
            click: function(){              
            },
            visible: false
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptXlargeCancelar',
            texto: 'Cerrar',
            click: function(){              
            }
          }
        }
      });
    });

    $('#PD_iptNroSemana').change(function(){
      location.href = '/#pedidos/pedido-descuento/' + $(this).val();
    });
	}
</script>