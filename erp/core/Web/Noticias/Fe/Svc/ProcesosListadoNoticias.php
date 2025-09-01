<?php

class Noticias_Fe_Svc_ProcesosListadoNoticias
{
	public function listadoNoticias()
	{
		$callback = $_GET['callback'];

		if ($_POST['params'] != '') {
			$_SESSION['mod_noticias']['listado_noticias']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblNoticia = new Noticias_Ds_Noticia();
		$rsNoticias = $tblNoticia->getListadoNoticias($params);

		$listaNoticias = array();

		if (count($rsNoticias['rs']) > 0) {
			foreach ($rsNoticias['rs'] as $item) {
				$tool = '<a id="tool' . $item['not_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $item['not_id'] . '">';

				$tool .= '<li class="mdl-menu__item"><a class="" data-idnoticia="' . $item['not_id'] . '" href="#noticias/ver-noticia/' . $item['not_id'] . '"><i class="material-icons">assignment</i> <span>Ver noticia</span></a></li>';
				$tool .= '<li class="mdl-menu__item"><a class="" data-idnoticia="' . $item['not_id'] . '" href="#noticias/modificar-noticia/' . $item['not_id'] . '"><i class="material-icons">edit</i> <span>Modificar noticia</span></a></li>';

				if ($item['not_estado'] == 0) {
					$estado = 'REGISTRADO';
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
				} elseif ($item['not_estado'] == 1) {
					$estado = 'EN CURSO';
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
				} elseif ($item['not_estado'] == 2) {
					$estado = 'TERMINADO';
					$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . $estado . '</p></div> ';
				}

				$tieneNoticiaActiva = $tblNoticia->getAll(['not_estado' => 1, 'not_eliminado' => 0]);

				if (count($tieneNoticiaActiva) > 0) {
					if ($item['not_estado'] == 1) {
						$tool .= '<li class="mdl-menu__item"><a href="#" class="LN_linkTerminar" data-idnoticia="' . $item['not_id'] . '"><i class="material-icons">cancel</i> <span>Terminar</span></a></li>';
					}
				} else {
					$tool .= '<li class="mdl-menu__item"><a href="#" class="LN_linkActivar" data-idnoticia="' . $item['not_id'] . '"><i class="material-icons">check_circle</i> <span>Activar</span></a></li>';
				}

				$tool .= '</ul>';

				$listaNoticias[] =	[
					'tool'					=> $tool,
					'noticia_id'			=> $item['not_id'],
					'noticia_titulo' 		=> $item['not_titulo'],
					'noticia_descripcion'	=> $item['not_descripcion'],
					'tpl_estado' 			=> $tplEstado,
					'f_registro'  			=> $item['not_fecha_registro'],
					'h_registro'  			=> $item['not_hora_registro']
				];
			}
		}

		$response = array('data' => $listaNoticias, 'count' => $rsNoticias['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function activarNoticia()
	{
		header('Content-Type: application/json');

		$idNoticia = $_POST['idNoticia'];

		if ($idNoticia != '') {
			$tblNoticia = new Noticias_Ds_Noticia();
			$tblNoticia->actualizarEstado($idNoticia, 1);
		}

		echo json_encode(['status' => STATUS_OK]);
	}

	public function terminarNoticia()
	{
		header('Content-Type: application/json');

		$idNoticia = $_POST['idNoticia'];

		if ($idNoticia != '') {
			$tblNoticia = new Noticias_Ds_Noticia();
			$tblNoticia->actualizarEstado($idNoticia, 2);
		}

		echo json_encode(['status' => STATUS_OK]);
	}

	public function listadoNoticiaDetalle()
	{
		$callback = $_GET['callback'];

		$idNoticia = bmgPrm(4);

		$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

		$rsNoticiasDetalle = $tblNoticiaDetalle->getAll(['nod_not_id' => $idNoticia, 'nod_eliminado' => 0]);

		$listaNoticiaDetalle = [];

		foreach ($rsNoticiasDetalle as $detalle) {
			$tool = '<a id="tool' . $detalle['nod_id'] . '" class="mdl-button mdl-js-button mdl-button--icon">
			<i class="material-icons">more_vert</i>
			</a>
			<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool' . $detalle['nod_id'] . '">';

			$tool .= '<li class="mdl-menu__item"><a class="LN_linkEditarNoticiaDetalle" data-idnoticia="' . $detalle['nod_id'] . '" href="#"><i class="material-icons">edit</i> <span>Editar</span></a></li>';

			if ($detalle['nod_estado'] == ID_NOTICIA_DETALLE_ESTADO_REGISTRADO) {
				$estado = FORMAT_NOTICIA_DETALLE_ESTADO_REGISTRADO;
				$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">' . FORMAT_NOTICIA_DETALLE_ESTADO_REGISTRADO . '</p></div> ';
				$tool .= '<li class="mdl-menu__item"><a class="LN_linkActivarNoticiaDetalle" data-idnoticia="' . $detalle['nod_id'] . '" href="#"><i class="material-icons">check_circle</i> <span>Activar</span></a></li>';
			} elseif ($detalle['nod_estado'] == ID_NOTICIA_DETALLE_ESTADO_ACTIVADO) {
				$estado = FORMAT_NOTICIA_DETALLE_ESTADO_ACTIVADO;
				$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">' . FORMAT_NOTICIA_DETALLE_ESTADO_ACTIVADO . '</p></div> ';
				$tool .= '<li class="mdl-menu__item"><a class="LN_linkTerminarNoticiaDetalle" data-idnoticia="' . $detalle['nod_id'] . '" href="#"><i class="material-icons">cancel</i> <span>Terminar</span></a></li>';
			} elseif ($detalle['nod_estado'] == ID_NOTICIA_DETALLE_ESTADO_TERMINADO) {
				$estado = FORMAT_NOTICIA_DETALLE_ESTADO_TERMINADO;
				$tplEstado = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">' . FORMAT_NOTICIA_DETALLE_ESTADO_TERMINADO . '</p></div> ';
				$tool .= '<li class="mdl-menu__item"><a class="LN_linkActivarNoticiaDetalle" data-idnoticia="' . $detalle['nod_id'] . '" href="#"><i class="material-icons">check_circle</i> <span>Activar</span></a></li>';
			}

			$tool .= '<li class="mdl-menu__item"><a class="LN_linkEliminarNoticiaDetalle" data-idnoticia="' . $detalle['nod_id'] . '" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';

			$tool .= '</ul>';

			$tipoNoticia = ($detalle['nod_tipo'] == 1) ? 'NORMAL' : 'IMPORTANTE';

			$listaNoticiaDetalle[] = [
				'tool' => $tool,
				'noticia_estado' => $estado,
				'tpl_noticia_estado' => $tplEstado,
				'noticia_tipo_nombre' => $tipoNoticia,
				'noticia_titulo' => $detalle['nod_titulo'],
				'noticia_descripcion' => $detalle['nod_descripcion'],
			];
		}

		$response = array('data' => $listaNoticiaDetalle, 'count' => count($listaNoticiaDetalle));

		echo $callback . '(' . json_encode($response) . ')';
	}

	public function activarNoticiaDetalle()
	{
		header('Content-Type: application/json');

		$idNoticiaDetalle = $_POST['idNoticiaDetalle'];

		if ($idNoticiaDetalle != '') {
			$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
			$tblNoticiaDetalle->update(['nod_estado' => ID_NOTICIA_DETALLE_ESTADO_ACTIVADO], ['conditions' => 'nod_id = ?', 'bind' => [$idNoticiaDetalle]]);
		}

		echo json_encode(['status' => STATUS_OK]);
	}

	public function terminarNoticiaDetalle()
	{
		header('Content-Type: application/json');

		$idNoticiaDetalle = $_POST['idNoticiaDetalle'];

		if ($idNoticiaDetalle != '') {
			$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
			$tblNoticiaDetalle->update(['nod_estado' => ID_NOTICIA_DETALLE_ESTADO_TERMINADO], ['conditions' => 'nod_id = ?', 'bind' => [$idNoticiaDetalle]]);
		}

		echo json_encode(['status' => STATUS_OK]);
	}

	public function eliminarNoticiaDetalle()
	{
		header('Content-Type: application/json');

		$idNoticiaDetalle = $_POST['idNoticiaDetalle'];

		if ($idNoticiaDetalle != '') {
			$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();
			$tblNoticiaDetalle->update(['nod_eliminado' => 1], ['conditions' => 'nod_id = ?', 'bind' => [$idNoticiaDetalle]]);
		}

		echo json_encode(['status' => STATUS_OK]);
	}

	public function marcarNoticiaLeidaUsuario()
	{
		header('Content-Type: application/json');

		$idNoticiaDetalle = $_POST['idNoticiaDetalle'];

		if ($idNoticiaDetalle != '') {
			(new R())->insert(TBL_NOTICIA_DETALLE_USUARIO_LEIDO, [
				'nodul_nod_id' => $idNoticiaDetalle,
				'nodul_usu_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
			]);

			echo json_encode(['status' => STATUS_OK]);
		} else {
			echo json_encode(['status' => STATUS_FAIL, 'error' => 'Noticia no encontrada']);
		}
	}
}
