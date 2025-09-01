<form class="mdl-grid" name="frm" id="MS_frmOrdenServicio" action="/pedidos/wsg/procesos-modificar-orden-servicio/actualizar-servicio" method="post">
  <input type="hidden" name="MS_iptIdServicio" value="{{ rsServicio['ser_id'] }}" id="MS_iptIdServicio">
  <div class="mdl-cell mdl-cell--12-col">   
    <h4>Orden de servicios</h4>  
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
            <select class="mdl-textfield__input" name="MS_iptPeriodoSemana" id="MS_iptPeriodoSemana">
              <option value="0">Seleccione una semana...</option>
            {% for itemPeriodoSemana in rsPeriodoSemanaRestantes %}
              <option value="{{ itemPeriodoSemana['pds_id'] }}" {% if itemPeriodoSemana['selected'] == 1 %}selected{% endif %}>Semana N°: {{ itemPeriodoSemana['pds_numero'] }} (De {{ itemPeriodoSemana['pds_fecha_inicio_format'] }} a {{ itemPeriodoSemana['pds_fecha_fin_format'] }})</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="MS_iptPeriodoSemana">Semana de entrega del pedido</label>
            <span class="mdl-textfield__error">Seleccione una semana</span>
          </div>

          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "2"  name="MS_iptComentarioServicio" id="MS_iptComentarioServicio" >{{ rsServicio['ser_comentario'] }}</textarea>
            <label class="mdl-textfield__label" for="MS_iptComentarioServicio">Comentario</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
      <div class="mdl-grid">
        <div class="mdl-cell mdl-cell--2-col mdl-cell--2-col-tablet mdl-cell--2-col-phone">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <select class="mdl-textfield__input" name="MS_iptTipo" id="MS_iptTipo">
              <option value="0">Seleccione...</option>
            {% for rsTipo in rsServiciosTipos %}
              <option value="{{ rsTipo['set_id'] }}">{{ rsTipo['set_nombre'] }}</option>
            {% endfor %}
            </select>
            <label class="mdl-textfield__label" for="MS_iptTipo">Tipo de servicio</label>
            <span class="mdl-textfield__error">Seleccione un tipo</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--5-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="MS_iptNombreServicio" id="MS_iptNombreServicio" type="text">
            <label class="mdl-textfield__label" for="MS_iptNombreServicio">Servicio</label>
            <span class="mdl-textfield__error">Ingrese el servicio</span  >
          </div>
        </div>
        <div class="mdl-cell mdl-cell--3-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="MS_iptCentroCosto" id="MS_iptCentroCosto" type="text">
            <label class="mdl-textfield__label" for="MS_iptCentroCosto">Centro de costo</label>
            <span class="mdl-textfield__error">Seleccione un centro de costo</span>
          </div>
        </div>
        <div class="mdl-cell mdl-cell--2-col">          
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
            <input class="mdl-textfield__input" name="MS_iptCostoEstimado" id="MS_iptCostoEstimado" type="text">
            <label class="mdl-textfield__label" for="MS_iptCostoEstimado">Costo estimado</label>
            <span class="mdl-textfield__error">Falta costo estimado</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--9-col">
          <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">            
            <textarea class="mdl-textfield__input" type="text" rows= "3"  name="MS_iptComentario" id="MS_iptComentario" ></textarea>
            <label class="mdl-textfield__label" for="MS_iptComentario">Comentario adicional</label>
            <span class="mdl-textfield__error">Ingrese el comentario</span>
          </div>
        </div>

        <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--middle">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--colored" id="MS_btnAgregarItem"> <i class="material-icons">add_box</i> Agregar Item</button>          
          <input type="hidden" name="MS_iptIdCentroCosto" id="MS_iptIdCentroCosto" value="" />
        </div>

        <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
        <div id="gridDetalleServicio"></div>
        <div class="mdl-cell mdl-cell--12-col">&nbsp;</div>
        <div class="mdl-cell mdl-cell--6-col">
          <button type="button" class="mdl-button mdl-js-button mdl-js-ripple-effect mdl-button--raised" id="OS_btnVolver"> <i class="material-icons">undo</i>Volver</button>
        </div>
        <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right">
          <button type="submit" class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--accent"><i class="material-icons">save</i> Actualizar servicio</button>        
        </div>
      </div>
    </div>
  </form>


  <script type="text/javascript" charset="utf-8">

    kendo.culture("es-PE");

    var dataSourceDetalleServicio = new kendo.data.DataSource({
      transport: {
        read: {
          url: "/pedidos/wsg/procesos-modificar-orden-servicio/lista-detalle-servicio/",
          dataType: "jsonp",
          type:'post',
          data: {idServicio: {{ rsServicio['ser_id']}} }
        }
      },
      pageSize: 40,
      schema: {
        data: 'data',
        total: 'count',
        model: {
          id: "id",
          fields: {
            servicio_tipo: {type: "string", editable: false},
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
        { field: "servicio_tipo", title: 'Tipo'},
        { field: "nombre_servicio", title: 'Servicio'},
        { field: "cc_codigo", title: 'C.C. Costo', width: '120px'},
        { field: "cc_descripcion", title: 'Centro de costo'}
      ],
      dataBound: function () {
        UpdateMDL();

        $('.MS_lnkQuitarItem').click(function(e){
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
                    url: '/pedidos/wsg/procesos-modificar-orden-servicio/eliminar-item-servicio',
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

        $('.MS_lnkEditarItem').click(function(e){
          e.preventDefault();

          _idItem = $(this).data('iditem');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Editar item del servicio',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-modificar-orden-servicio/editar-item-servicio/',
              datos: {idItem: _idItem},
              frmAjx:{
                idFrm: '#MS_frmOrdenServicioActualizarItem',
                success: function (data){
                  if (data.status == 1){
                    if(data.error.MS_iptNombreServicioEdit !== undefined && data.error.MS_iptNombreServicioEdit != '')
                    {
                      SetErrMDL('#MS_iptNombreServicioEdit', false);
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
                    $('#MS_iptIdCentroCostoEdit').val('');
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

        $('.MS_lnkAdicionalesItem').click(function(e){
          e.preventDefault();

          _idItem = $(this).data('iditem');

          MainDialog({
            tipo: 'prompt',
            titulo: 'Adjuntar datos adicionales',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
              url: '/pedidos/wsg/procesos-modificar-orden-servicio/adicionales-servicio-item/',
              datos: {idItem: _idItem},
              frmAjx:{
                idFrm: '#MS_frmOrdenServicioAdicionalesItem',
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

                $("#MS_iptImagen").kendoUpload({
                  async: {
                    saveUrl: "/pedidos/wsg/procesos-modificar-orden-servicio/cargar-imagen/" + _idItem,
                    removeUrl: "/pedidos/wsg/procesos-modificar-orden-servicio/eliminar-imagen/" + _idItem,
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
                    $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-modificar-orden-servicio/recargar-servicio-item-lista-imagenes', {idItem: _idItem}, function( response, status, xhr ){
                      if ( status == "success" )
                      {
                        $('#MS_frmDatosAdicionales #MS_cntImagenes .k-upload-files').remove();
                      }
                    });
                  }
                });
                
                //$('.OA_btnBorrarImagen').click(function (e){
                $(document).on('click', '.MS_btnBorrarImagen', function(e){
                  e.preventDefault();
                  /*var _idProducto = $(this).data('idproducto');
                  var _idColaborador = $(this).data('idcolaborador');*/
                  var _nombreImagen = $(this).data('nombreimagen');
                  var _idItemAdicional = $(this).data('id');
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
                            url: '/pedidos/wsg/procesos-modificar-orden-servicio/eliminar-imagen',
                            data: {method: 'p', idItem: _idItem, idItemAdicional: _idItemAdicional}
                          })
                          .done(function(jsn){
                            $('#cntTableListaImagenes').load('/pedidos/wsg/procesos-modificar-orden-servicio/recargar-servicio-item-lista-imagenes', {idItem: _idItem});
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
            
      $('#MS_btnAgregarItem').click(function(e){
        e.preventDefault();

        var _MS_iptIdCentroCosto = $('#MS_iptIdCentroCosto').val();
        var _MS_iptNombreServicio = $('#MS_iptNombreServicio').val();
        var _MS_iptCostoEstimado = $('#MS_iptCostoEstimado').val();
        var _MS_iptComentario = $('#MS_iptComentario').val();
        var _MS_iptIdServicio = $('#MS_iptIdServicio').val();

        $.ajax({
          method: 'POST',
          url: '/pedidos/wsg/procesos-modificar-orden-servicio/agregar-item-servicio',
          data: {MS_iptIdCentroCosto: _MS_iptIdCentroCosto,
                 MS_iptNombreServicio: _MS_iptNombreServicio,
                 MS_iptCostoEstimado: _MS_iptCostoEstimado,
                 MS_iptComentario: _MS_iptComentario,
                 MS_iptIdServicio: _MS_iptIdServicio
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
                
            RtrMDL('#MS_iptNombreServicio', false);
            RtrMDL('#MS_iptCentroCosto', true);
            RtrMDL('#MS_iptCostoEstimado', false);
            RtrMDL('#MS_iptComentario', false);
              
            dataSourceDetalleServicio.read();
          }
          else if(rsp.status == 1)
          {
            if(rsp.error.MS_iptNombreServicio !== undefined && rsp.error.MS_iptNombreServicio != '')
            {
              SetErrMDL('#MS_iptNombreServicio', false);
            }
            if(rsp.error.MS_iptComentario !== undefined && rsp.error.MS_iptComentario != '')
            {
              SetErrMDL('#MS_iptComentario', false);
            }
            if(rsp.error.MS_iptIdCentroCosto !== undefined && rsp.error.MS_iptIdCentroCosto != '')
            {
              SetErrMDL('#MS_iptCentroCosto', true);
            }
          }
        });
      });

      $('#MS_frmOrdenServicio').ajaxForm({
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
