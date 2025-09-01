<form class="mdl-grid" name="frm" id="OA_frmOrdenAtencion" action="/pedidos/wsg/procesos-orden-atencion/guardar-pedido" method="post">    
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Orden de atención (Artículos / Insumos / Productos)</h4>  
  </div>
    
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">            
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-1">
              <input type="radio" id="OA_iptProteccionEmergencia-1" class="mdl-radio__button" name="OA_iptProteccionEmergencia" value="1">
              <span class="mdl-radio__label">Si</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptProteccionEmergencia-2">
              <input type="radio" id="OA_iptProteccionEmergencia-2" class="mdl-radio__button" name="OA_iptProteccionEmergencia" value="2" checked>
              <span class="mdl-radio__label">No</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptProteccionEmergencia">Equipo de protección o emergencia:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>

          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-1">
              <input type="radio" id="OA_iptTipoPedido-1" class="mdl-radio__button" name="OA_iptTipoPedido" value="1" checked>
              <span class="mdl-radio__label">Normal</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-2">
              <input type="radio" id="OA_iptTipoPedido-2" class="mdl-radio__button" name="OA_iptTipoPedido" value="2">
              <span class="mdl-radio__label">Urgencia</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoPedido-3">
              <input type="radio" id="OA_iptTipoPedido-3" class="mdl-radio__button" name="OA_iptTipoPedido" value="3">
              <span class="mdl-radio__label">Emergencia</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoPedido">Tipo de atención:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>

          <div class="mdl-textfield mdl-textfield-_ext mdl-content__anchor-_ext">
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-1">
              <input type="radio" id="OA_iptTipoAsignacion-1" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="1" checked>
              <span class="mdl-radio__label">Colaborador(es)</span>
            </label>
            <label class="mdl-radio mdl-js-radio mdl-js-ripple-effect mdl-radio__inline-_ext" for="OA_iptTipoAsignacion-2">
              <input type="radio" id="OA_iptTipoAsignacion-2" class="mdl-radio__button" name="OA_iptTipoAsignacion" value="2">
              <span class="mdl-radio__label">Área</span>
            </label>
            <label class="mdl-textfield__label mdl-textfield__label-static-_ext" for="OA_iptTipoAsignacion">Tipo de asignación:</label>
            <span class="mdl-textfield__error">Input is not a number!</span>          
          </div>          
        </div>
      </div>
    </div>
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <input type="hidden" id="panelActivo" value="OA_contentColaborador" />
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentColaborador">
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoColaborador">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un colaborador</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectColaborador"><i class="material-icons">search</i></button>
          </span>
        </div>
        <input type="hidden" name="OA_iptIdColaborador" id="OA_iptIdColaborador">
        <p class="mdl-color-error-_ext" id="OA_msgIdColaborador"></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentSupervisor" style="display:none;">        
        <div class="mdl-list__item mdl-list__item--two-line">
          <span class="mdl-list__item-primary-content" id="OA_infoSupervisor">
            <i class="material-icons mdl-list__item-avatar">person</i>
            <span>Seleccione un supervisor</span>
            <span class="mdl-list__item-sub-title">-----</span>
          </span>
          <span class="mdl-list__item-secondary-content">
            <button class="mdl-button mdl-js-button mdl-button--icon mdl-button--mini-fab mdl-button--colored" id="OA_btnDalogSelectSupervisor"><i class="material-icons">search</i></button>
          </span>
        </div>
        <input type="hidden" name="OA_iptIdSupervisor" id="OA_iptIdSupervisor">
        <input type="hidden" name="OA_iptIdSupervisorArea" id="OA_iptIdSupervisorArea">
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
          </span>
        </div>
        <input type="hidden" name="OA_iptIdSupervisorColaborador" id="OA_iptIdSupervisorColaborador">
        <p class="mdl-color-error-_ext" id="OA_msgIdSupervisorColaborador"></p>
      </div>
      <div class="mdl-cell mdl-cell--12-col mdl-list" id="OA_contentArea" style="display:none;">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptEmpresa" id="OA_iptEmpresa">
            {% for empresa in rsEmpresasEntornoTrabajo %}
              <option value="{{ empresa['emp_id'] }}" {% if empresa['emp_id'] == idEmpresaEntornoTrabajo %}selected{%else%}disabled{% endif %}>{{ empresa['emp_nombre'] }}</option>
            {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="OA_iptEmpresa">Empresa:</label>  
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="OA_iptEmpresaArea" id="OA_iptEmpresaArea">
            <option value="0">Seleccione...</option>
            {% for area in rsEmpresaAreas %}
            <option value="{{ area['id'] }}" {% if area['id'] == personaEmpresaArea['ema_id'] %}selected{%else%} {% endif %}>{{ area['nombre'] }}</option>
            {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="OA_iptEmpresaArea">Área:</label>
          <span class="mdl-textfield__error">Seleccione un área</span>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--2dp mdl-grid">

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
              <input type="checkbox" id="OA_iptDescontar" name="OA_iptDescontar" class="mdl-checkbox__input" value="1">
              <span class="mdl-checkbox__label">Descontar</span>
              <span class="mdl-textfield__error">Seleccione la opción</span>
            </label>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label">
            <select class="mdl-textfield__input" name="OA_iptNroCuota" id="OA_iptNroCuota">              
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
        <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Guardar pedido</button>
        <!--<button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">print</i> Imprimir</button>
        <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"><i class="material-icons">send</i> Notificar</button>-->
      </div>
      <!--<div class="mdl-cell mdl-cell--3-col mdl-typography--text-right">
        <button class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect"><i class="material-icons">send</i> Notificar</button>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right">
        <h3><small>Costo Total:</small> 265.00</h3>
      </div>-->
    </div>
  </form>


  <script type="text/javascript" charset="utf-8">

    var dataSourceDetallePedido = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-orden-atencion/lista-detalle-pedido/",
          dataType: "jsonp",
          type:'post'
        }
      },
      pageSize: 40,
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
        $('.OA_lnkQuitarItem').click(function(e){
          e.preventDefault();
          _urlPost = $(this).attr('href');
          _idProducto = $(this).data('idproducto');
          _idColaborador = $(this).data('idcolaborador');
          _dataPost = {idProducto: _idProducto, idColaborador:_idColaborador};
          
          MainDialog({
            tipo: 'confirm',
            titulo: 'Advertencia!',
            contenido: '¿Desea quitar el artículo?.',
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

        $('.OA_lnkEditarItem').click(function(e){
          e.preventDefault();

          _idProducto = $(this).data('idproducto');
          _idColaborador = $(this).data('idcolaborador');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Editar item del pedido',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-orden-atencion/editar-item-pedido/',
              datos: {idProducto: _idProducto, idColaborador: _idColaborador},
              frmAjx:{
                idFrm: '#OA_frmOrdenAtencionActualizarItem',
                success: function (data){
                  if (data.status == 1){
                    if(data.error.OA_iptCantidadEdit !== undefined && data.error.OA_iptCantidadEdit != '')
                    {
                      SetErrMDL('#OA_iptCantidadEdit', false);
                    }
                    
                    if(data.error.OA_iptNombreProductoEdit !== undefined && data.error.OA_iptNombreProductoEdit != '')
                    {
                      SetErrMDL('#OA_iptNombreProductoEdit', false);
                    }
                  }

                  if(data.status == 2)
                  {
                    dataSourceDetallePedido.read();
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
                      return {valor: op.filter.filters[0].value};
                    }
                  }
                });

                var _WGT_OA_iptCentroCostoEdit = $("#OA_iptCentroCostoEdit").kendoAutoComplete({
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
                    $('#OA_iptIdCentroCostoEdit').val(itemSelected['id']);          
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
                    $('#OA_iptIdCentroCostoEdit').val('');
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
                visible: true
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
        });

        $('.OA_lnkAdicionalesItem').click(function(e){
          e.preventDefault();

          var _idProducto = $(this).data('idproducto');
          var _idColaborador = $(this).data('idcolaborador');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Adjuntar datos adicionales',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido:{
              url: '/pedidos/wsg/procesos-orden-atencion/datos-adicionales/',
              datos: {idProducto: _idProducto, idColaborador: _idColaborador},
              frmAjx:{
                idFrm: '#OA_frmDatosAdicionales',
                success: function (data){
                  if(data.status == 1)
                  {

                  }
                }
              },
              success: function(){
                UpdateMDL();

                $("#OA_iptImagen").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-orden-atencion/cargar-imagen/" + _idProducto + '/' + _idColaborador,
                    removeUrl: "/pedidos/wsg/procesos-orden-atencion/eliminar-imagen/" + _idProducto + '/' + _idColaborador,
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
                    $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-imagenes', {idProducto: _idProducto, idColaborador: _idColaborador});
                  }
                });
                
                //$('.OA_btnBorrarImagen').click(function (e){
                $(document).on('click', '.OA_btnBorrarImagen', function(e){
                  e.preventDefault();
                  /*var _idProducto = $(this).data('idproducto');
                  var _idColaborador = $(this).data('idcolaborador');*/
                  var _nombreImagen = $(this).data('nombreimagen');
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
                            url: '/pedidos/wsg/procesos-orden-atencion/eliminar-imagen',
                            data: {method: 'p', idProducto: _idProducto, idColaborador: _idColaborador, nombreImagen: _nombreImagen}
                          })
                          .done(function(jsn){
                            $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-imagenes', {idProducto: _idProducto, idColaborador: _idColaborador});                  
                          });
                        }
                      },
                      cancelar: {
                        idCancelar: '#BP_btnDialogCancelar'
                      }
                    }
                  });
                });

                $("#OA_iptArchivo").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-orden-atencion/cargar-archivo/" + _idProducto + '/' + _idColaborador,
                    removeUrl: "/pedidos/wsg/procesos-orden-atencion/eliminar-archivo/" + _idProducto + '/' + _idColaborador,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione archivos"
                  },
                  select: function(e){
                    console.log(e);
                    $.each(e.files, function(index,value){
                      console.log(value.extension);
                      if(value.extension != '.pdf' && value.extension != '.doc' && value.extension != '.docx')
                      {
                        MainDialog({
                          tipo: 'alert',
                          titulo: 'Advertencia!',
                          contenido: 'Solo se pueden adjuntar archivos con extensión .pdf y .doc',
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
                    $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-archivos', {idProducto: _idProducto, idColaborador: _idColaborador});
                  }
                });
                
                $(document).on('click', '.OA_btnBorrarArchivo', function(e){
                  e.preventDefault();
                  var _nombreArchivo = $(this).data('nombrearchivo');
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
                            url: '/pedidos/wsg/procesos-orden-atencion/eliminar-archivo',
                            data: {method: 'p', idProducto: _idProducto, idColaborador: _idColaborador, nombreArchivo: _nombreArchivo}
                          })
                          .done(function(jsn){
                            $('#cntTableListaArchivos').load('/pedidos/wsg/procesos-orden-atencion/recargar-lista-archivos', {idProducto: _idProducto, idColaborador: _idColaborador});                  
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
                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                visible: true
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
        });
      }
    }).data("kendoGrid");

    var startPage = function() {
      
      //dataSourceDetallePedido.read();
      //$('#OA_contentArea').fadeOut();
      
      var dataSourceByNombre = new kendo.data.DataSource({
        serverFiltering: true,
        transport: {
          read: {
            url: "/pedidos/ws/lista-productos-codigo/",
            dataType: "jsonp"
          },
          parameterMap: function (op) {            
            return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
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
          //SetValMDL('#OA_iptCodigoProducto', itemSelected['codigo'], true);
          if($('input[name="OA_iptProteccionEmergencia"]:checked').val() == 1)
          {
            SetValMDL('#OA_iptCosto', itemSelected['precio']);            
          }

          SetValMDL('#OA_iptUnidadMedida', itemSelected['medida']);
          SetValMDL('#OA_iptDisponible', itemSelected['disponible']);
          $('#OA_iptIdProducto').val(itemSelected['id']);
          //ClsErrMDL('#OA_iptCodigoProducto', true);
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
          //RtrMDL('#OA_iptCodigoProducto', true);
          RtrMDL('#OA_iptDescontar', false);
          RtrMDL('#OA_iptNroCuota', false);
          RtrMDL('#OA_iptCentroCosto', true);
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
            return {valor: op.filter.filters[0].value };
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

      $('#OA_btnDalogSelectColaborador').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al colaborador',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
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

      $('#OA_btnDalogSelectTrabajor').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al colaborador',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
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

      $('#OA_btnDalogSelectSupervisor').click(function(e){
        e.preventDefault();

        MainDialog({
          tipo: 'prompt',
          titulo: 'Seleccione al Supervisor',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/pedidos/ws/lista-colaboradores/',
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
                var _idarea = $(this).data('idarea');
                var _area = $(this).data('area');
                var _cargo = $(this).data('cargo');
                var _id = $(this).data('id');

                $('#OA_infoSupervisor').html('<i class="material-icons mdl-list__item-avatar">person</i><span>'+_nombres+' <small>DNI: '+_dni+'</small></span><span class="mdl-list__item-sub-title">'+_area+' / '+_cargo+'</span>');
                AJS.dialog2("#BP_DialogPromptMedium").hide();
                $('#OA_iptIdSupervisorArea').val(_idarea);
                $('#OA_iptIdSupervisor').val(_id);
                $('#OA_msgIdSupervisor').html('');              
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

      $('#OA_iptEmpresa').change(function (){
        var _idEmpresa = $(this).val();
        $('#OA_iptEmpresaOrganizacion').load('/pedidos/wsg/procesos-orden-atencion/get-lista-options-persona-empresa-organizaciones', {idEmpresa: _idEmpresa, tipoOrganizacion: 0}, function(response, status, xhr){
          if(status == 'success')
          {
             SetValMDL('#OA_iptEmpresaOrganizacion', 0, false);
          }
        });
      });

      $('input[name="OA_iptTipoAsignacion"]').click(function(e){
        if ($(this).is(':checked'))
        {
          if($(this).val() == 1) // colaborador
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentColaborador').fadeIn();});
            $('#panelActivo').val('OA_contentColaborador');
            ClsDsblMDL('#OA_iptDescontar', false);
            ClsDsblMDL('#OA_iptNroCuota', false);
            
          }
          if($(this).val() == 2) // área
          {
            $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentArea').fadeIn();});
            $('#panelActivo').val('OA_contentArea');
            SetDsblMDL('#OA_iptDescontar', false);
            SetDsblMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptDescontar', false);
            RtrMDL('#OA_iptNroCuota', false);
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
          }
        }
      });

      $('input[name="OA_iptTipoPedido"]').click(function(e){
        var _valiptTipoPedido = $(this).val();

        if(_valiptTipoPedido == 2 || _valiptTipoPedido == 3)// urgencia o emergencia
        {
          $.get('/pedidos/wsg/procesos-orden-atencion/verificar-tipo-pedido').done(function(data){
            
            if(data.status == 1)
            {
              MainDialog({
                tipo: 'prompt',
                titulo: 'Editar motivo del pedido',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                  url: '/pedidos/wsg/procesos-orden-atencion/editar-motivo-pedido',
                  frmAjx:{
                    idFrm: '#OA_frmDescripcionUrgenciaEmergencia',
                    success: function (data){
                      if (data.status == 1){
                        if(data.error.OA_iptMotivoEdit !== undefined && data.error.OA_iptMotivoEdit != '')
                        {
                          SetErrMDL('#OA_iptMotivoEdit', false);
                        }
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
                    visible: true
                  },
                  cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar',
                    click: function(){
                      
                      RtrMDL('input[name="OA_iptTipoPedido"]', false);
                      SetValMDL('#OA_iptTipoPedido-1', false);
                    }
                  }
                }
              });
            }
          }, "json");
        }
      });

      $('input[name="OA_iptProteccionEmergencia"]').click(function(e){
        if ($(this).is(':checked'))
        {
          if($(this).val() == 1)  // SI  es proteccion o emergencia          
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentSupervisor').fadeIn();});
            $('#panelActivo').val('OA_contentSupervisor');
            RtrMDL('#OA_iptNombreProducto', true);
            RtrMDL('#OA_iptCantidad', false);
            RtrMDL('#OA_iptUnidadMedida', false);
            RtrMDL('#OA_iptCosto', false);
            RtrMDL('#OA_iptDisponible', false);
            ClsDsblMDL('#OA_iptDescontar', false);
            ClsDsblMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptCentroCosto', true);
            RtrMDL('#OA_iptTipoAsignacion-2', false);
            SetValMDL('#OA_iptTipoAsignacion-1','', false);
            SetDsblMDL('#OA_iptTipoAsignacion-1', false);
            SetDsblMDL('#OA_iptTipoAsignacion-2', false);
            $('#OA_iptIdProducto').val('');
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
          }
          if($(this).val() == 2) //NO es proteccion o emergencia
          {
            $('#' + $('#panelActivo').val()).fadeOut().promise().done(function(){$('#OA_contentColaborador').fadeIn();});
            $('#panelActivo').val('OA_contentColaborador');
            RtrMDL('#OA_iptNombreProducto', true);
            RtrMDL('#OA_iptCantidad', false);
            RtrMDL('#OA_iptUnidadMedida', false);
            RtrMDL('#OA_iptCosto', false);
            RtrMDL('#OA_iptDisponible', false);
            RtrMDL('#OA_iptDescontar', false);
            RtrMDL('#OA_iptNroCuota', false);
            RtrMDL('#OA_iptCentroCosto', true);
            $('#OA_infoSupervisor').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un supervisor</span><span class="mdl-list__item-sub-title">-----</span>');            
            $('#OA_infoSupervisorColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');          
            $('#OA_iptIdSupervisorColaborador').val('');
            $('#OA_infoColaborador').html('<i class="material-icons mdl-list__item-avatar">person</i><span>Seleccione un colaborador</span><span class="mdl-list__item-sub-title">-----</span>');
            ClsDsblMDL('#OA_iptTipoAsignacion-1', false);
            ClsDsblMDL('#OA_iptTipoAsignacion-2', false);
            SetValMDL('#OA_iptTipoAsignacion-1','', false);
            RtrMDL('#OA_iptTipoAsignacion-2', false);
            $('#OA_iptIdProducto').val('');
            $('#OA_iptIdSupervisorArea').val('');
            $('#OA_iptIdSupervisor').val('');
            $('#OA_iptIdColaboradorSupervisor').val('');
            $('#OA_iptIdColaborador').val('');
          }
        }
      });
            
      $('#OA_btnAgregarItem').click(function(e){
        e.preventDefault();

        var _OA_iptProteccionEmergencia = $('input[name="OA_iptProteccionEmergencia"]:checked').val();
        var _OA_iptTipoAsignacion = $('input[name="OA_iptTipoAsignacion"]:checked').val();
        var _OA_iptIdProducto = $('#OA_iptIdProducto').val();
        var _OA_iptIdCentroCosto = $('#OA_iptIdCentroCosto').val();
        var _OA_iptNombreProducto = $('#OA_iptNombreProducto').val();
        var _OA_iptCosto = $('#OA_iptCosto').val();
        var _OA_iptCantidad = $('#OA_iptCantidad').val();
        var _OA_iptDescontar = $('#OA_iptDescontar:checked').val();
        var _OA_iptNroCuota = $('#OA_iptNroCuota').val();
        var _OA_iptComentario = $('#OA_iptComentario').val();
        var _OA_iptEmpresa = $('#OA_iptEmpresa').val();
        var _OA_iptEmpresaArea = $('#OA_iptEmpresaArea').val();
        var _OA_iptIdSupervisorArea = $('#OA_iptIdSupervisorArea').val();
        var _OA_iptIdSupervisor = $('#OA_iptIdSupervisor').val();
        var _OA_iptIdSupervisorColaborador = $('#OA_iptIdSupervisorColaborador').val();        
        var _OA_iptIdColaborador = $('#OA_iptIdColaborador').val();

        $.ajax({
          method: 'POST',
          url: '/pedidos/wsg/procesos-orden-atencion/agregar-item-pedido',
          data: {OA_iptProteccionEmergencia: _OA_iptProteccionEmergencia,
                 OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
                 OA_iptIdProducto: _OA_iptIdProducto,
          			 OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
                 OA_iptNombreProducto: _OA_iptNombreProducto,
                 OA_iptCosto: _OA_iptCosto,
                 OA_iptCantidad: _OA_iptCantidad,
                 OA_iptDescontar: _OA_iptDescontar,
                 OA_iptNroCuota: _OA_iptNroCuota,
                 OA_iptComentario: _OA_iptComentario,
                 OA_iptEmpresa: _OA_iptEmpresa,
                 OA_iptEmpresaArea: _OA_iptEmpresaArea,
                 OA_iptIdSupervisorArea: _OA_iptIdSupervisorArea,
                 OA_iptIdSupervisor: _OA_iptIdSupervisor,
                 OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
                 OA_iptIdColaborador: _OA_iptIdColaborador,
          			 OA_iptEsNuevo: 0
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
            if(rsp.error.OA_iptEmpresa !== undefined && rsp.error.OA_iptEmpresa != '')
            {
              SetErrMDL('#OA_iptEmpresa', false);
            }
            if(rsp.error.OA_iptEmpresaArea !== undefined && rsp.error.OA_iptEmpresaArea != '')
            {
              SetErrMDL('#OA_iptEmpresaArea', false);
            }
            if(rsp.error.OA_iptIdColaborador !== undefined && rsp.error.OA_iptIdColaborador != '')
            {
              $('#OA_msgIdColaborador').html(rsp.error.OA_iptIdColaborador);
            }
            if(rsp.error.OA_iptIdProducto !== undefined && rsp.error.OA_iptIdProducto != '')
            {
              //SetErrMDL('#OA_iptCodigoProducto', true);
              SetErrMDL('#OA_iptNombreProducto', true);
            }
            if(rsp.error.OA_iptCantidad !== undefined && rsp.error.OA_iptCantidad != '')
            {
              SetErrMDL('#OA_iptCantidad', false);
            }
            if(rsp.error.OA_iptNroCuota !== undefined && rsp.error.OA_iptNroCuota != '')
            {
              SetErrMDL('#OA_iptNroCuota', false);
            }
            if(rsp.error.OA_iptCentroCosto !== undefined && rsp.error.OA_iptCentroCosto != '')
            {
              SetErrMDL('#OA_iptCentroCosto', true);
            }
            if(rsp.error.OA_iptIdSupervisor !== undefined && rsp.error.OA_iptIdSupervisor != '')
            {
              $('#OA_msgIdSupervisor').html(rsp.error.OA_iptIdSupervisor);
            }
            if(rsp.error.OA_iptIdSupervisorColaborador !== undefined && rsp.error.OA_iptIdSupervisorColaborador != '')
            {
              $('#OA_msgIdSupervisorColaborador').html(rsp.error.OA_iptIdSupervisorColaborador);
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
          	_urlPost = '/pedidos/wsg/procesos-orden-atencion/agregar-item-pedido';
            _dataPost = {OA_iptProteccionEmergencia: _OA_iptProteccionEmergencia,
                         OA_iptTipoAsignacion:_OA_iptTipoAsignacion,
				          			 OA_iptIdColaborador: _OA_iptIdColaborador,
				          			 OA_iptIdProducto: _OA_iptIdProducto,
                         OA_iptIdCentroCosto: _OA_iptIdCentroCosto,
				          			 OA_iptNombreProducto: _OA_iptNombreProducto,
                         OA_iptCosto: _OA_iptCosto,
				          			 OA_iptCantidad: _OA_iptCantidad,
				          			 OA_iptDescontar: _OA_iptDescontar,
                         OA_iptNroCuota: _OA_iptNroCuota,
				          			 OA_iptComentario: _OA_iptComentario,
                         OA_iptEmpresa: _OA_iptEmpresa,
                         OA_iptEmpresaArea: _OA_iptEmpresaArea,
                         OA_iptIdSupervisorArea: _OA_iptIdSupervisorArea,
                         OA_iptIdSupervisor: _OA_iptIdSupervisor,
                         OA_iptIdSupervisorColaborador: _OA_iptIdSupervisorColaborador,
            						 OA_iptEsNuevo: 1
            };
            
            MainDialog({
              tipo: 'confirm',
              titulo: 'Advertencia!',
              contenido: 'El artículo, insumo o roducto que desea agregar no existe. ¿Desea procesarlo como requerimiento?.',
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
        RtrMDL('#OA_iptCentroCosto', true);
        RtrMDL('#OA_iptComentario', false);
          
        dataSourceDetallePedido.read();
      }

      $('#OA_frmOrdenAtencion').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
            if(data.error.OA_iptEmpresaOrganizacion !== undefined && data.error.OA_iptEmpresaOrganizacion != '')
            {
              SetErrMDL('#OA_iptEmpresaOrganizacion', false);
            }
          }
          if (data.status == 2){
            location.href = '/#pedidos/listado-pedido';
          }
        }
      });
			
    }
    
  </script>
