<?php

class Tareas_Fe_Wgt_ContenidoVerTarea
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
            ->joinLeft(array('tat_c' => TBL_TAREA_TIEMPO), 'tat_c.tat_hito = ta.tar_hito_creado',array('hito_creado' => 'tat_c.tat_hito_descripcion','code_color_creado' => 'tat_c.tat_color_code'))
            ->joinLeft(array('tat_a' => TBL_TAREA_TIEMPO), 'tat_a.tat_hito = ta.tar_hito_asignado',array('hito_asignado' => 'tat_a.tat_hito_descripcion','code_color_asignado' => 'tat_a.tat_color_code'))
            ->joinLeft(array('prs' => TBL_PERSONA), 'prs.prs_id = ta.tar_prs_id',array('prs_id','prs_nombres','prs_apellido_paterno','prs_apellido_materno'))
            ->joinLeft(array('prs_' => TBL_PERSONA), 'prs_.prs_id = ta.tar_prs_id_completado',array('prs_id_'=>'prs_.prs_id','prs_nombres_' => 'prs_.prs_nombres','prs_apellido_paterno_' => 'prs_.prs_apellido_paterno','prs_apellido_materno_' => 'prs_.prs_apellido_materno'))
            ->joinLeft(array('md' => TBL_MODULO), 'md.mod_id = ta.tar_mod_id', array('mod_nombre', 'mod_id'))
            ->joinLeft(array('emp' => TBL_EMPRESA), 'emp.emp_id = ta.tar_emp_id', array('emp_nombre', 'emp_id'))
			->joinLeft(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = ta.tar_loc_id', array('loc_nombre', 'loc_id'))
            ->where('ta.tar_id = :id', array('id' => $idTarea), true);
        $sql->prepare();
        
        $rsTarea = $sql->fetchRow();
        
        $doc = new Fw_Ds_Select;
        
        $doc->select()
            ->from(array('doc' => TBL_DCN_DOCUMENTO))
            ->joinLeft(array('tpdoc' => TBL_DCN_TIPO_DOCUMENTO), 'tpdoc.tdo_id = doc.dcu_tdo_id',array('tdo_nombre'))
            ->where('doc.dcu_id = :id', array('id' => $rsTarea['tar_item_id']), true);
        $doc->prepare();
        
        $documento = $doc->fetchRow();
        
        if($rsTarea['tar_estado'] != 1){
        	$rsTarea['tar_estado'] = 'Pendiente';
        }else{
        	$rsTarea['tar_estado'] = 'Completo';
        }
        
        if($rsTarea['tar_tipo'] != 1){
        	$rsTarea['tar_tipo'] = 'Aviso';
        }else{
        	$rsTarea['tar_tipo'] = 'Sistema';
        }
		
		$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
        $rsEmpresaPrincipalCreador = $tblPersonaEmpresa->getEmpresaPrincipal($rsTarea['prs_id']);
        $rsEmpresaPrincipalCompleto = $tblPersonaEmpresa->getEmpresaPrincipal($rsTarea['prs_id_']);
        
        $tblPersonaEmpresaOrganizacion = new Personas_Ds_PersonaEmpresaOrganizacion();
        $rsOrganizacionPrincipalCreador = $tblPersonaEmpresaOrganizacion->getOrganizacionPrincipal($rsTarea['prs_id'], $rsEmpresaPrincipalCreador['id']);
        $rsOrganizacionPrincipalCompleto = $tblPersonaEmpresaOrganizacion->getOrganizacionPrincipal($rsTarea['prs_id_'], $rsEmpresaPrincipalCompleto['id']);
        

		$volt->datos = $rsTarea;
		$volt->documento = $documento;
		
		$volt->rsEmpresaPrincipalCreador = $rsEmpresaPrincipalCreador;
		$volt->rsOrganizacionPrincipalCreador = $rsOrganizacionPrincipalCreador;
		
		$volt->rsEmpresaPrincipalCompleto = $rsEmpresaPrincipalCompleto;
		$volt->rsOrganizacionPrincipalCompleto = $rsOrganizacionPrincipalCompleto;

        return $volt->render(TAREAS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_ver_tarea.tpl');
    }
    
}
