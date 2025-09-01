<div style="width: 100%; background: white; height: 100%; ">
	<div class="ui top attached tabular menu" id="menuTotal">
		<a class="item teal" data-tab="Registros"><i class="file alternate icon"></i> Registros</a>
		<a class="item right violet disabled" data-tab="Dudas"><i class="question circle outline icon"></i>&nbsp;Dudas</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="Registros" style="height: calc(100% - 46px);">
        
        <div class="ui stackable menu segment raised grid mobile only" style="margin-top: 0;">
            <a class="browse item" id="btn_submenu_registros">
                <b> Panel Registros &nbsp;&nbsp; <i class="bars icon"></i> </b>
            </a>
            
            <div class="ui popup bottom left transition hidden grid mobile only" id="popup_submenu_registros" style="max-width: 100%">
                <div class="ui fluid stackable menu" id="submenu_registros" style="margin: 0;">
                    <a class="item teal" data-tab="Contribuyente">Contribuyente&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="Retenedor">Retenedor&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="PercepcionVentaInterna">Percepcion Venta Interna&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                    <a class="item teal" data-tab="Percepcion">Percepcion&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
                </div>
            </div>
        </div>
        <div class="ui fluid stackable menu grid tablet computer only" id="submenu_registros" style="margin: 0;">
            <a class="item teal" data-tab="Contribuyente">Contribuyente&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="Retenedor">Retenedor&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="PercepcionVentaInterna">Percepcion Venta Interna&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
            <a class="item teal" data-tab="Percepcion">Percepcion&nbsp;&nbsp;&nbsp;<i class="file alternate icon"></i></a>
        </div>
		<br>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Contribuyente" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Buen Contribuyente
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoContribuyente" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Retenedor" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente Retenedor
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoRetenedor" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="PercepcionVentaInterna" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente Percepción Venta Interna
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoPercepcionVentaInterna" class=""></div>
		</div>
		<div class="ui basic bottom attached tab fluid segment" data-tab="Percepcion" style="height: calc(100% - 45px - 82px); padding: 0;">
			<h4 class="ui header">
				<i class="file alternate icon"></i>
				<div class="content">
					Agente de Percepción
					<div class="sub header">Listado</div>
				</div>
			</h4>
			<div id="ListadoPercepcion" class=""></div>
		</div>
		
	</div>
	<div class="ui bottom attached tab segment" data-tab="Dudas" style="height: calc(100% - 15%);">
        <h1>Dudas</h1>
    </div>
</div>

<div class="ui modal" id="modalRegistro" style="max-height: 100%;">
	<div class="header">
		---
	</div>
	<div class="scrolling content" style="scrollbar-gutter: stable; max-width: none;">
		---
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="save icon"></i>
			Guardar
		</div>
		<div class="ui red cancel inverted button">
			<i class="remove icon"></i>
			Cancelar
		</div>
	</div>
</div><!---->

<script type="text/javascript" charset="utf-8">

$("#toastprueba").click(function(e){
    
   $.toast('close');
    
});

$("#toastfinal").click(function(e){
    
   
    
});

var startPage = function() {

    // -------------- Datos Session - Modulo ---------------------- //
    $("#Session_Permiso").text('<?= $SessionPermiso ?>');
    $("#Session_SubModulo").text('<?= $SessionSubModulo ?>');
    $("#Session_Modulo").text('<?= $SessionModulo ?>');
    
    $('#menuTotal .item').tab({
        cache: true,
        onFirstLoad: function(tabPath, parameterArray, historyEvent){
            switch (tabPath) {
                case 'Registros':
                    $('#btn_submenu_registros').popup({
                        context: '#popup_submenu_registros',
                        position: 'bottom left',
                        hoverable  : true
                    });
                    $('#submenu_registros .item').tab({
                        onFirstLoad: function(tabPath, parameterArray, historyEvent){
                            let table = tabPath;
                            
                            switch(tabPath){
                                case 'Contribuyente':
                                    TableKendo({
                                        variable: tabPath,
                                        input: $("#ListadoContribuyente"),
                                        template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRegistro('+"'"+ tabPath+"'"+');"><i class="plus icon"></i>Subir Archivo</button>'+
                                                  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Descargar Listado</button>',
                                        url: '/documentos/wsg/procesos-padrones-sunat/get-listado',
                                        datos:{
                                            table: tabPath
                                        },
                                        fields: {
                                            id: 'pad_sunt_cont_id',
                                            fields: {
                                                pad_sunt_cont_ruc: { type: 'number' },
                                                pad_sunt_cont_nombre: { type: 'string' },
                                                pad_sunt_cont_fecha_inicio: { type: 'date' },
                                                pad_sunt_cont_resolucion: { type: 'string' },
                                                pad_sunt_cont_estado: { type: 'enums' }
                                            }
                                        },
                                        columns: [
                                            {
                                                field: 'pad_sunt_cont_ruc',
                                                title: 'Ruc',
                                                width: 200,
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ruc</div>',
                                                headerAttributes: { style: "text-align: center" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_cont_nombre',
                                                title: 'Razón Social',
                                                width: 200,
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Razón Social</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                minResizableWidth: '200px',
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_cont_fecha_inicio',
                                                title: 'A Partir Del',
                                                width: 200,
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                minResizableWidth: '200px',
                                                attributes: { style: 'text-align: center'},
                                                format: "{0:D}"
                                            },
                                            {
                                                field: 'pad_sunt_cont_resolucion',
                                                title: 'Resolución',
                                                width: 200,
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                minResizableWidth: '200px',
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            }
                                        ]
                                    });
                                    break;
                                case 'Retenedor':
                                    TableKendo({
                                        variable: tabPath,
                                        input: $("#ListadoRetenedor"),
                                        template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRegistro('+"'"+ tabPath+"'"+');"><i class="plus icon"></i>Subir Archivo</button>'+
                                                  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Descargar Listado</button>',
                                        url: '/documentos/wsg/procesos-padrones-sunat/get-listado',
                                        datos:{
                                            table: tabPath
                                        },
                                        fields: {
                                            id: 'pad_sunt_ret_id',
                                            fields: {
                                                pad_sunt_ret_ruc: { type: 'number' },
                                                pad_sunt_ret_nombre: { type: 'string' },
                                                pad_sunt_ret_fecha_inicio: { type: 'date' },
                                                pad_sunt_ret_resolucion: { type: 'string' },
                                                pad_sunt_ret_estado: { type: 'enums' }
                                            }
                                        },
                                        columns: [
                                            {
                                                field: 'pad_sunt_ret_ruc',
                                                width: 200,
                                                title: 'Ruc',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ruc</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_ret_nombre',
                                                width: 200,
                                                title: 'Razón Social',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Razón Social</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_ret_fecha_inicio',
                                                width: 200,
                                                title: 'A Partir Del',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                format: "{0:D}"
                                            },
                                            {
                                                field: 'pad_sunt_ret_resolucion',
                                                width: 200,
                                                title: 'Resolución',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            }
                                        ]
                                    });
                                    break;
                                case 'PercepcionVentaInterna':
                                    TableKendo({
                                        variable: tabPath,
                                        input: $("#ListadoPercepcionVentaInterna"),
                                        template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRegistro('+"'"+ tabPath+"'"+');"><i class="plus icon"></i>Subir Archivo</button>'+
                                                  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Descargar Listado</button>',
                                        url: '/documentos/wsg/procesos-padrones-sunat/get-listado',
                                        datos:{
                                            table: tabPath
                                        },
                                        fields: {
                                            id: 'pad_sunt_pvi_id',
                                            fields: {
                                                pad_sunt_pvi_ruc: { type: 'number' },
                                                pad_sunt_pvi_nombre: { type: 'string' },
                                                pad_sunt_pvi_fecha_inicio: { type: 'date' },
                                                pad_sunt_pvi_resolucion: { type: 'string' },
                                                pad_sunt_pvi_estado: { type: 'enums' }
                                            }
                                        },
                                        columns: [
                                            {
                                                field: 'pad_sunt_pvi_ruc',
                                                width: 200,
                                                title: 'Ruc',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ruc</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_pvi_nombre',
                                                width: 200,
                                                title: 'Razón Social',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Razón Social</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_pvi_fecha_inicio',
                                                width: 200,
                                                title: 'A Partir Del',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                format: "{0:D}"
                                            },
                                            {
                                                field: 'pad_sunt_pvi_resolucion',
                                                width: 200,
                                                title: 'Resolución',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            }
                                        ]
                                    });
                                    break;
                                case 'Percepcion':
                                    TableKendo({
                                        variable: tabPath,
                                        input: $("#ListadoPercepcion"),
                                        template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="InputsRegistro('+"'"+ tabPath+"'"+');"><i class="plus icon"></i>Subir Archivo</button>'+
                                                  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Descargar Listado</button>',
                                        url: '/documentos/wsg/procesos-padrones-sunat/get-listado',
                                        datos:{
                                            table: tabPath
                                        },
                                        fields: {
  											id: 'pad_sunt_per_id',
  											fields: {
  												pad_sunt_per_ruc: { type: 'number' },
  												pad_sunt_per_nombre: { type: 'string' },
  												pad_sunt_per_fecha_inicio: { type: 'date' },
  												pad_sunt_per_resolucion: { type: 'string' },
  												pad_sunt_per_estado: { type: 'enums' }
  											}
  										},
                                        columns: [
                                            {
                                                field: 'pad_sunt_per_ruc',
                                                width: 200,
                                                title: 'Ruc',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Ruc</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_per_nombre',
                                                width: 200,
                                                title: 'Razón Social',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Razón Social</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            },
                                            {
                                                field: 'pad_sunt_per_fecha_inicio',
                                                width: 200,
                                                title: 'A Partir Del',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">A Partir Del</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                format: "{0:D}"
                                            },
                                            {
                                                field: 'pad_sunt_per_resolucion',
                                                width: 200,
                                                title: 'Resolución',
                                                headerTemplate: '<div class="ui fluid teal basic top attached label" style="height: 100%;">Unidad</div>',
                                                headerAttributes: { style: "text-align: center;" },
                                                attributes: { style: 'text-align: center'},
                                                sortable: false
                                            }
                                        ]
                                    });
                                    break;
                            }
                        }
                    });
                    break;
            }
        }
    });
}


function InputsRegistro(_table){
    
    ModalRegistro({
        modal: {
            size: '',
            input: $("#modalRegistro"),
            title: 'Actualizar Datos: '+_table,
            approve: {
                table: _table
            }
        },
        campos: {
            File: {
                id: 'File',
                name: 'file',
                nameFile: 'pad_sunt_file_temp',
                nameName: 'pad_sunt_file_nombre',
				nameExt: 'pad_sunt_file_extencion',
				required: true,
				type: 'file',
				format: 'image',
				label: 'Subir Archivo Txt',
				error: 'Subir Archivo',
				sync: {
				    typeFile: ['.txt'],
					multiple: false
				}
            }
        }

    });
    
}


function ModalRegistro(data){
    
    let sync = {};
    
    data.modal.input.removeClass();
    data.modal.input.addClass('ui modal');
    
    if(data.modal.size){
        data.modal.input.addClass(data.modal.size);
    }
    
    data.modal.input.modal({
        allowMultiple: (data.modal.allowMultiple) ? data.modal.allowMultiple : false,
        autofocus: false,
        closable: false,
        onApprove: function(){
            
            ValidarDatos(data.modal);
            
            return false;
        }
        
    }).modal('show');
    
    data.modal.input.find('.header').text(data.modal.title);
    data.modal.input.find('.content').empty();
		
		let input = '<div class="ui form">';
		
		$.each(data.campos, function(key, element) { 
			
			if(element.cantidad){
				
				input += '<div class="'+element.cantidad+' fields">';
				
				$.each(element.inputs, function(key, element) { 
					
					if(element.type == 'file'){
						input += inputFile(element);
						sync[key+'_'+element.type] = { id: element.id, tipo: element.type, typeFile: element.sync.typeFile, multiple: element.sync.multiple };
					}
					
				});
				
				input += '</div>';
				
			}else{
				
				if(element.type == 'file'){
					input += inputFile(element);
					sync[key+'_'+element.type] = { id: element.id, tipo: element.type, typeFile: element.sync.typeFile, multiple: element.sync.multiple};
				}

				if(element.sticky == true){
						
					sync[key+'_'+element.id] = { id: element.id, sticky: element.sticky};
				}
				
			}
			
			if(element.divider == true){
				
				input += '<h4 class="ui horizontal divider header"><i class="'+element.icon+' icon"></i>'+element.title+'</h4>';
				
			}
		});
		
		input += '</div>';
			
		data.modal.input.find('.content').append(input); 
		
		if(sync != ''){
			
			$.each(sync, function(key, element) { 
				
				switch(element.tipo){
					case 'file':
						SubirArchivosTemporales($("#"+element.id), element.typeFile, element.multiple);
						break
				}
				
			});
			
		}
		
	}
	
	function ValidarDatos(data){
		
		let _datos = {};
		let valores = {};
		
		let errores = 0;
		
		data.input.find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this)[0].classList.contains('Obligatorio') == true ){
				
				$(this).closest('.field').removeClass('info');
				$(this).closest('.field').addClass('error');
			
				$(this).closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
			
				$.toast({
					class: 'error',
					message: $(this).data('error'),
					showProgress: 'bottom',
					classProgress: 'black'
				});
			
				errores++;
			
				return false;
				
			}else{
				
				if($(this).attr('type') == 'radio' && !$("input[name="+$(this).attr("name")+"]:checked").val()){
					
					$(this).closest('.card').transition({
						animation: 'glow',
						 duration  : 5000,
						allowRepeats: true
					});
				
					$.toast({
						position: 'bottom attached',
						class: 'error',
						message: $(this).data('error'),
						showProgress: 'bottom',
						classProgress: 'black'
					});
					
					errores++;
					
					return false;
					
				}
				
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
			
			if($(this)[0].classList.contains('Obligatorio') == true || $(this)[0].classList.contains('noObligatorio') == true ){
				
				if($(this).attr('type') == 'radio'){
					
					_datos[$(this).attr("name")] = $("input[name="+$(this).attr("name")+"]:checked").val();	
					
				}else{
					
					_datos[$(this).attr("name")] = $(this).val();		
					
				}
				
			}
			
		});
		
		return (errores == 0) ? RegistrarDatos(data, _datos) : false;
		
	}
	
	function RegistrarDatos(data, _datos){
		
		let toast = $.toast();
	    
        data.input.dimmer({
            displayLoader: true,
            loaderVariation: 'blue medium elastic',
            loaderText: 'Procesando archivo, un momento...',
            variation: 'inverted',
            closable: false
        }).dimmer('show');
        
       /* let timer = moment.duration(1, "seconds").timer({loop: true}, function() {
			
			$.ajax({ method: 'POST', url:  '/transportes/wsg/procesos-ruta/get-progreso'})
			.done(function(jsn){ 
				
				if(jsn.status == 2){
					
					timer.stop();
					
					
				}
			});
			
        });*/
        
        $.ajax({
			method: 'POST',
			url:  '/documentos/wsg/procesos-padrones-sunat/procesar-archivo/',
			data: {datos: JSON.stringify(_datos)}
        }).done(function(jsn){
        	
        	if(jsn.status == 1){
				
				$.toast({
					position: 'bottom attached',
					class: 'error',
					message: jsn.error,
					displayTime: 5000,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				data.input.dimmer('hide');
				
			}
			
			if(jsn.status == 2){
				
				toast = $.toast({
					position: 'top attached',
					message: '<div>',
					opacity: 0,
					progressUp: true,
					showProgress: 'top',
					classProgress: 'green',
					displayTime: jsn.count,
					pauseOnHover: false,
					closeOnClick: false,
					transition: {
						showMethod   : 'fade',
						showDuration : 0,
						hideMethod   : 'scale',
						hideDuration : 500,
						closeEasing  : 'easeOutCubic',
						closeDuration: 500,
					}
				});
				
				data.input.dimmer('get dimmer')[0].innerHTML = '<div class=\"ui loader blue medium elastic text\">Registrando datos, un momento...</div>';
				
				$.ajax({
					method: 'POST',
					url:  '/documentos/wsg/procesos-padrones-sunat/registrar-datos/',
					data: {datos: JSON.stringify(_datos), type: data.approve.table, id: data.input.find("#identificador").val()}
				}).done(function(jsn){
					
					if(jsn.status == 1){
				
						$.toast({
							position: 'bottom attached',
							class: 'error',
							message: jsn.error,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						data.input.dimmer('hide');
						
					}
			
					if(jsn.status == 2){
						
						toast.toast('destroy');
					
						$.toast({
							position: 'bottom attached',
							class: 'success',
							message: jsn.success,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
							
						});
						
						data.input.dimmer('hide');
						
						data.input.modal('hide');
						
						let tableKendo = $("#Listado"+data.approve.table).data("kendoGrid");
						tableKendo.dataSource.read();
						
					}
				});
				
			}
        	
        });
		
	}



function inputFile(data){
    
    let input = '';
		
		let clases = (data.class) ? data.class : '';
		
		clases += (data.required == false) ? ' noObligatorio' : ' Obligatorio';
		
		input += '<div class="field"><label>'+data.label+'</label>';
		
		input += '<label for="'+data.id+'" class="ui teal icon button"><i class="file icon"></i>Subir Archivo</label>';
		
		input += '<input type="file" id="'+data.id+'" name="'+data.name+'" class="ui invisible error file input" data-error="'+data.error+'" >';
		
		input += '<input type="hidden" name="'+data.nameFile+'" id="'+data.id+'_File" class="'+clases+'" data-type="'+data.format+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameName+'" id="'+data.id+'_Name" class="'+clases+'" data-error="'+data.error+'"/>';
		input += '<input type="hidden" name="'+data.nameExt+'" id="'+data.id+'_Ext" class="'+clases+'" data-error="'+data.error+'"/>';
		
		input += '<div class="ui relaxed divided list" id="list_file"></div>'
		
		input += '</div>';

		
		return input;
	}

function ExcelKendoGrid(variable){
    
    $("#Listado"+variable).data("kendoGrid").saveAsExcel();

}

function TableKendo(data){
    
    if ($("#Listado"+data.variable).data("kendoGrid")) {
        
        console.log('Ya existe el Kendo Grid '+ data.variable);
        return false;
        
    }
    
    kendo.culture("es-PE");
    
    data.input.kendoGrid({
        toolbar: [{ template: data.template }],
        excel: {
            allPages: true,
            filterable: true,
            filename: "Name.xlsx" 
        },
        excelExport: function(e) {
            var sheet = e.workbook.sheets[0];
            sheet.title = 'Registros '+data.variable;
        },
        dataSource: new kendo.data.DataSource({
            transport: {
                read: {
                    url: data.url,
                    dataType: "jsonp",
                    type:'post'
                },
                parameterMap: function(options) {
                    let object = {};
                    
                    (data.datos) ?  object.datos = JSON.stringify($.makeArray(data.datos)) : '';
                    
                    object.params = JSON.stringify($.makeArray(options));
                    _parameterMap = object;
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
                model: data.fields
            },
        }),
        detailInit: data.details,
        columns: data.columns,
        height: "100%",
        resizable: true,
        filterable: {
            messages: {
                info: "Filtrar Lista:", // sets the text on top of the Filter menu
                filter: "Filtrar", // sets the text for the "Filter" button
                clear: "Limpiar", // sets the text for the "Clear" button
                isTrue: "custom is true", // sets the text for "isTrue" radio button
                isFalse: "custom is false", // sets the text for "isFalse" radio button
                and: "Y",
                or: "O"
            },
            operators: {
                string: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    startswith: "Empieza con",
                    contains: "Contiene",
                    endswith: "Termina con"
                },
                number: {
                    eq: "Igual a",
                    neq: "No es igual a",
                    gte: "Es mayor o igual a",
                    gt: "Es mayor que",
                    lte: "Es menor o igual que",
                    lt: "Es menor que"
                },
                date: {
                    eq: "Es igual a",
                    neq: "No es igual a",
                    gte: "Es después o igual a",
                    gt: "Es después",
                    lte: "Es anterior o igual a",
                    lt: "Es anterior a"
                },
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                }
            }
        },
        groupable: {
            messages: {
                empty: "Arrastre o Seleccione"
            }
        },
        scrollable: {
            endless: true
        },
        sortable: {
            mode: "multiple",
            allowUnsort: true
        },
        pageable: {
            refresh: true,
            previousNext: false,
            numeric: false,
            messages: {
                display: '<div class="ui basic teal label">Listando {0}-{1} de {2} registros</div>',
                empty: '<div class="ui basic red label">No se encontraron registros</div>'
            }
        },
        autoBind: true,
        columnMenu: {
            autoSize: true,
            componentType: "modern",
            messages: {
                columns: "Elegir Columnas",
                filter: "Filtros",
                apply: "Aplicar",
                reset: "Limpiar",
                sortAscending: "Orden Ascendente (asc)",
                sortDescending: "Orden Descendente (desc)",
                and: "Y",
                or: "O"
            }
        },
        dataBound: function () {
            UpdateMDL();
            $('.label.icon').popup();
        }
    }).data("kendoGrid");
    
    data.input.find('table').css('min-width', '100%');
    data.input.find('.k-toolbar-item').css('width', '100%');
    
 }

function SubirArchivosTemporales(input, type, multiple){   // Recibe el input file y las filtraciones de archivo
    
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
        multiple: multiple,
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
				 
			let indice = _fileArchivoNombreUpload.indexOf(e.files[0].name);
				 
			_fileArchivoNombreUpload.splice(indice, 1);
			_fileArchivoExtUpload.splice(indice, 1);
			_fileArchivoTmp.splice(indice, 1);
				 
			$('#'+id+'_Name').val(_fileArchivoNombreUpload);
			$('#'+id+'_Ext').val(_fileArchivoExtUpload);
			$('#'+id+'_File').val(_fileArchivoTmp);
				 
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
					
				var _fileArchivoNombreUpload = 	$('#'+id+'_Name').val().split(',');
				(_fileArchivoNombreUpload != '') ? _fileArchivoNombreUpload.push(jsnFileName['nombre']) : _fileArchivoNombreUpload = jsnFileName['nombre'];
				$('#'+id+'_Name').val(_fileArchivoNombreUpload);
					
				//-------------------------------------------------Extensiones-------------------------------------------------------------------------------//
					
				var _fileArchivoExtUpload = $('#'+id+'_Ext').val().split(',');
				(_fileArchivoExtUpload != '') ? _fileArchivoExtUpload.push(jsnFileName['extencion']) : _fileArchivoExtUpload = jsnFileName['extencion'];
				$('#'+id+'_Ext').val(_fileArchivoExtUpload);
					
				//--------------------------------------------------Archivos--------------------------------------------------------------------------------//
					
				var _fileArchivoTmp = $('#'+id+'_File').val().split(',');
				(_fileArchivoTmp != '') ? _fileArchivoTmp.push(jsnFileName['file']) : _fileArchivoTmp = jsnFileName['file'];
				$('#'+id+'_File').val(_fileArchivoTmp);
					
				//------------------------------------------------------------------------------------------------------------------------------------------//
					
				/*if(type == 1){
						
				    input.parent().parent().parent().parent().find('#listaImagenes').append('<div class="ui teal link fluid card cardimagen"><div class="blurring dimmable image"><div class="ui inverted dimmer"><div class="content"><div class="center"><div class="ui red button">'+jsnFileName['nombre']+'</div></div></div></div>'+
					//'<img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c1/Google_Homepage.svg/800px-Google_Homepage.svg.png"></div></div>');
					'<img src="/svc/img/x120/tmp/php3ppcBO-20240226165319.jpeg"></div></div>');
							
					$('.cardimagen .image').dimmer({
					    on: 'ontouchstart' in document.documentElement ? 'click' : 'hover'
					});
						
				}*/
					
				$.toast({
					class: 'success',
					showIcon: 'check',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black',
					position: 'bottom right'
				});
			}
				
			if(e.operation === 'remove'){
					
				$.toast({
					class: 'warning',
					showIcon: 'trash',
					message: e.files[0].name,
					showProgress: 'bottom',
					classProgress: 'black',
					position: 'bottom right'
				});
					
			}
				
			console.log('success');
				
		}
	});
		
	$(".k-dropzone").hide(); // ocultar la dropzone donde se sube los archivos, esto se usa cuando tenemos el diseño de semantic.
}
    
    
    
</script>