<?php

class Main_Fe_Wgt_ContenidoEditarIncidencia
{
	public function render()
	{
		$idIncidencia = $_POST['idIncidencia'];

		$tblHelpdeskIncidencia = new Helpdesk_Ds_Incidencia();

		$rsIncidencia = $tblHelpdeskIncidencia->getIncidenciaGeneralCreador($idIncidencia);

		$tblCategoria = new Helpdesk_Ds_Categoria();
		$tblTipoAtencion = new Helpdesk_Ds_TipoAtencion();

		$rsCategorias = $tblCategoria->getListaPadreHijo();
		$rsTipoAtencion = $tblTipoAtencion->getAll();

		$volt= new Volt();

		$volt->test_the_if = true;

		$volt->rsIncidencia = $rsIncidencia;
		$volt->rsTipoAtencion = $rsTipoAtencion;
		$volt->rsCategorias = $rsCategorias;
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_incidencia.tpl');
	}
}