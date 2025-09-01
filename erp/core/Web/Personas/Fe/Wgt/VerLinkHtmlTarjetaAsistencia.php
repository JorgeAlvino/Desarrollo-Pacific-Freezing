<?php

class Personas_Fe_Wgt_VerLinkHtmlTarjetaAsistencia
{
	public function render()
	{
		if($_POST['file'] != '')
		{
			$volt= new Volt();
		
	    $volt->nombreArchivo = $_POST['file']; 
		  
		  $volt->test_the_if = true;

		  echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_ver_link_html_tarjeta_asistencia.tpl');
		}
		else
		{
			echo 'error';
		}
	}
}