<?php
	
	//Entidad de DB:Webapp Table:ws_persona_asistencia

	class Personas_Ds_PersonaAsistencia extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_asistencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function registrarIngresoAsistencia($rsPersona = '', $rsTarjetaAsistencia = '')
		{
			if($rsPersona != '')
			{
				$fechaIngreso = new DateTime();

				$tblLocalidad = new Main_Ds_Localidad();

  				$idLocalidad = $tblLocalidad->getLocalidadSesion();
				
				if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
				{
					$datosAsistencia =	[	'pra_prs_id' => $rsPersona['persona_id'],
											'pra_prs_doi_numero' => $rsPersona['persona_dni'],
											'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
											'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
											'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
											'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
											'pra_tipo' => 1,
											'pra_loc_id' => $idLocalidad, // tiene que jalar de la sesion
											'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id']
										];
				}
				else
				{

					$datosAsistencia =	[	'pra_prs_id' => $rsPersona['persona_id'],
											'pra_prs_doi_numero' => $rsPersona['persona_dni'],
											'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
											'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
											'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
											'pra_tipo' => 1,
											'pra_loc_id' => $idLocalidad, // tiene que jalar de la sesion
											'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],															
											'pra_forma' => $rsPersona['persona_forma'],
											'pra_justificacion' => $rsPersona['persona_justificacion']
										];
					
				}
				
				$idPersonaAsistencia = $this->insert($datosAsistencia);

				if($idPersonaAsistencia !== FALSE)
				{
					$tblPersona = new Personas_Ds_Persona();

					$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();

					$tblPersona->asignarIngresado($rsPersona['persona_id']);

					$datosPersonaTarjetaAsistencia = ['pta_prs_doi_numero' => $rsPersona['persona_dni'],
																						'pta_prs_codigo_unico' => $rsPersona['persona_codigo'],
																						'pta_pra_id' => $idPersonaAsistencia,
																						'pta_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
																					 ];

					if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
					{
						$tblTarjetaAsistencia = new Persona_Ds_TarjetaAsistencia();

						$tblTarjetaAsistencia->asignarNoDisponible($rsTarjetaAsistencia['taa_id']);

						$datosPersonaTarjetaAsistencia['pta_taa_codigo'] = $rsTarjetaAsistencia['taa_codigo'];

					}
					
					$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);

					return $idPersonaAsistencia;
				}
			}

			return FALSE;
		}

		public function registrarSalidaAsistencia($rsPersona = '', $rsPersonaTarjetaAsistencia = '', $rsTarjetaAsistencia = '')
		{
			if($rsPersona != '' && $rsPersonaTarjetaAsistencia != '')
			{
				$fechaSalida = new DateTime();

				$tblLocalidad = new Main_Ds_Localidad();

  			$idLocalidad = $tblLocalidad->getLocalidadSesion();

				if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') // cuando es obrero
				{
					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
															'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
															'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
															'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
															'pra_hora_registro' => $fechaSalida->format('H:i:s'),
															'pra_tipo' => 2,
															'pra_loc_id' => $idLocalidad, // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
															'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id']];
				}
				else
				{
					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
															'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
															'pra_hora_registro' => $fechaSalida->format('H:i:s'),
															'pra_tipo' => 2,
															'pra_loc_id' => $idLocalidad, // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
															'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],														
															'pra_forma' => $rsPersona['persona_forma'],
															'pra_justificacion' => $rsPersona['persona_justificacion']];
				}

				$idPersonaAsistencia = $this->insert($datosAsistencia);

				if($idPersonaAsistencia !== FALSE)
				{
					$tblPersona = new Personas_Ds_Persona();

					$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();

					$tblPersona->asignarSalida($rsPersona['persona_id']);

					if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
					{
						$tblTarjetaAsistencia = new Personas_Ds_TarjetaAsistencia();

						$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
					}
					
					//$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
					$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);

					return $idPersonaAsistencia;
				}
			}

			return FALSE;
		}

		public function registrarAlmuerzo($idPersonaAsistencia = '', $tipo = '')
		{
			if($idPersonaAsistencia != '' && $tipo != '')
			{
				$fechaHoy = new DateTime();

				if($tipo == 1) //inicio Almuerzo
				{
					$datosActualizacion = ['pra_hora_refrigerio_inicio' => $fechaHoy->format('H:i:s')];
					
					return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
				}
				elseif($tipo == 2)
				{
					$datosActualizacion = ['pra_hora_refrigerio_fin' => $fechaHoy->format('H:i:s')];

					return $this->update($datosActualizacion, ['conditions' => 'pra_id = ?', 'bind' => [$idPersonaAsistencia]]);
				}
			}

			return FALSE;
		}

		public function existeRegistroHoy($idPesona = '')
		{
			if($idPesona != '')
			{
				$fechaHoy = new DateTime();

				$rsPersonaAsistencia = $this->getRow(['pra_prs_id' => $idPesona, 'pra_fecha_registro' => $fechaHoy->format('Y-m-d')]);

				if($rsPersonaAsistencia)
				{
					//return TRUE; //Se da paso que las multiples marcaciones en día y noche
				}
			}

			return FALSE;
		}

		//regularizaciones
		public function registrarIngresoAsistenciaRegularizacion($rsPersona = '', $rsPersonaAutorizado = '', $rsTarjetaAsistencia = '')
		{
			if($rsPersona != '' && $rsPersonaAutorizado != '')
			{
				$fechaIngreso = new DateTime();
				
				if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
				{
					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
															'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
															'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
															'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
															'pra_tipo' => 1,
															'pra_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id']];
				}
				else
				{

					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
															'pra_fecha_registro' => $fechaIngreso->format('Y-m-d'),
															'pra_hora_registro' => $fechaIngreso->format('H:i:s'),
															'pra_tipo' => 1,
															'pra_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
															'pra_regularizacion' => 1,
															'pra_prs_id_autorizado' => $rsPersonaAutorizado['persona_id'],
															'pra_fecha_registro_regularizacion' => $fechaIngreso->format('Y-m-d'),
															'pra_hora_registro_regularizacion' => $fechaIngreso->format('H:i:s')];
					
				}
				
				$idPersonaAsistencia = $this->insert($datosAsistencia);

				if($idPersonaAsistencia !== FALSE)
				{
					$tblPersona = new Personas_Ds_Persona();

					$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();

					$tblPersona->asignarIngresado($rsPersona['persona_id']);

					$datosPersonaTarjetaAsistencia = ['pta_prs_doi_numero' => $rsPersona['persona_dni'],
																						'pta_prs_codigo_unico' => $rsPersona['persona_codigo'],
																						'pta_pra_id' => $idPersonaAsistencia,
																						'pta_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
																					 ];

					if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
					{
						$tblTarjetaAsistencia = new Personas_Ds_TarjetaAsistencia();

						$tblTarjetaAsistencia->asignarNoDisponible($rsTarjetaAsistencia['taa_id']);

						$datosPersonaTarjetaAsistencia['pta_taa_codigo'] = $rsTarjetaAsistencia['taa_codigo'];

					}
					
					$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);

					return $idPersonaAsistencia;
				}
			}

			return FALSE;
		}

		public function registrarSalidaAsistenciaRegularizacion($rsPersona = '', $rsPersonaAutorizado = '', $rsPersonaTarjetaAsistencia = '', $rsTarjetaAsistencia = '')
		{
			if($rsPersona != '' && $rsPersonaAutorizado != '' && $rsPersonaTarjetaAsistencia != '')
			{
				$fechaSalida = new DateTime();

				if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') // cuando es obrero
				{
					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
															'pra_taa_id' => $rsTarjetaAsistencia['taa_id'],
															'pra_taa_codigo' => $rsTarjetaAsistencia['taa_codigo'],
															'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
															'pra_hora_registro' => $fechaSalida->format('H:i:s'),
															'pra_tipo' => 2,
															'pra_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
															'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id']];
				}
				else
				{
					$datosAsistencia = ['pra_prs_id' => $rsPersona['persona_id'],
															'pra_prs_doi_numero' => $rsPersona['persona_dni'],
															'pra_prs_codigo_unico' => $rsPersona['persona_codigo'],
															'pra_fecha_registro' => $fechaSalida->format('Y-m-d'),
															'pra_hora_registro' => $fechaSalida->format('H:i:s'),
															'pra_tipo' => 2,
															'pra_loc_id' => $_SESSION[FE_USER_SESSION]['__localidad']['loc_id'], // tiene que jalar de la sesion
															'pra_etr_id' => $rsPersona['persona_tipo_trabajador_id'],
															'pra_pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'],
															'pra_regularizacion' => 1,
															'pra_prs_id_autorizado' => $rsPersonaAutorizado['persona_id'],
															'pra_fecha_registro_regularizacion' => $fechaSalida->format('Y-m-d'),
															'pra_hora_registro_regularizacion' => $fechaSalida->format('H:i:s')];
				}

				$idPersonaAsistencia = $this->insert($datosAsistencia);

				if($idPersonaAsistencia !== FALSE)
				{
					$tblPersona = new Personas_Ds_Persona();

					$tblPersonaTarjetaAsistencia = new Personas_Ds_PersonaTarjetaAsistencia();

					$tblPersona->asignarSalida($rsPersona['persona_id']);

					if($rsPersona['persona_tipo_trabajador_id'] == 2 && $rsTarjetaAsistencia != '') //cuando es obrero
					{
						$tblTarjetaAsistencia = new Personas_Ds_TarjetaAsistencia();

						$tblTarjetaAsistencia->asignarDisponible($rsTarjetaAsistencia['taa_id']);
					}
					
					//$tblPersonaTarjetaAsistencia->insert($datosPersonaTarjetaAsistencia);
					$tblPersonaTarjetaAsistencia->delete('pta_id = ' . $rsPersonaTarjetaAsistencia['pta_id']);

					return $idPersonaAsistencia;
				}
			}

			return FALSE;
		}
	}