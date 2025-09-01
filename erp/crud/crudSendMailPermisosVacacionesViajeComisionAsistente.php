<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//var_dump($argv);
$idPersonaPermiso = $argv[1];

if($idPersonaPermiso != '')
{
	$tblRegistry = new Fw_Ds_Registry();

	$idPersona = $tblRegistry->getRegistry('ID_PERSONA_ASISTENTE_VIAJE_COMISION');

	if($idPersona !== FALSE)
	{
		$tblPersona = new Personas_Ds_Persona();

		$rsPersona = $tblPersona->getRow(['prs_id' => $idPersona]);

		if($rsPersona !== FALSE)
		{
			if($rsPersona['prs_email_3'] != '')
			{
				$mailer = new Fw_Fe_Svc_Mailer();

				$mailer->setAddress([['email' => $rsPersona['prs_email_3'], 'alias' => $rsPersona['prs_nombres']]]);
				$mailer->setSubject(bmgUtfToIso('Notificación: Comisiones y permisos - Sistema ' . APP_TITLE_HEADER));

				$tblPersonaPermiso = new Personas_Ds_PersonaPermiso();

				$rsPermiso = $tblPersonaPermiso->getInformacionGeneralAdministrador($idPersonaPermiso);

				if($rsPermiso['pep_estado'] == 2)
				{
					$color = '#00bfa5';
				}
				elseif($rsPermiso['pep_estado'] == 3)
				{
					$color = '#546e7a';
				}
				else
				{
					$color = '#9575cd';
				}

				$rsPermiso['pep_estado_format'] = htmlentities($rsPermiso['pep_estado_format']);
				$rsPermiso['prs_nombres'] = htmlentities($rsPermiso['prs_nombres']);
				$rsPermiso['prs_apellido_paterno'] = htmlentities($rsPermiso['prs_apellido_paterno']);
				$rsPermiso['prs_apellido_materno'] = htmlentities($rsPermiso['prs_apellido_materno']);

				$volt = new Volt();
		    $volt->test_the_if = true;
		    $volt->rsPermiso = $rsPermiso;
		    $volt->color = $color;
		    $volt->titulo = 'Viaje por comision: ' . $rsPermiso['pep_estado_format'];
		    $volt->para = htmlentities($rsPersona['prs_nombres']);
		    $volt->prologo = 'Te notificamos sobre la solicitud de un <strong>viaje por comisi&oacute;n: ' . $rsPermiso['pep_estado_format'] . '</strong>, generado en el <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuaci&oacute;n te detallamos los datos de la solicitud.';
		    $volt->link = BASE_WEB_ROOT . '/#asistencia/listado-permisos/accion-permiso/'.$idPersonaPermiso;

    		$htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_permisos_vacaciones_viaje_comision_asistente.tpl');
				//var_dump($htmlMail); exit();

				$mailer->setBodyHtml($htmlMail);

				$mailer->sendMail();
			}
		}
	}
}
