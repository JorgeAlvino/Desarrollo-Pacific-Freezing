<?php

class Tareas_Fe_Wgt_EliminarTag
{
	public function render()
	{
		
		$tblTareaTag = new Tareas_Ds_TareaTag();
        
        $rsTags = $tblTareaTag->getAll(['tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'], ' tart_eliminado' => 0]);
		
		$volt= new Volt();
		
		$volt->rsTags = $rsTags;
		
		echo $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_eliminar_tag.tpl');

	}
}