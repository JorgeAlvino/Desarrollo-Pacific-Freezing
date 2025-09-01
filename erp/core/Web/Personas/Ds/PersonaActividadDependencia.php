<?php
	
	//Entidad de DB:Webapp Table:ws_persona_actividad_dependencia

	class Personas_Ds_PersonaActividadDependencia extends Fw_Ds_Ds
	{
		private $tableName = 'ws_persona_actividad_dependencia';

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getDependencias($fechaInicio = '', $fechaFin = '')
		{
			$sql = new Fw_Ds_Select();

			$sql->select()
					->from(['pd' => $this->tableName])
					//->where('pd.pac_prs_id = :prs_id', ['prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], TRUE)
					//->where('pa.pac_eliminado = :eliminado', ['eliminado' => 0], TRUE)
					/*->where('(pa.pac_fecha_inicio >= :fecha_inicio AND pa.pac_fecha_inicio <= :fecha_fin) OR (pa.pac_fecha_fin >= :fecha_inicio AND pa.pac_fecha_fin <= :fecha_fin)', ['fecha_inicio' => $fechaInicio->format('Y-m-d'), 'fecha_fin' => $fechaFin->format('Y-m-d')], TRUE)*/
					->where('1');


			$sql->prepare();

			return $sql->fetchAll();
			
			//return [];
		}
	}