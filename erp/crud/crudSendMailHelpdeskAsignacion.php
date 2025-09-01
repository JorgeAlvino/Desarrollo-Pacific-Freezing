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
		$rsIncidencia['asignado']['prs_nombres'] = htmlentities($rsIncidencia['asignado']['prs_nombres']);
		$rsIncidencia['asignado']['prs_apellido_paterno'] = htmlentities($rsIncidencia['asignado']['prs_apellido_paterno']);
		$rsIncidencia['asignado']['prs_apellido_materno'] = htmlentities($rsIncidencia['asignado']['prs_apellido_materno']);

		$mailer = new Fw_Fe_Svc_Mailer();
		$mailer->setAddress([['email' => $rsIncidencia['prs_email_3'], 'alias' => $rsIncidencia['prs_nombres']]]);
		$mailer->setSubject(bmgUtfToIso('Notificación: Helpdesk - Sistema ' . APP_TITLE_HEADER));

		$volt = new Volt();
		$volt->test_the_if = true;
	  $volt->rsIncidencia = $rsIncidencia;
	  $volt->color = '#4184F3';
    $volt->titulo = 'Helpdesk: Incidencia asignada';
    $volt->para = htmlentities($rsIncidencia['prs_nombres']);
    $volt->prologo = 'Te notificamos que tu incidencia en el <strong>Sistema '.APP_TITLE_HEADER.'</strong> ha sido asignada para su atenci&oacute;n. A continuaci&oacute;n te detallamos los datos de la incidencia.';
    $volt->link = BASE_WEB_ROOT . '#main/helpdesk-ver-incidencia/'.$idIncidencia;

    $htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_helpdesk_asignacion.tpl');
		//var_dump($htmlMail); exit();

		$mailer->setBodyHtml($htmlMail);

		$mailer->sendMail();
		
	}
}