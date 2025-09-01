<?php

class Main_Fe_Wgt_ContenidoNuevaActividad
{
	public function render()
	{
		$fechaHoy = new DateTime();

		/*$fechaInicio = $_POST['f_inicio'];
		$fechaFin = $_POST['f_fin'];*/
		
		$objActividad = json_decode(($_POST['actividad']));
		
		$tblPersonaActividad = new Personas_Ds_PersonaActividad();

		//$rsPersonaActiviad = $tblPersonaActividad->getActividad(['getActividad']);
		
		$volt= new Volt();

		$volt->test_the_if = true;

		if(is_object($objActividad))
		{
			$fechaInicio = new DateTime($objActividad->start);
			$fechaFin = new DateTime($objActividad->end);

			if($objActividad->parentId != '')
			{
				$rsActividadPadre = $tblPersonaActividad->getRow(['pac_id' => $objActividad->parentId]);

				$volt->rsActividadPadre = $rsActividadPadre;
			}

			$volt->fechaHoy = $fechaHoy->format('d/m/Y');
			$volt->fechaInicio = $fechaInicio->format('d/m/Y H:i');
			$volt->fechaFin = $fechaFin->format('d/m/Y H:i');
		}
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nuevo_actividad.tpl');
	}
}