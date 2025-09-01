<?php

class Main_Fe_Wgt_ContenidoEditarPermiso
{
	public function render()
	{
		$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
		$tblTipoPermiso = new Main_Ds_TipoPermiso();
		$tblUbigeo = new Main_Ds_Ubigeo();

		$rsUbigeo = $tblUbigeo->getListaNivel(1);
		
		$rsTipoPermisos = $tblTipoPermiso->getAll();

		if($_POST['idPermiso'] != '')
		{
			$rsPersonaPermiso = $tblPersonaPermiso->getRow(['pep_id' => $_POST['idPermiso']]);

			if($rsPersonaPermiso !== FALSE)
			{
				$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_inicio'] .' '.$rsPersonaPermiso['pep_hora_inicio']);

				$rsPersonaPermiso['fecha_inicio_format'] = $fechaInicio->format('d/m/Y');
				$rsPersonaPermiso['hora_inicio_format'] = $fechaInicio->format('H:i');

				$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsPersonaPermiso['pep_fecha_fin'] .' '. $rsPersonaPermiso['pep_hora_fin']);

				$rsPersonaPermiso['fecha_fin_format'] = $fechaFin->format('d/m/Y');
				$rsPersonaPermiso['hora_fin_format'] = $fechaFin->format('H:i');
			}
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsTipoPermisos = $rsTipoPermisos;
		$volt->rsPersonaPermiso = $rsPersonaPermiso;
		$volt->rsUbigeo = $rsUbigeo;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_permiso.tpl');
	}
}