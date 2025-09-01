<?php
	
	//Entidad de DB:Webapp Table:ws_fct_codigo_producto_sunat

	class Facturacion_Ds_FctCodigoProductoSunat extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_CODIGO_PRODUCTO_SUNAT;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getlistaCodigos($valor = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['cs' => TBL_FCT_CODIGO_PRODUCTO_SUNAT])
					->where('cps_estado = :estado',['estado' => 0], TRUE);
			
			if($valor != '')
			{
				$sql->where("CONCAT_WS(' ',cps_codigo_producto, cps_producto) LIKE :valor", array('valor' => '%'.$valor.'%'), TRUE);
			}

			$sql->prepare();
			//echo $sql->query();
			$rsCodigos = $sql->fetchAll();

			$rsFormated = [];

			if($rsCodigos !== FALSE)
			{
				foreach($rsCodigos as $item)
				{
					$codigoDescripcion = $item['cps_codigo_producto'] . ': ' . $item['cps_producto'];

					$rsFormated[] = ['id' => $item['cps_id'],
													 'codigo' => $item['cps_codigo_producto'],
													 'descripcion' => $item['cps_producto'],
													 'codigo_descripcion' => $codigoDescripcion
													];
				}
			}

			return $rsFormated;

		}
	}