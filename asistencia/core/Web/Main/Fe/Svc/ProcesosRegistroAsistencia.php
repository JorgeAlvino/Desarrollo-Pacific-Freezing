<?php
class Main_Fe_Svc_ProcesosRegistroAsistencia
{
	public function getPersona()
	{
		header('Content-Type: application/json');

		$dniPersona = $_POST['iptDni']; // dni: 12345678
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$contenidoComision = $_POST['iptContenidoComision'];
		$keyLocalidad = $_POST['keyLocalidad'];

		$tblUsuario = new Main_Ds_Usuario();

		$dsRegistry = new Fw_Ds_Registry();

		$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

		$tblPersona = new Main_Ds_Persona();

		$rsPersonaTmp = $tblPersona->getPersonaIdToDni($dniPersona);

		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero(); // [2, 19, 39, 57, 67, 85, 95, 113, 122, 140, 150, 177, 179]

		if ($rsPersonaTmp !== false) {
			if (!in_array($rsPersonaTmp['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) {
				$rsPersona = $tblPersona->getPersonaIdToDni($dniPersona, 1, $valorValidacion);
			} else {
				$rsPersona = $rsPersonaTmp;
			}
		}

		$status = 1;

		if ($rsPersona !== false) {
			$rsPersona['key_localidad'] = $keyLocalidad;

			$tblLocalidad = new Main_Ds_Localidad();
			$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();


			$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
			$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

			$rsPersona['localidad_id'] = $rsLocalidad['loc_id'];

			$rsPersona['persona_ficha_html'] = (new Main_Fe_Wgt_FichaPersona())->render($rsPersona);

			if ($rsPersona['persona_estado'] == 1) { //activo
				if ($tipoAsistencia == 3 || $tipoAsistencia == 4 || $tipoAsistencia == 5 || $tipoAsistencia == 6) {
					if ($rsPersona['persona_ingreso'] == 1) { //el personal Si esta en planta y es ingreso
						$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

						if ($valorValidacion == 'CODIGO') {
							$campoNombre = 'pta_prs_codigo_unico';
						} else {
							$campoNombre = 'pta_prs_doi_numero';
						}

						$datosConsulta = [$campoNombre => $dniPersona];

						$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

						if ($rsPersonaTarjetaAsistencia !== false) {
							if ($rsPersonaTarjetaAsistencia['pta_taa_codigo'] == '') { //cuando esta vacio el codigo esta vacio o nulo
								$fechaActual = new DateTime();

								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'], 'pra_fecha_registro' => $fechaActual->format('Y-m-d')]);

								if ($rsPersonaAsistencia !== FALSE) {
									if ($tipoAsistencia == 3) { // cuando es Inicio de Almuerzo
										if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] == '') { //no han registrado aun un inicio de almuerzo
											$tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 1);

											$status = 2;
										} else {
											$error = 'No puede registar nuevamente su inicio de Almuerzo';
										}
									} elseif ($tipoAsistencia == 4) { //cuando es fin del Almuerzo
										if ($rsPersonaAsistencia['pra_hora_refrigerio_inicio'] != '') {
											if ($rsPersonaAsistencia['pra_hora_refrigerio_fin'] == '') {
												$tblPersonaAsistencia->registrarAlmuerzo($rsPersonaAsistencia['pra_id'], 2);

												$status = 2;
											} else {
												$error = 'No puedes registrar nuevamente el final del Almuerzo.';
											}
										} else {
											$error = 'No puedes registrar fin de Almuerzo sin antes iniciarlo.';
										}
									} elseif ($tipoAsistencia == 5) { //cuando es inicio de comisión
										if ($contenidoComision != '') {
											$tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

											if (!$tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
												$tblPersonaAsistenciaComision->registrarInicioDeComision($rsPersonaAsistencia['pra_id'], $rsPersonaAsistencia['pra_prs_id'], $contenidoComision);

												$status = 2;
											} else {
												$error = 'No puedes registrar nuevamente un inicio de salida de comisión sin antes cerrar el que esta activo';
											}
										} else {
											$error = 'No esta definido el motivo de la salida';
										}
									} elseif ($tipoAsistencia == 6) { //cuando es fin de comisión
										$tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

										if ($tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id'])) {
											if ($tblPersonaAsistenciaComision->registrarFinDeComision($rsPersonaAsistencia['pra_id'])) {
												$status = 2;
											} else {
												$error = 'No se ha podido registrar el fin de su salida de comisión, intentalo nuevamente';
											}
										} else {
											$error = 'No puedes registrar el fin de una salida de comisión, por que no existe un inicio.';
										}
									} else {
										$error = 'Error interno de registro. Comunicar al administrador.';
									}
								} else {
									$error = 'No hay registro de ingreso en la fecha actual.';
								}
							} else {
								$error = 'Solo personal empleado puede registrar su hora de almuerzo.';
							}
						} else {
							$error = 'No existe un registro de ingreso.';
						}
					} else {
						$error = 'No tiene un registro de INGRESO';
					}
				} else {
					if ($rsPersona['persona_ingreso'] == 0 && $tipoAsistencia == 1) { //el personal NO esta en planta y es ingreso
						$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

						if (in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { //cuando es personal obrero
							if (!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) { //verificar que aun no este en uso en la tabla temporal
								$status = 2;
							} else {
								$error = 'Aún figura el registro como INGRESO';
							}
						} else {
							if ($valorValidacion == 'CODIGO') {
								$valorVerificacion = $rsPersona['persona_codigo'];
							} else {
								$valorVerificacion = $rsPersona['persona_dni'];
							}

							if (!$tblPersonaTarjetaAsistencia->verificarDni($valorVerificacion)) { //verificar que aun no este en uso en la tabla temporal
								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								if (!$tblPersonaAsistencia->existeRegistroHoy($rsPersona['persona_id'])) { // solo se regista un ingreso y una salida //Se da paso que las multiples marcaciones en día y noche
									$idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

									if ($idAsistencia !== FALSE) {
										$status = 2;

										$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
									} else {
										$error = 'No se ha podido registrar su acceso';
									}
								} else {
									$error = 'Ups! Ya tiene un registro de inicio y salida el día de hoy.';
								}
							} else {
								$error = 'Aún figura el registro como INGRESO';
							}
						}
					} else {
						$error = 'YA tiene un registro de INGRESO';
					}
				}
			} else {
				$error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
			}
		} else {
			$error = 'El DNI/CODIGO no existe';
		}

		$response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

		echo json_encode($response);
	}

	public function getCodigo()
	{
		header('Content-Type: application/json');

		$codigo = $_POST['iptCodigo'];
		$idPersona = $_POST['iptIdPersona'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

		$rsTarjetaAsistencia = $tblTarjetaAsistencia->getTarjetaAsistencia($codigo);

		$status = 1;

		if ($rsTarjetaAsistencia) {
			if ($rsTarjetaAsistencia['taa_eliminado'] == 1) {
				$error = 'El código fue eliminado';
			} else {
				if ($rsTarjetaAsistencia['taa_estado'] == 1) {
					if ($rsTarjetaAsistencia['taa_disponible'] == 0 && $tipoAsistencia == 1) //cuando no esta en uso
					{
						$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

						if (!$tblPersonaTarjetaAsistencia->verificarCodigo($rsTarjetaAsistencia['taa_codigo'])) //verificar que aun no este en uso en la tabla temporal
						{
							$tblPersona = new Main_Ds_Persona();

							$rsPersona = $tblPersona->getPersonaIdToDni($idPersona, 2);

							if ($rsPersona !== FALSE) // solo verifico que devuelva el array por que previamente ya se valido para llegar a este punto
							{
								$rsPersona['key_localidad'] = $keyLocalidad;

								/** */
								$tblLocalidad = new Main_Ds_Localidad();
								$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

								$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
								$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

								$rsPersona['localidad_id'] = $rsLocalidad['loc_id'];
								/*****/

								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								$idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona, $rsTarjetaAsistencia);

								if ($idAsistencia !== FALSE) {
									$status = 2;

									$rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
								} else {
									$error = 'No se ha podido registrar su acceso';
								}
							}
						} else {
							$error = 'El código aún esta en uso';
						}
					} else {
						$error = 'El código esta en uso';
					}
				} else {
					$error = 'El código esta bloqueado o dado de baja';
				}
			}
		} else {
			$error = 'El codigo no existe';
		}

		$response = ['status' => $status, 'error' => $error];

		echo json_encode($response);

		exit();
	}

	public function getDniCodigo()
	{
		header('Content-Type: application/json');

		$dniCodigo = $_POST['iptDniCodigo'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];

		$tblUsuario = new Main_Ds_Usuario();
		//$tblUsuario->autoLogin();

		$status = 1;

		if ($dniCodigo != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT || strlen($dniCodigo) == 10) // cuando es codigo es Obrero
			{
				$datosConsulta = ['pta_taa_codigo' => $dniCodigo];
			} else {
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if ($valorValidacion == 'CODIGO') {
					$campoNombre = 'pta_prs_codigo_unico';
				} else {
					$campoNombre = 'pta_prs_doi_numero';
				}

				$datosConsulta = [$campoNombre => $dniCodigo];
			}

			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

			if ($rsPersonaTarjetaAsistencia !== FALSE) {
				$tblPersona = new Main_Ds_Persona();

				$rsPersona = $tblPersona->getPersonaIdToDni($rsPersonaTarjetaAsistencia['pta_prs_doi_numero']);

				if ($rsPersona !== FALSE) {
					/** */
					$tblLocalidad = new Main_Ds_Localidad();
					$tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

					$rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
					$rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

					$rsPersona['localidad_id'] = $rsLocalidad['loc_id'];
					/*****/

					$rsPersona['persona_ficha_html'] = (new Main_Fe_Wgt_FichaPersona())->render($rsPersona);

					if ($rsPersona['persona_estado'] == 1) //activo
					{
						if ($rsPersona['persona_ingreso'] == 1 && $tipoAsistencia == 2) //el personal SI esta en planta y es ingreso
						{
							if ($rsPersonaTarjetaAsistencia['pta_taa_codigo'] != '') // cuando es personal obrero
							{
								$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

								$rsTarjetaAsistencia = $tblTarjetaAsistencia->getTarjetaAsistencia($rsPersonaTarjetaAsistencia['pta_taa_codigo']);

								if ($rsTarjetaAsistencia !== FALSE) {
									if ($rsTarjetaAsistencia['taa_eliminado'] == 1) {
										$error = 'El código ingresado esta eliminado';
									} else {
										if ($rsTarjetaAsistencia['taa_estado'] == 1) //activo
										{
											if ($rsTarjetaAsistencia['taa_disponible'] == 1) //cuando si esta en uso
											{
												$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

												$idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistencia($rsPersona, $rsPersonaTarjetaAsistencia, $rsTarjetaAsistencia);

												if ($idAsistencia !== FALSE) {
													$status = 2;
												} else {
													$error = 'Ha ocurrido un error de registro, intentelo nuevamente';
												}
											} else {
												$error = 'El código no ha sido usado para el ingreso';
											}
										} else {
											$error = 'El código ingresado esta bloqueado o dado de baja';
										}
									}
								} else {
									$error = 'El código no existe.';
								}
							} else {
								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								$idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistencia($rsPersona, $rsPersonaTarjetaAsistencia);

								if ($idAsistencia !== FALSE) {
									$status = 2;
								} else {
									$error = 'Ha ocurrido un error de registro, intentelo nuevamente';
								}
							}
						} else {
							//verificar si esta en el mismo lugar
							$error = 'No tiene un registro de INGRESO';
						}
					} else {
						$error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
					}
				} else {
					$error = 'No existe la persona';
				}
			} else {
				$error = 'No existe un registro de ingreso.';
			}
		} else {
			$error = 'No estan definidos los datos necesarios.';
		}

		$response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

		echo json_encode($response);
	}

	public function getPersonaRegularizar()
	{
		header('Content-Type: application/json');

		$dniCodigoPersona = $_POST['iptCodigoRegulacionPersona'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];
		$keyLocalidad = $_POST['keyLocalidad'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$status = 1;

		$rsPersona = false;

		if ($dniCodigoPersona != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT) // cuando es codigo es Obrero
			{
				//$datosConsulta = ['pta_taa_codigo' => $dniCodigoPersona];
				$error = 'No se puede validar un código de obrero para regularizar la entrada';
			} else  //cuando es empleado
			{
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if ($valorValidacion == 'CODIGO') {
					$campoNombre = 'pta_prs_codigo_unico';
				} else {
					$campoNombre = 'pta_prs_doi_numero';
				}

				$datosConsulta = [$campoNombre => $dniCodigoPersona];

				$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

				$tblPersona = new Main_Ds_Persona();

				$rsPersona = $tblPersona->getPersonaIdToDni($dniCodigoPersona, 1, $valorValidacion);

				if ($tipoAsistencia == 7) // cuando es "regularización de  entrada"
				{
					if ($rsPersona !== FALSE) {
						if ($rsPersonaTarjetaAsistencia === FALSE) {
							$_SESSION['_regularizar_entrada']['personal'] = $rsPersona;

							$status = 2;
						} else {
							$error = 'No se puede regularizar la entrada porque figura una entrada.';
						}
					} else {
						$error = 'El DNI/Código no figura como registrado';
					}
				} elseif ($tipoAsistencia == 8) // cuando es "regularización de salida"
				{
					if ($rsPersona !== FALSE) {
						if ($rsPersonaTarjetaAsistencia !== FALSE) {
							if ($rsPersona['persona_estado'] == 1) //activo
							{
								$_SESSION['_regularizar_salida']['personal'] = $rsPersona;
								$_SESSION['_regularizar_salida']['persona_tarjeta_asistencia'] = $rsPersonaTarjetaAsistencia;

								$status = 2;
							} else {
								$error = 'No esta activo la persona.';
							}
						} else {
							$error = 'No se puede regularizar la salida porque no figura una entrada.';
						}
					} else {
						$error = 'El DNI/Código no figura como registrado';
					}
				}
			}
		} else {
			$error = 'No hay datos suficientes para procesar la acción.';
		}

		$response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

		echo json_encode($response);
	}

	public function getPersonaAutorizar()
	{
		header('Content-Type: application/json');

		$dniCodigoPersonaAutorizado = $_POST['iptCodigoRegulacionPersonaAutorizado'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$status = 1;

		$rsPersonaAutorizado = false;

		if ($dniCodigoPersonaAutorizado != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT) // cuando es codigo es Obrero
			{
				//$datosConsulta = ['pta_taa_codigo' => $dniCodigoPersonaAutorizado];
				$error = 'No se puede usar un código de obrero para autorizar una regularización de entrada';
			} else //cuando es empleado
			{
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if ($valorValidacion == 'CODIGO') {
					$campoNombre = 'pta_prs_codigo_unico';
				} else {
					$campoNombre = 'pta_prs_doi_numero';
				}

				$tblPersona = new Main_Ds_Persona();

				$rsPersonaAutorizado = $tblPersona->getPersonaIdToDni($dniCodigoPersonaAutorizado, 1, $valorValidacion);

				if ($rsPersonaAutorizado !== FALSE) {
					$datosConsulta = [$campoNombre => $dniCodigoPersonaAutorizado];

					$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

					if ($rsPersonaTarjetaAsistencia !== FALSE) //solo cuando el que autoriza esta con asistencia
					{
						if ($tipoAsistencia == 7) // cuando es "regularización de  entrada"
						{
							if (isset($_SESSION['_regularizar_entrada']['personal']) && count($_SESSION['_regularizar_entrada']['personal']) > 0) {
								//regularizar la entrada a la fecha y hora que esta marcando
								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								$idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistenciaRegularizacion($_SESSION['_regularizar_entrada']['personal'], $rsPersonaAutorizado);
								//$idAsistencia = 1;
								if ($idAsistencia !== FALSE) {
									unset($_SESSION['_regularizar_entrada']);
									$status = 2;
								} else {
									$error = 'No se ha podido registrar su regularización de entrada.';
								}
							} else {
								$error = 'No esta definido los datos de la persona ha regularizar la entrada.';
							}
						} elseif ($tipoAsistencia == 8) //cuando es "regularización de salida"
						{
							if (isset($_SESSION['_regularizar_salida']['personal']) && count($_SESSION['_regularizar_salida']['personal']) > 0 && isset($_SESSION['_regularizar_salida']['persona_tarjeta_asistencia']) && count($_SESSION['_regularizar_salida']['persona_tarjeta_asistencia']) > 0) {
								if ($_SESSION['_regularizar_salida']['personal']['persona_id'] == $rsPersonaAutorizado['persona_id']) {
									$error = 'No puedes regularizar tu propia salida';
								} else {
									$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

									$idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistenciaRegularizacion($_SESSION['_regularizar_salida']['personal'], $rsPersonaAutorizado, $_SESSION['_regularizar_salida']['persona_tarjeta_asistencia']);
									//$idAsistencia = 1;
									if ($idAsistencia !== FALSE) {
										unset($_SESSION['_regularizar_salida']);
										$status = 2;
									} else {
										$error = 'Ha ocurrido un error de registro, intentelo nuevamente';
									}
								}
							} else {
								$error = 'No esta definido los datos de la persona ha regularizar la salida.';
							}
						}
					} else {
						$error = 'No puedes autorizar una regularización, porque no esta tu asistencia registrada.';
					}
				} else {
					$error = 'El DNI/Código no figura como registrado';
				}
			}
		} else {
			$error = 'No hay datos suficientes para procesar la acción.';
		}

		$response = ['status' => $status, 'data' => $rsPersonaAutorizado, 'error' => $error];

		echo json_encode($response);
	}

	public function getPersonaConsultar()
	{
		header('Content-Type: application/json');

		$dniCodigoPersonaConsulta = $_POST['iptDniCodigoConsulta'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$status = 1;
		$rsPersonaConsulta = false;
		$informacion = '';

		if ($dniCodigoPersonaConsulta != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT) // cuando es codigo es Obrero
			{
				//$datosConsulta = ['pta_taa_codigo' => $dniCodigoPersonaConsulta];
				$error = 'No se puede usar un código de obrero para autorizar una regularización de entrada';
			} else //cuando es empleado
			{
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if ($valorValidacion == 'CODIGO') {
					$campoNombre = 'pta_prs_codigo_unico';
				} else {
					$campoNombre = 'pta_prs_doi_numero';
				}

				$tblPersona = new Main_Ds_Persona();

				$rsPersonaConsulta = $tblPersona->getPersonaIdToDni($dniCodigoPersonaConsulta, 1, $valorValidacion);

				if ($rsPersonaConsulta !== FALSE) {
					$datosConsulta = [$campoNombre => $dniCodigoPersonaConsulta];

					$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

					if ($rsPersonaTarjetaAsistencia !== FALSE) //solo cuando el que autoriza esta con asistencia
					{
						if ($tipoAsistencia == 9) // cuando es "consulta de datos"
						{
							//consultar si tiene comisiones:
							$tblPersonaAsistenciaComision = new Main_Ds_PersonaAsistenciaComision();

							$rsPersonaAsistenciaComision = $tblPersonaAsistenciaComision->getComisionPorAsistencia($rsPersonaTarjetaAsistencia['pta_pra_id']);

							if (count($rsPersonaAsistenciaComision) > 0) {
								foreach ($rsPersonaAsistenciaComision as $item) {
									$fechaInicio = new DateTime($item['pac_fecha_registro'] . ' ' . $item['pac_hora_inicio']);

									if ($item['pac_estado'] == 0) {
										$estado = 'INGRESADO';
									} elseif ($item['pac_estado'] == 1) {
										$estado = 'APROBADO';
									} elseif ($item['pac_estado'] == 2) {
										$estado = 'FINALIZADO';
									} elseif ($item['pac_estado'] == 3) {
										$estado = 'RECHAZADO';
									}

									//$informacion.= '<h5>Comisión  del <strong>' . $fechaInicio->format('d/m/Y') . '</strong> a <strong>' . $fechaInicio->format('H:i:s') . '</strong>';
									$informacion .= '<h5>Inicio de comisión a las <strong>' . $fechaInicio->format('H:i:s') . '</strong>';

									if ($item['pac_retorno'] == 2) {
										$informacion .= '<strong>sin retorno</strong>';
									} else {
										if ($item['pac_hora_fin'] != '') {
											$fechaFin = new DateTime($item['pac_fecha_registro'] . ' ' . $item['pac_hora_fin']);
											$informacion .= ' hasta <strong>' . $fechaFin->format('H:i:s') . '</strong>';
										}
									}

									$informacion .= '<br />Estado: <strong>' . $estado . '</strong></h5><br />';
								}
							}

							$status = 2;
						} else {
							$error = 'No hay datos suficientes para procesar la acción.';
						}
					} else {
						$error = 'No puedes consultar los datos porque no esta la asistencia registrada.';
					}
				} else {
					$error = 'El DNI/Código no figura como registrado';
				}
			}
		} else {
			$error = 'No hay datos suficientes para procesar la acción.';
		}

		$response = ['status' => $status, 'data' => $rsPersonaConsulta, 'error' => $error, 'info' => $informacion];

		echo json_encode($response);
	}

	public function getPersonaDniLiberar()
	{
		header('Content-Type: application/json');

		$dniPersona = $_POST['iptDniLiberar'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$status = 1;

		$rsPersona = false;

		$tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
		$idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();

		if ($dniPersona != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow(['pta_prs_doi_numero' => $dniPersona]);

			if ($tipoAsistencia == 10) //
			{
				if ($rsPersonaTarjetaAsistencia !== FALSE) {
					$tblPersona = new Main_Ds_Persona();

					$rsPersona = $tblPersona->getPersonaIdToDni($dniPersona, 1, 'DNI');

					if ($rsPersona !== FALSE) {
						if (in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) {
							$_SESSION['_liberar_codigo']['personal'] = $rsPersona;
							$_SESSION['_liberar_codigo']['persona_tarjeta_asistencia'] = $rsPersonaTarjetaAsistencia;

							$status = 2;
						} else {
							$error = 'El personal NO es del tipo OBREO';
						}
					} else {
						$error = 'El DNI/Código no figura como registrado';
					}
				} else {
					$error = 'No hay registro con el DNI ingresado.';
				}
			} else {
				$error = 'No esta defino el tipo de operación';
			}

			$response = ['status' => $status, 'data' => $rsPersona, 'error' => $error];

			echo json_encode($response);
		}
	}

	public function getPersonaLiberarCodigoAutorizar()
	{
		header('Content-Type: application/json');

		$dniCodigoLiberarPersonaAutorizado = $_POST['iptCodigoLiberarPersonaAutorizado'];
		$iptLiberarMotivo = $_POST['iptDniLiberarMotivo'];
		$tipoAsistencia = $_POST['iptTipoAsistencia'];

		$tblUsuario = new Main_Ds_Usuario();
		$tblUsuario->autoLogin();

		$status = 1;

		$rsPersonaAutorizado = false;

		if ($dniCodigoLiberarPersonaAutorizado != '' && $iptLiberarMotivo != '' && $tipoAsistencia != '') {
			$tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

			if (strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO || strlen($dniCodigo) == LONGITUD_CODIGO_OBRERO_ANT) // cuando es codigo es Obrero
			{
				//$datosConsulta = ['pta_taa_codigo' => $dniCodigoPersonaAutorizado];
				$error = 'No se puede usar un código de obrero para liberar un código';
			} else //cuando es empleado
			{
				$dsRegistry = new Fw_Ds_Registry();

				$valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

				if ($valorValidacion == 'CODIGO') {
					$campoNombre = 'pta_prs_codigo_unico';
				} else {
					$campoNombre = 'pta_prs_doi_numero';
				}

				$tblPersona = new Main_Ds_Persona();

				$rsPersonaAutorizado = $tblPersona->getPersonaIdToDni($dniCodigoLiberarPersonaAutorizado, 1, $valorValidacion);

				if ($rsPersonaAutorizado !== FALSE) {
					$datosConsulta = [$campoNombre => $dniCodigoLiberarPersonaAutorizado];

					$rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

					if ($rsPersonaTarjetaAsistencia !== FALSE) //solo cuando el que autoriza esta con asistencia
					{
						if ($tipoAsistencia == 10) //cuando es "liberación de código"
						{
							if (isset($_SESSION['_liberar_codigo']['personal']) && count($_SESSION['_liberar_codigo']['personal']) > 0) {
								$tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

								$idAsistencia = $tblPersonaAsistencia->registrarSalidaAsistenciaLiberacion($_SESSION['_liberar_codigo']['personal'], $rsPersonaAutorizado, $_SESSION['_liberar_codigo']['persona_tarjeta_asistencia'], $iptLiberarMotivo);

								if ($idAsistencia !== FALSE) {
									unset($_SESSION['_liberar_codigo']);
									$status = 2;
								} else {
									$error = 'Ha ocurrido un error de registro, intentelo nuevamente';
								}
							} else {
								$error = 'No esta definido los datos de la persona ha regularizar la salida.';
							}
						} else {
							$error = 'No esta definido la liberación de código';
						}
					} else {
						$error = 'No puedes autorizar una regularización, porque no esta tu asistencia registrada.';
					}
				} else {
					$error = 'El DNI/Código no figura como registrado';
				}
			}
		} else {
			$error = 'No hay datos suficientes para procesar la acción.';
		}

		$response = ['status' => $status, 'data' => $rsPersonaAutorizado, 'error' => $error];

		echo json_encode($response);
	}
}
