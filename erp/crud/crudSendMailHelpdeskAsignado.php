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
		if($rsIncidencia['asignado'] != '')
		{
			$rsIncidencia['hes_nombre'] = htmlentities($rsIncidencia['hes_nombre']);
			$rsIncidencia['prs_nombres'] = htmlentities($rsIncidencia['prs_nombres']);
			$rsIncidencia['prs_apellido_paterno'] = htmlentities($rsIncidencia['prs_apellido_paterno']);
			$rsIncidencia['prs_apellido_materno'] = htmlentities($rsIncidencia['prs_apellido_materno']);
			$rsIncidencia['hca_nombre'] = htmlentities($rsIncidencia['hca_nombre']);
			$rsIncidencia['hin_descripcion'] = htmlentities($rsIncidencia['hin_descripcion']);

			$mailer = new Fw_Fe_Svc_Mailer();
			$mailer->setAddress([['email' => $rsIncidencia['asignado']['prs_email_3'], 'alias' => $rsIncidencia['asignado']['prs_nombres']]]);
			$mailer->setSubject(bmgUtfToIso('Notificación: Helpdesk - Sistema ' . APP_TITLE_HEADER));

			$volt = new Volt();
			$volt->test_the_if = true;
	    $volt->rsIncidencia = $rsIncidencia;
	    $volt->color = '#4184F3';
    	$volt->titulo = 'Helpdesk: Incidencia asignada';
    	$volt->para = $rsIncidencia['asignado']['prs_nombres'];
    	$volt->prologo = 'Te notificamos que se te ha asignado una incidencia en el <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuaci&oacute;n te detallamos los datos de la incidencia.';
    	$volt->link = BASE_WEB_ROOT . '/#helpdesk/ver-incidencia/'.$idIncidencia;

    	$htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_helpdesk_asignado.tpl');
			//var_dump($htmlMail); exit();

			$mailer->setBodyHtml($htmlMail);

			$mailer->sendMail();
		}
	}
}