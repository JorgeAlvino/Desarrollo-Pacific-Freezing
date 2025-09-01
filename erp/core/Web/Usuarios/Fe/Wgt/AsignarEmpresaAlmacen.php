<?php

class Usuarios_Fe_Wgt_AsignarEmpresaAlmacen
{
	public function render()
	{
		$idUsuario = $_POST['idUsuario'];
		$idPersona = $_POST['idPersona'];
    $idEmpresaPrincipal = 0;
		
    $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
    $rsPersonaEmpresas = $tblPersonaEmpresa->getPersonaEmpresas($idPersona);

    $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
    $rsPersonaOrganizaciones = $tblPersonaEmpresaOrganizacion->getPersonaOrganizaciones($idPersona);
    
    $tblEmpresa = new Empresas_Ds_Empresa();
    $rsEmpresasOrganizaciones = $tblEmpresa->getEmpresasOrganizaciones();

    if($rsEmpresasOrganizaciones !== FALSE)
    {
      foreach($rsEmpresasOrganizaciones as $oKey => $oVal)
      {
        if($rsPersonaEmpresas !== FALSE)
        {
          foreach($rsPersonaEmpresas as $pKey => $pVal)
          {
            if($oVal['id'] == $pVal['id_empresa'])
            {
              $rsEmpresasOrganizaciones[$oKey]['checked'] = 1;
              $rsEmpresasOrganizaciones[$oKey]['principal'] = $pVal['principal'];
            }
            
            
            if($pVal['principal'] == '1')
            {
              $idEmpresaPrincipal = $pVal['id_empresa'];
            }
          }
        }
      
        if(is_array($oVal['almacenes']))
        {
          foreach ($oVal['almacenes'] as $aKey => $aVal)
          {
            if($rsPersonaOrganizaciones !== FALSE)
            {
              foreach($rsPersonaOrganizaciones as $lKey => $lVal)
              {
                if($aVal['id'] == $lVal['id_organizacion'])
                {
                  $rsEmpresasOrganizaciones[$oKey]['almacenes'][$aKey]['checked'] = 1;
                  $rsEmpresasOrganizaciones[$oKey]['almacenes'][$aKey]['tipo'] = $lVal['tipo'];                  

                  if($lVal['almacenero'] == 1)
                  {
                    $rsEmpresasOrganizaciones[$oKey]['almacenes'][$aKey]['almacenero'] = 1;
                  }
                }
                
              }
            }
          }
        }
      }
    }

    //var_dump($rsEmpresasOrganizaciones);

    $volt= new Volt();

    $volt->idPersona = $idPersona;
    $volt->idUsuario = $idUsuario;
    $volt->idEmpresaPrincipal = $idEmpresaPrincipal;

    $volt->rsPerfiles = $rsPerfiles;
    $volt->rsEmpresasOrganizaciones = $rsEmpresasOrganizaciones;

    $volt->test_the_if = true;

	  echo $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_asignar_empresa_almacen.tpl');

	}
}