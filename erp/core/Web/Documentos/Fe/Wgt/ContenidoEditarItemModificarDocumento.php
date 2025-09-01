 <?php

class Documentos_Fe_Wgt_ContenidoEditarItemModificarDocumento
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$tblDcnDocumentoDetalle = new Documentos_Ds_DcnDocumentoDetalle();

		$itemDocumento = $tblDcnDocumentoDetalle->getRow(['ddd_id' => $idItem]);

		$volt= new Volt();
		$volt->test_the_if = true;

		$volt->idItem = $idItem;
		$volt->itemDocumento = $itemDocumento;

		echo $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_item_modificar_documento.tpl');
	}
}