 <?php
	
//Entidad de DB:Webapp Table:ws_orden_pago_accion

class Documentos_Ds_DcnDocumentoOrdenPagoAccion extends Fw_Ds_Ds
{
	private $tableName = 'ws_orden_pago_accion';

	function __construct()
	{
		$this->table = $this->tableName;
	}

}