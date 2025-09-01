<?php
/* Class que agrupa procesos del listado de atencion de solicitudes de efectivo. /programacion/wsg/procesos-solicitudes-efectivo/funcion */

class Solicitudes_Fe_Svc_ProcesosListadoRendiciones
{
	public function listadoRendiciones()
  {
   	$callback = $_GET['callback'];

    if($_POST['params'] != '')
    {
      $_SESSION['mod_programacion']['listado_rendiciones']['filters'] = $_POST['params'];
      $params = json_decode($_POST['params']);
    }

    $tblRendicion = new Solicitudes_Ds_SolRendicion;
    $rsRendiciones = $tblRendicion->getRendiciones($params);

		$listaRendiciones = [];

    if(count($rsRendiciones['rs']) > 0)
    {
    	foreach($rsRendiciones['rs'] as $item)
      {          
        $tool = '<a id="tool'.$item['sre_sef_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
                  <i class="material-icons">more_vert</i>
                </a>
                <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['sre_sef_id'].'">';

        //$tool.= '<li class="mdl-menu__item"><a class="" data-idsolicitud="'.$item['sre_sef_id'].'" href="#programacion/ver-rendicion/'.$item['sre_sef_id'].'"><i class="material-icons">assignment</i> <span>Ver rendicion</span></a></li>';

				if($item['sre_estado'] == RENDICION_ESTADO_PENDIENTE)
        {
          $estado = 'Pendiente';
          $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-lturquoise-_ext"></i> ' . $estado;

          $tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">mode_edit</i> <span>Editar</span></p></li>';
          $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="RS_linkAtenderRendicion" data-idsolicitud="'.$item['sre_sef_id'].'" href="#"><i class="material-icons">assignment_turned_in</i> <span>Atender</span></a></li>';
          $tool.= '<li class="mdl-menu__item" disabled><p><i class="material-icons">delete</i> <span>Eliminar</span></p></li>';
        }

        elseif($item['sre_estado'] == RENDICION_ESTADO_ATENDIDO)
        {
          $estado = 'Atendido';
          $tplEstado = '<i class="mdl-circle-min-_ext mdl-bgc-greend-_ext"></i> ' . $estado;
        }
          
        $tool.= '</ul>';

        $listaRendiciones[] = [	'tool' 				=> $tool,
        										 		'idsolicitud' => $item['sre_sef_id'],
        										 		'empresa' 		=> $item['emp_nombre'],
        										 		'solicitud' 	=> $item['sef_codigo'],
        										 		'rendicion' 	=> $item['sre_codigo'],
														 		'f_registro'	=> $item['sre_fecha_registro'],
                             		'h_registro' 	=> $item['sre_hora_registro'],
                            		'revisor' 		=> $item['revisor'],
                             		'estado' 			=> $estado,
                             		'tpl_estado' 	=> $tplEstado ];
     	}
    }

    $response = array('data' => $listaRendiciones, 'count' => $rsRendiciones['total']);

		echo $callback . '(' . json_encode($response) . ')';
  }

  public function contenidoVerRendicion()
  {
    echo Solicitudes_Fe_Wgt_ContenidoVerRendicion::render();
  }

  public function contenidoAtenderRendicion()
  {
    Solicitudes_Fe_Wgt_ContenidoAtenderRendicion::render();
  }

  public function atenderRendicion()
  {
   	header('Content-Type: application/json');

    $idSolicitud = $_POST['AR_iptIdSolicitud'];
    $descripcion = $_POST['AR_iptDescripcion'];

    if($idSolicitud != '' && $descripcion != '')
    {        
      $tblRendicion = new Solicitudes_Ds_SolRendicion();
      $tblSolicitudEfectivo = new Solicitudes_Ds_SolSolicitudEfectivo();

      $datosUpdate = ['sre_estado' => 1, 'sre_descripcion'  => $descripcion, 'sre_usu_id_revisor' => $_SESSION[FE_USER_SESSION]['usu_id']];

			$tblRendicion->update($datosUpdate, array('conditions' => 'sre_sef_id = ?', 'bind' => array($idSolicitud))); // Actualiza al estado ATENDIDO
			$tblSolicitudEfectivo->actualizarEstadoSolicitud($idSolicitud, 4); // Actualiza al estado TERMINADO

			$response = array('status' => 2, 'mensaje' => 'Se atendió la rendición correctamente.');

			echo json_encode($response);
			exit();
    }
    else
    {
    	$response = array('status' => 1, 'mensaje' => 'Hubo un error.');
			echo json_encode($response);
    }
  }
}