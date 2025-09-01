<form class="mdl-grid" name="frm" id="SE_frmOrdenSolicitudEfectivo" action="/solicitudes/wsg/procesos-orden-solicitud-efectivo/guardar-solicitud-efectivo" method="post">
	<div class="mdl-cell mdl-cell--12-col">
    <h4>Orden de solicitud de efectivo</h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="SE_iptEmpresa" id="SE_iptEmpresa">
            {% for empresa in rsEmpresasEntornoTrabajo %}
              <option value="{{ empresa['emp_id'] }}" {% if empresa['emp_id'] == idEmpresaEntornoTrabajo %}selected{%else%}disabled{% endif %}>{{ empresa['emp_nombre'] }}</option>
            {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="SE_iptEmpresa">Empresa:</label>  
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="SE_iptEmpresaArea" id="SE_iptEmpresaArea">
            <option value="0">Seleccione...</option>
            {% for area in rsEmpresaAreas %}
            <option value="{{ area['id'] }}" {% if area['id'] == personaEmpresaArea['ema_id'] %}selected{%else%} {% endif %}>{{ area['nombre'] }}</option>
            {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="SE_iptEmpresaArea">Área:</label>
          <span class="mdl-textfield__error">Seleccione un área</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name=" SE_iptLocalidad" id="SE_iptLocalidad">
            <option value="0">Seleccione...</option>
          {% for rsLocalidad in rsLocalidades %}
            <option value="{{ rsLocalidad['loc_id'] }}"{% if rsRetencion['id_localidad'] == rsLocalidad['loc_id'] %} selected="selected"{% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="SE_iptLocalidad">Localidad</label>
          <span class="mdl-textfield__error">Seleccione la localidad</span>
        </div>
      </div>
    </div>
  </div>
    
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="SE_iptPeriodoSemana" id="SE_iptPeriodoSemana">
          {% if rsPeriodoSemanaActual != '' %}
            <option value="{{ rsPeriodoSemanaActual['pds_id'] }}">Semana N°: {{ rsPeriodoSemanaActual['pds_numero'] }} (De {{ rsPeriodoSemanaActual['pds_fecha_inicio_format'] }} a {{ rsPeriodoSemanaActual['pds_fecha_fin_format'] }})</option>
          {% endif %}
          </select>
          <label class="mdl-textfield__label" for="SE_iptPeriodoSemana">Semana actual</label>
          <span class="mdl-textfield__error">Seleccione una semana</span>
        </div>

        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "2"  name="SE_iptComentario" id="SE_iptComentario" ></textarea>
          <label class="mdl-textfield__label" for="SE_iptComentario">Comentario</label>
          <span class="mdl-textfield__error">Ingrese el comentario</span>
        </div>
      </div>
    </div>
  </div>
    
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--1-col mdl-cell--2-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="SE_iptTipo" id="SE_iptTipo">
            <option value="0">Seleccione...</option>
          {% for rsTipo in rsTipoMoneda %}
            <option value="{{ rsTipo['tim_id'] }}">{{ rsTipo['tim_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="SE_iptTipo">Tipo de moneda</label>
          <span class="mdl-textfield__error">Seleccione un tipo de moneda</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="SE_iptMotivo" id="SE_iptMotivo" type="text">
          <label class="mdl-textfield__label" for="SE_iptMotivo">Motivo de la solicitud</label>
          <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="SE_iptMonto" id="SE_iptMonto" type="text">
          <label class="mdl-textfield__label" for="SE_iptMonto">Monto de la solicitud</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="SE_iptCentroCosto" id="SE_iptCentroCosto" type="text">
          <label class="mdl-textfield__label" for="SE_iptCentroCosto">Centro de costo</label>
          <span class="mdl-textfield__error">Seleccione un centro de costo</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--9-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "2"  name="SE_iptComentarioDetalle" id="SE_iptComentarioDetalle" ></textarea>
          <label class="mdl-textfield__label" for="SE_iptComentarioDetalle">Comentario adicional y/o observación </label>
          <span class="mdl-textfield__error">Ingrese el comentario u observación</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="SE_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>          
        <input type="hidden" name="SE_iptIdCentroCosto" id="SE_iptIdCentroCosto" value="" />
      </div>

  		<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div id="gridDetalleSolicitudEfectivo"></div>
  		<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
  		<div class="mdl-cell mdl-cell--6-col">
  			
  		<button type="button" id="SE_btnVolverListadoSolicitudEfectivo" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised"> <i class="material-icons">undo</i>Volver</button>
     	</div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Guardar solicitud de efectivo</button>        
      </div>

    </div>
  </div>
</form>

<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var dataSourceDetalleSolicitudEfectivo = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/solicitudes/wsg/procesos-orden-solicitud-efectivo/lista-detalle-solicitud-efectivo/",
        dataType: "jsonp",
        type:'post'
      }
    },
    pageSize: 40,
    schema: {
      data: 'data',
      total: 'count',
      model: {
        id: "id",
        fields: 
        {
        	centro_costo: {type: "string", editable: false},
          motivo: {type: "string", editable: false},
          tipo_moneda: {type: "string", editable: false},
          monto: {type: "enums", editable: false}
        }
      }
    }
  });

  var grid = $("#gridDetalleSolicitudEfectivo").kendoGrid({
    dataSource: dataSourceDetalleSolicitudEfectivo,
    height: 300,
    sortable: true,
    pageable: {
      refresh: true,
      buttonCount: 5
    },
    columns: [
      { field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
      { field: "centro_costo", title: 'Centro de costo', width: '250px'},
      { field: "motivo", title: 'Motivo', width: '650px'},
      { field: "tipo_moneda", title: 'T. Moneda', width: '150px'},
      { field: "monto", title: 'Monto', width: '150px'}
      
    ],
    dataBound: function () {
      UpdateMDL();
      $('.SE_lnkQuitarItem').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idItem = $(this).data('iditem');
        _dataPost = {idItem: _idItem};
        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea quitar este Item?.',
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
                  dataSourceDetalleSolicitudEfectivo.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.SE_lnkEditarItem').click(function(e){
        e.preventDefault();

        _idItem = $(this).data('iditem');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Editar item de la solicitud',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/solicitudes/wsg/procesos-orden-solicitud-efectivo/editar-item-solicitud-efectivo/',
            datos: {idItem: _idItem},
            frmAjx:{
              idFrm: '#SE_frmOrdenSolicitudEfectivoActualizarItem',
              success: function (data)
              {
                if (data.status == 1)
                {
                	if(data.error.SE_iptMotivoEdit !== undefined && data.error.SE_iptMotivoEdit != '')
                  {
                    SetErrMDL('#SE_iptMotivoEdit', false);
                  } 
                  if(data.error.SE_iptMotivoEdit !== undefined && data.error.SE_iptMotivoEdit != '')
                  {
                    SetErrMDL('#SE_iptMotivoEdit', false);
                  }                    
                  if(data.error.SE_iptIdCentroCostoEdit !== undefined && data.error.SE_iptCostoEstimadoEdit != '')
                  {
                    SetErrMDL('#SE_iptIdCentroCostoEdit', true);
                  }
                  if(data.error.SE_iptMontoEdit !== undefined && data.error.SE_iptMontoEdit != '')
                  {
                    SetErrMDL('#SE_iptMontoEdit', true);
                  }
                  if(data.error.SE_iptComentarioDetalleEdit !== undefined && data.error.SE_iptComentarioDetalleEdit != '')
                  {
        	          SetErrMDL('#SE_iptComentarioDetalleEdit', false);
                  }
                }

                if(data.status == 2)
                {
                  dataSourceDetalleSolicitudEfectivo.read();
                }
              }
            },
            success: function()
            {
              UpdateMDL();

              var dataSourceByCentroCostoEdit = new kendo.data.DataSource({
                serverFiltering: true,
                transport: 
                {
                  read: 
                  {
                    url: "/pedidos/ws/lista-centro-costos/",
                    dataType: "jsonp"
                  },
                  parameterMap: function (op) 
                  {            
                    return {valor: op.filter.filters[0].value};
                  }
                }
              });

              var _WGT_SE_iptCentroCostoEdit = $("#SE_iptCentroCostoEdit").kendoAutoComplete({
                dataSource: dataSourceByCentroCostoEdit,
                minLength: 3,
                dataTextField: "codigo_nombre",
                headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                        '<span>Código</span>' +
                                        '<span>Centro costo</span>' +
                                    '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
                template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                          '<span class="k-state-default"><p>#: data.nombre #</p></span>',
                select: function(e)
                {
                  var itemSelected = this.dataItem(e.item.index());          
                  $('#SE_iptIdCentroCostoEdit').val(itemSelected['id']);          
                },
                dataBound: function() 
                {
                  var noItems = this.list.find(".noDataMessage");
                  if (!this.dataSource.view()[0]) 
                  {
                    noItems.show();
                    this.popup.open();
                  } 
                  else 
                  {
                    noItems.hide();
                  }
                },
                open: function(e) 
                {
                  $('#OS_iptIdCentroCostoEdit').val('');
                },
                close: function(e) 
                {
                  var widget = e.sender;
                  if (!widget.shouldClose && !this.dataSource.view()[0]) 
                  {
                    e.preventDefault();
                  }
                }
              }).data("kendoAutoComplete");
                
              _WGT_SE_iptCentroCostoEdit.element.on("blur", function() {
                _WGT_SE_iptCentroCostoEdit.shouldClose = true;
                _WGT_SE_iptCentroCostoEdit.close();
                _WGT_SE_iptCentroCostoEdit.shouldClose = false;
              });
            }
          },
          botones: 
          {
            aceptar: 
            {
              idAceptar: '#BP_btnDialogPromptMediumActualizar',
              visible: true
            },
            cancelar: 
            {
              idCancelar: '#BP_btnDialogPromptMediumCancelar'
            }
          }
        });
      });
    }
  }).data("kendoGrid");

  var startPage = function() {
    
    // Centro de costo        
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

    var _WGT_OS_iptCentroCosto = $("#SE_iptCentroCosto").kendoAutoComplete({
      dataSource: dataSourceByCentroCosto,
      minLength: 3,
      dataTextField: "codigo_nombre",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                              '<span>Código</span>' +
                              '<span>Centro costo</span>' +
                          '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                '<span class="k-state-default"><p>#: data.nombre #</p></span>',
      select: function(e)
      {
        var itemSelected = this.dataItem(e.item.index());          
        $('#SE_iptIdCentroCosto').val(itemSelected['id']);          
      },
      dataBound: function()
      {
        var noItems = this.list.find(".noDataMessage");

        if (!this.dataSource.view()[0])
        {
          noItems.show();
          this.popup.open();
        } 
        else
        {
          noItems.hide();
        }
      },
      open: function(e) 
      {
      
      },
      close: function(e) 
      {
        var widget = e.sender;

      	if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");

    _WGT_OS_iptCentroCosto.element.on("blur", function() {
      _WGT_OS_iptCentroCosto.shouldClose = true;
      _WGT_OS_iptCentroCosto.close();
      _WGT_OS_iptCentroCosto.shouldClose = false;
    });

    $('#SE_btnAgregarItem').click(function(e){
      e.preventDefault();
				
			var _SE_iptTipo = $('#SE_iptTipo').val();
      var _SE_iptIdCentroCosto = $('#SE_iptIdCentroCosto').val();
      var _SE_iptMotivo = $('#SE_iptMotivo').val();
      var _SE_iptMonto = $('#SE_iptMonto').val();
      var _SE_iptComentarioDetalle = $('#SE_iptComentarioDetalle').val();

      $.ajax({
        method: 'POST',
        url: '/solicitudes/wsg/procesos-orden-solicitud-efectivo/agregar-item-solicitud-efectivo',
        data: 
        {
          SE_iptTipo: _SE_iptTipo,
          SE_iptIdCentroCosto: _SE_iptIdCentroCosto,
        	SE_iptIdCentroCosto: _SE_iptIdCentroCosto,
          SE_iptMotivo: _SE_iptMotivo,
          SE_iptMonto: _SE_iptMonto,
          SE_iptComentarioDetalle: _SE_iptComentarioDetalle
        }
      })
      .done(function(jsn){
        var rsp = $.parseJSON(jsn);
          
        if(rsp.status == 2)
        {
          var dataMsjAgregarItem = {message: 'El item ha sido Agregado correctamente!'};            
          var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

          mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

          $('#SE_iptIdCentroCosto').val('');
      
          RtrMDL('#SE_iptMotivo', false);
          RtrMDL('#SE_iptCentroCosto', true);
          RtrMDL('#SE_iptMonto', false);
          RtrMDL('#SE_iptComentarioDetalle', false);
              
          dataSourceDetalleSolicitudEfectivo.read();
        }
        else if(rsp.status == 1)
        {
          if(rsp.error.SE_iptTipo !== undefined && rsp.error.SE_iptTipo != '')
          {
            SetErrMDL('#SE_iptTipo', false);
          }
          if(rsp.error.SE_iptMotivo !== undefined && rsp.error.SE_iptMotivo != '')
          {
            SetErrMDL('#SE_iptMotivo', false);
          }
          if(rsp.error.SE_iptComentarioDetalle !== undefined && rsp.error.SE_iptComentarioDetalle != '')
          {
            SetErrMDL('#SE_iptComentarioDetalle', false);
          }
          if(rsp.error.SE_iptIdCentroCosto !== undefined && rsp.error.SE_iptIdCentroCosto != '')
          {
            SetErrMDL('#SE_iptCentroCosto', true);
          }
        }
      });
    });

    $('#SE_frmOrdenSolicitudEfectivo').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
            if(data.error.SE_iptEmpresa !== undefined && data.error.SE_iptEmpresa != '')
            {
              SetErrMDL('#SE_iptEmpresa', false);
            }
            if(data.error.SE_iptEmpresaArea !== undefined && data.error.SE_iptEmpresaArea != '')
            {
              SetErrMDL('#SE_iptEmpresaArea', false);
            }
            if(data.error.SE_iptPeriodoSemana !== undefined && data.error.SE_iptPeriodoSemana != '')
            {
              SetErrMDL('#SE_iptPeriodoSemana', false);
            }
            if(data.error.SE_iptLocalidad !== undefined && data.error.SE_iptLocalidad != '')
            {
              SetErrMDL('#SE_iptLocalidad', false);
            }
            if(data.error.listaDetalleItems !== undefined && data.error.listaDetalleItems != '')
            {
              //SetErrMDL('#listaDetalleItems', false);
            }
          }
          if (data.status == 2)
          {
          	location.href = '/#solicitudes/listado-solicitudes-efectivo';
          }
        }
      });
			
    $('#SE_btnVolverListadoSolicitudEfectivo').click(function(e){
      e.preventDefault();
      location.href = '/#solicitudes/listado-solicitudes-efectivo';
    });
  }
    
</script>
