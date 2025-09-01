<?php

class Main_Fe_Wgt_ContenidoVerComision
{
	public function render()
	{
		$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

		$rsComision = $tblAsistenciaComision->getRow(['pac_id' => $_POST['idComision']]);
		
		if($rsComision !== FALSE)
		{
			$fechaComision = new DateTime($rsComision['pac_fecha_registro']);

			$rsComision['pac_fecha_registro_format'] = $fechaComision->format('d/m/Y');

			if($rsComision['pac_estado'] == 0)
			{
				$rsComision['pac_estado_format'] = 'Ingresado';
			}
			elseif($rsComision['pac_estado'] == 1)
			{
				$rsComision['pac_estado_format'] = 'Aprobado';
			}
			elseif($rsComision['pac_estado'] == 2)
			{
				$rsComision['pac_estado_format'] = 'Finalizado';
			}
			elseif($rsComision['pac_estado'] == 3)
			{
				$rsComision['pac_estado_format'] = 'Rechazado';
			}
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsComision = $rsComision;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_comision.tpl');
	}
}