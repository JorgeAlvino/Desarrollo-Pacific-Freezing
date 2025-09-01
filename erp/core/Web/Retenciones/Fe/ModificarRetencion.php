<?php
	
class Retenciones_Fe_ModificarRetencion
{
	public function render()
	{
    $idRetencion = bmgPrm(2);

		$volt= new Volt();
    $volt->test_the_if = true;

    $idsTipoDocumento = [1, 3, 4, 6];

    $tblEmpresas = new Empresas_Ds_Empresa();
    $tblLocalidades = new Main_Ds_Localidad();
    $tblFctRentecion = new Retenciones_Ds_FctComprobanteRetencion();
    $tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

    $rsEmpresas = $tblEmpresas->getLista();
    $rsLocalidades = $tblLocalidades->getAll();
    $rsRetencion = $tblFctRentecion->getRow(['cre_id' => $idRetencion]);
    $rsFctTipoDocumento = $tblFctTipoDocumento->getAll();
    $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();

    $listaTipoDocumentos = [];

    foreach($rsFctTipoDocumento as $item)
    {
    	if(in_array($item['tdd_id'], $idsTipoDocumento))
    	{
    		$listaTipoDocumentos[] = $item;
    	}
    }

    $volt->rsEmpresas = $rsEmpresas;
    $volt->rsLocalidades = $rsLocalidades;    
    $volt->rsRetencion = $rsRetencion;
    $volt->listaTipoDocumentos = $listaTipoDocumentos;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;

		sendJson($volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'modificar_retencion.tpl'));

	}
}