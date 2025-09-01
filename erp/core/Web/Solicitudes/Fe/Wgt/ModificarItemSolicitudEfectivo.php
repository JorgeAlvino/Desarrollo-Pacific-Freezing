 <?php

class Solicitudes_Fe_Wgt_ModificarItemSolicitudEfectivo
{
	public function render()
	{
		$idItem = $_POST['idItem'];

		$tblSolicitudEfectivoDetalle = new Solicitudes_Ds_SolSolicitudEfectivoDetalle();
		$tblEmpresaCentroCosto = new Empresas_Ds_EmpresaCentroCosto();
		$tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();

		$itemSolicitudEfectivo = $tblSolicitudEfectivoDetalle->getRow(['sod_id' => $idItem]);
		$rsCentroCosto = $tblEmpresaCentroCosto->getCentroCostoId($itemSolicitudEfectivo['sod_ecc_id']);
		$rsTipoMoneda = $tblFctTipoMoneda->getAll();

		if(count($rsTipoMoneda) > 0)
    {
      foreach($rsTipoMoneda as $key => $item)
      {
        if($item['tim_id'] == $itemSolicitudEfectivo['sod_tim_id'])
        {
          $rsTipoMoneda[$key]['selected'] = 1;
        }
        else
        {
          $rsTipoMoneda[$key]['selected'] = 0; 
        }
      }
    }

		$volt= new Volt();
		$volt->test_the_if = true;

	  $volt->idItem = $idItem;
	  $volt->itemSolicitudEfectivo = $itemSolicitudEfectivo;
	  $volt->rsTipoMoneda = $rsTipoMoneda;	
	  $volt->rsCentroCosto = $rsCentroCosto;	  

	  echo $volt->render(SOLICITUDES_FE_DIR . DS . 'tpl' . DS . 'wgt_modificar_item_solicitud_efectivo.tpl');
	}
}