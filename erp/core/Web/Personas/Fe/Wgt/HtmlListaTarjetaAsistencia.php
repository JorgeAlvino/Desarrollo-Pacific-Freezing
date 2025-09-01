<?php

class Personas_Fe_Wgt_HtmlListaTarjetaAsistencia
{
	public function render()
	{
		
		if($_POST['idTipo'] != '' && $_POST['idTipo'] != 0)
		{
			$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

			$rsTarjetasAsistencia = $tblTarjetaAsistencia->getTarjetaAsistenciaHtml($_POST['idTipo']);
			
			if($rsTarjetasAsistencia !== FALSE)
			{
				$volt= new Volt();
		    $volt->test_the_if = true;
		
		    $volt->rsTarjetasAsistencia = $rsTarjetasAsistencia; 
		    $volt->randomString = bmgRandomString(4); 


		    $htmlContenido = $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_html_lista_tarjeta_asistencia.tpl');

		    if($_POST['idTipo'] != '' && $_POST['idTipo'] != 0)
		    {
		    	$prefix = '_'.$_POST['idTipo'];
		    }
		    else
		    {
		    	$prefix = '_all';
		    }

		    $fileOutput = 'lta_' . $_POST['idLocalidad'].$prefix;
				
				file_put_contents(DATA_DIR.DS.'img'.DS.'fotocheck' . DS . 'descargas' . DS . $fileOutput.'.html', $htmlContenido);
				
				return $fileOutput.'.html';
			}
		}
	}
}