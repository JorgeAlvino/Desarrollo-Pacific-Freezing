 <?php
	
//Entidad de DB:Webapp Table:ws_usuario_tipo

class Usuarios_Ds_UsuarioTipo extends Fw_Ds_Ds
{
	private $tableName = 'ws_usuario_tipo';

	function __construct()
	{
		$this->table = $this->tableName;
	}
}