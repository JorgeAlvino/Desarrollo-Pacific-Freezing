<?php

class Asistencia_Fe_Wgt_ContenidoAccionesPermiso
{
	public function render()
	{
		if($_POST['idPermiso'] != '')
		{
			$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
			$tblTipoPermiso = new Main_Ds_TipoPermiso();
			$tblPersona = new Personas_Ds_Persona();

			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['idPermiso']]);

			if($rsPersonaPermiso !== FALSE)
			{
				$rsPersona = $tblPersona->getRow(['prs_id' => $rsPersonaPermiso['pep_prs_id']]);

				$rsTipoPermiso = $tblTipoPermiso->getRow(['tpe_id' => $rsPersonaPermiso['pep_tpe_id']]);

				$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_inicio'] .' '.$rsPersonaPermiso['pep_hora_inicio']);
				
				if($fechaInicio){
					$rsPersonaPermiso['fecha_inicio_format'] = $fechaInicio->format('d/m/Y H:i');	
				}else{
					$rsPersonaPermiso['fecha_inicio_format'] = '';
				}
				

				$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_fin'] .' '. $rsPersonaPermiso['pep_hora_fin']);
				
				if($fechaFin){
					$rsPersonaPermiso['fecha_fin_format'] = $fechaFin->format('d/m/Y H:i');	
				}else{
					$rsPersonaPermiso['fecha_fin_format'] = '';
				}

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

		$volt->rsPersonaPermiso = $rsPersonaPermiso;
		$volt->rsTipoPermiso = $rsTipoPermiso;
		$volt->rsPersona = $rsPersona;
    	
    return $volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_acciones_permiso.tpl');
	}
}