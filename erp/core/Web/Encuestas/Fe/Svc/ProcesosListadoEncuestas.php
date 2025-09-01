<?php

class Encuestas_Fe_Svc_ProcesosListadoEncuestas
{
	public function  contenidoEditarEncuesta()
	{
		echo (new Encuestas_Fe_Wgt_ContenidoEditarEncuesta())->render();
	}

	public function listadoEncuestas()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_encuestas']['listado_encuestas']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblEncuesta = new Encuestas_Ds_Encuesta();

		// Obtengo el tipo de usuario
		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_ENCUESTAS);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_ENCUESTAS);
		}


		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) { // SI ES USUARIO ADMINISTRADOR
			$rsEncuestas = $tblEncuesta->getListadoEncuestaAdministrador($params);
		} else {
			if ($tipoUsuario == ID_USUARIO_OPERADOR) {
				$rsEncuestas = $tblEncuesta->getListadoEncuestaOperador($params);
			} elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
				$rsEncuestas = $tblEncuesta->getListadoEncuestaAdministrador($params);
			}
		}

		$listaEncuestas = [];

		if (count($rsEncuestas['rs']) > 0) {
			foreach ($rsEncuestas['rs'] as $item) {
				$tool = '<a id="tool' . $item['enc_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['enc_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a href="#" class="LE_linkEditarEncuesta" data-idencuesta="' . $item['enc_id'] . '"><i class="material-icons">note_add</i> <span>Editar</span></a></li>';

				if ($item['enc_estado'] == ENCUESTA_ESTADO_ID_NORMAL) {
					$estado = ENCUESTA_ESTADO_FORMAT_NORMAL;
					$tplEstado = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
				} elseif ($item['enc_estado'] == ENCUESTA_ESTADO_ID_RIESGO) {
					$estado = ENCUESTA_ESTADO_FORMAT_RIESGO;
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
				}

				// Preguntas
				if ($item['enc_pregunta_1'] >= 37.5) // 37.5 es el tope de temperatura
				{
					$tplPregunta1 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $item['enc_pregunta_1'] . '</p></div> ';
				} else {
					$tplPregunta1 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . $item['enc_pregunta_1'] . '</p></div> ';
				}

				// Preguntas
				if ($item['enc_pregunta_2'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta2 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta2 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_3'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta3 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta3 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_4'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta4 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta4 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_5'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta5 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta5 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_6'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta6 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta6 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_7'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta7 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta7 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_8'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta8 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta8 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_9'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta9 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta9 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_10'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta10 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta10 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_11'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta11 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta11 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_12'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta12 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta12 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				if ($item['enc_pregunta_13'] == ENCUESTA_RESPUESTA_ID_SI) {
					$tplPregunta13 = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_SI . '</p></div> ';
				} else {
					$tplPregunta13 = '<div class="mdl-status-box mdl-color-lightblue-box"><p class="mdl-text-status-box">' . ENCUESTA_RESPUESTA_FORMAT_NO . '</p></div> ';
				}

				$tool .= '</ul>';

				$listaEncuestas[] =	[
					'tool' 					=> $tool,
					'enc_id' 				=> $item['enc_id'],
					'tpl_estado' 			=> $tplEstado,
					'localidad'				=> $item['loc_nombre'],
					'enc_prs_doi_numero'	=> $item['enc_prs_doi_numero'],
					'colaborador' 			=> $item['colaborador'],
					'tpl_pregunta_1'		=> $tplPregunta1,
					'tpl_pregunta_2'		=> $tplPregunta2,
					'tpl_pregunta_3'		=> $tplPregunta3,
					'tpl_pregunta_4'		=> $tplPregunta4,
					'tpl_pregunta_5'		=> $tplPregunta5,
					'tpl_pregunta_6'		=> $tplPregunta6,
					'tpl_pregunta_7'		=> $tplPregunta7,
					'tpl_pregunta_8'		=> $tplPregunta8,
					'tpl_pregunta_9'		=> $tplPregunta9,
					'tpl_pregunta_10'		=> $tplPregunta10,
					'tpl_pregunta_11'		=> $tplPregunta11,
					'tpl_pregunta_12'		=> $tplPregunta12,
					'tpl_pregunta_13'		=> $tplPregunta13,
					'f_registro'			=> $item['enc_fecha_registro'],
					'h_registro' 			=> $item['enc_hora_registro'],
					'enc_estado'			=> $item['enc_estado']
				];
			}
		}

		$response = array('data' => $listaEncuestas, 'count' => $rsEncuestas['total']);

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function editarEncuesta()
	{
		header('Content-Type: application/json');

		if ($_POST['LE_iptIdEncuestaEdit'] == '') {
			$error['LE_iptIdEncuestaEdit'] = 'Item no definido';
		}

		if ($_POST['LE_iptPregunta1Edit'] == '') {
			$error['LE_iptPregunta1Edit'] = 'Ingrese la temperatura';
		} else {
			if (!is_numeric($_POST['LE_iptPregunta1Edit']) || (float)$_POST['LE_iptPregunta1Edit'] < 0) {
				$error['error_valor_ingresado'] = 'Ingrese un valor numerico.';
			}
		}

		if (count($error) > 0) {
			$response = ['status' => 1, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblEncuesta = new Encuestas_Ds_Encuesta();

		$datosEditEncuesta = ['enc_pregunta_1' => $_POST['LE_iptPregunta1Edit']];

		$tblEncuesta->update($datosEditEncuesta, ['conditions' => 'enc_id = ?', 'bind' => [$_POST['LE_iptIdEncuestaEdit']]]);

		$response = ['status' => 2];
		echo json_encode($response);
		exit();
	}

	public function jsonEstados()
	{
		header('Content-Type: application/json');

		$jsonEstado[] = ['id' => '0', 'name' => 'NORMAL'];
		$jsonEstado[] = ['id' => '1', 'name' => 'RIESGO'];

		echo json_encode($jsonEstado);
	}

	public function descargarExcelEncuestas()
	{
		$params = $_SESSION['mod_encuestas']['listado_encuestas']['filters'];

		if ($params != '') {
			$params = json_decode($params);
		}

		$tblEncuesta = new Encuestas_Ds_Encuesta();

		// Obtengo el tipo de usuario
		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_ENCUESTAS);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_ENCUESTAS);
		}

		if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) { // SI ES USUARIO ADMINISTRADOR
			$rsEncuestas = $tblEncuesta->getListadoEncuestaAdministrador($params);
		} else {
			if ($tipoUsuario == ID_USUARIO_OPERADOR) {
				$rsEncuestas = $tblEncuesta->getListadoEncuestaOperador($params);
			} elseif ($tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
				$rsEncuestas = $tblEncuesta->getListadoEncuestaAdministrador($params);
			}
		}

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de encuestas.';
		$xlsCategory = 'Listado de encuestas.';

		// Crear nuevo objeto de PHPExcel
		$objPHPExcel = new PHPExcel();

		// Establecer propiedades del documento
		$objPHPExcel->getProperties()->setCreator($xlsCreador)
			->setLastModifiedBy($xlsCreador)
			->setTitle($xlsTitle)
			->setSubject($xlsTitle)
			->setDescription($xlsTitle)
			->setKeywords($xlsCategory)
			->setCategory($xlsCategory);

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(9);

		// Agregar título de columnas
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('A1', 'Estado')
			->setCellValue('B1', 'N. Documento')
			->setCellValue('C1', 'Colaborador')
			->setCellValue('D1', 'Localidad')
			->setCellValue('E1', 'preg.1')
			->setCellValue('F1', 'preg.2')
			->setCellValue('G1', 'preg.3')
			->setCellValue('H1', 'preg.4')
			->setCellValue('I1', 'preg.5')
			->setCellValue('J1', 'preg.6')
			->setCellValue('K1', 'preg.7')
			->setCellValue('L1', 'preg.8')
			->setCellValue('M1', 'preg.9')
			->setCellValue('N1', 'preg.10')
			->setCellValue('O1', 'preg.11')
			->setCellValue('P1', 'preg.12')
			->setCellValue('Q1', 'preg.13')
			->setCellValue('R1', 'Fecha Registro')
			->setCellValue('S1', 'Hora Registro');

		$objPHPExcel->getActiveSheet()->getStyle('A1:S1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:S1')->getFont()->setName('Arial')->setSize(11);
		$objPHPExcel->getActiveSheet()->getStyle('A1:S1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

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
		$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('R')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('S')->setAutoSize(true);

		if (count($rsEncuestas['rs']) > 0) {
			$rowsIni = 2;

			foreach ($rsEncuestas['rs'] as $item) {
				// **ESTADOS DEL REGISTRO**
				if ($item['enc_estado'] == ENCUESTA_ESTADO_ID_NORMAL) {
					$estado = ENCUESTA_ESTADO_FORMAT_NORMAL;
				} elseif ($item['enc_estado'] == ENCUESTA_ESTADO_ID_RIESGO) {
					$estado = ENCUESTA_ESTADO_FORMAT_NORMAL;
				}

				// **FORMATEANDO RESPUESTAS**
				if ($item['enc_pregunta_2'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta2 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta2 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_3'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta3 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta3 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_4'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta4 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta4 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_5'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta5 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta5 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_6'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta6 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta6 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_7'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta7 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta7 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_8'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta8 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta8 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_9'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta9 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta9 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_10'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta10 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta10 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_11'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta11 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta11 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_12'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta12 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta12 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				if ($item['enc_pregunta_13'] == ENCUESTA_RESPUESTA_ID_SI) {
					$pregunta13 = ENCUESTA_RESPUESTA_FORMAT_SI;
				} else {
					$pregunta13 = ENCUESTA_RESPUESTA_FORMAT_NO;
				}

				// **FORMATEANDO LA FECHA Y HORA DE REGISTRO**
				if ($item['enc_fecha_registro'] != '' && $item['enc_hora_registro'] != '') {
					$fechaRegistro = new DateTime($item['enc_fecha_registro'] . ' ' . $item['enc_hora_registro']);
					$fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
					$horaRegistroFormat = $fechaRegistro->format('g:i:s a');
				} else {
					$fechaRegistroFormat = '';
					$horaRegistroFormat = '';
				}

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('A' . $rowsIni, $estado, PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B' . $rowsIni, $item['enc_prs_doi_numero'])
					->setCellValue('C' . $rowsIni, ucwords(mb_strtolower($item['colaborador'])))
					->setCellValue('D' . $rowsIni, $item['loc_nombre'])
					->setCellValue('E' . $rowsIni, $item['enc_pregunta_1'])
					->setCellValue('F' . $rowsIni, $pregunta2)
					->setCellValue('G' . $rowsIni, $pregunta3)
					->setCellValue('H' . $rowsIni, $pregunta4)
					->setCellValue('I' . $rowsIni, $pregunta5)
					->setCellValue('J' . $rowsIni, $pregunta6)
					->setCellValue('K' . $rowsIni, $pregunta7)
					->setCellValue('L' . $rowsIni, $pregunta8)
					->setCellValue('M' . $rowsIni, $pregunta9)
					->setCellValue('N' . $rowsIni, $pregunta10)
					->setCellValue('O' . $rowsIni, $pregunta11)
					->setCellValue('P' . $rowsIni, $pregunta12)
					->setCellValue('Q' . $rowsIni, $pregunta13)
					->setCellValue('R' . $rowsIni, $fechaRegistroFormat)
					->setCellValue('S' . $rowsIni, $horaRegistroFormat);

				$objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':S' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

				$rowsIni++;
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-encuestas' . $fechaGeneracion->format('U');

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
}
