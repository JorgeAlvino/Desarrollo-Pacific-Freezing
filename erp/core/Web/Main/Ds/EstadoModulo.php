<?php

	class Main_Ds_EstadoModulo extends Fw_Ds_Ds
	{
		private $tableName = TBL_ESTADO_MODULO;
		private $tableId = 'edo_mod_id';
		private $tableEstado = 'edo_mod_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){

			$listaCampos = [];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_em' => $this->tableName])
                ->joinLeft(['_e' => TBL_ESTADO], '_e.edo_id = _em.edo_mod__edo_id')
                ->joinLeft(['_m' => TBL_MODULO], '_m.mod_id = _em.edo_mod__mod_id')
				->where('_em.edo_mod_estado = :estado', ['estado' => 'Activo'], true);

            if($datos['id']){ // Consulta por ID

                 $sql->where('_em.edo_mod_id = :id', ['id' => $datos['id']], true);

            }

            if($datos['estado']) { // Consulta por Estado

                
                    $sql->where('_em.edo_mod__edo_id = :estado', ['estado' => $datos['estado']], true);

            }

            if($datos['modulo']){ // Consulta por Modulo

                    $sql->where('_em.edo_mod__mod_id = :modulo', ['modulo' => $datos['modulo']], true);

            }
			
			return $this->paramsNuevo('_em.edo_mod_id asc', $sql , json_decode($datos['params']) , $listaCampos);
 
		}
	}