<?php

	class Documentos_Ds_DcnDocumentoEstado extends Fw_Ds_Ds
	{
		private $tableName = TBL_DCN_DOCUMENTO_ESTADO;
        private $tableId = 'doc_est_id';
        private $tableEstado = 'doc_est_estado';
    
        public function getTable() {
            return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
        }

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function Listado($datos, $q){

			$listaCampos = [
                'doc_est_descripcion' => '_de.doc_est_descripcion'
            ];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_de' => $this->tableName])
				->where('_de.doc_est_estado != :eliminado', ['eliminado' => 'Eliminado'], true);
			
			return $this->params('_de.doc_est_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}