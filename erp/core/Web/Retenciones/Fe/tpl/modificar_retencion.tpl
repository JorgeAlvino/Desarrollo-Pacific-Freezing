<form class="mdl-grid" name="frm" id="RD_frmRegistroRetencion" action="/retenciones/wsg/procesos-modificar-retencion/guardar-retencion" method="post">  
  <input id="RR_iptIdRetencion" name="RR_iptIdRetencion" type="hidden" value="{{ rsRetencion['cre_id'] }}" />
	<input id="RR_iptIdProveedor" name="RR_iptIdProveedor" type="hidden" value="{{ rsRetencion['cre_cli_id'] }}" />
	<div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Modificar  Retención
    </h4>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid-_ext">
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptEmpresa" id="RR_iptEmpresa">
            <option value="0">Seleccione...</option>
          {% for rsEmpresa in rsEmpresas %}
            <option value="{{ rsEmpresa['id'] }}"{% if rsRetencion['cre_emp_id'] == rsEmpresa['id'] %} selected="selected"{% endif %}>{{ rsEmpresa['nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RR_iptEmpresa">Empresa</label>
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptLocalidad" id="RR_iptLocalidad">
            <option value="0">Seleccione...</option>
          {% for rsLocalidad in rsLocalidades %}
            <option value="{{ rsLocalidad['loc_id'] }}"{% if rsRetencion['cre_loc_id'] == rsLocalidad['loc_id'] %} selected="selected"{% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RR_iptLocalidad">Localidad</label>
          <span class="mdl-textfield__error">Seleccione la localidad</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptProveedor" id="RR_iptProveedor" type="text" value="{{ rsRetencion['cre_cli_nro_documento'] }} - {{ rsRetencion['cre_cli_nombre'] }}">
          <label class="mdl-textfield__label" for="RR_iptProveedor">Proveedor</label>
          <span class="mdl-textfield__error">Seleccione el proveedor</span>
        </div>
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid mdl-grid-_ext">
      <div class="mdl-cell mdl-cell--4-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptSerie" id="RR_iptSerie" type="text" value="{{ rsRetencion['cre_serie'] }}">
          <label class="mdl-textfield__label" for="RR_iptSerie">Serie</label>
          <span class="mdl-textfield__error">Ingrese la serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--8-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptNumero" id="RR_iptNumero" type="text" value="{{ rsRetencion['cre_codigo'] }}">
          <label class="mdl-textfield__label" for="RR_iptNumero">Número</label>
          <span class="mdl-textfield__error">Ingrese el número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTime" name="RR_iptFechaEmision" id="RR_iptFechaEmision" type="text" value="{{ rsRetencion['cre_fecha_emision'] }}">
          <label class="mdl-textfield__label" for="RR_iptFechaEmision">Fecha de Emisión</label>
          <span class="mdl-textfield__error">Seleccione la fecha</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptTipoMoneda" id="RR_iptTipoMoneda">
          {% for tipoMoneda in rsFctTipoMoneda %}
            <option value="{{ tipoMoneda['tim_id'] }}"{% if rsRetencion['cre_tim_id_cambio'] == tipoMoneda['tim_id'] %} selected="selected"{% endif %}>{{ tipoMoneda['tim_codigo'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RR_iptTipoMoneda">Tipo Moneda Cambio</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImporteCambio" id="RR_iptImporteCambio" type="text" value="{% if rsRetencion['cre_monto_cambio'] > 0 %}{{ rsRetencion['cre_monto_cambio'] }}{% endif %}">
          <label class="mdl-textfield__label" for="RR_iptImporteCambio">Importe Tipo Cambio</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>
      
      {#<div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImporteRetenido" id="RR_iptImporteRetenido" type="text" value="{{ rsFctRetencion['cre_10_importe_retencion'] }}">
          <label class="mdl-textfield__label" for="RR_iptImporteRetenido">Importe Retenido</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImporteTotalPagado" id="RR_iptImporteTotalPagado" type="text" value="{{ rsFctRetencion['cre_11_importe_total'] }}">
          <label class="mdl-textfield__label" for="RR_iptImporteTotalPagado">Importe Total Pagado</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>#}

  	</div>
  </div>
  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
      <div class="mdl-cell mdl-cell--3-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptTipoDocumentoRelacionado" id="RR_iptTipoDocumentoRelacionado">                                      
          {% for itemTipoDocumentos in listaTipoDocumentos %}
            <option value="{{ itemTipoDocumentos['tdd_id'] }}"{% if itemTipoDocumentos['tdd_codigo'] == rsFctRetencion['cre_12_tipo_documento_relacionado'] %} selected="selected"{% endif %}>{{ itemTipoDocumentos['tdd_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="RR_iptTipoDocumentoRelacionado">Tipo Documento</label>
          <span class="mdl-textfield__error">Seleccione un tipo</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptSerieDocumentoRelacionado" id="RR_iptSerieDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_13_serie_relacionado'] }}">
          <label class="mdl-textfield__label" for="RR_iptSerieDocumentoRelacionado">Serie Documento</label>
          <span class="mdl-textfield__error">Ingrese la serie</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--3-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptNumeroDocumentoRelacionado" id="RR_iptNumeroDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_14_numero_relacionado'] }}">
          <label class="mdl-textfield__label" for="RR_iptNumeroDocumentoRelacionado">Número Documento</label>
          <span class="mdl-textfield__error">Ingrese el número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTime" name="RR_iptFechaEmisionDocumentoRelacionado" id="RR_iptFechaEmisionDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_15_fecha_emision_relacionado'] }}">
          <label class="mdl-textfield__label" for="RR_iptFechaEmisionDocumentoRelacionado">Fecha de Emisión</label>
          <span class="mdl-textfield__error">Seleccione la fecha</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImporteTotalDocumentoRelacionado" id="RR_iptImporteTotalDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_16_importe_total_relacionado'] }}">
          <label class="mdl-textfield__label" for="RR_iptImporteTotalDocumentoRelacionado">Importe Total</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTime" name="RR_iptFechaPagoDocumentoRelacionado" id="RR_iptFechaPagoDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_18_fecha_pago'] }}">
          <label class="mdl-textfield__label" for="RR_iptFechaPagoDocumentoRelacionado">Fecha de Pago</label>
          <span class="mdl-textfield__error">Seleccione la fecha</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--2-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="RR_iptNroPagoRelacionado" id="RR_iptNroPagoRelacionado">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
          </select>
          <label class="mdl-textfield__label" for="RR_iptNroPagoRelacionado">Número de pago</label>
          <span class="mdl-textfield__error">Seleccione un número</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input" name="RR_iptImportePagoDocumentoRelacionado" id="RR_iptImportePagoDocumentoRelacionado" type="text" value="{{ rsFctRetencion['cre_20_importe_pago'] }}">
          <label class="mdl-textfield__label" for="RR_iptImportePagoDocumentoRelacionado">Importe Pago</label>
          <span class="mdl-textfield__error">Ingrese el importe</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--5-col mdl-typography--text-right mdl-cell--middle">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="RR_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>        
      </div>

  	</div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--6-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-shadow--2dp">
    <div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col" id="RR_contentListadoItems">
      </div>
    </div>
  </div>

  <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
    <div class="mdl-grid mdl-grid-_ext">
      <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--4-col-phone" id="RD_cntTotalLetras">
      SON: 0/100
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--2-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong>Total Retención:</strong><h5 id="RD_cntTotalRetencion">{{ rsRetencion['cre_importe_total_retenido'] }}</h5></p>
      </div>
      <div class="mdl-cell mdl-cell--3-col mdl-cell--2-col-tablet mdl-cell--2-col-phone mdl-typography--text-right">
        <p><strong>Total al Cambio:</strong><h5 id="RD_cntTotalRetencionCambio">{{ rsRetencion['cre_monto_cambio'] }}</h5></p>
      </div>

      
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">&nbsp;</div>
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-typography--text-right">
        <button type="submit" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RD_btnGuardarCambios"> <i class="material-icons">save</i> Guardar Cambios</button>
      </div>
    </div>
  </div>

</form>

<script type="text/javascript" charset="utf-8">
  
  kendo.culture("es-PE");

  var mainDataSourceListadoRetencion = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/retenciones/wsg/procesos-modificar-retencion/listado-items/" + {{ rsRetencion['cre_id'] }} + "/",
        dataType: "jsonp",
        type:'post'
      },
      parameterMap: function (options) {
        var object = {};
        object.params = JSON.stringify($.makeArray(options));
        return object;
      }
    },
    pageSize: 100,//100
    serverPaging: true,
    serverFiltering: true,
    serverSorting: true,
    schema: {
      data: 'data',
      total: 'count',
      model: {
        id: "retencion_id",
        fields: {
          retencion_id: {type:"number", editable: false},
          item_documento_tipo_format: {type:"string", editable: false},
          item_documento_serie: {type:"string", editable: false},
          item_documento_numero: {type:"string", editable: false},
          item_fecha_emision: {type:"date", editable: false},
          item_importe_total: {type:"decimal", editable: false},
          item_monto_retenido: {type:"decimal", editable: false},
          item_importe_retencion: {type:"decimal", editable: false},
          item_fecha_pago: {type:"date", editable: false},
          item_importe_pago: {type:"decimal", editable: false}
        }
      }
    }
  });

  var grid = $("#RR_contentListadoItems").kendoGrid({    
    dataSource: mainDataSourceListadoRetencion,    
    height: 200,
    filterable: false,    
    sortable: false,    
    scrollable:true,    
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: true,
    columns: [
      { field: "", width: "60px", template: "#= tool #", sortable: false},
      { field: "item_documento_tipo_format", title: 'Tipo', width:'80px'},
      { field: "item_documento_serie", title: 'Serie', width:'80px'},
      { field: "item_documento_numero", title: 'Número', width:'100px'},
      { field: "item_fecha_emision", title: 'F. emsisión', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "item_importe_total", title: 'Imp. total', width:'100px'},
      { field: "item_importe_retencion", title: 'Monto Pago', width:'100px'},
      { field: "item_monto_retenido", title: 'Imp. Retenido', width:'100px'},
      { field: "item_fecha_pago", title: 'Fecha pago', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "item_importe_pago", title: 'Imp. pago', width:'100px'}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      
      $('.RR_lnkModificarRetencionItem').click(function(e){
        e.preventDefault();

        var _idItem = $(this).data('iditemretencion');

        MainDialog({
          tipo: 'prompt',
          titulo: 'Editar item de la retención',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptXlarge',
          contenido: {
            url: '/retenciones/wsg/procesos-modificar-retencion/editar-item',
            datos: {RR_iptIdItem: _idItem},
            success: function(){
              UpdateMDL();

              $('#RR_iptTipoMonedaEdit').val($('#RR_iptTipoMoneda').val());
              $('#RR_iptImporteCambioEdit').val($('#RR_iptImporteCambio').val());

              $('.clsDateTimeEdit').kendoDatePicker({
                format: "dd/MM/yyyy",
                culture: "es-PE",
                change: function(){
                  //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
                  
                  SetKdDtMDL('#' + this.element[0].id);
                  ClsErrMDL('#' + this.element[0].id, true, true);
                },
                open: function(e) {
                  //e.preventDefault(); //prevent popup opening
                }
              });
            },
            frmAjx: {
              idFrm: '#RD_frmEditarItemRetencion',
              success: function (jsn){
                if(jsn.status == 1)
                {
                  if(jsn.error.RR_iptTipoDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptTipoDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptTipoDocumentoRelacionadoEdit', false);
                  }
                  if(jsn.error.RR_iptSerieDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptSerieDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptSerieDocumentoRelacionadoEdit', false);
                  }
                  if(jsn.error.RR_iptNumeroDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptNumeroDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptNumeroDocumentoRelacionadoEdit', false);
                  }
                  if(jsn.error.RR_iptFechaEmisionDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptFechaEmisionDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptFechaEmisionDocumentoRelacionadoEdit', true, true);
                  }
                  if(jsn.error.RR_iptImporteTotalDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptImporteTotalDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptImporteTotalDocumentoRelacionadoEdit', false);
                  }
                  if(jsn.error.RR_iptFechaPagoDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptFechaPagoDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptFechaPagoDocumentoRelacionadoEdit', true, true);
                  }
                  if(jsn.error.RR_iptNroPagoRelacionadoEdit !== undefined && jsn.error.RR_iptNroPagoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptNroPagoRelacionadoEdit', false);
                  }
                  if(jsn.error.RR_iptImportePagoDocumentoRelacionadoEdit !== undefined && jsn.error.RR_iptImportePagoDocumentoRelacionadoEdit != '')
                  {
                    SetErrMDL('#RR_iptImportePagoDocumentoRelacionadoEdit', false);
                  }
                }
              }
            }
          },
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogPromptXlargeActualizar',
              texto: 'Actualizar',
              visible: true,
              click: function(data){
                if(data.status == 2)
                {
                  mainDataSourceListadoRetencion.read();
                  obtenerCalculos();
                }
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogPromptXlargeCancelar',
              texto: 'Cerrar'
            }
          }
        });
      });

      $('.RR_lnkEliminarRetencionItem').click(function(e){
        e.preventDefault();
        _urlPost = '/retenciones/wsg/procesos-modificar-retencion/eliminar-item/'
        _idRetencionItem = $(this).data('iditemretencion');
        _dataPost = {idRetencionItem: _idRetencionItem};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar el item de la retención?.',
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
                  mainDataSourceListadoRetencion.read();
                  obtenerCalculos();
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
  }).data("kendoGrid");

  var startPage = function(){

    var field_date = 'retencion_id';
    var operator = 'eq';
    var value_date = "{{ rsRetencion['cre_id']}}";

    mainDataSourceListadoRetencion.filter(
      [
        {field: field_date, operator: operator, value: value_date}  
      ]
    );



    var dataSourceByProveedor = new kendo.data.DataSource({
      serverFiltering: true,
      transport: {
        read: {
          url: "/retenciones/ws/lista-clientes-identificador/",
          dataType: "jsonp"
        },
        parameterMap: function (op) {            
          return { campo: op.filter.filters[0].field, valor: op.filter.filters[0].value };
        }
      }
    });

    var _WGT_RD_iptProveedor = $("#RR_iptProveedor").kendoAutoComplete({
      dataSource: dataSourceByProveedor,
      minLength: 4,
      dataTextField: "codigo_cliente",
      headerTemplate: '<div class="dropdown-header k-widget k-header">' +
                                '<span>Nro</span>' +
                                '<span>proveedor</span>' +
                            '</div><div class="noDataMessage">No se ha encontrado el proveedor</div>',
      template: '<span class="k-state-default"><p>#: data.codigo #</p></span>' +
                  '<span class="k-state-default"><p>#: data.nombre #</p></span>',
      select: function(e){
        var itemSelected = this.dataItem(e.item.index());          
        //enviarID
        $('#RR_iptIdProveedor').val(itemSelected['id']);
        //console.log(itemSelected['id']);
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
        //vaciar datos
        //$('#RR_iptProveedor').val('');
      },
      close: function(e) {
        var widget = e.sender;

        if (!widget.shouldClose && !this.dataSource.view()[0]) {
          e.preventDefault();
        }
      }
    }).data("kendoAutoComplete");
      
    _WGT_RD_iptProveedor.element.on("blur", function() {
      _WGT_RD_iptProveedor.shouldClose = true;
      _WGT_RD_iptProveedor.close();
      _WGT_RD_iptProveedor.shouldClose = false;
    });

    $('#RR_btnAgregarItem').click(function(e){
      e.preventDefault();
      $.ajax({
        method: 'POST',
        url: '/retenciones/wsg/procesos-modificar-retencion/agregar-item',
        data: {
          RR_iptIdRetencion: $('#RR_iptIdRetencion').val(),
          RR_iptTipoDocumentoRelacionado: $('#RR_iptTipoDocumentoRelacionado').val(),
          RR_iptSerieDocumentoRelacionado: $('#RR_iptSerieDocumentoRelacionado').val(),
          RR_iptNumeroDocumentoRelacionado: $('#RR_iptNumeroDocumentoRelacionado').val(),
          RR_iptFechaEmisionDocumentoRelacionado: $('#RR_iptFechaEmisionDocumentoRelacionado').val(),
          RR_iptImporteTotalDocumentoRelacionado: $('#RR_iptImporteTotalDocumentoRelacionado').val(),
          RR_iptFechaPagoDocumentoRelacionado: $('#RR_iptFechaPagoDocumentoRelacionado').val(),
          RR_iptNroPagoRelacionado: $('#RR_iptNroPagoRelacionado').val(),
          RR_iptImportePagoDocumentoRelacionado: $('#RR_iptImportePagoDocumentoRelacionado').val(),
          RR_iptTipoMoneda: $('#RR_iptTipoMoneda').val(),
          RR_iptImporteCambio: $('#RR_iptImporteCambio').val()
        }
      })
      .done(function(jsn){
        if(jsn.status == 1)
        {
          if(jsn.error.RR_iptTipoDocumentoRelacionado !== undefined && jsn.error.RR_iptTipoDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptTipoDocumentoRelacionado', false);
          }
          if(jsn.error.RR_iptSerieDocumentoRelacionado !== undefined && jsn.error.RR_iptSerieDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptSerieDocumentoRelacionado', false);
          }
          if(jsn.error.RR_iptNumeroDocumentoRelacionado !== undefined && jsn.error.RR_iptNumeroDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptNumeroDocumentoRelacionado', false);
          }
          if(jsn.error.RR_iptFechaEmisionDocumentoRelacionado !== undefined && jsn.error.RR_iptFechaEmisionDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptFechaEmisionDocumentoRelacionado', true, true);
          }
          if(jsn.error.RR_iptImporteTotalDocumentoRelacionado !== undefined && jsn.error.RR_iptImporteTotalDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptImporteTotalDocumentoRelacionado', false);
          }
          if(jsn.error.RR_iptFechaPagoDocumentoRelacionado !== undefined && jsn.error.RR_iptFechaPagoDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptFechaPagoDocumentoRelacionado', true, true);
          }
          if(jsn.error.RR_iptNroPagoRelacionado !== undefined && jsn.error.RR_iptNroPagoRelacionado != '')
          {
            SetErrMDL('#RR_iptNroPagoRelacionado', false);
          }
          if(jsn.error.RR_iptImportePagoDocumentoRelacionado !== undefined && jsn.error.RR_iptImportePagoDocumentoRelacionado != '')
          {
            SetErrMDL('#RR_iptImportePagoDocumentoRelacionado', false);
          }
          if(jsn.error.RR_iptImporteCambio !== undefined && jsn.error.RR_iptImporteCambio != '')
          {
            SetErrMDL('#RR_iptImporteCambio', false);
          }
        }
        else if(jsn.status == 2)
        {
          RtrMDL('#RR_iptTipoDocumentoRelacionado', false);
          RtrMDL('#RR_iptSerieDocumentoRelacionado', false);
          RtrMDL('#RR_iptNumeroDocumentoRelacionado', false);
          RtrMDL('#RR_iptFechaEmisionDocumentoRelacionado', true);
          RtrMDL('#RR_iptImporteTotalDocumentoRelacionado', false);
          RtrMDL('#RR_iptFechaPagoDocumentoRelacionado', true);
          RtrMDL('#RR_iptNroPagoRelacionado', false);
          RtrMDL('#RR_iptImportePagoDocumentoRelacionado', false);
          mainDataSourceListadoRetencion.read();
          obtenerCalculos();
        }
      });
    })

    obtenerCalculos();

  	$('.clsDateTime').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        
        SetKdDtMDL('#' + this.element[0].id);
        ClsErrMDL('#' + this.element[0].id, true, true);
      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

    $('#RD_frmRegistroRetencion').ajaxForm({
    	dataType: 'json',
    	success: function (data){
    		if(data.status == 1)
    		{
    			$.each(data.error, function(index, value){
    				
    				//if(index == 'RR_iptFechaEmision' || index == 'RR_iptFechaEmisionDocumentoRelacionado' || index == 'RR_iptFechaPagoDocumentoRelacionado' || index == 'RR_iptFechaRetencion' || index == 'RR_iptFechaTipoCambio')
    				if(index == 'RR_iptProveedor' || index == 'RR_iptFechaEmision')
            {
    					esKendo = true;
    					esDate = false;

              if(index == 'RR_iptFechaEmision')
              {
                esDate = true;
              }
    				}
    				else
    				{
    					esKendo = false;
    					esDate = false;
    				}

    				SetErrMDL('#' + index, esKendo, esDate);
    			});
    		}
    		else if(data.status == 2)
    		{
    			location.href = '/#retenciones/ver-retencion/' + {{ rsRetencion['cre_id']}};
    		}
    	}
    });
  }

  function obtenerCalculos()
  {
    $.ajax({
      method: 'POST',
      url: 'retenciones/wsg/procesos-modificar-retencion/calculos-totales',
      data: {idRetencion: {{ rsRetencion['cre_id']}}}
    })
    .done(function(jsn){
      
      if(jsn.status == 2)
      {
        $('#RD_cntTotalRetencion').html(jsn.data.total_retencion);
        $('#RD_cntTotalRetencionCambio').html(jsn.data.total_retencion_cambio);
        $('#RD_cntTotalLetras').html(jsn.data.total_letras);
      }
    });
  }

</script>