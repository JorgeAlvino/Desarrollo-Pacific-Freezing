 <?php

class Documentos_Fe_Wgt_VistaPreviaDocumentoNuevo
{
	public function render()
	{
		//Ingresaado por mi
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
		}
		
		$idDocumento = $_POST['idDocumento'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);

		if($rsDcnDocumento['dcu_usu_id_propietario'] == $_SESSION[FE_USER_SESSION]['usu_id'])
		{
			$esPropietario = 1;
		}
		else
		{
			$esPropietario = 0;
		}
		
		$rsdato= (new Select())->from(['op'=>TBL_DCN_DOCUMENTO_ORDEN_PAGO])
	    ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'op.op_dcu_id = do.dcu_id', array('dcu_tim_id, dcu_importe, dcu_importe_neto'))
		->where('op.op_dcu_id = '.$idDocumento.'')
		->where('op.op_eliminado = 0')
	    ->fetchAll();
	    
	    $saldo =0;
	
	    
		foreach ($rsdato as $item)
		{
			if($item->op_estado == '0')
			{
				$saldo = $saldo + $item->op_importe;
			}
		}
		
		
		
		//ya estaba 
		$volt= new Volt();
		$volt->test_the_if = true;
		
		//Ingresado por mi
		$volt->idDocumento = $idDocumento;
		$volt->rsDcnDocumento = $rsDcnDocumento;
		$volt->esPropietario = $esPropietario;
		$volt->saldo = round($saldo,2);
		$volt->detraccion = round(100 / ($rsDcnDocumento['dcu_importe'] / ($rsDcnDocumento['dcu_importe'] - $rsDcnDocumento['dcu_importe_neto'])), 2);
		

	  return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_previa_documento_nuevo.tpl');
	}
}