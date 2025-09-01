<?php

class Ventas_Fe_Svc_Directorios
{
	
	public function ViewDirectorio(){
		
		header('Content-Type: application/json');
		
		var_dump(scandir(DATA_DIR . DS . 'comedor'));
		exit();
		
	}
}