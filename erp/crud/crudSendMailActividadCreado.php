<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//var_dump($argv);
$idActividad = $argv[1];

if($idActividad != '')
{
	$tblPersonaActividad = new Personas_Ds_PersonaActividad();

	$rsActividad = $tblPersonaActividad->getActividad($idActividad);

	if($rsActividad !== FALSE)
	{
		$rsActividad['pac_titulo'] = htmlentities($rsActividad['pac_titulo']);
				
		$formatDate = 'd/m/Y H:i';

		$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsActividad['pac_fecha_inicio'] . ' ' . $rsActividad['pac_hora_inicio']);
		$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsActividad['pac_fecha_fin'] . ' ' . $rsActividad['pac_hora_fin']);

		$rsActividad['fecha_inicio_format'] = $fechaInicio->format($formatDate);
		$rsActividad['fecha_fin_format'] = $fechaFin->format($formatDate);

		$listaUsuarios = [];

		$tblUsuario = new Usuarios_Ds_Usuario();

		
		if(count($rsActividad['asignados']) > 0)
		{
			foreach($rsActividad['asignados'] as $key => $item)
			{
				$rsActividad['asignados'][$key]['prs_nombres'] = htmlentities($item['prs_nombres']);
				$rsActividad['asignados'][$key]['prs_apellido_paterno'] = htmlentities($item['prs_apellido_paterno']);
				$rsActividad['asignados'][$key]['prs_apellido_materno'] = htmlentities($item['prs_apellido_materno']);
			
				$rsUsuario = $tblUsuario->getUsuarioPersona($item['pca_usu_id']);

				if($rsUsuario !== FALSE)
				{
					$listaUsuarios[] = $rsUsuario;
				}
			}
		}
		
		if(count($listaUsuarios) > 0)
		{
			foreach ($listaUsuarios as $itemUsuario)
			{
				if($itemUsuario['prs_email_3'] != '')
				{		
					$mailer = new Fw_Fe_Svc_Mailer();
					$mailer->setAddress([['email' => $itemUsuario['prs_email_3'], 'alias' => $itemUsuario['prs_nombres']]]);
					$mailer->setSubject(bmgUtfToIso('Notificación: Actividdad - Sistema ' . APP_TITLE_HEADER));

					$volt = new Volt();
					$volt->test_the_if = true;
			    $volt->rsActividad = $rsActividad;
			    $volt->color = '#47A861';
		    	$volt->titulo = 'Actividad: Nuevo actividad';
		    	$volt->para = htmlentities($itemUsuario['prs_nombres']);
		    	$volt->prologo = 'Te notificamos que se te ha asignado una <strong>actividad</strong> creado en <strong>Actividades</strong> del <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuaci&oacute;n te detallamos los datos de la actividad.';
		    	$volt->link = BASE_WEB_ROOT . '/#main/actividades/actividad/'.$idActividad;

		    	$htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_actividad_creada.tpl');
					//var_dump($htmlMail); exit();

					$mailer->setBodyHtml($htmlMail);

					$mailer->sendMail();
				}
			}
		}
	}
}