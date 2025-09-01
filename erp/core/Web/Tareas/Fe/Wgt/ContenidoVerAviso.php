<?php

class Tareas_Fe_Wgt_ContenidoVerAviso
{
    public function render()
    {
        $volt = new Volt();

        $idTarea = $_POST['idTarea'];
        
        $tblTarea = new Tareas_Ds_Tarea();
        $tblUsuario = new Usuarios_Ds_Usuario();
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
        
        
    	$sql = new Fw_Ds_Select;
		
		$sql->select()
            ->from(array('ta' => TBL_TAREA))
            ->joinLeft(array('prs' => TBL_PERSONA), 'prs.prs_id = ta.tar_prs_id',array('prs_id','prs_nombres','prs_apellido_paterno','prs_apellido_materno'))
            ->joinLeft(array('tara_' => TBL_TAREA_ARCHIVO_ADJUNTO), 'tara_.tara_tar_id = ta.tar_id')
            ->where('ta.tar_id = :id', array('id' => $idTarea), true);
        $sql->prepare();
        
        $rsTarea = $sql->fetchRow();
        
        if($rsTarea['tar_estado'] == 0){
        	
        	$tblTarea->update([
            	'tar_estado'            => 1,
            	'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
        		], ['conditions' => 'tar_id = ?', 'bind' => $idTarea]);

        }
        
        $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $rsEmpresaPrincipal = $tblPersonaEmpresa->getEmpresaPrincipal($rsTarea['tar_prs_id']);
        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $rsOrganizacionPrincipal = $tblPersonaEmpresaOrganizacion->getOrganizacionPrincipal($rsTarea['tar_prs_id'], $rsEmpresaPrincipal['id']);
		
		$volt->datos = $rsTarea;
		$volt->rsEmpresaPrincipal = $rsEmpresaPrincipal;
		$volt->rsOrganizacionPrincipal = $rsOrganizacionPrincipal;

        return $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_aviso.tpl');
    }
    
}
