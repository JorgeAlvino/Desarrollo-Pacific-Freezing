<?php

	class Transportes_Ds_TransporteMapImage extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_MAP_IMAGE;
		
		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getMapImage($id = ''){
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_map_img' => $this->tableName])
				->joinLeft(['_map_area' => TBL_TRANSPORTE_MAP_AREA], '_map_area.tran_map_area__map_img_id = _map_img.tran_map_img_id');
				
			$sql->prepare();
			
			return $sql->fetchAll();
		}
		
	}