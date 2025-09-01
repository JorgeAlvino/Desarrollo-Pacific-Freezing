<?php

class Usuarios_Fe_Svc_ProcesosListadoModulo
{
	public function listadoModulo()
	{
		header('Content-Type: application/json');

		$callback = $_GET['callback'];

		if($_POST['params'] != '')
		{
			$_SESSION['mod_usuarios']['listado_modulo']['filters'] = $_POST['params'];
			$params = json_decode($_POST['params']);
		}

		$tblModulo = new Fw_Ds_Modulo();

		$rsModulos = $tblModulo->getModulos($params);

		$listadoModulos = array();

		if(count($rsModulos['rs']) > 0)
		{
			foreach($rsModulos['rs'] as $item)
			{
				$tool = '<a id="tool'.$item['mod_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
							<i class="material-icons">more_vert</i>
						</a>
						<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['mod_id'].'">';

				if($item['mod_estado'] == 1)
				{
					$estado = 'ACTIVO';
					$tplEstado = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">'.$estado.'</p></div> ';

					if($item['mod_id'] == MOD_DOCUMENTOS)
					{
						if($item['mod_validacion_sunat'] == 1) // ACTIVO
						{
							$tplValidacionSunat = '<div class="mdl-status-box mdl-color-green-box"><p class="mdl-text-status-box">'.'ACTIVO'.'</p></div> ';
							$tool.= '<li class="mdl-menu__item"><a class="LM_linkDesactivarValidacionSunat" data-idmodulo="'.$item['mod_id'].'"><i class="material-icons">cancel</i> <span>Desactivar validación sunat</span></a></li>';
						}
						else
						{
							$tplValidacionSunat = '<div class="mdl-status-box mdl-color-red-box"><p class="mdl-text-status-box">'.'INACTIVO'.'</p></div> ';
							$tool.= '<li class="mdl-menu__item"><a class="LM_linkActivarValidacionSunat" data-idmodulo="'.$item['mod_id'].'"><i class="material-icons">check</i> <span>Activar validación sunat</span></a></li>';
						}
					}
					else
					{
						$tplValidacionSunat = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">'.'NO APLICA'.'</p></div> ';
					}
				}
				else
				{
					$estado = 'REGISTRADO';
					$tplEstado = '<div class="mdl-status-box mdl-color-silver-box"><p class="mdl-text-status-box">'.$estado.'</p></div> ';
				}

				$tool.= '</ul>';
			
				$listadoModulos[] =	[	'idmodulo'				=> $item['mod_id'],
										'tool'					=> $tool,
										'tpl_estado'			=> $tplEstado,
										'tpl_validacion_sunat'	=> $tplValidacionSunat,
										'modulo_nombre'			=> ucwords(mb_strtolower($item['mod_nombre'])),
										'modulo_descripcion'	=> ucwords(mb_strtolower($item['mod_descripcion']))
									];
			}
		}
			
		$response = array('data' => $listadoModulos, 'count' => $rsModulos['total']);
		echo $callback . '(' . json_encode($response) . ')';
	}

	public function activarValidacionSunat()
	{
		header('Content-Type: application/json');

		$idModulo = $_POST['idModulo'];

		if($idModulo != '')
		{
			$tblModulo = new Fw_Ds_Modulo();
			$tblModulo->update(['mod_validacion_sunat' => 1], ['conditions' => 'mod_id = ?', 'bind' => [$idModulo]]);

			echo json_encode(['status' => 2]);
		}
	}

	public function desactivarValidacionSunat()
	{
		header('Content-Type: application/json');

		$idModulo = $_POST['idModulo'];

		if($idModulo != '')
		{
			$tblModulo = new Fw_Ds_Modulo();
			$tblModulo->update(['mod_validacion_sunat' => 2], ['conditions' => 'mod_id = ?', 'bind' => [$idModulo]]);

			echo json_encode(['status' => 2]);
		}
	}
}