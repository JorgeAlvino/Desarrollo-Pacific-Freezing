<?php

class Main_Fe_Wgt_ContenidoVerActividad
{
	public function render()
	{
		$idActividad = $_POST['idActividad'];

		if($idActividad !== FALSE)
		{
			$tblPersonaActividad = new Personas_Ds_PersonaActividad();

			$rsActividad = $tblPersonaActividad->getActividad($idActividad);

			if($rsActividad !== FALSE)
			{
				if(count($rsActividad['asignados']) > 0)
				{
					foreach ($rsActividad['asignados'] as $key => $item)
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

						$rsActividad['asignados'][$key]['id'] = $item['prs_id'];
						$rsActividad['asignados'][$key]['nombres'] = $item['prs_nombres'] . ' ' . $item['prs_apellido_paterno'] . ' ' . $item['prs_apellido_materno'];
						$rsActividad['asignados'][$key]['cargo'] = $item['emc_cargo'];
						$rsActividad['asignados'][$key]['foto'] = $fotoPerfil;
						$rsActividad['asignados'][$key]['foto_min'] = $fotoPerfilMin;
					}
				}

				$fechaInicio = DateTime::createFromFormat('Y-m-d H:i:s', $rsActividad['pac_fecha_inicio'] . ' ' . $rsActividad['pac_hora_inicio']);
				$fechaFin = DateTime::createFromFormat('Y-m-d H:i:s', $rsActividad['pac_fecha_fin'] . ' ' . $rsActividad['pac_hora_fin']);

				$rsActividad['fecha_inicio_format'] = $fechaInicio->format('d/m/Y \a \l\a\s H:i');
				$rsActividad['fecha_fin_format'] = $fechaFin->format('d/m/Y \h\a\s\t\a \l\a\s H:i');
			}
		}

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsActividad = $rsActividad;
   	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_actividad.tpl');
	}
}