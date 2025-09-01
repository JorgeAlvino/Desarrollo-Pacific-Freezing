<?php
	
	//Entidad de DB:Webapp Table:ws_servicio_calificacion

	class Pedidos_Ds_ServicioCalificacion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_servicio_calificacion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}