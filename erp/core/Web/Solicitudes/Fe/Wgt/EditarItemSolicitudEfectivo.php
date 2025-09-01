 <?php

class Solicitudes_Fe_Wgt_EditarItemSolicitudEfectivo
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$listaDetalleSolicitudEfectivo = $_SESSION['_prepareSolicitudEfectivo']['listaDetalleSolicitudEfectivo'];

		$itemSolicitudEfectivo = [];

		foreach($listaDetalleSolicitudEfectivo as $key => $item)
		{
			if($key == $idItem)
			{
				$itemSolicitudEfectivo = $item;
			}
		}

		if($itemSolicitudEfectivo['centro_costo'] != '')
		{
			$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();

			$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemSolicitudEfectivo['centro_costo']);
		}

		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$rsTipoMoneda = $tblFctTipoMoneda->getAll(['tim_estado' => 1]);

		$volt= new Volt();

	  $volt->test_the_if = true;

	  $volt->idItem = $idItem;
	  $volt->itemSolicitudEfectivo = $itemSolicitudEfectivo;
	  $volt->rsCentroCosto = $rsCentroCosto;
	  $volt->rsTipoMoneda = $rsTipoMoneda;

	  echo $volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'wgt_editar_item_solicitud_efectivo.tpl');

	}
}