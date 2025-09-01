<?php

class Pedidos_Fe_Svc_ProcesosDevolucionPedido
{

	public function registroDevolucionPedido()
	{
		(new Pedidos_Fe_Wgt_RegistroDevolucionPedido())->render();
	}
	
	public function listadoPedidoDevolucion(){
		
		$callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            //$_SESSION['mod_tareas']['listado_tareas']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }
        
		$tblPedidoDevolucion = new Pedidos_Ds_PedidoDevolucion();
		$tblPedidoDevolucionArchivo = new Pedidos_Ds_PedidoDevolucionArchivo();
		
		$rsPedidoDevolucion = $tblPedidoDevolucion->getPedidoDevoluciones($params);
		
		foreach($rsPedidoDevolucion['rs'] as $pedidoDevolucion){
			
			$rsPedidoDevolucionArchivos = $tblPedidoDevolucionArchivo->getAll(['pddea_pdde_id' => $pedidoDevolucion['pdde_id']]);
			
			if($rsPedidoDevolucionArchivos){
				
				$archivos = '<a id="toold' . $pedidoDevolucion['pdde_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
				            	<i class="material-icons">cloud_download</i>
				        		</a>
				          <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toold' . $pedidoDevolucion['pdde_id'] . '">';
				 
				 foreach($rsPedidoDevolucionArchivos as $archivo){
				 	
				 	
				 	$archivos .= '<li class="mdl-menu__item">
				 					<span class="k-file-extension-wrapper">
				 						<span class="k-file-extension">'.$archivo['pddea_extencion'].'</span>
				 						<span class="k-file-state"></span>
				 					</span>
				 					<span class="k-file-name-size-wrapper">
				 						<span class="k-file-name" title="'.$archivo['pddea_nombre'].'.'.$archivo['pddea_extencion'].'"><b>'.$archivo['pddea_nombre'].'.'.$archivo['pddea_extencion'].'</b></span>
				 					</span>
				 					<strong class="k-upload-status">
				 						<button class="mdl-button mdl-js-button  mdl-button--black" id="VI_btnDescargarAdjunto"  onclick="descargarAdjuntoItem('.$archivo['pddea_id'].');">
				 						<b><i class="material-icons">file_download</i>Descargar</b></button>
				 					</strong>
				 				</li>';
				 }
				         
				          	
				            
				$archivos .= '</ul>';
				          
			}else{
				
				$archivos = '';
			}
			
			
			$listaDevoluciones[] = [
				'id_de'			=> $pedidoDevolucion['pdde_id'],
				'id_pe'			=> $pedidoDevolucion['ped_id'],
				'periodo'		=> $pedidoDevolucion['ped_periodo'],
				'correlativo'	=> $pedidoDevolucion['ped_correlativo'],
				'codigo'		=> $pedidoDevolucion['ped_codigo'],
				'f_created_'	=> $pedidoDevolucion['pdde_fecha_created_'],
				'f_updated_'	=> $pedidoDevolucion['pdde_fecha_updated_'],
				'archivos'		=> $archivos
				];
		}
		
		$response = array('data' => $listaDevoluciones, 'count' => $rsPedidoDevolucion['total']);

        echo $callback . '(' . json_encode($response) . ')';
	}
	
	
	public function listadoPedidoDevolucionDetalle(){
		
		$callback = $_GET['callback'];
		
		$tblPedidoDevolucionDetalle = new Pedidos_Ds_PedidoDevolucionDetalle();
		
		$rsPedidoDevolucionDetalle = $tblPedidoDevolucionDetalle->getPedidoDevolucionDetalles($_POST['idDevolucion']);
		
		foreach($rsPedidoDevolucionDetalle['rs'] as $item){

			
		$listaDatosDetalle[] = [
			'codigo' => $item['art_codigo'],
			'nombre' => $item['art_nombre'],
			'atendido' => $item['pdd_cantidad_atendido'],
			'devolucion' => $item['pdded_cantidad_devolucion'],
			'fecha_devolucion' => $item['pdded_fecha_created_'],
			'colaborador' => $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' .  $item['prs_apellido_materno']
			
			];	
			
		}
		
		

		$response = array('data' => $listaDatosDetalle);

		echo $callback . '(' . json_encode($response) . ')';
	}
	
	public function obtenerDatos(){
		
		header('Content-Type: application/json');
		
		
			$codigoPedido = $_POST['codigo'];
			$idEmpresaDestino = $_POST['idEmpresaDestino'];
			$idEmpresaOrganizacionDestino = $_POST['idEmpresaOrganizacionDestino'];

			if($codigoPedido != '')
			{
				if(strlen($codigoPedido) == 13)
				{
					$codigoBusqueda = $codigoPedido;
				}
				else
				{
					$arrayCodigo = explode('-', $codigoPedido);

					if(count($arrayCodigo) == 2)
					{
						$codigoBusqueda = $arrayCodigo[0] . '-' . str_pad($arrayCodigo[1], 8, '0', STR_PAD_LEFT);
					}
					else
					{
						$tblPeriodo = new Main_Ds_Periodo();

						$rsPeriodoActual = $tblPeriodo->getPeriodoActual();

						if($rsPeriodoActual !== FALSE)
						{
							$codigoBusqueda = $rsPeriodoActual['prd_periodo'].'-'.str_pad($arrayCodigo[0], 8, '0', STR_PAD_LEFT); //ojo con el 2016
						}
						else
						{
							$codigoBusqueda = '2016-' . str_pad($arrayCodigo[0], 8, '0', STR_PAD_LEFT); //ojo con el 2016
						}

					}
				}

				if($codigoBusqueda != '')
				{
					$tblPedido = new Pedidos_Ds_Pedido();

					$rsPedido = $tblPedido->getPedidoPorCodigoAtencion($codigoBusqueda, $idEmpresaDestino, $idEmpresaOrganizacionDestino);
					
					
					
						if($rsPedido != ''){
							
							if($rsPedido['ped_estado'] != '0' && $rsPedido['ped_estado'] != '1'){
							
								$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
								$rsPedidoDetalle = $tblPedidoDetalle->getPedidoProductos($rsPedido['ped_id']);
							
								echo json_encode(['status' => 2, 'pedido' => $rsPedido, 'pedidoDetalle' => $rsPedidoDetalle]);	
								
							} else {
								
								echo json_encode(['status' => 1, 'error' => 'El pedido, no tiene el estado necesario para aceptar devoluciones.']);
							}
							
						}else{
							
							echo json_encode(['status' => 1, 'error' => '!No se encontro el codigo ingresado!']);
							
						}
				}
			}
	}
	
	
	public function registroDevolucion(){
		
		header('Content-Type: application/json');
		
		if($_POST['id_pedido'] == ''){
			
			$error['pedido'] = 'Ingresar codigo del pedido';
		}
		
		$a = 0;
		
		foreach($_POST['pedidoDetalle'] as $det_id => $item){
			
			foreach($item as $key => $val){
				
				if($val != ''){
					
					if($key < $val){
						
						$error[$det_id] = 'Supera cantidad disponible a devolución. Cantidad disponible: '.$key;
					}else{
						$ok[$det_id] = '';
					}
					
					$a++;
				}
			}
		}
		
		if($a == 0){
			$error['vacio'] = 'Datos vacios';
		}
		
		if(count($error) > 0){
			
			echo json_encode(['status' => 1, 'error' => $error, 'ok' => $ok]);
			exit();
			
		}
		
		$tblPedidoDevolucion = new Pedidos_Ds_PedidoDevolucion();
		$tblPedidoDevolucionDetalle = new Pedidos_Ds_PedidoDevolucionDetalle();
		$tblpedidoDevolucionArchivo = new Pedidos_Ds_PedidoDevolucionArchivo();
		
		$devolucion = [
			'pdde_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
			'pdde_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
			'pdde_ped_id' => $_POST['id_pedido']
			];
			
			$idPedidoDevolucion = $tblPedidoDevolucion->insert($devolucion);
			
		
		
		if($idPedidoDevolucion){
			
			foreach($_POST['pedidoDetalle'] as $det_id => $item){
			
				foreach($item as $key => $val){
				
					if($val != ''){
						
						$devolucionDetalle = [
							'pdded_usu_id'	=> $_SESSION[FE_USER_SESSION]['usu_id'],
							'pdded_prs_id'	=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
							'pdded_pdde_id' => $idPedidoDevolucion,
							'pdded_pdd_id'	=> $det_id,
							'pdded_cantidad_devolucion'	=> $val
							];
							
						$idPedidoDevolucionDetalle = $tblPedidoDevolucionDetalle->insert($devolucionDetalle);
						
						if($idPedidoDevolucionDetalle){
							
							$tblPedidoDetalle = new Pedidos_Ds_PedidoDetalle();
						
							$rsPedidoDetalle = $tblPedidoDetalle->getRow(['pdd_id' => $det_id]);
						
							$tblPedidoDetalle->update(['pdd_cantidad_devolucion' => $rsPedidoDetalle['pdd_cantidad_devolucion']+$val ],['conditions' => 'pdd_id = ?', 'bind' => $det_id]);
						}
						
					}
				}
			}
			
			if ($_POST['NI_fileArchivoNombreUpload'] != '' && $_POST['NI_fileArchivoExtUpload'] != '' && $_POST['NI_fileArchivoTmp'] != '') {
				
				$fileArchivoNombreUpload = explode(',',$_POST['NI_fileArchivoNombreUpload']);
				$fileArchivoExtUpload = explode(',',$_POST['NI_fileArchivoExtUpload']);
				$fileArchivoTmp = explode(',',$_POST['NI_fileArchivoTmp']);
				
				foreach($fileArchivoTmp as $key => $item){
					
					$devolucionArchivo = [
	                    'pddea_pdde_id'           => $idPedidoDevolucion,
	                    'pddea_nombre'            => $fileArchivoNombreUpload[$key],
	                    'pddea_extencion'         => $fileArchivoExtUpload[$key],
	                    'pddea_fecha_registro'    => (new DateTime())->format("Y-m-d"),
	                    'pddea_hora_registro'     => (new DateTime())->format("H:i:s")
	                ];
	                
	                $idPedidoDevolucionArchivo = $tblpedidoDevolucionArchivo->insert($devolucionArchivo);
	                
	                if ($idPedidoDevolucionArchivo) {
	                    @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $fileArchivoTmp[$key], DATA_DIR . DS . 'file' . DS . 'pedido_devolucion_archivo_adjunto' . DS . 'pddea_' . $idPedidoDevolucionArchivo . '.' . $fileArchivoExtUpload[$key]);
	                }
					
				}
				
			}
			
			echo json_encode(['status' => 2]);
			exit();
			
		}
		
	}
	
	
	
	 public function cargarAdjuntoItem()
    {
        header('Content-Type: application/json');
        

        $strRandom = strtolower(bmgRandomString('6'));

        $file = [];

        $archivo = new Upload($_FILES['NI_fileAdjunto']);

        if ($archivo->uploaded) {
            $archivo->file_new_name_body = $strRandom;
            $archivo->file_new_name_ext = $archivo->file_src_name_ext;
            $archivo->process(DATA_DIR . DS . 'file' . DS . 'tmp');

            if ($archivo->processed) {
                $file = [
                    'nombre' => $archivo->file_src_name_body,
                    'extencion' => $archivo->file_src_name_ext,
                    'file' => $strRandom . '.' . $archivo->file_src_name_ext
                ];

                $archivo->Clean();
            }
        }

        echo json_encode($file);
    }
    
     public function descargarAdjuntoItem()
	{
		
			if($_POST['idAdjunto'] != '')
			{
				$tblPedidoDevolucionArchivo = new Pedidos_Ds_PedidoDevolucionArchivo();

				$rsPedidoDevolucionArchivo = $tblPedidoDevolucionArchivo->getRow(['pddea_id' => $_POST['idAdjunto']]);

				if($rsPedidoDevolucionArchivo !== FALSE)
				{
					if(file_exists(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']))
					{
					header('Content-Description: File Transfer');
				    header('Content-Type: application/octet-stream');
				    header('Content-Disposition: attachment; filename="'. 'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'_'.$rsPedidoDevolucionArchivo['pddea_nombre'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion'].'"');
				    header('Content-Transfer-Encoding: binary');
				    header('Cache-Control: must-revalidate');
				    header('Content-Length: '.filesize(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']));
						
						try
						{
							$page = file_get_contents(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']);
							echo $page;
							header('Set-Cookie: fileDownload=true; path=/');
						}
						catch(Exception $e)
						{
							header('Set-Cookie: fileDownload=false; path=/');	
						}
					  exit();
					}
				}
			}
		}
		
	  public function descargarAdjuntoItemExcel()
	{
			if (!bmgLogged(FE_USER_SESSION)) {
			bmgRedirect('/main/login');
		}

			if($_GET['idAdjunto'] != '')
			{
				$tblPedidoDevolucionArchivo = new Pedidos_Ds_PedidoDevolucionArchivo();

				$rsPedidoDevolucionArchivo = $tblPedidoDevolucionArchivo->getRow(['pddea_id' => $_GET['idAdjunto']]);

				if($rsPedidoDevolucionArchivo !== FALSE)
				{
					if(file_exists(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']))
					{
					header('Content-Description: File Transfer');
				    header('Content-Type: application/octet-stream');
				    header('Content-Disposition: attachment; filename="'. 'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'_'.$rsPedidoDevolucionArchivo['pddea_nombre'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion'].'"');
				    header('Content-Transfer-Encoding: binary');
				    header('Cache-Control: must-revalidate');
				    header('Content-Length: '.filesize(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']));
						
						try
						{
							$page = file_get_contents(DATA_DIR.DS.'file'.DS.'pedido_devolucion_archivo_adjunto'.DS.'pddea_'.$rsPedidoDevolucionArchivo['pddea_id'].'.'.$rsPedidoDevolucionArchivo['pddea_extencion']);
							echo $page;
							header('Set-Cookie: fileDownload=true; path=/');
						}
						catch(Exception $e)
						{
							header('Set-Cookie: fileDownload=false; path=/');	
						}
					  exit();
					}
				}
			}
		}
		
	
	public function descargarExcelDevoluciones()
	{
		
		$params = json_decode($_GET['params']);

		$tblPedidoDevolucion = new Pedidos_Ds_PedidoDevolucion();
		$tblPedidoDevolucionDetalle = new Pedidos_Ds_PedidoDevolucionDetalle();
		$tblPedidoDevolucionArchivo = new Pedidos_Ds_PedidoDevolucionArchivo();
		
		$rsPedidoDevolucion = $tblPedidoDevolucion->getPedidoDevoluciones($params);

		$xlsCreador = $_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'] . ' ' . $_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'];
		$xlsTitle = 'Listado de devoluciones según los filtros realizados.';
		$xlsCategory = 'Listado de devoluciones.';
		
		setlocale(LC_ALL,"es_ES");
        
        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
		
		$letras = [
			0 => 'H',
			1 => 'I',
			2 => 'J',
			3 => 'K',
			4 => 'L',
			5 => 'M',
			6 => 'N',
			7 => 'O',
			8 => 'P',
			9 => 'Q',
			10 => 'R',
			11 => 'S',
			12 => 'T',
			13 => 'U',
			14 => 'V',
			15 => 'W',
			16 => 'X',
			17 => 'Y',
			18 => 'Z'
			];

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

		$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

		// Add titutlo
		$objPHPExcel->setActiveSheetIndex(0)
			->setCellValue('B2', 'ID')
			->setCellValue('C2', 'Periodo')
			->setCellValue('D2', 'Correlativo')
			->setCellValue('E2', 'Codigo')
			->setCellValue('F2', 'F. Registro')
			->setCellValue('G2', 'F. Actualizacion')
			->setCellValue('H2', 'Archivos');

		$objPHPExcel->getActiveSheet()->getStyle('B2:H2')->getFont()->setBold(true);

		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);


		if (count($rsPedidoDevolucion['rs']) > 0) {
	
			$rowsIni = 3;

			foreach ($rsPedidoDevolucion['rs'] as $item) {

				$objPHPExcel->setActiveSheetIndex(0)
					->setCellValueExplicit('B' . $rowsIni, $item['ped_id'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValueExplicit('C' . $rowsIni, $item['ped_periodo'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValueExplicit('D' . $rowsIni, $item['ped_correlativo'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValueExplicit('E' . $rowsIni, $item['ped_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValueExplicit('F' . $rowsIni, $meses[date("n", strtotime($item['pdde_fecha_created_']))-1].date(" j, Y, g:i a", strtotime($item['pdde_fecha_created_'])), PHPExcel_Cell_DataType::TYPE_STRING)
					->setCellValueExplicit('G' . $rowsIni, $meses[date("n", strtotime($item['pdde_fecha_updated_']))-1].date(" j, Y, g:i a", strtotime($item['pdde_fecha_updated_'])), PHPExcel_Cell_DataType::TYPE_STRING);
					
				$rsPedidoDevolucionArchivos = $tblPedidoDevolucionArchivo->getAll(['pddea_pdde_id' => $item['pdde_id']]);
				
				if($rsPedidoDevolucionArchivos){
					
					 foreach($rsPedidoDevolucionArchivos as $key => $archivo){
					 	
					 	$objPHPExcel->getActiveSheet()->getColumnDimension($letras[$key])->setAutoSize(true);
					 	
					 	$objPHPExcel->setActiveSheetIndex(0)
					 		->setCellValue($letras[$key] . $rowsIni, '=Hyperlink("https://sistemaerp.pacificfreezing.pe/pedidos/wsg/procesos-devolucion-pedido/descargar-adjunto-item-excel?idAdjunto='.$archivo['pddea_id'].'","'.$archivo['pddea_nombre'].'.'.$archivo['pddea_extencion'].'")');
					 }
					
				}else{
					
					$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
					$objPHPExcel->setActiveSheetIndex(0)
					 		->setCellValue('H' . $rowsIni, '---');
				}
				
				$rowsIni++;
				$casilla = $rowsIni;
				
		
				$rsPedidoDevolucionDetalle = $tblPedidoDevolucionDetalle->getPedidoDevolucionDetalles($item['pdde_id']);
		
					foreach($rsPedidoDevolucionDetalle['rs'] as $item){
						
					
							$objPHPExcel->setActiveSheetIndex(0)
								->setCellValueExplicit('C' . $casilla, $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' .  $item['prs_apellido_materno'], PHPExcel_Cell_DataType::TYPE_STRING);
						
						
							$rowsIni++;	
							
							$objPHPExcel->setActiveSheetIndex(0)
								->setCellValueExplicit('C' . $rowsIni, $item['art_codigo'], PHPExcel_Cell_DataType::TYPE_STRING)
								->setCellValueExplicit('D' . $rowsIni, $item['art_nombre'], PHPExcel_Cell_DataType::TYPE_STRING)
								->setCellValueExplicit('E' . $rowsIni, $item['pdd_cantidad_atendido'], PHPExcel_Cell_DataType::TYPE_STRING)
								->setCellValueExplicit('F' . $rowsIni, $item['pdded_cantidad_devolucion'], PHPExcel_Cell_DataType::TYPE_STRING)
								->setCellValueExplicit('G' . $rowsIni, $meses[date("n", strtotime($item['pdded_fecha_created_']))-1].date(" j, Y, g:i a", strtotime($item['pdded_fecha_created_'])), PHPExcel_Cell_DataType::TYPE_STRING);
								
					}
					
				$rowsIni++;	
				
			}
		}

		//nombre xlsx
		$fechaGeneracion = new DateTime();

		$nombreXlsx = 'listado-de-devoluciones-' . $fechaGeneracion->format('U');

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
		exit;
	}
}
