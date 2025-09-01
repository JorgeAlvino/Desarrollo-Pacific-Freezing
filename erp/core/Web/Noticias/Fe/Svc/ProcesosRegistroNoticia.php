<?php

class Noticias_Fe_Svc_ProcesosRegistroNoticia
{
	public function contenidoRegistroItem()
	{
		echo (new Noticias_Fe_Wgt_ContenidoRegistroItem())->render();
	}

	public function listaNoticiaDetalle()
	{
		$listaNoticiaDetalle = $_SESSION['_prepareNoticia']['listaNoticiaDetalle'];

		$contadorRegistros = 0;

		foreach ($listaNoticiaDetalle as $key => $item) {
			$tool = '<a id="tool' . $contadorRegistros . '" class="mdl-button mdl-js-button mdl-button--icon">
						<i class="material-icons">more_vert</i>
					</a>
					<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $contadorRegistros . '">';

			//$tool.= '<li class="mdl-menu__item"><a class="RN_linkEditarItem" data-iditem="'.$key.'" href="#"><i class="material-icons">mode_edit</i> <span>Editar item</span></a></li>';
			$tool .= '<li class="mdl-menu__item"><a class="RN_linkQuitarItem" data-iditem="' . $key . '" href="/noticias/wsg/procesos-registro-noticia/quitar-item"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
			$tool .= '</ul>';

			$listaNoticiaDetalle[$key]['id'] = $contadorRegistros;
			$listaNoticiaDetalle[$key]['tool'] = $tool;

			$contadorRegistros++;
		}

		$response = array('data' => $listaNoticiaDetalle);

		echo $_GET['callback'] . '(' . json_encode($response) . ')';
	}

	public function registrarItem()
	{
		header('Content-Type: application/json');

		if ($_POST['LN_iptTituloNoticia'] == '') {
			$error['LN_iptTituloNoticia'] = 'Ingrese un titulo.';
		}

		if ($_POST['LN_iptDescripcionNoticia'] == '') {
			$error['LN_iptDescripcionNoticia'] = 'Ingrese una descripcion.';
		}

		if (count($error) > 0) {
			echo json_encode(['status' => STATUS_FAIL, 'error' => $error]);
			exit();
		}

		if ($_POST['RN_iptIdNoticia'] == 0) {
			$listaNoticiaDetalle = $_SESSION['_prepareNoticia']['listaNoticiaDetalle'];

			if ($_POST['RN_iptTipoNoticia'] == 1) {
				$noticiaTipoNombre = 'Normal';
			} else {
				$noticiaTipoNombre = 'Importante';
			}

			$listaNoticiaDetalle[] = [
				'noticia_tipo'			=> $_POST['RN_iptTipoNoticia'],
				'noticia_tipo_nombre'	=> $noticiaTipoNombre,
				'noticia_titulo'		=> $_POST['LN_iptTituloNoticia'],
				'noticia_descripcion'	=> $_POST['LN_iptDescripcionNoticia']
			];

			$_SESSION['_prepareNoticia']['listaNoticiaDetalle'] = $listaNoticiaDetalle;
		} else {
			$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

			$fechaRegistro = new DateTime();

			$data = [
				'nod_not_id'			=> $_POST['RN_iptIdNoticia'],
				'nod_tipo'				=> $_POST['RN_iptTipoNoticia'],
				'nod_titulo'			=> $_POST['LN_iptTituloNoticia'],
				'nod_descripcion'		=> $_POST['LN_iptDescripcionNoticia'],
				'nod_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
				'nod_hora_registro'		=> $fechaRegistro->format('H:i:s'),
				'nod_estado'			=> ID_NOTICIA_DETALLE_ESTADO_REGISTRADO,
				'nod_eliminado'			=> 0,
			];

			$idNoticiaDetalle = $tblNoticiaDetalle->insert($data);
			
			if ($idNoticiaDetalle) {
	            if ($_POST['NI_fileArchivoNombreUpload'] != '' && $_POST['NI_fileArchivoExtUpload'] != '' && $_POST['NI_fileArchivoTmp'] != '') {
	                $dataNoticiaDetalleAdjunto = [
	                    'nda_nod_id'            => $idNoticiaDetalle,
	                    'nda_nombre'            => $_POST['NI_fileArchivoNombreUpload'],
	                    'nda_extencion'         => $_POST['NI_fileArchivoExtUpload'],
	                    'nda_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
	                    'nda_hora_registro'     => $fechaRegistro->format('H:i:s')
	                ];
	
	                $tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();
	
	                $idNoticiaDetalleAdjunto = $tblNoticiaDetalleAdjunto->insert($dataNoticiaDetalleAdjunto);
	
	                if ($idNoticiaDetalleAdjunto) {
	                    @rename(DATA_DIR . DS . 'file' . DS . 'tmp' . DS . $_POST['NI_fileArchivoTmp'], DATA_DIR . DS . 'file' . DS . 'noticia_detalle_adjunto' . DS . 'nda_' . $idNoticiaDetalleAdjunto . '.' . $_POST['NI_fileArchivoExtUpload']);
	                }
	            }
	
	        }
		}

		$response = ['status' => STATUS_OK];
		echo json_encode($response);
		exit();
	}

	public function quitarItem()
	{
		$idItem = $_POST['idItem'];

		$listaNoticiaDetalle = $_SESSION['_prepareNoticia']['listaNoticiaDetalle'];

		$listaNoticiaDetalleNew = [];

		foreach ($listaNoticiaDetalle as $key => $value) {
			if ($key != $idItem) {
				$listaNoticiaDetalleNew[] = $value;
			}
		}

		$_SESSION['_prepareNoticia']['listaNoticiaDetalle'] = $listaNoticiaDetalleNew;
	}

	public function guardarNoticia()
	{
		if ($_POST['RN_iptTituloCabecera'] == '') {
			$error['RN_iptTituloCabecera'] = 'Ingrese un titulo.';
		}

		if ($_POST['RN_iptDescripcionCabecera'] == '') {
			$error['RN_iptDescripcionCabecera'] = 'Ingrese una descripcion.';
		}

		if (count($_SESSION['_prepareNoticia']['listaNoticiaDetalle']) <= 0) {
			$error['listaNoticiaDetalle'] = 'Ingrese a menos un item para la noticia';
		}

		if (count($error) > 0) {
			$response = ['status' => STATUS_FAIL, 'error' => $error];
			echo json_encode($response);
			exit();
		}

		$tblNoticia = new Noticias_Ds_Noticia();
		$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
		$fechaRegistro = new DateTime();

		$dataNoticia =	[
			'not_titulo'			=> $_POST['RN_iptTituloCabecera'],
			'not_descripcion'		=> $_POST['RN_iptDescripcionCabecera'],
			'not_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
			'not_hora_registro'		=> $fechaRegistro->format('H:i:s'),
			'not_usu_id_creador' 	=> $_SESSION[FE_USER_SESSION]['usu_id'],
			'not_prs_id_creador' 	=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
		];

		$idNoticia = $tblNoticia->insert($dataNoticia);

		if ($idNoticia !== FALSE) {
			$listaNoticiaDetalle = $_SESSION['_prepareNoticia']['listaNoticiaDetalle'];

			foreach ($listaNoticiaDetalle as $item) {
				$dataNoticiaDetalle = [
					'nod_not_id' 			=> $idNoticia,
					'nod_tipo' 				=> $item['noticia_tipo'],
					'nod_titulo'			=> $item['noticia_titulo'],
					'nod_descripcion'		=> $item['noticia_descripcion'],
					'nod_fecha_registro'	=> $fechaRegistro->format('Y-m-d'),
					'nod_hora_registro' 	=> $fechaRegistro->format('H:i:s')
				];

				$idNoticiaDetalle = $tblNoticiaDetalle->insert($dataNoticiaDetalle);
			}

			unset($_SESSION['_prepareNoticia']);
			$response = ['status' => STATUS_OK];
			echo json_encode($response);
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
				$tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();

				$rsNoticiaDetalleAdjunto = $tblNoticiaDetalleAdjunto->getRow(['nda_id' => $_POST['idAdjunto']]);

				if($rsNoticiaDetalleAdjunto !== FALSE)
				{
					if(file_exists(DATA_DIR.DS.'file'.DS.'noticia_detalle_adjunto'.DS.'nda_'.$rsNoticiaDetalleAdjunto['nda_id'].'.'.$rsNoticiaDetalleAdjunto['nda_extencion']))
					{
					header('Content-Description: File Transfer');
				    header('Content-Type: application/octet-stream');
				    header('Content-Disposition: attachment; filename="'. 'nda_'.$rsNoticiaDetalleAdjunto['nda_id'].'_'.$rsNoticiaDetalleAdjunto['nda_nombre'].'.'.$rsNoticiaDetalleAdjunto['nda_extencion'].'"');
				    header('Content-Transfer-Encoding: binary');
				    header('Cache-Control: must-revalidate');
				    header('Content-Length: '.filesize(DATA_DIR.DS.'file'.DS.'noticia_detalle_adjunto'.DS.'nda_'.$rsNoticiaDetalleAdjunto['nda_id'].'.'.$rsNoticiaDetalleAdjunto['nda_extencion']));
						
						try
						{
							$page = file_get_contents(DATA_DIR.DS.'file'.DS.'noticia_detalle_adjunto'.DS.'nda_'.$rsNoticiaDetalleAdjunto['nda_id'].'.'.$rsNoticiaDetalleAdjunto['nda_extencion']);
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
		
	public function eliminarAdjuntoItem()
    {
        header('Content-Type: application/json');

        $status = 1;

        if ($_POST['idAdjunto'] != '') {
            //$arrFileInfo = explode(':', $_POST['fileNames']);

            $tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();

            $rsNoticiaDetalleAdjunto = $tblNoticiaDetalleAdjunto->getRow(['nda_id' => $_POST['idAdjunto']]);

            if ($rsNoticiaDetalleAdjunto !== FALSE) {
                $tblNoticiaDetalleAdjunto->update(['nda_eliminado' => 1], ['conditions' => 'nda_id = ?', 'bind' => $_POST['idAdjunto']]);

                $status = 2;
            }
            //var_dump($rsHelpdeskIncidenciaAdjunto);
        }

        echo json_encode(['status' => $status]);
    }
}
