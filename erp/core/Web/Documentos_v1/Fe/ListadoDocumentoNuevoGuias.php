<?php

class Documentos_Fe_ListadoDocumentoNuevoGuias
{
    public function render()
    {
        $idDocumento = bmgPrm(2);
        $volt = new Volt();
    	//REEMPLAZADO por GRID en AJAX
    	//$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
    	//$volt->dcGuias = $tbl_guias->getListadoGuiasPorDocumento($idDocumento);
    	
    	$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
    	$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
        $verDocumento = $tblDcnDocumento->verificarVerDocumento($idDocumento);
         
        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
        
		$volt->rsDcnDocumento = $rsDcnDocumento;
        $volt->verDocumento = $verDocumento;
        $volt->rsMisGuias = $tbl_guias->getMisGuias($_SESSION[FE_USER_SESSION]['usu_id'],false);
        
        $volt->SessionSubModulo = 'Listado Documentos Nuevo Guia';
		$volt->SessionModulo = 'Documentos';
        
        sendJson($volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_listado_guias.tpl'));
    }
}