<?php
	
	//Entidad de DB:Webapp Table:ws_noticia_detalle_adjunto

	class Tareas_Ds_TareaArchivoAdjunto extends Fw_Ds_Ds
	{
		private $tableName = 'ws_tarea_archivo_adjunto';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}