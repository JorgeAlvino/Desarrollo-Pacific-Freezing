<?php
class Main_Fe_Svc_ProcesosSistemaAsistencia
{
	
	public function validLocalidad(){
		
		if(!$_SESSION[FE_USER_SESSION]['__localidad']['loc_id']){
			
			if(!$_SESSION[FE_USER_SESSION]['__localidad']['loc_key']){
				
				echo json_encode(['status' =>1 , 'error' => 'No se encuentra la localidad, por favor desconectarse y volver a ingresar su usuario']);
				exit();
			}
			
			$tblLocalidad = new Main_Ds_LocalidadAcceso();
			
			$rsLocalidadAcceso = $tblLocalidad->getRow(['loa_key' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_key']]);
			
			$_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] = $rsLocalidadAcceso['loa_loc_id'];
		}
	}
	
	public function getPersonaNuevo(){
		
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();
		
		$codigo = $_POST['codigo'];
		$tipoAsistencia = $_POST['tipoAsistencia'];
		
		if($codigo == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permiten datos en blanco.']);
			exit();
			
		}
		
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
		
		$rsPersona = $this->getDatos($codigo);
		
		if($tipoAsistencia == 7){
			
			if (!in_array($rsPersona['etr_id'], $idsTipoTrabajadorObrero)) {
				
				echo json_encode(['status' => 1, 'error' => 'La reasignación de tarjeta solo es para personal obrero']);
				exit();
			}
			
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $rsPersona['prs_doi_numero']]);
			
			if(!$rsPersonaTarjetaAsistencia){
				
				echo json_encode(['status' => 1, 'error' => 'El trabajador no cuenta con un registro de ingreso.']);
				exit();
				
			}
			
			if($rsPersonaTarjetaAsistencia['pta_loc_id'] != $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']){
				
				echo json_encode(['status' => 1, 'error' => 'El registro de ingreso no pertenece a esta localidad']);
				exit();
			}
			
			$fecha = new DateTime($rsPersonaTarjetaAsistencia['pta_fecha_created_']);
			
			$rsPersonaTarjetaAsistencia['pta_fecha_created_'] = $fecha->format('d-m-Y g:i:s a');
		
			echo json_encode(['status' => 2, 'persona' => $rsPersona, 'asistencia' => $rsPersonaTarjetaAsistencia]);
			exit();
			
		}
		
		
		$tblPersona = new Main_Ds_Persona();
		
		if($rsPersona['prs_ingreso'] == 1){
			
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $rsPersona['prs_doi_numero']]);
			
			if($rsPersonaTarjetaAsistencia){
				
				echo json_encode(['status' => 1, 'error' => 'El trabajador ya cuenta con un registro de ingreso.']);
				exit();
			}
			
			$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
			
		}
		
		if (!in_array($rsPersona['etr_id'], $idsTipoTrabajadorObrero)) {
			
			$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
			$fechaIngreso = new DateTime();
		
			$datosAsistencia = [
				'pra_prs_id'			=> $rsPersona['prs_id'],
				'pra_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
				'pra_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
				'pra_fecha_registro'	=> $fechaIngreso->format('Y-m-d'),
				'pra_hora_registro'		=> $fechaIngreso->format('H:i:s'),
				'pra_tipo'				=> 1,
				'pra_etr_id'			=> $rsPersona['etr_id'],
				'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
				'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
			];
			
			$PersonaAsistencia = $tblPersonaAsistencia->insert($datosAsistencia);
			
			if(!$PersonaAsistencia){
				
				echo json_encode(['status' => 1, 'data' => $rsPersona, 'error' => 'Hubo un problema al registrar la asistencia.']);
				exit();
				
			}
			
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		
			$datosPersonaTarjetaAsistencia = [
				'pta_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
				'pta_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
				'pta_pra_id'			=> $PersonaAsistencia,
				'pta_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']
				];
		
			$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
		
			$tblPersona->update(['prs_ingreso' => 1], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
				
			echo json_encode(['status' => 2,'persona' => $rsPersona, 'success' => 'Registro de Ingreso Empleado Completo']);
			exit();
			
		}
			
		echo json_encode(['status' => 2, 'persona' => $rsPersona]);
		exit();

	}
	
	public function getIngreso(){
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();
		
		$codigo = $_POST['iptCodigo'];
		$idPersona = $_POST['iptIdPersona'];
		
		if($codigo == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permiten datos en blanco.']);
			exit();
			
		}
		
		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
		
		$rsTarjetaAsistencia = $tblTarjetaAsistencia->getRow(['taa_codigo' => $codigo]);
		
		if(!$rsTarjetaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'No se encuentró el codigo de la tarjeta ingresada.']);
			exit();
		}
		
		if($rsTarjetaAsistencia['taa_loc_id'] != $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']){
			
			echo json_encode(['status' => 1, 'error' => 'La Tarjeta no pertenece a esta Localidad.']);
			exit();
		}
		
		if($rsTarjetaAsistencia['taa_disponible'] == 1){
			
			echo json_encode(['status' => 1, 'error' => 'La tarjeta se encuentra en uso.']);
			exit();
		}
		
		$tblPersona = new Main_Ds_Persona();
		
		$rsPersona = $tblPersona->getRow(['prs_id' => $idPersona]);
		
		$rsPersona = $this->getDatos($rsPersona['prs_doi_numero']);

		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
		
		if (!in_array($rsPersona['etr_id'], $idsTipoTrabajadorObrero)) {
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no pertenece a la categoria Obreros']);
			exit();
		}
		
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$fechaIngreso = new DateTime();
		
		$datosAsistencia = [
			'pra_prs_id'			=> $rsPersona['prs_id'],
			'pra_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
			'pra_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
			'pra_taa_id'			=> $rsTarjetaAsistencia['taa_id'],
			'pra_taa_codigo'		=> $rsTarjetaAsistencia['taa_codigo'],
			'pra_fecha_registro'	=> $fechaIngreso->format('Y-m-d'),
			'pra_hora_registro'		=> $fechaIngreso->format('H:i:s'),
			'pra_tipo'				=> 1,
			'pra_etr_id'			=> $rsPersona['etr_id'],
			'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
			'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
		];
		
		$PersonaAsistencia = $tblPersonaAsistencia->insert($datosAsistencia);
		
		if(!$PersonaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un erro en el registro, intente de nuevo.']);
			exit();
		}
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		
		$datosPersonaTarjetaAsistencia = [
			'pta_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
			'pta_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
			'pta_pra_id'			=> $PersonaAsistencia,
			'pta_taa_codigo'		=> $rsTarjetaAsistencia['taa_codigo'],
			'pta_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']
			];
		
		$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
		
		$tblPersona->update(['prs_ingreso' => 1], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
		
		$tblTarjetaAsistencia->update(['taa_disponible' => 1], ['conditions' => 'taa_id = ?', 'bind' => [$rsTarjetaAsistencia['taa_id']]]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro de Ingreso Obrero Completo', 'persona' => $rsPersona]);
		exit();
	}
	
	public function getSalida(){
		
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}	
		
		$this->validLocalidad();
		
		$codigo = $_POST['iptCodigo'];
		
		if($codigo == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permiten datos en blanco.']);
			exit();
			
		}
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_codigo_unico' => $codigo]);
		
		if(!$rsPersonaTarjetaAsistencia){
			
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_taa_codigo' => $codigo]);
			
			if(!$rsPersonaTarjetaAsistencia){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro el registro de ingreso']);
				exit();
			}
		}
		
		if($rsPersonaTarjetaAsistencia['pta_loc_id'] != $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']){
			
			echo json_encode(['status' => 1, 'error' => 'El registro de Salida no pertenece a esta Localidad']);
			exit();
		}
		
		$rsPersona = $this->getDatos($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);
		
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
	
		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$fechaSalida = new DateTime();
			
		if (!in_array($rsPersona['etr_id'], $idsTipoTrabajadorObrero)) {
			
			$datosAsistencia = [
				'pra_prs_id'			=> $rsPersona['prs_id'],
				'pra_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
				'pra_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
				'pra_fecha_registro'	=> $fechaSalida->format('Y-m-d'),
				'pra_hora_registro'		=> $fechaSalida->format('H:i:s'),
				'pra_tipo'				=> 2,
				'pra_etr_id'			=> $rsPersona['etr_id'],
				'pra_pra_id'			=> $rsPersonaTarjetaAsistencia['pta_pra_id'],
				'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
				'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
			];
			
		} else {
			
			$rsTarjetaAsistencia = $tblTarjetaAsistencia->getRow(['taa_codigo' => $rsPersonaTarjetaAsistencia['pta_taa_codigo'], 'taa_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']]);
		
			if(!$rsTarjetaAsistencia){
			
				echo json_encode(['status' => 1, 'error' => 'No se encontro la tarjeta asignada en esta localidad']);
				exit();
			}
			
			$datosAsistencia = [
				'pra_prs_id'			=> $rsPersona['prs_id'],
				'pra_prs_doi_numero'	=> $rsPersona['prs_doi_numero'],
				'pra_prs_codigo_unico'	=> $rsPersona['prs_codigo_unico'],
				'pra_taa_id'			=> $rsTarjetaAsistencia['taa_id'],
				'pra_taa_codigo'		=> $rsTarjetaAsistencia['taa_codigo'],
				'pra_fecha_registro'	=> $fechaSalida->format('Y-m-d'),
				'pra_hora_registro'		=> $fechaSalida->format('H:i:s'),
				'pra_tipo'				=> 2,
				'pra_etr_id'			=> $rsPersona['etr_id'],
				'pra_pra_id'			=> $rsPersonaTarjetaAsistencia['pta_pra_id'],
				'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
				'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
			];
			
		}
		
		$PersonaAsistencia = $tblPersonaAsistencia->insert($datosAsistencia);
		
		if(!$PersonaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error en el registro de la salida.']);
			exit();
		}
		
		$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);
		
		if($rsPersonaTarjetaAsistencia['pta_taa_codigo']){
			
			$tblTarjetaAsistencia->update(['taa_disponible' => 0], ['conditions' => 'taa_id = ?', 'bind' => [$rsTarjetaAsistencia['taa_id']]]);
			
		}
		
		$tblPersona = new Main_Ds_Persona();
		
		$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
		
		echo json_encode(['status' => 2, 'success' => 'Registro de Salida Completo', 'persona' => $rsPersona]);
		exit();
		
	}
	
	public function getLiberar(){
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();
		
		$codigo = $_POST['iptDniLiberar'];
		$liberarMotivo = $_POST['iptDniLiberarMotivo'];
		$tipoBusqueda = $_POST['iptTipoBusqueda'];
		
		if($codigo == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permiten datos en blanco.']);
			exit();
		}
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		
		if($tipoBusqueda == 1){
			
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $codigo]);	
				
		}
		
		if($tipoBusqueda == 2){
				
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_taa_codigo' => $codigo]);	
				
		}
		
		if(!$rsPersonaTarjetaAsistencia){
					
			echo json_encode(['status' => 1, 'error' => 'No se encuentra registro de ingreso con este codigo.']);
			exit();
					
		}
		
		$rsPersona = $this->getDatos($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);
		
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
		
		if (!in_array($rsPersona['etr_id'], $idsTipoTrabajadorObrero)) {
			
			echo json_encode(['status' => 1, 'error' => 'La liberación solo es para personal obrero']);
			exit();
		}
		
		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

		$rsTarjetaAsistencia = $tblTarjetaAsistencia->getRow(['taa_codigo' => $rsPersonaTarjetaAsistencia['pta_taa_codigo']]);
		
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$fechaSalida = new DateTime();
		
		$datosAsistencia = [
			'pra_prs_id' => $rsPersona['prs_id'],
			'pra_prs_doi_numero' => $rsPersona['prs_doi_numero'],
			'pra_prs_codigo_unico' => $rsPersona['prs_codigo_unico'],
			'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
			'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
			'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
			'pra_hora_registro' => $fechaSalida->format('H:i:s'),
			'pra_tipo' => 2,
			'pra_etr_id' => $rsPersona['etr_id'],
			'pra_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
			'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],
			'pra_motivo_liberacion' => $liberarMotivo,
			'pra_regularizacion' => 1,
			'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'pra_fecha_registro_regularizacion' => $fechaSalida->format('Y-m-d'),
			'pra_hora_registro_regularizacion' => $fechaSalida->format('H:i:s')
		];
		
		$PersonaAsistencia = $tblPersonaAsistencia->insert($datosAsistencia);
		
		if(!$PersonaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'Hubo un error al realizar la liberación.']);
			exit();
		}
		
		$tblPersona = new Main_Ds_Persona();
		$tblPersona->update(['prs_ingreso' => 0], ['conditions' => 'prs_id = ?', 'bind' => [$rsPersona['prs_id']]]);
		
		$tblTarjetaAsistencia->update(['taa_disponible' => 0], ['conditions' => 'taa_id = ?', 'bind' => [$rsTarjetaAsistencia['taa_id']]]);
		
		$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);
		
		echo json_encode(['status' => 2, 'success' => 'Se realizó la Liberación del obrero correctamente', 'persona' => $rsPersona]);
		exit();
	}
	
	public function getPersonaConsultar(){
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();

		$dniCodigoPersonaConsulta = $_POST['iptDniCodigoConsulta'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$tipoBusqueda = $_POST['iptTipoBusqueda'];
		
		if($_POST['iptDniCodigoConsulta'] == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permite ingreso en blanco.']);
			exit();
		}
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		
		if($tipoBusqueda == 1){
			
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $dniCodigoPersonaConsulta, 'pta_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] ]);
			
			(!$rsPersonaTarjetaAsistencia) ? $rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_codigo_unico' => $dniCodigoPersonaConsulta, 'pta_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] ]) : '';
			
			if(!$rsPersonaTarjetaAsistencia){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro registro de ingreso del trabajador.']);
				exit();
				
			}
		}
		
		if($tipoBusqueda == 2){
			
			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_taa_codigo' => $dniCodigoPersonaConsulta, 'pta_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] ]);
			
			if(!$rsPersonaTarjetaAsistencia){
				
				echo json_encode(['status' => 1, 'error' => 'No se encontro registro de ingreso con esta tarjeta.']);
				exit();
				
			}
		}
		
		$fecha = new DateTime($rsPersonaTarjetaAsistencia['pta_fecha_created_']);
			
		$rsPersonaTarjetaAsistencia['pta_fecha_created_'] = $fecha->format('d-m-Y g:i:s a');
		
		$tblPersona = new Main_Ds_Persona();
		
		$rsPersona = $this->getDatos($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);
		
		$response = ['status' => 2, 'persona' => $rsPersona, 'asistencia' => $rsPersonaTarjetaAsistencia];

		echo json_encode($response);
		exit();
		
	}
	
	public function getAsignarNuevaTarjeta(){
		
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();
		
		if($_POST['idPersona'] == ''){
			
			echo json_encode(['status' => 1, 'error' => 'Ingrese al trabajador']);
			exit();
		}
		
		if($_POST['codigo'] == ''){
			
			echo json_encode(['status' => 1, 'error' => 'No se permite datos en blanco.']);
			exit();
		}
		
		$codigo = $_POST['codigo'];
		$idPersona = $_POST['idPersona'];
		
		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();
		
		$rsTarjetaAsistencia = $tblTarjetaAsistencia->getRow(['taa_codigo' => $codigo]);
		
		if(!$rsTarjetaAsistencia){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro la tarjeta ingresada.']);
			exit();
		}
		
		if($rsTarjetaAsistencia['taa_loc_id'] != $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']){
			
			echo json_encode(['status' => 1, 'error' => 'La tarjeta no pertenece a esta localidad']);
			exit();
		}
		
		if($rsTarjetaAsistencia['taa_disponible'] == 1){
			
			echo json_encode(['status' => 1, 'error' => 'La tarjeta se encuentra en uso.', 'details' => '<p>Para saber quien esta usando la tarjeta, ingresar a la zona de consultas (F2).</p>']);
			exit();
		}
		
		if($rsTarjetaAsistencia['taa_eliminado'] == 1){
			
			echo json_encode(['status' => 1, 'error' => 'La tarjeta se encuentra eliminada del sistema.']);
			exit();
			
		}
		
		$tblPersona = new Main_Ds_Persona();
		$rsPersona = $tblPersona->getRow(['prs_id' => $idPersona]);
		
		$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();
		$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $rsPersona['prs_doi_numero']]);
		
		$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();
		$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id']]);
		
		$fecha = new DateTime('now');
		
		$data = [
			'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
			'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
			'pra_cambio_tarjeta' => 1,
			'pra_prs_id_autorizador_cambio' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'pra_fecha_cambio_tarjeta' => $fecha->format('Y-m-d H:i:s'),
			'pra_antiguo_taa_id' => $rsPersonaAsistencia['pra_taa_id'],
			'pra_antiguo_taa_codigo' => $rsPersonaAsistencia['pra_taa_codigo']
			];
		
		$rsPersonaAsistenciaUpdate = $tblPersonaAsistencia->update($data, ['conditions' => 'pra_id = ?', 'bind' => [$rsPersonaAsistencia['pra_id']]]);
		
		if($rsPersonaAsistenciaUpdate){
			
			$tblPersonaTarjetaAsistencia->update(['pta_taa_codigo' => $rsTarjetaAsistencia['taa_codigo']], ['conditions' => 'pta_id = ?', 'bind' => [$rsPersonaTarjetaAsistencia['pta_id']]]);
			$tblTarjetaAsistencia->update(['taa_disponible' => 1], ['conditions' => 'taa_id = ?', 'bind' => [$rsTarjetaAsistencia['taa_id']]]);
			$tblTarjetaAsistencia->update(['taa_disponible' => 0], ['conditions' => 'taa_id = ?', 'bind' => [$rsPersonaAsistencia['pra_taa_id']]]);
			
		}
		
		echo json_encode(['status' => 2, 'success' => 'Cambio de Tarjeta Exitoso.']);
		exit();
		
	}
	
	public function getDatos($codigo){
		
		$tblPersona = new Main_Ds_Persona();
		
		$rsPersona = $tblPersona->getRow(['prs_codigo_unico' => $codigo]);
		
		if(!$rsPersona){
			
			$rsPersona = $tblPersona->getRow(['prs_doi_numero' => $codigo]);
			
		}
		
		if(!$rsPersona){
			
			echo json_encode(['status' => 1, 'error' => 'No se encontro al trabajador.']);
			exit();
			
		}
		
		if($rsPersona['prs_estado'] != 1){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no se encuentra Activo. Comunicar a Recursos Humanos.']);
			exit();
		}
		
		$tblPersonaEmpresa = new Main_Ds_PersonaEmpresa();
		
		$rsPersonaEmpresa = $tblPersonaEmpresa->getRow(['phe_prs_id' => $rsPersona['prs_id'], 'phe_estado' => 1, 'phe_principal' => 1]);
		
		if(!$rsPersonaEmpresa){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no pertenece a una empresa. Comunicar a Recursos Humanos.']);
			exit();
		}
		
	/*	if(!$rsPersonaEmpresa['phe_ema_id']){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no cuenta con el "Area" asignado. Comunicar a Recursos Humanos.']);
			exit();
		}
		
		if(!$rsPersonaEmpresa['phe_emc_id']){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no cuenta con un "Cargo" asignado. Comunicar a Recursos Humanos']);
			exit();
		}
		
		if(!$rsPersonaEmpresa['phe_etr_id']){
			
			echo json_encode(['status' => 1, 'error' => 'El trabajador no cuenta con el "Tipo de Trabajador" asignado. Comunicar a Recursos Humanos.']);
			exit();
		}*/
		
		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		
		$rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow(['etr_id' => $rsPersonaEmpresa['phe_etr_id']]);
		
		$tblEmpresaCargo = new Main_Ds_EmpresaCargo();
		
		$rsEmpresaCargo = $tblEmpresaCargo->getRow(['emc_id' => $rsPersonaEmpresa['phe_emc_id']]);
		
		$tblEmpresaArea = new Main_Ds_EmpresaArea();
		
		$rsEmpresaArea = $tblEmpresaArea->getRow(['ema_id' => $rsPersonaEmpresa['phe_ema_id']]);
		
		$rsPersona['ema_id'] = $rsEmpresaArea['ema_id'];
		$rsPersona['ema_area'] = $rsEmpresaArea['ema_area'];
		
		$rsPersona['emc_id'] = $rsEmpresaCargo['emc_id'];
		$rsPersona['emc_cargo'] = $rsEmpresaCargo['emc_cargo'];
		
		$rsPersona['etr_id'] = $rsEmpresaTipoTrabajador['etr_id'];
		$rsPersona['etr_descripcion'] = $rsEmpresaTipoTrabajador['etr_descripcion'];
		
		return $rsPersona;
	}
	
	public function getListadoRegistrados(){
		
		header('Content-Type: application/json');
		
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$this->validLocalidad();
		
		$callback = $_GET['callback'];
		
		$fecha = new DateTime('now');
		
		$sql = new Fw_Ds_Select();
		
		$sql->select()
			->from(['_pta' => 'ws_persona_ws_tarjeta_asistencia'],['pta_fecha_created_' => 'DATE_FORMAT(_pta.pta_fecha_created_, "%d/%m/%Y %r")'])
			->joinLeft(['_prs' => 'ws_persona'], '_prs.prs_doi_numero = _pta.pta_prs_doi_numero', array('prs_id', 'prs_nombres','prs_apellido_paterno', 'prs_apellido_materno','prs_gro_id','prs_doi_numero'))
			->joinLeft(['_phe' => 'ws_persona_ws_empresa'], '_phe.phe_prs_id = _prs.prs_id', ['phe_ema_id', 'phe_etr_id'])
			->joinLeft(['_ema' => 'ws_empresa_area'], '_ema.ema_id = _phe.phe_ema_id', ['ema_area'])
			->joinLeft(['_etr' => 'ws_empresa_tipo_trabajador'], '_etr.etr_id = _phe.phe_etr_id', ['etr_descripcion'])
			->where('_phe.phe_principal = :principal', ['principal' => 1], true)
			->where('_phe.phe_estado = :estado', ['estado' => 1], true)
			->where('_prs.prs_estado  = :estado', ['estado' => 1], true)
			//->where('DATE(_pta.pta_fecha_created_) = :now',['now' => $fecha->format('Y-m-d')], true)
			->where('_pta.pta_loc_id = :localidad',['localidad' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id']] ,true);
			
		if($_GET['q'] != ''){
			
			$sql->where('_prs.prs_nombres like "%'.$_GET['q'].'%" or _prs.prs_apellido_paterno like "%'.$_GET['q'].'%" or _prs.prs_doi_numero like "%'.$_GET['q'].'%"', array(), false);
		}
			
		$sql->prepare();
		
		$rsRegistros = $sql->fetchAll();
		
		(count($rsRegistros) > 0 ) ? $status = 2 : $status = 1;
		
		echo json_encode(['status' => $status, 'data' => $rsRegistros]);
		exit();
			
	}
	
}
