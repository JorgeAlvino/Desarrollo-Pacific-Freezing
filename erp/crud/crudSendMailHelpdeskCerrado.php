<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//var_dump($argv);
$idIncidencia = $argv[1];

if($idIncidencia != '')
{
	$tblIncidencia = new Helpdesk_Ds_Incidencia();

	$rsIncidencia = $tblIncidencia->getIncidenciaGeneralAdministrador($idIncidencia);

	if($rsIncidencia !== FALSE)
	{
		$rsIncidencia['hes_nombre'] = htmlentities($rsIncidencia['hes_nombre']);
		$rsIncidencia['hin_comentario'] = htmlentities($rsIncidencia['hin_comentario']);

		$mailer = new Fw_Fe_Svc_Mailer();
		$mailer->setAddress([['email' => $rsIncidencia['prs_email_3'], 'alias' => $rsIncidencia['prs_nombres']]]);
		$mailer->setSubject(bmgUtfToIso('Notificación: Helpdesk - Sistema ' . APP_TITLE_HEADER));

		$volt = new Volt();
		$volt->test_the_if = true;
	  $volt->rsIncidencia = $rsIncidencia;
	  $volt->color = '#db3236';
    $volt->titulo = 'Helpdesk: Incidencia cerrada';
    $volt->para = $rsIncidencia['prs_nombres'];
    $volt->prologo = 'Te notificamos que tu incidencia en el <strong>Sistema '.APP_TITLE_HEADER.'</strong> ha sido cerrada si atenci&oacute;n. A continuación te detallamos los datos de la incidencia.';
    $volt->link = BASE_WEB_ROOT . '#main/helpdesk-ver-incidencia/'.$idIncidencia;

    $htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_helpdesk_cerrado.tpl');
		//var_dump($htmlMail); exit();

		$mailer->setBodyHtml($htmlMail);

		$mailer->sendMail();
		
	}
}	