<?php

class Main_Fe_Wgt_ContenidoNuevaIncidencia
{
	public function render()
	{
		$tblCategoria = new Helpdesk_Ds_Categoria();
		$tblTipoAtencion = new Helpdesk_Ds_TipoAtencion();
		$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
		
		$rsEmpresaAreas = $tblEmpresaArea->getLista();
		$personaEmpresaArea = $_SESSION[FE_USER_SESSION]['__persona_empresa_area'];

		$rsCategorias = $tblCategoria->getListaPadreHijo();
		$rsTipoAtencion = $tblTipoAtencion->getAll();
		
		$localidad = new Fw_Ds_Select();
    	
    	$localidad->from(['eo' => TBL_EMPRESA_ORGANIZACION],array('emo_id','emo_emp_id','emo_organizacion','emo_loc_id'))
    		->joinInner(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = eo.emo_loc_id',array('loc_id','loc_nombre'))
			->where('eo.emo_estado = 1', array(),false)
			->where('eo.emo_emp_id in ('.$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'].')', array(),false);
			
		$localidad->prepare();
		$rsLocalidad = $localidad->fetchAll();
		$rsLocalidadActual = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

		$volt= new Volt();

		$volt->test_the_if = true;
		
		$volt->rsEmpresaAreas = $rsEmpresaAreas;
		$volt->personaEmpresaArea = $personaEmpresaArea;
		
		$volt->rsTipoAtencion = $rsTipoAtencion;
		$volt->rsCategorias = $rsCategorias;
		$volt->rsLocalidad = $rsLocalidad;
		$volt->rsLocalidadActual = $rsLocalidadActual;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nueva_incidencia.tpl');
	}
}