<?php

class Main_Fe_Wgt_ContenidoNuevoPermiso
{
	public function render()
	{
		$tblTipoPermiso = new Main_Ds_TipoPermiso();
		
		if($_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'] != 1){
			$rsTipoPermisos = $tblTipoPermiso->getAll(['tpe_estado' => 1]);	
		}else{
			$rsTipoPermisos = $tblTipoPermiso->getAll();
		}

		$tblUbigeo = new Main_Ds_Ubigeo();

		$rsUbigeo = $tblUbigeo->getListaNivel(1);

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsTipoPermisos = $rsTipoPermisos;
		$volt->rsUbigeo = $rsUbigeo;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_nuevo_permiso.tpl');
	}
}