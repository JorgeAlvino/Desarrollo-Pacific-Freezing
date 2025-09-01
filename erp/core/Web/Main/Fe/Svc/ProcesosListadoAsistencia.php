<?php
	class Main_Fe_Svc_ProcesosListadoAsistencia
	{
		public function listadoCalendarioAsistencia()
		{
			$callback = $_GET['callback'];

			if($_POST['params'] != '')
      {
        $params = json_decode($_POST['params']);
        
      }

      if(is_array($params) && is_object($params[0]))
      {
      	$fechaInicio = new DateTime($params[0]->start);
      	$fechaFin = new DateTime($params[0]->end);
      }
      else
      {
      	$fechaInicio = new DateTime();
      	$fechaFin = new DateTime();
      }

      $interval = date_diff($fechaInicio, $fechaFin);

      $nroDias = $interval->format('%a');

      $listadoAsistencia = [];
 

      // listado de asistencia refrigerio y comisión
      $tblPersonaAsistencia = new Asistencia_Ds_PersonaAsistencia();
      $rsPersonaAsistencia = $tblPersonaAsistencia->getRangoAsistencia($fechaInicio, $fechaFin);

      $tblPersonaAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

      if(count($rsPersonaAsistencia) > 0)
      {
      	foreach($rsPersonaAsistencia as $item)
      	{
      		$fechaRegistro = DateTime::createFromFormat('Y-m-d H:i:s', $item['pra_fecha_registro'] . ' ' . $item['pra_hora_registro']);

      		if($item['pra_tipo'] == 1)
      		{
      			$tituloAsitencia = 'Ingreso: '. $fechaRegistro->format('H:i');
      			$tipo = 1;
      			$sufix = 'IA';
      		}
      		elseif($item['pra_tipo'] == 2)
      		{
      			$tituloAsitencia = 'Salida: '. $fechaRegistro->format('H:i');	
      			$tipo = 5;
      			$sufix = 'SA';
      		}

      		$listadoAsistencia[] = ['id' => $item['pra_id'].$sufix,
      														'titulo' => $tituloAsitencia,
      														'inicio' => $fechaRegistro->format('Y-m-d H:i:s'),
      														'fin' => $fechaRegistro->format('Y-m-d H:i:s'),
      														'tipo' => $tipo];

      		if($item['pra_hora_refrigerio_inicio'] != '')
      		{
      			$fechaRefrigerioInicio = DateTime::createFromFormat('Y-m-d H:i:s', $item['pra_fecha_registro'] . ' ' . $item['pra_hora_refrigerio_inicio']);

      			$titulo = 'I.Refg: '. $fechaRefrigerioInicio->format('H:i');

      			if($item['pra_hora_refrigerio_fin'] != '')
	      		{
	      			$fechaRefrigerioFin = DateTime::createFromFormat('Y-m-d H:i:s', $item['pra_fecha_registro'] . ' ' . $item['pra_hora_refrigerio_fin']);

	      			if($nroDias == 0)
	      			{
	      				$titulo.= ' / F.Refg: '. $fechaRefrigerioFin->format('H:i');
	      			}
	      		}
	      		else
	      		{
	      			$fechaRefrigerioFin = $fechaRefrigerioInicio;
	      		}

      			$listadoAsistencia[] = ['id' => $item['pra_id'].'IR',
	      														'titulo' => $titulo,
	      														'inicio' => $fechaRefrigerioInicio->format('Y-m-d H:i:s'),
	      														'fin' => $fechaRefrigerioFin->format('Y-m-d H:i:s'),
	      														'tipo' => 2];
      		}

      		//obtener las comisiones
      		$rsPersonaAsistenciaComision = $tblPersonaAsistenciaComision->getAsistenciaComisionPorDia($item['pra_id']);
      		//var_dump($rsPersonaAsistenciaComision);
      		if(count($rsPersonaAsistenciaComision) > 0)
      		{
      			foreach($rsPersonaAsistenciaComision as $itemComision)
      			{
      				$fechaInicioComision = DateTime::createFromFormat('Y-m-d H:i:s', $itemComision['pac_fecha_registro'] . '' . $itemComision['pac_hora_inicio']);

      				$titulo = 'I.Coms: '. $fechaInicioComision->format('H:i');

      				if($itemComision['pac_hora_fin'] != '')
      				{
      					$fechaFinComision = DateTime::createFromFormat('Y-m-d H:i:s', $itemComision['pac_fecha_registro'] . '' . $itemComision['pac_hora_fin']);

      					if($nroDias == 0)
		      			{
		      				$titulo.= ' / F.Coms: '. $fechaFinComision->format('H:i');
		      			}
      				}
      				else
      				{
      					$fechaFinComision = $fechaInicioComision;
      				}

      				$listadoAsistencia[] = ['id' => $itemComision['pac_id'].'CC',
		      														'titulo' => $titulo,
		      														'inicio' => $fechaInicioComision->format('Y-m-d H:i:s'),
		      														'fin' => $fechaFinComision->format('Y-m-d H:i:s'),
		      														'tipo' => 4];
      			}
      		}
      	}
      }

      // listado de permisios
      $tblPersonaPermiso = new Personas_Ds_PersonaPermiso();
      $rsPersonaPermiso = $tblPersonaPermiso->getPermisosPorRangoFecha($fechaInicio, $fechaFin);
			//var_dump($fechaFin);
      if(count($rsPersonaPermiso) > 0)
      {
      	foreach ($rsPersonaPermiso as $itemPermiso)
      	{
      		$fechaInicioPermiso = DateTime::createFromFormat('Y-m-d H:i:s', $itemPermiso['pep_fecha_inicio'] . ' ' . $itemPermiso['pep_hora_inicio']);
      		
      		$fechaFinPermiso = DateTime::createFromFormat('Y-m-d H:i:s', $itemPermiso['pep_fecha_fin'] . ' ' . $itemPermiso['pep_hora_fin']);

      		if($nroDias == 41)
		      {
		      	$titulo = 'Permiso';
		     	}
		     	else
		     	{
		     		if($fechaInicioPermiso->format('Y-m-d') == $fechaFinPermiso->format('Y-m-d'))
		     		{
		     			$titulo = 'Permiso:'.$itemPermiso['tpe_nombre'].' De '.$fechaInicioPermiso->format('H:i:s').' a '.$fechaFinPermiso->format('H:i:s');
		     		}
		     		else
		     		{
		     			$titulo = 'Permiso: '.$itemPermiso['tpe_nombre'].' '.$fechaInicioPermiso->format('d/m/Y H:i:s').' al '.$fechaFinPermiso->format('d/m/Y H:i:s');
		     		}
		     	}

      		$listadoAsistencia[] = ['id' => $itemPermiso['pep_id'].'CC',
      														'titulo' => $titulo,
      														'inicio' => $fechaInicioPermiso->format('Y-m-d H:i:s'),
      														'fin' => $fechaFinPermiso->format('Y-m-d H:i:s'),
      														'tipo' => 6];
      	}
      }

      echo $callback . '(' . json_encode($listadoAsistencia) . ')';
		}
	}