<?php
	
//Entidad de DB:Webapp Table:ws_prp_orden_pago_detalle_archivo

class Programacion_Ds_PrpOrdenPagoDetalleArchivo extends Fw_Ds_Ds
{
	private $tableName = TBL_PRP_ORDEN_PAGO_DETALLE_ARCHIVO;

	function __construct()
	{
		$this->table = $this->tableName;
	}
}