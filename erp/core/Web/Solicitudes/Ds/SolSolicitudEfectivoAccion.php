<?php
	
	//Entidad de DB:Webapp Table:ws_sol_solicitud_efectivo_accion

	class Solicitudes_Ds_SolSolicitudEfectivoAccion extends Fw_Ds_Ds
	{
		private $tableName = 'ws_sol_solicitud_efectivo_accion';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}