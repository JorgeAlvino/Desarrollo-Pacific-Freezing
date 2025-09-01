<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_moneda

	class Facturacion_Ds_FctTipoUnidadMedidaComercial extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_UNIDAD_MEDIDA_COMERCIAL;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}