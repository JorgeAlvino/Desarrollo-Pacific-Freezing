<form class="mdl-grid" name="frm" id="ER_frmRegistroEnvioRetencion" action="/retenciones/wsg/procesos-registro-envio-retencion/guardar-envio-retencion" method="post">
	<div class="mdl-cell mdl-cell--12-col">    
    <h4>
      Registro de Envio de Retención
    </h4>
  </div>
  <div class="mdl-cell mdl-cell--4-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
  	<div class="mdl-grid">
      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <select class="mdl-textfield__input" name="ER_iptEmpresa" id="ER_iptEmpresa">
          	<option value="0">Seleccione...</option>
          {% for rsEmpresa in rsEmpresas %}
            <option value="{{ rsEmpresa['emp_id'] }}"{% if idEmpresaSeleccionada == rsEmpresa['emp_id'] %} selected="selected"{% endif %}>{{ rsEmpresa['emp_nombre'] }}</option>
          {% endfor %}
          </select>
          <label class="mdl-textfield__label" for="ER_iptEmpresa">Empresa</label>
          <span class="mdl-textfield__error">Seleccione una Empresa</span>
        </div>
      </div>

      <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
        <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
          <input class="mdl-textfield__input clsDateTime" name="ER_iptFechaEnvio" id="ER_iptFechaEnvio" type="text" value="{{ rsFctRetencion['cre_4_fecha_emision'] }}">
          <label class="mdl-textfield__label" for="ER_iptFechaEnvio">Fecha de Envio</label>
          <span class="mdl-textfield__error">Seleccione la fecha de envio</span>
        </div>
      </div>
      <div class="mdl-cell mdl-cell--5-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
        <button type="button" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect" id="RR_btnVolver"> <i class="material-icons">keyboard_return</i> Retornar</button>
      </div>
      <div class="mdl-cell mdl-cell--7-col mdl-cell--8-col-tablet mdl-cell--2-col-phone">
        <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised mdl-button--accent" id="RR_btnGenerarXmlZip"> <i class="material-icons">build</i> Generar TXT y ZIP</button>
      </div>

      <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone" id="cntListadoZip">

      </div>
  	</div>
  </div>
  <div class="mdl-cell mdl-cell--8-col mdl-cell--4-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext mdl-card__minimal-height-_ext mdl-shadow--2dp">  
  	<div class="mdl-grid">
  		<div class="mdl-cell mdl-cell--12-col"> 
        <div id="gridListadoRetencion" class="k-grid-resizable-_ext"></div>
      </div>
  	</div>
  </div>
</form>

<script type="text/javascript" charset="utf-8">
  
	kendo.culture("es-PE");

  var mainDataSourceListadoRetencion = new kendo.data.DataSource({
    transport: {
      read: {
        url: "/retenciones/wsg/procesos-listado-envio-retencion/listado-retencion/",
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
          retencion_id: {editable: false},
          serie: {type:"string", editable: false},
          numero: {type:"string", editable: false},
          fecha_emision: {type:"date", editable: false},
          ruc: {type:"string", editable: false},
          razon_social: {type:"string", editable: false},
          tasa_retencion: {type:"nunber", editable: false},
          regimen: {type:"number", editable: false},
          importe_total_retenido: {type:"decimal", editable: false},
          importe_total_pagado: {type:"decimal", editable: false},
          tipo_moneda: {type:"enums", editable: false},
          fecha_registro: {type:"date", editable: false},
          hora_registro: {type:"date", editable: false},
          retencion_estado: {type:"enums", editable: false}
        }
      }
    }
  });

  var grid = $("#gridListadoRetencion").kendoGrid({    
    dataSource: mainDataSourceListadoRetencion,
    //height: 550,
    filterable: false,
    scrollable:true,    
    sortable: {
      mode: "multiple",
      allowUnsort: true
    },
    pageable: {
      refresh: true,
      buttonCount: 5,
      messages: {
        display: "Listando {0}-{1} de {2} registros"
      }
    },
    autoBind: true,
    columns: [
      { field: "serie", title: 'Serie CR', width:'100px'},
      { field: "numero", title: 'Número CR', width:'120px'},
      { field: "fecha_emision", title: 'F. Emisión CR', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "ruc", title: 'RUC', width:'120px'},
      { field: "razon_social", title: 'Razon Social', width:'300px'},
      { field: "tasa_retencion", title: 'Tasa Retención', width:'100px'},
      { field: "regimen", title: 'Regimen', width:'120px'},
      { field: "importe_total_retenido", title: 'Total Retenido Soles', width:'120px'},
      { field: "importe_total_pagado", title: 'Total Pagado Soles', width:'100px'},
      { field: "tipo_moneda", title: 'Tipo moneda', width:'120px'},
      { field: "retencion_estado", title: 'Estado', width:'100px'},
      { field: "fecha_registro", title: 'Fecha registro.', width:'120px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_registro", title: 'Hora registro', width:'100px', format:"{0:t}", filterable: false}
    ],
    editable: false,
    dataBound: function () {
      UpdateMDL();

      $('.LR_lnkEliminarRetencion').click(function(e){
        e.preventDefault();
        _urlPost = $(this).attr('href');
        _idRetencion = $(this).data('idretencion');
        _dataPost = {idRetencion: _idRetencion};        
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea eliminar la retención?.',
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
  	$('.clsDateTime').kendoDatePicker({
      format: "dd/MM/yyyy",
      culture: "es-PE",
      change: function(){
        //SetValMDL('#NP_iptFechaNacimiento',this.value(),true);
        
        SetKdDtMDL('#' + this.element[0].id);
        ClsErrMDL('#' + this.element[0].id, true, true);

        //mainDataSourceListadoRetencion.read();
        var field_date = 'fecha_emision';
        var operator = 'eq';
        var value_date = this.value();

        var field_emp = 'retencion_empresa';
        var value_emp = $('#ER_iptEmpresa').val();

        mainDataSourceListadoRetencion.transport.options.read.url = "/retenciones/wsg/procesos-listado-envio-retencion/listado-retencion/" + $('#ER_iptEmpresa').val() + '/'; 

        mainDataSourceListadoRetencion.filter(
          [
            {field: field_date, operator: operator, value: value_date},
            {field: field_emp, operator: operator, value: value_emp}
          ]
        );

      },
      open: function(e) {
        //e.preventDefault(); //prevent popup opening
      }
    });

    $('#ER_iptEmpresa').change(function(e){
      e.preventDefault();
      mainDataSourceListadoRetencion.data([]);      
    });

    $('#RR_btnGenerarXmlZip').click(function(e){
      e.preventDefault();
      
      var _idEmpresa = $('#ER_iptEmpresa').val();
      var _fechaEnvio = $('#ER_iptFechaEnvio').val();

      if(_idEmpresa != '' && _fechaEnvio != '')
      {
        $.ajax({
          method: 'POST',
          url: '/retenciones/wsg/procesos-listado-envio-retencion/registrar-envio-retencion',
          data:{idEmpresa: _idEmpresa, fechaEnvio: _fechaEnvio}
        }).done(function(jsn){          
          if(jsn.status == 2)
          {
            $('#cntListadoZip').html(jsn.data);
          }
          else
          {
            $('#cntListadoZip').html(jsn.error);
          }
        });
      }
      else
      {
        MainDialog({
          tipo: 'alert',
          titulo: 'Advertencia!',
          contenido: 'No estan definido los datos necesarios.',
          idDialog: '#BP_DialogAlert',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogAceptar',
              click: function(){
                //console.log('hizo click en aceptar');
              }            
            }
          }
        });
      }
    });
    
    $('#RR_btnVolver').click(function(e){
      e.preventDefault();

      location.href = '/#retenciones/listado-envio-retencion';
    });
  }
</script>