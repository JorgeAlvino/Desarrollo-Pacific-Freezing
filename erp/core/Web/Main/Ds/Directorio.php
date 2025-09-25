<?php

	class Main_Ds_Directorio extends Fw_Ds_Ds
	{
		private $tableName = TBL_DIRECTORIO;
		private $tableId = 'dir_id';
		private $tableEstado = 'dir__edo_id';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$params = json_decode($datos['params']);

			$listaCampos = [
				'dir_id' => '_dir.dir_id',
                'target' => '_dir.dir__dir_id',
                'dir_es_directorio' => '_dir.dir_es_directorio',
                'dir_tiene_hijos' => '_dir.dir_tiene_hijos',
                'dir_nombre' => '_dir.dir_nombre',
                'dir__dir_id' => '_dir.dir__dir_id',
                'dir__edo_id' => '_dir.dir__edo_id',
                'dir_directorio' => '_dir.dir_directorio',
				'createdUtc' => '_dir.dir_fecha_created_',
				'name' => '_dir.dir_nombre',
				'modifiedUtc' => '_dir.dir_fecha_updated_',
				'dir_tamaño' => '_dir.dir_tamaño',
				'extension' => '_dir.dir_extension',
            ];

            $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'persona' => $jsonJoin->persona ?? true,
				'usuario' => $jsonJoin->usuario ?? true,
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_dir' => $this->tableName]);

			if($joins['persona']){ $sql->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _dir.dir__prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno']); }

			if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _dir.dir__usu_id', ['usu_id', 'usu_usuario']); }

            if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _dir.dir__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			$sql->where('_dir.dir__dir_id = :target', ['target' => $params[0]->target ?? 0], true ); 
			
			return $this->paramsNuevo('_dir.dir_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}