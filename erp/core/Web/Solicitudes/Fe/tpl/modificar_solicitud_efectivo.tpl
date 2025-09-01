<form class="mdl-grid" name="frm" id="MS_frmOrdenSolicitudEfectivo" action="/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/actualizar-solicitud-efectivo" method="post">
  <input type="hidden" name="MS_iptIdSolicitudEfectivo" value="{{ rsSolicitudEfectivo['sef_id'] }}" id="MS_iptIdSolicitudEfectivo">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Orden de solicitud de efectivo</h4>  
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">          
          <input class="mdl-textfield__input" name="MS_iptEmpresa" id="MS_iptEmpresa" type="text" value="{{ rsEmpresaOrigen['emp_nombre'] }}" readonly disabled>
          <label class="mdl-textfield__label" for="MS_iptEmpresa">Empresa:</label>
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">          
          <input class="mdl-textfield__input" name="MS_iptEmpresaOrganizacion" id="MS_iptEmpresaOrganizacion" type="text" value="{{ rsEmpresaAreaOrigen['ema_area'] }}" readonly disabled>
          <label class="mdl-textfield__label" for="MS_iptEmpresaOrganizacion">Área:</label>
          <span class="mdl-textfield__error">Seleccione una área</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name=" MS_iptLocalidad" id="MS_iptLocalidad">
            <option value="0">Seleccione...</option>
          {% for rsLocalidad in rsLocalidades %}
            <option value="{{ rsLocalidad['loc_id'] }}"{% if rsLocalidad['selected'] == 1 %} selected="selected"{% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="MS_iptLocalidad">Localidad</label>
          <span class="mdl-textfield__error">Seleccione la localidad</span>
        </div>
      </div>

    </div>
  </div>
    
  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--12-col"> 
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="MS_iptPeriodoSemana" id="MS_iptPeriodoSemana" readonly disabled>
          {% if rsPeriodoSemanaActual != '' %}
            <option value="{{ rsPeriodoSemanaActual['pds_id'] }}">Semana N°: {{ rsPeriodoSemanaActual['pds_numero'] }} (De {{ rsPeriodoSemanaActual['pds_fecha_inicio_format'] }} a {{ rsPeriodoSemanaActual['pds_fecha_fin_format'] }})</option>
          {% endif %}
          </select>
          <label class="mdl-textfield__label" for="MS_iptPeriodoSemana">Semana de entrega del pedido</label>
          <span class="mdl-textfield__error">Seleccione una semana</span>
        </div>

        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "2"  name="MS_iptComentario" id="MS_iptComentario" >{{ rsSolicitudEfectivo['sef_comentario'] }}</textarea>
          <label class="mdl-textfield__label" for="MS_iptComentario">Comentario</label>
          <span class="mdl-textfield__error">Ingrese el comentario</span>
        </div>
      </div>

    </div>
  </div>
    
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
    <div class="mdl-grid">

      <div class="mdl-cell mdl-cell--1-col mdl-cell--2-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="MS_iptTipo" id="MS_iptTipo">
            <option value="0">Seleccione...</option>
          {% for rsTipo in rsTipoMoneda %}
            <option value="{{ rsTipo['tim_id'] }}">{{ rsTipo['tim_descripcion'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="MS_iptTipo">Tipo de moneda</label>
          <span class="mdl-textfield__error">Seleccione un tipo de moneda</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--6-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="MS_iptMotivo" id="MS_iptMotivo" type="text">
          <label class="mdl-textfield__label" for="MS_iptMotivo">Motivo de la solicitud</label>
          <span class="mdl-textfield__error">Ingrese el motivo</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="MS_iptMonto" id="MS_iptMonto" type="text">
          <label class="mdl-textfield__label" for="MS_iptMonto">Monto de la solicitud</label>
          <span class="mdl-textfield__error">Ingrese el monto</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="MS_iptCentroCosto" id="MS_iptCentroCosto" type="text">
          <label class="mdl-textfield__label" for="MS_iptCentroCosto">Centro de costo</label>
          <span class="mdl-textfield__error">Seleccione un centro de costo</span>
        </div>
      </div>
      
      <div class="mdl-cell mdl-cell--9-col">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
          <textarea class="mdl-textfield__input" type="text" rows= "2" name="MS_iptComentarioDetalle" id="MS_iptComentarioDetalle" ></textarea>
          <label class="mdl-textfield__label" for="MS_iptComentarioDetalle">Comentario adicional y/o observación </label>
          <span class="mdl-textfield__error">Ingrese el comentario u observación</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="MS_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>          
        <input type="hidden" name="MS_iptIdCentroCosto" id="MS_iptIdCentroCosto" value="" />
      </div>

      <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div id="gridSolicitudEfectivoDetalle"></div>
      <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
      <div class="mdl-cell mdl-cell--6-col">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="MS_btnVolver"> <i class="material-icons">undo</i>Volver</button>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
        <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Actualizar solicitud efectivo</button>        
      </div>
    </div>
  </div>
</form>


<script type="text/javascript" charset="utf-8">

  kendo.culture("es-PE");

  var dataSourceSolicitudEfectivoDetalle = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/lista-solicitud-efectivo-detalle/",
        dataType: "jsonp",
        type:'post',
        data: {idSolicitudEfectivo: {{ rsSolicitudEfectivo['sef_id']}} }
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

  var grid = $("#gridSolicitudEfectivoDetalle").kendoGrid({
    dataSource: dataSourceSolicitudEfectivoDetalle,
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

      $('.MS_linkQuitarItem').click(function(e){
        e.preventDefault();
        _idItem = $(this).data('iditem');
        _dataPost = {idItem: _idItem};

        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar el item?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url: '/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/eliminar-item-solicitud-efectivo',
                  data: _dataPost
                })
                .done(function(jsn){
                  dataSourceSolicitudEfectivoDetalle.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.MS_linkEditarItem').click(function(e){
        e.preventDefault();

        _idItem = $(this).data('iditem');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Editar item del servicio',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/editar-item-solicitud-efectivo/',
            datos: {idItem: _idItem},
            frmAjx:{
              idFrm: '#MS_frmOrdenServicioActualizarItem',
              success: function (data){
                if (data.status == 1)
                {
                  if(data.error.MS_iptMotivoEdit !== undefined && data.error.MS_iptMotivoEdit != '')
                  {
                    SetErrMDL('#MS_iptMotivoEdit', false);
                  }
                  if(data.error.MS_iptMontoEdit !== undefined && data.error.MS_iptMontoEdit != '')
                  {
                    SetErrMDL('#MS_iptMontoEdit', false);
                  } 
                  if(data.error.MS_iptIdCentroCostoEdit !== undefined && data.error.MS_iptIdCentroCostoEdit != '')
                  {
                    SetErrMDL('#MS_iptCostoEstimadoEdit', true);
                  }
                  if(data.error.MS_iptComentarioEdit !== undefined && data.error.MS_iptComentarioEdit != '')
                  {
                    SetErrMDL('#MS_iptComentarioEdit', false);
                  }
                }

              if(data.status == 2)
                {
                  dataSourceSolicitudEfectivoDetalle.read();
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

              var _WGT_OS_iptCentroCostoEdit = $("#MS_iptCentroCostoEdit").kendoAutoComplete({
                dataSource: dataSourceByCentroCostoEdit,
                minLength: 3,
                dataTextField: "codigo_nombre",
                headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                        '<span>Código</span>' +
                                        '<span>Centro costo</span>' +
                                    '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
                template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                          '<span class="k-state-default"><p>#: data.nombre #</p></span>',
                select: function(e){
                  var itemSelected = this.dataItem(e.item.index());          
                  $('#MS_iptIdCentroCostoEdit').val(itemSelected['id']);          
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
                  $('#MS_iptIdCentroCostoEdit').val('');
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
                
              _WGT_OS_iptCentroCostoEdit.element.on("blur", function() {
                _WGT_OS_iptCentroCostoEdit.shouldClose = true;
                _WGT_OS_iptCentroCostoEdit.close();
                _WGT_OS_iptCentroCostoEdit.shouldClose = false;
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
            
	  // Centro de costos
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

    var _WGT_OS_iptCentroCosto = $("#MS_iptCentroCosto").kendoAutoComplete({
      dataSource: dataSourceByCentroCosto,
      minLength: 3,
      dataTextField: "codigo_nombre",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                              '<span>Código</span>' +
                              '<span>Centro costo</span>' +
                          '</div><div class="noDataMessage">No se ha encontrado el centro de costo</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                '<span class="k-state-default"><p>#: data.nombre #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());          
        $('#MS_iptIdCentroCosto').val(itemSelected['id']);          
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
        //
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
      
    _WGT_OS_iptCentroCosto.element.on("blur", function() {
      _WGT_OS_iptCentroCosto.shouldClose = true;
      _WGT_OS_iptCentroCosto.close();
      _WGT_OS_iptCentroCosto.shouldClose = false;
    });
            
      $('#MS_btnAgregarItem').click(function(e){
        e.preventDefault();

        var _MS_iptIdCentroCosto = $('#MS_iptIdCentroCosto').val();
        var _MS_iptMotivo = $('#MS_iptMotivo').val();
        var _MS_iptMonto = $('#MS_iptMonto').val();
        var _MS_iptTipo = $('#MS_iptTipo').val();
        var _MS_iptComentarioDetalle = $('#MS_iptComentarioDetalle').val();
        var _MS_iptIdSolicitudEfectivo = $('#MS_iptIdSolicitudEfectivo').val();

        $.ajax({
          method: 'POST',
          url: '/solicitudes/wsg/procesos-modificar-orden-solicitud-efectivo/agregar-item-solicitud-efectivo',
          data: 
          {          	
          	MS_iptIdCentroCosto: _MS_iptIdCentroCosto,
            MS_iptMotivo: _MS_iptMotivo,
            MS_iptMonto: _MS_iptMonto,
            MS_iptTipo: _MS_iptTipo,
            MS_iptComentarioDetalle: _MS_iptComentarioDetalle,
            MS_iptIdSolicitudEfectivo: _MS_iptIdSolicitudEfectivo
          }
        })
        .done(function(jsn){
          var rsp = $.parseJSON(jsn);

          if(rsp.status == 2)
          {
            var dataMsjAgregarItem = {message: 'El item ha sido Agregado correctamente!'};
            var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

            mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

            $('#MS_iptIdCentroCosto').val('');
                
            RtrMDL('#MS_iptMotivo', false);
            RtrMDL('#MS_iptCentroCosto', true);
            RtrMDL('#MS_iptMonto', false);
            RtrMDL('#MS_iptComentarioDetalle', false);
              
            dataSourceSolicitudEfectivoDetalle.read();
          }
          else if(rsp.status == 1)
          {
            if(rsp.error.MS_iptMotivo !== undefined && rsp.error.MS_iptMotivo != '')
            {
              SetErrMDL('#MS_iptMotivo', false);
            }
            if(rsp.error.MS_iptMonto !== undefined && rsp.error.MS_iptMonto != '')
            {
              SetErrMDL('#MS_iptMonto', false);
            }
            if(rsp.error.MS_iptTipo !== undefined && rsp.error.MS_iptTipo != '')
            {
              SetErrMDL('#MS_iptTipo', false);
            }
            if(rsp.error.MS_iptComentarioDetalle !== undefined && rsp.error.MS_iptComentarioDetalle != '')
            {
              SetErrMDL('#MS_iptComentarioDetalle', false);
            }
            if(rsp.error.MS_iptIdCentroCosto !== undefined && rsp.error.MS_iptIdCentroCosto != '')
            {
              SetErrMDL('#MS_iptCentroCosto', true);
            }
          }
        });
      });

      $('#MS_frmOrdenSolicitudEfectivo').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
            if(data.error.MS_iptPeriodoSemana !== undefined && data.error.MS_iptPeriodoSemana != '')
            {
              SetErrMDL('#MS_iptPeriodoSemana', false);
            }
            if(data.error.MS_iptLocalidad !== undefined && data.error.MS_iptLocalidad != '')
            {
              SetErrMDL('#MS_iptLocalidad', false);
            }
          }
          if (data.status == 2){
            location.href = '/#solicitudes/listado-solicitudes-efectivo';
          }
        }
      });
      
      $('#MS_btnVolver').click(function(e){
        e.preventDefault();
        location.href = '/#solicitudes/listado-solicitudes-efectivo';
      });
    }
    
  </script>
