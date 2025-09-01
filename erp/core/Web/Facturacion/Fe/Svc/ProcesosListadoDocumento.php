<?php

class Facturacion_Fe_Svc_ProcesosListadoDocumento
{
	public function listadoDocumento()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_facturacion']['listado_documentos']['filters'] = $_POST['params'];

			$params = json_decode($_POST['params']);
		}

		$tblFctDocumento = new Facturacion_Ds_FctDocumento();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_FACTURACION);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 17);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1 || $_SESSION[FE_USER_SESSION]['usu_id'] == 11) {
			$rsFctDocumentos = $tblFctDocumento->getDocumentos($params, 0);
		} else {
			$rsFctDocumentos = $tblFctDocumento->getDocumentos($params, $tipoUsuario);
		}

		$listaDocumento = array();

		if (count($rsFctDocumentos['rs']) > 0) {
			foreach ($rsFctDocumentos['rs'] as $item) {
				$tool = '<a id="tool' . $item['doc_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['doc_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['doc_id'] . '" href="#facturacion/ver-documento/' . $item['doc_id'] . '"><i class="material-icons">assignment</i> <span>Ver Documento</span></a></li>';

				$estado = '';

				if ($item['doc_estado'] == 0) {
					$estado = FCT_DOCUMENTO_ESTADO_REGISTRADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . FCT_DOCUMENTO_ESTADO_REGISTRADO;

					if ($tipoUsuario == 1) // Usuario operador
					{
						if ($item['doc_prs_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_prs_id']) {
							$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkIngresarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/ingresar-documento"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
							$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEliminarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar Documento</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Sunat</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}
					} else {
						if ($item['doc_prs_id_creador'] == $_SESSION[FE_USER_SESSION]['usu_prs_id']) {
							$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
							$tool .= '<li class="mdl-menu__item"><a class="LD_linkIngresarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/ingresar-documento"><i class="material-icons">assignment_turned_in</i> <span>Ingresar</span></a></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
							$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEliminarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
						} else {
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar Documento</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
							$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
						}
					}
				}

				if ($item['doc_estado'] == 1) {
					$estado = FCT_DOCUMENTO_ESTADO_INGRESADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . FCT_DOCUMENTO_ESTADO_INGRESADO;

					if ($tipoUsuario == 1) // Usuario operador
					{
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar Documento</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">visibility_off</i> <span>Dar de baja</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} elseif ($tipoUsuario == 2) // Usuario supervisor
					{
						$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkAprobacionParcialDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/aprobacion-parcial-documento"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">visibility_off</i> <span>Dar de baja</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEliminarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					} elseif ($tipoUsuario == 3) // Usuario administrador
					{
						$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkAprobacionParcialDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/aprobacion-parcial-documento"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">visibility_off</i> <span>Dar de baja</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEliminarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
					}
				}

				if ($item['doc_estado'] == 2) // DEPRECATED
				{

					$estado = FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL;

					$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
					$tool .= '<li class="mdl-menu__item"><a class="LD_lnkAprobarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/aprobar-documento"><i class="material-icons">assignment_turned_in</i> <span>Aprobar</span></a></li>';
					$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
					$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">visibility_off</i> <span>Dar de baja</span></p></li>';
					$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEliminarDocumento" data-iddocumento="' . $item['doc_id'] . '" href="/facturacion/wsg/procesos-listado-documento/eliminar-documento"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
				}

				if ($item['doc_estado'] == 3) {

					$estado = FCT_DOCUMENTO_ESTADO_APROBADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-green-_ext"></i> ' . FCT_DOCUMENTO_ESTADO_APROBADO;

					if ($tipoUsuario == 1) //usuario operador
					{
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar Documento</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">send</i> <span>Enviar a Efact</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">visibility_off</i> <span>Dar de baja</span></p></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} elseif ($tipoUsuario == 2) //usuario supervisor
					{
						$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEnviarDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">send</i> <span>Enviar a Efact</span></a></li>';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LD_lnkConsultarDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">cached</i> <span>Consultar a Efact</span></a></li>';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LD_lnkDarBajaDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">visibility_off</i> <span>Dar de baja</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					} elseif ($tipoUsuario == 3) //usuario administrador
					{
						$tool .= '<li class="mdl-menu__item"><a class="" data-iddocumento="' . $item['id'] . '" href="#facturacion/modificar-documento/' . $item['doc_id'] . '"><i class="material-icons">mode_edit</i> <span>Editar Documento</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Aprobado</span></p></li>';
						$tool .= '<li class="mdl-menu__item"><a class="LD_lnkEnviarDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">send</i> <span>Enviar a Efact</span></a></li>';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LD_lnkConsultarDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">cached</i> <span>Consultar a Efact</span></a></li>';
						$tool .= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LD_lnkDarBajaDocumento" data-iddocumento="' . $item['doc_id'] . '" href=""><i class="material-icons">visibility_off</i> <span>Dar de baja</span></a></li>';
						$tool .= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
					}
				}

				if ($item['doc_estado'] == 6) {
					$estado = FCT_DOCUMENTO_ESTADO_ANULADO;
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . FCT_DOCUMENTO_ESTADO_ANULADO;
				}

				$tool .= '</ul>';

				if ($item['doc_debaja_estado'] == 1) {
					$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ';
					$estadoSunat = SUNAT_DOCUMENTO_ESTADOS[5];
				} else {
					if ($item['doc_estado_sunat'] == 0) {
						$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-silver-_ext"></i> ';
					} elseif ($item['doc_estado_sunat'] == 1) {
						$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-oreange-_ext"></i> ';
					} elseif ($item['doc_estado_sunat'] == 2) {
						$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-red-_ext"></i> ';
					} elseif ($item['doc_estado_sunat'] == 3) {
						$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-turquoise-_ext"></i> ';
					} elseif ($item['doc_estado_sunat'] == 4) {
						$tplEstadoSunat = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ';
					}

					$estadoSunat = SUNAT_DOCUMENTO_ESTADOS[$item['doc_estado_sunat']];
				}

				$listaDocumento[] = array(
					'doc_id' => $item['doc_id'],
					'tool' => $tool,
					'estado' => $estado,
					'tpl_estado' => $tplEstado,
					'empresa' => $item['emp_abreviatura'],
					'estado_sunat' => $estadoSunat,
					'tpl_estado_sunat' => $tplEstadoSunat . $estadoSunat,
					'estado_sunat_id' => $item['doc_estado_sunat'],
					'documento' => $item['tdd_nombre'],
					'serie' => $item['doc_dos_serie'],
					'codigo' => $item['doc_codigo'],
					'razon_social' => $item['doc_cli_id'] == 0 ? $item['doc_cli_nombre'] : $item['cli_razon_social'],
					//'moneda' => $item['tim_descripcion'],
					'moneda' => $item['tim_simbolo'],
					'total' => ftnFormatDecimal($item['doc_total']),
					//'f_registro' => $fechaRegistro->format('Y-m-d'),
					//'f_registro' => $fechaRegistro->format('d/m/Y'),
					//'h_registro' => $fechaRegistro->format('H:i:s'),
					'f_registro' => $item['doc_fecha_registro'],
					'h_registro' => $item['doc_hora_registro'],
					'f_emision' => $item['doc_fecha_emision'],
					'h_emision' => $item['doc_hora_emision'],
					'creador' => ucwords(strtolower($item['prs_nombres'])) . ' ' . ucwords(strtolower($item['prs_apellido_paterno'])) . ' ' . ucwords(strtolower($item['prs_apellido_materno']))
				);
			}
		}

		$response = ['data' => $listaDocumento, 'count' => $rsFctDocumentos['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function ingresarDocumento()
	{
		$idDocumento = $_POST['idDocumento'];

		if ($idDocumento != '') {
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$tblFctDocumento->actualizarEstado($idDocumento, 1); //FCT_DOCUMENTO_ESTADO_INGRESADO
		}
	}

	public function aprobacionParcialDocumento()
	{
		$idDocumento = $_POST['idDocumento'];

		if ($idDocumento != '') {
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			//$tblFctDocumento->actualizarEstado($idDocumento, 2); //FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL

			//modificado para que solo exista una aprobación
			$tblFctDocumento->actualizarEstado($idDocumento, 3); //FCT_DOCUMENTO_ESTADO_APROBADO
		}
	}

	public function aprobarDocumento()
	{
		header('Content-Type: application/json');

		$idDocumento = $_POST['FE_iptIdDocumento'];
		$fechaEmision = $_POST['FE_iptFechaEmision'];

		if ($idDocumento != '' && $fechaEmision != '') {
			if (validarFecha($_POST['FE_iptFechaEmision'], 'd/m/Y')) {
				$tblFctDocumento = new Facturacion_Ds_FctDocumento();

				$tblFctDocumento->actualizarEstado($idDocumento, 3, $fechaEmision); //FCT_DOCUMENTO_ESTADO_APROBADO

				$response = ['status' => 2];
				echo json_encode($response);
				exit();
			} else {
				$error = 'La fecha no es correcta.';
			}
		} else {
			$error = 'Datos errados, recargar la lista.';
		}

		$response = ['status' => 1, 'error' => $error];
		echo json_encode($response);
		exit();
	}

	public function darBajaDocumento()
	{
		header('Content-Type: application/json');

		$idDocumento = $_POST['FE_iptIdDocumento'];
		$motivoBaja = $_POST['FE_iptMotivoBaja'];

		if ($idDocumento != '' && $motivoBaja != '') {
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$tblFctDocumento->darBajaDocumento($idDocumento, $motivoBaja);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		} else {
			$error = 'Datos errados, recargar la lista.';
		}

		$response = ['status' => 1, 'error' => $error];
		echo json_encode($response);
		exit();
	}

	public function eliminarDocumento()
	{
		$idDocumento = $_POST['idDocumento'];

		if ($idDocumento != '') {
			$tblFctDocumento = new Facturacion_Ds_FctDocumento();

			$tblFctDocumento->eliminarDocumento($idDocumento);
		}
	}

	public function configuracionAprobarDocumento()
	{
		echo (new Facturacion_Fe_Wgt_ConfiguracionAprobarDocumento())->render();
	}

	public function configuracionDarBajaDocumento()
	{
		echo (new Facturacion_Fe_Wgt_ConfiguracionDarBajaDocumento())->render();
	}

	public function descargarExcelDocumentos()
	{
		$params = $_SESSION['mod_facturacion']['listado_documentos']['filters'];

		if ($params != '') {
			$params = json_decode($params);
		}

		$tblFctDocumento = new Facturacion_Ds_FctDocumento();

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_FACTURACION);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 17);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1 || $_SESSION[FE_USER_SESSION]['usu_id'] == 11) {
			$rsFctDocumentos = $tblFctDocumento->getDocumentos($params, 0);
		} else {
			$rsFctDocumentos = $tblFctDocumento->getDocumentos($params, $tipoUsuario);
		}

		//$rsFctDocumentos = $tblFctDocumento->getDocumentos($params, 0);

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de documentos electrónicos según los filtros realizados.';
		$xlsCategory = 'Listado de documentos electrónicos.';

		// Create new PHPExcel object
		$objPHPExcel = new PHPExcel();

		// Set document properties
		$objPHPExcel->getProperties()->setCreator($xlsCreador)
			->setLastModifiedBy($xlsCreador)
			->setTitle($xlsTitle)
			->setSubject($xlsTitle)
			->setDescription($xlsTitle)
			->setKeywords($xlsCategory)
			->setCategory($xlsCategory);

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'Emisor')
			->setCellValue('B1', 'Comprobante')
			->setCellValue('C1', 'Estado')
			->setCellValue('D1', 'Estado Sunat')
			->setCellValue('E1', 'Serie')
			->setCellValue('F1', 'F. Emisión')
			->setCellValue('G1', 'RUC')
			->setCellValue('H1', 'Razón Social')
			->setCellValue('I1', 'Moneda')
			->setCellValue('J1', 'Total')
			->setCellValue('K1', 'N. Contenedor')
			->setCellValue('L1', 'N. Guia Remisión')
			->setCellValue('M1', 'Condición Venta')
			->setCellValue('N1', 'N. Orden Compra')
			->setCellValue('O1', 'F. Orden Compra');

		$objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:O1')->getFont()->setName('Arial')->setSize(12);

		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setAutoSize(true);

		if (count($rsFctDocumentos['rs']) > 0) {
			$rowsIni = 2;

			$tblFctDocumentoGuia = new Facturacion_Ds_FctDocumentoGuia();

			$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

			foreach ($rsFctDocumentos['rs'] as $item) {
				if ($item['doc_fecha_emision'] != '') {
					$fechaEmision = new DateTime($item['doc_fecha_emision']);

					$fechaEmisionFormat = $fechaEmision->format('d/m/Y');
				} else {
					$fechaEmisionFormat = '';
				}

				$rsGuias = $tblFctDocumentoGuia->getAll(['dog_doc_id' => $item['doc_id']]);

				if (count($rsGuias) > 0) {
					$listaGuias = [];

					foreach ($rsGuias as $rsGuia) {
						$listaGuias[] = $rsGuia['dog_serie'];
					}

					$listaGuiasFormat = implode(', ', $listaGuias);
				} else {
					$listaGuiasFormat = '';
				}

				if ($item['doc_orden_compra_fecha'] != '') {
					$fechaOrdenCompra = new DateTime($item['doc_orden_compra_fecha']);

					$fechaOrdenCompraFormat = $fechaOrdenCompra->format('d/m/Y');
				} else {
					$fechaOrdenCompraFormat = '';
				}

				if ($item['doc_estado'] == 0) {
					$estado = FCT_DOCUMENTO_ESTADO_REGISTRADO;
				} elseif ($item['doc_estado'] == 1) {
					$estado = FCT_DOCUMENTO_ESTADO_INGRESADO;
				} elseif ($item['doc_estado'] == 2) // DEPRECATED
				{
					$estado = FCT_DOCUMENTO_ESTADO_APROBACION_PARCIAL;
				} elseif ($item['doc_estado'] == 3) {
					$estado = FCT_DOCUMENTO_ESTADO_APROBADO;
				}

				$estadoSunat = SUNAT_DOCUMENTO_ESTADOS[$item['doc_estado_sunat']];

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('A' . $rowsIni, $item['emp_abreviatura'])
					->setCellValue('B' . $rowsIni, $item['tdd_nombre'])
					->setCellValue('C' . $rowsIni, $estado)
					->setCellValue('D' . $rowsIni, $estadoSunat)
					->setCellValue('E' . $rowsIni, $item['doc_serie_codigo'])
					->setCellValue('F' . $rowsIni, $fechaEmisionFormat)
					->setCellValue('G' . $rowsIni, $item['doc_cli_nro_documento'])
					->setCellValue('H' . $rowsIni, $item['doc_cli_nombre'])
					->setCellValue('I' . $rowsIni, $item['tim_simbolo'])
					->setCellValue('J' . $rowsIni, ftnFormatDecimal($item['doc_total']))
					->setCellValue('K' . $rowsIni, $item['doc_nro_contenedor'])
					->setCellValue('L' . $rowsIni, $listaGuiasFormat)
					->setCellValue('M' . $rowsIni, $item['doc_condicion_venta'])
					->setCellValue('N' . $rowsIni, $item['doc_orden_compra_nro'])
					->setCellValue('O' . $rowsIni, $fechaOrdenCompraFormat);

				$objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':O' . $rowsIni)->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

				$rowsIni++;

				// Detalle de la factura
				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValue('B' . $rowsIni, 'Producto/Servicio')
					->setCellValue('C' . $rowsIni, 'U. Medida')
					->setCellValue('D' . $rowsIni, 'Cantidad')
					->setCellValue('E' . $rowsIni, 'P. Unitario')
					->setCellValue('F' . $rowsIni, 'Sub Total')
					->setCellValue('G' . $rowsIni, 'IGV Item')
					->setCellValue('H' . $rowsIni, 'Total Item');

				$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':H' . $rowsIni)->getFont()->setBold(true);
				$objPHPExcel->getActiveSheet()->getStyle('B' . $rowsIni . ':H' . $rowsIni)->getFont()->setName('Arial')->setSize(10);

				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);

				$rowsIni++;

				// Detalle
				$rsFctDocumentoDetalles = $tblFctDocumentoDetalle->getDetalle($item['doc_id']);

				foreach ($rsFctDocumentoDetalles as $itemDetalle) {
					$objPHPExcel->setActiveSheetIndex(0)
						->setCellValue('B' . $rowsIni, $itemDetalle['dod_art_descripcion'])
						->setCellValue('C' . $rowsIni, $itemDetalle['tun_descripcion'])
						->setCellValue('D' . $rowsIni, $itemDetalle['dod_cantidad'])
						->setCellValue('E' . $rowsIni, $itemDetalle['dod_valor_unitario'])
						->setCellValue('F' . $rowsIni, $itemDetalle['dod_sub_total'])
						->setCellValue('G' . $rowsIni, $itemDetalle['tai_descripcion'])
						->setCellValue('H' . $rowsIni, $itemDetalle['dod_total']);
					$rowsIni++;
				}

				$rowsIni++;
			}
		}

		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-documentos-electronicos-' . $fechaGeneracion->format('U');

		// Rename worksheet
		//$objPHPExcel->getActiveSheet()->setTitle('Dsctos');
		// Set active sheet index to the first sheet, so Excel opens this as the first sheet
		$objPHPExcel->setActiveSheetIndex(0);
		// Redirect output to a client’s web browser (Excel2007)
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $nombreXlsx . '.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');
		// If you're serving to IE over SSL, then the following may be needed
		header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
		header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header('Pragma: public'); // HTTP/1.0
		$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
		ob_end_clean();
		$objWriter->save('php://output');
		exit();
	}

	public function listadoDocumentoDetalle()
	{
		$callback = $_GET['callback'];
		$idDocumento = $_POST['idDocumento'];

		$tblFctDocumentoDetalle = new Facturacion_Ds_FctDocumentoDetalle();

		$rsFctDocumentoDetalles = $tblFctDocumentoDetalle->getDetalle($idDocumento);

		$listadoDocumentoDetalle = [];

		if ($rsFctDocumentoDetalles !== FALSE) {
			foreach ($rsFctDocumentoDetalles as $item) {
				$listadoDocumentoDetalle[] = [
					'id_item' => $item['dod_id'],
					'codigo' => $item['dod_art_codigo'],
					'producto' => $item['dod_art_descripcion'],
					'unidad_medida' => $item['tun_descripcion'],
					'afectacion' => $item['tai_descripcion'],
					'cantidad' => ftnFormatDecimal($item['dod_cantidad']),
					'val_unitario' => ftnFormatDecimal($item['dod_valor_unitario']),
					'sub_total' => ftnFormatDecimal($item['dod_sub_total']),
					'total' => ftnFormatDecimal($item['dod_total'])
				];
			}
		}

		$response = ['data' => $listadoDocumentoDetalle, 'count' => count($listadoDocumentoDetalle)];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '0', 'name' => 'Registrado'];
		$jsonEstado[] = ['id' => '1', 'name' => 'Ingresado'];
		$jsonEstado[] = ['id' => '2', 'name' => 'Aprobado Parcial'];
		$jsonEstado[] = ['id' => '3', 'name' => 'Aprobado'];
		$jsonEstado[] = ['id' => '4', 'name' => 'Enviado'];

		echo json_encode($jsonEstado);
	}

	public function jsonEmpresas()
	{
		header('Content-Type: application/json');

		$tblEmpresas = new Empresas_Ds_Empresa();

		$rsEmpresas = $tblEmpresas->getEmpresasFacturacion();

		$jsnEmpresas = [];

		if (count($rsEmpresas) > 0) {
			foreach ($rsEmpresas as $item) {
				$jsnEmpresas[] = ['id' => $item['emp_id'], 'name' => $item['emp_nombre']];
			}
		}

		echo json_encode($jsnEmpresas);
	}

	public function jsonDocumentos()
	{
		header('Content-Type: application/json');

		$jsonDocumentos[] = ['id' => '1', 'name' => 'Factura'];
		$jsonDocumentos[] = ['id' => '2', 'name' => 'Boleta de Venta'];
		$jsonDocumentos[] = ['id' => '3', 'name' => 'Nota de Crédito'];
		$jsonDocumentos[] = ['id' => '4', 'name' => 'Nota de Débito'];

		echo json_encode($jsonDocumentos);
	}

	public function jsonMonedas()
	{
		header('Content-Type: application/json');

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsFctTiposMoneda = $tblFctTipoMoneda->getAll(['tim_estado' => 1]);

		$jsonMonedas = [];

		if (count($rsFctTiposMoneda) > 0) {
			foreach ($rsFctTiposMoneda as $item) {
				$jsonMonedas[] = ['id' => $item['tim_id'], 'name' => $item['tim_simbolo']];
			}
		}

		echo json_encode($jsonMonedas);
	}

	public function jsonEstadosSunat()
	{
		header('Content-Type: application/json');

		$jsonEstado = [];

		foreach (SUNAT_DOCUMENTO_ESTADOS as $key => $item) {
			$jsonEstado[] = ['id' => $key, 'name' => $item];
		}

		echo json_encode($jsonEstado);
	}
}
