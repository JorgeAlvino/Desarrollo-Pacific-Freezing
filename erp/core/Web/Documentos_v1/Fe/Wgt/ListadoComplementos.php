<?php

class Documentos_Fe_Wgt_ListadoComplementos
{
	public function render()
	{
		$volt= new Volt();
	  $volt->test_the_if = true;
	  
	  $tblDcnComplemento = new Documentos_Ds_DcnComplemento();

	  $complementosDocumento = $_SESSION['_prepareDocumento']['complementos'];

	  if(count($complementosDocumento) > 0)
	  {
	  	foreach($complementosDocumento as $key => $item)
	  	{
	  		$rsComplemento = $tblDcnComplemento->getRow(['cmp_id' => $item['id']]);

	  		$complementosDocumento[$key]['key'] = $key;
	  		$complementosDocumento[$key]['complemento'] = $rsComplemento['cmp_nombre'];
	  	}
	  }

	  $volt->complementosDocumento = $complementosDocumento;

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_complementos.tpl');

	}
}