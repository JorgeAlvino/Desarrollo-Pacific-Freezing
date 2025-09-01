<?php

class Main_Fe_Wgt_ContenidoVerEvento
{
	public function render()
	{

		$idEvento = $_POST['idEvento'];

		$tblPersonaAgenda = new Personas_Ds_PersonaAgenda();

		$rsEvento = $tblPersonaAgenda->getAgenda($idEvento);

		if($rsEvento !== FALSE)
		{			
			if(count($rsEvento['invitados']) > 0)
			{
				foreach ($rsEvento['invitados'] as $key => $item)
				{
					if($item['prs_foto_perfil'] == 1)
					{
						$fotoPerfil = '<i class="material-icons mdl-list__item-avatar" style="background: url(/svc/img/x40/fotoperfil_foto-'.$item['prs_id'].'.png) center center;"></i>';
						$fotoPerfilMin = '<i class="mdl-chip__contact material-icons mdl-list__item-avatar mdl-avatar-chip-contact-_ext" style="background: url(/svc/img/x32/fotoperfil_foto-'.$item['prs_id'].'.png) center center;"></i>';
					}
					else
					{
						$fotoPerfil = '<i class="material-icons mdl-list__item-avatar">person</i>';
						$fotoPerfilMin = '<i class="mdl-chip__contact material-icons mdl-list__item-avatar mdl-avatar-chip-contact-_ext">person</i>';
					}

					$rsEvento['invitados'][$key]['id'] = $item['prs_id'];
					$rsEvento['invitados'][$key]['nombres'] = $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' . $item['prs_apellido_materno'];
					$rsEvento['invitados'][$key]['cargo'] = $item['emc_cargo'];
					$rsEvento['invitados'][$key]['foto'] = $fotoPerfil;
					$rsEvento['invitados'][$key]['foto_min'] = $fotoPerfilMin;
				}
			}

			if($rsEvento['pgn_todo_dia'] == 1)
			{
				$formatDate = 'd/m/Y';
			}
			else
			{
				$formatDate = 'd/m/Y H:i';
			}

			$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsEvento['pgn_fecha_inicio'] . ' ' . $rsEvento['pgn_hora_inicio']);
			$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsEvento['pgn_fecha_fin'] . ' ' . $rsEvento['pgn_hora_fin']);

			$rsEvento['fecha_inicio_format'] = $fechaInicio->format($formatDate);
			$rsEvento['fecha_fin_format'] = $fechaFin->format($formatDate);

			if($rsEvento['pgn_adjunto_ext'] != '')
			{
				$listExtImage = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tif'];

				if(in_array($rsEvento['pgn_adjunto_ext'], $listExtImage))
				{
					$rsEvento['adjunto_es_imagen'] = TRUE;

					$dataBaseArchivo = DATA_DIR.DS.'img'.DS.'agenda'.DS;
				}
				else
				{
					$rsEvento['adjunto_es_imagen'] = FALSE;

					$dataBaseArchivo = DATA_DIR.DS.'file'.DS.'agenda'.DS;
				}

				if(file_exists($dataBaseArchivo.$rsEvento['pgn_id'].'.'.$rsEvento['pgn_adjunto_ext']))
				{
					$rsEvento['adjunto_existe'] = TRUE;
				}
				else
				{
					$rsEvento['adjunto_existe'] = FALSE;
				}
			}

			if($rsEvento['pgn_recordatorio'] == 1)
			{
				$fechaRecordatorio = DateTime::createFromFormat('Y-m-d H:i:s', $rsEvento['pgn_fecha_inicio_recordatorio'] . ' ' . $rsEvento['pgn_hora_recordatorio']);

				$rsEvento['fecha_inicio_recordatorio_format'] = $fechaRecordatorio->format('d/m/Y');
				$rsEvento['hora_inicio_recordatorio_format'] = $fechaRecordatorio->format('H:i');
			}

			$porcentajeRealizado = 0;

			if(count($rsEvento['tareas']) > 0)
			{
				$itemTotales = 0;
				$itemRealizados = 0;
				$itemFaltantes = 0;

				foreach($rsEvento['tareas'] as $itemTarea)
				{
					$itemTotales++;

					if($itemTarea['pgt_estado'] == 1)
					{
						$itemRealizados++;
					}
					else
					{
						$itemFaltantes++;
					}
				}

				if($itemTotales > 0)
				{
					if($itemTotales == $itemRealizados)
					{
						$porcentajeRealizado = 100;
					}
					else
					{
						$porcentajeRealizado = ceil(($itemRealizados*100)/$itemTotales);
					}
				}
			}

			$rsEvento['porcentaje_realizado'] = $porcentajeRealizado;
		}

		$fechaHoy = new DateTime();

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsEvento = $rsEvento;
		$volt->fechaHoy = $fechaHoy->format('d/m/Y');
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_evento.tpl');
	}
}