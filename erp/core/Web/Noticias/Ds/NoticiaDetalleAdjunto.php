<?php
	
	//Entidad de DB:Webapp Table:ws_noticia_detalle_adjunto

	class Noticias_Ds_NoticiaDetalleAdjunto extends Fw_Ds_Ds
	{
		private $tableName = 'ws_noticia_detalle_adjunto';

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}