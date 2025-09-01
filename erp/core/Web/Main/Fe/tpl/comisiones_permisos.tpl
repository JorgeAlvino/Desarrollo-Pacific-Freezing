<div style="width: 100%; background: white; height: 100%;">
	<div class="ui top attached tabular menu" id="menuTotal">
	  <a class="item teal" data-tab="permisos" id="btnAgregarPermiso">Permisos</a>
	  <a class="item violet" data-tab="comisiones">Comisiones</a>
	</div>
	<div class="ui bottom attached tab segment" data-tab="permisos" style="height: calc(100% - 50px);">
		<div id="gridListadoPermisos" class="k-grid-resizable-only-width-_ext"></div>
	</div>
	<div class="ui bottom attached tab segment" data-tab="comisiones" style="height: calc(100% - 50px);">
	  <div id="gridListadoComisiones" class="k-grid-resizable-only-width-_ext"></div>
	</div>
</div>


<script type="x-kendo/template" id="tplToolsPermisos">

	<button class="ui looping pulsating transition teal right labeled icon button disabled modalpermiso">
		<i class="plus icon"></i>
		Nuevo Permiso
	</button>
	
	
</script>

<script type="x-kendo/template" id="tplToolsComisiones">

	<button class="ui looping pulsating transition violet right labeled icon button" id="LR_btnNuevaComision">
		<i class="plus icon"></i>
		Nueva Comisión
	</button>
</div>
	
</script>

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

<div class="ui modal" id="modalPermiso">
	<!--<div class="ui teal top attached looping pulsating transition label"><span class="ui large text" style="font-family: Georgia, serif;">Al guardar el permiso se tiene que ingresar para hacerlo válido y lo revise tu superior.</span></div>-->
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
				<!--<div class="ui mini horizontal divider">-</div>
				<div class="ui tiny horizontal fluid violet card">
					<div class="content">
						<div class="header">Resumen</div>
						<div class="meta">
							<span class="category">Detalles sobre el permiso</span>
						</div>
						<div class="description">
							<li>Fecha del Permiso: <span>---</span></li>
							<li>Hora del Permiso: <span>---</span></li>
							<li>Total de Horas: <span>---</span></li>
						</div>
					</div>
					<div class="extra content">
						<div class="right floated author">
							Fomantic-UI
						</div>
					</div>
				</div>-->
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
							<label>Hora Inicio</label>
							<div class="ui calendar" id="HoraInicioCumpleaños">
								<div class="ui input left icon">
									<i class="calendar icon"></i>
									<input type="text" placeholder="Hora Inicio" readonly name="pep_hora_inicio" class="registro" data-error="Ingrese Hora Inicio">
								</div>
							</div>
						</div>
					</div>
					<div class="two fields">
						<div class="field">
							<label>Fecha Final</label>
							<div class="ui tiny calendar" id="FechaFinalCumpleaños">
								<div class="ui input left icon">
									<i class="calendar icon"></i>
									<input type="text" placeholder="Fecha Final" readonly name="pep_fecha_fin" class="registro" data-error="Ingrese Fecha Final">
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

<div class="ui large modal" id="verPermiso">
	
	<input type="hidden" readonly id="pep_id__ver_permiso">
	
	<h3 class="ui block header">
		<div id="tipoPermisoTitle">Ver Permiso</div>
		<select id="Tipos" class="ui tiny segment"  data-placeholder="---" name=""></select>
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

<div class="ui basic modal" id="ModalAccion" style="text-align: center;">
	<h2 class="ui icon header">
		<i class="exclamation triangle icon yellow"></i>
		<div class="content">
			---
		</div>
	</h2>
  <div class="actions">
    <div class="ui positive ok inverted button">
      <i class="checkmark icon"></i>
      Continuar
    </div>
    <div class="ui red cancel inverted button">
      <i class="times icon"></i>
      cancelar
    </div>
  </div>
</div>

<script type="text/javascript" charset="utf-8">

	kendo.culture("es-PE");
	
	var mainDataSourceListadoComisiones = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/main/wsg/procesos-listado-comisiones/listado-comisiones/",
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
				id: "comision_id",
				fields: {
					comision_id: {editable: false},
					motivo: {type:"string", editable: false},
					f_registro: {type:"date", editable: false},
					hora_inicio: {type:"date", editable: false},
					hora_fin: {type:"date", editable: false},
					estado: {type:"enums", editable: false}
				}
			}
		}
	});
	
	var mainDataSourceListadoPermisos = new kendo.data.DataSource({
		transport: {
			read: {
				url: "/main/wsg/procesos-listado-permisos/listado-permiso/",
				dataType: "jsonp",
				type:'post'
			},
			parameterMap: function (options) {
				var object = {};
				object.params = JSON.stringify($.makeArray(options));
				return object;
			}
		},
		pageSize: 20,//100
		serverPaging: true,
		serverFiltering: true,
		serverSorting: true,
		schema: {
			data: 'data',
			total: 'count',
			model: {
				id: "permiso_id",
				fields: {
					pep_fecha_inicio: { type: "date", editable: false}, 
					pep_fecha_fin: { type: "date", editable: false},
					//pep_hora_fin: { type: "date", editable: false},
					//pep_hora_inicio: { type: "date", editable: false},
					permiso_id: {editable: false},
					permiso_tipo: {type:"enums", editable: false},
					fecha_inicio: {type:"date", editable: false},
					hora_inicio: {type:"date", editable: false},
					fecha_fin: {type:"date", editable: false},
					hora_fin: {type:"date", editable: false},
					permiso_estado: {type:"enums", editable: false},
					pep_estado: {type:"enums", editable: false},
					pep_fecha_inicio: {type: "date", editable: false}
				}
			}
		}
	});
	
	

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

	var startPage = function() {
		
		$(".btnGuardar").click(function(e){
			e.preventDefault();
			
			ValidarInputs($(this));
			
		});
		
		kendoDropDownList({ input: $("#Tipos"), text: 'tpe_nombre', value: 'tpe_id', url: "/main/wsg/procesos-listado-permisos/list-tipos/", change: CambiarTipoPermiso });
		
		$('#TabPermisos .item').tab({
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				switch (tabPath) {
					case 'descansoFisico': 
						InputDateTime({ input: $("#FechaInicio"), type: "date", date: new Date()});
						InputDateTime({ input: $("#FechaFinal"), type: "date", date: new Date()});
						break;
					case 'descansoMedico':
						InputDateTime({ input: $("#FechaInicioMedico"), type: "date", date: new Date()});
						InputDateTime({ input: $("#FechaFinalMedico"), type: "date", date: new Date()});
						SubirArchivosTemporales($("#NI_fileAdjunto"));
						break;
					case 'otros':
						InputDateTime({ input: $("#FechaInicioOtros"), type: "date", date: new Date()});
						InputDateTime({ input: $("#FechaFinalOtros"), type: "date", date: new Date()});
						break;
					case 'permisoHoras':
						InputDateTime({ input: $("#FechaInicioHoras"), type: "date", date: new Date()});
						InputDateTime({ input: $("#HoraInicioHoras"), type: "time"});
						InputDateTime({ input: $("#FechaFinalHoras"), type: "date", date: new Date()});
						InputDateTime({ input: $("#HoraFinalHoras"), type: "time"});
						break;
					case 'vacaciones':
						InputDateTime({ input: $("#FechaInicioVacaciones"), type: "date", date: new Date()});
						InputDateTime({ input: $("#FechaFinalVacaciones"), type: "date", date: new Date()});
						break;
					case 'viajeComision':
						InputDateTime({ input: $("#FechaInicioComision"), type: "date", date: new Date()});
						InputDateTime({ input: $("#FechaFinalComision"), type: "date", date: new Date()});
						kendoDropDownList({ input: $("#Origen"), text: 'ubg_nombre', value: 'ubg_id', url: "/main/wsg/procesos-listado-permisos/json-ubigeo", option: "-Seleccione-", label: "Lugar Origen"});
						kendoDropDownList({ input: $("#Destino"), text: 'ubg_nombre', value: 'ubg_id', url: "/main/wsg/procesos-listado-permisos/json-ubigeo", option: "-Seleccione-", label: "Lugar Destino"});
						break;
					case 'cumpleaños':
						InputDateTime({ input: $("#FechaInicioCumpleaños"), type: "date", date: new Date()});
						InputDateTime({ input: $("#HoraInicioCumpleaños"), type: "time"});
						InputDateTime({ input: $("#FechaFinalCumpleaños"), type: "date", date: new Date()});
						InputDateTime({ input: $("#HoraFinalCumpleaños"), type: "time"});
						break;
				}
			},
			cache: true
			
		});
		
		
		$('#menuTotal .item').tab({
			onFirstLoad: function(tabPath, parameterArray, historyEvent){
				
				if(tabPath == 'permisos'){
					
					var grid = $("#gridListadoPermisos").kendoGrid({
						toolbar: [{ template: kendo.template($("#tplToolsPermisos").html())}],
						dataSource: mainDataSourceListadoPermisos,
						height: "100%",
						filterable: {
							messages: {
								info: "Filtrar Lista:", // sets the text on top of the Filter menu
								filter: "Filtrar", // sets the text for the "Filter" button
								clear: "Limpiar", // sets the text for the "Clear" button
								isTrue: "custom is true", // sets the text for "isTrue" radio button
								isFalse: "custom is false", // sets the text for "isFalse" radio button
								and: "Y",
								or: "O",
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
						scrollable:true,    
						sortable: {
							mode: "multiple",
							allowUnsort: true
						},
						pageable: {
							refresh: true,
							buttonCount: 5,
							messages: {
								display: "Listando {0}-{1} de {2} registros",
								empty: "Sin datos",
							},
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
						columns: [
							/*{ field: "guia_id", title: 'ID',width: '100px' },*/
							//{ field: "", width: "50px", template: "#= tool #", sortable: false},
							{
								headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Datos del Trabajador</div>',
								headerAttributes: { style: "text-align: center;" },
								sticky: true, stickable: true,
								columns: [
									{ 
										title: "ID",
										field: "pep_id",
										headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">ID</div>',
										headerAttributes: { style: "text-align: center;" },
										minResizableWidth: '100px', width: '100px',
										hidden: true, 
										sortable: false, 
										filterable: true,
									},
									{ 
										title: "Persona",
										field: "prs_persona",
										headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Persona</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'white-space:nowrap; overflow: hidden; text-overflow: ellipsis;' },
										minResizableWidth: '200px', width: '300px',
										hidden: false, 
										sortable: true, 
										filterable: true,
									},
									{ 
										title: "DNI",
										field: "prs_doi_numero",
										headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">DNI</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'text-align: center;' },
										minResizableWidth: '150px', 
										width: '200px',
										hidden: true, 
										sortable: false, 
										filterable: true,
									},
								]
							},
							{
								headerTemplate: '<div class="ui fluid basic blue top attached label" style="height: 100%;"></div>',
								headerAttributes: { style: "text-align: center;" },
								columns: [
									{ 
										field: "tpe_nombre", 
										title: 'Tipo Permiso', 
										filterable: {ui: tiposFiltro},
										headerTemplate: '<div class="ui fluid blue basic bottom attached label" style="height: 100%;">Tipo de Permiso</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'text-align: center'},
										minResizableWidth: '200px',
										width: '200px',
										width: 200,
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
										field: 'pep_fecha_inicio',
										title: 'Fecha Inicial (d-m-Y)',
										headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Inicial (d-m-Y) </div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: "text-align: center;" },
										minResizableWidth: '150px', 
										width: '200px',
										width: 200,
										hidden: true, 
										sortable: true, 
										filterable: false,
										format: "{0: dd-MM-yyyy}"
									},
									{
										field: 'pep_fecha_inicio',
										template: "#= pep_fecha_inicio_texto #",
										title: 'Fecha Inicial',
										headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Inicial</div>',
										headerAttributes: { style: "text-align: center;" },
										minResizableWidth: '150px', 
										width: '200px',
										width: 200,
										hidden: false, 
										sortable: false, 
										format: "{0: yyyy-MM-dd}",
										filterable: {
											ui: function(element) {
												element.kendoDatePicker({
													format: "dddd dd MMMM yyyy"
												});
											}
										}
									},
									{
										field: 'pep_fecha_diferencia',
										title: 'Diferencia',
										headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Diferencia</div>',
										headerAttributes: { style: "text-align: center;" },
										minResizableWidth: '150px',
										width: '200px',
										attributes: { style: 'text-align: center'},
										width: 200,
										hidden: false, 
										sortable: false, 
										filterable: false,
										
									},
									{
										field: 'pep_fecha_fin',
										template: "#= pep_fecha_fin_texto #",
										title: 'Fecha Final',
										headerTemplate: '<div class="ui fluid purple basic top attached label" style="height: 100%;">Fecha Final</div>',
										headerAttributes: { style: "text-align: center;" },
										minResizableWidth: '150px',
										width: '200px',
										width: 200,
										hidden: false, 
										sortable: false, 
										filterable: {
											ui: function(element) {
												element.kendoDatePicker({
													format: "dddd dd MMMM yyyy"
												});
											}
										}
										
									},
									{
										field: 'pep_hora_inicio',
										template: "#= pep_hora_inicio_texto #",
										title: 'Hora Inicial',
										headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Hora Inicial</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'text-align: center'},
										minResizableWidth: '150px',
										width: '150px',
										hidden: false, 
										sortable: false,
										filterable: false
										/*filterable: {
											ui: function(element) {
												element.kendoTimePicker({
													format: "hh:mm tt"
												});
											}
										}*/
										
									},
									{
										field: 'pep_hora_diferencia',
										title: 'Diferencia',
										headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Diferencia</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'text-align: center'},
										minResizableWidth: '150px',
										width: '150px',
										hidden: false, 
										sortable: false, 
										filterable: false,
										
									},
									{
										field: 'pep_hora_fin',
										template: "#= pep_hora_fin_texto #",
										title: 'Hora Final',
										headerTemplate: '<div class="ui fluid olive basic top attached label" style="height: 100%;">Hora Final</div>',
										headerAttributes: { style: "text-align: center;" },
										attributes: { style: 'text-align: center'},
										minResizableWidth: '150px',
										width: '150px',
										hidden: false, 
										sortable: false,
										filterable: false
										/*filterable: {
											ui: function(element) {
												element.kendoTimePicker({
													format: "hh:mm tt"
												});
											}
										}*/
										
									}
								]
							},
							{
								headerTemplate: '<div class="ui fluid basic blue top attached label" style="height: 100%;"></div>',
								headerAttributes: { style: "text-align: center;" },
								columns: [
									{ 
										field: 'pep_estado',
										title: 'Estado', 
										headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Estado</div>',
										headerAttributes: { style: "text-align: center;" },
										template: '<div class="ui basic # if (pep_estado == 0) { # label"> Registrado  # } # # if (pep_estado == 1) { # orange label"> Pendiente # } # # if (pep_estado == 2) { # green label"> Aprobado # } # # if (pep_estado == 3) { # violet label"> Rechazado # } # # if (pep_estado == 4) { # red label"> Eliminado # } # </div>',
										attributes: { style: 'text-align: center'},
										minResizableWidth: '100px',
										width: '150px',
										hidden: false, 
										sortable: false,
										filterable: { ui: estadoFiltro}
									},
									{
										title: 'Acciones',
										width: '300px',
										attributes: { style: 'text-align: center'},
										headerTemplate: '<div class="ui fluid blue basic top attached label" style="height: 100%;">Acciones</div>',
										headerAttributes: { style: "text-align: center;" },
										template: '#= tool #'
									}
								]
							},
							
						],
						editable: false,
						dataBound: function () {
							UpdateMDL();
							$('.label.icon').popup();
							
							$(".modalpermiso").click(function(e){
								$("#modalPermiso").modal({
									autofocus: false,
									onHide: function(){
										
										if($("#pep_id").val() != ''){
											LimpiarInputs();
										}
									}
								}).modal('show');
							});
							
							$('.PP_lnkVerItem').click(function(e){
								e.preventDefault();
								
								var _idPermiso = $(this).data('idpermiso');
								MainDialog({
									tipo: 'prompt',
									titulo: 'Datos del permiso',
									tipoContenido: 'ajax',
									idDialog: '#BP_DialogPromptMedium',
									contenido: {
										url: '/main/wsg/procesos-listado-permisos/contenido-ver-permiso/',
										datos: {idPermiso: _idPermiso},
										success: function(){}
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
							
							$('.PP_lnkEditarItem').click(function(e){
								e.preventDefault();
								
								var _idPermiso = $(this).data('idpermiso');        
								MainDialog({
									tipo: 'prompt',
									titulo: 'Modificar solicitud de permiso',
									tipoContenido: 'ajax',
									idDialog: '#BP_DialogPromptMedium',
									contenido: {
										url: '/main/wsg/procesos-listado-permisos/contenido-editar-permiso/',
										datos: {idPermiso: _idPermiso},
										frmAjx:{
											idFrm: '#PP_frmEditarPermiso',
											success: function (data){
												
												if (data.status == 1){
													if(data.error.RP_iptFechaInicioEdit !== undefined && data.error.RP_iptFechaInicioEdit != ''){
														$('.RP_iptFechaInicioEdit').html(data.error.RP_iptFechaInicioEdit);
														SetErrMDL('#RP_iptFechaInicioEdit', true, true);
													}
													
													if(data.error.RP_iptFechaFinEdit !== undefined && data.error.RP_iptFechaFinEdit != ''){
														$('.RP_iptFechaFinEdit').html(data.error.RP_iptFechaFinEdit);
														SetErrMDL('#RP_iptFechaFinEdit', true, true); 
													}
													
													if(data.error.RP_iptMotivoEdit !== undefined && data.error.RP_iptMotivoEdit != ''){
														$('.RP_iptMotivoEdit').html(data.error.RP_iptMotivoEdit);
														SetErrMDL('#RP_iptMotivoEdit', false);
													}
												}
												
												if(data.status == 2){
													mainDataSourceListadoPermisos.read();
												}
											}
										},
										success: function(){
											UpdateMDL();
											
											$('#RP_iptFechaInicioEdit').kendoDatePicker({
												culture: "es-PE",
												//format: "dd/MM/yyyy HH:mm",
												format: "dd/MM/yyyy",
												//timeFormat: "HH:mm",
												min: new Date(),
												change: function(){
													SetKdDtMDL('#RP_iptFechaInicioEdit');
													ClsErrMDL('#RP_iptFechaInicioEdit', true, true);
												},
												open: function(e) {
													//e.preventDefault(); //prevent popup opening
													ClsErrMDL('#RP_iptFechaInicioEdit', true, true);
												}
											});
											
											$('#RP_iptHoraInicioEdit').kendoTimePicker({
												format: "HH:mm",
												change: function(){
													SetKdDtMDL('#RP_iptHoraInicioEdit');
													ClsErrMDL('#RP_iptHoraInicioEdit', true, true);
												},
												open: function(){
													ClsErrMDL('#RP_iptHoraInicioEdit', true, true);
												}
											});
											
											$('#RP_iptFechaFinEdit').kendoDatePicker({
												culture: "es-PE",
												//format: "dd/MM/yyyy HH:mm",
												format: "dd/MM/yyyy",
												//timeFormat: "HH:mm",
												min: new Date(),
												change: function(){
													SetKdDtMDL('#RP_iptFechaFinEdit');
													ClsErrMDL('#RP_iptFechaFinEdit', true, true);
												},
												open: function(e) {
													//e.preventDefault(); //prevent popup opening
													ClsErrMDL('#RP_iptFechaFinEdit', true, true);
												}
											});
											
											$('#RP_iptHoraFinEdit').kendoTimePicker({
												format: "HH:mm",
												change: function(){
													SetKdDtMDL('#RP_iptHoraFinEdit');
													ClsErrMDL('#RP_iptHoraFinEdit', true, true);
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
							
							$('.PP_lnkAnularItem').click(function(e){
								e.preventDefault();
								var _idPermiso = $(this).data('idpermiso');
								MainDialog({
									tipo: 'confirm',
									titulo: 'Advertencia!',
									contenido: '¿Desea Anular el permiso?.',
									idDialog: '#BP_DialogConfirm',
									botones: {
										aceptar: {
											idAceptar: '#BP_btnDialogConfirmar',
											visible: true,
											click: function(){
												$.ajax({
													method: 'POST',
													url:  '/main/wsg/procesos-listado-permisos/anular-permiso',
													data: {idPermiso: _idPermiso}
												}).done(function(jsn){
													mainDataSourceListadoPermisos.read();                      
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
					
/*					$('#LR_btnNuevoPermiso').click(function(e){
			MainDialog({
        tipo: 'prompt',
        titulo: 'Nueva solicitud de permiso',
        tipoContenido: 'ajax',
        idDialog: '#BP_DialogPromptMedium',
        contenido: {
          url: '/main/wsg/procesos-listado-permisos/contenido-nuevo-permiso/',
          datos: {},
          frmAjx:{
            idFrm: '#OA_frmNuevoPermiso',
            success: function (data){
              if (data.status == 1)
              {
                if(data.error.RP_iptFechaInicio !== undefined && data.error.RP_iptFechaInicio != '')
                {
                  $('.RP_iptFechaInicio').html(data.error.RP_iptFechaInicio);
                  SetErrMDL('#RP_iptFechaInicio', true, true);
                }

                if(data.error.RP_iptHoraInicio !== undefined && data.error.RP_iptHoraInicio != '')
                {
                	$('.RP_iptHoraInicio').html(data.error.RP_iptHoraInicio);
                	SetErrMDL('#RP_iptHoraInicio', true, true);
                }
                    
                if(data.error.RP_iptFechaFin !== undefined && data.error.RP_iptFechaFin != '')
                {
                  $('.RP_iptFechaFin').html(data.error.RP_iptFechaFin);
                  SetErrMDL('#RP_iptFechaFin', true, true);
                }

                if(data.error.RP_iptHoraFin !== undefined && data.error.RP_iptHoraFin != '')
                {
                	$('.RP_iptHoraFin').html(data.error.RP_iptHoraFin);
                	SetErrMDL('#RP_iptHoraFin', true, true);
                }
                   
                if(data.error.RP_iptMotivo !== undefined && data.error.RP_iptMotivo != '')
                {
                  $('.RP_iptMotivo').html(data.error.RP_iptMotivo);
                  SetErrMDL('#RP_iptMotivo', false);
                }

                if(data.error.RP_iptLugarOrigen !== undefined && data.error.RP_iptLugarOrigen != '')
                {
                  $('.RP_iptLugarOrigen').html(data.error.RP_iptLugarOrigen);
                  SetErrMDL('#RP_iptLugarOrigen', false);
                }

                if(data.error.RP_iptLugarDestino !== undefined && data.error.RP_iptLugarDestino != '')
                {
                  $('.RP_iptLugarDestino').html(data.error.RP_iptLugarDestino);
                  SetErrMDL('#RP_iptLugarDestino', false);
                }
              }

              if(data.status == 2)
              {
                mainDataSourceListadoPermisos.read();
              }
            }
          },
          success: function(){
            UpdateMDL();
            $('#RP_iptFechaInicio').kendoDatePicker({
            	culture: "es-PE",
            	format: "dd/MM/yyyy",
            	timeFormat: "",
            	min: new Date(),
            	label: {
            		content: "Fecha Inicio",
            		floating: true
            	},
            	change: function(){						        
            		SetKdDtMDL('#RP_iptFechaInicio');
            		ClsErrMDL('#RP_iptFechaInicio', true, true);
            		
            	},
            	open: function(e) {
            		//e.preventDefault(); //prevent popup opening
            		ClsErrMDL('#RP_iptFechaInicio', true, true);
            	}
            	
            });

            var _RP_iptFechaInicio = $('#RP_iptFechaInicio').data("kendoDatePicker");

            $('#RP_iptHoraInicio').kendoTimePicker({
            	format: "HH:mm",
            	label: {
            		content: "Hora Inicio",
            		floating: true
            	},
            	change: function(){
            		SetKdDtMDL('#RP_iptHoraInicio');
            		ClsErrMDL('#RP_iptHoraInicio', true, true);
            	},
            	open: function(e){
            		ClsErrMDL('#RP_iptHoraInicio', true, true);
            	}
            });

            var _RP_ipt_HoraInicio = $('#RP_iptHoraInicio').data("kendoTimePicker");

            _RP_ipt_HoraInicio.enable(false);

            $('#RP_iptFechaFin').kendoDatePicker({
            	culture: "es-PE",
            	format: "dd/MM/yyyy",
            	min: new Date(),
            	label: {
            		content: "Fecha Fin",
            		floating: true
            	},
            	change: function(){						        
            		SetKdDtMDL('#RP_iptFechaFin');
            		ClsErrMDL('#RP_iptFechaFin', true, true);
            	},
            	open: function(e) {
            		//e.preventDefault(); //prevent popup opening
            		ClsErrMDL('#RP_iptFechaFin', true, true);
            	}
            });

            var _RP_iptFechaFin = $('#RP_iptFechaFin').data("kendoDatePicker");

            $('#RP_iptHoraFin').kendoTimePicker({
            	format: "HH:mm",
            	label: {
                	content: "Hora Fin",
                	floating: true
            	},
            	change: function(){
            		SetKdDtMDL('#RP_iptHoraFin');
            		ClsErrMDL('#RP_iptHoraFin', true, true);
            	},
            	open: function(e){
            		ClsErrMDL('#RP_iptHoraFin', true, true);
            	}
            });

            var _RP_iptHoraFin = $('#RP_iptHoraFin').data("kendoTimePicker");

            _RP_iptHoraFin.enable(false);

            //select tipo permiso
            $('#RP_iptTipoPermiso').change(function(e){
              e.preventDefault();
              var _tipoPermiso = $(this).val();

              _RP_ipt_HoraInicio.enable(false);
              _RP_ipt_HoraInicio.value('');
              RtrMDL('#RP_iptHoraInicio', true, true);
              _RP_iptHoraFin.enable(false);
              _RP_iptHoraFin.value('');
              RtrMDL('#RP_iptHoraFin', true, true);

              if(_tipoPermiso == 2 ||_tipoPermiso == 3) // Descanso médico y casos particulares
              {
                _RP_iptFechaInicio.setOptions({
                  min: new Date('{{ fechaMesAtrasFormat }}')
                });

                _RP_iptFechaFin.setOptions({
                  min: new Date('{{ fechaMesAtrasFormat }}')
                });

                $('#cntLugarOrigen').fadeOut();
                $('#cntLugarDestino').fadeOut();
              }
              else if(_tipoPermiso == 4) //permiso por horas
              {
              	_RP_ipt_HoraInicio.enable(true);
              	_RP_iptHoraFin.enable(true);
              }
              else if(_tipoPermiso == 6) //viaje por comision
              {
                $('#cntLugarOrigen').fadeIn();
                $('#cntLugarDestino').fadeIn();
              }
              else if(_tipoPermiso == 7){
              	_RP_ipt_HoraInicio.enable(true);
              	_RP_iptHoraFin.enable(true);
              }
              else
              {
                _RP_iptFechaInicio.setOptions({
                  min: new Date()
                });

                _RP_iptFechaFin.setOptions({
                  min: new Date()
                });

                $('#cntLugarOrigen').fadeOut();
                $('#cntLugarDestino').fadeOut();

              	//_RP_ipt_HoraInicio.enable(false);
              	//_RP_iptHoraFin.enable(false);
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
		});*/
				}
				
				if(tabPath == 'comisiones'){
					
				var grid = $("#gridListadoComisiones").kendoGrid({
    toolbar: [{ template: kendo.template($("#tplToolsComisiones").html())}],
    dataSource: mainDataSourceListadoComisiones,
    height: "100%",
    //filterable: true,
    filterable: {
        messages: {
            info: "Filtrar Lista:", // sets the text on top of the Filter menu
            filter: "Filtrar", // sets the text for the "Filter" button
            clear: "Limpiar", // sets the text for the "Clear" button

            // when filtering boolean numbers
            isTrue: "custom is true", // sets the text for "isTrue" radio button
            isFalse: "custom is false", // sets the text for "isFalse" radio button

            //changes the text of the "And" and "Or" of the Filter menu
            and: "Y",
            or: "O"
        },
        operators: {
            //filter menu for "string" type columns
            string: {
                eq: "Igual a",
                neq: "No es igual a",
                startswith: "Empieza con",
                contains: "Contiene",
                endswith: "Termina con"
            },
            //filter menu for "number" type columns
            number: {
                eq: "Igual a",
                neq: "No es igual a",
                gte: "Es mayor o igual a",
                gt: "Es mayor que",
                lte: "Es menor o igual que",
                lt: "Es menor que"
            },
            //filter menu for "date" type columns
            date: {
                eq: "Es igual a",
                neq: "No es igual a",
                gte: "Es después o igual a",
                gt: "Es después",
                lte: "Es anterior o igual a",
                lt: "Es anterior a"
            },
            //filter menu for foreign key values
            enums: {
                eq: "Es igual a",
                neq: "No es igual a"
            }
        }
    },
    //sortable: true,    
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
      /*{ field: "guia_id", title: 'ID',width: '100px' },*/
      { field: "", width: "50px", template: "#= tool #", sortable: false},
      { field: "comision_id", title: 'Nro.', width:'80px'},
      { field: "motivo", title: 'Motivo', width:'300px'},
      { field: "f_registro", title: 'F. Registro', width:'100px', format:"{0:dd/MM/yyyy}"},
      { field: "hora_inicio", title: 'H. Inicio', width:'100px', format:"{0:t}", filterable: false},      
      { field: "hora_fin", title: 'H. fin', width:'100px', format:"{0:t}", filterable: false},
      { field: "estado", title: 'Estado', width:'100px', filterable: {ui: estadoFiltro}}
    ],
    editable: false,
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
  }).data("kendoGrid");
  
  $('#LR_btnNuevaComision').click(function(e){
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
                mainDataSourceListadoComisiones.read();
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
    });
  
  
			}
		}
	});


		var _fechaHoyFormatPe = '{{ fechaHoyFormatPe }}';



    {% if verPermiso %}
      MainDialog({
          tipo: 'prompt',
          titulo: 'Datos del permiso',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/main/wsg/procesos-listado-permisos/contenido-ver-permiso/',
            datos: {idPermiso: {{ idAccion }}},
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
    {% endif %}

    {% if verComision %}
      MainDialog({
          tipo: 'prompt',
          titulo: 'Datos de la comisión',
          tipoContenido: 'ajax',
          idDialog: '#BP_DialogPromptMedium',
          contenido: {
            url: '/main/wsg/procesos-listado-comisiones/contenido-ver-comision/',
            datos: {idComision: {{ idAccion }}},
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
    {% endif %}

	}
	
	function EliminarPermiso(_id){
		
		ModalAcciones({input: $("#ModalAccion"), url: '/main/wsg/procesos-listado-permisos/eliminar-permiso', id: _id , accion: 'Confirme la acción, Eliminar Permiso...'});
	}
	
	function AprobarPermiso(_id){
		
		ModalAcciones({input: $("#ModalAccion"), url: '/main/wsg/procesos-listado-permisos/aprobar-permiso', id: _id , accion: 'Confirme la acción, Aprobar Permiso...'});
	}
	
	function RechazarPermiso(_id){
		
		ModalAcciones({input: $("#ModalAccion"), url: '/main/wsg/procesos-listado-permisos/rechazar-permiso', id: _id , accion: 'Confirme la acción Rechazar Permiso...'});
	}
	
	function IngresarPermiso(_id){
		
		ModalAcciones({input: $("#ModalAccion"), url: '/main/wsg/procesos-listado-permisos/ingresar-permiso', id: _id , accion: 'Confirme la acción, Ingresar Permiso...'});
	}
	
	function CambiarTipoPermiso(e){
		
		$.ajax({
			method: 'POST',
			url:  '/main/wsg/procesos-listado-permisos/cambiar-tipo-permiso',
			data: {_id: $("#pep_id__ver_permiso").val(), _tipo: e.sender._cascadedValue}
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
				
				$("#tipoPermisoTitle").text(jsn.tipoPermiso.tpe_nombre);
				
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
								case 'pep_fecha_fin':
									let fecha = new Date(jsn.permiso[$(this).attr('name')]);
									InputDateTime({ input: 	$(this).parent().parent(), type: "date", setDate: new Date(fecha.getFullYear(), fecha.getMonth(), fecha.getDate() + 1)});
									break;
								case 'pep_hora_inicio':
								case 'pep_hora_fin':
									InputDateTime({ input: 	$(this).parent().parent(), type: "time", setDate: new Date('2024-01-01 '+jsn.permiso[$(this).attr('name')])});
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
	
	function VerPermiso(id, type){
		
		if(type == 1){
			$("#Tipos").parent().hide();
		}else{
			$("#Tipos").parent().show();
		}
		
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
						
						mainDataSourceListadoPermisos.read();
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
	
	function LimpiarInputs(){
		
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
	
	function ModalAcciones(data){
		
		data.input.find('.content').text(data.accion);
		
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
		}).modal('show');
	}
	
	function InputDateTime(data){
		
		data.input.calendar({
			initialDate: data.setDate,
			context: 'body',
			formatter: {
				date: 'dddd DD "de" MMMM "del" YYYY'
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
			popupOptions: {
    			forcePosition:true
			},
			type: data.type,
			onSelect: function(date, mode){
			}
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
	
	function SubirArchivosTemporales(input, type){   // Recibe el input file y las filtraciones de archivo
	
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
			allowedExtensions: extensions[type],	// Extensiones permitidos segun el valor de la variable "type"
		},
		multiple: true,
		dropZone: input.parent(),
		localization: {
			select: "Seleccione o arrastre aquí el archivo a actualizar.",
			uploadFail: "Error, No se pudo subir el archivo. Intente de nuevo.",
			invalidFileExtension: "Error, Subir archivos con las siguientes extensiones: "+ extensions[type],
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
					classProgress: 'black'
				});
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
	
</script>

<style>
  .item-calendario small{
    float: left;
    padding: 2px 0px;
    font-size: 9.6px;
    color: #FFF;
  }
  .divider {
  	background : transparent;
  }
</style>