<form class="mdl-grid" name="frm" id="OS_frmOrdenServicio" action="/pedidos/wsg/procesos-orden-servicio/guardar-servicio" method="post">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Orden de servicios</h4>  
  </div>

    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name="OS_iptEmpresa" id="OS_iptEmpresa">
              {% for empresa in rsEmpresasEntornoTrabajo %}
                <option value="{{ empresa['emp_id'] }}" {% if empresa['emp_id'] == idEmpresaEntornoTrabajo %}selected{%else%}disabled{% endif %}>{{ empresa['emp_nombre'] }}</option>
              {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="OS_iptEmpresa">Empresa:</label>  
            <span class="mdl-textfield__error">Seleccione una Empresa</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name="OS_iptEmpresaArea" id="OS_iptEmpresaArea">
              <option value="0">Seleccione...</option>
              {% for area in rsEmpresaAreas %}
              <option value="{{ area['id'] }}" {% if area['id'] == personaEmpresaArea['ema_id'] %}selected{%else%} {% endif %}>{{ area['nombre'] }}</option>
              {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="OS_iptEmpresaArea">Área:</label>
            <span class="mdl-textfield__error">Seleccione un área</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--6-col mdl-cell--4-col-tablet mdl-cell--2-col-phone">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name=" OS_iptLocalidad" id="OS_iptLocalidad">
              <option value="0">Seleccione...</option>
            {% for rsLocalidad in rsLocalidades %}
              <option value="{{ rsLocalidad['loc_id'] }}"{% if rsRetencion['id_localidad'] == rsLocalidad['loc_id'] %} selected="selected"{% endif %}>{{ rsLocalidad['loc_nombre'] }}</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="OS_iptLocalidad">Localidad</label>
            <span class="mdl-textfield__error">Seleccione la localidad</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--12-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name="OS_iptPeriodoSemana" id="OS_iptPeriodoSemana">
              <option value="0">Seleccione una semana...</option>
            {% for itemPeriodoSemana in rsPeriodoSemanaRestantes %}
              <option value="{{ itemPeriodoSemana['pds_id'] }}">Semana N°: {{ itemPeriodoSemana['pds_numero'] }} (De {{ itemPeriodoSemana['pds_fecha_inicio_format'] }} a {{ itemPeriodoSemana['pds_fecha_fin_format'] }})</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="OS_iptPeriodoSemana">Semana de entrega del pedido</label>
            <span class="mdl-textfield__error">Seleccione una semana</span>
          </div>

          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "2"  name="OS_iptComentarioServicio" id="OS_iptComentarioServicio" ></textarea>
            <label class="mdl-textfield__label" for="OS_iptComentarioServicio">Comentario</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name="OS_iptTipo" id="OS_iptTipo">
              <option value="0">Seleccione...</option>
            {% for rsTipo in rsServiciosTipos %}
              <option value="{{ rsTipo['set_id'] }}">{{ rsTipo['set_nombre'] }}</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="OS_iptTipo">Tipo de servicio</label>
            <span class="mdl-textfield__error">Seleccione un tipo</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--6-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OS_iptNombreServicio" id="OS_iptNombreServicio" type="text">
            <label class="mdl-textfield__label" for="OS_iptNombreServicio">Servicio</label>
            <span class="mdl-textfield__error">Ingrese el servicio</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--4-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OS_iptCentroCosto" id="OS_iptCentroCosto" type="text">
            <label class="mdl-textfield__label" for="OS_iptCentroCosto">Centro de costo</label>
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>
        <!-- <div class="mdl-cell mdl-cell--2-col">          
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="OS_iptCostoEstimado" id="OS_iptCostoEstimado" type="text">
            <label class="mdl-textfield__label" for="OS_iptCostoEstimado">Costo estimado</label>
            <span class="mdl-textfield__error">Falta costo estimado</span>
          </div>
        </div> -->

        <div class="mdl-cell mdl-cell--9-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="OS_iptComentario" id="OS_iptComentario" ></textarea>
            <label class="mdl-textfield__label" for="OS_iptComentario">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="OS_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>          
          <input type="hidden" name="OS_iptIdCentroCosto" id="OS_iptIdCentroCosto" value="" />
        </div>

  			<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
        <div id="gridDetalleServicio"></div>
  			<div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
        <div class="mdl-cell mdl-cell--6-col">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="OS_btnVolver"> <i class="material-icons">undo</i>Volver</button>
        </div>
        <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
          <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Guardar servicio</button>        
        </div>

      </div>
    </div>
  </form>


  <script type="text/javascript" charset="utf-8">

    kendo.culture("es-PE");

    var dataSourceDetalleServicio = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-orden-servicio/lista-detalle-servicio/",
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
          fields: {
            tipo_servicio: {type: "string", editable: false},
            nombre_servicio: {type: "string", editable: false},
            cc_codigo: {type: "string", editable: false},
            cc_descripcion: {type: "string", editable: false}
          }
        }
      }
    });

    var grid = $("#gridDetalleServicio").kendoGrid({
      dataSource: dataSourceDetalleServicio,
      height: 300,
      sortable: true,
      pageable: {
        refresh: true,
        buttonCount: 5
      },
      columns: [
        { field: "&nbsp;", width: "80px", template: "#= tool #", sortable: false },
        { field: "tipo_servicio", title: 'Tipo', width: '180px'},
        { field: "nombre_servicio", title: 'Servicio'},
        { field: "cc_codigo", title: 'C.C. Costo', width: '120px'},
        { field: "cc_descripcion", title: 'Centro de costo'}
      ],
      dataBound: function () {
        UpdateMDL();
        $('.OS_lnkQuitarItem').click(function(e){
          e.preventDefault();
          _urlPost = $(this).attr('href');
          _idItem = $(this).data('iditem');
          _dataPost = {idItem: _idItem};
          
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
                    dataSourceDetalleServicio.read();                      
                  });
                }
              },
              cancelar: {
                idCancelar: '#BP_btnDialogCancelar'
              }
            }
          });
        });

        $('.OS_lnkEditarItem').click(function(e){
          e.preventDefault();

          _idItem = $(this).data('iditem');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Editar item del servicio',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-orden-servicio/editar-item-servicio/',
              datos: {idItem: _idItem},
              frmAjx:{
                idFrm: '#OS_frmOrdenServicioActualizarItem',
                success: function (data){
                  if (data.status == 1){
                    if(data.error.OS_iptNombreServicioEdit !== undefined && data.error.OS_iptNombreServicioEdit != '')
                    {
                      SetErrMDL('#OS_iptNombreServicioEdit', false);
                    }                    
                    if(data.error.OS_iptIdCentroCostoEdit !== undefined && data.error.OS_iptIdCentroCostoEdit != '')
                    {
                      SetErrMDL('#OS_iptCostoEstimadoEdit', true);
                    }
                    if(data.error.OS_iptComentarioEdit !== undefined && data.error.OS_iptComentarioEdit != '')
                    {
                      SetErrMDL('#OS_iptComentarioEdit', false);
                    }
                    
                  }

                  if(data.status == 2)
                  {
                    dataSourceDetalleServicio.read();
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

                var _WGT_OS_iptCentroCostoEdit = $("#OS_iptCentroCostoEdit").kendoAutoComplete({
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
                    $('#OS_iptIdCentroCostoEdit').val(itemSelected['id']);          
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
                    $('#OS_iptIdCentroCostoEdit').val('');
                  },
                  close: function(e) {
                    var widget = e.sender;

                    if (!widget.shouldClose && !this.dataSource.view()[0]) {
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

        $('.OS_lnkAdicionalesItem').click(function(e){
          e.preventDefault();

          _idItem = $(this).data('iditem');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Adjuntar datos adicionales',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-orden-servicio/adicionales-servicio-item/',
              datos: {idItem: _idItem},
              frmAjx:{
                idFrm: '#OS_frmOrdenServicioAdicionalesItem',
                success: function (data){
                  if (data.status == 1){
                    
                    
                  }

                  if(data.status == 2)
                  {
                    dataSourceDetalleServicio.read();
                  }
                }
              },
              success: function(){
                UpdateMDL();               

                $("#OS_iptImagen").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-orden-servicio/cargar-imagen/" + _idItem,
                    removeUrl: "/pedidos/wsg/procesos-orden-servicio/eliminar-imagen/" + _idItem,
                    autoUpload: true                    
                  },
                  localization: {
                    select: "Seleccione imágenes"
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
                    $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-servicio/recargar-servicio-item-lista-imagenes', {idItem: _idItem}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#OA_frmDatosAdicionales #OS_cntImagenes .k-upload-files').remove();
                      }
                    });
                  }
                });
                
                //$('.OA_btnBorrarImagen').click(function (e){
                $(document).on('click', '.OS_btnBorrarImagen', function(e){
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
                            url: '/pedidos/wsg/procesos-orden-servicio/eliminar-imagen',
                            data: {method: 'p', idItem: _idItem, nombreImagen: _nombreImagen}
                          })
                          .done(function(jsn){
                            $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-orden-servicio/recargar-servicio-item-lista-imagenes', {idItem: _idItem});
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
    }).data("kendoGrid");

    var startPage = function() {
            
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

      var _WGT_OS_iptCentroCosto = $("#OS_iptCentroCosto").kendoAutoComplete({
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
          $('#OS_iptIdCentroCosto').val(itemSelected['id']);          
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
      
      _WGT_OS_iptCentroCosto.element.on("blur", function() {
        _WGT_OS_iptCentroCosto.shouldClose = true;
        _WGT_OS_iptCentroCosto.close();
        _WGT_OS_iptCentroCosto.shouldClose = false;
      });

      $('input[name="OS_iptTipoPedido"]').click(function(e){
        var _valiptTipoPedido = $(this).val();

        if(_valiptTipoPedido == 2 || _valiptTipoPedido == 3)// urgencia o emergencia
        {
          $.get('/pedidos/wsg/procesos-orden-servicio/verificar-tipo-servicio').done(function(data){
            
            if(data.status == 1)
            {
              MainDialog({
                tipo: 'prompt',
                titulo: 'Editar motivo del servicio',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                  url: '/pedidos/wsg/procesos-orden-servicio/editar-motivo-servicio',
                  frmAjx:{
                    idFrm: '#OS_frmDescripcionUrgenciaEmergencia',
                    success: function (data){
                      if (data.status == 1){
                        if(data.error.OS_iptMotivoEdit !== undefined && data.error.OS_iptMotivoEdit != '')
                        {
                          SetErrMDL('#OS_iptMotivoEdit', false);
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
                      
                      RtrMDL('input[name="OS_iptTipoPedido"]', false);
                      SetValMDL('#OS_iptTipoPedido-1', false);
                    }
                  }
                }
              });
            }
          }, "json");
        }
      });

            
      $('#OS_btnAgregarItem').click(function(e){
        e.preventDefault();

        //var _OS_iptTipoAsignacion = $('input[name="OA_iptTipoAsignacion"]:checked').val();        
        var _OS_iptTipo = $('#OS_iptTipo').val();
        var _OS_iptIdCentroCosto = $('#OS_iptIdCentroCosto').val();
        var _OS_iptNombreServicio = $('#OS_iptNombreServicio').val();
        var _OS_iptCostoEstimado = $('#OS_iptCostoEstimado').val();
        var _OS_iptComentario = $('#OS_iptComentario').val();

        $.ajax({
          method: 'POST',
          url: '/pedidos/wsg/procesos-orden-servicio/agregar-item-servicio',
          data: {//OS_iptTipoAsignacion:_OS_iptTipoAsignacion,
                 OS_iptTipo: _OS_iptTipo,
                 OS_iptIdCentroCosto: _OS_iptIdCentroCosto,
          			 OS_iptIdCentroCosto: _OS_iptIdCentroCosto,
                 OS_iptNombreServicio: _OS_iptNombreServicio,
                 OS_iptCostoEstimado: _OS_iptCostoEstimado,
                 OS_iptComentario: _OS_iptComentario
          }
        })
        .done(function(jsn){
          var rsp = $.parseJSON(jsn);
          
          if(rsp.status == 2)
          {
            var dataMsjAgregarItem = {message: 'El item ha sido Agregado correctamente!'};            
            var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');

            mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregarItem);

            $('#OS_iptIdCentroCosto').val('');
                
            RtrMDL('#OS_iptNombreServicio', false);
            RtrMDL('#OS_iptCentroCosto', true);
            RtrMDL('#OS_iptCostoEstimado', false);
            RtrMDL('#OS_iptComentario', false);
              
            dataSourceDetalleServicio.read();
          }
          else if(rsp.status == 1)
          {
            if(rsp.error.OS_iptTipo !== undefined && rsp.error.OS_iptTipo != '')
            {
              SetErrMDL('#OS_iptTipo', false);
            }
            if(rsp.error.OS_iptNombreServicio !== undefined && rsp.error.OS_iptNombreServicio != '')
            {
              SetErrMDL('#OS_iptNombreServicio', false);
            }
            if(rsp.error.OS_iptComentario !== undefined && rsp.error.OS_iptComentario != '')
            {
              SetErrMDL('#OS_iptComentario', false);
            }
            if(rsp.error.OS_iptIdCentroCosto !== undefined && rsp.error.OS_iptIdCentroCosto != '')
            {
              SetErrMDL('#OS_iptCentroCosto', true);
            }
          }
        });
      });

      $('#OS_frmOrdenServicio').ajaxForm({
        dataType: 'json',
        success: function (data){
          if(data.status == 1)
          {
            if(data.error.OS_iptEmpresa !== undefined && data.error.OS_iptEmpresa != '')
            {
              SetErrMDL('#OS_iptEmpresa', false);
            }
            if(data.error.OS_iptEmpresaArea !== undefined && data.error.OS_iptEmpresaArea != '')
            {
              SetErrMDL('#OS_iptEmpresaArea', false);
            }
            if(data.error.OS_iptPeriodoSemana !== undefined && data.error.OS_iptPeriodoSemana != '')
            {
              SetErrMDL('#OS_iptPeriodoSemana', false);
            }
            if(data.error.OS_iptLocalidad !== undefined && data.error.OS_iptLocalidad != '')
            {
              SetErrMDL('#OS_iptLocalidad', false);
            }
            if(data.error.listaDetalleItems !== undefined && data.error.listaDetalleItems != '')
            {
              //SetErrMDL('#listaDetalleItems', false);
            }
          }
          if (data.status == 2){
            location.href = '/#pedidos/listado-servicios';
          }
        }
      });
			
      $('#OS_btnVolver').click(function(e){
        e.preventDefault();
        location.href = '/#pedidos/listado-servicios';
      });
    }
    
  </script>
