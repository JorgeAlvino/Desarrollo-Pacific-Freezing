<div class="mdl-grid mdl-grid--no-spacing">
    <div class="mdl-cell mdl-cell--12-col">
        <div class="mdl-cell mdl-cell--12-col">
           <!-- <h4>Listado de Tareas</h4>-->
        </div>
    </div>

   <div class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card-_ext" style="background: transparent; border: solid 1px transparent;"> 
        <div class="mdl-grid" style="justify-content: center; ">
            <div class="mdl-cell mdl-cell--12-col graybox" style="box-shadow: 0px 5px 5px 10px lightblue; border: double 5px white;">
                <div id="gridListadoTareasPersonales" class="k-grid-resizable-_ext"></div>
            </div>
        </div>
    </div>

</div>


<script type="text/x-kendo-template" id="tplTools">


	<div class="mdl-layout mdl-js-layout mdl-layout--fixed-header" id="div_filter_icon">
	  <header class="mdl-layout__header" id="filter_icon">
	  </header>
	  <div class="mdl-layout__drawer">
	    <span class="mdl-layout-title">Filtros</span>
	    <nav class="mdl-navigation" id="nav-filter" style="border:none; background:transparent; box-shadow: none;">
	      <div class="mdl-navigation__link" style="margin-left:-30px;">
	    	<label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-documento-nuevo">
	    		<input type="checkbox" id="switch-documento-nuevo" class="mdl-switch__input" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkDocumentoNuevo != false) { ?> checked <?php } ?>>
	    		<span class="mdl-switch__label">Documentos Nuevos</span>
			</label>
          </div>
          <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-documento">
					<input type="checkbox" id="switch-documento" class="mdl-switch__input"  onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkDocumento != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Documentos</span>
				</label>
            </div>
          <div class="mdl-navigation__link" style="margin-left:-30px;">
           <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-fondo">
			<input type="checkbox" id="switch-fondo" class="mdl-switch__input"  onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkFondo != false) { ?> checked <?php } ?>>
				<span class="mdl-switch__label">Fondos</span>
			</label>
           </div>
           <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-orden-pago">
					<input type="checkbox" id="switch-orden-pago" class="mdl-switch__input"  onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkOrdenPago != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Pagos</span>
				</label>
            </div>
            <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-aviso">
					<input type="checkbox" id="switch-aviso" class="mdl-switch__input"  onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkAviso != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Avisos</span>
				</label>
            </div>
            <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-pedido">
					<input type="checkbox" id="switch-pedido" class="mdl-switch__input"  onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkPedido != false) { ?> checked <?php } ?> disabled>
					<span class="mdl-switch__label">Pedidos</span>
				</label>
            </div>
            <div class="" style="margin-left:-30px;">
            	<hr>
            </div>
             <div class="mdl-navigation__link" style="margin-left:-30px;">
            	Estado:
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-pendiente">
					<input type="checkbox" id="switch-pendiente" class="mdl-switch__input" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkPendiente != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Pendientes</span>
				</label>
            </div>
            <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-completo">
					<input type="checkbox" id="switch-completo" class="mdl-switch__input" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkCompleto != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Completos</span>
				</label>
            </div>
            <div class="" style="margin-left:-30px;">
            	<hr>
            </div>
            <div class="mdl-navigation__link" style="margin-left:-30px;">
            Extra:
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-importante">
					<input type="checkbox" id="switch-importante" class="mdl-switch__input" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkImportante != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Importantes</span>
				</label>
            </div>
            <div class="mdl-navigation__link" style="margin-left:-30px;">
                 <label class="mdl-switch mdl-js-switch mdl-js-ripple-effect" for="switch-eliminado">
					<input type="checkbox" id="switch-eliminado" class="mdl-switch__input" onchange="mainDataSourceListadoTareasPersonales.read();" <?php if ($filters->_checkEliminado != false) { ?> checked <?php } ?>>
					<span class="mdl-switch__label">Eliminados</span>
				</label>
            </div>
            <div class="" style="margin-left:-30px;">
            	<hr>
            </div>

            <?php foreach ($rsTags as $tag) { ?>
            <div class="mdl-navigation__link" style="margin-left:-30px;" id="div_label_switch-<?= $tag['tart_id'] ?>">
				<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect label_switch-<?= $tag['tart_id'] ?>" for="switch-<?= $tag['tart_id'] ?>">
					<input type="radio" id="switch-<?= $tag['tart_id'] ?>" class="mdl-radio__button" name="tag" value="<?= $tag['tart_id'] ?>" onchange="mainDataSourceListadoTareasPersonales.read();" onclick="tags($(this));" <?php if ($filters->_checkTag == $tag['tart_id']) { ?> checked <?php } ?>>
					<span class="mdl-radio__label"><?= $tag['tart_descripcion'] ?></span>
				</label>
            </div>
            <?php } ?>
	    </nav>
	  </div>
	</div>


    
    <div class="mdl-grid" style="justify-content: left; ">
    		<div class="mdl-cell mdl-cell--1-col graybox" >

            </div>
            <div class="mdl-cell mdl-cell--9-col graybox" >
               <h1>  Procesos del sistema </h1>
            </div>
            
    		<div class="mdl-cell mdl-cell--1-col graybox" style="text-align:right;">
    		
    		</div>
    		<div class="mdl-cell mdl-cell--1-col graybox" style="text-align:right;">
    		
    			<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect" for="switch-automatico" id="label_switch-automatico">
    				<div class="mdl-spinner mdl-js-spinner" id="loading-automatico"></div>
					<input type="checkbox" id="switch-automatico" class="mdl-icon-toggle__input">
					<i class="mdl-icon-toggle__label material-icons">autorenew</i>
					
				</label>
    			
    		</div>
    		
    		<div class="mdl-cell mdl-cell--2-col graybox">
    			
				<label class="mdl-checkbox mdl-js-checkbox mdl-js-ripple-effect" style="width: 20px" for="check_" id="label_check_">
					<input type="checkbox" id="check_" class="mdl-checkbox__input check_" onclick="checkSeleccion($(this));" disabled>
					<span class="mdl-checkbox__label"></span>
				</label>
				<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="star_add" id="label_star_add">
					<input type="checkbox" id="star_add" class="mdl-icon-toggle__input" onclick="addStar($(this));">
					<i class="mdl-icon-toggle__label material-icons" id="icon_star_add">star_outline</i>
				</label>
				<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="star_delete" id="label_star_delete">
					<input type="checkbox" id="star_delete" class="mdl-icon-toggle__input" onclick="deleteStar($(this));">
					<i class="mdl-icon-toggle__label material-icons" id="icon_star_delete">star_half</i>
				</label>
				<label class="mdl-icon-toggle mdl-js-icon-toggle mdl-js-ripple-effect hidden" for="delete" id="label_delete">
					<input type="checkbox" id="delete" class="mdl-icon-toggle__input" onclick="deleteTarea($(this));">
					<i class="mdl-icon-toggle__label material-icons" id="icon_delete">delete_outline</i>
				</label>
				
				<button id="listTags" class="mdl-button mdl-js-button mdl-button--icon hidden">
					<i class="material-icons">bookmarks</i>
				</button>

				<ul class="mdl-menu mdl-js-menu mdl-js-ripple-effect" for="listTags" id="ulTags" style="max-height: 500px; overflow: auto; heigth: 500px;">
			
				  <li class="mdl-menu__item">
					<button class="mdl-button mdl-js-button mdl-button--primary mdl-menu__item" id="btn_CrearNuevoTag">
						<i class="material-icons">add</i>Nuevo Tag
					</button>
				  </li>
				  <li class="mdl-menu__item">
					<button class="mdl-button mdl-js-button mdl-button--primary mdl-menu__item" id="btn_EliminarTag">
						<i class="material-icons">label_off</i>Eliminar Tag
					</button>
				  </li>
				  <hr>
				  <?php foreach ($rsTags as $tag) { ?>
					  <li class="mdl-menu__item" id="li_tag<?= $tag['tart_id'] ?>">
						<button class="mdl-button mdl-js-button mdl-menu__item" data-id="<?= $tag['tart_id'] ?>" id="tag<?= $tag['tart_id'] ?>"  onclick="addTag($(this));">
							<i class="material-icons">label</i> <?= $tag['tart_descripcion'] ?>
						</button>
					  </li>
				  <?php } ?>
				</ul>
    		</div>
    		 
    		
    		
    		<div class="mdl-cell mdl-cell--9-col graybox">
    			
    			
    		</div>
    		
    		<div class="mdl-cell mdl-cell--1-col graybox" >
                <button class="mdl-button mdl-js-button mdl-button--raised mdl-button--colored" id="btn_CrearNuevaTarea">
					<i class="material-icons">add</i>Nuevo
				</button>
            </div>
    </div>
    
    <div id="loading" class="mdl-progress mdl-js-progress mdl-progress__indeterminate" style="width:100%; margin-bottom:-5px;"></div>
    
</script>



<script type="text/javascript" charset="utf-8">

	var auto = 1;
	var filter = 0;
	var valtag = '<?= $filters->_checkTag ?>';

//------------------------------------------------------------------------------------------------------------------//

kendo.culture("es-PE");

    var mainDataSourceListadoTareasPersonales = new kendo.data.DataSource({
        transport: {
            read: {
                url: "/tareas/wsg/procesos-listado-tareas/listado-tareas/",
                dataType: "jsonp",
                type: 'post'
            },
            parameterMap: function(options) {
            	if(auto != 0){
					$("#loading").addClass('mdl-progress');	
				}
				
				$("#check_").prop('checked',false);
    			$("#label_check_").removeClass('is-checked');
    			$("#label_star_add").addClass("hidden");
    			$("#label_star_delete").addClass("hidden");
	   			$("#label_delete").addClass("hidden");
	   			$("#listTags").addClass("hidden");
				
				var object = {};
				
				options._checkDocumentoNuevo = $('#switch-documento-nuevo').prop('checked');
				options._checkDocumento = $('#switch-documento').prop('checked');
                options._checkFondo =  $('#switch-fondo').prop('checked');
                options._checkOrdenPago = $('#switch-orden-pago').prop('checked');
                options._checkAviso = $("#switch-aviso").prop('checked');
                options._checkTag = $('input:radio[name=tag]:checked').val();
                options._checkPendiente = $('#switch-pendiente').prop('checked');
                options._checkCompleto = $('#switch-completo').prop('checked');
                options._checkImportante = $('#switch-importante').prop('checked');
                options._checkEliminado = $('#switch-eliminado').prop('checked');
                
                if(filter == 0){
	                	object.params = JSON.stringify($.makeArray(<?= $filterstring ?>)); 
	                	filter = 1;
                }else{
                	
                	object.params = JSON.stringify($.makeArray(options));
                
                }
                return object;
                
            }
        },
        pageSize: 50,
        serverPaging: true,
        serverFiltering: true,
        serverSorting: true,
        schema: {
            data: 'data',
            total: 'count',
            model: {
                id: "idtarea",
                fields: {
                    estado: {type: "enums", editable: false},
                    periodo: {type: "enums", editable: false},
                    semana: {type: "string", editable: false},
                    codigo: {type: "string", editable: false},
                    empresa: {type: "enums", editable: false},
                    localidad: {type: "enums", editable: false},
                    area: {type: "string", editable: false},
                    tipo_pago: {type: "enums", editable: false},
                    forma_pago: {type: "enums", editable: false},
                    tipo_moneda: {type: "enums", editable: false},
                    f_registro: {type: "date", editable: false},
                    f_completo: {type: "string", editable: false},
                    f_vencido: {type: "date", editable: false},
                    f_creacion: {type: "date", editable: false},
                    h_registro: {type: "date", editable: false},
                    motivo_fondo: {type: "string", editable: false},
                }
            }
        },
        <?php if ($params != '') { ?>
        <?php if ($params['page'] != '') { ?>
        page: <?= $params['page'] ?>,
        <?php } ?>
        <?php if ($params['sort'] != '') { ?>
        sort: <?= $params['sort'] ?>,
        <?php } ?>
        <?php if ($params['filter'] != '') { ?>
        filter: <?= $params['filter'] ?>,
        <?php } ?>
        <?php } ?>
    });

    var grid2 = $("#gridListadoTareasPersonales").kendoGrid({
        toolbar: kendo.template($("#tplTools").html()),
        dataSource: mainDataSourceListadoTareasPersonales,
        filterable: {
            messages: {
                info: "Filtrar Lista:",
                filter: "Filtrar",
                clear: "Limpiar",
                isTrue: "custom is true",
                isFalse: "custom is false",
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
                    /*eq: "Es igual a",
                    neq: "No es igual a",*/
                    gte: "Es después o igual a",
                    gt: "Es después",
                    lte: "Es anterior o igual a",
                    lt: "Es anterior a"
                },
                enums: {
                    eq: "Es igual a",
                    neq: "No es igual a"
                },
            }
        },
        scrollable: true,
        sortable: false,
        pageable: {
            refresh: true,
            buttonCount: 5,
            messages: {
                display: "Listando {0}-{1} de {2} registros"
            }
        },
        autoBind: true,
        columns: [
			{ field: "", template: "#= seleccion #", width:"30px", sortable: false },
			{ field: "", template: "#= importante #", width:"30px", sortable: false },
			
			{
                title: "Codigo",
                headerAttributes: { style: "text-align: center; color: #B89B53; font-weight: bold;" },
                columns: [{
                        field: "idTareaItem",
                        title: 'Codigo',
                        width: '100px',
                        filterable: true,
                        attributes: { style: 'color: darkblue; text-align: center;' }
                    },
                    {
                        field: "idTareaSubItem",
                        title: 'Sub Codigo',
                        width: '100px',
                        filterable: true,
                        attributes: { style: 'color: darkviolet; text-align: center;' }
                    },
                ]
            },
			
            { field: "", template: "#= creador #", width: '250px', filterable: true },
            { field: "", template: "#= detalle #", sortable: false },
            { field: "f_creacion", title: '', format:"{0:dd MMM - h:mm:ss tt}",width:"150px", filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt",
						size: "lg"
            		})
            	}
            } , headerTemplate: () => "<i class='material-icons' style='color: blue;'>add_circle_outline</i>"}, 
            { field: "empresa", template: "#= empresa #" , width:"200px", sortable: true, filterable: {ui: EmpresasPersonaFiltro},headerTemplate: () => "<i class='material-icons' style='color:transparent;'>add_circle_outline</i>"},
            { field: "localidad", title: " ", width: '100px', headerTemplate: () => "<i class='material-icons' style='color:transparent;'>add_circle_outline</i>",
            filterable:{
            	ui: function(element){
            		element.kendoDropDownList({
            			dataSource: [{ value: 1, text: "Lima" }, { value: 2, text: "Paita" },{ value: 3, text: "Sullana"}, {value: 4 , text:"chalacala"}],
            			optionLabel: "--Select--",
            			dataTextField: "text",
            			dataValueField: "value"
            		});
            	}
            }},
            { field: "", template: "#= accion #", width:"310px", sortable: false },
            { field: "", template: "#= f_completo #", width:"150px", sortable: false , headerTemplate: () => "<i class='material-icons' style='color: green;'>check_circle_outline</i>"},
            /*{ field: "f_completo", title: ' ', format:"{0:dd MMM - h:mm:ss tt}",width:"150px", filterable: {
            	ui:function(element){
            		element.kendoDateTimePicker({
            			culture: "es-PE",
						format: "dd/MM/yyyy hh:mm:ss tt",
						timeFormat: "hh:mm:ss tt"
            		})
            	}
            } , headerTemplate: () => "<i class='material-icons' style='color: green;'>check_circle_outline</i>"},*/
            //{ field: "res", title: ' ',width:"150px", headerTemplate: () => "<i class='material-icons' style='color: red;'>error_outline</i>"},
            

        ],
        editable: false,
        dataBound: function(e) {
            UpdateMDL();
            
            if(auto != 0){
				$("#loading").removeClass('mdl-progress');	
			}
			
			$("#check_").prop('disabled',false);
    		$("#label_check_").removeClass('is-disabled');
    		$("#listTags").prop('disabled',false);
    		$("#star_add").prop('disabled',false);
    		$("#label_star_add").removeClass('is-disabled');
    		$("#star_delete").prop('disabled',false);
    		$("#label_star_delete").removeClass('is-disabled');
    		$("#delete").prop('disabled',false);
    		$("#label_delete").removeClass('is-disabled');
    		
    		$("#label_switch-automatico").removeClass('is-disabled');
	        $("#switch-automatico").prop('disabled',false);
    	
            
        }
    }).data("kendoGrid");
    
    
    function val(data){
		
		var color = data.data('color');
		
		if(data.val() == '0'){
			data.val('1');
		}else{
			data.val('0');
		}
		
		if(data.hasClass('mdl-color-'+color+'-box')){
			
			data.removeClass('mdl-color-'+color+'-box');
			data[0].getElementsByClassName('mdl-chip__text')[0].classList.remove('mdl-text-status-box');
			
			
		}else{
			
			data.addClass('mdl-color-'+color+'-box');
			data[0].getElementsByClassName('mdl-chip__text')[0].classList.add('mdl-text-status-box');
			
		}
		
		$("#loading").addClass('mdl-progress');
		$(".bar1").css("background-color", "#"+data.data('loading'));
		
	}
	
	function tags(radio){
		
		if(radio.val() == valtag){
			radio.removeAttr('checked');
	    	$(".label_switch-"+radio.val()).removeClass('is-checked'); 
	    	valtag = 0;
		}else{
			$("#switch-"+valtag).removeAttr('checked');
			$(".label_switch-"+valtag).removeClass('is-checked');
			valtag = radio.val();
			$(".label_switch-"+radio.val()).addClass('is-checked'); 
		}
		
		if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
		mainDataSourceListadoTareasPersonales.read();
		
	}
    
    function modal(documento){
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var _idTarea = documento.data('idtarea');
    	var _item = documento.data('item');
    	var _subitem = documento.data('subitem');
    	var mod_ = documento.data('modulo');
    	var invalid = documento.data('invalid');
		
		var _titulo = '';
		var _button = '';
		var _url = '';
		
		
		
		switch(mod_){
    		case 34:
    			//_titulo = 'Detalle del Documento - Tarea '+_idTarea;
    			_titulo = 'Detalle del Documento';
    			_button = 'Ir a ver Documento';
    			_url = '#documentos/ver-documento/'+_item;
    		break;
    		case 51:
    			//_titulo = 'Detalle del Documento - Tarea '+_idTarea;
    			_titulo = 'Detalle del Documento';
    			_button = 'Ir a ver Documento Nuevo';
    			_url = '#documentos/ver-documento/'+_item+'-'+_subitem;
    		break;
    		case 42:
    			/*_titulo = 'Detalle del Fondo - Tarea '+_idTarea;*/
    			_titulo = 'Detalle del Fondo';
    			_button = 'Ir a ver Fondo';
    			_url = '#fondos/ver-fondo/'+_item;
    		break;
    		case 44:
    			/*_titulo = 'Detalle del Orden Pago - Tarea'+_idTarea;*/
    			_titulo = 'Detalle del Orden Pago';
    			_button = 'Ir a ver Orden Pago';
    			_url = '#programacion/ver-orden-pago/'+_item;
    		break;
    		case 8:
    			/*_titulo = 'Detalle del Orden Pago - Tarea'+_idTarea;*/
    			_titulo = 'Detalle del Pedido';
    			_button = 'Ver Pedido';
    			_url = '#pedidos/ver-pedido/'+_item;
    		break;
		}
		
		if(invalid == 1){
			_button = 'Para ver documento cambiar area de trabajo';
		}
		
    	MainDialog({
    		tipo: 'prompt',
    		titulo: _titulo,
    		tipoContenido: 'ajax',
    		idDialog: '#BP_DialogPromptMedium',
    		contenido: {
    			url: '/tareas/wsg/procesos-listado-tareas/contenido-ver-tarea/',
    			datos: { 
    				idTarea: _idTarea
    			},
    			success: function() {}
    		},
    		botones: {
    			aceptar: {
    				idAceptar: '#BP_btnDialogPromptMediumActualizar',
    				texto: _button,
    				visible: true,
    				click: function() {
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
						
						if(invalid != 1){
							window.open(_url);	
						}
    					
    				}
    			},
    			cancelar: {
    				idCancelar: '#BP_btnDialogPromptMediumCancelar',
    				texto: 'Cerrar',
    				click: function(){
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			}
    		}
    	});
    }
    
    
    
    function aviso(aviso){
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var _idTarea = aviso.data('idtarea');
  
    	MainDialog({
    		tipo: 'prompt',
    		titulo: 'Aviso',
    		tipoContenido: 'ajax',
    		idDialog: '#BP_DialogPromptXlarge',
    		contenido: {
    			url: '/tareas/wsg/procesos-listado-tareas/contenido-ver-aviso/',
    			datos: { 
    				idTarea: _idTarea
    			},
    			success: function() {}
    		},
    		botones: {
    			aceptar: {
    				idAceptar: '#BP_btnDialogPromptXlargeActualizar',
    				texto: 'Leido',
    				visible: false,
    				click: function() {
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			},
    			cancelar: {
    				idCancelar: '#BP_btnDialogPromptXlargeCancelar',
    				texto: 'Cerrar',
    				click: function(){
    					if(auto != 0){
							$("#loading").removeClass('mdl-progress');	
						}
    				}
    			}
    		}
    	});
    }
    
    function check(check, icon){
    	
    	
		    if (check.prop("checked")) {
		    	
		    	switch(icon){
		    		case 0:
		    			$('#icon_'+check.attr('id')).text('check_box');
		    		break;
		    		case 1:
		    			$('#icon_'+check.attr('id')).text('star');
		    		break;
		    		case 2:
		    			$('#icon_'+check.attr('id')).text('delete');
		    		break;
		    	}
		        
		        
		    }else{
		    	
		    	switch(icon){
		    		case 0:
		    			$('#icon_'+check.attr('id')).text('check_box_outline_blank');
		    		break;
		    		case 1:
		    			$('#icon_'+check.attr('id')).text('star_outline');
		    		break;
		    		case 2:
		    			$('#icon_'+check.attr('id')).text('delete_outline');
		    		break;
		    	}
		    }
    }
    
    function star(check){
    	
    	 if (check.prop("checked")) {
    	 	
    	 	$('#icon_'+check.attr('id')).text('star');
    	 	
    	 	$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/proceso-registro-tarea/add-star-tarea',
    			data: { idTarea: check.data('tarea')}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    	 	
    	 }else{
    	 	$('#icon_'+check.attr('id')).text('star_outline');
    	 	
    	 	$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/proceso-registro-tarea/delete-star-tarea',
    			data: { idTarea: check.data('tarea')}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    	 }
    	
    }
    
    function EmpresasPersonaFiltro(element) {
        element.kendoDropDownList({
            dataSource: {
                transport: {
                    read: {
                        dataType: "json",
                        url: "/documentos/wsg/procesos-listado-documento/json-empresas/"
                    }
                }
            },
            dataTextField: "name",
            dataValueField: "id",
            optionLabel: "-- Seleccione --"
        });
    }
    
    
    
    function addTag(tag){
    	
    	var checks = $(".check_tarea:checked").length;
    	
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    	
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		check_select.push($(this).data('tarea'));
		    
		});
		
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/procesos-registro-tag/asignar-tag',
					data: { idTarea: check_select[x], idTag: tag.data('id')}
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}
		

	}
	
	function deleteTagTarea(tag,tarea){
		
		$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	
		
			$.ajax({
    			method: 'POST',
    			url: '/tareas/wsg/procesos-registro-tag/eliminar-tag-tarea',
    			data: { idTarea: tarea, idTag: tag}
    		}).done(function(jsn) { 
    			
    			if(jsn.status == 2){
    				
    					mainDataSourceListadoTareasPersonales.read();
    			}
    			
    		});
    		
    
	}
	
	
	function addStar(star){
    	
    	$('#icon_'+star.attr('id')).text('star');
   
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    	
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 0){
    			
    			check_select.push($(this).data('tarea'));
    		}
    		
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/add-star-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}

		
		
		$('#icon_'+star.attr('id')).text('star_outline');
		star.prop('checked',false);
	}
	
	
	function deleteStar(star){
    	
    	$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    	
    	var check_select = [];
    		
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			
    			check_select.push($(this).data('tarea'));
    		}
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/delete-star-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
			mainDataSourceListadoTareasPersonales.read();	
		}
		
		
		
		star.prop('checked',false);
	}
	
	function deleteTarea(check_delete){
		
		$("#check_").prop('disabled',true);
    	$("#label_check_").addClass('is-disabled');
    	$("#star_add").prop('disabled',true);
    	$("#label_star_add").addClass('is-disabled');
    	$("#star_delete").prop('disabled',true);
    	$("#label_star_delete").addClass('is-disabled');
    	$("#listTags").prop('disabled',true);
    	$("#delete").prop('disabled',true);
    	$("#label_delete").addClass('is-disabled');
    	
    	var check_select = [];
    	
    	if(auto != 0){
			$("#loading").addClass('mdl-progress');	
		}
    		
    	$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    			check_select.push($(this).data('tarea'));
		});
		
		if(check_select.length > 0){
			
			var y = 0;
			for( var x = 0; check_select.length > x;x++){
				$.ajax({
					method: 'POST',
					url: '/tareas/wsg/proceso-registro-tarea/delete-tarea',
					data: { idTarea: check_select[x] }
				}).done(function(jsn) { 
					y++;
					if(check_select.length == y){
						mainDataSourceListadoTareasPersonales.read();	
					}
				});
			}
		}else{
				mainDataSourceListadoTareasPersonales.read();	
		}
		
		
		
		check_delete.prop('checked',false);
		
	}
	
	function checkTarea(){
		
		var checked = $(".check_tarea:checked").length;

	   $('#label_star_delete').addClass("hidden");
	   $('#label_star_add').addClass("hidden");
	   
	   if(checked > 0){
	   	
	   	 //$("#label_star_add").removeClass("hidden");
	   	 $("#label_delete").removeClass("hidden");
	   	 $("#listTags").removeClass("hidden");
	   	 
	   	 $("#label_switch-automatico").addClass('is-disabled');
	   	 $("#switch-automatico").prop('disabled',true);
	   	 
	   }else{
	   	
		//$("#label_star_add").addClass("hidden");
	   	$("#label_delete").addClass("hidden");
	   	$("#listTags").addClass("hidden");
	   	
	   	
	   	$("#label_switch-automatico").removeClass('is-disabled');
	   	$("#switch-automatico").prop('disabled',false);
	   	 
	   }
	   
	   clearInterval(intervalcont);
	   $("#switch-automatico").prop('checked',false);
	   $("#label_switch-automatico").removeClass('is-checked');
		$("#loading-automatico").removeClass('is-active');
		
				
		
		$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			$('#label_star_delete').removeClass("hidden");
    		}else{
    				$('#label_star_add').removeClass("hidden");
    		}
    
		});
	}
	
	function checkSeleccion(check){
		
			
    	$('#label_star_delete').addClass("hidden");
		$('#label_star_add').addClass("hidden");
		
		 if( check.is(':checked') ) 
	    {
	    	
	       $('.check_tarea').attr('checked', true);
	       $('.label_check_tarea').addClass('is-checked'); 
	       
	    	$("#label_star_add").removeClass("hidden");
	    	$('#label_star_delete').removeClass("hidden");
	   		$("#label_delete").removeClass("hidden");
	   		$("#listTags").removeClass("hidden");
	   		
	   		
	        $("#label_switch-automatico").addClass('is-disabled');
	        $("#switch-automatico").prop('disabled',true);
	    } else 
	    {
	        $('.check_tarea').attr('checked', false);
	        $('.label_check_tarea').removeClass('is-checked'); 
	        
	        $("#label_star_add").addClass("hidden");
	        $('#label_star_delete').addClass("hidden");
	   		$("#label_delete").addClass("hidden");
	   		$("#listTags").addClass("hidden");
	   		
	   		$("#label_switch-automatico").removeClass('is-disabled');
	   		$("#switch-automatico").prop('disabled',false);

	    }
	    
	    clearInterval(intervalcont);
	    $("#switch-automatico").prop('checked',false);
		$("#label_switch-automatico").removeClass('is-checked');
		$("#loading-automatico").removeClass('is-active');
		
		
		$("#gridListadoTareasPersonales .check_tarea:checked").each(function(){
    		
    		if($(this).data('star') == 1){
    			$('#label_star_delete').removeClass("hidden");
    		}
    		
    		if($(this).data('star') == 0 ){
    			$('#label_star_add').removeClass("hidden");
    		}
    
		});
		
	}
    
    
//------------------------------------------------------------------------------------------------------------------------------------------------//    


	var intervalcont;

    var startPage = function() {
    	
   
    	$("#filter_icon").find('.material-icons').text('settings');

		
		$("#switch-automatico").change(function() {
			
			if($(this).is(':checked')){
				
				$("#loading-automatico").addClass('is-active');
				
				intervalcont = setInterval(function () {
		    		mainDataSourceListadoTareasPersonales.read();
				}, 5000); 
				
			}else{
				
				clearInterval(intervalcont);
				
				$("#loading-automatico").removeClass('is-active');

			}
		});
		
     $('#btn_CrearNuevaTarea').click(function(e) {
                e.preventDefault();

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Nueva Tarea',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptXlarge',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/crear-nueva-tarea',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormRegistroEvento',
                            success: function(data) {
                            	var error = data.error;
                            	
                            	if(data.status == 1){
                            	
                            		$.each(error, function(index, value){
                            		
                            			$("#error-"+index).text(value);
                            			SetErrMDL('#'+index, false);
                            		});
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptXlargeActualizar',
                            visible: true,
                            texto: 'Enviar',
                            click: function(data) {
                            		mainDataSourceListadoTareasPersonales.read();
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptXlargeCancelar'
                        }
                    }
                });
            });
            
            
            $('#btn_CrearNuevoTag').click(function(e) {
                e.preventDefault();
                //var _idUsuario = $(this).data('idusuario');

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Crear Nuevo Tag',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/crear-nuevo-tag',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormRegistroTag',
                            success: function(data) {
                            	
                            	console.log(data);
                            	
                            	var error = data.error;
                            	
                                if(data.status == 1){
                            	
                            		$.each(error, function(index, value){
                            		
                            			$("#error-"+index).text(value);
                            			SetErrMDL('#'+index, false);
                            		});
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                            $("#Evt_TagDescripcion").keyup(function(){
                            
                            	let string = $(this).val();
                            	$(this).val(string.replace(/[^A-Za-z0-9]/g, ""));
                            	
                            });
                            
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Crear',
                            click: function(data) {
                            	
                            	$("#ulTags").append('<li class="mdl-menu__item"> <button class="mdl-button mdl-js-button mdl-menu__item" data-id="'+data.idTag+'" onclick="addTag($(this));" style="color:'+data.color+';"><i class="material-icons">label</i> '+data.tag+'</button></li>');
                            	//$("#nav-filter").append('<label class="mdl-radio mdl-js-radio mdl-js-ripple-effect label_switch-'+data.idTag+' mdl-js-ripple-effect--ignore-events is-upgraded" for="switch-'+data.idTag+'" data-upgraded=",MaterialRadio,MaterialRipple"><input type="radio" id="switch-'+data.idTag+'" class="mdl-radio__button" name="tag" value="'+data.idTag+'" onchange="mainDataSourceListadoTareasPersonales.read();" onclick="tags($(this));"><span class="mdl-radio__label">'+data.tag+'</span><span class="mdl-radio__outer-circle"></span><span class="mdl-radio__inner-circle"></span><span class="mdl-radio__ripple-container mdl-js-ripple-effect mdl-ripple--center" data-upgraded=",MaterialRipple"><span class="mdl-ripple"></span></span></label>');
                            	$("#nav-filter").append('<div class="mdl-navigation__link" style="margin-left:-30px;"><label class="mdl-radio mdl-js-radio mdl-js-ripple-effect label_switch-'+data.idTag+' mdl-js-ripple-effect--ignore-events is-upgraded" for="switch-'+data.idTag+'" data-upgraded=",MaterialRadio,MaterialRipple"><input type="radio" id="switch-'+data.idTag+'" class="mdl-radio__button" name="tag" value="'+data.idTag+'" onchange="mainDataSourceListadoTareasPersonales.read();" onclick="tags($(this));"><span class="mdl-radio__label">'+data.tag+'</span><span class="mdl-radio__outer-circle"></span><span class="mdl-radio__inner-circle"></span><span class="mdl-radio__ripple-container mdl-js-ripple-effect mdl-ripple--center" data-upgraded=",MaterialRipple"><span class="mdl-ripple"></span></span></label></div>');
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });
            
            
            
            $('#btn_EliminarTag').click(function(e) {
                e.preventDefault();
                

                MainDialog({
                    tipo: 'prompt',
                    titulo: 'Eliminar Tag',
                    tipoContenido: 'ajax',
                    idDialog: '#BP_DialogPromptSmall',
                    contenido: {
                        url: '/tareas/wsg/procesos-listado-tareas/eliminar-tag',
                        datos: {},
                        frmAjx: {
                            idFrm: '#Evt_FormEliminarTag',
                            success: function(data) {
                            	
                            	console.log(data.tags);
                            	
                            	if(data.status == 2){
                            		
                            		var id_radio = $('input:radio[name=tag]:checked').val();
                            		
                            		valtag = 0;
                            		
                            		$(".label_switch-"+id_radio).removeClass('is-checked');
                            		$("#switch-"+id_radio).removeAttr('checked');
                            		
                            		for( var x = 0; data.tags.length > x;x++){
                            			
                            			$("#div_label_switch-"+data.tags[x]).addClass('hidden');
                            			$("#li_tag"+data.tags[x]).addClass('hidden');
                            			
                            		}
       
									mainDataSourceListadoTareasPersonales.read();
                            			
                            	}
                            }
                        },
                        success: function() {
                            UpdateMDL();
                            
                        }
                    },
                    botones: {
                        aceptar: {
                            idAceptar: '#BP_btnDialogPromptSmallActualizar',
                            visible: true,
                            texto: 'Eliminar',
                            click: function(data) {
                            	
                            
                            }
                        },
                        cancelar: {
                            idCancelar: '#BP_btnDialogPromptSmallCancelar'
                        }
                    }
                });
            });
            
            
            
            
    }
    
    
    
    
    
    

</script>
<style>

	<?php foreach ($rsTags as $tag) { ?>
	
	#tag<?= $tag['tart_id'] ?> {
		color: <?= $tag['tart_color'] ?>;
		text-shadow: -1px -1px #000;
	}
	
	<?php } ?>

	
     .k-grid-header .k-header {
        padding: 0;
      }

      .k-grid tbody tr {
      	height: 40px;
      }

      .k-grid tbody td {
        padding: 5px;
      }
       .k-grid tbody tr td #label_star i{
       	
       }
       
      .k-grid tbody tr:hover td #label_star i{
      	
      	color: blue;
      	
      }
      #filter_icon .mdl-layout__drawer-button{
      	color: black;
      }
      #filter_icon{
      	width: 100px;
      	background: transparent; 
      	box-shadow: none;
      }
      
      .k-grid-toolbar:first-child, .k-grouping-header+.k-grid-toolbar{
      	border-width: 0, 0 ,0px;
      }
      .graybox{
      	z-index:1;
      }
    </style>