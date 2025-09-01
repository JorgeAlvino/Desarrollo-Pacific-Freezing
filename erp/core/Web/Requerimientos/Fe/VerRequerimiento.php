<?php

class Requerimientos_Fe_VerRequerimiento
{
  
  public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');    	
    }
    
    $idRequerimiento = bmgPrm(2);
    $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];

    $tblRequerimiento = new Requerimientos_Ds_Requerimiento();

    $rsRequerimiento = $tblRequerimiento->getRequerimientoCompleto($idRequerimiento, $idEmpresa);

    $volt= new Volt();

    $volt->rsRequerimiento = $rsRequerimiento;
    $volt->test_the_if = true;
    
    sendJson ($volt->render(REQUERIMIENTOS_FE_DIR . DS . 'tpl' . DS . 'ver_requerimiento.tpl'));

  }

}