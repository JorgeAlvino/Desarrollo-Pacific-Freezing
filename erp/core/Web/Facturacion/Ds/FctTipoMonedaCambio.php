<?php
	
	//Entidad de DB:Webapp Table:ws_fct_tipo_moneda_cambio

	class Facturacion_Ds_FctTipoMonedaCambio extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_TIPO_MONEDA_CAMBIO;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getTipoCambioActual($idTipoMoneda = 2) // tipo moneda dolar
		{
			if($idTipoMoneda != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(['tc' => $this->tableName])
						->order('tmc_id DESC')
						->limit(0,1);

				$sql->prepare();

				//echo $sql->query();

				$rsTipoMonedaCambio = $sql->fetchRow();

				if($rsTipoMonedaCambio !== FALSE)
				{
					return $rsTipoMonedaCambio['tmc_venta'];
				}
			}

			return '0.00';
		}
		public function getTipoCambioFecha($fecha = '', $idTipoMoneda = 2)
		{
			if($fecha != '' && $idTipoMoneda != '')
			{
				$aryFecha = explode('-', $fecha);

				if(count($aryFecha) == 3 && checkdate($aryFecha[1], $aryFecha[2], $aryFecha[0]))
				{
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from(['tc' => $this->tableName])
							->where('tmc_fecha <= :fecha', ['fecha' => $fecha . ' 00:00:00'], TRUE)
							->order('tmc_id DESC')
							->limit(0,1);

					$sql->prepare();

					$rsTipoCambio = $sql->fetchRow();

					if($rsTipoCambio !== FALSE)
					{
						return $rsTipoCambio['tmc_venta'];
					}
				}
			}

			return '0.00';
		}
		public function tipoCambioFecha($fecha = '', $idTipoMoneda = 2)
		{
			
			if($idTipoMoneda != '')
			{
				$fechaValida= validateDate($fecha,'Y-m-d');
				if($fechaValida !== false){
					
					$sql = new Fw_Ds_Select();

					$sql->select()
							->from(['tc' => $this->tableName])
							->where('DATE(tmc_fecha) <= :fecha', ['fecha' => $fechaValida->format('Y-m-d') ], TRUE)
							->order('tmc_id DESC')
							->limit(0,1);

					$sql->prepare();

					$rsTipoCambio = $sql->fetchRow();

					if($rsTipoCambio !== FALSE)
					{
						return (object) array('tcv'=>$rsTipoCambio['tmc_venta'],
						'tcc'=>$rsTipoCambio['tmc_compra'],
						'tcf'=>new DateTime($rsTipoCambio['tmc_fecha']));
					}
				}
			}

			return false;
		}
	}