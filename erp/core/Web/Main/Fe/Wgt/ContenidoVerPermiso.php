<?php

class Main_Fe_Wgt_ContenidoVerPermiso
{
	public function render()
	{
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		$tblTipoPermiso = new Main_Ds_TipoPermiso();

		if($_POST['idPermiso'] != '')
		{
			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['idPermiso']]);

			if($rsPersonaPermiso !== FALSE)
			{
				$rsTipoPermiso = $tblTipoPermiso->getRow(['tpe_id' => $rsPersonaPermiso['pep_tpe_id']]);

				$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_inicio'] .' '.$rsPersonaPermiso['pep_hora_inicio']);
				$rsPersonaPermiso['fecha_inicio_format'] = $fechaInicio->format('d/m/Y H:i');

				$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_fin'] .' '. $rsPersonaPermiso['pep_hora_fin']);
				$rsPersonaPermiso['fecha_fin_format'] = $fechaFin->format('d/m/Y H:i');

				$fechaRegistro = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_registro'] .' '. $rsPersonaPermiso['pep_hora_registro']);
				$rsPersonaPermiso['fecha_registro_format'] = $fechaRegistro->format('d/m/Y H:i');

				if($rsPersonaPermiso['pep_fecha_accion'] != '' && $rsPersonaPermiso['pep_hora_accion'] != '')
				{
					$fechaAccion = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_accion'].' '.$rsPersonaPermiso['pep_hora_accion']);
					$rsPersonaPermiso['fecha_accion_format'] = $fechaAccion->format('d/m/Y H:i');
				}

				if($rsPersonaPermiso['pep_estado'] == 1)//ingresado
				{
					$estado = 'Ingresado';
				}
				elseif($rsPersonaPermiso['pep_estado'] == 2) //Aprobado
				{
					$estado = 'Aprobado';
				}
				elseif($rsPersonaPermiso['pep_estado'] == 3) //Denegado
				{
					$estado = 'Denegado';
				}
				elseif($rsPersonaPermiso['pep_estado'] == 4) //Anulado
				{
					$estado = 'Anulado';
				}

				$rsPersonaPermiso['estado'] = $estado;

				if($rsPersonaPermiso['pep_ubg_id_origen'] != '' && $rsPersonaPermiso['pep_ubg_id_destino'] != '')
				{
					$tblUbigeo = new Main_Ds_Ubigeo();

					$rsUbigeoOrigen = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_origen']]);

					if($rsUbigeoOrigen !== FALSE)
					{
						$rsPersonaPermiso['pep_ubg_id_origen_format'] = $rsUbigeoOrigen['ubg_nombre'];
					}

					$rsUbigeoDestino = $tblUbigeo->getRow(['ubg_id' => $rsPersonaPermiso['pep_ubg_id_destino']]);

					if($rsUbigeoDestino !== FALSE)
					{
						$rsPersonaPermiso['pep_ubg_id_destino_format'] = $rsUbigeoDestino['ubg_nombre'];
					}
				}
			}
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsTipoPermiso = $rsTipoPermiso;
		$volt->rsPersonaPermiso = $rsPersonaPermiso;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_permiso.tpl');
	}
}