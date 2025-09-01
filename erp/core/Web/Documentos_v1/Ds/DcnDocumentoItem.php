<?php

	class Documentos_Ds_DcnDocumentoItem extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_ITEM;
        private $tableId = 'dcu_item_id';
		private $tableEstado = 'dcu_item_estado';

        public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}

        public function Listado($datos, $q){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_di' => $this->tableName])
				->joinLeft(['_cnt' => TBL_CUENTA], '_cnt.cnt_id = _di.dcu_item__cnt_id', ['cnt_id', 'cnt_descripcion', 'cnt_codigo'])
            	->joinLeft(['_ecc' => TBL_EMPRESA_CENTRO_COSTO], '_ecc.ecc_id = _di.dcu_item__ecc_id', ['ecc_id','ecc_codigo', 'ecc_descripcion'])
				->where('_di.dcu_item_estado != :eliminado', ['eliminado' => 'Eliminado'], true);
			
			if ($datos['estado']) {
				$sql->where('_di.dcu_item_estado = :estado', ['estado' => $datos['estado']], true);
			}
			
			if($datos['documento']){

				$sql->where('_di.dcu_item__dcu_id = :documento', ['documento' => $datos['documento']], true);
			}

			return $this->params('_di.dcu_item_id desc', $sql , json_decode($datos['params']) , $listaCampos);

		}

	}