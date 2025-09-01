<?php

	class Transportes_Ds_TransporteConductorFileAdjunto extends Fw_Ds_Ds
	{
		private $tableName = TBL_TRANSPORTE_CONDUCTOR_FILE_ADJUNTO;

		function __construct()
		{
			$this->table = $this->tableName;
		}
	}