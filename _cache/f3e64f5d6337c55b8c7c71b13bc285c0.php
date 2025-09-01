
<div class="mdl-grid mdl-grid--no-margin_ext">

    <style>
        fieldset {
            margin-bottom: 16px !important;
        }
    </style>

    <div class="mdl-cell mdl-cell--7-col">
    	<div class="mdl-grid">
    	<div class="mdl-cell mdl-cell--3-col"></div>
    	<div class="mdl-cell mdl-cell--9-col">
	        <h4 class="mdl-typography--text-left">
	        	<h3 class="" style="text-align:center">Listado de Mis Guias de Remision</h3>
	        </h4>
	    </div>
	    </div>
    </div>
    <div class="mdl-cell mdl-cell--5-col mdl-cell--5-col-tablet mdl-cell--5-col-phone">
        <h4 class="mdl-typography--text-right">
            <button type="button"
                class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect mdl-button--colored"
                id="VD_btnVolver"> <i class="material-icons">arrow_back</i>Volver</button>
        </h4>
    </div>
    <div
        class="mdl-cell mdl-cell--9-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--3dp">
        <div class="mdl-grid mdl-grid--no-margin_ext">

            <!--<div class="mdl-cell mdl-cell--6-col mdl-cell--8-col-tablet mdl-cell--4-col-phone">
                <h4 class="mdl-typography--text-right">
                    <?= $rsDcnClaseDocumento['cdo_nombre'] ?>: <span><?= $rsDcnTipoDocumento['tdo_nombre'] ?></span>
                </h4>
            </div>-->
            <div class="mdl-grid">
				<div class="mdl-cell mdl-cell--12-col">
					<div class="mdl-cell mdl-cell--6-col">
					<!-- Expandable Textfield -->
						<form action="#">
						  <div class="mdl-textfield mdl-js-textfield mdl-textfield--expandable">
						  	
						    <label class="mdl-button mdl-js-button mdl-button--icon" for="buscarXDocumentoEmisor">
						      <i class="material-icons">search</i>
						    </label>
						    <div class="mdl-textfield__expandable-holder">
						      <input class="mdl-textfield__input" type="text" id="buscarXDocumentoEmisor">
						      <label class="mdl-textfield__label" for="sample-expandable">Expandable Input</label>
						    </div>
						  </div>
						</form>
					</div>
				</div>
				
				<div id="grid"></div>
			</div>
        </div>
	</div>
	<div class="mdl-cell mdl-cell--3-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-shadow--3dp">
		<div class="ui fluid green card">
			<div class="content">
				<h3 class="ui block aligned center header">Agregar Guia</h3>
				<div id="field_RD_iptDocumentoXml">
					<label for="NI_fileAdjunto" class="ui teal fluid icon button looping pulsating transition ">
						<i class="file icon"></i>
						Subir Xml
					</label>
					<input name="RD_iptDocumentoXml" id="RD_iptDocumentoXml" type="file" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoXml_File" id="RD_iptDocumentoXml_File" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoXml_Name" id="RD_iptDocumentoXml_Name" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoXml_Ext" id="RD_iptDocumentoXml_Ext" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoXml_Uid" id="RD_iptDocumentoXml_Uid" type="hidden" class="ui invisible error file input"/>
					<input type="hidden" name="RD_iptNombreDocumento" id="RD_iptNombreDocumento" value="" />
					<input type="hidden" name="RD_iptJsonDocumento" id="RD_iptJsonDocumento" value="" />
					<input type="hidden" name="" id="uid_file_tmp" value="" />
				</div>
		
				<div id="RD_PreviewXml" class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<h6 class="mdl-typography--text-left">Preview XML:</h6>
					<p></p>
					<input type="hidden" id="RD_infoXml">
					<input type="hidden" id="RD_code_cdr">
					<input type="hidden" id="RD_description_cdr">
				</div>
		
				<div class="mdl-cell mdl-cell--12-col mdl-cell--4-col-tablet mdl-cell--4-col-phone">
					<hr>
				</div>
		
				<div id="field_RD_iptDocumentoCdr">
					<label for="RD_iptDocumentoCdr" class="ui olive fluid icon button looping pulsating transition ">
						<i class="file icon"></i>
						Subir CDR
					</label>
					<input name="RD_iptDocumentoCdr" id="RD_iptDocumentoCdr" type="file" class="ui invisible error file input" />
					<input name="RD_iptDocumentoCdr_File" id="RD_iptDocumentoCdr_File" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoCdr_Name" id="RD_iptDocumentoCdr_Name" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoCdr_Ext" id="RD_iptDocumentoCdr_Ext" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoCdr_Uid" id="RD_iptDocumentoCdr_Uid" type="hidden" class="ui invisible error file input"/>
				</div>
			
				<h4 class="ui horizontal divider header" style="background: transparent;"></h4>
		
				<div id="field_RD_iptDocumentoPdf">
					<label for="RD_iptDocumentoPdf" class="ui red fluid icon button looping pulsating transition ">
						<i class="file icon"></i>
						Subir PDF
					</label>
					<input name="RD_iptDocumentoPdf" id="RD_iptDocumentoPdf" type="file" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoPdf_File" id="RD_iptDocumentoPdf_File" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoPdf_Name" id="RD_iptDocumentoPdf_Name" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoPdf_Ext" id="RD_iptDocumentoPdf_Ext" type="hidden" class="ui invisible error file input"/>
					<input name="RD_iptDocumentoPdf_Uid" id="RD_iptDocumentoPdf_Uid" type="hidden" class="ui invisible error file input"/>
				</div>
			
				<h4 class="ui horizontal divider header" style="background: transparent;"></h4>
				
				<div class="mdl-cell mdl-cell--12-col center-align" id="RD_InfoImportarButton" >
					<button class=" ui green button" id="btnAgregar">Agregar Nueva Guia</button>
				</div>
			</div>
		</div>	
	</div>
</div>


<script>
	
	var startPage = function() {
		
		// -------------- Datos Session - Modulo ---------------------- //
		$("#Session_Permiso").text('<?= $SessionPermiso ?>');
		$("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
		$("#Session_Modulo").text('<?= $SessionModulo ?>');
		
	}
	var _idDocumento = '<?= $rsDcnDocumento['dcu_id'] ?>';

	var dataSourceListadoGuias = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/documentos/wsg/procesos-registro-guias/listado-mis-guias/"+_idDocumento,
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
                var object = {};
                object.params = JSON.stringify($.makeArray(options));
                _parameterMap = object;
                return object;
            }
        },
        pageSize: 100,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: false,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "guir_id",
            }
        },

    });
    var gridGuias = $("#grid").kendoGrid({
        dataSource: dataSourceListadoGuias,
        height: 320,
        filterable: false,
        resizable: false,
        scrollable: true,
        sortable: true,
        autoBind: true,
        columns: [
        	{ field: "", width: "30px", template: "#= tool #", sortable: false },
            { field: "", width: "50px", template: "#= estado #",title:"Estado", sortable: false },
            { field: "", template: "#= identificador #" ,title: 'Documento', width: '50px', sortable: false, filterable: false },
           //{ field: "fecha_registro", title: 'Fecha de Registro', width: "40px", sortable: true,filterable: false },
            { field: "fecha_traslado", title: 'Fecha de Traslado', width: "40px", sortable: true, filterable: false },
            //{ field: "fecha_emision", title: 'Fecha de Emision', width: "40px", sortable: true, filterable: false },
            //{ field: "guir_emisor_ruc",title: 'Emisor RUC',width: "50px",sortable: false,filterable: false },
            { field: "guir_emisor_razon_social",title: 'Emisor Razon Social',width: "60px",sortable: false,filterable: false },
           
            
        ],
        dataBound: function() {
			UpdateMDL();
            $('.LG_previewGuia').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');

                 MainDialog({
	                tipo: 'prompt',
	                titulo: 'Vista previa de la guia',
	                tipoContenido: 'ajax',
	                idDialog: '#BP_DialogPromptMedium',
	                contenido: {
	                    url: '/documentos/wsg/procesos-registro-guias/vista-previa-guia/',
	                    datos: {idKey: _idKey},
	                    success: function() {
	                        UpdateMDL();
	                    }
	                },
	                botones: {
	                    aceptar: {
	                        idAceptar: '#BP_btnDialogPromptMediumActualizar',
	                        visible: false
	                    },
	                    cancelar: {
	                        idCancelar: '#BP_btnDialogPromptMediumCancelar'
	                    }
	                }
	            });
            });
            $('.LG_downloadGuia').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');
                $.fileDownload('/documentos/wsg/procesos-registro-guias/get-documento-xml', {
	                data:{idKey: _idKey},
	                httpMethod: "POST"
	            });
            });
             $('.LG_downloadGuiaCdr').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');
                $.fileDownload('/documentos/wsg/procesos-registro-guias/get-documento-cdr', {
	                data:{idKey: _idKey},
	                httpMethod: "POST"
	            });
            });
            $('.LG_downloadGuiaPdf').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');
                $.fileDownload('/documentos/wsg/procesos-registro-guias/get-documento-pdf', {
	                data:{idKey: _idKey},
	                httpMethod: "POST"
	            });
            });
            $('.LG_unlinkGuia').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');
                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por desasociar la guia. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-registro-guias/unlink-guia/',
                                        data: {idKey: _idKey}
                                    })
                                    .done(function(jsn) {
                                        var rsp = $.parseJSON(jsn);
                                        $('#RD_GuiaExistente').html(jsn.contenido);
                                        dataSourceListadoGuias.read();
                                    });
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogCancelar'
                        }
                    }
                });
            });
            $('.LG_eliminarGuia').click(function(e) {
                e.preventDefault();
                var _idKey = $(this).data('idkey');

                MainDialog({
                    tipo: 'confirm',
                    titulo: 'Precaución!',
                    contenido: 'Esta por eliminar la guia. ¿Desea continuar?',
                    idDialog: '#BP_DialogConfirm',
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogConfirmar',
                            visible: true,
                            click: function() {
                                $.ajax({
                                        method: 'POST',
                                        url: '/documentos/wsg/procesos-registro-guias/eliminar-guia/',
                                        data: {idKey: _idKey}
                                    })
                                    .done(function(jsn) {
                                        //var rsp = $.parseJSON(jsn);
                                        dataSourceListadoGuias.read();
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
    
    dataSourceListadoGuias.read();
    
    SubirArchivosTemporales($("#RD_iptDocumentoXml"), ['.xml']);
	
	$('#btnAgregar').click(function(e){
		
		$(this).addClass('loading');
		
		$.ajax({
                method: 'POST',
                url: '/documentos/wsg/procesos-registro-guias/agregar-guia',
                data: {
                    infoXml: $('#RD_infoXml').val(),
                    fileName: $('#RD_iptNombreDocumento').val(),
                    code_cdr: $('#RD_code_cdr').val(),
                    description_cdr: $('#RD_description_cdr').val(),
                    idDocumento: "usu",
                    _RD_iptDocumentoXml_Name : $("#RD_iptDocumentoXml_Name").val(),
                    _RD_iptDocumentoXml_File : $("#RD_iptDocumentoXml_File").val(),
                    _RD_iptDocumentoXml_Ext : $("#RD_iptDocumentoXml_Ext").val(),
                    _RD_iptDocumentoPdf_Name: $("#RD_iptDocumentoPdf_Name").val(),
                    _RD_iptDocumentoPdf_File: $("#RD_iptDocumentoPdf_File").val(),
                    _RD_iptDocumentoPdf_Ext: $("#RD_iptDocumentoPdf_Ext").val()
                }
            })
            .done(function(jsn) {
                
                if (jsn.status == 1) {
                    var _errorText = jsn.error;
					$('#RD_infoXml').val('');
					$('#RD_PreviewXml p').html("");
					$('#RD_code_cdr').val('');
					$('#RD_description_cdr').val('');
					
					let upload = $("#RD_iptDocumentoXml").data("kendoUpload");
					upload.removeFileByUid($("#RD_iptDocumentoXml_Uid").val());
					
					RemoverArchivoTemporal($("#RD_iptDocumentoXml_File").val() + '|' + $("#RD_iptDocumentoXml_Ext").val() + '|' + $("#RD_iptDocumentoXml_Name").val());
					
					let upload2 = $("#RD_iptDocumentoPdf").data("kendoUpload");
					upload2.removeFileByUid($("#RD_iptDocumentoPdf_Uid").val());
					
					RemoverArchivoTemporal($("#RD_iptDocumentoPdf_File").val() + '|' + $("#RD_iptDocumentoPdf_Ext").val() + '|' + $("#RD_iptDocumentoPdf_Name").val());
					
					$("#RD_iptDocumentoXml_Name").val('');
					$("#RD_iptDocumentoXml_File").val('');
					$("#RD_iptDocumentoXml_Ext").val('');
					$("#RD_iptDocumentoXml_Uid").val('');
					$("#RD_iptDocumentoPdf_Name").val('');
                	$("#RD_iptDocumentoPdf_File").val('');
                    $("#RD_iptDocumentoPdf_Ext").val('');
                    $("#RD_iptDocumentoPdf_Uid").val('');
					
					let upload3 = $("#RD_iptDocumentoCdr").data("kendoUpload");
					upload3.clearAllFiles();
					
					$.toast({
						class: 'error',
						message: jsn.error,
						showProgress: 'bottom',
						classProgress: 'black',
						position: 'bottom attached',
						displayTime: 10000,
					});
					
					$("#btnAgregar").removeClass('loading');		
					
                } else if (jsn.status == 2) {
                    var dataMsjAgregar = {message: 'Se agrego correctamente!'};            
                    var mainSnackBarContainer = document.querySelector('#BP_MainSnackBar');
                    mainSnackBarContainer.MaterialSnackbar.showSnackbar(dataMsjAgregar);
                    
                    $.toast({
                    	class: 'success',
                    	showIcon: 'check',
                    	message: 'Se registro correctamente',
                    	showProgress: 'bottom',
                    	classProgress: 'black'
                    });
				
					$('#RD_infoXml').val('');
					$('#RD_PreviewXml p').html("");
					$('#RD_code_cdr').val('');
					$('#RD_description_cdr').val('');
	
					var upload1 = $("#RD_iptDocumentoXml").data("kendoUpload");
					upload1.clearAllFiles();
					
					$("#RD_iptDocumentoXml_Name").val('');
					$("#RD_iptDocumentoXml_File").val('');
					$("#RD_iptDocumentoXml_Ext").val('');
					$("#RD_iptDocumentoXml_Uid").val('');
					$("#RD_iptDocumentoPdf_Name").val('');
                	$("#RD_iptDocumentoPdf_File").val('');
                    $("#RD_iptDocumentoPdf_Ext").val('');
                    $("#RD_iptDocumentoPdf_Uid").val('');
					
					var upload2 = $("#RD_iptDocumentoCdr").data("kendoUpload");
					upload2.clearAllFiles();
					var upload3 = $("#RD_iptDocumentoPdf").data("kendoUpload");
					upload3.clearAllFiles();
					
					dataSourceListadoGuias.read();
					
					$("#btnAgregar").removeClass('loading');
                }
                
            });
	});
	
	
	$('#VD_btnVolver').click(function(e){
		location.href = '/#documentos/ver-orden/' + _idDocumento;
	});
	$(document).on("change", "#buscarXDocumentoEmisor", function () {
    	alert(this.value);
	});
	
	SubirArchivosTemporales($("#RD_iptDocumentoCdr"), ['.xml']);
	
	SubirArchivosTemporales($("#RD_iptDocumentoPdf"), ['.pdf']);
	
function SubirArchivosTemporales(input, type, list){   // Recibe el input file y las filtraciones de archivo
	
	var extensions = [
		[],									// Valor "0" Sin filtros que acepte cualquier tipo de archivos
		[".jpg",".png", ".jpeg"],			// Valor "1" Filtro Extensiones Imagenes
		[".pdf", ".xml", ".doc", ".xlsx"]	// Valor "2" Filtro Extensiones Archivos
	];
	
	const id = input.attr('id');
	
	input.kendoUpload({
		async: {
			saveUrl: "/main/wsg/procesos-subir-archivos/cargar-archivos/",				// Ruta donde se procesa y se carga el archivo
			removeUrl: "/main/wsg/procesos-subir-archivos/remover-archivos/",				// Ruta donde se remueve el archivo
			autoUpload: true                    
		},
		validation: {
			allowedExtensions: type,	// Extensiones permitidos segun el valor de la variable "type"
		},
		multiple: false,
		dropZone: input.parent(),
		localization: {
			select: "Seleccione o arrastre aquí el archivo a actualizar.",
			uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
			invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+ type,
			uploadSuccess: "Se cargó con exito."
		},
		clear: function(e){
			console.log('clear');
		},
		error: function(e){
			console.log('error');
		},
		select: function(e){
			console.log('select');
		},
		remove: function(e){

			 let _fileArchivoNombreUpload = $('#'+id+'_Name').val().split(',');
			 let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
			 let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
			 let _fileArchivoUid = $('#'+id+'_Uid').val().split(',');
			 
			 let indice = _fileArchivoNombreUpload.indexOf(e.files[0].name);
			 
			 RemoverArchivoTemporal(_fileArchivoTmp+'|'+_fileArchivoExtUpload+'|'+_fileArchivoNombreUpload);
			 
			 _fileArchivoNombreUpload.splice(indice, 1);
			 _fileArchivoExtUpload.splice(indice, 1);
			 _fileArchivoTmp.splice(indice, 1);
			 _fileArchivoUid.splice(indice, 1);
			 
			 $('#'+id+'_Name').val(_fileArchivoNombreUpload);
			 $('#'+id+'_Ext').val(_fileArchivoExtUpload);
			 $('#'+id+'_File').val(_fileArchivoTmp);
			 $('#'+id+'_Uid').val(_fileArchivoUid);
			 
			 $('#RD_infoXml').val('');
			 $('#RD_PreviewXml p').html("");
			 $('#RD_code_cdr').val('');
			 $('#RD_description_cdr').val('');
			 //$("#uid_file_tmp").val('');

			 console.log('remove');
			 
		},
		upload: function(e){
			console.log('upload');
		},
		pause: function(e){
			console.log('pause');
		},
		complete: function(e){
			console.log('complete');
		},
		success: function (e){

			
			if(e.operation === 'upload'){
				
				let jsnFileName = JSON.parse(e.XMLHttpRequest['responseText']);

				//-------------------------------------------------Nombres----------------------------------------------------------------------------------//
				
				let _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
				
				(_fileArchivoNombreUpload != '') ? _fileArchivoNombreUpload.push(jsnFileName['nombre']) : _fileArchivoNombreUpload = jsnFileName['nombre'];
				
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
				
				//-------------------------------------------------Extensiones-------------------------------------------------------------------------------//
				
				let _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
				
				(_fileArchivoExtUpload != '') ? _fileArchivoExtUpload.push(jsnFileName['extencion']) : _fileArchivoExtUpload = jsnFileName['extencion'];
				
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
				
				//--------------------------------------------------Archivos--------------------------------------------------------------------------------//
				
				let _fileArchivoTmp = $('#'+id+'_File').val().split(',');
				
				(_fileArchivoTmp != '') ? _fileArchivoTmp.push(jsnFileName['file']) : _fileArchivoTmp = jsnFileName['file'];
				
				$('#'+id+'_File').val(_fileArchivoTmp);
				
				//-----------------------------------------------------Uid----------------------------------------------------------------------------------//
				
				let _fileArchivoUid = $('#'+id+'_Uid').val().split(',');
				
				(_fileArchivoUid != '') ? _fileArchivoUid.push(e.files[0].uid) : _fileArchivoUid = e.files[0].uid;
				
				$('#'+id+'_Uid').val(_fileArchivoUid);
				
				//-----------------------------------------------------------------------------------------------------------------------------------------//
				
				$.toast({
					class: 'success',
					showIcon: 'check',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				if(_fileArchivoExtUpload == 'xml'){
					
					$.ajax({
						method: 'POST',
						url: '/documentos/wsg/procesos-registro-guias/procesar-documento-xml',
						data: { 
							fileArchivoNombreUpload : _fileArchivoNombreUpload,
							fileArchivoExtUpload : _fileArchivoExtUpload,
							fileArchivoTmp : _fileArchivoTmp
						}
					}).done(function(jsn) {
					
						if (jsn.status == 2) {
						
							var jsnDoc = jsn.documento;
							var html = "<b>Serie:</b> "+jsnDoc.serie+
										"<br><b>Numero:</b> "+jsnDoc.numero+
										"<br><b>Emisor:</b> "+jsnDoc.company.razonSocial;
							if(jsnDoc.tipoDoc=='09'){
								if(jsnDoc.destinatario != null){
									html+="<br><b>Destinatario:</b> "+jsnDoc.destinatario.rznSocial;
								}
							}else{
								html+="<br><b>GUIA DE TRANSPORTISTA</b> ";
							}
						
							$('#RD_PreviewXml p').html(html)
						
							$('#RD_infoXml').val(jsn.json);
							$('#RD_iptNombreDocumento').val(jsn.documento.file);
							//$("#uid_file_tmp").val(e.files[0].uid);
						} else if (jsn.status == 1) {
						
							$.toast({
								class: 'error',
								message: jsn.error,
								showProgress: 'bottom',
								classProgress: 'black',
								position: 'bottom attached',
								displayTime: 10000,
							});
						
							var upload = $("#RD_iptDocumentoXml").data("kendoUpload");
							upload.removeFileByUid(e.files[0].uid);
						}
						
					});
					
				}
				
			}
			
			if(e.operation === 'remove'){
				
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			console.log('success');
			
		}
	});
	
	$(".k-dropzone").hide(); // ocultar la dropzone donde se sube los archivos, esto se usa cuando tenemos el diseño de semantic.
}


function RemoverArchivoTemporal(file){
	
	console.log(file);
	
	$.ajax({
		method: 'POST',
		url: '/main/wsg/procesos-subir-archivos/borrar-archivo',
		data: {archivo: file}
		
	}).done(function(jsn) {
		
	});
	
}
</script>