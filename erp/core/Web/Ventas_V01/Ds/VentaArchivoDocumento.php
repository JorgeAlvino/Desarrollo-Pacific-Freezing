<?php

	class Ventas_Ds_VentaArchivoDocumento extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_ARCHIVO_DOCUMENTO;
        private $tableId = 'ven_arc_doc_id';
		private $tableEstado = 'ven_arc_doc_estado';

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
				->from(['_vad' => $this->tableName])
				->where('_vad.ven_arc_doc_estado != :eliminado', ['eliminado' => 'Eliminado'], true);

			//$sql->where('_vad.ven_arc_doc__ven_arc_id = :archivo', ['archivo' => ($datos['archivo']) ? $datos['archivo'] : 0], true);

			($datos['archivo']) ? $sql->where('_vad.ven_arc_doc__ven_arc_id = :archivo', ['archivo' =>  $datos['archivo']], true) : '';

			($datos['id']) ? $sql->where('_vad.ven_arc_doc_id = :id', ['id' =>  $datos['id']], true) : '';

			if($q){

				$sql->where('_vad.ven_arc_doc_descripcion "%'. $q .'%"', [], false);
			}
			
			return $this->params('_vad.ven_arc_doc_id asc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}