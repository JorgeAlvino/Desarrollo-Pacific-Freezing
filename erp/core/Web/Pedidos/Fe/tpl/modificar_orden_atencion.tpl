<form class="mdl-grid" name="frm" id="MO_frmModificarOrdenAtencion" action="/pedidos/wsg/procesos-modificar-orden-atencion/actualizar-pedido" method="post">    
  <input type="hidden" name="OA_iptIdPedido" value="{{ rsPedido['ped_id'] }}" id="OA_iptIdPedido">
  <input type="hidden" name="OA_iptIdEmpresaOrigen" value="{{rsPedido['ped_emp_id_origen']}}" id="OA_iptIdEmpresaOrigen">
  <input type="hidden" name="OA_iptIdAreaOrigen" value="{{rsPedido['ped_ema_id_origen']}}" id="OA_iptIdAreaOrigen">
  <input type="hidden" name="OA_iptProteccionEmergencia" value="{{rsPedido['ped_equipo_emergencia']}}" id="OA_iptProteccionEmergencia">
  <input type="hidden" name="OA_iptTipoAsignacion" value="{{rsPedido['ped_tipo_asignacion']}}" id="OA_iptTipoAsignacion">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Modificando orden de atención N° {{ rsPedido['ped_codigo'] }}</h4>
  </div>
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-1">
              <input type="radio" id="OA_iptProteccionEmergencia-1" class="mdl-radio__button" name="" value="" {% if rsPedido['ped_equipo_emergencia'] == 1 %}checked{% endif %} disabled>
              <span class="mdl-radio__label">Si</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-2">
              <input type="radio" id="OA_iptProteccionEmergencia-2" class="mdl-radio__button" name="" value="" {% if rsPedido['ped_equipo_emergencia'] == 2 %}checked{% endif %} disabled>
              <span class="mdl-radio__label">No</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptProteccionEmergencia">Equipo de protección o emergencia:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-1">
              <input type="radio" id="OA_iptTipoAsignacion-1" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="" {% if rsPedido['ped_tipo_asignacion'] == 1 %}checked{% endif %} disabled>
              <span class="mdl-radio__label">Colaborador(es)</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-2">
              <input type="radio" id="OA_iptTipoAsignacion-2" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="" {% if rsPedido['ped_tipo_asignacion'] == 2 %}checked{% endif %} disabled>
              <span class="mdl-radio__label">Área</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoAsignacion">Tipo de asignación:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>
        </div>
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-1">
              <input type="radio" id="OA_iptTipoPedido-1" class="mdl-radio__button" name="OA_iptTipoPedido" value="1" {% if rsPedido['ped_tipo'] == 1 %}checked{% endif %}>
              <span class="mdl-radio__label">Normal</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-2">
              <input type="radio" id="OA_iptTipoPedido-2" class="mdl-radio__button" name="OA_iptTipoPedido" value="2" {% if rsPedido['ped_tipo'] == 2 %}checked{% endif %}>
              <span class="mdl-radio__label">Urgencia</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-3">
              <input type="radio" id="OA_iptTipoPedido-3" class="mdl-radio__button" name="OA_iptTipoPedido" value="3" {% if rsPedido['ped_tipo'] == 3 %}checked{% endif %}>
              <span class="mdl-radio__label">Emergencia</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoPedido">Tipo de atención:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>

          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OA_iptComentarioPedido" id="OA_iptComentarioPedido" >{{ rsPedido['ped_comentario'] }}</textarea>
            <label class="mdl-textfield__label" for="OA_iptComentarioPedido">Comentario</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
      </div>
    </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    {% if rsPedido['ped_equipo_emergencia'] == 1 %}
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentSupervisor">        
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoSupervisor">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>{{ rsSupervisor['prs_nombres'] }} {{ rsSupervisor['prs_apellido_paterno'] }} {{ rsSupervisor['prs_apellido_materno'] }} <small>DNI: {{ rsSupervisor['prs_doi_numero'] }}</small></span>
            <span class="mdl-list__item-sub-title">{{ rsSupervisor['ema_area'] }} / {{ rsSupervisor['emc_cargo'] }}</span>
          </span>
          {# <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectSupervisor"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaSupervisor"><i class="material-icons">settings</i></button>
          </span> #}
        </div>
        <input type="hidden" name="OA_iptIdSupervisor" id="OA_iptIdSupervisor" value="{{ rsSupervisor['prs_id'] }}">
        <p class="mdl-color-error-_ext" id="OA_msgIdSupervisor"></p>
        <hr />
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoSupervisorColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectTrabajor"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaTrabajador"><i class="material-icons">settings</i></button> 
          </span>
        </div>
        <input type="hidden" name="OA_iptIdSupervisorColaborador" id="OA_iptIdSupervisorColaborador">
        <p class="mdl-color-error-_ext" id="OA_msgIdSupervisorColaborador"></p>
      </div>
    {% else %}
      {% if rsPedido['ped_tipo_asignacion'] == 1 %}
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentColaborador">
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>----------  ----------</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectColaborador" href="#"><i class="material-icons">search</i></button>
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnConfigListaColaborador"><i class="material-icons">settings</i></button>
          </span>
        </div>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" type="hidden" name="OA_iptIdColaborador" id="OA_iptIdColaborador">          
          <span class="mdl-textfield__error">Seleccione Colaborador</span>
        </div>
      </div>
      {% else %}
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentArea">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">          
          <input class="mdl-textfield__input" name="OA_iptEmpresa" id="OA_iptEmpresa" type="text" value="{{ rsEmpresaOrigen['emp_nombre'] }}" readonly disabled>
          <label class="mdl-textfield__label" for="OA_iptEmpresa">Empresa:</label>  
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">          
          <input class="mdl-textfield__input" name="OA_iptEmpresaOrganizacion" id="OA_iptEmpresaOrganizacion" type="text" value="{{ rsEmpresaAreaOrigen['ema_area'] }}" readonly disabled>
          <label class="mdl-textfield__label" for="OA_iptEmpresaOrganizacion">Área:</label>
          <span class="mdl-textfield__error">Seleccione una área</span>
        </div>
      </div>
      {% endif %}
    {% endif %}

      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptPeriodoSemana" id="OA_iptPeriodoSemana">
            <option value="0">Seleccione una semana...</option>
          {% for itemPeriodoSemana in rsPeriodoSemanaRestantes %}
            <option value="{{ itemPeriodoSemana['pds_id'] }}" {% if itemPeriodoSemana['selected'] == 1 %}selected{% endif %}>Semana N°: {{ itemPeriodoSemana['pds_numero'] }} (De {{ itemPeriodoSemana['pds_fecha_inicio_format'] }} a {{ itemPeriodoSemana['pds_fecha_fin_format'] }})</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="OA_iptPeriodoSemana">Semana de entrega del pedido</label>
          <span class="mdl-textfield__error">Seleccione una semana</span>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp mdl-grid">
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
        </div>
        <div class="mdl-cell mdl-cell--6-col">
          <small><strong>Hacia:</strong></small>
          <h5>{{ rsEmpresaDestino['emp_nombre'] }}</h5>
          <h6>{{ rsEmpresaOrganizacionDestino['emo_organizacion'] }}</h6>
        </div>
        
        <div class="mdl-cell mdl-cell--8-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptNombreProducto" id="OA_iptNombreProducto" type="text">
            <label class="mdl-textfield__label" for="OA_iptNombreProducto">Artículo / Insumo / Producto</label>
            <span class="mdl-textfield__error">Seleccione el Articulo / Insumo / Producto</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCentroCosto" id="OA_iptCentroCosto" type="text">
            <label class="mdl-textfield__label" for="OA_iptCentroCosto">Centro de costo</label>
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptUnidadMedida" id="OA_iptUnidadMedida" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptUnidadMedida">Unidad Medida</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCosto" id="OA_iptCosto" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptCosto">Precio</label>
            <span class="mdl-textfield__error">Falta precio Venta</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptDisponible" id="OA_iptDisponible" type="text" readonly="readonly">
            <label class="mdl-textfield__label" for="OA_iptDisponible">Disponible</label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OA_iptCantidad" id="OA_iptCantidad" type="text">
            <label class="mdl-textfield__label" for="OA_iptCantidad">Cantidad</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" for="OA_iptDescontar">
              <input type="checkbox" id="OA_iptDescontar" name="OA_iptDescontar" class="mdl-checkbox__input" value="1" {% if rsPedido['ped_tipo_asignacion'] == 2 %} disabled {% endif %}>
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="OA_iptNroCuota" id="OA_iptNroCuota" {% if rsPedido['ped_tipo_asignacion'] == 2 %} disabled {% endif %}>              
              <option value="1">1</option>
              <option value="2">2</option>
              <option value="3">3</option>
              <option value="4">4</option>
              <option value="5">5</option>
              <option value="6">6</option>
              <option value="7">7</option>
              <option value="8">8</option>
              <option value="9">9</option>
              <option value="10">10</option>
            </select>
            <label class="mdl-textfield__label" for="OA_iptNroCuota">Nro Cuota</label>
            <span class="mdl-textfield__error">Ingrese la cantidad</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--8-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OA_iptComentario" id="OA_iptComentario" ></textarea>
            <label class="mdl-textfield__label" for="OA_iptComentario">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="OA_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Articulo</button>
          <input type="hidden" name="OA_iptIdProducto" id="OA_iptIdProducto" value="" />
          <input type="hidden" name="OA_iptIdCentroCosto" id="OA_iptIdCentroCosto" value="" />
        </div>

			<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div id="gridDetallePedido"></div>
			<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div class="mdl-cell mdl-cell--6-col">
        <button id="MO_btnHechoX" type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">done_all</i> Hecho</button>
      </div>
      
    </div>
  </form>


  <script type="text/javascript" charset="utf-8">

    var _valSelectedTipoPedido = {{ rsPedido['ped_tipo'] }};

    var dataSourceDetallePedido = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-modificar-orden-atencion/listado-detalle-pedido/",
          dataType: "jsonp",
          type:'post',
          data: {idPedido: {{ rsPedido['ped_id']}} }
        }
      },
      pageSize: 500,
      group: {
        field: "colaborador",
        aggregates: [{
          field: "colaborador",
          aggregate: "count"
        }]
      },
      schema: {
        data: 'data'
      }
    });

    var grid = $("#gridDetallePedido").kendoGrid({
      dataSource: dataSourceDetallePedido,
      height: 550,
      sortable: true,
      pageable: {
        refresh: true,
        buttonCount: 5
      },
      columns: [
        { field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
        { field: "codigo", title: 'Código'},
        { field: "nombre", title: 'Producto', width: "380px"},
        { field: "cc_codigo", title: 'C. Costo'},
        { field: "cantidad", title: 'Cantidad'},
        { field: "medida", title: 'U. Med.'},
        { field: "descuento", title: 'Descontar'},
        { field: "nro_cuota", title: 'Nro Cuota'},
        { field: "subtotal", title: 'Sub Total', hidden:true},
        //{ field: "colaborador", title: 'Colaborador', groupHeaderTemplate: '<span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value # <br/></span></span>', hidden:true} 
        { field: "colaborador", title: 'Colaborador', groupHeaderTemplate: '<div class="mdl-list mdl-list--grid-_ext"><div class="mdl-list__item"><span class="mdl-list__item-primary-content"><i class="material-icons mdl-list__item-avatar">person</i><span>#= value #</span></span></div></div>', hidden:true} 
      ],
      dataBound: function () {
        UpdateMDL();
        $('.MO_lnkModificarItem').click(function(e){
          e.preventDefault();

          var idEmpresaDestino = $(this).data('idempresa');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Modificar item pedido',
            tipoContenido: 'ajax',
            idDialog:'#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-listado-pedido/modificar-item-pedido',
              datos: {idPedidoDetalle: $(this).data('iddetalle')},
              frmAjx: {
                idFrm: '#LP_frmModificarItemPedido',
                success: function (data){
                  if(data.status == 1)
                  {
                    if(data.error.LP_iptNombreProductoEdit !== undefined && data.error.LP_iptNombreProductoEdit != '')
                    {
                      SetErrMDL('#LP_iptNombreProductoEdit',false);
                    }
                    if(data.error.LP_iptCantidadEdit !== undefined && data.error.LP_iptCantidadEdit != '')
                    {
                      SetErrMDL('#LP_iptCantidadEdit',false);
                    }
                    if(data.error.LP_iptNroCuotaEdit !== undefined && data.error.LP_iptNroCuotaEdit != '')
                    {
                      SetErrMDL('#LP_iptNroCuotaEdit',false);
                    }
                  }
                }
              },
              success: function(){
                UpdateMDL();

                // centro de costos
                var dataSourceByCentroCostoEdit = new kendo.data.DataSource({
                  serverFiltering: true,
                  transport: {
                    read: {
                      url: "/pedidos/ws/lista-centro-costos/",
                      dataType: "jsonp"
                    },
                    parameterMap: function (op) {            
                      return {valor: op.filter.filters[0].value, empresa: idEmpresaDestino };
                    }
                  }
                });

                var _WGT_OA_iptCentroCostoEdit = $("#LP_iptCentroCostoEdit").kendoAutoComplete({
                  dataSource: dataSourceByCentroCostoEdit,
                  minLength: 4,
                  dataTextField: "codigo_nombre",
                  headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                          '<span>Código</span>' +
                                          '<span>Centro costo</span>' +
                                      '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
                  template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                            '<span class="k-state-default"><p>#: data.nombre #</p></span>',
                  select: function(e){
                    var itemSelected = this.dataItem(e.item.index());          
                    $('#LP_iptIdCentroCostoEdit').val(itemSelected['id']);          
                  },
                  dataBound: function() {
                    var noItems = this.list.find(".noDataMessage");

                    if (!this.dataSource.view()[0]) {
                      noItems.show();
                      this.popup.open();
                    } else {
                      noItems.hide();
                    }
                  },
                  open: function(e) {
                    $('#LP_iptIdCentroCostoEdit').val('');
                  },
                  close: function(e) {
                    var widget = e.sender;

                    if (!widget.shouldClose && !this.dataSource.view()[0]) {
                      e.preventDefault();
                    }
                  }
                }).data("kendoAutoComplete");
                
                _WGT_OA_iptCentroCostoEdit.element.on("blur", function() {
                  _WGT_OA_iptCentroCostoEdit.shouldClose = true;
                  _WGT_OA_iptCentroCostoEdit.close();
                  _WGT_OA_iptCentroCostoEdit.shouldClose = false;
                });
              }
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                visible: true,
                texto: 'Actualizar',
                click: function(data){
                  //console.log(data);
                  if(data.status == 2)
                  {
                    dataSourceDetallePedido.read();
                  }
                }
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar',
                click: function(){
                  //mainDataSourceListadoPedido.read();
                }
              }
            }
          });
        });

        $('.MO_lnkEliminarItem').click(function (e){
          e.preventDefault();
          _urlPost = $(this).attr('href');
          _idPedidoDetalle = $(this).data('iddetalle');
          _dataPost = {idPedidoDetalle: _idPedidoDetalle};
          MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: '¿Desea eliminar el item de este pedido?.',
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
                    dataSourceDetallePedido.read();                      
                  });
                }
              },
              cancelar: {
                idCancelar: '#BP_btnDialogCancelar'
              }
            }
          });
        });

        $('.MO_lnkModificarAdicionalesItem').click(function(e){
          e.preventDefault();

          var _idDetalle = $(this).data('iddetalle');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Adjuntar datos adicionales',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptXlarge',
            contenido:{
              url: '/pedidos/wsg/procesos-modificar-orden-atencion/datos-adicionales/',
              datos: {idDetalle: _idDetalle},
              frmAjx:{
                idFrm: '#MO_frmDatosAdicionales',
                success: function (data){
                  if(data.status == 1)
                  {
                  }
                }
              },
              success: function(){
                UpdateMDL();

                $("#MO_iptImagen").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-modificar-orden-atencion/cargar-imagen/" + _idDetalle,
                    removeUrl: "/pedidos/wsg/procesos-modificar-orden-atencion/eliminar-imagen/" + _idDetalle,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione imagenes"
                  },
                  select: function(e){
                    $.each(e.files, function(index,value){
                      if(value.extension != '.png' && value.extension != '.jpg')
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Advertencia!',
                          contenido: 'Solo se pueden adjuntar imagenes con extensión .png y .jpg',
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
                    $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-modificar-orden-atencion/recargar-lista-imagenes', {idDetalle: _idDetalle}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#MO_frmDatosAdicionales #MO_cntImagenes .k-upload-files').remove();
                      }
                    });
                  }
                });

                $(document).on('click', '.MO_btnBorrarImagen', function(e){
                  e.preventDefault();
                  var _idDatoAdicional = $(this).data('iddatoadicional');
                  /*var _idColaborador = $(this).data('idcolaborador');
                  var _nombreImagen = $(this).data('nombreimagen');*/
                  MainDialog({
                    tipo: 'confirm',
                    titulo: '¡Confirmar!',
                    contenido: 'Esta por eliminar la imagen: .¿Desea procesar la acción?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                      aceptar: {
                        idAceptar: '#BP_btnDialogConfirmar',
                        click: function(){
                          $.ajax({
                            method: 'POST',
                            url: '/pedidos/wsg/procesos-modificar-orden-atencion/eliminar-imagen',
                            data: {idDatoAdicional: _idDatoAdicional}
                          })
                          .done(function(jsn){
                            $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-modificar-orden-atencion/recargar-lista-imagenes', {idDetalle: _idDetalle});                  
                          });
                        }
                      },
                      cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                      }
                    }
                  });
                });

                $("#MO_iptArchivo").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-modificar-orden-atencion/cargar-archivo/" + _idDetalle,
                    removeUrl: "/pedidos/wsg/procesos-modificar-orden-atencion/eliminar-archivo/" + _idDetalle,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione archivos"
                  },
                  select: function(e){
                    console.log(e);
                    $.each(e.files, function(index,value){
                      console.log(value.extension);
                      if(value.extension != '.pdf' && value.extension != '.doc' && value.extension != '.docx' && value.extension != '.xls' && value.extension != '.xlsx')
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Advertencia!',
                          contenido: 'Solo se pueden adjuntar archivos con extensión .pdf, .doc y xls',
                          idDialog: '#BP_DialogAlert',
                          botones: {
                            aceptar: {
                              idAceptar: '#BP_btnDialogAceptar'
                            }
                          }
                        });
                        e.preventDefault();
                        return false;
                      }
                    });
                  },
                  success: function (e){
                    $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-modificar-orden-atencion/recargar-lista-archivos', {idDetalle: _idDetalle}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#MO_frmDatosAdicionales #MO_cntArchivos .k-upload-files').remove();
                      }
                    });
                  }
                });
                
                $(document).on('click', '.MO_btnBorrarArchivo', function(e){
                  e.preventDefault();
                  var _nombreArchivo = $(this).data('nombrearchivo');
                  var _idDatoAdicional = $(this).data('iddatoadicional');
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
                            url: '/pedidos/wsg/procesos-modificar-orden-atencion/eliminar-archivo',
                            data: {idDatoAdicional: _idDatoAdicional}
                          })
                          .done(function(jsn){
                            $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-modificar-orden-atencion/recargar-lista-archivos', {idDetalle: _idDetalle});                  
                          });
                        }
                      },
                      cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                      }
                    }
                  });
                });
              }
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                visible: true
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptXlargeCancelar'
              }
            }
          });
        });
      }
    }).data("kendoGrid");

    var startPage = function() {
      
      //dataSourceDetallePedido.read();

      var dataSourceByCodigo = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-productos-codigo/",
            dataType: "jsonp"
          },
          parameterMap: function (op) {
            //console.log(op);
            return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value, empresa: {{ rsEmpresaDestino['emp_id'] }}, organizacion: {{ rsEmpresaOrganizacionDestino['emo_id'] }} };
          }
        }
      });
      
      var dataSourceByNombre = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-productos-codigo/",
            dataType: "jsonp"
          },
          parameterMap: function (op) {
            console.log(op);
            return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value, empresa: {{ rsEmpresaDestino['emp_id'] }}, organizacion: {{ rsEmpresaOrganizacionDestino['emo_id'] }}  };
          }
        }
      });

      var _WGT_OA_iptNombreProducto = $("#OA_iptNombreProducto").kendoAutoComplete({
        dataSource: dataSourceByNombre,
        minLength: 4,
        dataTextField: "codigo_nombre",
        headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>Artículo</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el artículo</div>',
        template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',
        select: function(e){
          var itemSelected = this.dataItem(e.item.index());          
          SetValMDL('#OA_iptCodigoProducto', itemSelected['codigo'], true);
          SetValMDL('#OA_iptCosto', itemSelected['precio']);
          SetValMDL('#OA_iptUnidadMedida', itemSelected['medida']);
          SetValMDL('#OA_iptDisponible', itemSelected['disponible']);
          $('#OA_iptIdProducto').val(itemSelected['id']);
          ClsErrMDL('#OA_iptCodigoProducto', true);
        },
        dataBound: function() {
          var noItems = this.list.find(".noDataMessage");

          if (!this.dataSource.view()[0]) {
            noItems.show();
            this.popup.open();
          } else {
            noItems.hide();
          }
        },
        open: function(e) {
        	RtrMDL('#OA_iptCantidad', false);
          RtrMDL('#OA_iptUnidadMedida', false);
          RtrMDL('#OA_iptCosto', false);
          RtrMDL('#OA_iptDisponible', false);
          RtrMDL('#OA_iptCodigoProducto', true);
          RtrMDL('#OA_iptDescontar', false);
          RtrMDL('#OA_iptNroCuota', false);
          RtrMDL('#OA_iptComentario', false);
          $('#OA_iptIdProducto').val('');
        },
        close: function(e) {
          var widget = e.sender;

        	if (!widget.shouldClose && !this.dataSource.view()[0]) {
            e.preventDefault();
          }
        }
      }).data("kendoAutoComplete");
      
      _WGT_OA_iptNombreProducto.element.on("blur", function() {
        _WGT_OA_iptNombreProducto.shouldClose = true;
	      _WGT_OA_iptNombreProducto.close();
        _WGT_OA_iptNombreProducto.shouldClose = false;
      });

      // centro de costos
      var dataSourceByCentroCosto = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-centro-costos/",
            dataType: "jsonp"
          },
          parameterMap: function (op) {            
            return {valor: op.filter.filters[0].value, empresa: {{ rsEmpresaDestino['emp_id'] }} };
          }
        }
      });

      var _WGT_OA_iptCentroCosto = $("#OA_iptCentroCosto").kendoAutoComplete({
        dataSource: dataSourceByCentroCosto,
        minLength: 4,
        dataTextField: "codigo_nombre",
        headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Código</span>' +
                                '<span>Centro costo</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
        template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',
        select: function(e){
          var itemSelected = this.dataItem(e.item.index());          
          $('#OA_iptIdCentroCosto').val(itemSelected['id']);          
        },
        dataBound: function() {
          var noItems = this.list.find(".noDataMessage");

          if (!this.dataSource.view()[0]) {
            noItems.show();
            this.popup.open();
          } else {
            noItems.hide();
          }
        },
        open: function(e) {
          //
        },
        close: function(e) {
          var widget = e.sender;

          if (!widget.shouldClose && !this.dataSource.view()[0]) {
            e.preventDefault();
          }
        }
      }).data("kendoAutoComplete");
      
      _WGT_OA_iptCentroCosto.element.on("blur", function() {
        _WGT_OA_iptCentroCosto.shouldClose = true;
        _WGT_OA_iptCentroCosto.close();
        _WGT_OA_iptCentroCosto.shouldClose = false;
      });

      $('#OA_btnConfigListaColaborador').click(function(e){
        e.preventDefault();
        openDialogConfiguracionListadoColaborador('COLABORADOR');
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
            datos: {idEmpresa: {{rsPedido['ped_emp_id_origen']}}, tipo: 'COLABORADOR'},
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
                $('#OA_iptIdColaborador').val(_id);
                ClsErrMDL('#OA_iptIdColaborador', false);              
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
      
      $('#OA_btnConfigListaTrabajador').click(function(e){
        e.preventDefault();
        openDialogConfiguracionListadoColaborador('SUPERVISOR_COLABORADOR');
      });

      $('#OA_btnDalogSelectTrabajor').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al colaborador',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
            datos: {idEmpresa: {{rsPedido['ped_emp_id_origen']}}, tipo: 'SUPERVISOR_COLABORADOR'},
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

                $('#OA_infoSupervisorColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
                AJS.dialog2("#BP_DialogPromptMedium").hide();
                $('#OA_iptIdSupervisorColaborador').val(_id);
                $('#OA_msgIdSupervisorColaborador').html('');              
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

      $('input[name="OA_iptTipoAsignacion"]').click(function(e){
        if ($(this).is(':checked'))
        {
          if($(this).val() == 1)
          {
            $('#OA_contentArea').fadeOut().promise().done(function(){$('#OA_contentColaborador').fadeIn();});
            //$('#OA_contentColaborador').fadeIn();
            ClsDsblMDL('#OA_iptDescontar', false);
            ClsDsblMDL('#OA_iptNroCuota', false);
          }
          if($(this).val() == 2)
          {
            $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>----------  ----------</span><span class="mdl-list__item-sub-title">-----</span>');
            $('#OA_contentColaborador').fadeOut().promise().done(function(){$('#OA_contentArea').fadeIn();});
            //$('#OA_contentColaborador').fadeOut();            
            RtrMDL('#OA_iptIdColaborador', false);
            SetDsblMDL('#OA_iptDescontar', false);
            SetDsblMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptDescontar', false);
            RtrMDL('#OA_iptNroCuota', false);
            
          }
        }
      });

      $('input[name="OA_iptTipoPedido"]').click(function(e){
        var _valiptTipoPedido = $(this).val();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Advertencia!',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/wsg/procesos-listado-pedido/cambiar-tipo-pedido',
            datos: {idPedido: {{ rsPedido['ped_id'] }}, idTipo: _valiptTipoPedido },
            frmAjx: {
              idFrm: '#LP_frmActualizarTipoPedido',
              success: function(data){
                if (data.status == 1){
                  if(data.error.LP_iptMotivoPedido !== undefined && data.error.LP_iptMotivoPedido != '')
                  {
                    SetErrMDL('#LP_iptMotivoPedido', false);
                  }
                }
                if(data.status == 2)
                {
                  _valSelectedTipoPedido = _valiptTipoPedido;
                }
              }
            },
            success: function(){
              UpdateMDL();
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: true,
              texto: 'Actualizar'
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptMediumCancelar',
              click: function(){                  
                RtrMDL('input[name="OA_iptTipoPedido"]', false);
                SetValMDL('#OA_iptTipoPedido-' + _valSelectedTipoPedido, false);
              }
            }
          }
        });       
      });
            
      $('#OA_btnAgregarItem').click(function(e){
        e.preventDefault();

        var _OA_iptIdPedido = $('#OA_iptIdPedido').val();
        var _OA_iptProteccionEmergencia = $('#OA_iptProteccionEmergencia').val();
        var _OA_iptTipoAsignacion = $('#OA_iptTipoAsignacion').val();
        var _OA_iptIdProducto = $('#OA_iptIdProducto').val();
        var _OA_iptIdCentroCosto = $('#OA_iptIdCentroCosto').val();
        var _OA_iptNombreProducto = $('#OA_iptNombreProducto').val();
        var _OA_iptCosto = $('#OA_iptCosto').val();
        var _OA_iptDisponible = $('#OA_iptDisponible').val();
        var _OA_iptCantidad = $('#OA_iptCantidad').val();
        var _OA_iptDescontar = $('#OA_iptDescontar:checked').val();
        var _OA_iptNroCuota = $('#OA_iptNroCuota').val();
        var _OA_iptComentario = $('#OA_iptComentario').val();
        var _OA_iptIdEmpresaOrigen = $('#OA_iptIdEmpresaOrigen').val();
        var _OA_iptIdAreaOrigen = $('#OA_iptIdAreaOrigen').val();        
        var _OA_iptIdSupervisor = $('#OA_iptIdSupervisor').val();        
        var _OA_iptIdSupervisorColaborador = $('#OA_iptIdSupervisorColaborador').val();        
        var _OA_iptIdColaborador = $('#OA_iptIdColaborador').val();
        
        $.ajax({
          method: 'POST',
          url: '/pedidos/wsg/procesos-modificar-orden-atencion/agregar-item-pedido',
          data: {OA_iptIdPedido: _OA_iptIdPedido,
                 OA_iptProteccionEmergencia:_OA_iptProteccionEmergencia,
                 OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
          			 OA_iptIdProducto: _OA_iptIdProducto,
                 OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
                 OA_iptNombreProducto: _OA_iptNombreProducto,
                 OA_iptCosto: _OA_iptCosto,
                 OA_iptDisponible: _OA_iptDisponible,
                 OA_iptCantidad: _OA_iptCantidad,
                 OA_iptDescontar: _OA_iptDescontar,
                 OA_iptNroCuota: _OA_iptNroCuota,
                 OA_iptComentario: _OA_iptComentario,
                 OA_iptIdEmpresaOrigen:_OA_iptIdEmpresaOrigen,
                 OA_iptIdAreaOrigen:_OA_iptIdAreaOrigen,
                 OA_iptIdSupervisor: _OA_iptIdSupervisor,
                 OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
                 OA_iptIdColaborador: _OA_iptIdColaborador,
          			 OA_iptEsNuevo: 0,
                 OA_iptEsRequerimiento: 0
          }
        })
        .done(function(jsn){
          var rsp = $.parseJSON(jsn);

          if(rsp.status == 2)
          {
            gregarItemAfter();
          }
          else if(rsp.status == 1)
          {
            if(rsp.error.OA_iptIdColaborador !== undefined && rsp.error.OA_iptIdColaborador != '')
            {
              SetErrMDL('#OA_iptIdColaborador', false);
            }
            if(rsp.error.OA_iptIdProducto !== undefined && rsp.error.OA_iptIdProducto != '')
            {
              SetErrMDL('#OA_iptNombreProducto', true);
            }
            if(rsp.error.OA_iptCentroCosto !== undefined && rsp.error.OA_iptCentroCosto != '')
            {              
              SetErrMDL('#OA_iptCentroCosto', true);
            }
            if(rsp.error.OA_iptCosto !== undefined && rsp.error.OA_iptCosto != '')
            {
              SetErrMDL('#OA_iptCosto', false);
            }
            if(rsp.error.OA_iptCantidad !== undefined && rsp.error.OA_iptCantidad != '')
            {
              SetErrMDL('#OA_iptCantidad', false);
            }
            if(rsp.error.OA_iptNroCuota !== undefined && rsp.error.OA_iptNroCuota != '')
            {
              SetErrMDL('#OA_iptNroCuota', false);
            }
          }
          else if(rsp.status == 3)
          {
            MainDialog({
              tipo: 'alert',
              titulo: 'Cuidado!',
              contenido: 'El artículo ya esta asignado',
              idDialog: '#BP_DialogAlert',
              botones: {
                aceptar: {
                  idAceptar: '#BP_btnDialogAceptar',
                  visible: true
                }
              }
            });
          }
          else if(rsp.status == 4)
          {
            _urlPost = '/pedidos/wsg/procesos-modificar-orden-atencion/agregar-item-pedido';
            _dataPost = {OA_iptIdPedido: _OA_iptIdPedido,
                         OA_iptProteccionEmergencia:_OA_iptProteccionEmergencia,
                         OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
                         OA_iptIdProducto: _OA_iptIdProducto,
                         OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
                         OA_iptNombreProducto: _OA_iptNombreProducto,
                         OA_iptCosto: _OA_iptCosto,
                         OA_iptDisponible: _OA_iptDisponible,
                         OA_iptCantidad: _OA_iptCantidad,
                         OA_iptDescontar: _OA_iptDescontar,
                         OA_iptNroCuota: _OA_iptNroCuota,
                         OA_iptComentario: _OA_iptComentario,
                         OA_iptIdEmpresaOrigen:_OA_iptIdEmpresaOrigen,
                         OA_iptIdAreaOrigen:_OA_iptIdAreaOrigen,
                         OA_iptIdSupervisor: _OA_iptIdSupervisor,
                         OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
                         OA_iptIdColaborador: _OA_iptIdColaborador,
                         OA_iptEsNuevo: 1,
                         OA_iptEsRequerimiento: 1
            };
            
            MainDialog({
              tipo: 'confirm',
              titulo: 'Advertencia!',
              contenido: 'El artículo, insumo o producto que desea agregar no existe. ¿Desea procesarlo como requerimiento?.',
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
                      gregarItemAfter();                      
                    });
                  }
                },
                cancelar: {
                  idCancelar: '#BP_btnDialogCancelar'
                }
              }
            });
          }
          else if(rsp.status == 5)
          {
          	_urlPost = '/pedidos/wsg/procesos-modificar-orden-atencion/agregar-item-pedido';
            _dataPost = {OA_iptIdPedido: _OA_iptIdPedido,
                         OA_iptProteccionEmergencia:_OA_iptProteccionEmergencia,
                         OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
                         OA_iptIdProducto: _OA_iptIdProducto,
                         OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
                         OA_iptNombreProducto: _OA_iptNombreProducto,
                         OA_iptCosto: _OA_iptCosto,
                         OA_iptDisponible: _OA_iptDisponible,
                         OA_iptCantidad: _OA_iptCantidad,
                         OA_iptDescontar: _OA_iptDescontar,
                         OA_iptNroCuota: _OA_iptNroCuota,
                         OA_iptComentario: _OA_iptComentario,
                         OA_iptIdEmpresaOrigen:_OA_iptIdEmpresaOrigen,
                         OA_iptIdAreaOrigen:_OA_iptIdAreaOrigen,
                         OA_iptIdSupervisor: _OA_iptIdSupervisor,
                         OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
                         OA_iptIdColaborador: _OA_iptIdColaborador,
            						 OA_iptEsNuevo: 0,
                         OA_iptEsRequerimiento: 1
            };
            
            MainDialog({
              tipo: 'confirm',
              titulo: 'Advertencia!',
              contenido: 'El stock del artículo es menor a la cantidad que ha ingresado. ¿Desea procesar la diferencia como requerimiento?.',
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
                      
                      var rsp = $.parseJSON(jsn);
                      
                      if(rsp.status == 2)
                      {
                        gregarItemAfter();
                      }
                      else if(rsp.status == 3)
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Cuidado!',
                          contenido: 'El artículo ya esta asignado',
                          idDialog: '#BP_DialogAlert',
                          botones: {
                            aceptar: {
                              idAceptar: '#BP_btnDialogAceptar',
                              visible: true
                            }
                          }
                        });
                      }                      
                    });
                  }
                },
                cancelar: {
                  idCancelar: '#BP_btnDialogCancelar'
                }
              }
            });
          }

        });
      });

      var gregarItemAfter = function(){
        var dataMsjAgregarItem = {message: 'El producto ha sido Agregado correctamente!'};            
        var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

        mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

        $('#OA_iptIdProducto').val('');
        $('#OA_iptIdCentroCosto').val('');
            
        RtrMDL('#OA_iptCantidad', false);
        RtrMDL('#OA_iptUnidadMedida', false);
        RtrMDL('#OA_iptCosto', false);
        RtrMDL('#OA_iptDisponible', false);
        //RtrMDL('#OA_iptCodigoProducto', true);
        RtrMDL('#OA_iptNombreProducto', true);
        RtrMDL('#OA_iptDescontar', false);
        RtrMDL('#OA_iptNroCuota', false);
        RtrMDL('#OA_iptComentario', false);
        RtrMDL('#OA_iptCentroCosto', true);
          
        dataSourceDetallePedido.read();
      }

      $('#MO_frmModificarOrdenAtencion').ajaxForm({
        dataType: 'json',
        success: function (data){
          if (data.status == 2){
            location.href = '/#pedidos/listado-pedido';
          }
        }
      });

      $('#MO_btnHecho').click(function(e){
        e.preventDefault();
        location.href = '/#pedidos/listado-pedido';
      });
			
    }

    function openDialogConfiguracionListadoColaborador(tipoColaborador){
      
      var _tipoColaborador = tipoColaborador;

      if(_tipoColaborador == 'SUPERVISOR')
      {
        var _titulo = 'Configuración de listado Supervisor';
      }
      else
      {
        var _titulo = 'Configuración de listado Colaborador';
      }
      
      MainDialog({
          tipo: 'prompt',
          titulo: _titulo,
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/configuracion-busqueda-colaborador',
            datos: {tipo: _tipoColaborador},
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
    }
    
  </script>
