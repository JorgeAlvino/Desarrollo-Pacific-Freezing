<?php

	class Tareas_Ds_TareaTag extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tarea_tag';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}