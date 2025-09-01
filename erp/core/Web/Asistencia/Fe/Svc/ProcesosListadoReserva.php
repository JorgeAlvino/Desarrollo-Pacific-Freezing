<?php
ini_set('memory_limit', '1024M');
ini_set('max_execution_time', '300');

	class Asistencia_Fe_Svc_ProcesosListadoReserva
	{
		function __construct()
		{
			$this->month = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
						'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
						
			$this->meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre', 'December' => 'Diciembre'];
			
		}
		
		public function listadoReservas(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo($_POST);
			
			echo $callback . '(' . json_encode(['data' => $rsPersonaReservaComedor['rs'], 'count' => $rsPersonaReservaComedor['total'] ]) . ')';
		}
		
		public function ProcesarFechas(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $_POST['inicio']));
			$inicio->setTimezone(new DateTimeZone('America/Lima'));
			$final = new DateTime(preg_replace('/ \(.*\)$/', '', $_POST['final']));
			$final->setTimezone(new DateTimeZone('America/Lima'));
			
			$intervalo = new DateInterval('P1D');
			$periodo = new DatePeriod($inicio, $intervalo, $final->add(new DateInterval('P1D')));
			
			foreach($periodo as $fecha){
				
				$fechas[$this->meses[$fecha->format('F')]] = array_reverse($fechas[$this->meses[$fecha->format('F')]], true);
				$fechas[$this->meses[$fecha->format('F')]]['_'.$fecha->format('Ymd')] = $fecha->format('d');
				$fechas[$this->meses[$fecha->format('F')]] = array_reverse($fechas[$this->meses[$fecha->format('F')]], true);
				
			}
			
			echo $callback . '(' . json_encode(['data' => [array_reverse($fechas, true)]]) . ')';
			
		}
		
		//------------------------------------------ Reservas ------------------------------------------------//
		
		public function ListadoReservasProgramadas(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getListadoReservaComedor($_POST);
			
			echo $callback . '(' . json_encode(['data' => $rsPersonaReservaComedor['rs'], 'count' => $rsPersonaReservaComedor['total'] ]) . ')';
		}
		
		public function ModificarLocalidadReserva(){
			
			header('Content-Type: application/json');
			
			if($_POST['loc'] == 0){
				
				echo json_encode(['status' => 1, 'error' => 'Elige una Localidad']);
				exit();
				
			}
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRowNuevo(['prc_id =' => $_POST['id'], 'prc_estado !=' => 'Eliminado']);
			
			if(!$rsPersonaReservaComedor){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro la reserva o fue "Eliminada"', 'delete' => true]);
				exit();
			}
			
			if($rsPersonaReservaComedor['prc_estado'] == 'Asignado' || $rsPersonaReservaComedor['prc_estado'] == 'Atendido'){
				
				echo json_encode(['status' => 1, 'error' => 'La reserva se encuentra en estado "'.$rsPersonaReservaComedor['prc_estado'].'", no se puede cambiar.']);
				exit();
			}
			
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$rsPersonaConcesionario  = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $_POST['loc'], 'prscn_estado' => 1]);
			
			if(!$rsPersonaConcesionario){
				
				echo json_encode(['status' => 1, 'error' => 'No se encuentro concesionario activo en la localidad.']);
				exit();
				
			}
			
			
			$rsUpdate = $tblPersonaReservaComedor->update(['prc_loc_id_reserva' => $_POST['loc'], 'prc_id_concesionario' => $rsPersonaConcesionario['prscn_id']],['conditions' => 'prc_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar la Localidad']);
				exit();
			}
			
			$this->RegistrarAccionReserva(['id' => $_POST['id'], 'type' => 'Actualizado', 'obs' => 'Asignar Localidad', 'loc' => $_POST['loc']]);
			
			echo json_encode(['status' => 2, 'success' => 'Localidad Modificada']);
			exit();
			
			
		}
		
		public function ModificarDescuentoReserva(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsReserva = $tblPersonaReservaComedor->getRowNuevo(['prc_id =' => $_POST['id'], 'prc_estado != ' => 'Eliminado'], ['prc_estado']);
			
			if(!$rsReserva){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontró la Reserva o fue "Eliminada"', 'delete' => true]);
				exit();
			}
			
			$rsUpdate = $tblPersonaReservaComedor->update(['prc_descuento' => ($_POST['check'] != "false") ? 1 : 0],['conditions' => 'prc_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Hubo un error al actualizar el descuento']);
				exit();
			}
			
			$this->RegistrarAccionReserva(['id' => $_POST['id'], 'type' => 'Actualizado', 'obs' => ($_POST['check'] != "false") ? 'Asignar Descuento' : 'Remover Descuento', 'desc' => ($_POST['check'] != "false") ? 1 : 0]);
			
			echo json_encode(['status' => 2, 'success' => 'Descuento Actualizado']);
			exit();
			
		}
		
		public function EliminarReserva(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsReserva = $tblPersonaReservaComedor->getRowNuevo(['prc_id =' => $_POST['id']]);
			
			if(!$rsReserva){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro la reserva']);
				exit();
			}
			
			if($rsReserva['prc_estado'] == 'Asignado' || $rsReserva['prc_estado'] == 'Atendido'){
				
				echo json_encode(['status' => 1, 'error' => 'La reserva se encuentra en estado "'.$rsReserva['prc_estado'].'", no se puede eliminar.']);
				exit();
			}
			
			if($rsReserva['prc_estado'] == 'Eliminado'){
				
				echo json_encode(['status' => 2, 'success' => 'Reserva Eliminada']);
				exit();
			}
			
			$rsUpdate = $tblPersonaReservaComedor->update(['prc_estado' => 'Eliminado'],['conditions' => 'prc_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Hubo un error a eliminar']);
				exit();
			}
			
			$this->RegistrarAccionReserva(['id' => $_POST['id'], 'type' => 'Eliminado', 'obs' => 'Eliminar Reserva']);
				
			echo json_encode(['status' => 2, 'success' => 'Reserva Eliminada']);
			exit();
			
		}
		
		public function VerReserva(){
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRowNuevo(['prc_id =' => $_POST['id'], 'prc_estado !=' => 'Eliminado']);
			
			if(!$rsPersonaReservaComedor){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontró la reserva o fue "Eliminada"']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Reserva Encontrada', 'reserva' => $rsPersonaReservaComedor]);
			exit();
			
		}
		
		public function HistorialReserva($fecha = ''){
			header('Content-Type: application/json');
			
			if($fecha == ''){
				
				$fecha = new DateTime('now');
				$fecha->sub(new DateInterval('P1D'));
				
				$sql = new Fw_Ds_Select();
				$sql->select()
					->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR])
					->where('DATE(prc_fecha_created_) < :date', [ 'date' => $fecha->format('Y-m-d')], true)
					->where('prc_id_encargado = :encargado', ['encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true)
					->where('prc_estado != :estado', ['estado' => 'Eliminado'], true);
				
				$sql->prepare();
				
				if(count($sql->fetchAll()) == 0){
					
					echo json_encode(['status' => 1, 'error' => 'No se encuentra reservas']);
					exit();
					
				}
				
			}
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_id_encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']]);
			
			if(count($rsPersonaReservaComedor) == 0){
				
				$fecha->sub(new DateInterval('P1D'));
				$this->HistorialReserva($fecha);
				
			}else{
				
				$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();
				$hoy = new DateTime('now');
				
				foreach($rsPersonaReservaComedor as $reserva){
					
					$rsPersonaReservaComedorVerific = $tblPersonaReservaComedor->getRow(['prc_prs_doi_numero' => $reserva['prc_prs_doi_numero'],'prc_tipo_reserva' => $reserva['prc_tipo_reserva'], 'DATE(prc_fecha_created_)' => $hoy->format('Y-m-d')]);
					
					if(!$rsPersonaReservaComedorVerific){
							
						$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
							
						$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $reserva['prc_loc_id_reserva'], 'prscn_estado' => 1]);
							
						if($rsPersonaConcesionario){
								
							$data=[
								'prc_prs_id' => $reserva['prc_prs_id'],
								'prc_prs_codigo_unico' => $reserva['prc_prs_codigo_unico'],
								'prc_prs_doi_numero' => $reserva['prc_prs_doi_numero'],
								'prc_loc_id_reserva' => $reserva['prc_loc_id_reserva'],
								'prc_tipo_reserva' => $reserva['prc_tipo_reserva'],
								'prc_id_encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
								'prc_id_concesionario' => $rsPersonaConcesionario['prscn_id']
							];
								
							$tblPersonaReservaComedor->insert($data);
								
						}
							
					}
						
				}
				
				echo json_encode(['status' => 2, 'success' => 'Reservas Registradas']);
				exit();
				
			}
			
		}
		
		public function CambiarReserva(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$now = ($_POST['day']) ? new DateTime(preg_replace('/ \(.*\)$/', '', $_POST['day'])) : new DateTime('now');
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $_POST['id'], 'prc_tipo_reserva' => $_POST['tipo'], 'prc_atendido' => 0, 'DATE_FORMAT(prc_fecha_created_, "%Y-%m-%d")' => $now->format('Y-m-d')]);
			
			if(!$rsPersonaReservaComedor){
				
				($_POST['loc'] == 0) ? exit() : '';
				
				$rsPersonaConcesionario  = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $_POST['loc'], 'prscn_estado' => 1]);
			
				if(!$rsPersonaConcesionario){
				
					echo json_encode(['status' => 1, 'error' => 'No se encuentro concesionario activo en la localidad.']);
					exit();
				}
				
				$tblPersona = new Personas_Ds_Persona();
				
				$rsPersona = $tblPersona->getRow(['prs_id' => $_POST['id']]);
				
				$insert = $tblPersonaReservaComedor->insert([
					'prc_prs_id'			=> $rsPersona['prs_id'], 
					'prc_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'], 
					'prc_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
					'prc_loc_id_reserva'	=> $_POST['loc'],
					'prc_tipo_reserva'		=> $_POST['tipo'],
					'prc_id_encargado'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'prc_id_concesionario'  => $rsPersonaConcesionario['prscn_id'],
					'prc_fecha_created_'	=> ($_POST['day']) ? (new DateTime(preg_replace('/ \(.*\)$/', '', $_POST['day'])))->format('Y-m-d H:i:s') : $now->format('Y-m-d H:i:s')
				]);
				
				echo json_encode(['status' => 2, 'success' => 'Reserva Registrada']);
				exit();
				
			}
			
			if($rsPersonaReservaComedor['prc_estado'] == 'Asignado'){
				
				echo json_encode(['status' => 1, 'error' => 'La reserva se encuentra asignada']);
				exit();
				
			}
			
			if($_POST['loc'] == 0){ 
				
				$tblPersonaReservaComedor->delete('prc_id = '.$rsPersonaReservaComedor['prc_id']);
				
				echo json_encode(['status' => 2, 'success' => 'Reserva Removido']);
				exit();
			}
			
			$rsPersonaConcesionario  = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $_POST['loc'], 'prscn_estado' => 1]);
			
			if(!$rsPersonaConcesionario){
				
				echo json_encode(['status' => 1, 'error' => 'No se encuentro concesionario activo en la localidad.']);
				exit();
			}
			
			$rsUpdate = $tblPersonaReservaComedor->update(['prc_loc_id_reserva' => $_POST['loc'], 'prc_id_concesionario'  => $rsPersonaConcesionario['prscn_id']],['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedor['prc_id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Error al actualizar']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Localidad Actualizada']);
			exit();
			
		}
		
		public function RegistrarReserva(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			$tblPersonaReservaComedorHistorial = new Asistencia_Ds_PersonaReservaComedorHistorial();
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$rsPersonaConcesionario  = $tblPersonaConcesionario->getRow(['prscn_id_localidad' => $_POST['loc'], 'prscn_estado' => 1]);
			
			if(!$rsPersonaConcesionario){
				
				echo json_encode(['status' => 1, 'error' => 'No se encuentro concesionario activo en la localidad seleccionada.']);
				exit();
				
			}

			$tblPersona = new Personas_Ds_Persona();

			$rsPersona = $tblPersona->getRow(['prs_id' => $_POST['id']]);

			$rsPersonaDatos = $tblPersona->getPersonaIdToDni($rsPersona['prs_doi_numero']);

			$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
			$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();

			$now = new DateTime('now');

			if (!in_array($rsPersonaDatos['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { // empleado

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

			if (in_array($rsPersonaDatos['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { // obrero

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
			
			for($x = 0; $x < $_POST['cant']; $x++){
				
				$insert = $tblPersonaReservaComedor->insert([
					'prc_prs_id'			=> $rsPersona['prs_id'], 
					'prc_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'], 
					'prc_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
					'prc_loc_id_reserva'	=> $_POST['loc'],
					'prc_tipo_reserva'		=> $_POST['tipo'],
					'prc_id_encargado'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'prc_id_concesionario'  => $rsPersonaConcesionario['prscn_id'],
					'prc_descuento'			=> ($_POST['desc'] == 'true') ? 1 : 0,
					'prc_fecha_created_'	=> ($_POST['day']) ? (new DateTime(preg_replace('/ \(.*\)$/', '', $_POST['day'])))->format('Y-m-d H:i:s') : $now->format('Y-m-d H:i:s')
				]);
				
				// Registrar Accion del Registro
				
				$this->RegistrarAccionReserva(['id' => $insert, 'type' => 'Reservado', 'obs' => 'Registrar Reserva']);
				$this->RegistrarAccionReserva(['id' => $insert, 'type' => 'Actualizado', 'obs' => 'Asignar Localidad', 'loc' => $_POST['loc']]);
				
				($_POST['desc'] == 'true') ? $this->RegistrarAccionReserva(['id' => $insert, 'type' => 'Actualizado', 'obs' => 'Asignar Descuento', 'desc' => 1]) : '';
				
			}
			
			echo json_encode(['status' => 2, 'success' => ($_POST['cant'] > 1 ) ? $_POST['cant'].' Reservas Registradas' : '1 Reserva Registrada']);
			exit();
			
			
		}
		
		public function RegistrarAccionReserva($datos){
			
			$tblPersonaReservaComedorHistorial = new Asistencia_Ds_PersonaReservaComedorHistorial();
			
			$tblPersonaReservaComedorHistorial->insert([
					'prch__prc_id'			=> $datos['id'] ?? null,
					'prch__prs_id'			=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'prch_type'				=> $datos['type'] ?? null,
					'prch_localidad'		=> $datos['loc'] ?? null,
					'prch_descuento'		=> $datos['desc'] ?? null,
					'prch_observacion'		=> $datos['obs'] ?? null,
					'prch_ip_pc'			=> $_SESSION[FE_USER_SESSION]['__ip_local'],
					'prch_adt_emp_id'		=> $_SESSION[FE_USER_SESSION]['__empresa']['emp_id'],
					'prch_adt_loc_id'		=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']
					]);
					
		}
		
		//----------------------------------------------------------------------------------------------------//
		
		//------------------------------------------ Descuentos ----------------------------------------------//
		
		public function CambiarDescuento(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$now = new DateTime('now');
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $_POST['id'], 'prc_tipo_reserva' => $_POST['tipo'], 'prc_atendido' => 0, 'DATE_FORMAT(prc_fecha_created_, "%Y-%m-%d")' => $now->format('Y-m-d')]);
			
			if(!$rsPersonaReservaComedor){
				
				echo json_encode(['status' => 1, 'error' => 'No hay reserva']);
				exit();
			}
			
			$rsUpdate = $tblPersonaReservaComedor->update(['prc_descuento' => ($_POST['check'] != "false") ? 1 : 0],['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedor['prc_id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Error al actualizar']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Descuento Actualizado']);
			exit();
			
		}
		
		//----------------------------------------------------------------------------------------------------//
		
		//------------------------------------------ Listados -----------------------------------------------//
		
		public function ListadoBuscarLocalidad(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblLocalidad = new Main_Ds_Localidad();
			
			$rsLocalidad = $tblLocalidad->getAll( ($_POST['loc']) ? [ 'loc_id' => 1] : '');
			
			echo $callback . '(' . json_encode($rsLocalidad) . ')';
			
		}
		
		public function ListadoBuscarArea(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$sql = new Fw_Ds_Select();
			
			$sql->from(['_ema' => TBL_EMPRESA_AREA], array('ema_cod_interno' => 'DISTINCT _ema.ema_cod_interno','ema_area'))
				->where('(_ema.ema_estado = :estado AND _ema.ema_cod_interno IS NOT NULL)', ['estado' => 1 ], true);
			
			if($_POST['idArea'] != ''){
				
				$sql->where('_ema.ema_id in ('.$_POST['idArea'].')', array(),false);
				
			}
			
			$sql->prepare();
			
			echo $callback . '(' . json_encode($sql->fetchAll()) . ')';
			
		}
		
		public function ListadoTipo(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			echo $callback . '(' . json_encode([['type_id' => 1, 'type_nombre' => 'Almuerzo'], ['type_id' => 2, 'type_nombre' => 'Cena']]) . ')';
			
		}
		
		public function ListadoLocalidad(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblLocalidad = new Main_Ds_Localidad();
			
			$rsLocalidad = $tblLocalidad->getAll();
			
			echo $callback . '(' . json_encode($rsLocalidad) . ')';
		}
		
		//-------------------------------------------------------------------------------------------------//
		
		//----------------------------- Funciones para Concesionario -------------------------------------//
		
		public function asignarReservasConcesionario(){
			header('Content-Type: application/json');
			
			$params[]->filter = json_decode($_POST['params'])[0];
			$_POST['params'] = json_encode($params);
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo($_POST);
			
			if($rsPersonaReservaComedor['total'] == 0){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontraron reservas por asignar']);
				exit();
				
			}
			
			foreach($rsPersonaReservaComedor['rs'] as $reserva){
				
				foreach(explode(',', $reserva['_prc_id']) as $id){
					
					$tblPersonaReservaComedor->update(['prc_asignado_concesionario' => 1, 'prc_estado' => 'Asignado'],['conditions' => 'prc_id = ?', 'bind' => [$id]]);
					
					$this->RegistrarAccionReserva(['id' => $id, 'type' => 'Asignado', 'obs' => 'Asignar Reserva al Concesionario']);
					
				}
					
			}
				
			echo json_encode(['status' => 2, 'success' => 'Reservas asignadas al concesionario.']);
			exit();
			
		}
		
		public function removerReservasConcesionario(){
			header('Content-Type: application/json');
			
			$params[]->filter = json_decode($_POST['params'])[0];
			$_POST['params'] = json_encode($params);
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo($_POST);
			
			if($rsPersonaReservaComedor['total'] == 0){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontraron reservas para desasignar']);
				exit();
				
			}
			
			foreach($rsPersonaReservaComedor['rs'] as $reserva){
				
				foreach(explode(',', $reserva['_prc_id']) as $id){
					
					$tblPersonaReservaComedor->update(['prc_asignado_concesionario' => 0, 'prc_estado' => 'Reservado'],['conditions' => 'prc_id = ?', 'bind' => [$id]]);
					
					$this->RegistrarAccionReserva(['id' => $id, 'type' => 'Desasignado', 'obs' => 'Desasignar Reserva del Concesionario']);
					
				}
					
			}
				
			echo json_encode(['status' => 2, 'success' => 'Reservas desasignadas del concesionario.']);
			exit();
			
		}
		
		public function ListadoConcesionario(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$rsPersonaConcesionario = $tblPersonaConcesionario->getListadoConcesionario($_POST);
			
			echo $callback . '(' . json_encode(['data' => $rsPersonaConcesionario['rs'], 'count' => $rsPersonaConcesionario['total'] ]) . ')';
			
		}
		
		public function RegistrarConcesionario(){
			
			header('Content-Type: application/json');
			
			$datos = json_decode($_POST['datos']);
			
			if(strlen($datos->prscn_dni) != 8 && strlen($datos->prscn_dni) != 12){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'Cantidad de dígitos no permitido. DNI (8 Digitos) - CE (12 digitos)', 'input' => 'prscn_dni']]);
				exit();
			}
			
			if(strlen($datos->prscn_cuenta) != 20){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'Cantidad de dígitos no permitido. CCI (20 digitos)', 'input' => 'prscn_cuenta']]);
				exit();
			}

			$datos->prscn_hora_inicio_empleado =  date("H:i:s", strtotime($datos->prscn_hora_inicio_empleado));
			$datos->prscn_hora_final_empleado =  date("H:i:s", strtotime($datos->prscn_hora_final_empleado));
			$datos->prscn_hora_inicio_obrero =  date("H:i:s", strtotime($datos->prscn_hora_inicio_obrero));
			$datos->prscn_hora_final_obrero =  date("H:i:s", strtotime($datos->prscn_hora_final_obrero));

			$datos->prscn_usu_id_creador = $_SESSION[FE_USER_SESSION]['usu_id'];
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_dni' => $datos->prscn_dni]);
			
			if($rsPersonaConcesionario && $rsPersonaConcesionario['prscn_id'] != $datos->prscn_id){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'La identificación ya existe en nuestros registros.', 'input' => 'prscn_dni']]);
				exit();
				
			}
			
			if($datos->prscn_id){
				
				$insert = $tblPersonaConcesionario->update((array)$datos,['conditions' => 'prscn_id = ?', 'bind' => [$datos->prscn_id]]);
				
			}else{
				
				unset($datos->prscn_id);
				
				$insert = $tblPersonaConcesionario->insert((array)$datos);
				
			}
			
			
			if(!$insert){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'Hubo un error al registrar.']]);
				exit();
				
			}
			
			echo json_encode(['status' => 2, 'success' => 'Registro del Invitado Completo']);
			exit();
			
		}
		
		public function EditarConcesionario(){
			
			header('Content-Type: application/json');
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			
			$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_id' => $_POST['id']]);
			
			if(!$rsPersonaConcesionario) {
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro los datos']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'concesionario' => $rsPersonaConcesionario]);
			exit();
			
		}
		
		public function CambiarEstadoConcesionario(){
			
			header('Content-Type: application/json');
			
			$tblPersona = new Personas_Ds_PersonaConcesionario();
			
			$rsPersona = $tblPersona->update(['prscn_estado' => ($_POST['estado'] != "false") ? 1 : 0],['conditions' => 'prscn_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsPersona){
				
				echo json_encode(['status' => 1, 'error' => 'Error al cambiar estado']);
				exit();
			}
			
			$rsPersona = $tblPersona->getRow(['prscn_id' => $_POST['id']]);
			
			$tblPersona->update(['prscn_estado' => 0],['conditions' => 'prscn_id != ? AND prscn_id_localidad = ?', 'bind' => [$rsPersona['prscn_id'], $rsPersona['prscn_id_localidad']]]);
			
			echo json_encode(['status' => 2, 'success' => 'Estado Actualizado']);
			exit();
			
		}
		
		//--------------------------------------------------------------------------------------------------//
		
		//------------------------------------------------ Invitados --------------------------------------//
		
		public function RegistrarInvitado(){
			
			header('Content-Type: application/json');
			
			$datos = json_decode($_POST['datos']);

			$tblPersona = new Personas_Ds_Persona();
			
			$rsPersona = $tblPersona->getRow(['prs_id' => $datos->prs_id]);
			
			if($rsPersona && $rsPersona['prs_id'] != $datos->prs_id){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'La identificación ya existe en nuestros registros.', 'input' => 'prs_doi_numero']]);
				exit();
				
			}
			
			if($datos->prs_id != ""){

				$rsPersona = $tblPersona->getRow(['prs_id' => $datos->prs_id]);

				if(!$rsPersona){

					echo json_encode(['status' => 1, 'error' => ['msg' => 'Hubo un error al encontrar actualizar el registro.', 'input' => 'prs_doi_numero'] ]);
					exit();

				}

				if($rsPersona['prs_estado'] <= 1){

					echo json_encode(['status' => 1, 'error' => ['msg' => 'El trabajador se encuentra en estado activo.', 'input' => 'prs_doi_numero']]);
					exit();

				}

				unset($datos->prs_gro_id);
				unset($datos->prs_nombres);
				unset($datos->prs_apellido_paterno);
				unset($datos->prs_apellido_materno);
				unset($datos->prs_doi_numero);
				
				$insert = $tblPersona->update((array)$datos,['conditions' => 'prs_id = ?', 'bind' => [$datos->prs_id]]);
				
			}else{

				if(strlen($datos->prs_doi_numero) != 8 && strlen($datos->prs_doi_numero) != 12){
				
					echo json_encode(['status' => 1, 'error' => ['msg' => 'Cantidad de dígitos no permitido', 'input' => 'prs_doi_numero']]);
					exit();
				}	

				(strlen($datos->prs_doi_numero) == 8) ? $datos->prs_doi_id = 2 : '';
			
				(strlen($datos->prs_doi_numero) == 12) ? $datos->prs_doi_id = 3 : '';

				$datos->prs_invitado = 1;
				
				$datos->prs_usu_id_creador = $_SESSION[FE_USER_SESSION]['usu_id'];
				$datos->prs_estado = 1;
				unset($datos->prs_id);
				
				$insert = $tblPersona->insert((array)$datos);
				
			}
			
			
			if(!$insert){
				
				echo json_encode(['status' => 1, 'error' => ['msg' => 'Hubo un error al registrar.']]);
				exit();
				
			}
			
			echo json_encode(['status' => 2, 'success' => 'Registro del Invitado Completo']);
			exit();
			
		}
		
		public function EditarInvitado(){
			
			header('Content-Type: application/json');
			
			$tblPersona = new Personas_Ds_Persona();
			
			$rsPersona = $tblPersona->getRowNuevo([($_POST['search'] == "true") ? 'prs_doi_numero =' : 'prs_id =' => $_POST['id']], ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_gro_id', 'prs_doi_numero', 'prs_invitado_empresa', 'prs_invitado_cargo', 'prs_invitado__ema_id', 'prs_invitado_observacion']);
			
			if(!$rsPersona) {
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro los datos']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Registro encontrado', 'invitado' => $rsPersona]);
			exit();
			
		}
		
		public function CambiarEstadoInvitado(){
			
			header('Content-Type: application/json');
			
			$tblPersona = new Personas_Ds_Persona();
			
			$rsPersona = $tblPersona->update(['prs_estado' => ($_POST['estado'] != "false") ? 1 : 0],['conditions' => 'prs_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsPersona){
				
				echo json_encode(['status' => 1, 'error' => 'Error al cambiar estado']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Estado Actualizado']);
			exit();
			
		}
		
		
		//------------------------------------------------------------------------------------------------//
		
		//---------------------------------------- Supervisores ---------------------------------------------------//
		
		public function ListadoSupervisores(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblSupervisores = new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso();
			
			$rsSupervisores = $tblSupervisores->getListadoUsuarioEmpresaLocalidadModuloPermiso($_POST);
			
			echo $callback . '(' . json_encode(['data' => $rsSupervisores['rs'], 'count' => $rsSupervisores['total'] ]) . ')';
			
		}
		
		//------------------------------------------------------------------------------------------------------//
		
		// -------------------------------------- Excels Procesados -------------------------------------------//
		
		public function ListadoReporte(){
			
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$tblPersonaReservaComedorReporte = new Asistencia_Ds_PersonaReservaComedorReporte();
			
			$rsPersonaReservaComedorReporte = $tblPersonaReservaComedorReporte->getListadoReporte($_POST);
			
			echo $callback . '(' . json_encode(['data' => $rsPersonaReservaComedorReporte['rs'], 'count' => $rsPersonaReservaComedorReporte['total'] ]) . ')';
		
			
		}
		
		public function CambiarEstadoExcelProcesado(){
			
			header('Content-Type: application/json');
			
			$tblPersonaReservaComedorReporte = new Asistencia_Ds_PersonaReservaComedorReporte();
			
			$rsUpdate = $tblPersonaReservaComedorReporte->update(['per_res_com_rep_estado' => $_POST['estado']],['conditions' => 'per_res_com_rep_id = ?', 'bind' => [$_POST['id']]]);
			
			if(!$rsUpdate){
				
				echo json_encode(['status' => 1, 'error' => 'Error al actualizar']);
				exit();
			}
			
			echo json_encode(['status' => 2, 'success' => 'Cambio Exitoso']);
			exit();
			
		}
		
		public function DescargarExcelProcesado(){
			
			if(file_exists($_POST['temp']))
			{
				
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="'.$_POST['name'].'.xlsx"');
				header('Content-Transfer-Encoding: binary');
				header('Cache-Control: must-revalidate');
				header('Content-Length: '.filesize($_POST['temp']));
				
				try{
					$page = file_get_contents($_POST['temp']);
					echo $page;
					header('Set-Cookie: fileDownload=true; path=/');
				}catch(Exception $e){
					header('Set-Cookie: fileDownload=false; path=/');	
				}
				exit();
				
			}
			
		}
		
		public function ExcelProcesado(){
			
			header('Content-Type: application/json');
			
			$params[]->filter = json_decode($_GET['params'])[0];
			$_GET['params'] = json_encode($params);
			
			$xlsx = json_decode($_GET['filtros']);
			
			$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
			$rsPersonaConcesionario = $tblPersonaConcesionario->getAll();
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo($_GET);

			$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
			$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
			
			$now = new DateTime('now');
			
			$inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $_GET['inicio']));
			$inicio->setTimezone(new DateTimeZone('America/Lima'));
			
			$final = new DateTime(preg_replace('/ \(.*\)$/', '', $_GET['final']));
			$final->setTimezone(new DateTimeZone('America/Lima'));

			$intervalo = new DateInterval('P1D');
			
			$periodo = new DatePeriod($inicio, $intervalo, $final->add(new DateInterval('P1D')));
			
			//foreach($periodo as $fecha){ $fechas[] = $fecha->format('_Ymd'); }
			
			foreach($periodo as $day){
				$dias[] = $day->format('d/m/Y');
			}
			
			$objPHPExcel = new PHPExcel();
			
			//$objPHPExcel = new Spreadsheet();
			
			$objPHPExcel->getProperties()->setCreator($xlsCreador)
						->setLastModifiedBy($xlsCreador)
						->setTitle($xlsTitle)
						->setSubject($xlsTitle)
						->setDescription($xlsTitle)
						->setKeywords($xlsCategory)
						->setCategory($xlsCategory);
			
			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
			
			$style = [
				'font' => [
					'size' => 12
				],
				'alignment' => [
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
					//'wrapText' => true,
				]
			];
			
			$styleCabecera = [
				'font' => [
					'size' => 20
				],
				'borders' => [
					'outline' => [
						'style' => PHPExcel_Style_Border::BORDER_THICK
					],
				],
				'alignment' => [
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
				],
				'padding' => [
					'top' => 10,
					'bottom' => 10,
					'left' => 10,
					'right' => 10,
				],
			];
			
			$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
			$xlsTitle = 'Listado de reservas de comida según los filtros realizados.';
			$xlsCategory = 'Listado de reservas.';
			
			if($xlsx[0]->reportDiario === true){
			
				$sheet1 = $objPHPExcel->getActiveSheet();
				$sheet1->setTitle('REPORTE DIARIO'); 
						
				$styleArray = array(
							'font' => array(
								'bold' => false,
								'color' => [
	            					'rgb' => 'FFFFFF',
	        					],
	        					'size' => 12
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'borders' => array(
								'outline' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN,
								),
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'rotation' => 90,
								'startcolor' => array(
									'argb' => '006317',
								),
								'endcolor' => array(
									'argb' => '006317',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				
								
				
				$sheet1->mergeCells('A2:N2');
				$sheet1->getRowDimension(2)->setRowHeight(50);
				
				$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A2', 'ALIMENTACION PERSONAL EMPLEADO '. $now->format('Y'));
									
				$sheet1->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet1->getStyle('A2:N2')->applyFromArray($styleCabecera);
	
				$sheet1->getStyle('A4:N4')->applyFromArray($styleArray);
				
				$sheet1->getRowDimension(4)->setRowHeight(30);
				
				//$sheet1->freezePane('O5');
				
				$colorWeek = ['FF40FF','FF2600', 'FF9300','FFFB00','00F900','00FDFF','0433FF'];
				
				$months = ['Enero','Febrero', 'Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
						
				$rowArray = array('Fecha', 'Colaborador', 'DNI', 'Area','Localidad','Almuerzo','Cena','Observacion','Condicion','Costo Almuerzo','Costo Cena','Modalidad A', 'Modalidad C', 'Mes');
						
				$sheet1->fromArray( $rowArray, NULL, 'A4' );
				
				foreach($rowArray as $key => $item){
					
					$sheet1->getColumnDimensionByColumn($key)->setAutoSize(true);
					
				}
							
				$rowsIni = 5;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
				
					foreach($periodo as $fecha){
						
						foreach($rsPersonaReservaComedor['rs'] as $key => $item){
							
							$sheet1->setCellValue('A'.$rowsIni, $fecha->format('d/m/Y'))
								   ->setCellValue('B'.$rowsIni, $item['prs_name'])
								   ->setCellValueExplicit('C'.$rowsIni, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
								   ->setCellValue('D'.$rowsIni, $item['ema_area'])
								   ->setCellValue('E'.$rowsIni, $item['loc_nombre'])
								   ->setCellValue('J'.$rowsIni, '0')
								   ->setCellValue('K'.$rowsIni, '0')
								   ->setCellValue('L'.$rowsIni, 'Sin Descuento')
								   ->setCellValue('M'.$rowsIni, 'Sin Descuento')
								   ->setCellValue('N'.$rowsIni, $months[$fecha->format('n') - 1]);
							
							$explodeFecha = explode(',',$item['_prc_registro_reserva']);
							$explodeTipo = explode(',',$item['_prc_tipo_reserva']);
							
							$Almuerzo = false;
							$Cena = false;
							
							foreach($explodeFecha as $indice => $day){
								
								if($fecha->format('Ymd') == $day){
									
									if($explodeTipo[$indice] == 1){
										
										if($Almuerzo !== false){
											
											$Almuerzo++;
											
											$sheet1->setCellValue('A'.($rowsIni + $Almuerzo), $fecha->format('d/m/Y'))
											   ->setCellValue('B'.($rowsIni + $Almuerzo), $item['prs_name'])
											   ->setCellValueExplicit('C'.($rowsIni + $Almuerzo), $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
											   ->setCellValue('D'.($rowsIni + $Almuerzo), $item['ema_area'])
											   ->setCellValue('E'.($rowsIni + $Almuerzo), $item['loc_nombre'])
											   ->setCellValue('J'.($rowsIni + $Almuerzo), '0')
											   ->setCellValue('K'.($rowsIni + $Almuerzo), '0')
											   ->setCellValue('L'.($rowsIni + $Almuerzo), 'Sin Descuento')
											   ->setCellValue('M'.($rowsIni + $Almuerzo), 'Sin Descuento')
											   ->setCellValue('N'.($rowsIni + $Almuerzo), $months[$fecha->format('n') - 1]);
											
										}
										
										
										$sheet1->setCellValue('F'.($rowsIni + $Almuerzo), 'x');

										if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
											$sheet1->setCellValue('J'.($rowsIni + $Almuerzo), $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_obrero']);

										}else{

											$sheet1->setCellValue('J'.($rowsIni + $Almuerzo), $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_empleado']);

										}

										$sheet1->setCellValue('L'.($rowsIni + $Almuerzo), (explode(',',$item['_prc_descuento'])[$indice] == 1) ? 'Con Descuento' : 'Sin Descuento');
											   
										$sheet1->getStyle('A'.($rowsIni + $Almuerzo))->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => $colorWeek[$fecha->format('w')]]]]);
										$sheet1->getRowDimension(($rowsIni + $Almuerzo))->setRowHeight(40);
										
											   
										($Almuerzo === false) ? $Almuerzo = 0 : '';
										
									}
									
									if($explodeTipo[$indice] == 2){
										
										if($Cena !== false){
											
											$Cena++;
											
											$sheet1->setCellValue('A'.($rowsIni + $Cena), $fecha->format('d/m/Y'))
											   ->setCellValue('B'.($rowsIni + $Cena), $item['prs_name'])
											   ->setCellValueExplicit('C'.($rowsIni + $Cena), $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
											   ->setCellValue('D'.($rowsIni + $Cena), $item['ema_area'])
											   ->setCellValue('E'.($rowsIni + $Cena), $item['loc_nombre'])
											   ->setCellValue('J'.($rowsIni + $Cena), '0')
											   ->setCellValue('K'.($rowsIni + $Cena), '0')
											   ->setCellValue('L'.($rowsIni + $Cena), 'Sin Descuento')
											   ->setCellValue('M'.($rowsIni + $Cena), 'Sin Descuento')
											   ->setCellValue('N'.($rowsIni + $Cena), $months[$fecha->format('n') - 1]);
											
										}
										
										$sheet1->setCellValue('G'.($rowsIni + $Cena), 'x');

										if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
											$sheet1->setCellValue('K'.($rowsIni + $Cena), $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_obrero']);

										}else{

											$sheet1->setCellValue('K'.($rowsIni + $Cena), $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_empleado']);

										}
											   
										$sheet1->setCellValue('M'.($rowsIni + $Cena), (explode(',',$item['_prc_descuento'])[$indice] == 1) ? 'Con Descuento' : 'Sin Descuento');
										
										$sheet1->getStyle('A'.($rowsIni + $Cena))->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => $colorWeek[$fecha->format('w')]]]]);
										$sheet1->getRowDimension(($rowsIni + $Cena))->setRowHeight(40);
										
										($Cena === false) ? $Cena = 0 : '';
										
									}
									
								}
								
							}
							
							$rowsIni = ($Almuerzo > $Cena) ? $rowsIni + $Almuerzo : $rowsIni + $Cena;
							
							$sheet1->getStyle('A'.$rowsIni)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => $colorWeek[$fecha->format('w')]]]]);
							$sheet1->getRowDimension($rowsIni)->setRowHeight(40);
							
							$rowsIni++;
							
						}
						
					}
					
					$sheet1->getStyle('A5'.':N'.$rowsIni)->applyFromArray([ 'font' => [ 'size' => 12 ], 'alignment' => [ 'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER ]]);
					$sheet1->getStyle('A5'.':N'.$rowsIni)->getAlignment()->setWrapText(true);
				}
			}
			
			//------------------------------------------------------------------------------------------------//
			
			if($xlsx[0]->reportConsolidado === true){
				
				if($xlsx[0]->reportDiario === true){
					
					$sheet2 = $objPHPExcel->createSheet();
				}else{
					$sheet2 = $objPHPExcel->getActiveSheet();
				}
			
				$cabeceraSheet2 = array_merge(['Colaborador','DNI', 'Area'], $dias);
				
				$sheet2->setTitle('CONSOLIDADO (MES) '. $now->format('Y')); 
				
				//$sheet2->fromArray( $cabeceraSheet2, NULL, 'A5' );
				
				$styleArray2 = array(
					'font' => array(
						'bold' => false,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 12
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
								'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '4BACC6',
								),
								'endcolor' => array(
									'argb' => '4BACC6',
								),
							),
							'padding' => [
								'top' => 10,
								'bottom' => 10,
								'left' => 10,
								'right' => 10,
							]
						);
				
				//$sheet2->mergeCells('B2:S2');
				$sheet2->getRowDimension(2)->setRowHeight(50);
				
				$sheet2->setCellValue('A2', 'CONSOLIDADO (MES) '. $now->format('Y'));
									
				$sheet2->getStyle('A2')->getAlignment()->setWrapText(true);
									
				//$sheet2->getStyle('C2')->getAlignment()->setWrapText(true);
				//$sheet2->getStyle('C2:P2')->applyFromArray($styleCabecera);
				
				$row = 0;
				
				foreach($cabeceraSheet2 as $key => $item){
					
					$column = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
					
					if($row >= 3){
						
						$row++;
						
						$column2 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
						$sheet2->mergeCells($column.'5:'.$column2.'5');
						$sheet2->setCellValue($column.'5', $item);
						$sheet2->setCellValue($column.'6', 'Almuerzo');
						$sheet2->setCellValue($column2.'6', 'Cena');
						
						$sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
						$sheet2->getStyle($column.'6')->applyFromArray($styleArray2);
						$sheet2->getStyle($column2.'5')->applyFromArray($styleArray2);
						$sheet2->getStyle($column2.'6')->applyFromArray($styleArray2);
						
						$sheet2->getColumnDimension($column)->setAutoSize(true);
						$sheet2->getColumnDimension($column2)->setAutoSize(true);
	
					}else{
						
						$sheet2->mergeCells($column.'5:'.$column.'6');
						$sheet2->setCellValue($column.'5', $item);
						$sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
						$sheet2->getColumnDimension($column)->setAutoSize(true);
						
					}
					
					$row++;
				}
				
				$column3 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
				
				$sheet2->mergeCells($column3.'5:'.$column3.'6');
				$sheet2->setCellValue($column3.'5', 'Total Almuerzo');
				$sheet2->getStyle($column3.'5')->applyFromArray($styleArray2);
				//$sheet2->getColumnDimension($column3)->setAutoSize(true);
				$sheet2->getColumnDimension($column3)->setWidth(20);
				
				$row++;
				
				$column3 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
				
				$sheet2->mergeCells($column3.'5:'.$column3.'6');
				$sheet2->setCellValue($column3.'5', 'Total Cena');
				$sheet2->getStyle($column3.'5')->applyFromArray($styleArray2);
				//$sheet2->getColumnDimension($column3)->setAutoSize(true);
				$sheet2->getColumnDimension($column3)->setWidth(20);
				
				$sheet2->getRowDimension(5)->setRowHeight(30);
				
				$sheet2->freezePane('C7');
				
				$rowsTwo = 7;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
					
						$sheet2->setCellValue('A'.$rowsTwo, $item['prs_name'])
						   ->setCellValueExplicit('B'.$rowsTwo, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
						   ->setCellValue('C'.$rowsTwo, $item['ema_area']);
						   
						   $rowDate = 3;
						   
						   $totalAlmuerzo = 0;
						   $totalCena = 0;
						   
						   foreach($periodo as $fecha){
						   		
						   		$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						   	
						   		$sheet2->setCellValue($rowcolumn.$rowsTwo, ($item[$fecha->format('_Ymd')]['Almuerzo']['count'] > 0) ? $item[$fecha->format('_Ymd')]['Almuerzo']['count']:'');
						   		$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'D9D9D9']]]);
						   		
						   		$rowDate++;
						   		
						   		$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						   	
						   		$sheet2->setCellValue($rowcolumn.$rowsTwo, ($item[$fecha->format('_Ymd')]['Cena']['count'] > 0) ? $item[$fecha->format('_Ymd')]['Cena']['count']: '');
						   		
						   		$rowDate++;
						   		
						   		$totalAlmuerzo+= $item[$fecha->format('_Ymd')]['Almuerzo']['count'];
						   		$totalCena+= $item[$fecha->format('_Ymd')]['Cena']['count'];
						   		
						   }
						  
						$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						
						$sheet2->setCellValue($rowcolumn.$rowsTwo, $totalAlmuerzo);
						$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
						
						$rowDate++;
						$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						$sheet2->setCellValue($rowcolumn.$rowsTwo, $totalCena);
						$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
						
						$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray($style);
						$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
						$sheet2->getRowDimension($rowsTwo)->setRowHeight(40);
						
						$sheet2->getStyle('A'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'DAEEF3']]]);
						   
						$rowsTwo++;
					}
				
				
					$sheet2->setCellValue('A'.$rowsTwo, 'Total General');
					$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray(['font' => ['bold' => true, 'size' => 12],'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER]]);
					$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
					$sheet2->getRowDimension($rowsTwo)->setRowHeight(20);
					
					$rowTotal = 0;
					
					foreach($cabeceraSheet2 as $key => $item){
						
						$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
						
						if($rowTotal >= 3){
							
							$rowTotal++;
							
							$column2 = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
							
							$val = $rowsTwo - 1;
							
							$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
							$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'D9D9D9']]]);
							$sheet2->setCellValue($column2.$rowsTwo, '=SUM('.$column2.'7:'.$column2.($rowsTwo - 1).')');
							
						}
						
						$rowTotal++;
					}
					
					$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
					
					$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
					$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '00B050']]]);
					
					$rowTotal++;
					
					$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
					
					$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
					$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '00B050']]]);
					
					$sheet2->mergeCells('A2:'.$column.'2');
					$sheet2->getStyle('A2:'.$column.'2')->applyFromArray($styleCabecera);
				}
			}
			
			//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
			if($xlsx[0]->reportConsumo === true){
				
				if($xlsx[0]->reportDiario === true || $xlsx[0]->reportConsolidado === true){
					
					$sheet3 = $objPHPExcel->createSheet();
				}else{
					$sheet3 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray3 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '215967',
								),
								'endcolor' => array(
									'argb' => '215967',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
				
				$sheet3->setTitle('CONSUMO POR COLABORADOR'); 
				
				$sheet3->mergeCells('A2:F2');
				$sheet3->getRowDimension(2)->setRowHeight(50);
				
				$sheet3->setCellValue('A2', 'CONSUMO POR COLABORADOR');
									
				$sheet3->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet3->getStyle('A2:F2')->applyFromArray($styleCabecera);

				$sheet3->mergeCells('A4:F4');
				$sheet3->setCellValue('A4', 'Datos');
				$sheet3->getStyle('A4')->applyFromArray($styleArray3);
				$sheet3->getStyle('A4')->getAlignment()->setWrapText(true);
				
				$sheet3->getStyle('A5:F5')->applyFromArray($styleArray3);
				$sheet3->getStyle('A5:F5')->getAlignment()->setWrapText(true);
				
				$rowArray3 =  ['DNI','Colaborador','N° Almuerzos','Costo Almuerzo', 'N° Cena','Costo Cena'];
				$sheet3->fromArray( $rowArray3, NULL, 'A5' );
				
				//$sheet3->freezePane('G5');
				
				foreach($rowArray3 as $key => $item){
					
					$sheet3->getColumnDimensionByColumn($key)->setAutoSize(true);
				
				}
				
				$rowThree = 6;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$totalAlmuerzoCount = 0;
						$totalCenaCount = 0;
						$totalAlmuerzoPrice = 0;
						$totalCenaPrice = 0;
						
						$explodeTipo = explode(',', $item['_prc_tipo_reserva']);
						$explodeConcesionario = explode(',', $item['_prc_id_concesionario']);
						
						foreach($explodeTipo as $indice => $tipo){
							
							if($tipo == 1){
								 $totalAlmuerzoCount++;

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$totalAlmuerzoPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_obrero'];

								}else{

									$totalAlmuerzoPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_empleado'];

								}
								 
							}
							
							if($tipo == 2){
								 $totalCenaCount++;

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$totalCenaPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_obrero'];

								}else{

									$totalCenaPrice += $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_empleado'];

								}
								 
							}
							
						}
						
						$sheet3->setCellValueExplicit('A'.$rowThree, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('B'.$rowThree, $item['prs_name'])
							   ->setCellValue('C'.$rowThree, $totalAlmuerzoCount)
							   ->setCellValue('D'.$rowThree, $totalAlmuerzoPrice)
							   ->setCellValue('E'.$rowThree, $totalCenaCount)
							   ->setCellValue('F'.$rowThree, $totalCenaPrice);
							   
						$sheet3->getStyle('A'.$rowThree.':F'.$rowThree)->getAlignment()->setWrapText(true);
							   
						$rowThree++;
					}
					
					$sheet3->setCellValue('A'.$rowThree, 'Total General');
					$sheet3->setCellValue('C'.$rowThree, '=SUM(C5:C'.($rowThree - 1).')');
					$sheet3->setCellValue('D'.$rowThree, '=SUM(D5:D'.($rowThree - 1).')');
					$sheet3->setCellValue('E'.$rowThree, '=SUM(E5:E'.($rowThree - 1).')');
					$sheet3->setCellValue('F'.$rowThree, '=SUM(F5:F'.($rowThree - 1).')');
					
					$sheet3->getStyle('A'.$rowThree.':F'.$rowThree)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '215967']]]);
					
					$sheet3->getStyle('D5'.':D'.$rowThree)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					$sheet3->getStyle('F5'.':F'.$rowThree)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					
					
					$tableRange = 'A5:F'.$rowThree;
					$sheet3->setAutoFilter($tableRange);
				}
				
			}
			
			//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
			if($xlsx[0]->reportAlmuerzoCena === true){
				
				if($xlsx[0]->reportDiario === true || $xlsx[0]->reportConsolidado === true || $xlsx[0]->reportConsumo === true){
				
					$sheet4 = $objPHPExcel->createSheet();
				}else{
					$sheet4 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray4 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '215967',
								),
								'endcolor' => array(
									'argb' => '215967',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				$sheet4->setTitle('ALMUERZO Y CENA'); 
				$sheet4->mergeCells('A2:L2');
				$sheet4->getRowDimension(2)->setRowHeight(50);
				
				$sheet4->setCellValue('A2', 'ALMUERZO Y CENA');
									
				$sheet4->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet4->getStyle('A2:L2')->applyFromArray($styleCabecera);
				
				
				$rowArray4 =  ['DNI','Colaborador','Descuento','Sin descuento', 'Total General','','','DNI','Colaborador','Descuento','Sin Descuento', 'Total General'];
				
				$sheet4->fromArray( $rowArray4, NULL, 'A4' );
				
				$sheet4->freezePane('M5');

				$sheet4->getStyle('A4:E4')->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '7C9248']]]);
				$sheet4->getStyle('H4:L4')->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '4A8499']]]);
				$sheet4->getStyle('A4:L4')->getAlignment()->setWrapText(true);
				
				foreach($rowArray4 as $key => $item){
					
					$sheet4->getColumnDimensionByColumn($key)->setAutoSize(true);
				
				}
				
				$rowFour = 5;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$totalAlmuerzoPriceCount = 0;
						$totalAlmuerzoPriceDiscount = 0;
						$totalAlmuerzoPriceTotal = 0;
						
						$totalCenaPriceCount = 0;
						$totalCenaPriceDiscount = 0;
						$totalCenaPriceTotal = 0;
						
						$explodeTipo = explode(',', $item['_prc_tipo_reserva']);
						$explodeDescuento = explode(',', $item['_prc_descuento']);
						$explodeConcesionario = explode(',', $item['_prc_id_concesionario']);
						
						foreach($explodeTipo as $indice => $tipo){
							
							if($tipo == 1){

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_obrero'];

								}else{

									$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_empleado'];

								}
								
								($explodeDescuento[$indice] == 1) ? $totalAlmuerzoPriceDiscount += $price : $totalAlmuerzoPriceCount += $price ;
								 
								 $totalAlmuerzoPriceTotal += $price;
							}
							
							if($tipo == 2){

								if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
									$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_obrero'];

								}else{

									$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$indice], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_empleado'];

								}
								
								($explodeDescuento[$indice] == 1) ? $totalCenaPriceDiscount += $price : $totalCenaPriceCount += $price;
								
								$totalCenaPriceTotal += $price;
							}
							
						}
						
						$sheet4->setCellValueExplicit('A'.$rowFour, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('B'.$rowFour, $item['prs_name'])
							   ->setCellValue('C'.$rowFour, $totalAlmuerzoPriceDiscount)
							   ->setCellValue('D'.$rowFour, $totalAlmuerzoPriceCount)
							   ->setCellValue('E'.$rowFour, $totalAlmuerzoPriceTotal)
							   ->setCellValue('F'.$rowFour, '                ')
							   ->setCellValue('G'.$rowFour, '                ')
							   ->setCellValueExplicit('H'.$rowFour, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('I'.$rowFour, $item['prs_name'])
							   ->setCellValue('J'.$rowFour, $totalCenaPriceDiscount)
							   ->setCellValue('K'.$rowFour, $totalCenaPriceCount)
							   ->setCellValue('L'.$rowFour, $totalCenaPriceTotal);
						
						$sheet4->getStyle('A'.$rowFour.':L'.$rowFour)->getAlignment()->setWrapText(true);
						
						$rowFour++;
					}
					
					$sheet4->getStyle('A5:A'.$rowFour)->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'C8D6A1']]]);
					$sheet4->getStyle('H5:H'.$rowFour)->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '9FCBDA']]]);
					
					$sheet4->setCellValue('A'.$rowFour, 'Total General');
					$sheet4->setCellValue('C'.$rowFour, '=SUM(C5:C'.($rowFour - 1).')');
					$sheet4->setCellValue('D'.$rowFour, '=SUM(D5:D'.($rowFour - 1).')');
					$sheet4->setCellValue('E'.$rowFour, '=SUM(E5:E'.($rowFour - 1).')');
					
					$sheet4->getStyle('C'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FF2600']]]);
					$sheet4->getStyle('D'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FFFB00']]]);
					$sheet4->getStyle('E'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '2974FF']]]);
					
					$sheet4->setCellValue('H'.$rowFour, 'Total General');
					$sheet4->setCellValue('J'.$rowFour, '=SUM(J5:J'.($rowFour - 1).')');
					$sheet4->setCellValue('K'.$rowFour, '=SUM(K5:K'.($rowFour - 1).')');
					$sheet4->setCellValue('L'.$rowFour, '=SUM(L5:L'.($rowFour - 1).')');
					
					$sheet4->getStyle('J'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FF2600']]]);
					$sheet4->getStyle('K'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FFFB00']]]);
					$sheet4->getStyle('L'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '2974FF']]]);
					
					$sheet4->getStyle('C5'.':E'.$rowFour)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					$sheet4->getStyle('J5'.':L'.$rowFour)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					
					$tableRange = 'A4:L'.$rowFour;
					$sheet4->setAutoFilter($tableRange);
					
				}
				
				
			}


			//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			if($xlsx[0]->reportResumen === true){
				
				if($xlsx[0]->reportDiario === true || $xlsx[0]->reportConsolidado === true || $xlsx[0]->reportConsumo === true || $xlsx[0]->reportAlmuerzoCena === true){
					
					$sheet5 = $objPHPExcel->createSheet();
				}else{
					$sheet5 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray5 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '808080',
								),
								'endcolor' => array(
									'argb' => '808080',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				$sheet5->setTitle('RESUMEN'); 
				$sheet5->mergeCells('A2:L2');
				$sheet5->getRowDimension(2)->setRowHeight(50);
				
				$sheet5->setCellValue('A2', 'RESUMEN');
									
				$sheet5->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet5->getStyle('A2:L2')->applyFromArray($styleCabecera);
				
				$rowArray5 =  ['Area'];
				
				$sheet5->fromArray( $rowArray5, NULL, 'A6' );
				
				$sheet5->getStyle('A6')->applyFromArray($styleArray5);
				
				$sheet5->freezePane('B7');

				//$sheet5->fromArray( array_merge( $dias, ['TOTAL A','TOTAL C']), NULL, 'B4' );
				
				$rowsFive = 5;
				$columnFive = 1;
				
				$sheet5->getColumnDimension('A')->setWidth(30); 
		
				foreach($dias as $dia){
					
					$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
					
					$sheet5->setCellValue($column.($rowsFive + 1), 'Total A');
					$sheet5->setCellValue($column.$rowsFive, $dia);
					$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
					$sheet5->getStyle($column.($rowsFive + 1))->applyFromArray($styleArray5);
					
					$columnFive++;
					
					$column2 = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
					
					$sheet5->setCellValue($column2.($rowsFive + 1), 'Total B');
					$sheet5->mergeCells($column.$rowsFive.':'.$column2.$rowsFive);
					$sheet5->getStyle($column2.$rowsFive)->applyFromArray($styleArray5);
					$sheet5->getStyle($column2.($rowsFive + 1))->applyFromArray($styleArray5);
					
					$sheet5->getColumnDimension($column)->setAutoSize(true);
					$sheet5->getColumnDimension($column2)->setAutoSize(true);
					
					$columnFive++;
				}
				
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				
				$sheet5->setCellValue($column.$rowsFive, 'Total TOTAL A');
				$sheet5->getColumnDimension($column)->setAutoSize(true);
				$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
				
				$columnFive++;
				
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				
				$sheet5->setCellValue($column.$rowsFive, 'Total TOTAL C');
				$sheet5->getColumnDimension($column)->setAutoSize(true);
				$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
				
				$rowsFive++;
				$rowsFive++;
				
				
				$keyAreas = [];
				
				$TotalAlmuerzo = [];
				$TotalCena = [];
				
				$totalAlmuerzoDescuento = 0;
				$totalCenaDescuento = 0;
				
				$totalAlmuerzoSinDescuento = 0;
				$totalCenaSinDescuento = 0;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$columnFive = 0;
						
						if($item['ema_cod_interno'] === NULL){ 
							
							$item['ema_cod_interno'] = 0;
							$item['ema_area'] = 'Sin Área';
						}
						
						(!array_key_exists($item['ema_cod_interno'], $keyAreas)) ? $keyAreas[$item['ema_cod_interno']] = $rowsFive++ : '';
						
						$keyRow = $keyAreas[$item['ema_cod_interno']];
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue('A'.$keyRow, $item['ema_area']);
						
						$columnFive++;
						
						$explodeTipo = explode(',', $item['_prc_tipo_reserva']);
						$explodeRegistro = explode(',', $item['_prc_registro_reserva']);
						$explodeDescuento = explode(',', $item['_prc_descuento']);
						$explodeConcesionario = explode(',', $item['_prc_id_concesionario']);
						
						foreach($periodo as $fecha){
							
							$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
							
							$val = $sheet5->getCell($column.$keyRow)->getValue();
							
							$total = 0;
							
							foreach($explodeTipo as $key => $tipo){
								
								if($tipo == 1 && $explodeRegistro[$key] == $fecha->format('Ymd')){

									if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
										$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$key], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_obrero'];
	
									}else{
	
										$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$key], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_almuerzo_empleado'];
	
									}
									
									$total += $price ;
									
									($explodeDescuento[$key] == 1) ?  $totalAlmuerzoDescuento += $price : $totalAlmuerzoSinDescuento += $price;
									
								}
								
							}
							
							$sheet5->setCellValue($column.$keyRow, $total + $val);
							
							(!in_array($column, $TotalAlmuerzo)) ? $TotalAlmuerzo[] = $column : '';
							
							$columnFive++;
							
							$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
							
							$val = $sheet5->getCell($column.$keyRow)->getValue();
							
							$total = 0;
							
							foreach($explodeTipo as $key => $tipo){
								
								if($tipo == 2 && $explodeRegistro[$key] == $fecha->format('Ymd')){

									if(in_array($item['phe_etr_id'], $idsTipoTrabajadorObrero)){
											
										$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$key], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_obrero'];
	
									}else{
	
										$price = $rsPersonaConcesionario[array_search(explode(',',$item['_prc_id_concesionario'])[$key], array_column($rsPersonaConcesionario, 'prscn_id'))]['prscn_precio_cena_empleado'];
	
									}
									
									$total += $price ;
									
									($explodeDescuento[$key] == 1) ?  $totalCenaDescuento += $price : $totalCenaSinDescuento += $price;
								}
								
							}
							
							$sheet5->setCellValue($column.$keyRow, $total + $val);
							
							(!in_array($column, $TotalCena)) ? $TotalCena[] = $column : '';
							
							$columnFive++;
						}
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue($column.$keyRow, '=('.implode($keyRow.'+', $TotalAlmuerzo).$keyRow.')');
						
						$columnFive++;
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue($column.$keyRow, '=('.implode($keyRow.'+', $TotalCena).$keyRow.')');
						
						$sheet5->getStyle('B'.$keyRow.':'.$column.$keyRow)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
						
					}
				}
				
				$sheet5->setCellValue('A'.$rowsFive, 'Total General');
				
				for($i = 1; $i <= $columnFive; $i++){
					
					$column = $sheet5->getColumnDimensionByColumn($i)->getcolumnIndex();
					
					$sheet5->setCellValue($column.$rowsFive, '=SUM('.$column.'7:'.$column.($rowsFive - 1).')');
					
				}
				
				$sheet5->getStyle('B'.$rowsFive.':'.$column.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				$sheet5->getStyle('A'.$rowsFive.':'.$column.$rowsFive)->applyFromArray([ 'font' => ['bold' => true ], 'borders' => ['outline' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]]);
				
				$rowsFive += 3;
				
				$sheet5->mergeCells('B'.$rowsFive.':E'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'PAGO ASUMIDO POR LA EMPRESA');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'ALMUERZOS');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$column = $sheet5->getColumnDimensionByColumn($columnFive - 1)->getcolumnIndex();
				//$sheet5->setCellValue('D'.$rowsFive, '=('.$column.($rowsFive - 4).')');
				$sheet5->setCellValue('D'.$rowsFive, $totalAlmuerzoSinDescuento );
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'CENAS');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				//$sheet5->setCellValue('D'.$rowsFive, '=('.$column.($rowsFive - 5).')');
				$sheet5->setCellValue('D'.$rowsFive, $totalCenaSinDescuento );
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'TOTAL');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$sheet5->setCellValue('D'.$rowsFive, '=SUM(D'.($rowsFive - 2).':D'.($rowsFive - 1).')');
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive -= 3;
				
				$sheet5->mergeCells('G'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'PAGO ASUMIDO POR LOS COLABORADORES');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'ALMUERZOS');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, $totalAlmuerzoDescuento );
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'CENAS');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, $totalCenaDescuento );
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'TOTAL');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, '=SUM(I'.($rowsFive - 2).':I'.($rowsFive - 1).')');
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive -= 3;
				
				$sheet5->mergeCells('L'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'TOTAL');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'ASUME EMPRESA');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=(D'.($rowsFive + 2).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'ASUME COLABORADORES');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=(I'.($rowsFive + 1).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'TOTAL GENERAL');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=SUM(N'.($rowsFive - 2).':N'.($rowsFive - 1).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
		
			}
			
			
			try{
				
				$final->sub(new DateInterval('P1D'));
				
				$url = DATA_DIR . DS . 'comedor' . DS . 'reporte_excel_'.$now->format('dmY_His') . '.xlsx';
				
				$tblPersonReservaComedorReporte = new Asistencia_Ds_PersonaReservaComedorReporte();
			
				$rsPersonaReservaComedorReporte = $tblPersonReservaComedorReporte->insert([
					'per_res_com_rep_titulo' => $xlsx[0]->tituloReporte,
					'per_res_com_rep_url' => $url,
					'per_res_com_rep_nombre' => 'Reporte Excel '.$now->format('d/m/Y H:i:s'),
					'per_res_com_rep_extencion' => 'xlsx',
					'per_res_com_rep__prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
					'per_res_com_rep__loc_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
					'per_res_com_rep__emp_id' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
					'per_res_com_rep_fecha_inicial' => $inicio->format('Y-m-d H:i:s'),
					'per_res_com_rep_fecha_final' => $final->format('Y-m-d H:i:s'),
					'per_res_com_rep_tipo_rango' => $xlsx[0]->tipoRangoFecha,
					'per_res_com_rep_filters' => json_encode($_GET)
				]);
				
				if(!$rsPersonaReservaComedorReporte){
					
					http_response_code(404);
					echo json_encode(['status' => 'error', 'message' => 'Error al Insertar']);
					exit();
					
				}
				
			} catch(Exception $e){
				
				http_response_code(404);
				echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
				exit();
				
			}
			
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			//$objWriter->save('php://output');
			$objWriter->save($url);
			
			exit();
			
		}
		
		public function ExcelDiario(){
			
			header('Content-Type: application/json');
			
			$params[]->filter = json_decode($_GET['params'])[0];
			$_GET['params'] = json_encode($params);
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo($_GET);
			
			$now = new DateTime('now');
			
			$inicio = new DateTime(preg_replace('/ \(.*\)$/', '', $_GET['inicio']));
			$inicio->setTimezone(new DateTimeZone('America/Lima'));
			
			$objPHPExcel = new PHPExcel();
			
			//$objPHPExcel = new Spreadsheet();
			
			$objPHPExcel->getProperties()->setCreator($xlsCreador)
						->setLastModifiedBy($xlsCreador)
						->setTitle($xlsTitle)
						->setSubject($xlsTitle)
						->setDescription($xlsTitle)
						->setKeywords($xlsCategory)
						->setCategory($xlsCategory);
			
			$objPHPExcel->getDefaultStyle()->getFont()->setName('Times New Roman')->setSize(10);
			
			$style = [
				'font' => [
					'size' => 12
				],
				'alignment' => [
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
					//'wrapText' => true,
				]
			];
			
			$styleCabecera = [
				'font' => [
					'size' => 20
				],
				'borders' => [
					'outline' => [
						'style' => PHPExcel_Style_Border::BORDER_THICK
					],
				],
				'alignment' => [
					'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
				],
				'padding' => [
					'top' => 10,
					'bottom' => 10,
					'left' => 10,
					'right' => 10,
				],
			];
			
			$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
			$xlsTitle = 'Listado de reservas de comida según los filtros realizados.';
			$xlsCategory = 'Listado de reservas.';
			
			$months = ['Enero','Febrero', 'Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
			
			$sheet1 = $objPHPExcel->getActiveSheet();
			$sheet1->setTitle('RESERVAS DEL DIA'); 
						
				$styleArray = array(
							'font' => array(
								'bold' => true
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'borders' => array(
								'outline' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN,
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				
				$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('A1', $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_nombre'])
									->setCellValue('A2', 'FECHA: '. $inicio->format('d'). ' DE '. strtoupper($months[$inicio->format('n') - 1]). ' DEL '. $inicio->format('Y'))
									->setCellValue('A3', 'CONTROL DE REFRIGERIO');
									
				$sheet1->mergeCells('A1:E1');
				$sheet1->mergeCells('A2:E2');
				$sheet1->mergeCells('A3:E3');
				
				$sheet1->getStyle('A1:E3')->applyFromArray(['font' => ['bold' => true]]);
						
				$rowArray = ['N°', 'APELLIDOS Y NOMBRES', 'HORA INICIO REFRIGERIO', 'HORA FIN REFRIGERIO','FIRMA'];
				
				$sheet1->getStyle('A5:E5')->applyFromArray($styleArray);
						
				$sheet1->fromArray( $rowArray, NULL, 'A5' );
				
				foreach($rowArray as $key => $item){
					
					$sheet1->getColumnDimensionByColumn($key)->setAutoSize(true);
					
				}
				
				$row = 6;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$sheet1->setCellValue('A'.$row, $key + 1)
						->setCellValue('B'.$row, $item['prs_name'])
						->setCellValue('C'.$row, '1:00 PM')
						->setCellValue('D'.$row, '2:00 PM');
						
						$row++;
					}   
					
				}
				
				$tableRange = 'A5:E'.$row;
				$sheet1->setAutoFilter($tableRange);
				
				$nombreXlsx = 'listado-de-reserva-comedor';
			
			// Rename worksheet
			//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
			// Set active sheet index to the first sheet, so Excel opens this as the first sheet
			$objPHPExcel->setActiveSheetIndex(0);
			// Redirect output to a client’s web browser (Excel2007)
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment;filename="'.$nombreXlsx.'.xlsx"');
			header('Cache-Control: max-age=0');
			// If you're serving to IE 9, then the following may be needed
			header('Cache-Control: max-age=1');
			// If you're serving to IE over SSL, then the following may be needed
			header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
			header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
			header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
			header ('Pragma: public'); // HTTP/1.0
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			$objWriter->save('php://output');
			exit;
			
			
			
		}
		
		public function DescargarDocumentacion(){
			
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="Documentación Sistema Comedor.pdf"');
			header('Content-Transfer-Encoding: binary');
			header('Cache-Control: must-revalidate');
			header('Content-Length: '.filesize(DATA_DIR . DS . 'comedor' . DS . 'documentacion' . DS . 'documentación_sistema_comedor_v01.pdf'));
				
			try{
				$page = file_get_contents(DATA_DIR . DS . 'comedor' . DS . 'documentacion' . DS . 'documentación_sistema_comedor_v01.pdf');
				echo $page;
				header('Set-Cookie: fileDownload=true; path=/');
			}catch(Exception $e){
				header('Set-Cookie: fileDownload=false; path=/');	
			}
				
			exit();
			
		}
		
		//-----------------------------------------------------------------------------------------------------//
		
		
		public function ListadoBuscarPersona(){
    	
	    	header('Content-Type: application/json');
	    	
	    	$callback = $_GET['callback'];
	    	
	    	$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
	    	
	    	$sql = new Fw_Ds_Select();
	    	
	    	$sql->select()
	    	->from(['per' => TBL_PERSONA],['prs_id', 'prs_doi_numero','prs_gro_id', 'prs_ingreso',
	    								   'prs_nombres' => 'concat_ws(" ", per.prs_nombres,per.prs_apellido_paterno, per.prs_apellido_materno)' ,
	    								   'prs_select' => 'concat_ws(" - ", concat_ws(" ", per.prs_nombres,per.prs_apellido_paterno),per.prs_doi_numero)'
	    								   ])
	    	->joinLeft(['_per_emp' => TBL_PERSONA_EMPRESA], '_per_emp.phe_prs_id = per.prs_id', ['phe_emp_id'])
	    	->joinLeft(array('_emp' => TBL_EMPRESA), '_emp.emp_id = _per_emp.phe_emp_id', array('emp_id', 'emp_nombre'))
	    	->joinLeft(array('_per_loc' => TBL_PERSONA_LOCALIDAD), '_per_loc.prl_prs_id = per.prs_id', array('prl_loc_id'))
	    	->joinLeft(array('_loc' => TBL_LOCALIDAD), '_loc.loc_id = _per_loc.prl_loc_id', array('loc_id','loc_nombre'))
	    	->joinLeft(array('_emp_area' => TBL_EMPRESA_AREA), '_emp_area.ema_id = _per_emp.phe_ema_id', array('ema_id', 'ema_area'))
	    	->joinLeft(array('_emp_tipo_trab' => TBL_EMPRESA_TIPO_TRABAJADOR), '_emp_tipo_trab.etr_id = _per_emp.phe_etr_id', array('etr_id', 'etr_descripcion'))
	    	->where('(_per_emp.phe_principal = 1 OR _per_emp.phe_principal IS NULL)', array(), false)
	    	->where('(_per_loc.prl_presente = 1 OR _per_loc.prl_presente IS NULL)', array(), false)
	    	->where('(_emp.emp_id = :empresa)', array('empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), true)
	    	->where('per.prs_estado = 1', array(), false);
	    	
	    	if($tipoUsuario != 2){
	    		
	    		$sql->where('(_per_loc.prl_loc_id = :localidad OR per.prs_invitado > 0)', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
	    		
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14798){
	    			$sql->where('_emp_area.ema_cod_interno in (43,37, 46)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 17185){
	    			$sql->where('_emp_area.ema_cod_interno in (57,58)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14535){
	    			$sql->where('_emp_area.ema_cod_interno in (25)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 15068){
	    			$sql->where('_emp_area.ema_cod_interno in (11)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 96){
	    			$sql->where('_emp_area.ema_cod_interno in (04)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 9){
	    			$sql->where('_emp_area.ema_cod_interno in (50, 13)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 124){
	    			$sql->where('_emp_area.ema_cod_interno in (47)', [], false);
	    		}
	    		
	    	/*	$sql->joinLeft(['_per_per' => TBL_PERSONA_PERSONA], '_per_per.php_prs_id_dep = per.prs_id');
	    		$sql->where('_per_per.php_prs_id_sup = '.$_SESSION[FE_USER_SESSION]['usu_prs_id']);*/
	    	}else{
	    		
	    		//$sql->where('(_per_loc.prl_loc_id = :localidad OR per.prs_invitado > 0)', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
	    	}
	    	
	    	
	    	if($_POST['_id'] != ''){ 
	    		
	    		$sql->where('per.prs_id = '.$_POST['_id'], array(), false);
	    		$sql->prepare();
	    		
	    		$personas = $sql->fetchAll();
	    		
	    	}elseif($_GET['q'] != ''){
	    		
	    		$sql->where('per.prs_nombres like "%'.$_GET['q'].'%" or per.prs_apellido_paterno like "%'.$_GET['q'].'%" or per.prs_doi_numero like "%'.$_GET['q'].'%"', array(), false);
	    		$sql->prepare();
	    		
	    		$personas = $sql->fetchAll();
	    		
	    	}else{
	    		
	    		//$sql->where('per.prs_ingreso = 1', [], false);
	    		
	    		if($_POST['empresa'] != ''){ 
	    			$sql->where('_emp.emp_id = '.$_POST['empresa'], array(), false);
	    		}
	    		
	    		if($_POST['localidad'] != ''){ 
	    			$sql->where('_loc.loc_id = '.$_POST['localidad'], array(), false);
	    		}
	    		
	    		if($_POST['tipo_trabajador'] != ''){ 
	    			$sql->where('_emp_tipo_trab.etr_codigo = '.$_POST['tipo_trabajador'], array(), false);
	    		}
	    		
	    		if($_POST['area'] != ''){ 
	    			$sql->where('_emp_area.ema_cod_interno = '.$_POST['area'], array(), false);
	    		}
	    		
	    		$sql->order('per.prs_ingreso desc , per.prs_id asc');
	    		
	    		$sql->prepare();
	    		
	    		$personas = $sql->fetchAll();
	    		
	    		
	    	}
	    	
	    	foreach($personas as $key => $item){
				
				$sqlx = new Fw_Ds_Select();
				$sqlx->select()
					->from(['rs' => TBL_PERSONA_RESERVA_COMEDOR],['prc_cantidad' => 'count(rs.prc_id)','prc_tipo_reserva','prc_loc_id_reserva'])
					->where('rs.prc_prs_id = '.$item['prs_id'], array(), false)
					->where('rs.prc_reservado = 1', array(), false)
					->where('DATE(rs.prc_fecha_created_) = DATE(NOW())', array(), false)
					->group('DATE(rs.prc_fecha_created_)')
					->group('rs.prc_tipo_reserva');
				$sqlx->prepare();
				
				$reservas = $sqlx->fetchAll();
				

				$personas[$key]['prs_reserva_almuerzo'] = false;
				$personas[$key]['prs_reserva_cena'] = false;
				
				foreach($reservas as $data){
					
					if($data['prc_tipo_reserva'] == 1){
						$personas[$key]['prs_reserva_almuerzo'] = true;
						$personas[$key]['prs_loc_reserva_almuerzo'] = $data['prc_loc_id_reserva'];
					}
					
					if($data['prc_tipo_reserva'] == 2){
						$personas[$key]['prs_reserva_cena'] = true;
						$personas[$key]['prs_loc_reserva_cena'] = $data['prc_loc_id_reserva'];
					}
					
				}
				
			}
			
			if($_POST['_id'] != '' || $_GET['q'] != ''){
				
				
				echo json_encode(['status' => 2, 'personas' => $personas]);
				exit();
				
			}else{
				
				echo $callback . '(' . json_encode($personas) . ')';
				
			}
			
		}
		
		public function ListadoBuscarEmpresa(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$sql = new Fw_Ds_Select();
			$sql->from(['eo' => TBL_EMPRESA_ORGANIZACION],array('emo_id','emo_emp_id','emo_organizacion','emo_loc_id'))
				->joinInner(array('em' => TBL_EMPRESA), 'em.emp_id = eo.emo_emp_id',array('emp_id','emp_nombre'))
				->where('em.emp_estado = 1',array(),false)
				->where('eo.emo_estado = 1', array(),false);
			
			if($_POST['idLocalidad'] != ''){
				
				$sql->where('eo.emo_loc_id in ('.$_POST['idLocalidad'].')', array(),false);
				
			}
				
			$sql->prepare();
			$rsEmpresas = $sql->fetchAll();
			
			$data = [];
			foreach($rsEmpresas as $item){
				
				if (!in_array(['emp_id' => $item['emp_id'],'emp_nombre' => $item['emp_nombre']], $data)) {
					$data[] = ['emp_id' => $item['emp_id'],'emp_nombre' => $item['emp_nombre']];
				}
				
			}
			echo $callback . '(' . json_encode($data) . ')';
			
		}
		
		
		
		public function ListadoBuscarTipoTrabajador(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$sql = new Fw_Ds_Select();
			
			$sql->from(['_emp_tipo_trab' => TBL_EMPRESA_TIPO_TRABAJADOR],array('etr_codigo','etr_descripcion'))
				->where('_emp_tipo_trab.etr_estado = 1', array(),false);
				
			if($_POST['idTipoTrabajador'] != ''){
				
				$sql->where('_emp_tipo_trab.etr_id in ('.$_POST['idTipoTrabajador'].')', array(),false);
				
			}
				
			$sql->prepare();
			$rsEmpresasOrganizacion = $sql->fetchAll();
			
			$data = [];
			foreach($rsEmpresasOrganizacion as $item){
				
				if (!in_array(['etr_codigo' => $item['etr_codigo'],'etr_descripcion' => $item['etr_descripcion']], $data)) {
					$data[] = ['etr_codigo' => $item['etr_codigo'],'etr_descripcion' => $item['etr_descripcion']];
				}
				
			}
			
			echo $callback . '(' . json_encode($data) . ')';
			
		}
		
		
		
		public function ListadoBuscarConcesionario(){
			header('Content-Type: application/json');
			
			$callback = $_GET['callback'];
			
			$sql = new Fw_Ds_Select();
			
			$sql->from(['_prscn' => TBL_PERSONA_CONCESIONARIO],array('prscn_id', 'prscn_concesario' => 'concat_ws(" - ", _prscn.prscn_nombre,_prscn.prscn_dni)'))
				->where('_prscn.prscn_estado = 1', array(),false);
				
			$sql->prepare();
			$rsPersonaConcesionario = $sql->fetchAll();
			
			echo $callback . '(' . json_encode($rsPersonaConcesionario) . ')';
			
		}
		
		public function ReservaComedor(){
			header('Content-Type: application/json');

			$fecha = new DateTime('now');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $_POST['_id'], 'prc_tipo_reserva' => $_POST['_tipo'], 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d')]);
			
			$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();
			$rsPersonaLocalidad = $tblPersonaLocalidad->getRow(['prl_prs_id' => $_POST['_id'],'prl_presente' => 1, 'prl_estado' => 1]);
			
			if(!$rsPersonaReservaComedor){
				
				$tblPersona = new Personas_Ds_Persona();
				$rsPersona = $tblPersona->getRow(['prs_id' => $_POST['_id']]);
				
				if($rsPersona){
					
					if($rsPersona['prs_invitado'] != 1){
						
						/*$tblPersonaAsistencia = new Asistencia_Ds_PersonaAsistencia();
						$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_prs_id' => $_POST['_id'], 'pra_fecha_registro' => $fecha->format('Y-m-d'), 'pra_tipo' => 1]);
						
						if($rsPersonaAsistencia){*/
							
							$savePersonaReservaComedor = $tblPersonaReservaComedor->insert([
								'prc_prs_id'			=> $rsPersona['prs_id'], 
								'prc_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'], 
								'prc_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
								'prc_loc_id_reserva'	=> $_POST['_loc'],
								'prc_tipo_reserva'		=> $_POST['_tipo'],
								'prc_descuento'			=> ($_POST['_desc'] === "true") ? 1 : 0,
								'prc_id_encargado'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
								]);
							
							($savePersonaReservaComedor) ? $response = json_encode(['status' => 2, 'id' => $rsPersona['prs_id']]) : $response = json_encode(['status' => 1, 'error' => 'Al parecer hubo un error. Verifique que selecciono la localidad.']);
							
					/*	}else{
							$response = json_encode(['status' => 1, 'error' => 'No se registro su ingreso.']);
						}
						*/
					}else{
						
						$savePersonaReservaComedor = $tblPersonaReservaComedor->insert([
								'prc_prs_id'			=> $rsPersona['prs_id'], 
								'prc_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
								'prc_loc_id_reserva'	=> $_POST['_loc'],
								'prc_tipo_reserva'		=> $_POST['_tipo'],
								'prc_descuento'			=> ($_POST['_desc'] === "true") ? 1 : 0,
								'prc_id_encargado'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
								]);
							
						($savePersonaReservaComedor) ? $response = json_encode(['status' => 2, 'id' => $rsPersona['prs_id']]) : $response = json_encode(['status' => 1, 'error' => 'Al parecer hubo un error.<br> Verifique la localidad.']);
						
					}
					
				}else{
					$response = json_encode(['status' => 1, 'error' => 'No se encuentra el registro.']);
				}
				
			}else{
				
				if($rsPersonaReservaComedor['prc_loc_id_reserva'] != $_POST['_loc'] && $rsPersonaReservaComedor['prc_atendido'] != 1){
					
					$idPersonaReservaComedor = $tblPersonaReservaComedor->update(['prc_loc_id_reserva' => $_POST['_loc'],'prc_id_encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedor['prc_id']]]);
					
					($idPersonaReservaComedor) ? $response = json_encode(['status' => 2, 'id' => $rsPersonaReservaComedor['prc_prs_id']]) : $response = json_encode(['status' => 1]);
						
				}else{
					$response = json_encode(['status' => 1, 'error' => 'No puedes reservar 2 veces el mismo dia.']);
				}
			}
			
			echo $response;
			
		}
		
		public function ReservadoComedor(){
			header('Content-Type: application/json');
			
			$fecha = new DateTime('now');
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $_POST['_id'], 'prc_tipo_reserva' => $_POST['_tipo'], 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'),'prc_reservado' => 1]);
			
			if($rsPersonaReservaComedor){
				
				$deletePersonaReservaComedor = $tblPersonaReservaComedor->delete('prc_id = '.$rsPersonaReservaComedor['prc_id']);
				
				if($deletePersonaReservaComedor){
					
					$response = json_encode(['status' => 2, 'success' => 'Se elimino con exito la reserva.', 'id' => $_POST['_id']]);
					
				}else{
					$response = json_encode(['status' => 1, 'error' => 'Hubo un error al eliminar, Intente de nuevo.']);
				}
				
			}else{
				$response = json_encode(['status' => 1, 'error' => 'No se encontro la reserva.']);
			}
			
			echo $response;
			
		}
		
		public function RegistroInvitado(){
			header('Content-Type: application/json');
			
			if($_POST['_nombres'] == ''){
				$error['NombresInvitado'] = 'Ingresar el Nombre';
			}else{
				$success['NombresInvitado'] = 'success';
			}
			
			if($_POST['_apellidoPaterno'] == ''){
				$error['ApellidoPaternoInvitado'] = 'Ingresar el Apellido Paterno';
			}else{
				$success['ApellidoPaternoInvitado'] = 'success';
			}
			
			if($_POST['_apellidoMaterno'] == ''){
				$error['ApellidoMaternoInvitado'] = 'Ingresar el Apellido Materno';
			}else{
				$success['ApellidoMaternoInvitado'] = 'success';
			}
			
			if($_POST['_dni'] == ''){
				$error['DniInvitado'] = 'Ingresar el Dni';
			}else{
				if(strlen($_POST['_dni']) != 8 && strlen($_POST['_dni']) != 12){
					$error['DniInvitado'] = 'Cantidad de digitos no permitido';
				}else{
					$success['DniInvitado'] = 'success';	
				}
				
			}
			
			if(count($error) > 0){
				echo  json_encode(['status' => 1, 'error' => $error,'success' => $success]);
				exit();
				
			}
			
			$tblPersona = new Personas_Ds_Persona();
			
			$rsPersona = $tblPersona->getRow(['prs_doi_numero' => $_POST['_dni']]);
			
			if($rsPersona){
				
				echo  json_encode(['status' => 1, 'error' => ['DniInvitado' => 'Ya existe el Dni en nuestros registros.']]);
				exit();
			}
			
			$idPersona = $tblPersona->insert([
				'prs_nombres' => $_POST['_nombres'],
				'prs_apellido_paterno' => $_POST['_apellidoPaterno'],
				'prs_apellido_materno' => $_POST['_apellidoMaterno'],
				'prs_doi_numero' => $_POST['_dni'],
				'prs_gro_id' => ($_POST['_generoHombre'] != 'false') ? 1 : 2,
				'prs_invitado' => 1,
				'prs_estado' => 1
				]);
			
			if($idPersona){
				
				echo  json_encode(['status' => 2, 'id' => $idPersona, 'success' => 'Registro completo.']);
				exit();
			}else{
				echo  json_encode(['status' => 1,  'error' => ['_error' => 'Hubo un error al registrar el invitado. Por favor recargue la pagina e intentelo de nuevo.']]);
				exit();
			}
			
		}
		

		
		public function ReservaComedorTodo(){
		header('Content-Type: application/json');
			
			$sql = new Fw_Ds_Select();
			$sql->select()
				->from(['per' => TBL_PERSONA],['prs_id','prs_codigo_unico','prs_doi_numero'])
				->joinLeft(['_per_emp' => TBL_PERSONA_EMPRESA], '_per_emp.phe_prs_id = per.prs_id', ['phe_emp_id'])
				->joinLeft(array('_emp' => TBL_EMPRESA), '_emp.emp_id = _per_emp.phe_emp_id', array('emp_id', 'emp_nombre'))
				->joinLeft(array('_per_loc' => TBL_PERSONA_LOCALIDAD), '_per_loc.prl_prs_id = per.prs_id', array('prl_loc_id'))
				->joinLeft(array('_loc' => TBL_LOCALIDAD), '_loc.loc_id = _per_loc.prl_loc_id', array('loc_id','loc_nombre'))
				->joinLeft(array('_emp_area' => TBL_EMPRESA_AREA), '_emp_area.ema_id = _per_emp.phe_ema_id', array('ema_id', 'ema_area'))
				->joinLeft(array('_emp_tipo_trab' => TBL_EMPRESA_TIPO_TRABAJADOR), '_emp_tipo_trab.etr_id = _per_emp.phe_etr_id', array('etr_id', 'etr_descripcion'))
				->where('(_per_emp.phe_principal = 1 OR _per_emp.phe_principal IS NULL)', array(), false)
	    		->where('(_per_loc.prl_presente = 1 OR _per_loc.prl_presente IS NULL)', array(), false)
				->where('per.prs_estado = 1', array(), false);
				
					
		    	if($_SESSION[FE_USER_SESSION]['usu_prs_id'] != 1){
		    		
		    		$sql->joinLeft(['_per_per' => TBL_PERSONA_PERSONA], '_per_per.php_prs_id_dep = per.prs_id');
		    		$sql->where('_per_per.php_prs_id_sup = '.$_SESSION[FE_USER_SESSION]['usu_prs_id']);
		    	}
	    	
				
				if($_POST['empresa'] != ''){ 
					$sql->where('_emp.emp_id = '.$_POST['empresa'], array(), false);
				}
				
				if($_POST['localidad'] != ''){ 
					$sql->where('_loc.loc_id = '.$_POST['localidad'], array(), false);
				}
				
				if($_POST['tipo_trabajador'] != ''){ 
					$sql->where('_emp_tipo_trab.etr_codigo = '.$_POST['tipo_trabajador'], array(), false);
				}
				
				if($_POST['area'] != ''){ 
					$sql->where('_emp_area.ema_codigo = '.$_POST['area'], array(), false);
				}
				
				$sql->prepare();
				
				$personas = $sql->fetchAll();
				
				$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
				
				$fecha = new DateTime('now');
				
				if($personas){
					
					$asistencia= 0;
					$reserva = 0;
					
					foreach($personas as $key => $item){
						
						$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $item['prs_id'], 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'),'prc_tipo_reserva' => 1, 'prc_reservado' => 1]);
						
						if(!$rsPersonaReservaComedor){
							
								$tblPersonaAsistencia = new Asistencia_Ds_PersonaAsistencia();
								$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_prs_id' => $item['prs_id'], 'pra_fecha_registro' => $fecha->format('Y-m-d'), 'pra_tipo' => 1]);
								
								if($rsPersonaAsistencia){
									
									$tblPersonaReservaComedor->insert([
										'prc_prs_id'			=> $rsPersonaAsistencia['pra_prs_id'], 
										'prc_prs_codigo_unico'	=> $rsPersonaAsistencia['pra_prs_codigo_unico'], 
										'prc_prs_doi_numero'	=> $rsPersonaAsistencia['pra_prs_doi_numero'],
										'prc_taa_codigo'		=> $rsPersonaAsistencia['pra_taa_codigo'],
										'prc_pra_id'			=> $rsPersonaAsistencia['pra_id'],
										'prc_loc_id_reserva'	=> $item['loc_id'],
										'prc_tipo_reserva'		=> 1,
										'prc_id_encargado'		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
										]);
									
								}else{
									$asistencia++;
								}
							
						}else{
							$reserva++;
						}
						
					}
					
				}
				
			echo json_encode(['status' => 2, 'success' => 'Se reservo con exito', 'asistencia' => $asistencia, 'reserva' => $reserva]);
			
		}
		
		public function VerReservas(){
			header('Content-Type: application/json');
			
			$sql = new Fw_Ds_Select();
			$sql->select()
			->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR],['prc_id','prc_date' => 'DATE_FORMAT(_prc.prc_fecha_created_, "%d/%m/%Y")', 'prc_time_rsv' => 'DATE_FORMAT(_prc.prc_fecha_created_, "%r")','prc_time_ing' => 'IF(_prc.prc_loc_id_ingreso >= 1 , DATE_FORMAT(_prc.prc_fecha_updated_, "%r"), "---")','prc_atendido', 'prc_tipo_reserva_nombre' => 'IF(_prc.prc_tipo_reserva > 1, "Cena", "Almuerzo")'])
			->joinLeft(['_loc_registro' => TBL_LOCALIDAD],'_loc_registro.loc_id = _prc.prc_loc_id_reserva',['loc_registro' => 'IF(_loc_registro.loc_nombre != NULL , "---", _loc_registro.loc_nombre)'])
			->joinLeft(['_loc_ingreso' => TBL_LOCALIDAD],'_loc_ingreso.loc_id = _prc.prc_loc_id_ingreso',['loc_ingreso' => 'IF(_prc.prc_loc_id_ingreso >= 1 , _loc_ingreso.loc_nombre, "---")'])
			->joinLeft(['_pa' => TBL_PERSONA_ASISTENCIA],'_pa.pra_id = _prc.prc_pra_id',['pra_id', 'pra_hora_refrigerio_inicio' => 'IFNULL(DATE_FORMAT(_pa.pra_hora_refrigerio_inicio, "%r"), "---")', 'pra_hora_refrigerio_fin' => 'IFNULL(DATE_FORMAT(_pa.pra_hora_refrigerio_fin, "%r"), "---")','pra_etr_id'])
			->joinLeft(['_emp_tipo_trab' => TBL_EMPRESA_TIPO_TRABAJADOR], '_emp_tipo_trab.etr_id = _pa.pra_etr_id', ['etr_id', 'etr_descripcion'])
			->joinLeft(['_per' => TBL_PERSONA],'_per.prs_doi_numero = _prc.prc_prs_doi_numero',['prs_nombres' => 'concat_ws(" ", _per.prs_nombres,_per.prs_apellido_paterno, _per.prs_apellido_materno)' ])
			->joinLeft(['_sup' => TBL_PERSONA],'_sup.prs_id = _prc.prc_id_encargado',['prs_nombres_supervisor' => 'concat_ws(" ", _sup.prs_nombres,_sup.prs_apellido_paterno, _sup.prs_apellido_materno)' ])
			->where('DATE_FORMAT(_prc.prc_fecha_created_,"%Y%m%d") = :date', ['date' => str_replace ( '_', '', $_POST['_date'])], true)
			->where('_prc.prc_prs_id = :id', ['id' => $_POST['_id']], true)
			->group('_prc.prc_id');
			
			$sql->prepare();
			
			$rsPersonaReservaComedor = $sql->fetchAll();
			
			if($rsPersonaReservaComedor){
				
				echo json_encode(['status' => 2, 'reservas' => $rsPersonaReservaComedor]);	
				
			}else{
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro la reserva.']);	
				
			}
			
		}
		
		public function listadoReservasHistorial($fecha = '', $registro = ''){
	    	header('Content-Type: application/json');
	    	
	    	
	    	
	    	if($fecha == ''){
	    		
	    		$callback = $_GET['callback'];	
	    		
	    		$fecha = new DateTime('now');
	    		$fecha->sub(new DateInterval('P1D'));
	    		
	    		$sql = new Fw_Ds_Select();
	    		
	    		$sql->select()
				->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR])
				->where('DATE(prc_fecha_created_) < :date', [ 'date' => $fecha->format('Y-m-d')], true)
				->where('prc_id_encargado = :encargado', ['encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
				
				$sql->prepare();
				
				if(count($sql->fetchAll()) == 0){
	    		
	    			echo $callback . '(' . json_encode(['data' => [], 'count' => 0]) . ')';
	    			exit();
	    		}
				
	    	}
	    	
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
	    	$rsPersonaReservaComedor = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_id_encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']]);
	    	
			if(count($rsPersonaReservaComedor) == 0){
				
				$fecha->sub(new DateInterval('P1D'));
				$this->listadoReservasHistorial($fecha, $registro);
				
			}else{
				
				if($registro == ''){
					
					$this->ListadoStatusReservas($fecha, 1);	
					
				}else{
					
					$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();
					
					$hoy = new DateTime('now');
					
					foreach($rsPersonaReservaComedor as $reserva){
						
						$rsPersonaReservaComedorVerific = $tblPersonaReservaComedor->getRow(['prc_prs_doi_numero' => $reserva['prc_prs_doi_numero'],'prc_tipo_reserva' => $reserva['prc_tipo_reserva'], 'DATE(prc_fecha_created_)' => $hoy->format('Y-m-d')]);
						
						if(!$rsPersonaReservaComedorVerific){
							
							$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $reserva['prc_prs_doi_numero']]);
							
							$data=[
								'prc_prs_id' => $reserva['prc_prs_id'],
								'prc_prs_codigo_unico' => $reserva['prc_prs_codigo_unico'],
								'prc_prs_doi_numero' => $reserva['prc_prs_doi_numero'],
								'prc_taa_codigo' => $rsPersonaTarjetaAsistencia['pta_taa_codigo'],
								'prc_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],
								'prc_loc_id_reserva' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
								'prc_id_encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
								'prc_tipo_reserva' => $reserva['prc_tipo_reserva']
							];
						
							$tblPersonaReservaComedor->insert($data);
							
						}
						
					}
					
					echo json_encode(['status' => 2, 'success' => 'Registro de reservas completado.']);
				}
				
			}
			
	    }
	    
	     public function registroReservasAutomatico(){
	    	header('Content-Type: application/json');
	    	
	    	$this->listadoReservasHistorial('', 1);
			
	    }
		
		public function ListadoStatusReservas($fecha = '', $historial = ''){
			header('Content-Type: application/json');
	
			$callback = $_GET['callback'];
	    	
	    	$sql = new Fw_Ds_Select();
	    	
	    	($fecha) ? $fecha = $fecha : $fecha = new DateTime('now');
	    		
	    	$sql->select()
	    	->from(['_prc' => TBL_PERSONA_RESERVA_COMEDOR], ['prc_id', 'prc_prs_id', 'prc_asignado_concesionario',
	    													'_prc_tipo_reserva' => 'GROUP_CONCAT(IF(_prc.prc_tipo_reserva != 2, "Almuerzo", "Cena"))',
	    													'_prc_localidad_reserva' => 'GROUP_CONCAT(_loc_re.loc_nombre)',
	    													'_prc_registro_reserva' => 'GROUP_CONCAT(DATE_FORMAT(_prc.prc_fecha_created_, "%r"))',
	    													'_prc_reservado' => 'GROUP_CONCAT(_prc.prc_reservado)',
	    													'_prc_atendido' => 'GROUP_CONCAT(_prc.prc_atendido)',
	    													'_prc_localidad_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_loc_id_ingreso  > 0 , _loc_in.loc_nombre ,"---"))',
	    													'_prc_registro_ingreso' => 'GROUP_CONCAT(IF(_prc.prc_loc_id_ingreso > 0, DATE_FORMAT(_prc.prc_fecha_updated_, "%r") ,"---"))'])
	    	->joinLeft(['_prs' => TBL_PERSONA],'_prs.prs_id = _prc.prc_prs_id ',['prs_nombres', 'prs_apellido_paterno','prs_apellido_materno','prs_doi_numero'])
	    	->joinLeft(['_per_loc' => TBL_PERSONA_LOCALIDAD], '_per_loc.prl_prs_id = _prs.prs_id', ['prl_loc_id'])
	    	->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _per_loc.prl_loc_id', ['loc_id','loc_nombre'])
	    	->joinLeft(['_phe' => TBL_PERSONA_EMPRESA],'_phe.phe_prs_id = _prs.prs_id',['phe_etr_id'])
	    	->joinLeft(['_emp_area' => TBL_EMPRESA_AREA], '_emp_area.ema_id = _phe.phe_ema_id', ['ema_id', 'ema_area'])
	    	->joinLeft(['_etr' =>TBL_EMPRESA_TIPO_TRABAJADOR], '_etr.etr_id = _phe.phe_etr_id',['etr_codigo','etr_descripcion' => 'IFNULL(_etr.etr_descripcion, "Invitado")'])
	    	->joinLeft(['_loc_re' => TBL_LOCALIDAD],'_loc_re.loc_id = _prc.prc_loc_id_reserva',['loc_id'])
	    	->joinLeft(['_loc_in' => TBL_LOCALIDAD],'_loc_in.loc_id = _prc.prc_loc_id_ingreso',['loc_id'])
	    	->where('DATE(_prc.prc_fecha_created_) = :date', ['date' => $fecha->format('Y-m-d')], true)
	    	->where('(_phe.phe_principal = :principal OR _phe.phe_principal IS NULL)', ['principal' => 1], true)
	    	->where('(_per_loc.prl_presente = :presente OR _per_loc.prl_presente IS NULL)', ['presente' => 1], true)
			->group('_prc.prc_prs_id')
			->order('_prc.prc_asignado_concesionario asc');
			
			
			if($_POST['tipoUser'] != 1 || $historial != ''){
				
				$sql->where('_prc.prc_id_encargado = :encargado', ['encargado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true);
			
			}
			
			if($_POST['loc']){
				
				$sql->where('_loc_re.loc_id = :loc_reserva', ['loc_reserva' => $_POST['loc']], true);
				
			}else{
				
				$sql->where('_loc_re.loc_id = :loc_reserva', ['loc_reserva' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
				
			}
			
			if($_POST['tipo'] != ''){
				
				$sql->where('_etr.etr_codigo IN (:cod)', ['cod' => $_POST['tipo']], true);	
				
			}
			
			
			/*if($tipoUsuario != 1){
	    		
	    		$sql->where('(_per_loc.prl_loc_id = :localidad OR _prs.prs_invitado > 0)', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14798){
	    			$sql->where('_emp_area.ema_cod_interno in (43,37, 46)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 17185){
	    			$sql->where('_emp_area.ema_cod_interno in (57,58)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 14535){
	    			$sql->where('_emp_area.ema_cod_interno in (25)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 15068){
	    			$sql->where('_emp_area.ema_cod_interno in (11)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 96){
	    			$sql->where('_emp_area.ema_cod_interno in (04)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 9){
	    			$sql->where('_emp_area.ema_cod_interno in (50, 13)', [], false);
	    		}
	    		
	    		if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] == 124){
	    			$sql->where('_emp_area.ema_cod_interno in (47)', [], false);
	    		}
	    		
	    		$sql->joinLeft(['_per_per' => TBL_PERSONA_PERSONA], '_per_per.php_prs_id_dep = per.prs_id');
	    		$sql->where('_per_per.php_prs_id_sup = '.$_SESSION[FE_USER_SESSION]['usu_prs_id']);
	    	}else{
	    		
	    		$sql->where('(_per_loc.prl_loc_id = :localidad OR _prs.prs_invitado > 0 OR _prc.prc_loc_id_reserva = :localidad2)', ['localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 'localidad2' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']], true);
	    	}*/
	    	
		/*	
			if($_POST['tipo'] != 1){
				$sql->where('_etr.etr_codigo IN (:cod)', ['cod' => '20'], true);
			}else{
				$sql->where('_etr.etr_codigo NOT IN (:cod)', ['cod' => '20'], true);
			}
			
			if($_POST['estado'] != 1){
				$sql->where('_prc.prc_atendido = :atendido ', ['atendido' => 1], true);
			}else{
				$sql->where('_prc.prc_atendido = :atendido ', ['atendido' => 0], true);
			}*/
	    		
	    	$sql->prepare();
	    	
	    	echo $callback . '(' . json_encode(['data' => $sql->fetchAll(), 'count' => count($sql->fetchAll())]) . ')';
	    	exit();
	    	
	    //	echo json_encode(['status' => 2, 'data' => $sql->fetchAll(), 'count' => count($sql->fetchAll())]);
	    }
	    
	    


	    public function registroConcesionario(){
	    	header('Content-Type: application/json');
	    	
	    	if($_POST['_nombre'] == ''){
	    		$error['RC_nombre'] = 'Ingrese el nombre';
	    	}else{
	    		$success['RC_nombre'] = 'success';
	    	}
	    	
	    	if($_POST['_dni'] == ''){
	    		$error['RC_dni'] = 'Ingrese el dni';
	    	}else{
	    		$success['RC_dni'] = 'success';
	    	}
	    	
	    	if($_POST['_cuenta'] == ''){
	    		$error['RC_cuenta'] = 'Ingrese la cuenta';
	    	}else{
	    		$success['RC_cuenta'] = 'success';
	    	}
	    	
	    	if($_POST['_precioAlmuerzo'] == ''){
	    		$error['RC_precio_almuerzo'] = 'Ingrese el precio del almuerzo';
	    	}else{
	    		$success['RC_precio_almuerzo'] = 'success';
	    	}
	    	
	    	if($_POST['_precioCena'] == ''){
	    		$error['RC_precio_cena'] = 'Ingrese el precio de la cena';
	    	}else{
	    		$success['RC_precio_cena'] = 'success';
	    	}
	    	
	    	if($_POST['_localidad'] == ''){
	    		$error['RC_localidad'] = 'Seleccione la localidad';
	    	}else{
	    		$success['RC_localidad'] = 'success';
	    	}
	    	
	    	if(count($error) > 0){
	    		echo json_encode(['status' => 1, 'error' => $error, 'success' => $success]);	
	    		exit();
	    	}
	    	
	    	
	    	$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
	    	
	    	$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_dni' => $_POST['_dni']]);
	    	
	    	if($rsPersonaConcesionario){
	    		
	    		if($_POST['_id'] != ''){
	    			
	    			$rePersonaConcesionario = $tblPersonaConcesionario->update([
	    				'prscn_nombre' => $_POST['_nombre'],
	    				'prscn_dni' => $_POST['_dni'],
	    				'prscn_cuenta' => $_POST['_cuenta'],
	    				'prscn_id_localidad' => $_POST['_localidad'],
	    				'prscn_precio_almuerzo' => $_POST['_precioAlmuerzo'],
	    				'prscn_precio_cena'	=> $_POST['_precioCena'],
	    				'prscn_estado' => 1
	    				], ['conditions' => 'prscn_id = ?', 'bind' => [$_POST['_id']]]);
	    				
	    			if($rePersonaConcesionario){
	    				echo json_encode(['status' => 2, 'success' => 'Se actualizó']);	
	    				exit();
	    			}
	    		}else{
	    			
	    			echo json_encode(['status' => 1, 'error' => ['RC_dni' => 'El Dni ya está registrado.'], 'success' => $success]);	
	    			exit();
	    		}
	    		
	    	
	    	}
	    	
	    	$idPersonaConcesionario = $tblPersonaConcesionario->insert([
	    		'prscn_nombre' => $_POST['_nombre'],
	    		'prscn_dni' => $_POST['_dni'],
	    		'prscn_cuenta' => $_POST['_cuenta'],
	    		'prscn_id_localidad' => $_POST['_localidad'],
	    		'prscn_precio_almuerzo' => $_POST['_precioAlmuerzo'],
	    		'prscn_precio_cena'	=> $_POST['_precioCena'],
	    		'prscn_estado' => 1
	    		]);
	    	
	    	if($idPersonaConcesionario){
	    		echo json_encode(['status' => 2, 'success' => 'Registro Completo.']);	
	    		exit();
	    	}else{
	    		echo json_encode(['status' => 1, 'error' => ['valid' => 'Al parecer hubo un error. <br> Por favor intente de nuevo.']]);	
	    		exit();
	    	}
	    	
	    }
	    
	    public function listadoConcesionarioAntoguo(){
	    	header('Content-Type: application/json');
	    	
	    	$tblPersonaConcesionario = new Personas_Ds_PersonaConcesionario();
	    	
	    	if($_POST['id']){
	    		
	    		$rsPersonaConcesionario = $tblPersonaConcesionario->getRow(['prscn_id' => $_POST['id']]);
	    	}else{
	    		$rsPersonaConcesionario = $tblPersonaConcesionario->getAll(['prscn_estado' => 1]);
	    	}
	    	
	    	if($rsPersonaConcesionario){
	    		echo json_encode(['status' => 2, 'concesionarios' => $rsPersonaConcesionario]);
	    		exit();
	    	}
	    		
	    }
	    
	    public function atenderReservaComedor(){
	    	header('Content-Type: application/json');
	    	
	    	$fecha = new DateTime('now');
	    	$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
	    	$rsPersonaReservaComedor = $tblPersonaReservaComedor->getRow(['prc_prs_id' => $_POST['_id'], 'DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'),'prc_atendido' => 0, 'prc_reservado' => 2]);
	    	
	    	if($rsPersonaReservaComedor){
	    		
	    		$tblPersonaReservaComedor->update(['prc_atendido' => 1], ['conditions' => 'prc_id = ?', 'bind' => [$rsPersonaReservaComedor['prc_id']]]);
	    		
	    		echo json_encode(['status' => 2]);	
	    	}else{
	    		echo json_encode(['status' => 1, 'error' => 'mensaje de error.']);	
	    	}
	    	
	    }
	    
	    public function datosResumenReservas(){
	    	header('Content-Type: application/json');
	    	
	    	$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
	    	$tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();
	    	$fecha = new DateTime('now');
	    	
	    	$rsCantidadAsistenciaLima = $tblPersonaTarjetaAsistencia->getAll(['DATE(pta_fecha_created_)' => $fecha->format('Y-m-d'), 'pta_loc_id' => 1]);
	    	$rsCantidadAsistenciaPaita = $tblPersonaTarjetaAsistencia->getAll(['DATE(pta_fecha_created_)' => $fecha->format('Y-m-d'), 'pta_loc_id' => 2]);
	    	$rsCantidadAsistenciaSullana= $tblPersonaTarjetaAsistencia->getAll(['DATE(pta_fecha_created_)' => $fecha->format('Y-m-d'), 'pta_loc_id' => 3]);
	    	$rsCantidadAsistenciaChalacala = $tblPersonaTarjetaAsistencia->getAll(['DATE(pta_fecha_created_)' => $fecha->format('Y-m-d'), 'pta_loc_id' => 4]);
	    	
	    	$rsReservas = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d')]);
	    	
	    	foreach($rsReservas as $reserva){
	    		
	    		if($reserva['prc_loc_id_reserva'] == 1){
	    			
	    			$rsReservasRegistradasLima++;
	    			
	    			($reserva['prc_atendido'] == 0) ? $rsReservasNoAtendidasLima++ : $rsReservasAtendidasLima++;
	    			
	    		}
	    		
	    		if($reserva['prc_loc_id_reserva'] == 2){
	    			
	    			$rsReservasRegistradasPaita++;
	    			
	    			($reserva['prc_atendido'] == 0) ? $rsReservasNoAtendidasPaita++ : $rsReservasAtendidasPaita++;
	    			
	    		}
	    		
	    		if($reserva['prc_loc_id_reserva'] == 3){
	    			
	    			$rsReservasRegistradasSullana++;
	    			
	    			($reserva['prc_atendido'] == 0) ? $rsReservasNoAtendidasSullana++ : $rsReservasAtendidasSullana++;
	    			
	    		}
	    		
	    		if($reserva['prc_loc_id_reserva'] == 4){
	    			
	    			$rsReservasRegistradasChalacala++;
	    			
	    			($reserva['prc_atendido'] == 0) ? $rsReservasNoAtendidasChalacala++ : $rsReservasAtendidasChalacala++;
	    			
	    		}
	    		
	    	}
	    	
	    /*	$rsReservasRegistradasLima = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 1, 'prc_atendido' => 0]);
	    	$rsReservasRegistradasPaita = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 2, 'prc_atendido' => 0]);
	    	$rsReservasRegistradasSullana= $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 3, 'prc_atendido' => 0]);
	    	$rsReservasRegistradasChalacala = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 4, 'prc_atendido' => 0]);
	    	
	    	$rsReservasAtendidasLima = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 1, 'prc_atendido' => 1]);
	    	$rsReservasAtendidasPaita = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 2, 'prc_atendido' => 1]);
	    	$rsReservasAtendidasSullana= $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 3, 'prc_atendido' => 1]);
	    	$rsReservasAtendidasChalacala = $tblPersonaReservaComedor->getAll(['DATE(prc_fecha_created_)' => $fecha->format('Y-m-d'), 'prc_loc_id_reserva' => 4, 'prc_atendido' => 1]);*/
	    	
	    	
	    	echo json_encode([
	    		'status' => 2,
	    		'cantidadAsistenciaLima' => count($rsCantidadAsistenciaLima),
	    		'cantidadAsistenciaPaita' => count($rsCantidadAsistenciaPaita),
	    		'cantidadAsistenciaSullana' => count($rsCantidadAsistenciaSullana),
	    		'cantidadAsistenciaChalacala' => count($rsCantidadAsistenciaChalacala),
	    		
	    		'reservasRegistradasLima' => $rsReservasRegistradasLima,
	    		'reservasRegistradasPaita' => $rsReservasRegistradasPaita,
	    		'reservasRegistradasSullana' => $rsReservasRegistradasSullana,
	    		'reservasRegistradasChalacala' => $rsReservasRegistradasChalacala,
	    		
	    		'reservasNoRegistradasLima' => count($rsCantidadAsistenciaLima) - $rsReservasRegistradasLima,
	    		'reservasNoRegistradasPaita' => count($rsCantidadAsistenciaPaita) - $rsReservasRegistradasPaita,
	    		'reservasNoRegistradasSullana' => count($rsCantidadAsistenciaSullana) - $rsReservasRegistradasSullana,
	    		'reservasNoRegistradasChalacala' => count($rsReservasRegistradasChalacala) - $rsReservasRegistradasChalacala,
	    		
	    		'reservasAtendidasLima' => $rsReservasAtendidasLima,
	    		'reservasAtendidasPaita' => $rsReservasAtendidasPaita,
	    		'reservasAtendidasSullana' => $rsReservasAtendidasSullana,
	    		'reservasAtendidasChalacala' => $rsReservasAtendidasChalacala,
	    		
	    		'reservasNoAtendidasLima' => $rsReservasNoAtendidasLima,
	    		'reservasNoAtendidasPaita' => $rsReservasNoAtendidasPaita,
	    		'reservasNoAtendidasSullana' => $rsReservasNoAtendidasSullana,
	    		'reservasNoAtendidasChalacala' => $rsReservasNoAtendidasChalacala
	    		]);	
	    }
	   
	    
	    public function descargarExcelReservas(){
	    	
	    	header('Content-Type: application/json');
	    	
			$params = json_decode($_GET['params']);
			$xlsx = json_decode($_GET['xlsx']);
			
		
			if($xlsx[0]->_filtroKendo === true){
				
				foreach ($params as $indice => $valor) {
				    if (isset($valor->take)) {
				        unset($params[$indice]->take);
				    }
				    if (isset($valor->pageSize)) {
				        unset($params[$indice]->pageSize);
				    }
				}
				
			}
			
			$tblPersonaReservaComedor = new Asistencia_Ds_PersonaReservaComedor();
			$rsPersonaReservaComedor = $tblPersonaReservaComedor->listadoReservasNuevo();
			
			$tblConcesionario = new Personas_Ds_PersonaConcesionario();
			//$rsConcesionario = $tblConcesionario->getRow(['prscn_id' => $xlsx[0]->_concesionario]);
			
			$final = new DateTime('now');
			$inicio = new DateTime('now');
			
			$inicio->add(new DateInterval('P1D'));
			$interval = new DateInterval('P1D');
			
			$periodo = new DatePeriod($final, $interval, $inicio);
			
			
			foreach($periodo as $day){
				
					$dias[] = $day->format('d/m/Y');
			}
	    	
	    	$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
	    	$xlsTitle = 'Listado de reservas de comida según los filtros realizados.';
	    	$xlsCategory = 'Listado de reservas.';
	    	
	    	$objPHPExcel = new PHPExcel();
	    	
	    	$objPHPExcel->getProperties()->setCreator($xlsCreador)
										 ->setLastModifiedBy($xlsCreador)
										 ->setTitle($xlsTitle)
										 ->setSubject($xlsTitle)
										 ->setDescription($xlsTitle)
										 ->setKeywords($xlsCategory)
										 ->setCategory($xlsCategory);
										 
			$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
			
			$style = [
				'font' => [
					'size' => 12
			 	],
			 	'alignment' => [
			 		'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
			 		'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
			 		//'wrapText' => true,
			 	]
			 ];
			 
			 
				  $styleCabecera = [
	             			'font' => [
	             				'size' => 20
	             			],
	             			'borders' => array(
								'outline' => [
									'style' => PHPExcel_Style_Border::BORDER_THICK
									],
							),
						    'alignment' => [
						        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Centrar horizontalmente
						        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Centrar verticalmente
						    ],
						    'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ],
						];
	    
			if($xlsx[0]->_reportDiario === true){
			
				$sheet1 = $objPHPExcel->getActiveSheet();
				$sheet1->setTitle('REPORTE DIARIO'); 
						
				$styleArray = array(
							'font' => array(
								'bold' => false,
								'color' => [
	            					'rgb' => 'FFFFFF',
	        					],
	        					'size' => 12
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'borders' => array(
								'outline' => array(
									'style' => PHPExcel_Style_Border::BORDER_THIN,
								),
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'rotation' => 90,
								'startcolor' => array(
									'argb' => '006317',
								),
								'endcolor' => array(
									'argb' => '006317',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				
								
				
				$sheet1->mergeCells('B2:M2');
				$sheet1->getRowDimension(2)->setRowHeight(50);
				
				$objPHPExcel->setActiveSheetIndex(0)
									->setCellValue('B2', 'ALIMENTACION PERSONAL EMPLEADO PLANTA PAITA 2023');
									
				$sheet1->getStyle('B2')->getAlignment()->setWrapText(true);
				$sheet1->getStyle('B2:M2')->applyFromArray($styleCabecera);
	
				$sheet1->getStyle('A4:N4')->applyFromArray($styleArray);
				
				$sheet1->getRowDimension(4)->setRowHeight(30);
				
				$sheet1->freezePane('O5');
				
				$colorWeek = ['FF40FF','FF2600', 'FF9300','FFFB00','00F900','00FDFF','0433FF'];
				
				$months = ['Enero','Febrero', 'Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
						
				$rowArray = array('Fecha', 'Colaborador', 'DNI', 'Area','Localidad','Almuerzo','Cena','Observacion','Condicion','Costo Almuerzo','Costo Cena','Modalidad A', 'Modalidad C', 'Mes');
						
				$sheet1->fromArray( $rowArray, NULL, 'A4' );
				
				foreach($rowArray as $key => $item){
					
					$sheet1->getColumnDimensionByColumn($key)->setAutoSize(true);
					
					
				}
							
				$rowsIni = 5;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
				
					foreach($periodo as $fecha){
						
						foreach($rsPersonaReservaComedor['rs'] as $key => $item){
							
							$sheet1->setCellValue('A'.$rowsIni, $fecha->format('d/m/Y'))
										->setCellValue('B'.$rowsIni, $item['prs_name'])
										->setCellValueExplicit('C'.$rowsIni, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
										->setCellValue('D'.$rowsIni, $item['ema_area'])
										->setCellValue('E'.$rowsIni, $item['loc_nombre'])
										->setCellValue('F'.$rowsIni, ( $item[$fecha->format('_Ymd')]['Almuerzo']['count'] > 0) ? 'x':'')
										->setCellValue('G'.$rowsIni, ( $item[$fecha->format('_Ymd')]['Cena']['count'] > 0 ) ? 'x':'')
										->setCellValue('H'.$rowsIni, '')
										->setCellValue('I'.$rowsIni, '')
										//->setCellValue('J'.$rowsIni, $rsConcesionario['prscn_precio_almuerzo'])
										->setCellValue('J'.$rowsIni, '00')
										//->setCellValue('K'.$rowsIni, $rsConcesionario['prscn_precio_cena'])
										->setCellValue('K'.$rowsIni, '00')
										->setCellValue('L'.$rowsIni, 'Sin Descuento')
										->setCellValue('M'.$rowsIni, 'Sin Descuento')
										->setCellValue('N'.$rowsIni, $months[$fecha->format('n') - 1]);
							
							$sheet1->getStyle('A'.$rowsIni.':N'.$rowsIni)->applyFromArray($style);
							$sheet1->getStyle('A'.$rowsIni.':N'.$rowsIni)->getAlignment()->setWrapText(true);
							$sheet1->getRowDimension($rowsIni)->setRowHeight(40);
							
							$sheet1->getStyle('A'.$rowsIni)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => $colorWeek[$fecha->format('w')]]]]);
							
							$rowsIni++;
						}
						
					}
				}
			}
			
			//------------------------------------------------------------------------------------------------//
			
			if($xlsx[0]->_reportConsolidado === true){
				
				if($xlsx[0]->_reportDiario === true){
					
					$sheet2 = $objPHPExcel->createSheet();
				}else{
					$sheet2 = $objPHPExcel->getActiveSheet();
				}
			
				$cabeceraSheet2 = array_merge(['Colaborador','DNI', 'Area'], $dias);
				
				$sheet2->setTitle('CONSOLIDADO (MES) 2023'); 
				
				//$sheet2->fromArray( $cabeceraSheet2, NULL, 'A5' );
				
				$styleArray2 = array(
					'font' => array(
						'bold' => false,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 12
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '4BACC6',
								),
								'endcolor' => array(
									'argb' => '4BACC6',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
				
				$sheet2->mergeCells('C2:S2');
				$sheet2->getRowDimension(2)->setRowHeight(50);
				
				$sheet2->setCellValue('C2', 'CONSOLIDADO (MES) 2023');
									
				$sheet2->getStyle('C2')->getAlignment()->setWrapText(true);
				$sheet2->getStyle('C2:S2')->applyFromArray($styleCabecera);
									
				//$sheet2->getStyle('C2')->getAlignment()->setWrapText(true);
				//$sheet2->getStyle('C2:P2')->applyFromArray($styleCabecera);
				
				$row = 0;
				
				foreach($cabeceraSheet2 as $key => $item){
					
					$column = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
					
					if($row >= 3){
						
						$row++;
						
						$column2 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
						$sheet2->mergeCells($column.'5:'.$column2.'5');
						$sheet2->setCellValue($column.'5', $item);
						$sheet2->setCellValue($column.'6', 'Almuerzo');
						$sheet2->setCellValue($column2.'6', 'Cena');
						
						$sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
						$sheet2->getStyle($column.'6')->applyFromArray($styleArray2);
						$sheet2->getStyle($column2.'5')->applyFromArray($styleArray2);
						$sheet2->getStyle($column2.'6')->applyFromArray($styleArray2);
						
						$sheet2->getColumnDimension($column)->setAutoSize(true);
						$sheet2->getColumnDimension($column2)->setAutoSize(true);
	
					}else{
						
						$sheet2->mergeCells($column.'5:'.$column.'6');
						$sheet2->setCellValue($column.'5', $item);
						$sheet2->getStyle($column.'5')->applyFromArray($styleArray2);
						$sheet2->getColumnDimension($column)->setAutoSize(true);
						
					}
					
					$row++;
				}
				
				$column3 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
				
				$sheet2->mergeCells($column3.'5:'.$column3.'6');
				$sheet2->setCellValue($column3.'5', 'Total Almuerzo');
				$sheet2->getStyle($column3.'5')->applyFromArray($styleArray2);
				//$sheet2->getColumnDimension($column3)->setAutoSize(true);
				$sheet2->getColumnDimension($column3)->setWidth(20);
				
				$row++;
				
				$column3 = $sheet2->getColumnDimensionByColumn($row)->getcolumnIndex();
				
				$sheet2->mergeCells($column3.'5:'.$column3.'6');
				$sheet2->setCellValue($column3.'5', 'Total Cena');
				$sheet2->getStyle($column3.'5')->applyFromArray($styleArray2);
				//$sheet2->getColumnDimension($column3)->setAutoSize(true);
				$sheet2->getColumnDimension($column3)->setWidth(20);
				
				$sheet2->getRowDimension(5)->setRowHeight(30);
				
				$sheet2->freezePane('C7');
				
				$rowsTwo = 7;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
					
						$sheet2->setCellValue('A'.$rowsTwo, $item['prs_name'])
						   ->setCellValueExplicit('B'.$rowsTwo, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
						   ->setCellValue('C'.$rowsTwo, $item['ema_area']);
						   
						   $rowDate = 3;
						   
						   $totalAlmuerzo = 0;
						   $totalCena = 0;
						   
						   foreach($periodo as $fecha){
						   		
						   		$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						   	
						   		$sheet2->setCellValue($rowcolumn.$rowsTwo, ($item[$fecha->format('_Ymd')]['Almuerzo']['count'] > 0) ? $item[$fecha->format('_Ymd')]['Almuerzo']['count']:'');
						   		$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'D9D9D9']]]);
						   		
						   		$rowDate++;
						   		
						   		$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						   	
						   		$sheet2->setCellValue($rowcolumn.$rowsTwo, ($item[$fecha->format('_Ymd')]['Cena']['count'] > 0) ? $item[$fecha->format('_Ymd')]['Cena']['count']: '');
						   		
						   		$rowDate++;
						   		
						   		$totalAlmuerzo+= $item[$fecha->format('_Ymd')]['Almuerzo']['count'];
						   		$totalCena+= $item[$fecha->format('_Ymd')]['Cena']['count'];
						   		
						   }
						  
						$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						
						$sheet2->setCellValue($rowcolumn.$rowsTwo, $totalAlmuerzo);
						$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
						
						$rowDate++;
						$rowcolumn = $sheet2->getColumnDimensionByColumn($rowDate)->getcolumnIndex();
						$sheet2->setCellValue($rowcolumn.$rowsTwo, $totalCena);
						$sheet2->getStyle($rowcolumn.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FDE9D9']]]);
						
						$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray($style);
						$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
						$sheet2->getRowDimension($rowsTwo)->setRowHeight(40);
						
						$sheet2->getStyle('A'.$rowsTwo)->applyFromArray([ 'font' => [ 'color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'DAEEF3']]]);
						   
						$rowsTwo++;
					}
				
				
					$sheet2->setCellValue('A'.$rowsTwo, 'Total General');
					$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->applyFromArray(['font' => ['bold' => true, 'size' => 12],'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER]]);
					$sheet2->getStyle('A'.$rowsTwo.':'.$rowcolumn.$rowsTwo)->getAlignment()->setWrapText(true);
					$sheet2->getRowDimension($rowsTwo)->setRowHeight(20);
					
					$rowTotal = 0;
					
					foreach($cabeceraSheet2 as $key => $item){
						
						$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
						
						if($rowTotal >= 3){
							
							$rowTotal++;
							
							$column2 = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
							
							$val = $rowsTwo - 1;
							
							$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
							$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'D9D9D9']]]);
							$sheet2->setCellValue($column2.$rowsTwo, '=SUM('.$column2.'7:'.$column2.($rowsTwo - 1).')');
							
						}
						
						$rowTotal++;
					}
					
					$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
					
					$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
					$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '00B050']]]);
					
					$rowTotal++;
					
					$column = $sheet2->getColumnDimensionByColumn($rowTotal)->getcolumnIndex();
					
					$sheet2->setCellValue($column.$rowsTwo, '=SUM('.$column.'7:'.$column.($rowsTwo - 1).')');
					$sheet2->getStyle($column.$rowsTwo)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '00B050']]]);
				}
			}
			
			
			//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

			if($xlsx[0]->_reportConsumo === true){
				
				if($xlsx[0]->_reportDiario === true || $xlsx[0]->_reportConsolidado === true){
					
					$sheet3 = $objPHPExcel->createSheet();
				}else{
					$sheet3 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray3 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '215967',
								),
								'endcolor' => array(
									'argb' => '215967',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
				
				$sheet3->setTitle('CONSUMO POR COLABORADOR'); 
				
				$sheet3->mergeCells('A2:F2');
				$sheet3->getRowDimension(2)->setRowHeight(50);
				
				$sheet3->setCellValue('A2', 'CONSUMO POR COLABORADOR');
									
				$sheet3->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet3->getStyle('A2:F2')->applyFromArray($styleCabecera);

				$sheet3->mergeCells('A3:F3');
				$sheet3->setCellValue('A3', 'Datos');
				$sheet3->getStyle('A3')->applyFromArray($styleArray3);
				$sheet3->getStyle('A3')->getAlignment()->setWrapText(true);
				
				$sheet3->getStyle('A4:F4')->applyFromArray($styleArray3);
				$sheet3->getStyle('A4:F4')->getAlignment()->setWrapText(true);
				
				$rowArray3 =  ['DNI','Colaborador','N° Almuerzos','Costo Almuerzo', 'N° Cena','Costo Cena'];
				$sheet3->fromArray( $rowArray3, NULL, 'A4' );
				
				$sheet3->freezePane('G5');
				
				foreach($rowArray3 as $key => $item){
					
					$sheet3->getColumnDimensionByColumn($key)->setAutoSize(true);
				
				}
				
				$rowThree = 5;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						$totalAlmuerzo = 0;
						$totalCena = 0;
						
						foreach($periodo as $fecha){
							
							$totalAlmuerzo+= $item[$fecha->format('_Ymd')]['Almuerzo']['count'];
							$totalCena+= $item[$fecha->format('_Ymd')]['Cena']['count'];
							
						}
						
						$sheet3->setCellValueExplicit('A'.$rowThree, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('B'.$rowThree, $item['prs_name'])
							   ->setCellValue('C'.$rowThree, $totalAlmuerzo)
							   //->setCellValue('D'.$rowThree, $rsConcesionario['prscn_precio_almuerzo'] * $totalAlmuerzo)
							   ->setCellValue('D'.$rowThree, '00')
							   ->setCellValue('E'.$rowThree, $totalCena)
							   //->setCellValue('F'.$rowThree, $rsConcesionario['prscn_precio_cena'] * $totalCena);
							   ->setCellValue('F'.$rowThree, '00');
							   
						$sheet3->getStyle('A'.$rowThree.':F'.$rowThree)->getAlignment()->setWrapText(true);
							   
						$rowThree++;
					}
					
					$sheet3->setCellValue('A'.$rowThree, 'Total General');
					$sheet3->setCellValue('C'.$rowThree, '=SUM(C5:C'.($rowThree - 1).')');
					$sheet3->setCellValue('D'.$rowThree, '=SUM(D5:D'.($rowThree - 1).')');
					$sheet3->setCellValue('E'.$rowThree, '=SUM(E5:E'.($rowThree - 1).')');
					$sheet3->setCellValue('F'.$rowThree, '=SUM(F5:F'.($rowThree - 1).')');
					
					$sheet3->getStyle('A'.$rowThree.':F'.$rowThree)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '215967']]]);
					
					$sheet3->getStyle('D5'.':D'.$rowThree)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					$sheet3->getStyle('F5'.':F'.$rowThree)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					
					
					$tableRange = 'A4:F'.$rowThree;
					$sheet3->setAutoFilter($tableRange);
				}
				
			}
			
			//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
			if($xlsx[0]->_reportAlmuerzoCena === true){
				
				if($xlsx[0]->_reportDiario === true || $xlsx[0]->_reportConsolidado === true || $xlsx[0]->_reportConsumo === true){
					
					$sheet4 = $objPHPExcel->createSheet();
				}else{
					$sheet4 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray4 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '215967',
								),
								'endcolor' => array(
									'argb' => '215967',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				$sheet4->setTitle('ALMUERZO Y CENA'); 
				$sheet4->mergeCells('A2:L2');
				$sheet4->getRowDimension(2)->setRowHeight(50);
				
				$sheet4->setCellValue('A2', 'ALMUERZO Y CENA');
									
				$sheet4->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet4->getStyle('A2:L2')->applyFromArray($styleCabecera);
				
				
				$rowArray4 =  ['DNI','Colaborador','Descuento','Sin descuento', 'Total General','','','DNI','Colaborador','Descuento','Sin Descuento', 'Total General'];
				
				$sheet4->fromArray( $rowArray4, NULL, 'A4' );
				
				$sheet4->freezePane('M5');

				$sheet4->getStyle('A4:E4')->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '7C9248']]]);
				$sheet4->getStyle('H4:L4')->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '4A8499']]]);
				$sheet4->getStyle('A4:L4')->getAlignment()->setWrapText(true);
				
				foreach($rowArray4 as $key => $item){
					
					$sheet4->getColumnDimensionByColumn($key)->setAutoSize(true);
				
				}
				
				$rowFour = 5;
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$totalAlmuerzo = 0;
						$totalCena = 0;
						
						foreach($periodo as $fecha){
							
							$totalAlmuerzo+= $item[$fecha->format('_Ymd')]['Almuerzo']['count'];
							$totalCena+= $item[$fecha->format('_Ymd')]['Cena']['count'];
							
						}
						
						$sheet4->setCellValueExplicit('A'.$rowFour, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('B'.$rowFour, $item['prs_name'])
							   ->setCellValue('C'.$rowFour, '')
							   //->setCellValue('D'.$rowFour, $rsConcesionario['prscn_precio_almuerzo'] * $totalAlmuerzo)
							   ->setCellValue('D'.$rowFour, '00')
							   ->setCellValue('E'.$rowFour, $totalAlmuerzo)
							   ->setCellValue('F'.$rowFour, '                ')
							   ->setCellValue('G'.$rowFour, '                ')
							   ->setCellValueExplicit('H'.$rowFour, $item['prs_doi_numero'],PHPExcel_Cell_DataType::TYPE_STRING)
							   ->setCellValue('I'.$rowFour, $item['prs_name'])
							   ->setCellValue('J'.$rowFour, '')
							   //->setCellValue('K'.$rowFour, $rsConcesionario['prscn_precio_cena'] * $totalCena)
							   ->setCellValue('K'.$rowFour, '00')
							   ->setCellValue('L'.$rowFour, $totalCena);
						
						$sheet4->getStyle('A'.$rowFour.':L'.$rowFour)->getAlignment()->setWrapText(true);
						
						$rowFour++;
					}
					
					$sheet4->getStyle('A5:A'.$rowFour)->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'C8D6A1']]]);
					$sheet4->getStyle('H5:H'.$rowFour)->applyFromArray([ 'font' => [ 'color' => ['rgb' => 'FFFFFF']],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '9FCBDA']]]);
					
					$sheet4->setCellValue('A'.$rowFour, 'Total General');
					$sheet4->setCellValue('C'.$rowFour, '=SUM(C5:C'.($rowFour - 1).')');
					$sheet4->setCellValue('D'.$rowFour, '=SUM(D5:D'.($rowFour - 1).')');
					$sheet4->setCellValue('E'.$rowFour, '=SUM(E5:E'.($rowFour - 1).')');
					
					$sheet4->getStyle('C'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FF2600']]]);
					$sheet4->getStyle('D'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FFFB00']]]);
					$sheet4->getStyle('E'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '2974FF']]]);
					
					$sheet4->setCellValue('H'.$rowFour, 'Total General');
					$sheet4->setCellValue('J'.$rowFour, '=SUM(J5:J'.($rowFour - 1).')');
					$sheet4->setCellValue('K'.$rowFour, '=SUM(K5:K'.($rowFour - 1).')');
					$sheet4->setCellValue('L'.$rowFour, '=SUM(L5:L'.($rowFour - 1).')');
					
					$sheet4->getStyle('J'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FF2600']]]);
					$sheet4->getStyle('K'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => '000000'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => 'FFFB00']]]);
					$sheet4->getStyle('L'.$rowFour)->applyFromArray([ 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true ],  'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'startcolor' =>  ['argb' => '2974FF']]]);
					
					$sheet4->getStyle('C5'.':E'.$rowFour)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					$sheet4->getStyle('J5'.':L'.$rowFour)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
					
					$tableRange = 'A4:L'.$rowFour;
					$sheet4->setAutoFilter($tableRange);
					
				}
				
				
			}


			//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			if($xlsx[0]->_reportResumen === true){
				
				if($xlsx[0]->_reportDiario === true || $xlsx[0]->_reportConsolidado === true || $xlsx[0]->_reportConsumo === true || $xlsx[0]->_reportAlmuerzoCena === true){
					
					$sheet5 = $objPHPExcel->createSheet();
				}else{
					$sheet5 = $objPHPExcel->getActiveSheet();
				}
				
				$styleArray5 = array(
					'font' => array(
						'bold' => TRUE,
						'color' => [
							'rgb' => 'FFFFFF',
							],
							'size' => 10
							),
							'alignment' => array(
								'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
	        					'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,
							),
							'fill' => array(
								'type' => PHPExcel_Style_Fill::FILL_GRADIENT_LINEAR,
								'startcolor' => array(
									'argb' => '808080',
								),
								'endcolor' => array(
									'argb' => '808080',
								),
							),
							'padding' => [
						        'top' => 10,
						        'bottom' => 10,
						        'left' => 10,
						        'right' => 10,
						    ]
						);
						
				$sheet5->setTitle('RESUMEN'); 
				$sheet5->mergeCells('A2:L2');
				$sheet5->getRowDimension(2)->setRowHeight(50);
				
				$sheet5->setCellValue('A2', 'RESUMEN');
									
				$sheet5->getStyle('A2')->getAlignment()->setWrapText(true);
				$sheet5->getStyle('A2:L2')->applyFromArray($styleCabecera);
				
				$rowArray5 =  ['Area'];
				
				$sheet5->fromArray( $rowArray5, NULL, 'A6' );
				
				$sheet5->getStyle('A6')->applyFromArray($styleArray5);
				
				$sheet5->freezePane('B7');

				//$sheet5->fromArray( array_merge( $dias, ['TOTAL A','TOTAL C']), NULL, 'B4' );
				
				$rowsFive = 5;
				$columnFive = 1;
				
				$sheet5->getColumnDimension('A')->setWidth(30); 
		
				foreach($dias as $dia){
					
					$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
					
					$sheet5->setCellValue($column.($rowsFive + 1), 'Total A');
					$sheet5->setCellValue($column.$rowsFive, $dia);
					$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
					$sheet5->getStyle($column.($rowsFive + 1))->applyFromArray($styleArray5);
					
					$columnFive++;
					
					$column2 = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
					
					$sheet5->setCellValue($column2.($rowsFive + 1), 'Total B');
					$sheet5->mergeCells($column.$rowsFive.':'.$column2.$rowsFive);
					$sheet5->getStyle($column2.$rowsFive)->applyFromArray($styleArray5);
					$sheet5->getStyle($column2.($rowsFive + 1))->applyFromArray($styleArray5);
					
					$sheet5->getColumnDimension($column)->setAutoSize(true);
					$sheet5->getColumnDimension($column2)->setAutoSize(true);
					
					$columnFive++;
				}
				
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				
				$sheet5->setCellValue($column.$rowsFive, 'Total TOTAL A');
				$sheet5->getColumnDimension($column)->setAutoSize(true);
				$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
				
				$columnFive++;
				
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				
				$sheet5->setCellValue($column.$rowsFive, 'Total TOTAL C');
				$sheet5->getColumnDimension($column)->setAutoSize(true);
				$sheet5->getStyle($column.$rowsFive)->applyFromArray($styleArray5);
				
				$rowsFive++;
				$rowsFive++;
				
				
				$keyAreas = [];
				
				$TotalAlmuerzo = [];
				$TotalCena = [];
				
				if(count($rsPersonaReservaComedor['rs']) > 0){
					foreach($rsPersonaReservaComedor['rs'] as $key => $item){
						
						$columnFive = 0;
						
						if($item['ema_cod_interno'] === NULL){ 
							
							$item['ema_cod_interno'] = 0;
							$item['ema_area'] = 'Sin Área';
						}
						
						(!array_key_exists($item['ema_cod_interno'], $keyAreas)) ? $keyAreas[$item['ema_cod_interno']] = $rowsFive++ : '';
						
						$keyRow = $keyAreas[$item['ema_cod_interno']];
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue('A'.$keyRow, $item['ema_area']);
						
						$columnFive++;
						
						foreach($periodo as $fecha){
							
							$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
							
							$val = $sheet5->getCell($column.$keyRow)->getValue();
							
							$sheet5->setCellValue($column.$keyRow, $item[$fecha->format('_Ymd')]['Almuerzo']['count'] + $val);
							
							(!in_array($column, $TotalAlmuerzo)) ? $TotalAlmuerzo[] = $column : '';
							
							$columnFive++;
							
							$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
							
							$val = $sheet5->getCell($column.$keyRow)->getValue();
							
							$sheet5->setCellValue($column.$keyRow, $item[$fecha->format('_Ymd')]['Cena']['count'] + $val);
							
							(!in_array($column, $TotalCena)) ? $TotalCena[] = $column : '';
							
							$columnFive++;
						}
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue($column.$keyRow, '=('.implode($keyRow.'+', $TotalAlmuerzo).$keyRow.')');
						
						$columnFive++;
						
						$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
						
						$sheet5->setCellValue($column.$keyRow, '=('.implode($keyRow.'+', $TotalCena).$keyRow.')');
						
						$sheet5->getStyle('B'.$keyRow.':'.$column.$keyRow)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
						
					}
				}
				
				$sheet5->setCellValue('A'.$rowsFive, 'Total General');
				
				for($i = 1; $i <= $columnFive; $i++){
					
					$column = $sheet5->getColumnDimensionByColumn($i)->getcolumnIndex();
					
					$sheet5->setCellValue($column.$rowsFive, '=SUM('.$column.'7:'.$column.($rowsFive - 1).')');
					
				}
				
				$sheet5->getStyle('B'.$rowsFive.':'.$column.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				$sheet5->getStyle('A'.$rowsFive.':'.$column.$rowsFive)->applyFromArray([ 'font' => ['bold' => true ], 'borders' => ['outline' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]]);
				
				$rowsFive += 3;
				
				$sheet5->mergeCells('B'.$rowsFive.':E'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'PAGO ASUMIDO POR LA EMPRESA');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'ALMUERZOS');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$column = $sheet5->getColumnDimensionByColumn($columnFive - 1)->getcolumnIndex();
				$sheet5->setCellValue('D'.$rowsFive, '=('.$column.($rowsFive - 4).')');
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'CENAS');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$column = $sheet5->getColumnDimensionByColumn($columnFive)->getcolumnIndex();
				$sheet5->setCellValue('D'.$rowsFive, '=('.$column.($rowsFive - 5).')');
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('B'.$rowsFive.':C'.$rowsFive);
				$sheet5->setCellValue('B'.$rowsFive, 'TOTAL');
				
				$sheet5->mergeCells('D'.$rowsFive.':E'.$rowsFive);
				$sheet5->setCellValue('D'.$rowsFive, '=SUM(D'.($rowsFive - 2).':D'.($rowsFive - 1).')');
				$sheet5->getStyle('D'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive -= 3;
				
				$sheet5->mergeCells('G'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'PAGO ASUMIDO POR LOS COLABORADORES');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'ALMUERZOS');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, 0);
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'CENAS');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, 0);
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('G'.$rowsFive.':H'.$rowsFive);
				$sheet5->setCellValue('G'.$rowsFive, 'TOTAL');
				
				$sheet5->mergeCells('I'.$rowsFive.':J'.$rowsFive);
				$sheet5->setCellValue('I'.$rowsFive, '=SUM(I'.($rowsFive - 2).':I'.($rowsFive - 1).')');
				$sheet5->getStyle('I'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive -= 3;
				
				$sheet5->mergeCells('L'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'TOTAL');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'ASUME EMPRESA');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=(D'.($rowsFive + 2).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'ASUME COLABORADORES');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=(I'.($rowsFive + 1).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
				$rowsFive++;
				
				$sheet5->mergeCells('L'.$rowsFive.':M'.$rowsFive);
				$sheet5->setCellValue('L'.$rowsFive, 'TOTAL GENERAL');
				
				$sheet5->mergeCells('N'.$rowsFive.':O'.$rowsFive);
				$sheet5->setCellValue('N'.$rowsFive, '=SUM(N'.($rowsFive - 2).':N'.($rowsFive - 1).')');
				$sheet5->getStyle('N'.$rowsFive)->getNumberFormat()->setFormatCode('_ "S/." * #,##0.00_ ;_ "S/." * -#,##0.00_ ;_ "S/." * "-"??_ ;_ @_ ');
				
		
			}
			//------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
			
			$nombreXlsx = 'listado-de-reserva-comedor';
			
			// Rename worksheet
			//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
			// Set active sheet index to the first sheet, so Excel opens this as the first sheet
			$objPHPExcel->setActiveSheetIndex(0);
			// Redirect output to a client’s web browser (Excel2007)
			header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
			header('Content-Disposition: attachment;filename="'.$nombreXlsx.'.xlsx"');
			header('Cache-Control: max-age=0');
			// If you're serving to IE 9, then the following may be needed
			header('Cache-Control: max-age=1');
			// If you're serving to IE over SSL, then the following may be needed
			header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
			header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
			header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
			header ('Pragma: public'); // HTTP/1.0
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
			$objWriter->save('php://output');
			exit;
	    }
	    
	    
	    public function pdfFirma($date = '2024-07-02'){
	    	header('Content-Type: application/json');
	    	
	    	// Convertir la fecha en un objeto DateTime
			    $date = new DateTime($date);
			    
			    // Obtener el día de la semana (1 para lunes, 7 para domingo)
			    $dayOfWeek = $date->format('N');
			    
			    // Calcular cuántos días retroceder hasta el jueves más cercano
			    $daysToThursday = ($dayOfWeek >= 4) ? $dayOfWeek - 4 : $dayOfWeek + 3;
			    
			    // Restar los días necesarios para llegar al jueves más cercano
			    $date->modify("-$daysToThursday days");
			    
			    // Crear un array de 7 días desde el jueves
			    $week = [];
			    for ($i = 0; $i < 7; $i++) {
			        $week[] = $date->format('Y-m-d');
			        $date->modify('+1 day');
			    }
			    
			    var_dump($week);
			    exit();
			    //return $week;
	    	
	    }


	}