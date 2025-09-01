<?php
	/* Class que agrupa procesos del listado de atencion. /pedidos/wsg/procesos-listado-pedido/funcion */

	class Pedidos_Fe_Svc_ProcesosListadoAtencion
	{
    public function listadoAtencion()
    {
    	$callback = $_GET['callback'];

      if($_POST['params'] != '')
      {
        $_SESSION['mod_pedidos']['listado_atencion']['filters'] = $_POST['params'];

        $params = json_decode($_POST['params']);
      }
        
      $tblPerdidoAtencion = new Pedidos_Ds_PedidoAtencion();
      $tblPersonaPersona = new Personas_Ds_PersonaPersona();

      $rsAtenciones = $tblPerdidoAtencion->getAtencionesEmpresaOrganizacionAdministrador($params);

      $listaAtencion = [];

      if(count($rsAtenciones['rs']) > 0)
      {
      	foreach($rsAtenciones['rs'] as $item)
        {
          
          $filePdf = 'oa' . $item['emp_id'] . '_' . str_replace('-','_',$item['pea_codigo']).'.pdf';
          
          $tool = '<a id="tool'.$item['pea_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
                    <i class="material-icons">more_vert</i>
                  </a>
                  <ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['pea_id'].'">';

          $tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="" data-idatencion="'.$item['pea_id'].'" href="#pedidos/ver-atencion/'.$item['pea_id'].'"><i class="material-icons">assignment</i> <span>Ver Atención</span></a></li>';
          $tool.= '<li class="mdl-menu__item"><a class="" data-idatencion="'.$item['pea_id'].'" href="/svc/get-file/file-orden_atencion-'.$filePdf.'//inline" target="_blank"><i class="material-icons">picture_as_pdf</i> <span>Ver PDF</span></a></li>';
          $tool.= '</ul>';


          $listaAtencion[] = ['tool' => $tool,
          										'pea_id' => $item['pea_id'],
          										'atencion' => $item['pea_codigo'],
          										'empresa' => ucwords(mb_strtolower($item['emp_nombre'])),
															'almacen' => ucwords(mb_strtolower($item['emo_organizacion'])),
															'area' => ucwords(mb_strtolower($item['ema_area'])),
															'pedido' => $item['ped_codigo'],
															'f_registro' => $item['pea_fecha_creacion'],
                              'h_registro' => $item['pea_hora_creacion'],
                              'file_pdf' => $filePdf
          									 ];
       	}
      }

      $response = array('data' => $listaAtencion, 'count' => $rsAtenciones['total']);

			echo $callback . '(' . json_encode($response) . ')';

    }

    public function verPdf()
    {
      var_dump($_POST);
    }
  }