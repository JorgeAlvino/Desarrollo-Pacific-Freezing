<?php

class Asistencia_Fe_ListadoComedor
{
	function __construct()
	{
		$this->months = ['Enero' => 'January', 'Febrero' => 'February', 'Marzo' => 'March', 'Abril' => 'April', 'Mayo' => 'May', 'Junio' => 'June',
						'Julio' => 'July', 'Agosto' => 'August', 'Septiembre' => 'September', 'Octubre' => 'October', 'Noviembre' => 'November','Diciembre' => 'December'];
		$this->meses = ['January' => 'Enero', 'February' => 'Febrero', 'March' => 'Marzo', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Junio',
						'July' => 'Julio', 'August' => 'Agosto', 'September' => 'Septiembre', 'October' => 'Octubre', 'November' => 'Noviembre','December' => 'Diciembre'];
	}
	public function render()
	{
		if(!bmgLogged(FE_USER_SESSION))
		{
			bmgRedirect('/main/login');    	
			
		}  
		
		$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
		
		$volt= new Volt();
    
    /*if($tipoUsuario == 1){
    	
    	$volt->tipoUser = $tipoUsuario;
    	$volt->idLocalidadSession = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
    	
    	//sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'interfaz_comedor_supervisor.tpl'));
    	sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'interfaz_comedor_administrador.tpl'));
    	exit();
    }*/
    
    $inicio = new DateTime('now');
    $inicio->sub(new DateInterval('P1D'));
    $final = new DateTime('now');
    
    $intervalo = new DateInterval('P1D');
	
	$periodo = new DatePeriod($inicio, $intervalo, $final->add(new DateInterval('P1D')));
	
    foreach($periodo as $fecha){
    	
    	$fechas[$this->meses[$fecha->format('F')]] = array_reverse($fechas[$this->meses[$fecha->format('F')]], true);
    	
    	$fechas[$this->meses[$fecha->format('F')]]['_'.$fecha->format('Ymd')] = $fecha->format('d');
    	
    	$fechas[$this->meses[$fecha->format('F')]] = array_reverse($fechas[$this->meses[$fecha->format('F')]], true);
    	
    }
    
    $volt->test_the_if = true;
    $volt->fechas = array_reverse($fechas, true);
    $volt->f_inicio = $inicio->format('c');
    $volt->f_final = $final->sub(new DateInterval('P1D'))->format('c');
    
    $volt->tipoUser = $tipoUsuario;
    
    $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
    
    $volt->idLocalidadSession = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
    
    sendJson ($volt->render(ASISTENCIA_FE_DIR . DS . 'tpl' . DS . 'interfaz_comedor_administrador_nuevo.tpl'));

  }
}