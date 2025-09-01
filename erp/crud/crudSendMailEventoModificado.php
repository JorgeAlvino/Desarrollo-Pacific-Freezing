<?php

require_once(dirname(dirname(__FILE__)).'/core/mysql_webapp.php');

//var_dump($argv);
$idEvento = $argv[1];

if($idEvento != '')
{
	$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

	$rsEventoAgenda = $tblPersonaAgenda->getAgenda($idEvento);

	if($rsEventoAgenda !== FALSE)
	{
		$rsEventoAgenda['pgn_titulo'] = htmlentities($rsEventoAgenda['pgn_titulo']);
		$rsEventoAgenda['pgn_descripcion'] = htmlentities($rsEventoAgenda['pgn_descripcion']);

		if($rsEventoAgenda['pgn_todo_dia'] == 1)
		{
			$formatDate = 'd/m/Y';
		}
		else
		{
			$formatDate = 'd/m/Y H:i';
		}

		$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsEventoAgenda['pgn_fecha_inicio'] . ' ' . $rsEventoAgenda['pgn_hora_inicio']);
		$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsEventoAgenda['pgn_fecha_fin'] . ' ' . $rsEventoAgenda['pgn_hora_fin']);

		$rsEventoAgenda['fecha_inicio_format'] = $fechaInicio->format($formatDate);
		$rsEventoAgenda['fecha_fin_format'] = $fechaFin->format($formatDate);

		if($rsEventoAgenda['pgn_recordatorio'] == 1)
		{
			$fechaRecordatorio = DateTime::createFromFormat('Y-m-d H:i:s', $rsEventoAgenda['pgn_fecha_inicio_recordatorio'] . ' ' . $rsEventoAgenda['pgn_hora_recordatorio']);

			$rsEventoAgenda['fecha_inicio_recordatorio_format'] = $fechaRecordatorio->format('d/m/Y');
			$rsEventoAgenda['hora_inicio_recordatorio_format'] = $fechaRecordatorio->format('H:i');
		}

		$listaUsuarios = [];

		$tblUsuario = new Usuarios_Ds_Usuario();

		if($rsEventoAgenda['pgn_invitados_todos'] == 1)
		{
			$rsUsuarios = $tblUsuario->getListaUsuariosPersonasActivas($rsEventoAgenda['pgn_usu_id']);

			if(count($rsUsuarios['rs']) > 0)
			{
				foreach ($rsUsuarios as $item)
				{
					//$listaUsuarios[] = $item['usu_id'];
					$listaUsuarios[] = $item;
				}
			}
		}
		else
		{
			if(count($rsEventoAgenda['invitados']) > 0)
			{
				foreach($rsEventoAgenda['invitados'] as $key => $item)
				{
					$rsEventoAgenda['invitados'][$key]['prs_nombres'] = htmlentities($item['prs_nombres']);
					$rsEventoAgenda['invitados'][$key]['prs_apellido_paterno'] = htmlentities($item['prs_apellido_paterno']);
					$rsEventoAgenda['invitados'][$key]['prs_apellido_materno'] = htmlentities($item['prs_apellido_materno']);
				
					$rsUsuario = $tblUsuario->getUsuarioPersona($item['pgi_usu_id']);

					if($rsUsuario !== FALSE)
					{
						$listaUsuarios[] = $rsUsuario;
					}
				}
			}
		}

		if($rsEventoAgenda['tareas'] != '')
		{
			if(count($rsEventoAgenda['tareas']) > 0)
			{
				foreach ($rsEventoAgenda['tareas'] as $key => $value)
				{
					$rsEventoAgenda['tareas'][$key]['pgt_tarea'] = htmlentities($value['pgt_tarea']);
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
					$mailer->setSubject(bmgUtfToIso('Notificación: Agenda - Sistema ' . APP_TITLE_HEADER));

					$volt = new Volt();
					$volt->test_the_if = true;
			    $volt->rsEventoAgenda = $rsEventoAgenda;
			    $volt->color = '#845EC2';
		    	$volt->titulo = 'Agenda: Modificaci&oacute;n del evento';
		    	$volt->para = htmlentities($itemUsuario['prs_nombres']);
		    	$volt->prologo = 'Te notificamos que se ha modificado la invitaci&oacute;n del <strong>evento</strong> en la <strong>agenda</strong> del <strong>Sistema '.APP_TITLE_HEADER.'</strong>. A continuaci&oacute;n te detallamos los datos del evento.';
		    	$volt->link = BASE_WEB_ROOT . '/#main/agenda/evento/'.$idEvento;

		    	$htmlMail = $volt->render(CRUD_ROOT.DS.'tpl'.DS.'mail_contenido_evento_creado.tpl');
					//var_dump($htmlMail); exit();

					$mailer->setBodyHtml($htmlMail);

					$mailer->sendMail();
				}
			}
		}
	}
}