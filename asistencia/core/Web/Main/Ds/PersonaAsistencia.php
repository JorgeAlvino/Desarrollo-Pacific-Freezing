<?php

//Entidad de DB:Webapp Table:ws_persona_asistencia

class Main_Ds_PersonaAsistencia extends Fw_Ds_Ds
{
	private $tableName = 'ws_persona_asistencia';
	private $idsTipoTrabajadorObrero;

	function __construct()
	{
		$this->table = $this->tableName;

		$this->idsTipoTrabajadorObrero = (new Main_Ds_EmpresaTipoTrabajador())->getIdTipoTrabajadorObrero();
	}

	public function registrarIngresoAsistencia($rsPersona = '', $rsTarjetaAsistencia = '')
	{
		if ($rsPersona != '') {
			$fechaIngreso = new DateTime();

			if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { //cuando es obrero
				$datosAsistencia = [
					'pra_prs_id'			=> $rsPersona['persona_id'],
					'pra_prs_doi_numero'	=> $rsPersona['persona_dni'],
					'pra_taa_id'			=> $rsTarjetaAsistencia['taa_id'],
					'pra_taa_codigo'		=> $rsTarjetaAsistencia['taa_codigo'],
					'pra_fecha_registro'	=> $fechaIngreso->format('Y-m-d'),
					'pra_hora_registro'		=> $fechaIngreso->format('H:i:s'),
					'pra_tipo'				=> 1,
					//'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
					//'pra_loc_id'			=> $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id'			=> $rsPersona['persona_tipo_trabajador_id'],
					'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
				];
			} else {

				$datosAsistencia = [
					'pra_prs_id'			=> $rsPersona['persona_id'],
					'pra_prs_doi_numero'	=> $rsPersona['persona_dni'],
					'pra_prs_codigo_unico'	=> $rsPersona['persona_codigo'],
					'pra_fecha_registro'	=> $fechaIngreso->format('Y-m-d'),
					'pra_hora_registro'		=> $fechaIngreso->format('H:i:s'),
					'pra_tipo'				=> 1,
					//'pra_loc_id'			=> $rsPersona['localidad_id'], // tiene que jalar de la sesion
					//'pra_loc_id'			=> $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'],
					'pra_etr_id'			=> $rsPersona['persona_tipo_trabajador_id'],
					'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
				];
			}
			
			($rsPersona['localidad_id'] == '') ? $datosAsistencia['pra_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosAsistencia['pra_loc_id'] = $rsPersona['localidad_id'];

			$idPersonaAsistencia = $this->insert($datosAsistencia);

			if ($idPersonaAsistencia !== false) {
				$tblPersona = new Main_Ds_Persona();

				$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

				$tblPersona->asignarIngresado($rsPersona['persona_id']);

				$datosPersonaTarjetaAsistencia = [
					'pta_prs_doi_numero'	=> $rsPersona['persona_dni'],
					'pta_prs_codigo_unico'	=> $rsPersona['persona_codigo'],
					'pta_pra_id'			=> $idPersonaAsistencia,
					//'pta_loc_id'			=> $rsPersona['localidad_id'], // tiene que jalar de la sesion
				];
				
				($rsPersona['localidad_id'] == '') ? $datosPersonaTarjetaAsistencia['pta_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosPersonaTarjetaAsistencia['pta_loc_id'] = $rsPersona['localidad_id'];

				if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { //cuando es obrero
					$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

					$tblTarjetaAsistencia->asignarNoDisponible($rsTarjetaAsistencia['taa_id']);

					$datosPersonaTarjetaAsistencia['pta_taa_codigo'] = $rsTarjetaAsistencia['taa_codigo'];
				}

				//asginar el día de asistencia a las comisiones solicitadas con antelación
				$tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

				$tblPersonaAsistenciaComision->asignarIdAsistenciaComision($rsPersona['persona_id'], $idPersonaAsistencia);

				$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);

				return $idPersonaAsistencia;
			}
		}

		return false;
	}

	public function registrarSalidaAsistencia($rsPersona = '', $rsPersonaTarjetaAsistencia = '', $rsTarjetaAsistencia = '')
	{
		if ($rsPersona != '' && $rsPersonaTarjetaAsistencia != '') {
			$fechaSalida = new DateTime();

			if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { // cuando es obrero
				$datosAsistencia = [
					'pra_prs_id'			=> $rsPersona['persona_id'],
					'pra_prs_doi_numero'	=> $rsPersona['persona_dni'],
					'pra_prs_codigo_unico'	=> $rsPersona['persona_codigo'],
					'pra_taa_id'			=> $rsTarjetaAsistencia['taa_id'],
					'pra_taa_codigo'		=> $rsTarjetaAsistencia['taa_codigo'],
					'pra_fecha_registro'	=> $fechaSalida->format('Y-m-d'),
					'pra_hora_registro'		=> $fechaSalida->format('H:i:s'),
					'pra_tipo'				=> 2,
					//'pra_loc_id'			=> $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id'			=> $rsPersona['persona_tipo_trabajador_id'],
					'pra_pra_id'			=> $rsPersonaTarjetaAsistencia['pta_pra_id'],
					//'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
				];
			} else {
				$datosAsistencia = [
					'pra_prs_id'			=> $rsPersona['persona_id'],
					'pra_prs_doi_numero'	=> $rsPersona['persona_dni'],
					'pra_prs_codigo_unico'	=> $rsPersona['persona_codigo'],
					'pra_fecha_registro'	=> $fechaSalida->format('Y-m-d'),
					'pra_hora_registro'		=> $fechaSalida->format('H:i:s'),
					'pra_tipo'				=> 2,
					//'pra_loc_id'			=> $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id'			=> $rsPersona['persona_tipo_trabajador_id'],
					'pra_pra_id'			=> $rsPersonaTarjetaAsistencia['pta_pra_id'],
					//'pra_prs_id_autorizado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']
				];
			}
			
			($rsPersona['localidad_id'] == '') ? $datosAsistencia['pra_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosAsistencia['pra_loc_id'] = $rsPersona['localidad_id'];

			$idPersonaAsistencia = $this->insert($datosAsistencia);

			if ($idPersonaAsistencia !== false) {
				$tblPersona = new Main_Ds_Persona();

				$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

				$tblPersona->asignarSalida($rsPersona['persona_id']);

				if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { //cuando es obrero
					$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

					$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
				}

				//$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
				$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);

				return $idPersonaAsistencia;
			}
		}

		return false;
	}

	/*public function registrarAlmuerzo($idPersonaAsistencia = '', $tipo = '', $keyLocalidad = '')
	{
		if ($idPersonaAsistencia != '' && $tipo != '') {
			$fechaHoy = new DateTime();
			
			$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();
				
			$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);

			if ($tipo == 1) //inicio Almuerzo
			{
				$tblPersonaReservaComedor = new Main_Ds_PersonaReservaComedor();
				
				$tblPersonaReservaComedor->update(['prc_reservado' => 2,'prc_loc_id_ingreso' => $rsLocalidadAcceso['loa_loc_id']], ['conditions' => 'prc_pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
				
				$datosActualizacion = ['pra_hora_refrigerio_inicio' => $fechaHoy->format('H:i:s')];

				return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
				
			} elseif ($tipo == 2) {
				
				$tblPersonaReservaComedor = new Main_Ds_PersonaReservaComedor();
				
				$tblPersonaReservaComedor->update(['prc_reservado' => 3,'prc_loc_id_salida' => $rsLocalidadAcceso['loa_loc_id']], ['conditions' => 'prc_pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
				
				$datosActualizacion = ['pra_hora_refrigerio_fin' => $fechaHoy->format('H:i:s')];

				return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
			}
		}

		return false;
	}*/
	
	public function registrarAlmuerzo($idPersonaAsistencia = '', $tipo = '')
	{
		if ($idPersonaAsistencia != '' && $tipo != '') {
			$fechaHoy = new DateTime();

			if ($tipo == 1) //inicio Almuerzo
			{
				$datosActualizacion = ['pra_hora_refrigerio_inicio' => $fechaHoy->format('H:i:s')];

				return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
			} elseif ($tipo == 2) {
				$datosActualizacion = ['pra_hora_refrigerio_fin' => $fechaHoy->format('H:i:s')];

				return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
			}
		}

		return false;
	}

	public function existeRegistroHoy($idPesona = '')
	{
		if ($idPesona != '') {
			$fechaHoy = new DateTime();

			$rsPersonaAsistencia = $this->getRow(['pra_prs_id' => $idPesona, 'pra_fecha_registro' => $fechaHoy->format('Y-m-d')]);

			if ($rsPersonaAsistencia) {
				//return true; //Se da paso que las multiples marcaciones en día y noche
			}
		}

		return false;
	}

	//regularizaciones
	public function registrarIngresoAsistenciaRegularizacion($rsPersona = '', $rsPersonaAutorizado = '', $rsTarjetaAsistencia = '')
	{
		if ($rsPersona != '' && $rsPersonaAutorizado != '') {
			$fechaIngreso = new DateTime();

			if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') //cuando es obrero
			{
				$datosAsistencia = [
					'pra_prs_id' => $rsPersona['persona_id'],
					'pra_prs_doi_numero' => $rsPersona['persona_dni'],
					'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
					'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
					'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
					'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
					'pra_tipo' => 1,
					//'pra_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id']
				];
			} else {

				$datosAsistencia = [
					'pra_prs_id' => $rsPersona['persona_id'],
					'pra_prs_doi_numero' => $rsPersona['persona_dni'],
					'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
					'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
					'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
					'pra_tipo' => 1,
					//'pra_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
					'pra_regularizacion' => 1,
					'pra_prs_id_autorizado' => $rsPersonaAutorizado['persona_id'],
					'pra_fecha_registro_regularizacion' => $fechaIngreso->format('Y-m-d'),
					'pra_hora_registro_regularizacion' => $fechaIngreso->format('H:i:s')
				];
			}
			
			($rsPersona['localidad_id'] == '') ? $datosAsistencia['pra_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosAsistencia['pra_loc_id'] = $rsPersona['localidad_id'];

			$idPersonaAsistencia = $this->insert($datosAsistencia);

			if ($idPersonaAsistencia !== false) {
				$tblPersona = new Main_Ds_Persona();

				$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

				$tblPersona->asignarIngresado($rsPersona['persona_id']);

				$datosPersonaTarjetaAsistencia = [
					'pta_prs_doi_numero' => $rsPersona['persona_dni'],
					'pta_prs_codigo_unico' => $rsPersona['persona_codigo'],
					'pta_pra_id' => $idPersonaAsistencia,
					//'pta_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
				];
				
				($rsPersona['localidad_id'] == '') ? $datosPersonaTarjetaAsistencia['pta_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosPersonaTarjetaAsistencia['pta_loc_id'] = $rsPersona['localidad_id'];

				if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') //cuando es obrero
				{
					$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

					$tblTarjetaAsistencia->asignarNoDisponible($rsTarjetaAsistencia['taa_id']);

					$datosPersonaTarjetaAsistencia['pta_taa_codigo'] = $rsTarjetaAsistencia['taa_codigo'];
				}

				$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);

				return $idPersonaAsistencia;
			}
		}

		return false;
	}

	public function registrarSalidaAsistenciaRegularizacion($rsPersona = '', $rsPersonaAutorizado = '', $rsPersonaTarjetaAsistencia = '', $rsTarjetaAsistencia = '')
	{
		if ($rsPersona != '' && $rsPersonaAutorizado != '' && $rsPersonaTarjetaAsistencia != '') {
			$fechaSalida = new DateTime();

			if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { // cuando es obrero
				$datosAsistencia = [
					'pra_prs_id' => $rsPersona['persona_id'],
					'pra_prs_doi_numero' => $rsPersona['persona_dni'],
					'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
					'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
					'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
					'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
					'pra_hora_registro' => $fechaSalida->format('H:i:s'),
					'pra_tipo' => 2,
					//'pra_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
					'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id']
				];
			} else {
				$datosAsistencia = [
					'pra_prs_id' => $rsPersona['persona_id'],
					'pra_prs_doi_numero' => $rsPersona['persona_dni'],
					'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
					'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
					'pra_hora_registro' => $fechaSalida->format('H:i:s'),
					'pra_tipo' => 2,
					//'pra_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
					'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
					'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],
					'pra_regularizacion' => 1,
					'pra_prs_id_autorizado' => $rsPersonaAutorizado['persona_id'],
					'pra_fecha_registro_regularizacion' => $fechaSalida->format('Y-m-d'),
					'pra_hora_registro_regularizacion' => $fechaSalida->format('H:i:s')
				];
			}
			
			($rsPersona['localidad_id'] == '') ? $datosAsistencia['pra_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosAsistencia['pra_loc_id'] = $rsPersona['localidad_id'];

			$idPersonaAsistencia = $this->insert($datosAsistencia);

			if ($idPersonaAsistencia !== false) {
				$tblPersona = new Main_Ds_Persona();

				$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

				$tblPersona->asignarSalida($rsPersona['persona_id']);

				if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero) && $rsTarjetaAsistencia != '') { //cuando es obrero
					$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

					$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
				}

				//$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
				$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);

				return $idPersonaAsistencia;
			}
		}

		return false;
	}

	public function registrarSalidaAsistenciaLiberacion($rsPersona = '', $rsPersonaAutorizado = '', $rsPersonaTarjetaAsistencia = '', $iptLiberarMotivo = '')
	{
		if ($rsPersona != '' && $rsPersonaAutorizado != '' && $rsPersonaTarjetaAsistencia != '' && $iptLiberarMotivo != '') {
			$fechaSalida = new DateTime();

			if (in_array($rsPersona['persona_tipo_trabajador_id'], $this->idsTipoTrabajadorObrero)) // cuando es obrero
			{
				$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

				$rsTarjetaAsistencia = $tblTarjetaAsistencia->getRow(['taa_codigo' => $rsPersonaTarjetaAsistencia['pta_taa_codigo']]);

				if ($rsTarjetaAsistencia !== false) {
					$datosAsistencia = [
						'pra_prs_id' => $rsPersona['persona_id'],
						'pra_prs_doi_numero' => $rsPersona['persona_dni'],
						'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
						'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
						'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
						'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
						'pra_hora_registro' => $fechaSalida->format('H:i:s'),
						'pra_tipo' => 2,
						//'pra_loc_id' => $rsPersona['localidad_id'], // tiene que jalar de la sesion
						'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
						'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],
						'pra_motivo_liberacion' => $iptLiberarMotivo,
						'pra_regularizacion' => 1,
						'pra_prs_id_autorizado' => $rsPersonaAutorizado['persona_id'],
						'pra_fecha_registro_regularizacion' => $fechaSalida->format('Y-m-d'),
						'pra_hora_registro_regularizacion' => $fechaSalida->format('H:i:s')
					];
					
					($rsPersona['localidad_id'] == '') ? $datosAsistencia['pra_loc_id'] = $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'] : $datosAsistencia['pra_loc_id'] = $rsPersona['localidad_id'];

					$idPersonaAsistencia = $this->insert($datosAsistencia);

					if ($idPersonaAsistencia !== false) {
						$tblPersona = new Main_Ds_Persona(); // tabla ws_persona

						$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia(); // tabla ws_persona_ws_tarjeta_asistencia

						$tblPersona->asignarSalida($rsPersona['persona_id']); // cambia a estado 0 la columna prs_ingreso a la tabla ws_persona, marcando que no esta en ninguna planta
					
					//-------------------------------------------------------------------------------------------------------------------------------------------------
					
						$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
						
						/*if ($iptLiberarMotivo == 1) {
							$tblTarjetaAsistencia->asignarEliminado($rsTarjetaAsistencia['taa_id']);
						} else {
							$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
						}*/
					//-------------------------------------------------------------------------------------------------------------------------------------------------
						//$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
						$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']); // elimina los datos del movimiento de la tarjeta para que se libere, tabla ws_persona_ws_tarjeta_asistencia

						return $idPersonaAsistencia;
					}
				}
			}
		}

		return false;
	}
}
