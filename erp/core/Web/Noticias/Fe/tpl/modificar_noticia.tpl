<form class="mdl-grid" name="frm" id="MN_frmModificarNoticia"
    action="/noticias/wsg/procesos-modificar-noticia/modificar-noticia" method="post">

    <input type="hidden" name="RN_iptIdNoticia" id="RN_iptIdNoticia" value="{{idNoticia}}" />

    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-left">Modificar noticia</h4>
    </div>

    <div class="mdl-cell mdl-cell--6-col">
        <h4 class="mdl-typography--text-right">
            <button id="RN_btnVolverListadoNoticias" type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                <i class="material-icons">arrow_back</i>Volver
            </button>
        </h4>
    </div>

    <div
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea id="RN_iptTituloCabecera" name="RN_iptTituloCabecera" class="mdl-textfield__input"
                        type="text" rows="2">{{rsNoticia['not_titulo']}}</textarea>
                    <label class="mdl-textfield__label" for="RN_iptTituloCabecera">Título de la noticia</label>
                    <span class="mdl-textfield__error">Ingrese el titulo</span>
                </div>
            </div>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <div class="mdl-cell mdl-cell--12-col">
                <div class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label mdl-content__anchor-_ext">
                    <textarea class="mdl-textfield__input" type="text" rows="4" name="RN_iptDescripcionCabecera"
                        id="RN_iptDescripcionCabecera">{{rsNoticia['not_descripcion']}}</textarea>
                    <label class="mdl-textfield__label" for="RN_iptDescripcionCabecera">Descripción de la
                        noticia</label>
                    <span class="mdl-textfield__error">Ingrese la descripcion</span>
                </div>
            </div>
        </div>
    </div>

    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card  mdl-card-_ext mdl-shadow--2dp mdl-grid">
        <div class="mdl-grid">

            <div class="mdl-cell mdl-cell--6-col mdl-typography--text-left mdl-cell--middle">
                <button id="RN_btnAgregarItem" type="button"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                    <i class="material-icons">add_box</i> Agregar Item
                </button>
            </div>

            <div class="mdl-cell mdl-cell--6-col mdl-typography--text-right mdl-cell--middle">
                <button type="submit"
                    class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored">
                    <i class="material-icons">save</i> Guardar cambios
                </button>
            </div>

            <div id="gridListadoNoticiaDetalle"></div>
        </div>
    </div>
</form>

<script type="text/javascript" charset="utf-8">
    kendo.culture("es-PE");

    var dataSourceListadoNoticiaDetalle = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/noticias/wsg/procesos-listado-noticias/listado-noticia-detalle/{{idNoticia}}",
                dataType: "jsonp",
                type: 'post'
            }
        },
        pageSize: 40,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "id",
                fields: {
                    motivo: {type: "string", editable: false},
                    monto: {type: "enums", editable: false}
                }
            }
        }
    });

    var grid = $("#gridListadoNoticiaDetalle").kendoGrid({
        dataSource: dataSourceListadoNoticiaDetalle,
        height: 590,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5
        },
        columns: [
            { field: "&nbsp;", width: "50px", template: "#= tool #" },
            {
                field: "noticia_estado",
                title: 'Estado',
                width: '80px',
                template: "#= tpl_noticia_estado #"
            },
            { field: "noticia_tipo_nombre", title: 'Tipo noticia', width: '80px' },
            { field: "noticia_titulo", title: 'Titulo', width: '200px' },
            { field: "noticia_descripcion", title: 'Descripción', width: '650px' }
        ],
        dataBound: function() {
            UpdateMDL();

            $('.LN_linkActivarNoticiaDetalle').click(function(e) {
                e.preventDefault();
                var _idNoticiaDetalle = $(this).data('idnoticia');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por activar esta noticia. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/noticias/wsg/procesos-listado-noticias/activar-noticia-detalle',
                                    data: {
                                        idNoticiaDetalle: _idNoticiaDetalle
                                    }
                                }).done(function(jsn) {
                                    dataSourceListadoNoticiaDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LN_linkTerminarNoticiaDetalle').click(function(e) {
                e.preventDefault();
                var _idNoticiaDetalle = $(this).data('idnoticia');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por terminar esta noticia. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/noticias/wsg/procesos-listado-noticias/terminar-noticia-detalle',
                                    data: {
                                        idNoticiaDetalle: _idNoticiaDetalle
                                    }
                                }).done(function(jsn) {
                                    dataSourceListadoNoticiaDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LN_linkEliminarNoticiaDetalle').click(function(e) {
                e.preventDefault();
                var _idNoticiaDetalle = $(this).data('idnoticia');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por eliminar esta noticia. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                    method: 'POST',
                                    url: '/noticias/wsg/procesos-listado-noticias/eliminar-noticia-detalle',
                                    data: {
                                        idNoticiaDetalle: _idNoticiaDetalle
                                    }
                                }).done(function(jsn) {
                                    dataSourceListadoNoticiaDetalle.read();
                                });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });

            $('.LN_linkEditarNoticiaDetalle').click(function(e) {
                e.preventDefault();
                var _idNoticiaDetalle = $(this).data('idnoticia');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Editar ítem',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptMedium',
                    contenido: {
                        url: '/noticias/wsg/procesos-modificar-noticia/contenido-editar-noticia-detalle/',
                        datos: {
                            idItem: _idNoticiaDetalle
                        },
                        frmAjx: {
                            idFrm: '#RN_frmContenidoEditarNoticiaDetalle',
                            success: function(data) {
                                if (data.status == 1) {
                                    if (data.error.LN_iptTituloNoticia !== undefined &&
                                        data.error.LN_iptTituloNoticia != '') {
                                        SetErrMDL('#LN_iptTituloNoticia', false);
                                    }
                                    if (data.error.LN_iptDescripcionNoticia !==
                                        undefined && data.error
                                        .LN_iptDescripcionNoticia != '') {
                                        SetErrMDL('#LN_iptDescripcionNoticia', false);
                                    }
                                } else if (data.status == 2) {
                                    dataSourceListadoNoticiaDetalle.read();
                                }
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            //-----------------------------------------------------------------------------------------------------------------------------
			                $("#NI_fileAdjunto").kendoUpload({
			                  async: {
			                    saveUrl: "/noticias/wsg/procesos-registro-noticia/cargar-adjunto-item/",
			                    removeUrl: "/main/wsg/procesos-listado-helpdesk/eliminar-adjunto/",
			                    autoUpload: true                    
			                  },
			                  multiple: false,
			                  localization: {
			                    select: "Seleccione o arrastre aquí el archivo a actualizar"
			                  },
			                  select: function(e){                
			                  },
			                  success: function (e){
			                    if(e.XMLHttpRequest['response'] != '')
			                    {
			                      jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
			                      //console.log(jsnFileName);
			                      $('#NI_fileArchivoNombreUpload').val(jsnFileName['nombre']);
				                  $('#NI_fileArchivoExtUpload').val(jsnFileName['extencion']);
				                  $('#NI_fileArchivoTmp').val(jsnFileName['file']);
			                    }
			                    
			                    //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
			                  }
			                });
			                
			                
			                
			                $("#NI_btnEliminarAdjunto").click(function(e){
			                  e.preventDefault();
			
			                  var _idAdjunto = $(this).data('idadjunto');
			
			                  MainDialog({
			                    tipo: 'confirm',
			                    titulo: 'Advertencia!',
			                    contenido: '¿Desea eliminar la archivo adjunto?.',
			                    idDialog: '#BP_DialogConfirm',
			                    botones: {
			                      aceptar: {
			                        idAceptar: '#BP_btnDialogConfirmar',
			                        visible: true,
			                        click: function(){
			                          $.ajax({
			                            method: 'POST',
			                            url:  '/noticias/wsg/procesos-registro-noticia/eliminar-adjunto-item',
			                            data: {idAdjunto: _idAdjunto}
			                          })
			                          .done(function(jsn){
			                            if(jsn.status == 2)
			                            {
			                              $('#NI_cntListaArchivoAdjunto').html('');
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
                         
				   //-----------------------------------------------------------------------------------------------------------------------------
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

        $('#RN_btnAgregarItem').click(function(e) {
            e.preventDefault();

            MainDialog({
                tipo: 'prompt',
                titulo: 'Registrar item',
                tipoContenido: 'ajax',
                idDialog: '#BP_DialogPromptMedium',
                contenido: {
                    url: '/noticias/wsg/procesos-registro-noticia/contenido-registro-item/',
                    datos: {
                        idItem: {{idNoticia}},
                    },
                    frmAjx: {
                        idFrm: '#RN_frmContenidoRegistroItem',
                        success: function(data) {
                            if (data.status == 1) {
                                if (data.error.LN_iptTituloNoticia !== undefined && data.error
                                    .LN_iptTituloNoticia != '') {
                                    SetErrMDL('#LN_iptTituloNoticia', false);
                                }
                                if (data.error.LN_iptDescripcionNoticia !== undefined && data
                                    .error.LN_iptDescripcionNoticia != '') {
                                    SetErrMDL('#LN_iptDescripcionNoticia', false);
                                }
                            } else if (data.status == 2) {
                                dataSourceListadoNoticiaDetalle.read();
                            }
                        }
                    },
                    success: function() {
                        UpdateMDL();
                         //-----------------------------------------------------------------------------------------------------------------------------
                          $("#NI_fileAdjunto").kendoUpload({
						      async: {
						        saveUrl: "/noticias/wsg/procesos-registro-noticia/cargar-adjunto-item/",
						        autoUpload: true                    
						      },
						      multiple: false,
						      localization: {
						        select: "Seleccione o arrastre aquí el archivo a publicar."
						      },
						      select: function(e){				        
						      },
						      success: function (e){
				                if(e.XMLHttpRequest['response'] != '')
				                {
				                  jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);
				                  console.log(jsnFileName);
				                  $('#NI_fileArchivoNombreUpload').val(jsnFileName['nombre']);
				                  $('#NI_fileArchivoExtUpload').val(jsnFileName['extencion']);
				                  $('#NI_fileArchivoTmp').val(jsnFileName['file']);
				                }
						        
		                //$('#cntFotoCargada').load('/personas/wsg/procesos-nueva-persona/recargar-foto-tmp', {fotoNombreRandom: '{{ fotoNombreRandom }}'});
						      }
						    });
				   //-----------------------------------------------------------------------------------------------------------------------------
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

        $('#MN_frmModificarNoticia').ajaxForm({
            dataType: 'json',
            success: function(data) {
                if (data.status == 1) {
                    if (data.error.RN_iptTituloCabecera !== undefined && data.error
                        .RN_iptTituloCabecera != '') {
                        SetErrMDL('#RN_iptTituloCabecera', false);
                    }
                    if (data.error.RN_iptDescripcionCabecera !== undefined && data.error
                        .RN_iptDescripcionCabecera != '') {
                        SetErrMDL('#RN_iptDescripcionCabecera', false);
                    }
                } else if (data.status == 2) {
                    location.reload();
                }
            }
        });

        $('#RN_btnVolverListadoNoticias').click(function(e) {
            e.preventDefault();
            location.href = '/#noticias/listado-noticias';
        });
    }
</script>