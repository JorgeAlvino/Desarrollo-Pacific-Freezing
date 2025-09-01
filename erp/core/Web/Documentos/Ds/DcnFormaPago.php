 <?php
	
	//Entidad de DB:Webapp Table:ws_dcn_forma_pago

	class Documentos_Ds_DcnFormaPago extends Fw_Ds_Ds
	{
		private $tableName = 'ws_dcn_forma_pago';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}