 <?php
	
	//Entidad de DB:Webapp Table:ws_dcn_tipo_pago

	class Documentos_Ds_DcnTipoPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_tipo_pago';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}