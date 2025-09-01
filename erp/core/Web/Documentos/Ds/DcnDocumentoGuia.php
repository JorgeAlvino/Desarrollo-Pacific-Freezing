<?php

//Entidad de DB:Webapp Table:ws_dcn_documento_guia

class Documentos_Ds_DcnDocumentoGuia extends Fw_Ds_Ds
{
    private $tableName = 'ws_dcn_guia_remision';

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    function getListadoGuiasPorDocumento($idDocumento){
    	
    	if($idDocumento!=''){
    	
    		 $sql = new Fw_Ds_Select;
    		 $sql->select()
                    ->from(array('guir' => $this->tableName))
                    ->where('guir.guir_dcu_id = :id', array('id' => intval($idDocumento)), TRUE)
                    ->where('guir_estado = :estado', ['estado' => 1], true);

            $sql->prepare();
            
            $guiasPorDocumento = $sql->fetchAll();
    		
    		return $guiasPorDocumento;
    	}
    	return 0;
    	
    }
    function verificarExistencia($serie,$numero){
    	if($serie!='' && $numero !=''){
    		 $sql = new Fw_Ds_Select;
    		 $sql->select()
                    ->from(array('guir' => $this->tableName))
                    ->where('guir.guir_serie = :serie', array('serie' => $serie), TRUE)
                    ->where('guir.guir_correlativo = :numero', array('numero' => $numero), TRUE)
                    ->where('guir_estado = :estado', ['estado' => 1], true);

            $sql->prepare();
            
            $guia = $sql->fetchRow();
    		
    		return $guia;
    	}
    	return false;
    	
    }
    function getMisGuias($idUsuario,$todas){
    	
    		
    		$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO_GUIA);
    		
    		 $sql = new Fw_Ds_Select;
    		 $sql->select()
                    ->from(array('guir' => $this->tableName))
                    ->where('guir_estado = :estado', ['estado' => 1], true);
            
            if($tipoUsuario != 3 && $tipoUsuario != 8){
            	$sql->where('guir.guir_usu_creator_id = :idUsuario', array('idUsuario' => $idUsuario), TRUE);
            }
            
		/*	if(!$todas){
				$sql->where('guir.guir_dcu_id IS NULL',array(),FALSE);
			}*/	
            $sql->prepare();
            
            $guia = $sql->fetchAll();
    		
    		return $guia;
    	
    }
}