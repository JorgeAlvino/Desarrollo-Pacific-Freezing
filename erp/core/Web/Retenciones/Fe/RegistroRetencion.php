<?php
	
class Retenciones_Fe_RegistroRetencion
{
	public function render()
	{	
		$volt= new Volt();
    $volt->test_the_if = true;

    $idsTipoDocumento = [1, 3, 4, 6];

    $rsRetencion = $_SESSION['_prepareRetencion']['cabecera'];

    //$tblEmpresas = new Empresas_Ds_Empresa();
    $tblEmpresa = new Personas_Ds_PersonaEmpresa();
    $tblLocalidades = new Main_Ds_Localidad();
    $tblFctTipoDocumento = new Facturacion_Ds_FctTipoDocumento();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

    //$rsEmpresas = $tblEmpresas->getLista();
    $rsEmpresas = $tblEmpresa->getEmpresasEntornoTrabajoPersona();

    if($rsRetencion['id_empresa'] != '')
    {
      $idEmpresaSeleccionada = $rsRetencion['id_empresa'];
    }
    else
    {
      $idEmpresaSeleccionada = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];      
    }

    $rsLocalidades = $tblLocalidades->getAll();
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
    $volt->idEmpresaSeleccionada = $idEmpresaSeleccionada;
    $volt->rsLocalidades = $rsLocalidades;
    $volt->listaTipoDocumentos = $listaTipoDocumentos;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsRetencion = $rsRetencion;

		sendJson($volt->render(RETENCIONES_FE_DIR . DS . 'tpl' . DS . 'registro_retencion.tpl'));

	}
}