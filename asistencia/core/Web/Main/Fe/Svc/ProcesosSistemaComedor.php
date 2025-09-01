<?php
class Main_Fe_Svc_ProcesosSistemaComedor
{

	public function getReservaComedor(){
		
		header('Content-Type: application/json');

		$codigo = $_POST['iptCodigo'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];
		
		if($codigo === ''){
			echo json_encode(['status' => 1, 'error' => 'No se aceptan datos en blanco.']);
			exit();
		}
		
		$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
		$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
		
		$fecha = new DateTime('now');
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		
		$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_taa_codigo' => $codigo]);
		
		if(!$rsPersonaTarjetaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'No tiene registro de ingreso en el sistema de asistencia']);
			exit();
		}
		
		$tblPersona = new Main_Ds_Persona();
		$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);
		
		if(!$rsPersona){
			
			echo json_encode(['status' => 1, 'error' => 'No se encuentra datos del trabajador']);
			exit();
		}
		
		if($rsPersona['persona_estado'] != 1){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no se encuentra activo en el sistema']);
			exit();
		}
	
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
		
		if (!in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) {
			
			echo json_encode(['status' => 1,'persona' => $rsPersona, 'error' => 'Solo permite a trabajadores Obreros.']);
			exit();
					
		}
		
		$tblPersonaConcesionario = new Main_Ds_PersonaConcesionario();
		
		$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $rsLocalidadAcceso['loa_loc_id'], 'prscn_estado' => 1]);
		
		if(!$rsPersonaConcesionario){
			
			echo json_encode(['status' => 1, 'error' => 'No se encuentra concesionario activo en la localidad']);
			exit();
			
		}

		$now = new DateTime('now');

		if (!in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { // empleado

			if(!isset($rsPersonaConcesionario['prscn_hora_inicio_empleado']) || !isset($rsPersonaConcesionario['prscn_hora_final_empleado'])) {
				echo json_encode(['status' => 1, 'error' => 'El concesionario no tiene horarios definidos para empleados.']);
				exit();
			}
		
			$empleadoInicio = new DateTime($rsPersonaConcesionario['prscn_hora_inicio_empleado']);
			$empleadoFinal = new DateTime($rsPersonaConcesionario['prscn_hora_final_empleado']);

			if ($now < $empleadoInicio || $now > $empleadoFinal) {

				echo json_encode(['status' => 1, 'error' => 'El horario actual no está dentro del rango permitido para empleados. Horario para empleados: ' . $empleadoInicio->format('h:i A') . ' - ' . $empleadoFinal->format('h:i A')]);
				exit();

			}
					
		}

		if (in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { // obrero

			if(!isset($rsPersonaConcesionario['prscn_hora_inicio_obrero']) || !isset($rsPersonaConcesionario['prscn_hora_final_obrero'])) {
				echo json_encode(['status' => 1, 'error' => 'El concesionario no tiene horarios definidos para obreros.']);
				exit();
			}
		
			$obreroInicio = new DateTime($rsPersonaConcesionario['prscn_hora_inicio_obrero']);
			$obreroFinal = new DateTime($rsPersonaConcesionario['prscn_hora_final_obrero']);

			if ($now < $obreroInicio || $now > $obreroFinal) {

				echo json_encode(['status' => 1, 'error' => 'El horario actual no está dentro del rango permitido para obreros. Horario para obreros: ' . $obreroInicio->format('h:i A') . ' - ' . $obreroFinal->format('h:i A')]);
				exit();

			}
					
		}
		
		$tblPersonaReservaComedor = new Main_Ds_PersonaReservaComedor();
		
		$rsPersonaReservaComedor = $tblPersonaReservaComedor->getAll(['prc_prs_doi_numero' => $rsPersona['persona_dni'], 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_tipo_reserva' => ($fecha->format('H') < 15 ) ? 1 : 2 ]);  // Si la hora actual es menor a las 15 horas se buscara almuerzo, de lo contrario sera cena.
		
		if($rsPersonaReservaComedor){
			
			$mensaje = 'No puedes reservar el servicio de ';
			($fecha->format('H') < 15 ) ? $mensaje .= ' Almuerzo ' : $mensaje .= ' Cena ';
			$mensaje .= ' dos veces el mismo dia ';
			
			echo json_encode(['status' => 1, 'error' => $mensaje]);
			exit();
			
		}
		
		$dataReserva = [
			'prc_prs_id'			=> $rsPersona['persona_id'],
			'prc_prs_codigo_unico'	=> $rsPersona['persona_codigo'],
			'prc_prs_doi_numero'	=> $rsPersona['persona_dni'],
			'prc_taa_codigo'		=> $rsPersonaTarjetaAsistencia['pta_taa_codigo'],
			'prc_pra_id'			=> $rsPersonaTarjetaAsistencia['pta_pra_id'],
			'prc_loc_id_reserva'	=> $rsLocalidadAcceso['loa_loc_id'],
			'prc_id_concesionario'  => $rsPersonaConcesionario['prscn_id'],
			'prc_tipo_reserva'		=> ($fecha->format('H') < 15 ) ? 1 : 2
			];
		
		$idPersonaReservaComedor = $tblPersonaReservaComedor->insert($dataReserva);
		
		if($idPersonaReservaComedor){
			
			$this->RegistrarAccionReserva(['id' => $idPersonaReservaComedor, 'type' => 'Reservado', 'obs' => 'Registrar Reserva']);
			$this->RegistrarAccionReserva(['id' => $idPersonaReservaComedor, 'type' => 'Actualizado', 'obs' => 'Asignar Localidad', 'loc' => $rsLocalidadAcceso['loa_loc_id']]);
			
			$response = ['status' => 2, 'persona' => $rsPersona, 'success' => 'Registro de Reserva Exitoso.'];
		}else{
			$response = ['status' => 1, 'error' => 'Hubo un error a procesar la reserva. Por Favor Intente de Nuevo'];
		}
		

		echo json_encode($response);
		
	}
	
	public function getRegistroIngresoComedor(){
		
		header('Content-Type: application/json');
		
		$tblPersonaReservaComedor = new Main_Ds_PersonaReservaComedor();
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$tblLocalidad = new Main_Ds_Localidad();
		$tblPersona = new Main_Ds_Persona();
		$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

		$codigo = $_POST['iptCodigo'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];
		
		$fecha = new DateTime('now');
		
		if($_POST['iptReserva']){
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_id' => $_POST['iptReserva'] ]);
			
			if(!$rsPersonaReservaComedor){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro la reserva']);
				exit();
			}
			
			$tblPersonaReservaComedor->update(['prc_estado' => 'Atendido', 'prc_reservado' => 2, 'prc_atendido' => 1,'prc_loc_id_ingreso' => $rsPersonaReservaComedor['prc_loc_id_reserva'], 'prc_fecha_ingreso' => $fecha->format('Y-m-d H:i:s')], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedor['prc_id']]]);
			
			$rsPersona = $tblPersona->getRow(['prs_doi_numero' => $rsPersonaReservaComedor['prc_prs_doi_numero']]);
			
			if($_POST['iptSegment'] == 'Obreros'){
				
				$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsPersonaReservaComedor['prc_loc_id_reserva']]);
				
				$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedor['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
				
				echo json_encode(['status' => 2, 'persona' => $rsPersona , 'localidad' => $rsLocalidad ,'success' => '¡Reserva Encontrada! - Ingreso Obrero Registrado.', 'mensaje' => 'Imprimiendo Vaucher...']);
				exit();
				
			}
			
			if($_POST['iptSegment'] == 'Empleados'){
				
				$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedor['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
				
				echo json_encode(['status' => 2, 'persona' => $rsPersona, 'success' => '¡Reserva Encontrada! - Ingreso Empleado Registrado.']);
				exit();
				
			}
			
			if($_POST['iptSegment'] == 'Invitados'){
				
				$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedor['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
				
				echo json_encode(['status' => 2, 'persona' => $rsPersona, 'success' => '¡Reserva Encontrada! - Ingreso Invitado Registrado.']);
				exit();
				
			}
		}
		
		if($codigo == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permite datos en blanco.']);
			exit();
		}
		
		$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
		
		
		$rsPersonaReservaComedorObrero = $tblPersonaReservaComedor->getRow(['prc_estado' => 'Asignado' ,'prc_loc_id_reserva' => $rsLocalidadAcceso['loa_loc_id'],'prc_taa_codigo' => $codigo, 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_reservado' => 1, 'prc_asignado_concesionario' => 1, 'prc_tipo_reserva' => ($fecha->format('H') < 15 ) ? 1 : 2]);
		
		if($rsPersonaReservaComedorObrero){
			
			$tblPersonaReservaComedor->update(['prc_estado' => 'Atendido', 'prc_reservado' => 2, 'prc_atendido' => 1,'prc_loc_id_ingreso' => $rsLocalidadAcceso['loa_loc_id'], 'prc_fecha_ingreso' => $fecha->format('Y-m-d H:i:s')], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedorObrero['prc_id']]]);
			
			$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaReservaComedorObrero['prc_prs_doi_numero']);
			
			$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);
			
			$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedorObrero['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
			
			echo json_encode(['status' => 2, 'persona' => $rsPersona , 'localidad' => $rsLocalidad , 'reserva' => ($fecha->format('H') < 15 ) ? 1 : 2 ,'success' => '¡Reserva Encontrada! - Ingreso Obrero Registrado.', 'mensaje' => 'Imprimiendo Vaucher...']);
			exit();
			
		}
		
		$rsPersonaReservaComedorEmpleado = $tblPersonaReservaComedor->getRow(['prc_estado' => 'Asignado' ,'prc_loc_id_reserva' => $rsLocalidadAcceso['loa_loc_id'],'prc_prs_codigo_unico' => $codigo, 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_reservado' => 1, 'prc_asignado_concesionario' => 1, 'prc_tipo_reserva' => ($fecha->format('H') < 15 ) ? 1 : 2]);
		
		if($rsPersonaReservaComedorEmpleado){
			
			$tblPersonaReservaComedor->update(['prc_estado' => 'Atendido', 'prc_reservado' => 2, 'prc_atendido' => 1,'prc_loc_id_ingreso' => $rsLocalidadAcceso['loa_loc_id'], 'prc_fecha_ingreso' => $fecha->format('Y-m-d H:i:s')], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedorEmpleado['prc_id']]]);
			
			$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaReservaComedorEmpleado['prc_prs_doi_numero']);
			
			$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedorEmpleado['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
			
			echo json_encode(['status' => 2, 'persona' => $rsPersona, 'success' => '¡Reserva Encontrada! - Ingreso Empleado Registrado.']);
			exit();
			
		}
		
		$rsPersonaInvitado = $tblPersonaReservaComedor->getRow(['prc_estado' => 'Asignado' ,'prc_loc_id_reserva' => $rsLocalidadAcceso['loa_loc_id'],'prc_prs_doi_numero' => $codigo, 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_reservado' => 1, 'prc_tipo_reserva' => ($fecha->format('H') < 15 ) ? 1 : 2]);
		
		if($rsPersonaInvitado){
			
			$tblPersonaReservaComedor->update(['prc_estado' => 'Atendido', 'prc_reservado' => 2, 'prc_atendido' => 1,'prc_loc_id_ingreso' => $rsLocalidadAcceso['loa_loc_id'], 'prc_fecha_ingreso' => $fecha->format('Y-m-d H:i:s')], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaInvitado['prc_id']]]);
			
			$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaInvitado['prc_prs_doi_numero']);
			
			$this->RegistrarAccionReserva(['id' => $rsPersonaInvitado['prc_id'], 'type' => 'Atendido', 'obs' => 'Atender Reserva']);
			
			echo json_encode(['status' => 2, 'persona' => $rsPersona, 'success' => '¡Reserva Encontrada! - Ingreso Invitado Registrado.']);
			exit();
			
		}
		
		echo json_encode(['status' => 1, 'error' => 'No se encontró la reserva.']);
		exit();
	}
	
	public function getConsultaReserva(){
		
		header('Content-Type: application/json');
		
		$codigo = $_POST['iptCodigo'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];
		
		if($codigo == ''){
			echo json_encode(['status' => 1, 'error' => 'No se permiten datos en blanco']);
			exit();
		}
		
		$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
		$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
		
		$fecha = new DateTime('now');
		$tblPersonaReservaComedor = new Main_Ds_PersonaReservaComedor();
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$tblLocalidad = new Main_Ds_Localidad();
		$tblPersona = new Main_Ds_Persona();
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
			->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR])
			->where('_prc.prc_prs_codigo_unico = :codigo OR  _prc.prc_taa_codigo = :tarjeta', ['codigo' => $codigo, 'tarjeta' => $codigo], true)
			->where('DATE(_prc.prc_fecha_created_) = :date',['date' => $fecha->format('Y-m-d')], true )
			->where('_prc.prc_reservado = :reservado', ['reservado' => 1], true)
			->where('_prc.prc_tipo_reserva = :reserva', ['reserva' => ($fecha->format('H') < 15 ) ? 1 : 2], true)
			->where('_prc.prc_estado != :estado', ['estado' => 'Eliminado'], true); 
		
		$sql->prepare();
		
		$rsPersonaReservaComedor = $sql->fetchRow();
		
		if($rsPersonaReservaComedor){
			
			$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaReservaComedor['prc_prs_doi_numero']);
			
			$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsPersonaReservaComedor['prc_loc_id_reserva']]);
			
			$this->RegistrarAccionReserva(['id' => $rsPersonaReservaComedor['prc_id'], 'type' => 'Consultado', 'obs' => 'Consultar Reserva']);
			
			echo json_encode(['status' => 2,'reserva_comedor' => $rsPersonaReservaComedor, 'persona' => $rsPersona , 'localidad' => $rsLocalidad , 'reserva' => ($fecha->format('H') < 15 ) ? 1 : 2 ,'success' => '¡Reserva Encontrada!']);
			exit();
			
		}else{
			
			echo json_encode(['status' => 1, 'error' => 'No se encontró la reserva.']);
			exit();
		}
	}
	
	public function getReservasDelDia(){
		
		header('Content-Type: application/json');

		$fecha = new DateTime('now');
		
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
		->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR], ['prc_id', 'prc_estado', 'prc_atendido', 'prc_tipo_reserva' => 'IF(_prc.prc_tipo_reserva = 1, "Almuerzo", "Cena")'])
		->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _prc.prc_prs_id',['prs_id', 'prs_nombres' => 'concat_ws(" ", _prs.prs_nombres,_prs.prs_apellido_paterno, _prs.prs_apellido_materno)', 'prs_doi_numero','prs_gro_id'])
		->joinLeft(['_phe' => TBL_PERSONA_EMPRESA],'_phe.phe_prs_id = _prs.prs_id')
		->joinLeft(['_ema' => TBL_EMPRESA_AREA],'_ema.ema_id = _phe.phe_ema_id', ['ema_area' => 'IFNULL(_ema.ema_area, "Invitado")'])
		->joinLeft(['_etr' => TBL_EMPRESA_TIPO_TRABAJADOR], '_etr.etr_id = _phe.phe_etr_id', ['etr_descripcion' => 'IFNULL(_etr.etr_descripcion, "Invitado")'])
		->where('(_phe.phe_principal = :principal AND _phe.phe_estado = :estado) OR _prs.prs_invitado = :invitado', ['principal' => 1, 'estado' => 1, 'invitado' => 1] , true)
		->where('prc_loc_id_reserva = :localidad', ['localidad' => ($_POST['loc']) ? $_POST['loc'] : $_GET['loc'] ], true)
		->where('prc_asignado_concesionario = :asignado', ['asignado' => 1], true)
		->where('DATE(_prc.prc_fecha_created_) = :date',['date' => $fecha->format('Y-m-d')], true )
		->where('_prc.prc_estado != :estado_reserva', ['estado_reserva' => 'Eliminado'], true)
		->order('prc_atendido asc');
		
		($_POST['tabPath'] == 'Obreros' || $_GET['tabPath'] == 'Obreros') ? $sql->where('_etr.etr_id in ('.implode(',',$idsTipoTrabajadorObrero).')', [] , false) : '';
		
		($_POST['tabPath'] == 'Empleados' || $_GET['tabPath'] == 'Empleados') ? $sql->where('_etr.etr_id not in ('.implode(',',$idsTipoTrabajadorObrero).')', [] , false) : '';
		
		($_POST['tabPath'] == 'Invitados' || $_GET['tabPath'] == 'Invitados') ? $sql->where('_prs.prs_invitado = :invitado', ['invitado' => 1], true) : '';
		
		//-----------//
		
		($_POST['almuerzo'] == 'true' && $_POST['cena'] == 'false') ? $sql->where('_prc.prc_tipo_reserva = :tipo', ['tipo' => 1], true) : '';
		($_POST['cena'] == 'true' && $_POST['almuerzo'] == 'false') ? $sql->where('_prc.prc_tipo_reserva = :tipo', ['tipo' => 2], true): '';
		
		(($_POST['atendido'] == 'true' && $_POST['pendiente'] == 'false') || ($_GET['atendido'] == 'true' && $_GET['pendiente'] == 'false')) ? $sql->where('_prc.prc_estado = :estado_', ['estado_' => 'Atendido'], true) : '';
		(($_POST['pendiente'] == 'true' && $_POST['atendido'] == 'false') || ($_GET['pendiente'] == 'true' && $_GET['atendido'] == 'false')) ? $sql->where('_prc.prc_estado != :estado_', ['estado_' => 'Atendido'], true): '';
		
		if($_GET['q'] != ''){
			
			$sql->where('_prs.prs_nombres like "%'.$_GET['q'].'%" or _prs.prs_apellido_paterno like "%'.$_GET['q'].'%" or _prs.prs_doi_numero like "%'.$_GET['q'].'%"', array(), false);
		}
		
		if($_POST['q'] != ''){
			
			$sql->where('_prs.prs_nombres like "%'.$_POST['q'].'%" or _prs.prs_apellido_paterno like "%'.$_POST['q'].'%" or _prs.prs_doi_numero like "%'.$_POST['q'].'%"', array(), false);
		}
		
		$sql->prepare();
		
		$rsPersonaReservaComedor = $sql->fetchAll();
		
		(count($rsPersonaReservaComedor) > 0 ) ? $status = 2 : $status = 1;
		
		echo json_encode(['status' => $status , 'data' => $rsPersonaReservaComedor, 'count' => count($rsPersonaReservaComedor)]);
		
		exit();
		
	}
	
	public function RegistrarAccionReserva($datos){
		
		$tblPersonaReservaComedorHistorial = new Main_Ds_PersonaReservaComedorHistorial();
		
		$tblPersonaReservaComedorHistorial->insert([
			'prch__prc_id'			=> $datos['id'] ?? null,
			'prch__prs_id'			=> 1,
			'prch__prscn_id'		=> ($_SESSION[FE_USER_SESSION]['__persona']['prscn_id']) ? $_SESSION[FE_USER_SESSION]['__persona']['prscn_id'] : 1,
			'prch_type'				=> $datos['type'] ?? null,
			'prch_localidad'		=> $datos['loc'] ?? null,
			'prch_descuento'		=> $datos['desc'] ?? null,
			'prch_observacion'		=> $datos['obs'] ?? null,
			'prch_ip_pc'			=> bmgIP(),
			'prch_adt_emp_id'		=> 0,
			'prch_adt_loc_id'		=> 0
		]);
		
	}
	
}
