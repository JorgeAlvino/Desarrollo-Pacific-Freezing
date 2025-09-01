<link href="https://cdn.hostper.com/fomantic/semantic.min.css" rel="stylesheet" type="text/css" />

<div class="mdl-grid">
	<div class="mdl-cell mdl-cell--1-col"></div>
	<div class="mdl-cell mdl-cell--12-col mdl-cell---col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
		<div class="mdl-grid" id="mainContent">
			
			<div class="ui yellow left ribbon label">
				<div class="ui list">
					<div class="item">
						<img class="ui avatar image" src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">
						<div class="content">
							<div class="header">{{ nombres }}</div>
							<div class="description">{{ areaTrabajador }}</div>
						</div>
					</div>
				</div>
			</div>
			
			<a class="ui red right corner label" href="/main/ws/log-off">
				<i class="sign out alternate icon"></i>
			</a>
			
			<div class="ui left pointing dropdown teal icon button" id="dropListado">
				<i class="settings icon"></i>
				<div class="menu">
					<div class="header">
						<i class="cogs icon"></i>
						Opciones
					</div>
					<div class="divider"></div>
					<div class="item" id="btnListadoRegistrados">
						<i class="tasks teal icon"></i>
						Listado Registrados del Dia
					</div>
				</div>
			</div>
			
			<div class="mdl-cell mdl-cell--12-col">
				<h2 class="ui center aligned medium icon header">
					<div class="content">
						Localidad {{ nameLocalidad }}
						<div class="sub header">Registro de Asistencia del Personal</div>
					</div>
				</h2>
			</div>
			
			<div class="mdl-cell mdl-cell--5-col mdl-typography--text-center" id="astMainCntLeft" style="min-height: 400px;">
				<div class="mdl-cell mdl-cell--12-col mdl-clock-_ext mdl-typography--text-center">
					<div class="mdl-clock--date-_ext" id="Date"></div>
					<div class="mdl-clock--hour-_ext" id="hours">00</div>
					<div class="mdl-clock--point-_ext" id="point">:</div>
					<div class="mdl-clock--hour-_ext" id="min">00</div>
					<div class="mdl-clock--point-_ext" id="point">:</div>
					<div class="mdl-clock--hour-_ext" id="sec">00</div>
				</div>
				<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
					<h2 id="cnt_IP_TipoAsistencia"><i class="sign in alternate icon"></i>ENTRADA</h2>
				</div>
				
				<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptDniLiberarMotivo" style="display: none;">
					
					<div class="ui horizontal basic equal width segments">
						<div class="ui aligned center segment">
							<div class="ui mini toggle checkbox">
								<input type="radio" name="IP_iptDniLiberarMotivo" id="IP_iptDniLiberarMotivo_1" value="1" checked="checked">
								<label>Por Perdida</label>
							</div>
						</div>
						<div class="ui segment">
							<div class="ui mini toggle checkbox">
								<input type="radio" name="IP_iptDniLiberarMotivo" id="IP_iptDniLiberarMotivo_2" value="2">
								<label>Falla de Lectura</label>
							</div>
						</div>
					</div>

				</div>
				
				<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_input_cod_persona">
					<input class="mdl-input-assitant-_ext" name="input_cod_persona" id="input_cod_persona" type="password"
					placeholder="INGRESE DNI / FOTOCHECK">
				</div>
				
				<div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_input_tarjeta">
					<input class="mdl-input-assitant-_ext" name="input_tarjeta" id="input_tarjeta" type="password"
					placeholder="INGRESE TARJETA">
				</div>
			</div>
			<div class="mdl-cell mdl-cell--7-col" id="astMainCntRight">
				<div class="mdl-cell mdl-cell--12-col">
					<div class="ui fluid horizontal card" id="cardPersona">
						<div class="image" style="width: 30%;" id="imgFotoPerfil">
							<img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">
						</div>
						<div class="content">
							<div class="ui grid">
								<div class="eight wide column">
									<b>Apellido Paterno:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="Apellido Paterno" id="IP_iptApellidoPaternoRO" readonly>
									</div>
								</div>
								<div class="eight wide column">
									<b>Apellido Materno:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="Apellido Materno" id="IP_iptApellidoMaternoRO" readonly>
									</div>
								</div>
								<div class="eight wide column">
									<b>Nombres:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="Nombres" id="IP_iptNombresRO" readonly>
									</div>
								</div>
								<div class="eight wide column">
									<b>DNI:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="DNI" id="IP_iptDniRO" readonly>
									</div>
								</div>
								<div class="eight wide column">
									<b>Cargo:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="Area" id="IP_iptCargoRO" readonly>
									</div>
								</div>
								<div class="eight wide column">
									<b>Tipo Trabajador:</b>
									<div class="ui fluid input">
										<input type="text" placeholder="Tipo Trabajador" id="IP_iptTipotrabajadorRO" readonly>
									</div>
								</div>
							</div>
							
							<div id="IP_infIngresoRO" style="display: none;">
								<h6 class="ui tiny horizontal divider">
									Datos de Ingreso
								</h6>
								<div class="ui grid">
									<div class="sixteen wide column">
										<b>Ingreso:</b>
										<div class="ui fluid input">
											<input type="text" placeholder="Fecha / Hora Ingreso" id="IP_iptFechaIngresoRO" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="extra content" id="IP_iptEstadoRO">
							<a>
								<i class="user icon green"></i>
								---
							</a>
						</div>
					</div>
				</div>
			</div>
	
			<div class="mdl-cell mdl-cell--3-col mdl-typography--text-left mdl-cell--bottom">
				<button class="ui primary small inverted button" id="btnF2"> Consultas<br><br>F2</button>
				
			</div>
			<div class="mdl-cell mdl-cell--6-col mdl-typography--text-center mdl-cell--bottom">
				
				{% if codigoAreaTrabajador != 50 %}
				<button class="ui red small button" id="btnF5"> Entrada<br><br>F5</button>
				<button class="ui red small inverted button" id="btnF6"> &nbsp;Salida&nbsp;<br><br>F6</button>
				{% endif %}
				
			</div>
			<div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--bottom">
				
				{% if codigoAreaTrabajador == 50 %}
				<button class="ui orange small inverted button" id="btnF7"> Asignar<br><br>F7</button>
				{% endif %}
				
				<button class="ui green small inverted button" id="btnF8"> Liberar<br><br>F8</button>
				
			</div>
			<div class="mdl-cell mdl-cell--10-col" id="cntLog" style="font-size: 10px; color: #CECECE;">log:</div>
			<div class="mdl-cell mdl-cell--2-col mdl-typography--text-right" style="font-size: 10px; color: #CECECE;">
				<a href="/main/new-main/">reload</a>
			</div>
		
	</div>
</div>

<!-- Modal para el listado de los registros del dia en el sistema de asistencia  -->
<div class="ui modal" id="modalListadoRegistrados">
	<div class="ui teal right corner label">
		
		<div class="ui tiny slow elastic pink search" id="buscarPersona">
			<div class="ui icon labeled input">
				<a class="ui teal label" id="btnLimpiarBuscador">x</a>
				<input class="prompt" type="text" placeholder="Search...">
				<i class="search icon"></i>
			</div>
			
			<div class="results"></div>
		</div>
	
	</div>
	
	<h2 class="ui header">
		<i class="tasks icon"></i>
		<div class="content">
			Listado de Asistencia
			<div class="sub header">Detalles de los trabajadores con ingreso en el sistema de asistencia</div>
		</div>
	</h2>
	
  <div class="scrolling content listado">
  	
  	<div class="ui relaxed divided list">
  		
  	</div>
    
  </div>
</div>

<!-- Modal para las nuevas alertas para el usuario -->

<div class="ui basic modal" id="modalAlert">
	<h1 class="ui huge icon header">
		<i class="check icon green" style="font-size: 500px;"></i>
		<br>
		<div class="content titulo" style="font-size: 40px; font-stretch: expanded;">
			---
		</div>
	</h1>
	<div class="content aligned center detalles">
		<p>...</p>
	</div>
</div>

  <div class="ui basic modal" id="modalInactividad">
    	<h2 class="ui icon header">
    		<i class="sign out alternate icon"></i>
    		<div class="content">
    			Se detectó que se ingreso con este usuario en otra maquina. <br>
    			<div class="ui active teal inline loader"></div> <br>
    			Cerrando Sesión...
    		</div>
    	</h2>
    </div>
    



<iframe id="printf" name="printf" hidden></iframe>

<input type="hidden" name="IP_iptIdPersona" id="IP_iptIdPersona" value="" />
<input type="hidden" name="IP_iptTipoAsistencia" id="IP_iptTipoAsistencia" value="1" />
<textarea name="IP_iptContenidoComision" id="IP_iptContenidoComision" style="display:none;"></textarea>

<script type="text/javascript" src="https://cdn.hostper.com/fomantic/semantic.min.js"></script>

<script type="text/javascript" charset="utf-8">

	$(function() {
		
		var intervalcont;
		
		intervalcont = setInterval(function () {
			
			$.ajax({
				method: 'POST',
				url: '/main/ws/validar-usuario-key',
				
			}).done(function(jsn) {
				
				if(jsn.status == 2){
					
					$("#modalInactividad").modal({
						blurring: true,
						closable: false,
						inverted: true
						
					}).modal('show');
					
					clearInterval(intervalcont);
					
					setTimeout(() => {
						
						console.log('Recargando pagina...');
						window.location.reload();
						
					}, 5000);
					
				}
				
			});	
			
		}, 5000); 
		
	});
      
        
    var _ipLocal = '{{ ipLocal }}';

    var _keyLocalidad = '{{ keylocalidad }}';
    
    console.log(_keyLocalidad);

    var _astMainCntRight = $('#astMainCntRight').html();

    var _astMaincntRightRegulacion = $.get('/main/ws/get-main-content-right-regulacion');
    var _astMaincntRightConsulta = $.get('/main/ws/get-main-content-right-consulta');
    var _astMaincntRightLiberacionCodigo = $.get('/main/ws/get-main-content-right-liberacion-codigo');

    var _kpF2;
    var _kpF4;
    var _kpF5;
    var _kpF6;
    var _kpF7;
    var _kpF8;
    var _kpF9;
    var _kpF10;
    
    var _KpF11;

    //botones();
    $('body').perfectScrollbar();

    onKeyDown();
    
    listadoAsistencia();
    
    {% if codigoAreaTrabajador == 50 %}
    kpF2();
    {% endif %}
    
    $('#dropListado').dropdown();

    var _urlJsonFechaHoraActual = '/main/ws/get-fecha-hora-actual-json';

    iniClock(_urlJsonFechaHoraActual);
    
    $("#input_cod_persona").select();
    
    $("#input_cod_persona").keypress(function(e){
    	 if (e.which == 13) { //cuando es ENTER
    	 
    		($("#IP_iptTipoAsistencia").val() == 1) ? getPersona($(this)) : '';
    		($("#IP_iptTipoAsistencia").val() == 2) ? getDniCodigo($(this)) : '';
            ($("#IP_iptTipoAsistencia").val() == 9) ? getPersonaConsultar($("#input_cod_persona"), 1) : '';   // 1: DNI/Fotocheck  |  2: Tarjetas
            ($("#IP_iptTipoAsistencia").val() == 10) ? getPersonaDniLiberar($("#input_cod_persona"), 1) : ''; // 1:DNI  |  2: Tarjeta
            ($("#IP_iptTipoAsistencia").val() == 7) ? getPersona($(this)) : '';
            
        }
   
    });
    
    $("#input_tarjeta").keypress(function(e){
    	
    	 if (e.which == 13) { //cuando es ENTER
    	 
    		($("#IP_iptTipoAsistencia").val() == 1) ? getCodigo() : '';
    		($("#IP_iptTipoAsistencia").val() == 9) ? getPersonaConsultar($("#input_tarjeta"), 2) : '';   // 1: DNI/Fotocheck  |  2: Tarjetas
    		($("#IP_iptTipoAsistencia").val() == 10) ? getPersonaDniLiberar($("#input_tarjeta"), 2) : '';  // 1: DNI   |   2: Tarjeta
    		($("#IP_iptTipoAsistencia").val() == 7) ? getAsignarNuevaTarjeta($(this)) : '';
            
        }	
    });
    
    $("#btnListadoRegistrados").click(function(e){
    	e.preventDefault();
        
        $("#modalListadoRegistrados").modal('show');
    });
    
    $("#btnLimpiarBuscador").click(function(e){
    	e.preventDefault();
    	
    	$("#buscarPersona .prompt").val('');
    	
    	listadoAsistencia();
    	
    });
    
    
    $('#buscarPersona').search({
    	preserveHTML : false,
		apiSettings: {
			url: '/main/wsg/procesos-sistema-asistencia/get-listado-registrados?q={query}'
		},
		fields: {
			results : 'data',
			title   : 'prs_nombres',
		},
		cache: false,
		minCharacters : 1,
		maxResults: 50,
		transition: 'browse right',
		className: {
			animating : 'animating',
			active    : 'active',
			category  : 'category',
			empty     : 'empty',
			focus     : 'focus',
			hidden    : 'hidden',
			loading   : 'loading',
			results   : 'results',
			pressed   : 'down'
		},
		duration: 500,
		onSelect: function(result, response) {
			//---
		},
		onResultsOpen: function(){
			//----
			return false;
		},
		onResultsClose: function(){
			//-----
		},
		onResults: function(response){
			
			let genero = ['','blue','pink'];
			
			$("#modalListadoRegistrados .listado .divided").empty();
			
			$.each(response.data, function(key, element) { 
				
				$("#modalListadoRegistrados .listado .divided").append('<div class="item"> <div class="right floated content"><div class="ui orange label"><i class="id card outline icon"></i>Ingreso el dia '+element.pta_fecha_created_+'</div></div><i class="large user '+ genero[element.prs_gro_id] +' middle aligned icon"></i><div class="content"><a class="header">'+element.prs_nombres+' '+ element.prs_apellido_paterno+' '+element.prs_apellido_materno+'</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">'+element.ema_area+' | '+ element.etr_descripcion+'</a></div></div></div></div>');
				
			});
			
		},
		onResultsAdd: function(response){
			//-----
			
			return false;
		},
		error : {
			source          : 'No se puede buscar. No se utilizó ninguna fuente y no se incluyó el módulo API semántica.',
			noResultsHeader : 'Sin resultados',
			noResults       : 'Puedes crear uno nuevo.',
			noTemplate      : 'No se especificó un nombre de plantilla válido.',
			oldSearchSyntax : 'La configuración de búsqueda de texto completo ha cambiado de nombre a Búsqueda de texto completo para mantener la coherencia; ajuste su configuración.',
			serverError     : 'Hubo un problema al consultar el servidor.',
			maxResults      : 'Los resultados deben ser una matriz para usar la configuración maxResults.',
			method          : 'El método que llamaste no está definido.',
			noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
		}
	});


//----------------------------------------------------------------------------------------------------------------//

	function getPersona(input){
		
		var _codigo = input.val();
		var _tipoAsistencia = $('#IP_iptTipoAsistencia').val();
		
		$.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-persona-nuevo',
            data: {
                codigo: _codigo,
                tipoAsistencia: _tipoAsistencia
            }
        }).done(function(jsn) {
        	
        	if(jsn.status == 2){
        		
        		cardPersona(jsn.persona);
        		
        		(jsn.asistencia) ? $("#IP_iptFechaIngresoRO").val(jsn.asistencia.pta_fecha_created_): '';
        		
        		if(jsn.success){
        			modalAlert({type: 3, msg: jsn.success, empty: 'limpiar', select: input.attr('id')});	
        		}
        		
        		input.attr('disabled',true);
        		$("#input_tarjeta").select();
        		
        	}
        	
        	if(jsn.status == 1){
                
                modalAlert({type: 1, msg: jsn.error, details: jsn.details , empty: 'limpiar'});
                
                input.select();
        		
        	}
        	
        	 if(jsn.status == 'ISLOGOUT'){
        		
        		location.reload();
        		
        	}

        });
        
	}
	
	function getAsignarNuevaTarjeta(input){
		
		var _codigo = input.val();
		var _idPersona = $('#IP_iptIdPersona').val();
		var _tipoAsistencia = $('#IP_iptTipoAsistencia').val();
		
		$.ajax({
			method: 'POST',
			url: '/main/wsg/procesos-sistema-asistencia/get-asignar-nueva-tarjeta',
			data:{
				codigo: _codigo,
				idPersona: _idPersona,
				tipoAsistencia: _tipoAsistencia
			}
		}).done(function(jsn){
			
			if(jsn.status == 2){
				
				modalAlert({type: 3, msg: jsn.success, empty: 'limpiar', select: $("#input_cod_persona").attr('id')})
        		
        	}
        	
        	if(jsn.status == 1){
                
                modalAlert({type: 1, msg: jsn.error, details: jsn.details, select: input.attr('id')});
                
                input.select();
        		
        	}
        	
        	 if(jsn.status == 'ISLOGOUT'){
        		
        		location.reload();
        		
        	}

			
			
		});
	}


//----------------------------------------------------------------------------------------------------------------//

    function getCodigo() {
        var _iptCodigo = $('#input_tarjeta').val();
        var _iptIdPersona = $('#IP_iptIdPersona').val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-ingreso',
            data: {
                iptCodigo: _iptCodigo,
                iptIdPersona: _iptIdPersona,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {

            if (jsn.status == 2) {
                
                modalAlert({type: 3, msg: jsn.success, empty: 'limpiar'});
                
            } else {
                
                modalAlert({type : 1, msg: jsn.error, details: jsn.details, select:  $('#input_tarjeta').attr('id')});
                
            }
            
            if(jsn.status == 'ISLOGOUT'){
        		
        		location.reload();
        		
        	}
        });
    }

    function getDniCodigo(input) {
        var _iptDniCodigo = input.val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-salida',
            data: {
                iptCodigo: _iptDniCodigo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {
        	console.log(jsn);

            if (jsn.status == 2) {
                
                cardPersona(jsn.persona);
                modalAlert({type: 3, msg: jsn.success, empty:'limpiar', select: input.attr('id')});
                
            } else {
                
                modalAlert({type: 1, msg: jsn.error, details: jsn.details, empty: 'limpiar', select: input.attr('id')});
                
            }
            
            if(jsn.status == 'ISLOGOUT'){
        		
        		location.reload();
        		
        	}
        });
    }

    function getPersonaConsultar(input, type) {
    	
        var _iptDniCodigoConsulta = input.val();
        var _iptTipoBusqueda = type;
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-persona-consultar',
            data: {
                iptDniCodigoConsulta: _iptDniCodigoConsulta,
                iptTipoAsistencia: _iptTipoAsistencia,
                iptTipoBusqueda : _iptTipoBusqueda,
                keyLocalidad: _keyLocalidad

            }
        }).
        done(function(jsn) {

            if (jsn.status == 2) {
                $('#input_cod_persona').select();
                 cardPersona(jsn.persona);
                 
                 $("#IP_iptFechaIngresoRO").val(jsn.asistencia.pta_fecha_created_);
                 
                input.val('');
            	input.select();
                 
                 
            } else {
               
                modalAlert({type: 1, msg: jsn.error, details: jsn.details, empty:'limpiar', select: input.attr('id')});
                
            }
            
          
        });
    }

    function getPersonaDniLiberar(input, type) {
        var _iptDniLiberar = input.val();
        var _iptTipoBusqueda = type;
        var _iptDniLiberarMotivo = $("input[name='IP_iptDniLiberarMotivo']:checked").val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();

        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-liberar',
            data: {
                iptDniLiberar: _iptDniLiberar,
                iptDniLiberarMotivo: _iptDniLiberarMotivo,
                iptTipoAsistencia: _iptTipoAsistencia,
                iptTipoBusqueda : _iptTipoBusqueda,
                keyLocalidad: _keyLocalidad

            }
        }).
        done(function(jsn) {
            viewLog(jsn);

            if (jsn.status == 2) {
                
                cardPersona(jsn.persona);
                
                modalAlert({type: 3, msg: jsn.success, empty: 'limpiar', select: input.attr('id')})
                
            } else {

                modalAlert({type: 1, msg: jsn.error, details: jsn.details, empty: 'limpiar', select: input.attr('id')})
            }
        });
    }

    function kpF2() {
        
        cardPersonaEmpty();

        $('#cnt_IP_TipoAsistencia').html('<i class="search icon"></i>CONSULTAS POR DNI O TARJETA');
        
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('9');
        
        $("#cnt_input_cod_persona").show();
        $("#cnt_input_tarjeta").show();
        
        $("#cnt_input_cod_persona").val('');
        $("#cnt_input_tarjeta").val('');
        
        $("#input_cod_persona").attr('placeholder', 'INGRESE DNI / FOTOCHECK');
        $("#cnt_input_tarjeta").attr('placeholder', 'INGRESE TARJETA');
        
        $("#input_cod_persona").select();
        
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        
        $("#IP_infIngresoRO").show();


        
        $('button').addClass('inverted');
        $('#btnF2').removeClass('inverted');
    }
    
    function kpF5() {
    	
        cardPersonaEmpty();
        
        $("#input_cod_persona").select();

        $('#cnt_IP_TipoAsistencia').html('<i class="sign in alternate icon"></i>ENTRADA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('1');
        
        $("#cnt_input_tarjeta").show();
        $("#cnt_input_cod_persona").show();
        
        $("#cnt_input_cod_persona").val('');
        $("#cnt_input_tarjeta").val('');
        
        $("#input_cod_persona").attr('placeholder', 'INGRESE DNI / FOTOCHECK');
        $("#input_tarjeta").attr('placeholder', 'INGRESE TARJETA');
        
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        
        $("#IP_infIngresoRO").hide();

        $('button').addClass('inverted');
        $('#btnF5').removeClass('inverted');
    }
    
    function kpF6() 
    {
        cardPersonaEmpty();
        
        $("#input_cod_persona").select();

        $('#cnt_IP_TipoAsistencia').html('<i class="sign out alternate icon"></i>SALIDA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('2');
        
        $("#cnt_input_tarjeta").hide();
        $("#cnt_input_cod_persona").show();
        
        $("#cnt_input_cod_persona").val('');
        $("#cnt_input_tarjeta").val('');
        
        $("#input_cod_persona").attr('placeholder', 'INGRESE TARJETA / FOTOCHECK');
        //$("#input_tarjeta").attr('placeholder', '');
        
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        
        $("#IP_infIngresoRO").hide();


        $('button').addClass('inverted');
        $('#btnF6').removeClass('inverted');
    }
    
     function kpF7() {
     	
		cardPersonaEmpty();
		
		$("#input_cod_persona").select();
		
        $('#cnt_IP_TipoAsistencia').html('<i class="ticket alternate icon"></i>ASIGNAR NUEVA TARJETA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('7');
        
        $("#cnt_input_tarjeta").show();
        $("#cnt_input_cod_persona").show();
        
        $("#cnt_input_cod_persona").val('');
        $("#cnt_input_tarjeta").val('');
        
        $("#input_cod_persona").attr('placeholder', 'INGRESE DNI');
        $("#input_tarjeta").attr('placeholder', 'INGRESE TARJETA');
        
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        
        $("#IP_infIngresoRO").show();

        $('button').addClass('inverted');
        $('#btnF7').removeClass('inverted');
    }

    function kpF8() {
        
        cardPersonaEmpty();

		$("#input_cod_persona").select();
		
        $('#cnt_IP_TipoAsistencia').html('<i class="address card outline icon"></i>LIBERAR DNI Ó TARJETA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('10');
        
        $("#cnt_input_tarjeta").show();
        $("#cnt_input_cod_persona").show();
        
        $("#cnt_input_cod_persona").val('');
        $("#cnt_input_tarjeta").val('');
        
        $("#input_cod_persona").attr('placeholder', 'INGRESE DNI');
        $("#input_tarjeta").attr('placeholder', 'INGRESE TARJETA');
        
        $('#cnt_IP_iptDniLiberarMotivo').show();
        
        $("#IP_infIngresoRO").hide();

        $('button').addClass('inverted');
        $('#btnF8').removeClass('inverted');
    }

    function kpF9() {
        clearInterval(_kpF9);

        $('#cnt_IP_TipoAsistencia').html('REGULARIZACIÓN ENTRADA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('7');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $("#cnt_IP_iptCodigoTrabajador").hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').show();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').show();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#IP_iptCodigoRegulacionPersona').val('');
        $('#IP_iptCodigoRegulacionPersona').prop('disabled', false);
        $('#IP_iptCodigoRegulacionPersona').select();
        $('#IP_iptCodigoRegulacionPersonaAutorizado').val('');
        $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', true);
        $('#astMainCntRight').html(_astMaincntRightRegulacion.responseText);
        $("#IP_iptCodigoTrabajador").val('');
        $("#IP_iptCodigoTrabajador").prop('disabled', true);
        
        $("#cnt_IP_detallesTipoAsistencia").hide();


        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF9').addClass('mdl-button-assitant-active_ext');
    }

    function kpF10() {
        clearInterval(_kpF10);

        $('#cnt_IP_TipoAsistencia').html('REGULARIZACIÓN SALIDA');
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('8');
        $('#cnt_IP_iptDni').hide();
        $('#cnt_IP_iptCodigo').hide();
        $('#cnt_IP_iptDniCodigo').hide();
        $("#cnt_IP_iptCodigoTrabajador").hide();
        $('#cnt_IP_iptCodigoRegulacionPersona').show();
        $('#cnt_IP_iptCodigoRegulacionPersonaAutorizado').show();
        $('#cnt_IP_iptDniCodigoConsulta').hide();
        $('#cnt_IP_iptDniLiberar').hide();
        $('#cnt_IP_iptDniLiberarMotivo').hide();
        $('#cnt_IP_iptCodigoLiberarPersonaAutorizado').hide();
        $('#IP_iptCodigoRegulacionPersona').val('');
        $('#IP_iptCodigoRegulacionPersona').prop('disabled', false);
        $('#IP_iptCodigoRegulacionPersona').select();
        $('#IP_iptCodigoRegulacionPersonaAutorizado').val('');
        $('#IP_iptCodigoRegulacionPersonaAutorizado').prop('disabled', true);
        $('#astMainCntRight').html(_astMaincntRightRegulacion.responseText);
        $("#IP_iptCodigoTrabajador").val('');
        $("#IP_iptCodigoTrabajador").prop('disabled', true);
        
        $("#cnt_IP_detallesTipoAsistencia").hide();


        $('.mdl-button-assitant-_ext').removeClass('mdl-button-assitant-active_ext');
        $('#btnF10').addClass('mdl-button-assitant-active_ext');
    }
    

    function onKeyDown() {
    	
        var Codes = [112 , 113 , 114 , 115 , 116 , 117 , 118 , 119 , 120 , 121];  // F1 al F10
        var F = 	["f1","f2" , "f3", "f4", "f5", "f6", "f7", "f8", "f9", "f10"];
        
        {% if codigoAreaTrabajador == 50 %}
        
        	var keyName = ["f2", "f7", "f8"];
        	var keyCodes = [113, 118, 119];
        
        {% else %}
        
        	var keyName = ["f2", "f5", "f6", "f8"];
        	var keyCodes = [113, 116, 117, 119];
        
        {% endif %}
		
        // the fetching...
        $.each(keyName, function(i, e) { // i is element index. e is element as text.
        
        	$(document).on('keydown', function(event) {
        		
        		if(event.keyCode == keyCodes[i]){
        			event.preventDefault();
        			eval('kp' + keyName[i].toUpperCase() + '()');
        		}
        		
        	});
        	
        	 $('#input_cod_persona, #input_tarjeta').bind('keydown', keyName[i], function() {
        	 	
        	 	eval('kp' + keyName[i].toUpperCase() + '()');
        	 	return false;
        	 	
        	 });
    
        });

        var reservedElements = ["f1", "f3", "f11", "f12",
            "Ctrl+a", "Ctrl+b", "Ctrl+c", "Ctrl+d", "Ctrl+e", "Ctrl+f", "Ctrl+g", "Ctrl+h", "Ctrl+i", "Ctrl+j",
            "Ctrl+k", "Ctrl+l", "Ctrl+m",
            "Ctrl+n", "Ctrl+o", "Ctrl+p", "Ctrl+q", "Ctrl+r", "Ctrl+s", "Ctrl+t", "Ctrl+u", "Ctrl+v", "Ctrl+w",
            "Ctrl+x", "Ctrl+y", "Ctrl+z",
            "Shift+a", "Shift+b", "Shift+c", "Shift+d", "Shift+e", "Shift+f", "Shift+g", "Shift+h", "Shift+i",
            "Shift+j", "Shift+k", "Shift+l",
            "Shift+m", "Shift+n", "Shift+o", "Shift+p", "Shift+q", "Shift+r", "Shift+s", "Shift+t", "Shift+u",
            "Shift+v", "Shift+w", "Shift+x",
            "Shift+y", "Shift+z",
            "Alt+a", "Alt+b", "Alt+c", "Alt+d", "Alt+e", "Alt+f", "Alt+g", "Alt+h", "Alt+i", "Alt+j", "Alt+k",
            "Alt+l",
            "Alt+m", "Alt+n", "Alt+o", "Alt+p", "Alt+q", "Alt+r", "Alt+s", "Alt+t", "Alt+u", "Alt+v", "Alt+w",
            "Alt+x", "Alt+y", "Alt+z",
            "Ctrl+esc", "Ctrl+tab", "Ctrl+space", "Ctrl+return", "Ctrl+backspace", "Ctrl+scroll", "Ctrl+capslock",
            "Ctrl+numlock",
            "Ctrl+insert", "Ctrl+home", "Ctrl+del", "Ctrl+end", "Ctrl+pageup", "Ctrl+pagedown", "Ctrl+left",
            "Ctrl+up", "Ctrl+right",
            "Ctrl+down",
            "Ctrl+f1", "Ctrl+f2", "Ctrl+f3", "Ctrl+f4", "Ctrl+f5", "Ctrl+f6", "Ctrl+f7", "Ctrl+f8", "Ctrl+f9",
            "Ctrl+f10", "Ctrl+f11", "Ctrl+f12",
            "Shift+esc", "Shift+tab", "Shift+space", "Shift+return", "Shift+backspace", "Shift+scroll",
            "Shift+capslock", "Shift+numlock",
            "Shift+insert", "Shift+home", "Shift+del", "Shift+end", "Shift+pageup", "Shift+pagedown", "Shift+left",
            "Shift+up",
            "Shift+right", "Shift+down",
            "Shift+f1", "Shift+f2", "Shift+f3", "Shift+f4", "Shift+f5", "Shift+f6", "Shift+f7", "Shift+f8",
            "Shift+f9", "Shift+f10", "Shift+f11", "Shift+f12",
            "Alt+esc", "Alt+tab", "Alt+space", "Alt+return", "Alt+backspace", "Alt+scroll", "Alt+capslock",
            "Alt+numlock",
            "Alt+insert", "Alt+home", "Alt+del", "Alt+end", "Alt+pageup", "Alt+pagedown", "Alt+left", "Alt+up",
            "Alt+right", "Alt+down",
            "Alt+f1", "Alt+f2", "Alt+f3", "Alt+f4", "Alt+f5", "Alt+f6", "Alt+f7", "Alt+f8", "Alt+f9", "Alt+f10",
            "Alt+f11", "Alt+f12"
        ];

        /*$.each(reservedElements, function(i, e) {
          //$(document).bind('keydown', elements[i], function assets() {
          $(document).bind('keydown', reservedElements[i], function(){
            alert(reservedElements[i]);
            return false;
          });
          $('#IP_iptDni, #IP_iptCodigo, #IP_iptDniCodigo').bind('keydown', reservedElements[i], function(){        
            alert(reservedElements[i]);
            return false;
          });
        });*/

    }



    function winPrompt() {
        MainDialog({
            tipo: 'prompt',
            titulo: 'Contenido multiple',
            tipoContenido: 'ajax',
            idDialog: '#BP_DialogPromptMedium',
            contenido: {
                url: '/main/ws/contenido-comision/',
                success: function() {
                    UpdateMDL();
                    $('#AS_iptContenidoComision').select();
                },
                frmAjx: {
                    idFrm: '#AS_frmConfiguracionContenidoComision',
                    success: function(data) {
                        if (data.status == 1) {
                            if (data.error.AS_iptContenidoComision !== undefined || data.error
                                .AS_iptContenidoComision != '') {
                                SetErrMDL('#AS_iptContenidoComision', false);
                                $('#msj_AS_iptContenidoComision').html(data.error.AS_iptContenidoComision);
                                $('#AS_iptContenidoComision').select();
                            }
                        }
                        if (data.status == 2) {
                            $('#IP_iptContenidoComision').val(data.data);
                        }
                    }
                }
            },
            botones: {
                aceptar: {
                    idAceptar: '#BP_btnDialogPromptMediumActualizar',
                    click: function() {}
                },
                cancelar: {
                    idCancelar: '#BP_btnDialogPromptMediumCancelar',
                    click: function() {
                        kpF5();
                    }
                }
            }
        });
    }

    $(document).ready(function() {
        $('#IP_iptDni').select();

        //botones evento click
        $('#btnF2').click(function(e) {
            kpF2();
            return false;
        });

        $('#btnF4').click(function(e) {
            kpF4();
            return false;
        });

	        $('#btnF5').click(function(e) {
            kpF5();
            return false;
        });

        $('#btnF6').click(function(e) {
            kpF6();
            return false;
        });

        $('#btnF7').click(function(e) {
            kpF7();
            return false;
        });

        $('#btnF8').click(function(e) {
            kpF8();
            return false;
        });

        $('#btnF9').click(function(e) {
            kpF9();
            return false;
        });

        $('#btnF10').click(function(e) {
            kpF10();
            return false;
        });
        
        $('#btnF11').click(function(e) {
            kpF11();
            return false;
        });

        //setInterval( "autoLoging()", 180000 ); //3 min
        //setInterval( "autoLoging()", 600000 );
        //setInterval( "autoLoging()", 60000 );

    });
    
    function listadoAsistencia(){
    	
    	$.ajax({
    		method: 'POST',
            url: '/main/wsg/procesos-sistema-asistencia/get-listado-registrados',
            data: {}
    	}).done(function(jsn) {
    		let genero = ['','blue','pink'];
    		
    		if(jsn.status == 'ISLOGOUT'){
    			location.reload();
    			
    		}
        	
        	if(jsn.status == 2){
        		
        		$("#modalListadoRegistrados .listado .divided").empty();
        		
        		$.each(jsn.data, function(key, element) { 
        			
        			$("#modalListadoRegistrados .listado .divided").append('<div class="item"> <div class="right floated content"><div class="ui orange label"><i class="id card outline icon"></i>Ingreso el dia '+element.pta_fecha_created_+'</div></div><i class="large user '+ genero[element.prs_gro_id] +' middle aligned icon"></i><div class="content"><a class="header">'+element.prs_nombres+' '+ element.prs_apellido_paterno+' '+element.prs_apellido_materno+'</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">'+element.ema_area+' | '+ element.etr_descripcion+'</a></div></div></div></div>');
        			
        		});
        		
        	}
        	
        	if(jsn.status == 1){
        		
        		$("#modalListadoRegistrados .listado .divided").empty();
        		
        		$("#modalListadoRegistrados .listado .divided").append('No se encuentran registros de ingresos en esta localidad');
        	}
        	
        });
    }
    
    function cardPersona(data){
    	
    	console.log(data);
    	
    	$("#IP_iptIdPersona").val(data.prs_id);
    	$("#IP_iptApellidoPaternoRO").val(data.prs_apellido_paterno);
    	$("#IP_iptApellidoMaternoRO").val(data.prs_apellido_materno);
        $("#IP_iptNombresRO").val(data.prs_nombres);
        $("#IP_iptDniRO").val(data.prs_doi_numero);
        $("#IP_iptCargoRO").val(data.emc_cargo);
        $("#IP_iptTipotrabajadorRO").val(data.etr_descripcion);
        $("#IP_iptEstadoRO").empty();
        $("#IP_iptEstadoRO").append('<a> <i class="user icon green"></i> Estado Activo </a>');
        
        if(data.prs_foto_perfil == 1){
        	
        	$("#imgFotoPerfil").empty();
        	$("#imgFotoPerfil").append('<img src="{{ constant('PRINCIPAL_WEB_ROOT') }}/svc/img/x120/fotoperfil_foto-'+ data.prs_id +'.png" alt="IMG">');
        	
        }
            	
        $("#cardPersona input").css('background', 'blue');
        $("#cardPersona input").css('color', 'white');
        $("#cardPersona input").parent().transition('flash');
        $("#IP_iptEstadoRO").transition('flash');
    	
    }
    
    function cardPersonaEmpty(){
    	
    	$("#cnt_IP_msjIngresoSalida").val('');
    	
    	$("#input_cod_persona").prop('disabled', false);
    	$("#input_tarjeta").prop('disabled', false);
    	
    	$("#input_cod_persona").val('');
    	$("#input_tarjeta").val('');
    	
    	$("#IP_iptIdPersona").val('');
    	$("#IP_iptApellidoPaternoRO").val('');
    	$("#IP_iptApellidoMaternoRO").val('');
        $("#IP_iptNombresRO").val('');
        $("#IP_iptDniRO").val('');
        
        $("#IP_iptCargoRO").val('');
        $("#IP_iptTipotrabajadorRO").val('');
        $("#IP_iptFechaIngresoRO").val('');
        
        $("#IP_iptEstadoRO").empty();
        $("#IP_iptEstadoRO").append('<a> <i class="user icon green"></i> --- </a>');
        	
        $("#imgFotoPerfil").empty();
        $("#imgFotoPerfil").append('<img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">');
        
        $("#cardPersona input").css('background', '');
        $("#cardPersona input").css('color', '');
        
        $("#cardPersona input").parent().transition('flash');
        $("#IP_iptEstadoRO").transition('flash');
    	
    }
    
    function modalAlert(data){
    	
    	$("#modalAlert i").removeClass();
    	
    	(data.type == 1) ? $("#modalAlert i").addClass(' yellow exclamation triangle icon') : '';   // Alerta
    	(data.type == 2) ? $("#modalAlert i").addClass(' red times icon') : ''; // Error
    	(data.type == 3) ? $("#modalAlert i").addClass('green check icon') : ''; // Exito
    	
    	$("#modalAlert .titulo").text(data.msg);
    	$("#modalAlert .detalles p").empty();
    	$("#modalAlert .detalles p").append(data.details);
                
        $('#modalAlert').modal('show');
        $("#modalAlert i").transition({
        	animation: 'tada',
        	duration: 3000,
        	onComplete : function() {
        		$('#modalAlert').modal({
        			onHidden: function(){
        				(data.empty) ? cardPersonaEmpty() : '';
        				(data.select) ? $("#"+data.select).select() : '';
        				(data.select) ? $("#"+data.select).val('') : '';
        			}
        		}).modal('hide');
        	}
        });
        
        
    }
    
    function inputHidden(){
    	
    	$("input").each(function(index){
		
			$(this).hide();
		
		});
    }

    function autoLoging() {
        $.ajax({
                method: 'POST',
                url: '/main/ws/auto-login',
                data: {ipLocal: _ipLocal}
            })
            .done(function(jsn) {
                //console.log(jsn);
                viewLog(jsn);
            });
    }

    function viewLog(log) {

        if (typeof(log) == 'object') {
            //strToLog = JSON.stringify(log);
            strToLog = 'status:' + log.status;
        } else {
            strToLog = log;
        }

        //console.log(log);
        $('#cntLog').html(strToLog);
    }
    
    
</script>