<?php
	class Main_Fe_Svc_ProcesosListadoComisiones
	{
		public function listadoComisiones()
		{
			$callback = $_GET['callback'];

      if($_POST['params'] != '')
      {
        $_SESSION['mod_mi_cuenta']['listado_comisiones']['filters'] = $_POST['params'];

        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

			$tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

			$rsAsistenciaComision = $tblAsistenciaComision->getListadoComisionOrigen($params);

			$listadoComisiones = [];

			if(count($rsAsistenciaComision['rs']) > 0)
			{
				foreach($rsAsistenciaComision['rs'] as $item)
				{
					$estado = '';

					$tool = '<a id="toolComision'.$item['pac_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="toolComision'.$item['pac_id'].'">';

          $tool.= '<li class="mdl-menu__item"><a class="PC_lnkVerComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">assignment</i> <span>Ver</span></a></li>';
          
          if($item['pac_estado'] == 0) //ingresado
          {
          	$estado = 'Ingresado';
          	$tool.= '<li class="mdl-menu__item"><a class="PC_lnkEditarComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">mode_edit</i> <span>Editar</span></a></li>';
            //$tool.= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></p></li>';
          	
          	if($item['pac_pra_id'] == 0)
          	{
          		$tool.= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></p></li>';
          	}
          	else
          	{
            	$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="PC_lnkFinalizarComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></a></li>';
          	}

          	$tool.= '<li class="mdl-menu__item"><a class="PC_lnkAnularComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
          }
          elseif($item['pac_estado'] == 1)// Aprobado
          {
          	$estado = 'Aprobado';
            $tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
            $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="PC_lnkFinalizarComision" data-idcomision="'.$item['pac_id'].'" href="#"><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></a></li>';
          	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
          }
          elseif($item['pac_estado'] == 2)// finalizado
          {
            $estado = 'Finalizado';
            $tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
            $tool.= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></p></li>';
            $tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
          }
          elseif($item['pac_estado'] == 3)// Rechazado
          {
          	$estado = 'Rechazado';
            $tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
          	$tool.= '<li disabled class="mdl-menu__item mdl-menu__item--full-bleed-divider"><p><i class="material-icons">assignment_turned_in</i> <span>Finalizar</span></p></li>';
          	$tool.= '<li disabled class="mdl-menu__item"><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
          }

          $tool.= '</ul>';

					$listadoComisiones[] = ['tool' => $tool,
  																'comision_id' => $item['pac_id'],
  																'motivo' => $item['pac_motivo'],
  																'f_registro' => $item['pac_fecha_registro'],
  																'hora_inicio' => $item['pac_hora_inicio'],
  																'hora_fin' => $item['pac_hora_fin'],
  																'estado' => $estado];
				}
			}

			$response = ['data' => $listadoComisiones, 'count' => $rsAsistenciaComision['total']];

			echo $callback . '(' . json_encode($response) . ')';

		}

    public function contenidoNuevaComision()
    {
      echo Main_Fe_Wgt_ContenidoNuevaComision::render();
    }

    public function contenidoVerComision()
    {
      echo Main_Fe_Wgt_ContenidoVerComision::render();
    }

    public function contenidoEditarComision()
    {
      echo Main_Fe_Wgt_ContenidoEditarComision::render();
    }

    public function guardarComision()
    {
      header('Content-Type: application/json');

      $status = 1;

      $fechaHoy = new DateTime();

      $fechaHoyFormat = $fechaHoy->format('d/m/Y');

      if($_POST['PA_iptFechaComision'] == $fechaHoyFormat)
      {
	      if($_POST['PA_iptRetorno'] == '')
	      {
	        $error['PA_iptRetorno'] = 'Seleccione una opción';
	      }
      }
      else
      {
      	if($_POST['PA_iptRetorno'] == 1) //que si tiene retorno
      	{
      		if($_POST['PA_iptHoraRetornoComision'] == '')
      		{
      			$error['PA_iptHoraRetornoComision'] = 'Seleccione un opción';
      		}
      	}
      }

	    if($_POST['PA_iptContenidoComision'] == '')
      {
        $error['PA_iptContenidoComision'] = 'Ingrese el motivo';
      }

      if(count($error) > 0)
      {
        $response = ['status' => $status, 'error' => $error];

        echo json_encode($response);

        exit();
      }

      if($_POST['PA_iptFechaComision'] == $fechaHoyFormat) //CUANDO ES UNA COMISION REGULAR OSEA EN EL DIA
      {
	      $tblPersonaTarjetaAsistencia = new Asistencia_Ds_PersonaTarjetaAsistencia();

	      //aqui hay que variar según la configuración de que codigo se va usar para validar,
	      $datosConsulta = ['pta_prs_doi_numero' => $_SESSION[FE_USER_SESSION]['__persona']['prs_doi_numero']];

	      $rsPersonaTarjetaAsistencia = $tblPersonaTarjetaAsistencia->getRow($datosConsulta);

	      if($rsPersonaTarjetaAsistencia !== FALSE)
	      {
	        $fechaActual = new DateTime();

	        $tblPersonaAsistencia = new Asistencia_Ds_PersonaAsistencia();

	        $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $rsPersonaTarjetaAsistencia['pta_pra_id'], 'pra_fecha_registro' => $fechaActual->format('Y-m-d')]);

	        if($rsPersonaAsistencia !== FALSE)
	        {
	          $tblPersonaAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

	          if(!$tblPersonaAsistenciaComision->existeComisionDeInicio($rsPersonaAsistencia['pra_id']))
	          {
	            $idAsistenciaComision = $tblPersonaAsistenciaComision->registrarInicioDeComision($rsPersonaAsistencia['pra_id'], $rsPersonaAsistencia['pra_prs_id'], $_POST['PA_iptContenidoComision'], $_POST['PA_iptRetorno']);

	            if($idAsistenciaComision !== FALSE)
	            {
	              $status = 2;

	              //registro sucesos
	              global $scs;

	              //registro notificacion
	              global $ntf;

	              /*registrar suceso*/ //ojo con los datos de empresa y almacen
	              $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_COMISION, $idAsistenciaComision, HITO_ASISTENCIA_COMISION_INGRESADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

	              if($idSuceso !== FALSE)
	              {
	                $ntf->notificarIngresoComision($idSuceso, $idAsistenciaComision);
	              }
	            }
	            else
	            {
	              $error['PA_msjErrorGeneral'] = 'No se registro la comision, refresque el navegador e intentelo nuevamente';
	            }
	          }
	          else
	          {
	            $error['PA_msjErrorGeneral'] = 'No puedes registrar nuevamente un inicio de salida de comisión sin antes cerrar el que esta activo';
	          }
	        }
	        else
	        {
	          $error['PA_msjErrorGeneral'] = 'No hay registro de ingreso en la fecha actual.';
	        }
	      }
	      else
	      {
	        $error['PA_msjErrorGeneral'] = 'No existe un registro de ingreso.';
	      }
	    }
	    else //CUANDO ES UNA COMISION PROGRAMADA.
	    {
	    	$tblPersonaAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

	    	if(!$tblPersonaAsistenciaComision->existeComisionDeInicioProgramado($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], $_POST['PA_iptFechaComision']))
	    	{
	    		//registrar la comisión programada
	    		$idAsistenciaComision = $tblPersonaAsistenciaComision->registrarInicioDeComisionProgramado($_SESSION[FE_USER_SESSION]['__persona']['prs_id'], $_POST['PA_iptFechaComision'], $_POST['PA_iptContenidoComision'], $_POST['PA_iptRetorno'], $_POST['PA_iptHoraRetornoComision']);

	    		if($idAsistenciaComision !== FALSE)
	        {
	          $status = 2;
  		
  		      //registro sucesos
	          global $scs;

	          //registro notificacion
	          global $ntf;

	          /*registrar suceso*/ //ojo con los datos de empresa y almacen
	          $idSuceso = $scs->registrarSuceso(PROC_ASISTENCIA_COMISION, $idAsistenciaComision, HITO_ASISTENCIA_COMISION_INGRESADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

	        	if($idSuceso !== FALSE)
	          {
	            $ntf->notificarIngresoComision($idSuceso, $idAsistenciaComision);
	          }
	        }
	        else
	        {
	          $error['PA_msjErrorGeneral'] = 'No se registro la comision, refresque el navegador e intentelo nuevamente';
	        }
	    			
	    	}
	    	else
	    	{
	    		$error['PA_msjErrorGeneral'] = 'No puedes registrar nuevamente una programación de salida de comisión';
	    	}
	    }

      $response = ['status' => $status, 'error' => $error];

      echo json_encode($response);

      exit();
    }

    public function actualizarComision()
    {
      header('Content-Type: application/json');

      $status = 1;

      if($_POST['PA_iptIdComision'] == '')
      {
        $error['PA_iptIdComision'] = 'Comisión no definida';
      }

      if($_POST['PA_iptContenidoComision'] == '')
      {
        $error['PA_iptContenidoComision'] = 'Ingrese el motivo';
      }

      if(count($error) > 0)
      {
        $response = ['status' => $status, 'error' => $error];

        echo json_encode($response);

        exit();
      }

      $tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

      $rsComision = $tblAsistenciaComision->getRow(['pac_id' => $_POST['PA_iptIdComision'], 'pac_estado' => 0]);

      if($rsComision !== FALSE)
      {
        $dataUpdateComision = ['pac_motivo' => $_POST['PA_iptContenidoComision']];

        $tblAsistenciaComision->update($dataUpdateComision, ['conditions' => ' pac_id = ?', 'bind' => [$_POST['PA_iptIdComision']]]);

        $status = 2;
      }
      else
      {
        $error['PA_msjErrorGeneral'] = 'No puedes editar la comisión.';
      }

      $response = ['status' => $status, 'error' => $error];

      echo json_encode($response);

      exit();
    }

    public function finalizarComision()
    {
      if($_POST['idComision'] != '')
      {
        $tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

        $fechaHoy = new DateTime();

        $datosFinalizadoComision = ['pac_estado' => 2, 'pac_hora_fin' => $fechaHoy->format('H:i:s')];

        $tblAsistenciaComision->update($datosFinalizadoComision, ['conditions' => 'pac_id = ?', 'bind' => [$_POST['idComision']]]);        
      }
    }

    public function eliminarComision()
    {
      if($_POST['idComision'] != '')
      {
        $tblAsistenciaComision = new Asistencia_Ds_PersonaAsistenciaComision();

        $tblAsistenciaComision->update(['pac_eliminado' => 1], ['conditions' => 'pac_id = ?', 'bind' => [$_POST['idComision']]]);
      }
    }
  }