<div style="width: 100%; background: white; height: 100%;">
	
	<div class="ui stackable segment basic raised menu grid computer only" id="menuGeneral" style="margin: 0;">
		<a class="item teal" data-tab="Permisos"><i class="calendar check outline icon"></i> Permisos</a>
		<a class="item violet" data-tab="Comisiones"><i class="sign out alternate icon"></i>Comisiones</a>
		<a class="item right blue disabled" data-tab="Dudas"><i class="question circle outline icon"></i>Dudas</a>	
	</div>

	<div class="ui bottom attached tab basic segment" data-tab="Permisos" style="width: 100%; height: calc(100% - 42.84px);">
		
		<h4 class="ui header">
			<i class="calendar check outline icon"></i>
			<div class="content">
				Permisos
				<div class="sub header">Listado de Permisos</div>
			</div>
		</h4>
			
		<div id="ListadoPermisos" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Comisiones" style="width: 100%; height: calc(100% - 42.84px);">
		
		<h4 class="ui header">
			<i class="sign out alternate icon"></i>
			<div class="content">
				Comisiones
				<div class="sub header">Listado de Comisiones</div>
			</div>
		</h4>
		
		<div id="ListadoComisiones" class=""></div>
		
	</div>
	
	<div class="ui bottom attached tab basic segment" data-tab="Dudas" style="width: 100%; height: calc(100% - 42.84px);">
	  <h1>Dudas</h1>
	</div>

</div>

<div class="ui modal" id="modalPermiso">
	<div class="ui inverted dimmer">
		<div class="ui text loader"></div>
	</div>
	
	<div class="header">
		Nueva Solicitud de Permiso
	</div>
	<div class="scrolling content">
		
		<div class="ui grid">
			
			<div class="four wide left attached column">
				
				<div class="ui vertical fluid tabular menu" id="TabPermisos">
					<a class="item active blue aligned center" data-tab="descansoFisico" data-id="1">Descanso Físico <br> <small>(Sin goce de haber)</small></a>
					<a class="item red aligned center" data-tab="descansoMedico" data-id="2">Descanso Médico</a>
					<a class="item olive aligned center" data-tab="otros" data-id="3">Otros <br> Casos Particulares</a>
					<a class="item violet aligned center" data-tab="permisoHoras" data-id="4">Permiso por Horas</a>
					<a class="item yellow aligned center" data-tab="vacaciones" data-id="5">Vacaciones</a>
					<a class="item teal aligned center" data-tab="viajeComision" data-id="6">Viaje por Comisión</a>
					<a class="item orange aligned center" data-tab="cumpleaños" data-id="7">Cumpleaños</a>
				</div>
				
			</div>
			<div class="twelve wide stretched right attached column" id="contentRegistroPermiso">
				
				<input type="hidden" readonly name="pep_id" id="pep_id">
				
				<div class="ui bottom attached tab basic horizontal segment" data-tab="descansoFisico" id="descansoFisico">
					<h3 class="ui blue header">
						<a class="ui basic looping pulsating transition blue top right attached label btnGuardar" data-id="1"><i class="save icon"></i>Guardar</a>
						<i class="bed icon" style="visibility: visible;"></i>
						<div class="content">
							Descanso Físico (sin goce de haber)
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicio">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui calendar" id="FechaFinal">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" name="pep_motivo" class="registro" data-error="Ingrese Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
					</div>
				</div>
				<div class="ui bottom attached tab basic horizontal segment" data-tab="descansoMedico" id="descansoMedico">
					<h3 class="ui red header">
						<a class="ui basic looping pulsating transition red top right attached label btnGuardar" data-id="2"><i class="save icon"></i>Guardar</a>
						<i class="medkit icon" style="visibility: visible;"></i>
						<div class="content">
							Descanso Médico
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicioMedico">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui calendar" id="FechaFinalMedico">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" name="pep_motivo" class="registro" data-error="Ingrese Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
						<br>
						<br>
						<div class="field">
							<div class="field" id="field_NI_fileAdjunto_File">
								<label>Sustento de ESSALUD</label>
								<label for="NI_fileAdjunto" class="ui teal icon button">
									<i class="file icon"></i>
									Subir Archivos
								</label>
								
								<input type="file" id="NI_fileAdjunto" name="NI_fileAdjunto" class="ui invisible error file input" >
								<input type="hidden" name="pep_file_temp" id="NI_fileAdjunto_File" value="" class="" data-error="Ingresar la factura del activo."/>
								<input type="hidden" name="pep_file_nombre" id="NI_fileAdjunto_Name" value="" class="" />
								<input type="hidden" name="pep_file_extencion" id="NI_fileAdjunto_Ext"  value="" class="" />
								
								<div class="ui relaxed divided list" id="listArchivosAdjuntos">
											
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<div class="ui bottom attached tab  basic horizontal segment" data-tab="otros" id="otros">
					<h3 class="ui olive header">
						<a class="ui basic looping pulsating transition olive top right attached label btnGuardar" data-id="3"><i class="save icon"></i>Guardar</a>
						<i class="tasks icon" style="visibility: visible;"></i>
						<div class="content">
							Otros - Casos Particulares
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicioOtros">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui calendar" id="FechaFinalOtros">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" name="pep_motivo" class="registro" data-error="Ingrese el Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
					</div>
				</div>
				<div class="ui bottom attached tab  basic horizontal segment" data-tab="permisoHoras" id="permisoHoras">
					<h3 class="ui violet header">
						<a class="ui basic looping pulsating transition violet top right attached label btnGuardar" data-id="4"><i class="save icon"></i>Guardar</a>
						<i class="clock outline icon" style="visibility: visible;"></i>
						<div class="content">
							Permisos por Horas
						</div>
					</h3>
					<div class="ui form">
						<div class="field">
							<label>Fecha Inicio</label>
							<div class="ui tiny calendar" id="FechaInicioHoras">
								<div class="ui input left icon">
									<i class="calendar icon"></i>
									<input type="text" placeholder="Fecha Inicio" name="pep_fecha_inicio" readonly class="registro" data-error="Ingrese Fecha Inicio">
								</div>
							</div>
						</div>
						<div class="two fields">
							<div class="field">
								<label>Hora Inicio</label>
								<div class="ui calendar" id="HoraInicioHoras">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Hora Inicio" name="pep_hora_inicio" readonly class="registro" data-error="Ingrese Hora Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Hora Final</label>
								<div class="ui calendar" id="HoraFinalHoras">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Hora Final" name="pep_hora_fin" readonly class="registro" data-error="Ingrese Hora Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" class="registro" name="pep_motivo" data-error="Ingrese el Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
					</div>
				</div>
				<div class="ui bottom attached tab  basic horizontal segment" data-tab="vacaciones" id="vacaciones">
					<h3 class="ui yellow header">
						<a class="ui basic looping pulsating transition yellow top right attached label btnGuardar" data-id="5"><i class="save icon"></i>Guardar</a>
						<i class="cloud sun icon" style="visibility: visible;"></i>
						<div class="content">
							Vacaciones
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicioVacaciones">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui calendar" id="FechaFinalVacaciones">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" name="pep_motivo" class="registro" data-error="Ingrese Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
					</div>
				</div>
				<div class="ui bottom attached tab  basic horizontal segment" data-tab="viajeComision" id="viajeComision">
					<h3 class="ui teal header">
						<a class="ui basic looping pulsating transition teal top right attached label btnGuardar" data-id="6"><i class="save icon"></i>Guardar</a>
						<i class="map marked alternate icon" style="visibility: visible;"></i>
						<div class="content">
							Viaje por Comisión
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<select id="Origen" class="ui tiny segment registro"  data-placeholder="---" name="pep_ubg_id_origen" data-error="Seleccione Origen"></select>
							</div>
							<div class="field">
								<select id="Destino" class="ui tiny segment registro"  data-placeholder="---" name="pep_ubg_id_destino" data-error="Seleccione Destino"></select>
							</div>
						</div>
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicioComision">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui calendar" id="FechaFinalComision">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="field">
							<label>Motivo</label>
							<div class="ui fluid left icon input">
								<input type="text" placeholder="Motivo de Pedido" name="pep_motivo" class="registro" data-error="Ingrese Motivo">
								<i class="info circle icon" style="visibility: visible;"></i>
							</div>
						</div>
					</div>
				</div>
				<div class="ui bottom attached tab  basic horizontal segment" data-tab="cumpleaños" id="cumpleaños">
					<h3 class="ui orange header">
						<a class="ui basic looping pulsating transition orange top right attached label btnGuardar" data-id="7"><i class="save icon"></i>Guardar</a>
						<i class="birthday cake icon"></i>
						<div class="content">
							Cumpleaños
						</div>
					</h3>
					<div class="ui form">
						<div class="two fields">
							<div class="field">
								<label>Fecha Inicio</label>
								<div class="ui tiny calendar" id="FechaInicioCumpleaños">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Inicio" readonly name="pep_fecha_inicio" class="registro" data-error="Ingrese Fecha Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Fecha Final</label>
								<div class="ui tiny calendar" id="FechaFinalCumpleaños">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
									</div>
								</div>
							</div>
						</div>
						<div class="two fields">
							<div class="field">
								<label>Hora Inicio</label>
								<div class="ui calendar" id="HoraInicioCumpleaños">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Hora Inicio" readonly name="pep_hora_inicio" class="registro" data-error="Ingrese Hora Inicio">
									</div>
								</div>
							</div>
							<div class="field">
								<label>Hora Final</label>
								<div class="ui calendar" id="HoraFinalCumpleaños">
									<div class="ui input left icon">
										<i class="calendar icon"></i>
										<input type="text" placeholder="Hora Final" readonly name="pep_hora_fin" class="registro" data-error="Ingrese Hora Final">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="ui basic modal" id="modalConfirmarRegistro">
	<div class="ui icon header">
		<i class="exclamation triangle icon"></i>
		Una vez grabado el permiso, debes de INGRESARLO para que el permiso sea aprobado o desaprobado.
	</div>
	<div class="actions">
		<div class="ui green ok inverted button">
			<i class="checkmark icon"></i>
			Entendido
		</div>
		<div class="ui red basic cancel inverted button">
			<i class="remove icon"></i>
			Aun no
		</div>
	</div>
</div>


<div class="ui large modal" id="verPermiso">
	
	<h3 class="ui block header">
		<div id="tipoPermisoTitle">Ver Permiso</div>
		
	</h3>

	<div class="scrolling content" id="contentVerPermiso">
		
		<h4 class="ui horizontal divider header">
			<i class="calendar alternate icon"></i>
			Fechas
		</h4>
		
		<div class="ui three steps">
			<div class="step">
				<i class="calendar alternate outline icon"></i>
				<div class="content">
					<div class="title">Fecha Inicial</div>
					<div class="description">00/00/0000</div>
				</div>
			</div>
			<div class="active step">
				<div class="content">
					<div class="description">1 Dia</div>
				</div>
			</div>
			<div class="step">
				<i class="calendar alternate outline icon"></i>
				<div class="content">
					<div class="title">Fecha Final</div>
					<div class="description">00/00/0000</div>
				</div>
			</div>
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="clock icon"></i>
			Horas
		</h4>
		
		<div class="ui three steps">
			<div class="step">
				<i class="clock outline icon"></i>
				<div class="content">
					<div class="title">Hora Inicial</div>
					<div class="description">00:00 AM</div>
				</div>
			</div>
			<div class="active step">
				<div class="content">
					<div class="description">4 horas</div>
				</div>
			</div>
			<div class="step">
				<i class="clock outline icon"></i>
				<div class="content">
					<div class="title">Hora Final</div>
					<div class="description">00:00 PM</div>
				</div>
			</div>
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="map icon"></i>
			Destino
		</h4>
		
		<div class="ui two steps">
			<div class="step">
				<i class="map marked alternate icon"></i>
				<div class="content">
					<div class="title">Destino Inicial</div>
					<div class="description">Primero</div>
				</div>
			</div>
			<div class="step">
				<i class="map marked alternate icon"></i>
				<div class="content">
					<div class="title">Destino Final</div>
					<div class="description">Segundo</div>
				</div>
			</div>
		</div>
		
		<h4 class="ui horizontal divider header">
			<i class="info circle icon"></i>
			Motivo
		</h4>
		
		<div class="ui fluid transparent icon input">
			<input type="text" placeholder="Ingresar Motivo" readonly>
			<i class="info circle icon" style="visibility: visible;"></i>
		</div>
		
	</div>
</div>

<script type="text/javascript" charset="utf-8">

	var startPage = function(){
		
		<?php if ($id) { ?>
			VerPermiso(<?= $id ?>);
		<?php } ?>
		
		$('#menuGeneral .item').tab({
			cache: true,
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				switch(tabPath){
					case 'Permisos':
						
						$(".btnGuardar").click(function(e){
							e.preventDefault();
							
							ValidarInputs($(this));
							
						});
						
						$('#TabPermisos .item').tab({
							onFirstLoad: function(tabPath, parameterArray, historyEvent){
								switch (tabPath) {
									case 'descansoFisico': 
										InputDateTime({ input: $("#FechaInicio"), type: "date", date: new Date(), endCalendar: $("#FechaFinal"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										InputDateTime({ input: $("#FechaFinal"), type: "date", date: new Date(), startCalendar:  $("#FechaInicio"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										break;
									case 'descansoMedico':
										InputDateTime({ input: $("#FechaInicioMedico"), type: "date", date: new Date(), endCalendar: $("#FechaFinalMedico"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										InputDateTime({ input: $("#FechaFinalMedico"), type: "date", date: new Date(), startCalendar:  $("#FechaInicioMedico"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										SubirArchivosTemporales($("#NI_fileAdjunto"));
										break;
									case 'otros':
										InputDateTime({ input: $("#FechaInicioOtros"), type: "date", date: new Date(), endCalendar: $("#FechaFinalOtros"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										InputDateTime({ input: $("#FechaFinalOtros"), type: "date", date: new Date(), startCalendar:  $("#FechaInicioOtros"), formarter: 'dddd DD "de" MMMM"," YYYY' });
										break;
									case 'permisoHoras':
										InputDateTime({ input: $("#FechaInicioHoras"), type: "date", date: new Date(), formarter: 'dddd DD "de" MMMM"," YYYY' });
										InputDateTime({ input: $("#HoraInicioHoras"), type: "time", endCalendar: $("#HoraFinalHoras") });
										InputDateTime({ input: $("#HoraFinalHoras"), type: "time", startCalendar:  $("#HoraInicioHoras") });
										break;
									case 'vacaciones':
										InputDateTime({ input: $("#FechaInicioVacaciones"), type: "date", date: new Date(), endCalendar: $("#FechaFinalVacaciones"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										InputDateTime({ input: $("#FechaFinalVacaciones"), type: "date", date: new Date(), startCalendar:  $("#FechaInicioVacaciones"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										break;
									case 'viajeComision':
										InputDateTime({ input: $("#FechaInicioComision"), type: "date", date: new Date(), endCalendar: $("#FechaFinalComision"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										InputDateTime({ input: $("#FechaFinalComision"), type: "date", date: new Date(), startCalendar:  $("#FechaInicioComision"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										kendoDropDownList({ input: $("#Origen"), text: 'ubg_nombre', value: 'ubg_id', url: "/main/wsg/procesos-listado-permisos/json-ubigeo", option: "-Seleccione-", label: "Lugar Origen"});
										kendoDropDownList({ input: $("#Destino"), text: 'ubg_nombre', value: 'ubg_id', url: "/main/wsg/procesos-listado-permisos/json-ubigeo", option: "-Seleccione-", label: "Lugar Destino"});
										break;
									case 'cumpleaños':
										InputDateTime({ input: $("#FechaInicioCumpleaños"), type: "date", date: new Date(), endCalendar: $("#FechaFinalCumpleaños"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										InputDateTime({ input: $("#HoraInicioCumpleaños"), type: "time", endCalendar: $("#HoraFinalCumpleaños") });
										InputDateTime({ input: $("#FechaFinalCumpleaños"), type: "date", startCalendar:  $("#FechaInicioCumpleaños"), formarter: 'dddd DD "de" MMMM"," YYYY'});
										InputDateTime({ input: $("#HoraFinalCumpleaños"), type: "time", startCalendar:  $("#HoraInicioCumpleaños") });
										break;
								}
							},
							onBeforeChange: function(tabPath){
								LimpiarCalendarios();
							},
						});
						
						TableKendo({
							variable: tabPath,
							input: $("#ListadoPermisos"),
							height: "calc(100% - 38.66px)",
							template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="ModalRegistro();"><i class="plus icon"></i>Nuevo Permiso</button>'+
									  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							url: '/main/wsg/procesos-listado-permisos/listado-permiso/',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								options = {};
								options.params = params;
								
								return options;
							},
							fields:{
								id: "permiso_id",
								fields: {
									tpe_nombre: { type: 'enums', editable: false },
									pep_fecha_inicio: { type: 'date', editable: false },
									pep_fecha_fin: { type: 'date', editable: false },
									pep_estado: { type: 'enums', editable: false },
									
								}
							},
							columns: [
								{
									headerTemplate: '<div class="ui fluid basic blue top attached label" style="height: 100%;"></div>',
									headerAttributes: { style: "text-align: center;" },
									columns: [
										{ 
											field: "tpe_nombre", title: 'Tipo Permiso', width: 200,
											headerTemplate: '<div class="ui fluid blue basic bottom attached label" style="height: 100%;">Tipo de Permiso</div>',
											headerAttributes: { style: "text-align: center;" },
											attributes: { style: 'text-align: center'}, filterable: {ui: tiposFiltro},
											sortable: false
										}
									]
								},
								{
									title: "Rango de Tiempo",
									headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Rango de Tiempo</div>',
									headerAttributes: { style: "text-align: center;" },
									columns: [
										{
											field: 'pep_fecha_inicio', template: "#= pep_fecha_inicio_texto #", title: 'Fecha Inicial', width: 300,
											headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Inicial</div>',
											headerAttributes: { style: "text-align: center;" },
											attributes: { style: 'text-align: center'},
											hidden: false, sortable: true, format: "{0: dd-MM-yyyy}",
											filterable: { 
												ui: function(element) { 
													element.kendoDatePicker({ format: "dddd dd MMMM, yyyy" });
												}
											}
										},
										{
											field: 'pep_fecha_diferencia', title: 'Diferencia', width: 150,
											headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Diferencia</div>',
											headerAttributes: { style: "text-align: center;" },
											attributes: { style: 'text-align: center'},
											hidden: false, sortable: false, filterable: false
										},
										{
											field: 'pep_fecha_fin', template: "#= pep_fecha_fin_texto #", title: 'Fecha Final', width: 300,
											headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Final</div>',
											headerAttributes: { style: "text-align: center;" },
											attributes: { style: 'text-align: center'},
											hidden: false, sortable: true, format: "{0: dd-MM-yyyy}",
											filterable: {
												ui: function(element) {
													element.kendoDatePicker({ format: "dddd dd MMMM, yyyy" });
												}
											}
										},
										{
											field: 'pep_hora_inicio', template: "#= pep_hora_inicio_texto #", title: 'Hora Inicial', width: 150,
											headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Hora Inicial</div>',
											headerAttributes: { style: "text-align: center;" }, attributes: { style: 'text-align: center'}, 
											hidden: false, sortable: false, filterable: false
										},
										{
											field: 'pep_hora_diferencia', title: 'Diferencia', width: 150,
											headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Diferencia</div>',
											headerAttributes: { style: "text-align: center;" }, attributes: { style: 'text-align: center'},
											hidden: false, sortable: false, filterable: false
										},
										{
											field: 'pep_hora_fin', template: "#= pep_hora_fin_texto #", title: 'Hora Final', width: 150,
											headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Hora Final</div>',
											headerAttributes: { style: "text-align: center;" }, attributes: { style: 'text-align: center'},
											hidden: false, sortable: false, filterable: false
										}
									]
								},
								{
									headerTemplate: '<div class="ui fluid basic blue top attached label" style="height: 100%;"></div>',
									headerAttributes: { style: "text-align: center;" },
									columns: [
										{ 
											field: 'pep_estado', title: 'Estado', width: 150,
											headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Estado</div>',
											headerAttributes: { style: "text-align: center;" },
											template: '<div class="ui basic # if (pep_estado == 0) { # label"> Registrado  # } # # if (pep_estado == 1) { # orange label"> Pendiente # } # # if (pep_estado == 2) { # green label"> Aprobado # } # # if (pep_estado == 3) { # violet label"> Rechazado # } # # if (pep_estado == 4) { # red label"> Eliminado # } # </div>',
											attributes: { style: 'text-align: center'},
											hidden: false,  sortable: false, filterable: { ui: estadoFiltro}
										},
										{
											title: 'Acciones', width: 300,
											attributes: { style: 'text-align: center'},
											headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
											headerAttributes: { style: "text-align: center;" },
											template: '#= tool #'
										}
									]
								},
							],
							dataBound: function () {
								UpdateMDL();
								$('.label.icon').popup();
							}
						});
						
						break;
					case 'Comisiones':
						TableKendo({
							variable: tabPath,
							input: $("#ListadoComisiones"),
							height: "calc(100% - 38.66px)",
							template: '<button class="ui looping pulsating transition teal right labeled icon button" onclick="RegistroComision();"><i class="plus icon"></i>Nueva Comisión</button>'+
									  '<button class="ui looping pulsating transition green right labeled icon button" onclick="ExcelKendoGrid('+ "'"+tabPath +"'" + ');"><i class="file excel outline icon"></i>Excel Listado</button>',
							url: '/main/wsg/procesos-listado-comisiones/listado-comisiones/',
							parameterMap: function(options){
								
								let params = JSON.stringify($.makeArray(options));
								options = {};
								options.params = params;
								
								return options;
							},
							columns: [
								{
									field: '', title: '', template: "#= tool #", width: 50,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;"></div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'comision_id', title: 'Id', width: 150,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Nro</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'motivo', title: 'Motivo', width: 150,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Motivo</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'f_registro', title: 'Fecha Registro', width: 200,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Registro</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'hora_inicio', title: 'Hora Inicio', width: 150,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Hora Inicio</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'hora_fin', title: 'Hora Fin', width: 150,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Hora Fin</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'},
									hidden: false, sortable: false, filterable: false
								},
								{
									field: 'estado', title: 'Estado', width: 150,
									headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Estado</div>',
									headerAttributes: { style: "text-align: center;" },
									attributes: { style: 'text-align: center'}, filterable: {ui: estadoFiltro},
									hidden: false, sortable: false, filterable: false
								}
							],
							dataBound: function () {
      UpdateMDL();

      $('.PC_lnkVerComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'prompt',
          titulo: 'Datos de la comisión',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/main/wsg/procesos-listado-comisiones/contenido-ver-comision/',
            datos: {idComision: _idComision},
            success: function(){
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

      $('.PC_lnkEditarComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');        
        MainDialog({
          tipo: 'prompt',
          titulo: 'Modificar solicitud de comisión',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
              url: '/main/wsg/procesos-listado-comisiones/contenido-editar-comision/',
              datos: {idComision: _idComision},
              frmAjx:{
                idFrm: '#PA_frmEditarComision',
                success: function (data){
                  if (data.status == 1){
                    if(data.error.PA_iptContenidoComision !== undefined && data.error.PA_iptContenidoComision != '')
                    {
                      SetErrMDL('#PA_iptContenidoComision');
                    }

                    if(data.error.PA_msjErrorGeneral !== undefined && data.error.PA_msjErrorGeneral != '')
                    {
                      $('#PA_msjErrorGeneral').html(data.error.PA_msjErrorGeneral);
                    }
                  }

                  if(data.status == 2)
                  {
                    mainDataSourceListadoComisiones.read();                    
                  }
                }
              },
              success: function(){
                UpdateMDL();
                $('#RP_iptFechaInicioEdit').kendoDateTimePicker({
                  culture: "es-PE",
                  format: "dd/MM/yyyy HH:mm",
                  timeFormat: "HH:mm",
                  min: new Date(),
                  change: function(){                   
                    SetKdDtMDL('#RP_iptFechaInicioEdit');
                    ClsErrMDL('#RP_iptFechaInicioEdit');
                  },
                  open: function(e) {
                    //e.preventDefault(); //prevent popup opening
                    ClsErrMDL('#RP_iptFechaInicioEdit', true, true);
                  }
                });
                $('#RP_iptFechaFinEdit').kendoDateTimePicker({
                  culture: "es-PE",
                  format: "dd/MM/yyyy HH:mm",
                  timeFormat: "HH:mm",
                  min: new Date(),
                  change: function(){                   
                    SetKdDtMDL('#RP_iptFechaFinEdit');
                    ClsErrMDL('#RP_iptFechaFinEdit');
                  },
                  open: function(e) {
                    //e.preventDefault(); //prevent popup opening
                    ClsErrMDL('#RP_iptFechaFinEdit', true, true);
                  }
                });
              }
            },
            botones: {
              aceptar: {
                idAceptar: '#BP_btnDialogPromptMediumActualizar',
                visible: true,
                texto: 'Actualizar'
              },
              cancelar: {
                idCancelar: '#BP_btnDialogPromptMediumCancelar'
              }
            }
          });
      });

      $('.PC_lnkFinalizarComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: 'Esta por finalizar el tiempo que realizó su comisión. ¿Desea finalizar la comisión?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/main/wsg/procesos-listado-comisiones/finalizar-comision',
                  data: {idComision: _idComision}
                })
                .done(function(jsn){
                  mainDataSourceListadoComisiones.read();                      
                });
              }
            },
            cancelar: {
              idCancelar: '#BP_btnDialogCancelar'
            }
          }
        });
      });

      $('.PC_lnkAnularComision').click(function(e){
        e.preventDefault();
        var _idComision = $(this).data('idcomision');
        MainDialog({
          tipo: 'confirm',
          titulo: 'Advertencia!',
          contenido: '¿Desea anular la comisión?.',
          idDialog: '#BP_DialogConfirm',
          botones: {
            aceptar: {
              idAceptar: '#BP_btnDialogConfirmar',
              visible: true,
              click: function(){
                $.ajax({
                  method: 'POST',
                  url:  '/main/wsg/procesos-listado-comisiones/eliminar-comision',
                  data: {idComision: _idComision}
                })
                .done(function(jsn){
                  mainDataSourceListadoComisiones.read();                      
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
						});
						break;
				}
			},
		});
		
	}
	
	function estadoFiltro(element) {
		element.kendoDropDownList({
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/main/wsg/procesos-listado-permisos/json-estados/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}
	
	function tiposFiltro(element) {
		element.kendoDropDownList({      
			dataSource:{
				transport: {
					read: {
						dataType: "json",
						url: "/main/wsg/procesos-listado-permisos/json-tipos/"
					}
				}
			},
			dataTextField: "name",
			dataValueField: "id",
			optionLabel: "-- Seleccione --"
		});
	}
	
	function EliminarPermiso(_id){
		
		ModalAcciones({ title: 'Confirme la acción, Eliminar Permiso', url: '/main/wsg/procesos-listado-permisos/eliminar-permiso', data: { _id: _id }, kendo: $("#ListadoPermisos")});
	}
	
	function IngresarPermiso(_id){
		
		ModalAcciones({ title: 'Confirme la acción, Ingresar Permiso', url: '/main/wsg/procesos-listado-permisos/ingresar-permiso', data: { _id: _id }, kendo: $("#ListadoPermisos")});
	}
	
	function ModalRegistro(){
		
		$("#modalPermiso").modal({
			autofocus: false,
			onHide: function(){
				if($("#pep_id").val() != ''){
					LimpiarInputs();
				}
			}
		}).modal('show');
		LimpiarCalendarios();
	}
	
	function ValidarInputs(input){
		
		let _datos = {};
		
		let errores = 0;
		
		input.parent().parent().find('input, select').each(function(index){
			
			if($(this).val() == '' && $(this).attr('id') != 'NI_fileAdjunto' && $(this).attr('id') != 'NI_fileAdjunto_File' && $(this).attr('id') != 'NI_fileAdjunto_Name' && $(this).attr('id') != 'NI_fileAdjunto_Ext'){
				
				$(this).closest('.field').removeClass('info');
				$(this).closest('.field').addClass('error');
				
				$(this).closest('.field').transition({
					animation: 'flash',
					allowRepeats: true
				});
				
				$.toast({
					class: 'error',
					message: $(this).data("error"),
					showProgress: 'bottom',
					classProgress: 'black'
				});
					
				errores++;
					
				return false;
			}
			
			$(this).closest('.field').removeClass('error');
			$(this).closest('.field').addClass('info');
				
			_datos[$(this).attr("name")] = $(this).val();
			
		});
		
		_datos['pep_tpe_id'] = input.data('id');
		
		if($("#pep_id").val() != ''){
			_datos['pep_id'] = $("#pep_id").val();
		}
		
		return (errores == 0) ? RegistroPermiso(_datos) : false;
	
		
	}
	
	function RegistroPermiso(_datos){
		
		$("#modalConfirmarRegistro").modal({
			closable: false,
			onApprove: function(){
				$.ajax({
					method: 'POST',
					url:  '/main/wsg/procesos-listado-permisos/registro-permiso',
					data: {datos: JSON.stringify(_datos), data: _datos}
					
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
						
					}
					
					if(jsn.status == 2){
						
						$.toast({
							position: 'bottom attached',
							class: 'success',
							message: jsn.success,
							displayTime: 5000,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						let tableKendo = $("#ListadoPermisos").data("kendoGrid");
						tableKendo.dataSource.read();
						
						$("#modalPermiso").modal('hide');
						LimpiarInputs();
					}
				});
			},
			onDeny: function(){
				$("#modalPermiso").modal('show');
			}
		}).modal('show');
		
		
	}
	
	function LimpiarCalendarios(){
		
		$("#contentRegistroPermiso .tab.active").find('.ui.calendar').each(function(index){
			
			$(this).calendar('set date', '');
			
			if($(this).calendar('get mode') != 'hour'){
				$(this).calendar('set minDate', new Date());
			}
			
		});
		
	}
	
	function LimpiarInputs(){
		
		let date = new Date();
		
		$("#contentRegistroPermiso .tab.active").find('.ui.calendar').each(function(index){
			
			$(this).calendar('set date', '');
			$(this).calendar('set minDate', date.getFullYear()+'-'+(date.getMonth() + 1)+ '-'+date.getDate() + ' 00:00:00');
			
		});
		
		$("#contentRegistroPermiso").find('input, select').each(function(index){
			
			$(this).val('');
			$(this).closest('.field').removeClass('info');
			$(this).closest('.field').removeClass('error');
			
		});
		
		$("#TabPermisos").find('a').each(function(index){
			
			$(this).removeClass('disabled');
		
		});
		
		let upload = $("#NI_fileAdjunto").data("kendoUpload");
		
		if(upload){
			upload.clearAllFiles();
		}
		 
		 $("#listArchivosAdjuntos").empty();
		
	}
	
	function VerPermiso(id){
		
		$.ajax({
			method: 'POST',
			url:  '/main/wsg/procesos-listado-permisos/ver-permiso',
			data: {_id: id}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$.toast({
					class: 'success',
					message: jsn.success,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
				$("#verPermiso").modal({
					autofocus: false
				}).modal('show');
				
				$("#pep_id__ver_permiso").val(jsn.permiso.pep_id);
				$("#tipoPermisoTitle").text(jsn.permiso.tpe_nombre);
				
				$("#contentVerPermiso").empty();
				$("#contentVerPermiso").append('<h4 class="ui horizontal divider header"><i class="list icon"></i>Detalles</h4>');
				
				$("#contentVerPermiso").append('<div class="ui three steps"><div class="step"><i class="calendar alternate outline icon"></i><div class="content"><div class="title">Fecha Inicial</div><div class="description">'+jsn.permiso.pep_fecha_inicio_texto+'</div>'+
				'</div></div><div class="active step"><div class="content"><div class="description">'+jsn.permiso.pep_fecha_diferencia+'</div></div></div><div class="step"><i class="calendar alternate outline icon"></i><div class="content"><div class="title">Fecha Final</div><div class="description">'+jsn.permiso.pep_fecha_fin_texto+'</div></div></div></div>');
				
				if(jsn.permiso.pep_hora_inicio != null && jsn.permiso.pep_hora_fin != null && jsn.permiso.pep_hora_inicio != '00:00:00' && jsn.permiso.pep_hora_fin != '23:59:00'){
					
					//$("#contentVerPermiso").append('<h4 class="ui horizontal divider header"><i class="clock icon"></i>Horas</h4>');
					$("#contentVerPermiso").append('<div class="ui three steps"><div class="step"><i class="clock outline icon"></i><div class="content"><div class="title">Hora Inicial</div><div class="description">'+jsn.permiso.pep_hora_inicio_texto+'</div></div></div>'+
					'<div class="active step"><div class="content"><div class="description">'+jsn.permiso.pep_hora_diferencia+'</div></div></div><div class="step"><i class="clock outline icon"></i><div class="content"><div class="title">Hora Final</div><div class="description">'+jsn.permiso.pep_hora_fin_texto+'</div></div></div></div>');

				}
				
				if(jsn.permiso.pep_ubg_id_origen != null && jsn.permiso.pep_ubg_id_destino != null){
					
					//$("#contentVerPermiso").append('<h4 class="ui horizontal divider header"><i class="map icon"></i>Destino</h4>');
					
					$("#contentVerPermiso").append('<div class="ui two steps"><div class="step"><i class="map marked alternate icon"></i><div class="content"><div class="title">Origen</div><div class="description">'+jsn.permiso.pep_ubg_id_origen_name+'</div></div></div>'+
					'<div class="step"><i class="map marked alternate icon"></i><div class="content"><div class="title">Destino</div><div class="description">'+jsn.permiso.pep_ubg_id_destino_name+'</div></div></div></div>');
					
				}
				
				//$("#contentVerPermiso").append('<h4 class="ui horizontal divider header"><i class="info circle icon"></i>Motivo</h4>');
				
				$("#contentVerPermiso").append('<div class="ui fluid steps"><div class="step" style="width:100%;"><div class="content"><div class="title"><i class="info circle icon"></i> Motivo</div><div class="description">'+jsn.permiso.pep_motivo+'</div></div></div></div>');
				
				
				if(jsn.files != ''){
					$("#contentVerPermiso").append('<div class="ui fluid steps"><div class="step"><i class="copy outline icon"></i><div class="content" style="width: 90%;"><div class="ui relaxed divided list" id="listArchivosAdjuntosVer"></div></div></div></div>');
				}
				
				$.each(jsn.files, function(key, element) { 
					
					$("#listArchivosAdjuntosVer").append('<div class="item"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green"><i class="eye icon"></i></div><div class="ui blue inverted button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+element.pep_file_extencion +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ element.pep_file_nombre+' / '+ element.pep_file_extencion+' </a><div class="description"> Fecha Registrado: '+ element.pep_file_fecha_created_  +'</div></div></div>');
				});
				
			}
			
			let dropdownlist = $("#Tipos").data("kendoDropDownList");
    		dropdownlist.value(jsn.permiso.pep_tpe_id);
			
		});
		
		
		
	}
	
	function EditarPermiso(id){
		
		$.ajax({
			method: 'POST',
			url:  '/main/wsg/procesos-listado-permisos/ver-permiso',
			data: {_id: id}
		}).done(function(jsn){
			
			if(jsn.status == 1){
				
				$.toast({
					class: 'error',
					message: jsn.error,
					showProgress: 'bottom',
					classProgress: 'black'
				});
				
			}
			
			if(jsn.status == 2){
				
				$("#pep_id").val(jsn.permiso.pep_id);
				
				$("#TabPermisos").find('a').each(function(index){
			
					if($(this).data('id') == jsn.permiso.pep_tpe_id){
						
						$(this).click();
						
						$("#"+$(this).data('tab')).find('input, select').each(function(index){
							
							switch ($(this).attr('name')) {
								case 'pep_fecha_inicio':
									$(this).parent().parent().calendar('set minDate', '' );
									$(this).parent().parent().calendar('set date', jsn.permiso.pep_fecha_inicio );
									
									break;
								case 'pep_fecha_fin':
									$(this).parent().parent().calendar('set minDate', '' );
									$(this).parent().parent().calendar('set date', jsn.permiso.pep_fecha_fin );
									break;
								case 'pep_hora_inicio':
									$(this).parent().parent().calendar('set minDate', '' );
									$(this).parent().parent().calendar('set date', jsn.permiso.pep_hora_inicio );
									break;
								case 'pep_hora_fin':
									$(this).parent().parent().calendar('set minDate', '' );
									$(this).parent().parent().calendar('set date', jsn.permiso.pep_hora_fin );
									break;
								case 'pep_ubg_id_origen':
								case 'pep_ubg_id_destino':
									var dropdownlist = $(this).data("kendoDropDownList");
									 dropdownlist.value(jsn.permiso[$(this).attr('name')]);
									break;
								default:
									$(this).val(jsn.permiso[$(this).attr('name')]);	
									break;
							}
							
						});
					}
					
					$(this).addClass('disabled');
				});
				
				$.each(jsn.files, function(key, element) { 
					
					$("#listArchivosAdjuntos").append('<div class="item"><div class="right floated content"><div class="right floated content"><div class="ui icon buttons"><div class="ui green inverted button" data-tooltip="Mirar el Archivo" data-variation="green"><i class="eye icon"></i></div><div class="ui red inverted button" data-tooltip="Eliminar Archivo" data-variation="red"><i class="trash icon"></i></div><div class="ui blue inverted button" data-tooltip="Descargar Archivo" data-variation="blue" data-position="top right"><i class="arrow circle down icon"></i></div></div></div></div><i class="file '+element.pep_file_extencion +' outline middle aligned icon"></i> <div class="content"><a class="header">'+ element.pep_file_nombre+' / '+ element.pep_file_extencion+' </a><div class="description"> Fecha Registrado: '+ element.pep_file_fecha_created_  +'</div></div></div>');
				});
				
				$("#modalPermiso").modal({
					autofocus: false,
					onShow: function(){
						
					},
					onHide: function(){
						if($("#pep_id").val() != ''){
							LimpiarInputs();
						}
					}
				}).modal('show');
				
			}
			
			
		});
		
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
			toolbar: (data.template) ? [{ template: data.template }] : '',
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
					parameterMap: data.parameterMap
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
			height: data.height,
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
			groupable: (data.groupable) ? { messages: { empty: "Arrastre o Seleccione" } } : false,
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
			dataBound: data.dataBound
		}).data("kendoGrid");
		
		data.input.find('table').css('min-width', '100%');
		data.input.find('.k-toolbar-item').css('width', '100%');
		
	}
	
	function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			context: 'body',
			formatter: {
				date: data.formarter
			},
			text: {
				days: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
				dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mie', 'Jue', 'Vie', 'Sab'],
				dayNames: ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'],
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
				monthsShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
				today: 'Today',
				now: 'Now',
				am: 'AM',
				pm: 'PM'
			},
			minDate: data.date,
			endCalendar: data.endCalendar,
			startCalendar: data.startCalendar,
			popupOptions: {
    			forcePosition:true
			},
			type: data.type,
			onSelect: data.onSelect,
			onChange: data.onChange
		});
	}
	
	function kendoDropDownList(objeto){
		
		objeto.input.kendoDropDownList({
			autoClose: false,
			filter: "contains",
			fillMode: "flat",
			dataTextField: objeto.text,
			dataValueField: objeto.value,
			height: 300,
			dataSource: {
				transport: {
					read: {
						url: objeto.url,
						dataType: "jsonp"
					}
				}
			},
			label: { content: objeto.label},
			change: objeto.change,
			optionLabel: objeto.option
		});
		
	}
	
	function ModalAcciones(data){
		
	let modal = $.modal({
			autofocus: false,
			closable: false,
			title: data.title,
			class: 'basic',
			classTitle: 'center aligned',
			classActions: 'center aligned',
			actions: [{
				text: 'Continuar',
				class: 'green',
				icon: 'check',
				click: function(){
					
					$.ajax({
						method: 'post',
						url: data.url,
						data: data.data
						
					}).done(function(jsn){
							
						if(jsn.status == 1){
							
							$.toast({
								class: 'error',
								message: jsn.error,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						}
							
						if(jsn.status == 2){
								
							$.toast({
								class: 'success',
								message: jsn.success,
								showProgress: 'bottom',
								classProgress: 'black'
							});
						}
						
						let tableKendo = data.kendo.data("kendoGrid");
						tableKendo.dataSource.read();
						
						modal.modal('hide');
						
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
		
		/*data.input.find('.content').text(data.accion);
		
		data.input.modal({
			onApprove: function(){
				
				$.ajax({
					method: 'POST',
					url:  data.url,
					data: {_id: data.id}
					
				}).done(function(jsn){
					
					if(jsn.status == 1){
						
						$.toast({
							class: 'error',
							message: jsn.error,
							showProgress: 'bottom',
							classProgress: 'black'
						});
					}
					
					if(jsn.status == 2){
						
						$.toast({
							class: 'success',
							message: jsn.success,
							showProgress: 'bottom',
							classProgress: 'black'
						});
						
						mainDataSourceListadoPermisos.read();
					}
				});
			}
		}).modal('show');*/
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
	
	
	
	//--------------------------------------------------------------------------------------------------------------//
	
	function RegistroComision(){
		
		MainDialog({
        tipo: 'prompt',
        titulo: 'Nueva solicitud de comisión',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/main/wsg/procesos-listado-comisiones/contenido-nueva-comision/',
          datos: {},
          frmAjx:{
            idFrm: '#PA_frmNuevaComision',
            success: function (data){
              if (data.status == 1){
                if(data.error.PA_iptContenidoComision !== undefined && data.error.PA_iptContenidoComision != '')
                {
                  SetErrMDL('#PA_iptContenidoComision');
                }

                if(data.error.PA_msjErrorGeneral !== undefined && data.error.PA_msjErrorGeneral != '')
                {
                  $('#PA_msjErrorGeneral').html(data.error.PA_msjErrorGeneral);
                }
              }

              if(data.status == 2)
              {
              	
              	let grid = $("#ListadoComisiones").data('kendoGrid');
              	
                grid.read();
              }
            }
          },
          success: function(){
            UpdateMDL();
            
            $('#PA_iptFechaComision').kendoDatePicker({
            	culture: "es-PE",
            	format: "dd/MM/yyyy",
            	min: new Date(),
            	label: {
                	content: "Fecha Comisión",
                	floating: true
            	},
            	change: function(){

	   		      	if($('#PA_iptFechaComision').val() == _fechaHoyFormatPe)
	   		      	{	   		      			   		      		
	   		      		$('#PA_cntHoraRetornoComision').fadeOut();
	   		      	}
	   		      	else
	   		      	{
	   		      		if($('input[name="PA_iptRetorno"]:checked').val() == 1)
	   		      		{
	   		      			$('#PA_cntHoraRetornoComision').fadeIn();
	   		      		}
	   		      		else
	   		      		{
	   		      			$('#PA_cntHoraRetornoComision').fadeOut();
	   		      		}
	   		      	}
				      },
					    open: function(e) {					      
					    }
					  });

					  $('#PA_iptHoraRetornoComision').kendoTimePicker({
					  	format: "HH:mm",
					  	label: {
					  		content: "Hora de retorno estimado",
					  		floating: true
					  	},
					  	//dateInput: false
					  	});

					  $('input[name="PA_iptRetorno"]').click(function(e){
			        if ($(this).is(':checked'))
			        {
			          if($(this).val() == 2)
			          {
			          	$('#PA_cntHoraRetornoComision').fadeOut();
			          }
			          else
			          {
			          	if($('#PA_iptFechaComision').val() == _fechaHoyFormatPe)
			          	{
			          		$('#PA_cntHoraRetornoComision').fadeOut();
			          	}
			          	else
			          	{
			          		$('#PA_cntHoraRetornoComision').fadeIn();
			          	}
			          }
			        }
			      });

          }
        },
        botones: {
          aceptar: {
            idAceptar: '#BP_btnDialogPromptMediumActualizar',
            visible: true,
            texto: 'Guardar y notificar'
          },
          cancelar: {
            idCancelar: '#BP_btnDialogPromptMediumCancelar'
          }
        }
      });
		
	}
	
</script>


<style>
  .divider {
  	background : transparent;
  }
</style>