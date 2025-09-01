<?php
class Helpdesk_Fe_Svc_ProcesosListadoIncidencia
{
	public function listadoIncidencia()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_helpdesk']['listado_incidencia']['filters'] = $_POST['params'];

			$params = json_decode($_POST['params']);
			//var_dump($params);
		}

		$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

		$rsHelpdeskIncidencia = $tblHelpdeskIncidencia->getListadoIncidenciaAdministrador($params);

		$listadoIncidencia = [];

		if (count($rsHelpdeskIncidencia['rs']) > 0) {

			//$estados = [1 => 'Enviado', 2 => 'Revisado', 3 => 'Programado', 4 => 'En atención', 5 => 'Solucionado', 5 => 'Cerrado'];

			foreach ($rsHelpdeskIncidencia['rs'] as $item) {
				$tool = '<a class="mdl-button mdl-js-button mdl-button--icon LI_lnkVerIncidencia" data-idincidencia="' . $item['hin_id'] . '" href="#helpdesk/ver-incidencia/' . $item['hin_id'] . '"><i class="material-icons">assignment</i></a>';

				/*$tool = '<a id="tool'.$item['hin_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['hin_id'].'">';

          $tool.= '<li class="mdl-menu__item"><a class="LI_lnkVerIncidencia" data-idincidencia="'.$item['hin_id'].'" href="#helpdesk/ver-incidencia/'.$item['hin_id'].'"><i class="material-icons">assignment</i> <span>Ver incidencia</span></a></li>';

          $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LI_lnkEditarIncidencia" href="#" data-idincidencia="'.$item['hin_id'].'"><i class="material-icons">edit</i> <span>Editar</span></a></li>';

          $tool.= '<li class="mdl-menu__item"><a class="LI_lnkEliminarIncidencia" data-idincidencia="'.$item['hin_id'].'" href="/main/wsg/procesos-listado-helpdesk/eliminar-incidencia"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

          $tool.= '</ul>';*/

				if ($item['hes_id'] == 1) //enviado
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ';
				} elseif ($item['hes_id'] == 2) //Revisado
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverd-_ext"></i> ';
				} elseif ($item['hes_id'] == 3) //Programado
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lblue-_ext"></i> ';
				} elseif ($item['hes_id'] == 4) //En atención
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-turquoisel-_ext"></i> ';
				} elseif ($item['hes_id'] == 5) //Solucionado
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-green-_ext"></i> ';
				} elseif ($item['hes_id'] == 6) //Cerrado
				{
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-loreangel-_ext"></i> ';
				}


				$colaborador = $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' . $item['prs_apellido_materno'];

				$listadoIncidencia[] = [
					'tool' => $tool,
					'incidencia_id' => $item['hin_id'],
					'categoria' => $item['hca_nombre'],
					'tipo' => $item['hta_nombre'],
					'colaborador' => ucwords(mb_strtolower(trim($colaborador))),
					'localidad' => $item['loc_nombre'],
					'ip' => $item['hin_ip'],
					'descripcion' => bmgRecortar($item['hin_descripcion'], 80),
					'f_registro' => $item['hin_fecha_registro'],
					'hora_registro' => $item['hin_hora_registro'],
					'estado_format' => $item['hes_nombre'],
					'estado' => $item['hin_estado'],
					'tpl_estado' => $tplEstado . ' ' . $item['hes_nombre']
				];
			}
		}

		$response = ['data' => $listadoIncidencia, 'count' => $rsHelpdeskIncidencia['total']];

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function descargarExcelIncidencias()
	{
		$params = $_SESSION['mod_helpdesk']['listado_incidencia']['filters'];

		if ($params != '') {
			$params = json_decode($params);
		}

		$tblIncidencia = new Helpdesk_Ds_Incidencia();
		$tblUsuario = new Usuarios_Ds_Usuario();
		$tblPersonaPersona = new Personas_Ds_PersonaPersona();
		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();

		$rsIncidencias = $tblIncidencia->getListadoIncidenciaAdministrador($params, true);

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de incidencias.';
		$xlsCategory = 'Listado de incidencias.';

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
			->setCellValue('A1', 'Id')
			->setCellValue('B1', 'Categoria')
			->setCellValue('C1', 'Tipo')
			->setCellValue('D1', 'Colaborador')
			->setCellValue('E1', 'Asignado')
			->setCellValue('F1', 'Localidad')
			->setCellValue('G1', 'IP')
			->setCellValue('H1', 'Descripcion')
			->setCellValue('I1', 'Fecha Registro')
			->setCellValue('J1', 'Hora Registro')
			->setCellValue('K1', 'Estado');

		$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setName('Arial')->setSize(11);
		$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->applyFromArray(['fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'CACFD2']]]);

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

		if (count($rsIncidencias['rs']) > 0) {
			$tblColaborador = new Personas_Ds_Persona();

			$rowsIni = 2;

			foreach ($rsIncidencias['rs'] as $item) {
				$estado = '';

				if ($item['hin_estado'] == 1) {
					$estado = 'Enviado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-dsilverl-_ext"></i> ' . $estado;
				} elseif ($item['hin_estado'] == 2) {
					$estado = 'Revisado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-blue-_ext"></i> ' . $estado;
				} elseif ($item['hin_estado'] == 3) {
					$estado = 'Programado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lturquoise-_ext"></i> ' . $estado;
				} elseif ($item['hin_estado'] == 4) {
					$estado = 'En atención';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greenl-_ext"></i> ' . $estado;
				} elseif ($item['hin_estado'] == 5) {
					$estado = 'Solucionado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;
				} elseif ($item['hin_estado'] == 6) {
					$estado = 'Cerrado';
					$tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lviolet-_ext"></i> ' . $estado;
				}

				if ($item['hin_fecha_registro'] != '' && $item['hin_hora_registro'] != '') {
					$fechaRegistro = new DateTime($item['hin_fecha_registro'] . ' ' . $item['hin_hora_registro']);

					$fechaRegistroFormat = $fechaRegistro->format('d/m/Y');
					$horaRegistroFormat = $fechaRegistro->format('g:i:s a');
				} else {
					$fechaRegistroFormat = '';
					$horaRegistroFormat = '';
				}

				$colaborador = $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' . $item['prs_apellido_materno'];

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('A' . $rowsIni, $item['hin_id'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValue('B' . $rowsIni, $item['hca_nombre'])
					->setCellValue('C' . $rowsIni, $item['hta_nombre'])
					->setCellValue('D' . $rowsIni, ucwords(mb_strtolower(trim($colaborador))))
					->setCellValue('E' . $rowsIni, ucwords(mb_strtolower(trim($item['persona_asignada']))))
					->setCellValue('F' . $rowsIni, $item['loc_nombre'])
					->setCellValue('G' . $rowsIni, $item['hin_ip'])
					->setCellValue('H' . $rowsIni, $item['hin_descripcion'])
					->setCellValue('I' . $rowsIni, $item['hin_fecha_registro'])
					->setCellValue('J' . $rowsIni, $item['hin_hora_registro'])
					->setCellValue('K' . $rowsIni, $estado);

				$objPHPExcel->getActiveSheet()->getStyle('A' . $rowsIni . ':K' . $rowsIni)->getFont()->setName('Arial')->setSize(11);

				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);

				$rowsIni++;
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-incidencias-' . $fechaGeneracion->format('U');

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

	public function jsonListadoCategoria()
	{
		header('Content-Type: application/json');

		$tblCategoria = new Helpdesk_Ds_Categoria();

		$rsCategorias = $tblCategoria->getAll(['hca_nivel' => 1, 'hca_eliminado' => 0]);

		if (count($rsCategorias) > 0) {
			foreach ($rsCategorias as $item) {
				$jsnCategorias[] = ['id' => $item['hca_id'], 'name' => $item['hca_nombre']];
			}
		}

		echo json_encode($jsnCategorias);
	}

	public function jsonListadoLocalidad()
	{
		header('Content-Type: application/json');

		$tblLocalidad = new Main_Ds_Localidad();

		$rsLocalidades = $tblLocalidad->getAll(['loc_estado' => 1]);

		if (count($rsLocalidades) > 0) {
			foreach ($rsLocalidades as $item) {
				$jsnLocalidades[] = ['id' => $item['loc_id'], 'name' => $item['loc_nombre']];
			}
		}

		echo json_encode($jsnLocalidades);
	}

	public function jsonListadoTipo()
	{
		header('Content-Type: application/json');

		$tblTipo = new Helpdesk_Ds_TipoAtencion();

		$rsTipos = $tblTipo->getAll(['hta_estado' => 1]);

		if (count($rsTipos) > 0) {
			foreach ($rsTipos as $item) {
				$jsnTipos[] = ['id' => $item['hta_id'], 'name' => $item['hta_nombre']];
			}
		}

		echo json_encode($jsnTipos);
	}

	public function jsonListadoEstado()
	{
		header('Content-Type: application/json');

		$tblEstado = new Helpdesk_Ds_Estado();

		$rsEstados = $tblEstado->getAll(['hes_estado' => 1]);

		if (count($rsEstados) > 0) {
			foreach ($rsEstados as $item) {
				$jsnEstados[] = ['id' => $item['hes_id'], 'name' => $item['hes_nombre']];
			}
		}

		echo json_encode($jsnEstados);
	}
}
