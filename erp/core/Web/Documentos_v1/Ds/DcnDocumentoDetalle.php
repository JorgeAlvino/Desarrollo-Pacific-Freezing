<?php
	
	//Entidad de DB:Webapp Table:ws_dcn_documento_detalle

	class Documentos_Ds_DcnDocumentoDetalle extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_DETALLE;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getDocumentoItems($idDocumento = '')
		{
			if($idDocumento != '')
			{
				$sql = new Fw_Ds_Select();

				$sql->select()
						->from(array('dd' => $this->tableName), array('ddd_id', 'ddd_movilidad_fecha_gasto', 'ddd_movilidad_motivo_desplazamiento', 'ddd_movilidad_destino', 'ddd_movilidad_importe_gastado'))
						->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'dd.ddd_dcu_id = do.dcu_id', array('dcu_id', 'dcu_fod_id'))
						->where('dd.ddd_dcu_id = :documento', ['documento' => $idDocumento], true)
						->where('dd.ddd_eliminado = :eliminado', ['eliminado' => 0], true)
						->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], true);

				$sql->prepare();

				return $sql->fetchAll();
			}

			return [];
		}

		public function getGastosMovilidadPorDia($fechaGasto = '', $idDocument = '')
		{
			if($fechaGasto != '')
			{
				$sql = new Fw_Ds_Select;

				$sql->select()
						->from(array('dd' => $this->tableName), array('ddd_movilidad_fecha_gasto', 'ddd_id_maximo' => 'MAX(dd.ddd_id)', 'ddd_movilidad_importe_gastado_dia' => 'SUM(dd.ddd_movilidad_importe_gastado)'))
						->where('dd.ddd_movilidad_fecha_gasto = :fecha_gasto', ['fecha_gasto' => $fechaGasto], true)
						->where('dd.ddd_dcu_id = :id', ['id' => $idDocument], true)
						->where('dd.ddd_eliminado = :eliminado', ['eliminado' => 0], true)
						->group('dd.ddd_movilidad_fecha_gasto');

				$sql->prepare();

				$recorSet = $sql->fetchRow();

				return $recorSet;
				
			}

			return 0;
		}
		
		public function getGastosMovilidadPorPlanilla($idDocumento = '')
		{
			if($idDocumento != '')
			{
				$sql = new Fw_Ds_Select;

				$sql->select()
						->from(array('dd' => $this->tableName), array('sumatoria' => 'SUM(dd.ddd_movilidad_importe_gastado)'))
						->where('dd.ddd_dcu_id = :iddocumento', ['iddocumento' => $idDocumento], true)
						->where('dd.ddd_eliminado = :eliminado', ['eliminado' => 0], true);

				$sql->prepare();

				$recorSet = $sql->fetchRow();

				return $recorSet;
			}

			return 0;
		}
	}