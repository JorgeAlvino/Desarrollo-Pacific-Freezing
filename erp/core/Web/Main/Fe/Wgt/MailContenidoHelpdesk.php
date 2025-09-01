<?php

class Main_Fe_Wgt_MailContenidoHelpdesk
{
	public function render($idIncidencia = '', $para = '', $estado = 1)
	{
		$htmlMail = '';

		if($idIncidencia != '' && $para != '' && $estado != '')
		{
			$volt = new Volt();

			$volt->test_the_if = true;

			$tblIncidencia = new Helpdesk_Ds_Incidencia();

    	$rsIncidencia = $tblIncidencia->getIncidenciaGeneralAdministrador($idIncidencia);

    	if($rsIncidencia !== FALSE)
    	{
    		$volt->rsIncidencia = $rsIncidencia;

    		if($estado == 1)//enviado
    		{    			
    			$color = '#4184F3';
    			$titulo = 'Helpdesk: Incidencia enviado';
    			$prologo = 'Te notificamos sobre el registro de una nueva incidencia en el <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuación te detallamos los datos de la incidencia.';
    			$link = BASE_WEB_ROOT . '/#helpdesk/ver-incidencia/'.$rsIncidencia['hin_id'];
    		}

    		$volt->color = $color;
    		$volt->titulo = $titulo;
    		$volt->link = $link;
    		$volt->prologo = $prologo;

    		$htmlMail = $volt->render(MAIN_FE_DIR.DS.'tpl'.DS.'mail_contenido_helpdesk.tpl');
    	}
		}

		return $htmlMail;
	}
}