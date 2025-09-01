<link href="https://cdn.hostper.com/fomantic/semantic.min.css" rel="stylesheet" type="text/css" />

{% if !nombres %}
<div class="ui page dimmer active">
	<div class="content">
		<h2 class="ui inverted icon header">
			<i class="exclamation triangle icon"></i>
			No se encuentra <span class="ui teal text">concesionario activo </span> asignado a la localidad <br>
			<span class="ui teal text">Notificar al área correspondiente para la activación del concesionario</span>
		</h2>
		
	</div>
</div>
{% endif %}

<div class="mdl-grid">
    <div class="mdl-cell mdl-cell--1-col"></div>
    <div
        class="mdl-cell mdl-cell--12-col mdl-cell--8-col-tablet mdl-cell--4-col-phone mdl-card mdl-card__minimal-height-_ext mdl-shadow--2dp">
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

			<div class="ui left pointing dropdown teal icon button" id="dropListado">
				<i class="settings icon"></i>
				<div class="menu">
					<div class="header">
						<i class="cogs icon"></i>
						Opciones
					</div>
					<div class="divider"></div>
					<div class="item" id="btnListadoReservas">
						<i class="tasks teal icon"></i>
						Listado Reservas del Dia
					</div>
				</div>
			</div>
			
            
            	<div class="mdl-cell mdl-cell--12-col">
            		<h2 class="ui center aligned medium icon header">
            			<div class="content">
            				Localidad {{ nameLocalidad }}
            				<div class="sub header">Sistema de Reservas Comedor del Personal</div>
            			</div>
            		</h2>
            	</div>
            

            <div class="mdl-cell mdl-cell--5-col mdl-typography--text-center" id="astMainCntLeft"
                style="min-height: 500px;">
                <div class="mdl-cell mdl-cell--12-col mdl-clock-_ext mdl-typography--text-center">
                    <div class="mdl-clock--date-_ext" id="Date"></div>
                    <div class="mdl-clock--hour-_ext" id="hours">00</div>
                    <div class="mdl-clock--point-_ext" id="point">:</div>
                    <div class="mdl-clock--hour-_ext" id="min">00</div>
                    <div class="mdl-clock--point-_ext" id="point">:</div>
                    <div class="mdl-clock--hour-_ext" id="sec">00</div>
                </div>
                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center">
                    <h2 id="cnt_IP_TipoAsistencia"><i class="plus square outline icon"></i>REGISTRAR RESERVAS</h2>
                    <div id="cnt_IP_detallesTipoAsistencia">
                    <small>Reserva de Almuerzo: 9:00 am - 3:00 pm</small><br>
                    <small>Reserva de Cena: 3:00 pm - 7:00 pm</small>
                    </div>
                </div>
                
                <!-- Componente relacionado a la nueva integracion de reservas-->
                
                <div class="mdl-cell mdl-cell--12-col mdl-typography--text-center" id="cnt_IP_iptCodigoTrabajador">
                    <input class="mdl-input-assitant-_ext" name="IP_iptDniCodigo" id="IP_iptCodigoTrabajador" type="password"
                        placeholder="INGRESE TARJETA">
                </div>
                
                <!-- FIn de la integracion  -->

            </div>

            <div class="mdl-cell mdl-cell--7-col" id="astMainCntRight">
                <div class="mdl-cell mdl-cell--12-col">
					<div class="ui fluid horizontal card" id="cardPersona">
						<div class="image" style="width: 30%;">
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
							
							<div id="IP_infReservaRO" style="display: none;">
								<h6 class="ui tiny horizontal divider">
									Detalles Reserva
								</h6>
								<div class="ui grid">
									<div class="eight wide column">
										<b>Localidad Reserva:</b>
										<div class="ui fluid input">
											<input type="text" placeholder="Localidad Reserva" id="IP_iptLocalidadReservaRO" readonly>
										</div>
									</div>
									<div class="eight wide column">
										<b>Estado Reserva:</b>
										<div class="ui fluid input">
											<input type="text" placeholder="Estado Reserva" id="IP_iptEstadoReservaRO" readonly>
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
				<button class="ui primary small inverted button" id="btnF2"> Consultar Reservas<br><br>F2</button>
			</div>
            <div class="mdl-cell mdl-cell--6-col mdl-typography--text-center mdl-cell--bottom">
            	
            	<button class="ui orange small button" id="btnF5"> Registrar Reserva<br><br>F5</button>
            	<button class="ui orange small inverted button" id="btnF6"> Atender Reserva<br><br>F6</button>

            </div>
            <div class="mdl-cell mdl-cell--3-col mdl-typography--text-right mdl-cell--bottom">
                
            </div>
            <div class="mdl-cell mdl-cell--10-col" id="cntLog" style="font-size: 10px; color: #CECECE;">log:</div>
            <div class="mdl-cell mdl-cell--2-col mdl-typography--text-right" style="font-size: 10px; color: #CECECE;"><a
                    href="/main/comedor/{{ keylocalidad }}">reload</a></div>
        </div>
    </div>
</div>

<!-- Modal para el listado de los registros del dia en el sistema de asistencia  -->
<!--<div class="ui modal" id="modalListadoRegistrados">
	<h4 class="ui header">
		<i class="tasks icon"></i>
		<div class="content">
			Listado Reservas del Dia
			<div class="sub header">Detalles de las reservas en el sistema de comedor</div>
		</div>
	</h4>
  <div class="scrolling content listado">
  	
  	<div style="width: 100%; background: white; height: 100%;">
		<div class="ui top mini attached tabular menu" id="menuTotal">
			<a class="item violet" data-tab="empleados"><i class="chalkboard icon"></i> Empleados</a>
			<a class="item teal" data-tab="obreros"><i class="save icon"></i> Obreros</a>
		</div>
		<div class="ui bottom attached tab segment" data-tab="empleados">
			<h4 class="ui tiny block header">
				Listado Reservas Empleado
			</h4>
			
			<div class="ui mini stackable menu" id="submenuEmpleados">
				<a class="item teal" data-tab="conductores">Almuerzos</a>
				<a class="item teal" data-tab="unidades">Cenas</a>
			</div>
			<div class="ui basic bottom attached tab fluid segment" data-tab="unidades">
				<h3 class="ui header">
					<i class="truck icon"></i>
					<div class="content">
						Almuerzos
						<div class="sub header">Listado de Unidades</div>
					</div>
				</h3>
				
				<div class="ui relaxed divided list">
					
					<div class="item"><div class="ui blurring inverted dimmer"> <h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2> </div> <div class="right floated content"><div class="ui teal label"><i class="id card outline icon"></i>area</div><div class="ui orange label"><i class="hard hat icon"></i>descripcion</div></div><i class="large user middle aligned icon"></i><div class="content"><a class="header">Nombres</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">Registro de reserva a las fecha</a></div></div></div></div>
					
				</div>
				
			</div>
			<div class="ui basic bottom attached tab fluid segment" data-tab="conductores">
				<h3 class="ui header">
					<i class="users icon"></i>
					<div class="content">
						Cenas
						<div class="sub header">Listado de Conductores</div>
					</div>
				</h3>
				
				<div class="ui relaxed divided list">
					
					<div class="item"><div class="ui blurring inverted dimmer"> <h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2> </div> <div class="right floated content"><div class="ui teal label"><i class="id card outline icon"></i>area</div><div class="ui orange label"><i class="hard hat icon"></i>descripcion</div></div><i class="large user middle aligned icon"></i><div class="content"><a class="header">Nombres</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">Registro de reserva a las fecha</a></div></div></div></div>
					
				</div>
				
			</div>
		</div>
		<div class="ui bottom attached tab segment" data-tab="obreros">
			<h4 class="ui tiny block header">
				Listado Reservas Obreros
			</h4>
			<div class="ui mini stackable menu" id="submenuObreros">
				<a class="item teal" data-tab="conductores">Almuerzos</a>
				<a class="item teal" data-tab="unidades">Cenas</a>
			</div>
			<div class="ui basic bottom attached tab fluid segment" data-tab="conductores">
				<h3 class="ui header">
					<i class="truck icon"></i>
					<div class="content">
						Almuerzos
						<div class="sub header">Listado de Unidades</div>
					</div>
				</h3>
				<div class="ui relaxed divided list">
					
					<div class="item"><div class="ui blurring inverted dimmer"> <h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2> </div> <div class="right floated content"><div class="ui teal label"><i class="id card outline icon"></i>area</div><div class="ui orange label"><i class="hard hat icon"></i>descripcion</div></div><i class="large user middle aligned icon"></i><div class="content"><a class="header">Nombres</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">Registro de reserva a las fecha</a></div></div></div></div>
					
				</div>
				
			</div>
			<div class="ui basic bottom attached tab fluid segment" data-tab="unidades">
				<h3 class="ui header">
					<i class="users icon"></i>
					<div class="content">
						Cenas
						<div class="sub header">Listado de Conductores</div>
					</div>
				</h3>
				<div class="ui relaxed divided list">
					
					<div class="item"><div class="ui blurring inverted dimmer"> <h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2> </div> <div class="right floated content"><div class="ui teal label"><i class="id card outline icon"></i>area</div><div class="ui orange label"><i class="hard hat icon"></i>descripcion</div></div><i class="large user middle aligned icon"></i><div class="content"><a class="header">Nombres</a><div class="description"><div class="ui horizontal bulleted link list"><a class="item">Registro de reserva a las fecha</a></div></div></div></div>
					
				</div>
				
			</div>
		</div>
		
	</div>

  </div>
</div> -->


<div class="ui large modal" id="modalListadoRegistrados">
	<div class="header">
		<div class="ui tiny borderless teal stackable segment basic raised menu grid computer only" id="menuReservas">
			<div class="item violet"><b><i class="tasks icon"></i>Lista Reservas</b></div>
			<a class="item violet" data-tab="Empleados"><b><i class="user tie icon"></i>Empleados</b> <div class="ui label violet">-</div></a>
			<a class="item brown" data-tab="Obreros"><b><i class="hard hat icon"></i>Obreros</b> <div class="ui label brown">-</div></a>
			<a class="item blue" data-tab="Invitados"><b><i class="user friends icon"></i>Invitados</b> <div class="ui label blue">-</div></a>
		</div>
	</div>
	<div class="scrolling content listado">
		
		<div class="ui bottom attached tab basic segment" data-tab="Empleados" style="width: 100%; height: calc(100%); padding: 0; box-shadow: unset;">
			
			<div class="ui mini borderless teal stackable segment basic raised menu grid computer only">
				
				<div class="item violet" >
					<div class="ui tiny toggle checkbox status" id="checkboxAlmuerzo">
						<input type="checkbox" class="" checked>
						<label >Almuerzos</label>
					</div>
				</div>
				
				<div class="item violet" >
					<div class="ui tiny toggle checkbox status" id="checkboxCena">
						<input type="checkbox" checked>
						<label >Cenas</label>
					</div>
				</div>
				<div class="item center violet">
					
					<div class="ui tiny slow elastic violet search">
						<div class="ui icon left action input">
							<div class="ui mini violet icon active button">
								<i class="search icon"></i>
							</div>
							<input class="prompt" type="text" placeholder="Search...">
							<i class="search icon"></i>
						</div>
						
						<div class="results"></div>
					</div>
					
				
				</div>
				
				<div class="item right violet" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxAtendido">
						<input type="checkbox" checked>
						<label >Atendidos</label>
					</div>
				</div>
				<div class="item right violet" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxPendiente">
						<input type="checkbox" checked>
						<label >Pendientes</label>
					</div>
				</div>
			</div>
			
			<div class="ui relaxed divided list" id="Listado">
				<p>texto</p>
			</div>
			
		</div>
		
		<div class="ui bottom attached  tab basic segment" data-tab="Obreros" style="width: 100%; height: calc(100%); padding: 0; box-shadow: unset;">
			
			<div class="ui mini borderless brown stackable segment basic raised menu grid computer only">
				
				<div class="item brown" >
					<div class="ui tiny toggle checkbox status" id="checkboxAlmuerzo">
						<input type="checkbox" class="" checked>
						<label >Almuerzos</label>
					</div>
				</div>
				
				<div class="item brown" >
					<div class="ui tiny toggle checkbox status" id="checkboxCena">
						<input type="checkbox" checked>
						<label >Cenas</label>
					</div>
				</div>
				<div class="item center brown" >
					
					<div class="ui tiny slow elastic brown search">
						<div class="ui icon left action input">
							<button class="ui mini brown icon button">
								<i class="search icon"></i>
							</button>
							<input class="prompt" type="text" placeholder="Search...">
							<i class="search icon"></i>
						</div>
						
						<div class="results"></div>
					</div>
					
				</div>
				
				<div class="item right brown" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxAtendido">
						<input type="checkbox" checked>
						<label >Atendidos</label>
					</div>
				</div>
				<div class="item right brown" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxPendiente">
						<input type="checkbox" checked>
						<label >Pendientes</label>
					</div>
				</div>
			</div>
			
			<div class="ui relaxed divided list" id="Listado"></div>
			
		</div>
		
		<div class="ui bottom attached tab basic segment" data-tab="Invitados" style="width: 100%; height: calc(100%); padding: 0; box-shadow: unset;">
			
			<div class="ui mini borderless blue stackable segment basic raised menu grid computer only">
				
				<div class="item blue" >
					<div class="ui tiny toggle checkbox status" id="checkboxAlmuerzo">
						<input type="checkbox" class="" checked>
						<label >Almuerzos</label>
					</div>
				</div>
				
				<div class="item blue" >
					<div class="ui tiny toggle checkbox status" id="checkboxCena">
						<input type="checkbox" checked>
						<label >Cenas</label>
					</div>
				</div>
				<div class="item center blue" >
					
					<div class="ui tiny slow elastic blue search">
						<div class="ui icon left action input">
							<button class="ui mini blue icon button">
								<i class="search icon"></i>
							</button>
							<input class="prompt" type="text" placeholder="Search...">
							<i class="search icon"></i>
						</div>
						
						<div class="results"></div>
					</div>
					
				</div>
				
				<div class="item right blue" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxAtendido">
						<input type="checkbox" checked>
						<label >Atendidos</label>
					</div>
				</div>
				<div class="item right blue" style="margin-left: unset !important;">
					<div class="ui tiny toggle checkbox status" id="checkboxPendiente">
						<input type="checkbox" checked>
						<label >Pendientes</label>
					</div>
				</div>
			</div>
			
			<div class="ui relaxed divided list" id="Listado"></div>
			
		</div>
		
	</div>
</div>

<!-- Modal para las nuevas alertas para el usuario -->

<div class="ui basic modal" id="modalAlert">
	<h1 class="ui huge icon header">
		<i class="check icon green" style="font-size: 500px;"></i>
		<br>
		<div class="content titulo" style="font-size: 50px;">
			---
		</div>
	</h1>
	<div class="content aligned center detalles">
		<p>...</p>
	</div>
</div>

<iframe id="printf" name="printf" hidden></iframe>

<input type="hidden" name="IP_iptIdPersona" id="IP_iptIdPersona" value="" />
<input type="hidden" name="IP_iptTipoAsistencia" id="IP_iptTipoAsistencia" value="5" />
<textarea name="IP_iptContenidoComision" id="IP_iptContenidoComision" style="display:none;"></textarea>

<script type="text/javascript" src="https://cdn.hostper.com/fomantic/semantic.min.js"></script>

<script type="text/javascript" charset="utf-8">	
	
    var _ipLocal = '{{ ipLocal }}';

    var _keyLocalidad = '{{ keylocalidad }}';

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
    
    $('#dropListado').dropdown();

    var _urlJsonFechaHoraActual = '/main/ws/get-fecha-hora-actual-json';

    iniClock(_urlJsonFechaHoraActual);
    
     
    $("#IP_iptCodigoTrabajador").keypress(function(e){
    	 if (e.which == 13) { //cuando es ENTER
    	 
    		($("#IP_iptTipoAsistencia").val() == 2) ? getConsultaReserva($(this)) : ''; // consulta 
    		($("#IP_iptTipoAsistencia").val() == 5) ? getReservaObrero($(this)) : ''; // reserva
    		($("#IP_iptTipoAsistencia").val() == 6) ? getIngresoComedor($(this)) : ''; // atender  
            
        }
   
    });
    
    $('#menuReservas .item').tab({
    	
    	onVisible: function(tabPath){
    		
    		let $this = $(this);
    		
    		getListadoReservas(tabPath,$this);
    		
    		$this.find('#checkboxAlmuerzo input, #checkboxCena input, #checkboxAtendido input, #checkboxPendiente input').off('change').change(function() {
    			getListadoReservas(tabPath,$this);
    		});
    		
    		FomanticSearch({ $this: $this, url: '/main/wsg/procesos-sistema-comedor/get-reservas-del-dia?q={query}&loc={{idLocalidad}}&tabPath='+tabPath+'&atendido='+$this.find('#checkboxAtendido input').prop('checked')+'&pendiente='+$this.find('#checkboxPendiente input').prop('checked') , tabPath: tabPath, onResults: function(response){ 
    			
    			let dimmer = $this.dimmer({
    				displayLoader: true,
    				closable: false,
    				variation: 'inverted',
    				loaderVariation: 'inverted slow teal medium elastic',
    				loaderText: 'Cargando...'
    			})
    			.dimmer('show');
    			
    			$this.find('#Listado').empty();
    			
    			if(response.count == 0){
    				
    				$this.find('#Listado').append('No se encontrarón datos.');
    				$('#menuReservas .item.active .label').text(response.count);
    				dimmer.dimmer('hide');
    				
    				return false;
    			}
    			
    			let genero = ['','teal','pink'];
    			
    			$.each(response.data, function(key, element) {
        			
        			$this.find('#Listado').append('<div class="item" id="'+element.prc_id+'"><div class="ui blurring inverted dimmer"><h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2></div> <div class="right floated content"><div class="ui tag teal label"><i class="' + (element.prc_tipo_reserva == "Almuerzo" ? 'utensils' : 'coffee' ) + ' icon"></i>'+element.prc_tipo_reserva+'</div><button class="ui mini right labeled icon button  '+ (element.prc_atendido == 1 ? 'green' : 'blue looping pulsating transition') +' "><i class="clipboard check icon"></i>'+ (element.prc_atendido == 1 ? 'Atendido' : 'Atender') +'</button></div><i class="large user '+ genero[element.prs_gro_id] +' middle aligned icon"></i><div class="content"><div class="header"><span class="ui blue text">'+element.prs_nombres+'</span></div><div class="description"><div class="ui horizontal bulleted link list"><div class="item"><div class="ui mini label basic">'+element.ema_area+'</div><div class="ui mini label basic">'+element.etr_descripcion+'</div></div></div></div></div></div>');
        			
        			if(element.prc_atendido == 1){
        				$("#"+element.prc_id).dimmer({
        					variation: 'blurring light',
        					closable: false
        				}).dimmer('show');	
        				
        			}else{
        				$("#"+element.prc_id+' button').off('click').click(function(e){
        					ModalAcciones({ title: 'ATENDER AL TRABAJADOR: <span class="ui teal text">'+ element.prs_nombres + '</span> <br> CONTINUAR?', segment: $this.data('tab'), reserva: element.prc_id, $this: $this, tabPath: tabPath });
        				});
        			}
        			
        		});
        		
        		$('#menuReservas .item.active .label').text(response.count);
        		
        		dimmer.dimmer('hide');
    			
    			
    			}, onResultsAdd: function(response){ return false;} });
    		
    	}
    });
     
    $("#btnListadoReservas").click(function(e){
    	e.preventDefault();
    	
    	$("#modalListadoRegistrados").modal({
    		autofocus: false,
    		allowMultiple: true
    	}).modal('show');
    	
        /*	if(jsn.status == 'ISLOGOUT'){
        		location.reload();
        	}
        	*/
        
    });
    
	function getListadoReservas(tabPath, tab){
		
		let dimmer = tab.dimmer({
		    displayLoader: true,
		    closable: false,
		    variation: 'inverted',
		    loaderVariation: 'inverted slow teal medium elastic',
		    loaderText: 'Cargando...'
		})
		.dimmer('show');
		
		tab.find('#Listado').empty();
		
		let genero = ['','teal','pink'];
		
		$.ajax({
			method: 'POST',
            url: '/main/wsg/procesos-sistema-comedor/get-reservas-del-dia',
            data: { 
            	loc: {{ idLocalidad }}, 
            	tabPath: tabPath,  
            	almuerzo: tab.find('#checkboxAlmuerzo input').prop('checked'), 
            	cena: tab.find('#checkboxCena input').prop('checked'),  
            	atendido: tab.find('#checkboxAtendido input').prop('checked'), 
            	pendiente: tab.find('#checkboxPendiente input').prop('checked'),
            	q: tab.find('.ui.search input').val()
            }
        }).done(function(jsn) { 
        	
        	if(jsn.status == 1){
        		
        		tab.find('#Listado').append('No se encontrarón datos.');
        		
        	}
        	
        	if(jsn.status == 2){
        		
        		$.each(jsn.data, function(key, element) {
        			
        			tab.find('#Listado').append('<div class="item" id="'+element.prc_id+'"><div class="ui blurring inverted dimmer"><h2 class="ui header"><i class="check green icon"></i><div class="content">Atendido</div></h2></div> <div class="right floated content"><div class="ui tag teal label"><i class="' + (element.prc_tipo_reserva == "Almuerzo" ? 'utensils' : 'coffee' ) + ' icon"></i>'+element.prc_tipo_reserva+'</div><button class="ui mini right labeled icon button  '+ (element.prc_atendido == 1 ? 'green' : 'blue looping pulsating transition') +' "><i class="clipboard check icon"></i>'+ (element.prc_atendido == 1 ? 'Atendido' : 'Atender') +'</button></div><i class="large user '+ genero[element.prs_gro_id] +' middle aligned icon"></i><div class="content"><div class="header"><span class="ui blue text">'+element.prs_nombres+'</span></div><div class="description"><div class="ui horizontal bulleted link list"><div class="item"><div class="ui mini label basic">'+element.ema_area+'</div><div class="ui mini label basic">'+element.etr_descripcion+'</div></div></div></div></div></div>');
        			
        			if(element.prc_atendido == 1){
        				$("#"+element.prc_id).dimmer({
        					variation: 'blurring light',
        					closable: false
        				}).dimmer('show');	
        				
        			}else{
        				$("#"+element.prc_id+' button').off('click').click(function(e){
        					ModalAcciones({ title: 'ATENDER AL TRABAJADOR: <span class="ui teal text">'+ element.prs_nombres + '</span> <br> CONTINUAR?', segment: tab.data('tab'), reserva: element.prc_id, $this: tab, tabPath: tabPath });
        				});
        			}
        			
        		});
        		
        	}
        	
        	$('#menuReservas .item.active .label').text(jsn.count);
        	
        	dimmer.dimmer('hide');
        	
        });
    	
    }
    
    
    //------------------------------------------------------------------------------------------------------//

	
    function getReservaObrero(input){
    	
    	var _iptCodigo = input.val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();
    	
        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-comedor/get-reserva-comedor',
            data: {
                iptCodigo: _iptCodigo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {
        	
        	if(jsn.status == 2){
        		
        			cardPersona(jsn.persona);
        			
        			modalAlert({type: 3, msg: jsn.success, empty:'true', select: input.attr('id')});
               
        	}
        	
        	if(jsn.status == 1){
        		
        		modalAlert({type: 1, msg: jsn.error, empty:'true', select: input.attr('id')});
        	}

        });
    	
    }
    
    function getIngresoComedor(input){
    	
    	var _iptCodigo = input.val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();
        
        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-comedor/get-registro-ingreso-comedor',
            data: {
                iptCodigo: _iptCodigo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad
            	
            }
        	
        }).done(function(jsn) {
        	if(jsn.status == 2){
        		
        		cardPersona(jsn.persona);
        		modalAlert({type: 3, msg: jsn.success, details: jsn.mensaje, empty:'true', select: input.attr('id'), print: jsn.mensaje }, {persona: jsn.persona, concesionario: jsn.concesionario, localidad: jsn.localidad });
        		
        	}
        	
        	if(jsn.status == 1){
        		
        		modalAlert({type: 1, msg: jsn.error, empty:' true', select: input.attr('id')});
        	}

        });
        
    }
    
    function getConsultaReserva(input){
    	
    	var _iptCodigo = input.val();
        var _iptTipoAsistencia = $('#IP_iptTipoAsistencia').val();
        
        $.ajax({
            method: 'POST',
            url: '/main/wsg/procesos-sistema-comedor/get-consulta-reserva',
            data: {
                iptCodigo: _iptCodigo,
                iptTipoAsistencia: _iptTipoAsistencia,
                keyLocalidad: _keyLocalidad

            }
        }).done(function(jsn) {
        	
        	if(jsn.status == 2){
        		
        			cardPersona(jsn.persona);
        			
        			$("#IP_iptLocalidadReservaRO").val(jsn.localidad.loc_nombre);
        			
        			(jsn.reserva_comedor.prc_atendido == 0) ? $("#IP_iptEstadoReservaRO").val('Pendiente'): $("#IP_iptEstadoReservaRO").val('Atendido');
        			
        			input.val('');
        			input.select();
               
        	}

        	
        	if(jsn.status == 1){
        		
        		modalAlert({type: 1, msg: jsn.error, empty: 'true', select: input.attr('id')});
        	
        	}

        });
    
    	
    }


//----------------------------------------------------------------------------------------------------------------//



    function kpF2() {
        
        cardPersonaEmpty();

        $('#cnt_IP_TipoAsistencia').html('<i class="search icon"></i>CONSULTAR RESERVAS');
        
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('2');
        
        $("#IP_iptCodigoTrabajador").val('');
        
        $("#IP_iptCodigoTrabajador").attr('placeholder', 'INGRESE TARJETA / FOTOCHECK');
        
        $("#IP_iptCodigoTrabajador").select();
        
        $("#IP_infReservaRO").show();
        
        $('button').addClass('inverted');
        $('#btnF2').removeClass('inverted');
        
    }
    
    function kpF5() {
        
        cardPersonaEmpty();

        $('#cnt_IP_TipoAsistencia').html('<i class="plus square outline icon"></i>REGISTRAR RESERVA');
        
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('5');
        
        $("#IP_iptCodigoTrabajador").val('');
        
        $("#IP_iptCodigoTrabajador").attr('placeholder', 'INGRESE TARJETA');
        
        $("#IP_iptCodigoTrabajador").select();
        
        $("#IP_infReservaRO").hide();
        
        $('button').addClass('inverted');
        $('#btnF5').removeClass('inverted');
        
    }
    
    
    function kpF6() {
        
        cardPersonaEmpty();

        $('#cnt_IP_TipoAsistencia').html('<i class="clipboard check icon"></i>ATENDER RESERVA');
        
        $('#cnt_IP_msjIngresoSalida').html('');
        $('#IP_iptTipoAsistencia').val('6');
        
        $("#IP_iptCodigoTrabajador").val('');
        
        $("#IP_iptCodigoTrabajador").attr('placeholder', 'INGRESE TARJETA / FOTOCHECK');
        
        $("#IP_iptCodigoTrabajador").select();
        
        $("#IP_infReservaRO").hide();
        
        $('button').addClass('inverted');
        $('#btnF6').removeClass('inverted');
        
    }


    function onKeyDown() {
    	
        var Codes = [112 , 113 , 114 , 115 , 116 , 117 , 118 , 119 , 120 , 121];  // F1 al F10
        var F = 	["f1","f2" , "f3", "f4", "f5", "f6", "f7", "f8", "f9", "f10"];
        
        
        var keyName = ["f2", "f5", "f6"];
        var keyCodes = [113, 116, 117];

        // the fetching...
        $.each(keyCodes, function(i, e) { // i is element index. e is element as text.
            
             $(document).on('keydown', 'body', function(event) {
             	
             	if(event.keyCode == keyCodes[i]){
             		event.preventDefault();
             		
             		eval('kp' + keyName[i].toUpperCase() + '()');
             		
             	}
             
             });
             
        });

    }

    $(document).ready(function() {
       

        //botones evento click
        $('#btnF2').click(function(e) {
            kpF2();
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


    });
    
    function cardPersona(data){
    	
    	$("#IP_iptIdPersona").val(data.persona_id);
    	$("#IP_iptApellidoPaternoRO").val(data.persona_apellido_paterno);
    	$("#IP_iptApellidoMaternoRO").val(data.persona_apellido_materno);
        $("#IP_iptNombresRO").val(data.persona_nombre);
        $("#IP_iptDniRO").val(data.persona_dni);
        $("#IP_iptCargoRO").val(data.persona_cargo);
        $("#IP_iptTipotrabajadorRO").val(data.persona_tipo_trabajador);
        $("#IP_iptEstadoRO").empty();
        $("#IP_iptEstadoRO").append('<a> <i class="user icon green"></i> Estado '+ data.persona_estado_texto+' </a>');
            	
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
        $("#IP_iptLocalidadReservaRO").val('');
        $("#IP_iptEstadoReservaRO").val('');
        
        $("#IP_iptEstadoRO").empty();
        $("#IP_iptEstadoRO").append('<a> <i class="user icon green"></i> --- </a>');
        
        $("#cardPersona input").css('background', '');
        $("#cardPersona input").css('color', '');
        
        $("#cardPersona input").parent().transition('flash');
        $("#IP_iptEstadoRO").transition('flash');
    	
    }
    
    
	function FomanticSearch(data){
		
		data.$this.find('.ui.search').search({
			preserveHTML : false,
			apiSettings: {
				url: data.url
			},
			fields: {
				results : 'data',
				title   : 'prs_nombres',
			},
			cache: false,
			minCharacters : 0,
			maxResults: 100000,
			searchOnFocus: false,
			automatic: false,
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
			onSelect: data.onSelect,
			onResultsOpen: data.onResultsOpen,
			onResultsClose: data.onResultsClose,
			onResults: data.onResults,
			onResultsAdd: data.onResultsAdd,
			//onSelect: function(result, response) {
				//ModalAcciones({ title: 'ATENDER AL TRABAJADOR: <span class="ui teal text">'+ result.prs_nombres + '</span> <br> CONTINUAR?', segment: data.$this.data('tab'), reserva: result.prc_id, $this: data.$this, tabPath: data.tabPath });
				//data.$this.find('.ui.search input').val('');
				//data.$this.find('.ui.search input').focus();
			//},
			error : {
				source          : 'No se puede buscar. No se utilizó ninguna fuente y no se incluyó el módulo API semántica.',
				noResultsHeader : 'Sin resultados',
				noResults       : 'No se encontraron datos.',
				noTemplate      : 'No se especificó un nombre de plantilla válido.',
				oldSearchSyntax : 'La configuración de búsqueda de texto completo ha cambiado de nombre a Búsqueda de texto completo para mantener la coherencia; ajuste su configuración.',
				serverError     : 'Hubo un problema al consultar el servidor.',
				maxResults      : 'Los resultados deben ser una matriz para usar la configuración maxResults.',
				method          : 'El método que llamaste no está definido.',
				noNormalize     : '"ignoreDiacritics" setting will be ignored. Browser does not support String().normalize(). You may consider including <https: cdn.jsdelivr.net="" npm="" unorm@1.4.1="" lib="" unorm.min.js=""> as a polyfill.'
			}
		});
    	
    }
    
    
    function modalAlert(data, data_print){
    	
    	let icono = '';
    	
    	(data.type == 1) ? icono = '<i class="yellow exclamation triangle icon" style="font-size: 500px;"></i>' : '';   // Alerta
    	(data.type == 2) ? icono = '<i class="red times icon" style="font-size: 500px;"></i>' : '';   // Error
    	(data.type == 3) ? icono = '<i class="green check icon" style="font-size: 500px;"></i>' : '';   // Exito
    	
    	let modal = $('body').modal({
			autofocus: false,
			closable: false,
			title: icono + '</br><br> <span class="ui big text">'+ data.msg +'</span>',
			content: data.details,
			allowMultiple: false,
			class: 'basic',
			classTitle: 'center aligned',
			classContent: 'center aligned'
		}).modal('show'); 
		
		modal.find('i').transition({
			animation: 'tada',
			duration: 3000,
			onComplete: function(){
				
				modal.modal({
					onHidden: function(){
						(data.empty) ? setTimeout(cardPersonaEmpty, 1000)  : '';
						(data.select) ? $("#"+data.select).select() : '';
						(data.select) ? $("#"+data.select).val('') : '';
						
					},
					onHide: function(){
						
						if(data.listado){
							
							$("#modalListadoRegistrados").modal({
								autofocus: false,
								allowMultiple: true
							}).modal('show');
							
						}
						
						if(data.print){
							
							console.log('print');
							let date = new Date();
							
							let newWin = window.frames["printf"];
							newWin.document.write(' <body onload="window.print()" style="width: 48mm; height: 65mm; text-align: center; font-size: 15px; padding:0; margin:0; border-bottom: 1px dashed black;"> <b>TICKET COMEDOR</b> <br> <p style="text-align: center; font-size: 12px;"><b>'+data_print.persona.persona_nombre+' '+data_print.persona.persona_apellido_paterno+' '+data_print.persona.persona_apellido_materno+'</b> <br><br> <b>'+data_print.persona.persona_dni+'</b> </p> <br> <p style="text-align:center; font-size: 10px;">_______________<br>Firma <br>'+data_print.localidad.loc_nombre+', '+date.getDate().toString().padStart(2, '0')+' de '+date.toLocaleString('default', { month: 'long' })+' '+date.getFullYear()+'</p> </body>');
							newWin.document.close();
							
						}else{
							console.log('no print');
							
						}
					}
				}).modal('hide');
				
			}
			
		});
        
        
    }
    
    
    function ModalAcciones(data){
		let modal = $('body').modal({
			autofocus: false,
			closable: false,
			title: data.title,
			allowMultiple: true,
			class: 'inverted',
			classTitle: 'center aligned',
			classActions: 'center aligned',
			actions: [{
				text: 'Continuar',
				class: 'green',
				icon: 'check',
				click: function(){
					
					modal.modal('hide');
					
					$.ajax({
						method: 'POST',
						url: '/main/wsg/procesos-sistema-comedor/get-registro-ingreso-comedor',
						data: {
							iptSegment: data.segment,
							iptReserva: data.reserva,
							keyLocalidad: _keyLocalidad
						}
						
						
					}).done(function(jsn) {
						
						if(jsn.status == 2){
							
							modalAlert({ type: 3, msg: jsn.success, details: jsn.mensaje,  listado: true, print: jsn.mensaje }, { persona: jsn.persona, localidad: jsn.localidad });
							
							getListadoReservas( data.tabPath, data.$this );
							
						}
						
						if(jsn.status == 1){
							
							modalAlert({ type: 1, msg: jsn.error, listado: true });
							
						}
						
					});
					
			
					return false;
				}
			},
			{
				text: 'Cancelar',
				class: 'inverted red',
				icon: 'times'
			}]
			
		}).modal('show');
		
	}
    
         
            
     function mostrar_impresoras(){
            connetor_plugin.obtenerImpresoras()
                        .then(impresoras => {                    
                         console.log(impresoras)
                        });
        }
</script>

<style>

	#modalListadoRegistrados .ui.segment[data-tab="Empleados"] input:checked~label::before{
		background-color: rgb(100, 53, 201);
	}
	
	#modalListadoRegistrados .ui.segment[data-tab="Obreros"] input:checked~label::before{
		background-color: rgb(165, 103, 63);
	}
	
	
</style>