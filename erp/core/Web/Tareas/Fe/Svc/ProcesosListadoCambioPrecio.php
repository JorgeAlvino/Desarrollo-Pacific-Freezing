<?php

class Tareas_Fe_Svc_ProcesosListadoCambioPrecio
{

     public function listadoCambioPrecios()
    {
        $callback = $_GET['callback'];

        if ($_POST['params'] != '') {
            //$_SESSION['mod_tareas']['listado_tareas']['filters'] = $_POST['params'];
            $params = json_decode($_POST['params']);
        }
        
     /*   $tblArticuloCambioPrecio = new Articulos_Ds_ArticuloCambioPrecio();
        
        $rsArticuloCambioPrecio = $tblArticuloCambioPrecio->getAll();*/
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
        	->from(['acp' => TBL_ARTICULO_CAMBIO_PRECIO])
        	->joinLeft(array('pr' => TBL_PERSONA), 'pr.prs_id = acp.artcp_prs_id', array('prs_nombres', 'prs_apellido_paterno','prs_apellido_materno','prs_doi_numero'))
        	->joinLeft(array('ar' => TBL_ARTICULO), 'ar.art_id = acp.artcp_art_id', array('art_codigo', 'art_nombre'))
        	->joinLeft(array('emp' => TBL_EMPRESA), 'emp.emp_id = acp.artcp_emp_id', array('emp_nombre', 'emp_id'))
			->joinLeft(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = acp.artcp_loc_id', array('loc_nombre', 'loc_id'));
        
        $sql->prepare();
        
        $rsArticuloCambioPrecio = $sql->fetchAll();

        $response = array('data' => $rsArticuloCambioPrecio, 'count' => count($rsArticuloCambioPrecio));

        echo $callback . '(' . json_encode($response) . ')';
    }
    
   
}
