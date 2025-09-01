<?php

class Facturacion_Fe_Wgt_DocumentoListadoAnticipos
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$volt= new Volt();
    $volt->test_the_if = true;

    if($idDocumento != '')
    {
    	$sql = new Fw_Ds_Select();

    	$sql->select()
					->from(['da' => TBL_FCT_DOCUMENTO_ANTICIPO])
					->joinLeft(['dc' => TBL_FCT_DOCUMENTO], 'da.doa_doc_id = dc.doc_id', ['doc_total'])
					->joinLeft(['td' => TBL_FCT_TIPO_DOCUMENTO], 'da.doa_doc_tdd_id = td.tdd_id', ['tdd_nombre'])
					->joinLeft(['ti' => TBL_FCT_TIPO_MONEDA], 'dc.doc_tim_id = ti.tim_id', ['tim_simbolo'])
					->where('da.doa_eliminado = ?', 0)
					->where('da.doa_doc_id = ?', $idDocumento);

			$sql->prepare();

			$rsFctDocumentoAnticipos = $sql->fetchAll();

    	$volt->listadoAnticipos = $rsFctDocumentoAnticipos;

    	$volt->modificacion = 1;
    }
		else
		{
			$listadoAnticipos = $_SESSION['_prepareDocumento']['anticipos'];

    	$volt->listadoAnticipos = $listadoAnticipos;
			
			$volt->modificacion = 0;
		}

    return $volt->render(FACTURACION_FE_DIR . DS . 'tpl' . DS . 'wgt_documento_listado_anticipos.tpl');
	}
}