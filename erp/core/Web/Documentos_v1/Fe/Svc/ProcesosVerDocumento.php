<?php

class Documentos_Fe_Svc_ProcesosVerDocumento
{
	public function contenidoVerArchivo()
	{
		echo (new Documentos_Fe_Wgt_ContenidoVerArchivo())->render();
	}

	public function contenidoVerFondo()
	{
		echo (new Fondos_Fe_Wgt_ContenidoVerFondo())->render();
	}

	public function contenidoLibroCompras()
	{
		echo (new Documentos_Fe_Wgt_ContenidoLibroCompras())->render();
	}

	public function verSemana()
	{
		header('Content-Type: application/json');

		$status = STATUS_FAIL;
		$rsData = '';
		$error = '';

		if ($_POST['fecha'] == '') {
			$error = 'Ingrese una fecha para buescar la semana de progración en la que se encuentra';
		}

		$rsFecha = (new Select())->from(['iso' => TBL_PERIODO_SEMANA_ISO])
			->where('pdi_fecha_inicio <= ?', $_POST['fecha'])
			->where('pdi_fecha_fin >= ?', $_POST['fecha'])
			->fetchRow();

		$rsData = $rsFecha->pdi_numero;

		if ($rsData != '') {
			$status = STATUS_OK;
		} else {
			$error = 'Fecha no encontrada';
		}

		echo json_encode(['status' => $status, 'data' => $rsData, 'error' => $error]);
	}

	public function calcularImporte()
	{
		header('Content-Type: application/json');

		$status = STATUS_FAIL;
		$rsData = '';
		$error = '';

		if ($_POST['porcentaje'] == '') {
			$error = 'Ingrese una fecha para buescar la semana de progración en la que se encuentra';
		} else {
			$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
			$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);

			$cantidad = floatval($rsDcnDocumento['dcu_importe_neto']);
			$valor = floatval($_POST['porcentaje']);
		}

		$rsData = ($cantidad * $valor) / 100;

		if ($rsData != '') {
			$status = STATUS_OK;
		} else {
			$error = 'Porcentaje no encontrado';
		}

		echo json_encode(['status' => $status, 'data' => $rsData, 'error' => $error]);
	}

	public function agregarDatosLibro()
	{
		header('Content-Type: application/json');

		if ($_POST['VD_iptIdDocumento'] == '') {
			$error['VD_iptIdDocumento'] = 'Ingrese el id del documento';
		}

		if ($_POST['VD_iptCodigoLibro'] == '') {
			$error['VD_iptCodigoLibro'] = 'Ingrese el codigo del libro';
		}

		if ($_POST['VD_iptCorrelativoLibro'] == '') {
			$error['VD_iptCorrelativoLibro'] = 'Ingrese el correlativo del libro';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

		$dataLibro = [
			'dcu_codigo_libro'		=> $_POST['VD_iptCodigoLibro'],
			'dcu_correlativo_libro'	=> $_POST['VD_iptCorrelativoLibro']
		];

		$tblDcnDocumento->update($dataLibro, ['conditions' => 'dcu_id = ?', 'bind' => [$_POST['VD_iptIdDocumento']]]);

		$response = ['status' => STATUS_OK];
		echo json_encode($response);
		exit();
	}

	public function verDocumentoAnteriorSiguienteListadoAntiguo()
	{
		header('Content-Type: application/json');

		$clasificacion = $_POST['clasificacionDocumento'];

		if (!in_array($clasificacion, [
			ID_CLASIFICACION_FINANCIERO,
			ID_CLASIFICACION_INTERNO,
			ID_CLASIFICACION_SERVICIOS_PUBLICOS,
			ID_CLASIFICACION_OTROS,
			ID_CLASIFICACION_NOTAS
		])) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => 'Clasificación de documento no contemplada']);
			exit();
		}

		$clasificacionDocumento = [
			ID_CLASIFICACION_FINANCIERO			=> 'financieros',
			ID_CLASIFICACION_INTERNO			=> 'internos',
			ID_CLASIFICACION_SERVICIOS_PUBLICOS	=> 'servicios_publicos',
			ID_CLASIFICACION_OTROS				=> 'otros',
			ID_CLASIFICACION_NOTAS				=> 'notas',
		];

		$params = json_decode('[{"take":100,"skip":0,"page":1,"pageSize":100}]');

		if ($_SESSION['_listadoDocumentoAntiguo'][$clasificacionDocumento[$clasificacion]] === null) {
			if ($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters'] !== null) {
				$params = json_decode($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters']);
			}

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
			}

			switch ($clasificacion) {
				case ID_CLASIFICACION_FINANCIERO:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosFinancierosPropietario($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosFinancierosAdministrador($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_ALMACENERO])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosFinancierosAlmacenero($params, true);
					}
					break;
				case ID_CLASIFICACION_INTERNO:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosInternosPropietario($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosInternosContador($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosInternosAdministrador($params, true);
					}
					break;
				case ID_CLASIFICACION_SERVICIOS_PUBLICOS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosServiciosPublicosPropietario($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosServiciosPublicosAdministrador($params, true);
					}
					break;
				case ID_CLASIFICACION_OTROS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosOtrosPropietario($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosOtrosAdministrador($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_ALMACENERO])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosOtrosAlmacenero($params, true);
					}
					break;
				case ID_CLASIFICACION_NOTAS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosNotasPropietario($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumento())->getDocumentosNotasAdministrador($params, true);
					}
					break;
				default:
					$rsDocumentos['rs'] = 0;
					break;
			}

			$idDocumentos = [];
			$next = 0;
			if (count($rsDocumentos['rs']) > 0) {
				foreach ($rsDocumentos['rs'] as $item) {
					$idDocumentos[$item['dcu_id']]['next'] = $next;
					$idDocumentos[$item['dcu_id']]['previous'] = 0;
					$idDocumentos[$next]['previous'] = $item['dcu_id'];
					$next = $item['dcu_id'];
				}
				unset($idDocumentos[0]);
			}

			$_SESSION['_listadoDocumentoAntiguo'][$clasificacionDocumento[$clasificacion]] = $idDocumentos;
		}

		$response = ['status' => STATUS_OK, 'data' => $_SESSION['_listadoDocumentoAntiguo'][$clasificacionDocumento[$clasificacion]][$_POST['idDocumentoActual']][$_POST['direccion']]];

		echo json_encode($response);
	}

	public function verDocumentoAnteriorSiguienteListadoNuevo()
	{
		header('Content-Type: application/json');

		$clasificacion = $_POST['clasificacionDocumento'];

		if (!in_array($clasificacion, [
			ID_CLASIFICACION_FINANCIERO,
			ID_CLASIFICACION_INTERNO,
			ID_CLASIFICACION_SERVICIOS_PUBLICOS,
			ID_CLASIFICACION_OTROS,
			ID_CLASIFICACION_NOTAS
		])) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => 'Clasificación de documento no contemplada']);
			exit();
		}

		$clasificacionDocumento = [
			ID_CLASIFICACION_FINANCIERO			=> 'financieros_nuevo',
			ID_CLASIFICACION_INTERNO			=> 'internos_nuevo',
			ID_CLASIFICACION_SERVICIOS_PUBLICOS	=> 'servicios_publicos_nuevo',
			ID_CLASIFICACION_OTROS				=> 'otros_nuevo',
			ID_CLASIFICACION_NOTAS				=> 'notas_nuevo',
		];

		$params = json_decode('[{"take":100,"skip":0,"page":1,"pageSize":100}]');

		if ($_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]] === null) {
			if ($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters'] !== null) {
				$params = json_decode($_SESSION['mod_documentos']['listado_documentos_' . $clasificacionDocumento[$clasificacion]]['filters']);
			}

			$tblUsuario = new Usuarios_Ds_Usuario();
			$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
			if ($rsUsuario['usu_nuevo_permiso'] == 0) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
			} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
				$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
			}

			switch ($clasificacion) {
				case ID_CLASIFICACION_FINANCIERO:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosPropietarioNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosAdministradorNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_ALMACENERO])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosFinancierosAlmaceneroNuevo($params, true);
					}
					break;
				case ID_CLASIFICACION_INTERNO:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosInternosPropietarioNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosInternosContadorNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosInternosAdministradorNuevo($params, true);
					}
					break;
				case ID_CLASIFICACION_SERVICIOS_PUBLICOS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosServiciosPublicosPropietarioNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosServiciosPublicosAdministradorNuevo($params, true);
					}
					break;
				case ID_CLASIFICACION_OTROS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosOtrosPropietarioNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosOtrosAdministradorNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_ALMACENERO])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosOtrosAlmaceneroNuevo($params, true);
					}
					break;
				case ID_CLASIFICACION_NOTAS:
					if (in_array($tipoUsuario, [ID_USUARIO_RECEPCIONISTA, ID_USUARIO_OPERADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosNotasPropietarioNuevo($params, true);
					} elseif (in_array($tipoUsuario, [ID_USUARIO_CONTADOR, ID_USUARIO_GERENCIAL, ID_USUARIO_FINANCIERO, ID_USUARIO_ADMINISTRADOR_PLANTA, ID_USUARIO_ADMINISTRADOR])) {
						$rsDocumentos = (new Documentos_Ds_DcnDocumentoOrdenPago())->getDocumentosNotasAdministradorNuevo($params, true);
					}
					break;
				default:
					$rsDocumentos['rs'] = 0;
					break;
			}

			$idDocumentos = [];
			$next = 0;
			if (count($rsDocumentos['rs']) > 0) {
				foreach ($rsDocumentos['rs'] as $item) {
					$idDocumentos[(string) $item['dcu_id'] . '-' . $item['op_id']]['next'] = $next;
					$idDocumentos[(string) $item['dcu_id'] . '-' . $item['op_id']]['previous'] = 0;
					$idDocumentos[$next]['previous'] = (string) $item['dcu_id'] . '-' . $item['op_id'];
					$next = (string) $item['dcu_id'] . '-' . $item['op_id'];
				}
				unset($idDocumentos[0]);
			}

			$_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]] = $idDocumentos;
		}

		$response = ['status' => STATUS_OK, 'data' => $_SESSION['_listadoDocumentoNuevo'][$clasificacionDocumento[$clasificacion]][(string) $_POST['idDocumentoActual'] . '-' . $_POST['idOrdenPagoActual']][$_POST['direccion']]];

		echo json_encode($response);
	}
	
	
	public function generarPdfPlanillaMovilidad()
    {
        header('Content-Type: application/json');

        if ($_POST['idDocumento'] != '') {
            
            $tblDocumento = new Documentos_Ds_DcnDocumento();
            $rsDocumento = $tblDocumento->getRow(['dcu_id' => $_POST['idDocumento']]);
            
            $tblDocumentoPdfArchivo = new Documentos_Ds_DcnDocumentoPdfArchivo();

            // Crear PDF de la rendicion
            (new Documentos_Fe_Wgt_ContenidoPdfPlanillaMovilidad())->render($_POST['idDocumento']);
           
           $rsDocumentoPdfArchivo = $tblDocumentoPdfArchivo->getRow(['ws_dpa_dcu_id' => $_POST['idDocumento']]);

            if ($rsDocumentoPdfArchivo !== FALSE) {
                $linkPdfRendicion = '/svc/get-file/documentos-' . $rsDocumento['dcu_emp_id'] . '-pdf-' . 'planilla_movilidad_' . $_POST['idDocumento'] . '.pdf';

                echo json_encode(['status' => 2, 'link_pdf' => $linkPdfRendicion]);
            }
        } else {
            echo json_encode(['status' => 1, 'error' => 'Error general']);
        }
    }
}
