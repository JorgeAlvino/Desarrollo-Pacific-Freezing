<?php
	
	//Entidad de DB:Webapp Table:ws_usuario_ws_perfil

	class Usuarios_Ds_UsuarioWsConexion extends Fw_Ds_Ds
	{
		private $tableName = TBL_USUARIO_WS_CONEXION;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function eliminarConexion($fd = '')
		{
			if($fd != '')
			{
				return $this->delete('uws_fd = '. $fd);
			}

			return FALSE;
		}
	}