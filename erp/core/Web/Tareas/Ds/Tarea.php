<?php

ini_set('memory_limit', '1024M');
// Entidad de DB:Webapp Table: ws_tarea

class Tareas_Ds_Tarea extends Fw_Ds_Ds
{
    private $tableName = TBL_TAREA;

    function __construct()
    {
        $this->table = $this->tableName;
    }

/*    public function crearTareaDocumentoNuevoPorIngresar($idDocumento, $idOrdenPago)
    {
        $dataTarea = [
            'tar_usu_id_para'       => $_SESSION[FE_USER_SESSION]['usu_id'],
            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_INGRESADO),
            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
            'tar_item_id'           => $idDocumento,
            'tar_sub_item_id'       => $idOrdenPago,
            'tar_hito_creado'       => HITO_DOCUMENTO_REGISTRADO,
            'tar_hito_asignado'     => HITO_DOCUMENTO_INGRESADO,
            'tar_numero_tarea'      => $this->getNumeroTarea($_SESSION[FE_USER_SESSION]['usu_id']),
        ];

        $this->insert($dataTarea);
    }

    public function completarTareaDocumentoNuevoPorIngresar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $tarea = $this->getRow([
            'tar_mod_id'        => MOD_SUB_DOCUMENTO,
            'tar_item_id'       => $ordenPago['op_dcu_id'],
            'tar_sub_item_id'   => $idOrdenPago,
            'tar_hito_creado'   => HITO_DOCUMENTO_REGISTRADO,
            'tar_hito_asignado' => HITO_DOCUMENTO_INGRESADO,
            'tar_eliminado'     => 0,
        ]);

        $this->update([
            'tar_estado'            => 1,
            'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
        ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
    }

    public function crearTareaDocumentoNuevoPorAprobar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        $rsSupervisoresUsuario = (new Personas_Ds_PersonaPersona())->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);
        foreach ($rsSupervisoresUsuario as $itemSupervisor) {
            $dataTarea = [
                'tar_usu_id_para'       => $itemSupervisor['usu_id'],
                'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_APROBADO),
                'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                'tar_item_id'           => $ordenPago['op_dcu_id'],
                'tar_sub_item_id'       => $idOrdenPago,
                'tar_hito_creado'       => HITO_DOCUMENTO_INGRESADO,
                'tar_hito_asignado'     => HITO_DOCUMENTO_APROBADO,
                'tar_numero_tarea'      => $this->getNumeroTarea($itemSupervisor['usu_id']),
            ];

            $this->insert($dataTarea);
        }
    }

    public function completarTareaDocumentoNuevoPorAprobar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $tarea = $this->getRow([
            'tar_mod_id'        => MOD_SUB_DOCUMENTO,
            'tar_item_id'       => $ordenPago['op_dcu_id'],
            'tar_sub_item_id'   => $idOrdenPago,
            'tar_hito_creado'   => HITO_DOCUMENTO_INGRESADO,
            'tar_hito_asignado' => HITO_DOCUMENTO_APROBADO,
            'tar_eliminado'     => 0,
        ]);

        $this->update([
            'tar_estado'            => 1,
            'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
        ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
    }

    public function crearTareaDocumentoNuevoPorAprobarAdm($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        $rsAdministradoresPlanta = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, MOD_SUB_DOCUMENTO, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);

        foreach ($rsAdministradoresPlanta as $key => $administradorPlanta) {
            $dataTarea = [
                'tar_usu_id_para'       => $administradorPlanta['usu_id'],
                'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_APROBADO_ADM),
                'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                'tar_item_id'           => $ordenPago['op_dcu_id'],
                'tar_sub_item_id'       => $idOrdenPago,
                'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                'tar_hito_asignado'     => HITO_DOCUMENTO_APROBADO_ADM,
                'tar_numero_tarea'      => $this->getNumeroTarea($administradorPlanta['usu_id']),
            ];

            $this->insert($dataTarea);
        }
    }

    public function completarTareaDocumentoNuevoPorAprobarAdm($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);

        $dataTarea = [
            'tar_mod_id'        => MOD_SUB_DOCUMENTO,
            'tar_item_id'       => $ordenPago['op_dcu_id'],
            'tar_sub_item_id'   => $idOrdenPago,
            'tar_hito_creado'   => HITO_DOCUMENTO_APROBADO,
            'tar_hito_asignado' => HITO_DOCUMENTO_APROBADO_ADM,
            'tar_eliminado'     => 0,
        ];

        $tareas = $this->getAll($dataTarea);

        foreach ($tareas as $key => $tarea) {
            $this->update([
                'tar_estado'            => 1,
                'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
            ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
        }
    }

    public function crearTareaDocumentoNuevoPorVerificar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
            if ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
                $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
                $rsUsuariosContadores = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, MOD_SUB_DOCUMENTO, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_VERIFICADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_VERIFICADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
                $this->crearTareaDocumentoNuevoPorProgramar($idOrdenPago);
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
                $this->crearTareaDocumentoNuevoPorProgramar($idOrdenPago);
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
                if (in_array($rsDcnDocumento['dcu_tdo_id'], [ID_TIPO_DOC_TRIBUTO, ID_TIPO_DOC_PLANILLA])) {
                    $this->crearTareaDocumentoNuevoPorProgramar($idOrdenPago);
                } else {
                    $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
                    $rsUsuariosContadores = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, MOD_SUB_DOCUMENTO, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
                    foreach ($rsUsuariosContadores as $key => $contador) {
                        $dataTarea = [
                            'tar_usu_id_para'       => $contador['usu_id'],
                            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_VERIFICADO),
                            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                            'tar_item_id'           => $ordenPago['op_dcu_id'],
                            'tar_sub_item_id'       => $idOrdenPago,
                            'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                            'tar_hito_asignado'     => HITO_DOCUMENTO_VERIFICADO,
                            'tar_numero_tarea'      => $this->getNumeroTarea($_SESSION[FE_USER_SESSION]['usu_id']),
                        ];

                        $this->insert($dataTarea);
                    }
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_NOTAS) {
            }
        } else {
            //Crear tarea para que sea aprobado adm
            $this->crearTareaDocumentoNuevoPorAprobarAdm($idOrdenPago);
        }
    }

    public function completarTareaDocumentoNuevoPorVerificar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        $dataTarea = [
            'tar_mod_id'        => MOD_SUB_DOCUMENTO,
            'tar_item_id'       => $ordenPago['op_dcu_id'],
            'tar_sub_item_id'   => $idOrdenPago,
            'tar_hito_asignado' => HITO_DOCUMENTO_VERIFICADO,
            'tar_eliminado'     => 0,
        ];

        $dataTarea['tar_hito_creado'] = ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) ? HITO_DOCUMENTO_APROBADO : HITO_DOCUMENTO_APROBADO_ADM;

        $tareas = $this->getAll($dataTarea);

        foreach ($tareas as $key => $tarea) {
            $this->update([
                'tar_estado'            => 1,
                'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
            ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
        }
    }

    public function crearTareaDocumentoNuevoPorProgramar($idOrdenPago)
    {
        $tblDcnDocumento = new Documentos_Ds_DcnDocumento();

        $ordenPago = (array) (new R())->get(TBL_DCN_DOCUMENTO_ORDEN_PAGO, 'op_id', $idOrdenPago);
        $rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        $tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
        $rsUsuariosContadores = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, MOD_SUB_DOCUMENTO, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);

        if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
            if ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_VERIFICADO,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
                if (in_array($rsDcnDocumento['dcu_tdo_id'], [ID_TIPO_DOC_TRIBUTO, ID_TIPO_DOC_PLANILLA])) {
                    foreach ($rsUsuariosContadores as $key => $contador) {
                        $dataTarea = [
                            'tar_usu_id_para'       => $contador['usu_id'],
                            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                            'tar_item_id'           => $ordenPago['op_dcu_id'],
                            'tar_sub_item_id'       => $idOrdenPago,
                            'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO,
                            'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                            'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                        ];

                        $this->insert($dataTarea);
                    }
                } else {
                    foreach ($rsUsuariosContadores as $key => $contador) {
                        $dataTarea = [
                            'tar_usu_id_para'       => $contador['usu_id'],
                            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                            'tar_item_id'           => $ordenPago['op_dcu_id'],
                            'tar_sub_item_id'       => $idOrdenPago,
                            'tar_hito_creado'       => HITO_DOCUMENTO_VERIFICADO,
                            'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                            'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                        ];

                        $this->insert($dataTarea);
                    }
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_NOTAS) {
            }
        } else {
            if ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_VERIFICADO,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO_ADM,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
                foreach ($rsUsuariosContadores as $key => $contador) {
                    $dataTarea = [
                        'tar_usu_id_para'       => $contador['usu_id'],
                        'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                        'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                        'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                        'tar_item_id'           => $ordenPago['op_dcu_id'],
                        'tar_sub_item_id'       => $idOrdenPago,
                        'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO_ADM,
                        'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                        'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                    ];

                    $this->insert($dataTarea);
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
                if (in_array($rsDcnDocumento['dcu_tdo_id'], [ID_TIPO_DOC_TRIBUTO, ID_TIPO_DOC_PLANILLA])) {
                    foreach ($rsUsuariosContadores as $key => $contador) {
                        $dataTarea = [
                            'tar_usu_id_para'       => $contador['usu_id'],
                            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                            'tar_item_id'           => $ordenPago['op_dcu_id'],
                            'tar_sub_item_id'       => $idOrdenPago,
                            'tar_hito_creado'       => HITO_DOCUMENTO_APROBADO_ADM,
                            'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                            'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                        ];

                        $this->insert($dataTarea);
                    }
                } else {
                    foreach ($rsUsuariosContadores as $key => $contador) {
                        $dataTarea = [
                            'tar_usu_id_para'       => $contador['usu_id'],
                            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
                            'tar_fecha_limite'      => $this->getFechaFinalización(HITO_DOCUMENTO_PROGRAMADO),
                            'tar_mod_id'            => MOD_SUB_DOCUMENTO,
                            'tar_item_id'           => $ordenPago['op_dcu_id'],
                            'tar_sub_item_id'       => $idOrdenPago,
                            'tar_hito_creado'       => HITO_DOCUMENTO_VERIFICADO,
                            'tar_hito_asignado'     => HITO_DOCUMENTO_PROGRAMADO,
                            'tar_numero_tarea'      => $this->getNumeroTarea($contador['usu_id']),
                        ];

                        $this->insert($dataTarea);
                    }
                }
            } elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_NOTAS) {
            }
        }
    }

    public function completarTareaDocumentoNuevoPorProgramar($idOrdenPago)
    {
        $ordenPago = (new Documentos_Ds_DcnDocumentoOrdenPago())->getRow(['op_id' => $idOrdenPago]);
        $rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $ordenPago['op_dcu_id']]);

        $dataTarea = [
            'tar_mod_id'        => MOD_SUB_DOCUMENTO,
            'tar_item_id'       => $ordenPago['op_dcu_id'],
            'tar_sub_item_id'   => $idOrdenPago,
            'tar_hito_asignado' => HITO_DOCUMENTO_PROGRAMADO,
            'tar_eliminado'     => 0,
        ];

        $tareas = $this->getAll($dataTarea);

        foreach ($tareas as $key => $tarea) {
            $this->update([
                'tar_estado'            => 1,
                'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s")
            ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
        }
    }
    
    
    */
    
    //----------------------------------------------------------------------------------------------------//
    
 public function crearTarea($item_id = '', $subitem_id = '', $estado = '', $modulo = ''){


    	
    	switch($modulo){
    		case MOD_SUB_DOCUMENTO:
    			$tarea = $this->getRow(['tar_mod_id' => $modulo, 'tar_item_id' => $item_id, 'tar_eliminado' => 0, 'tar_estado' => 0]);
    			
    			
    			$rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $item_id]);
    			
    		break;
    		case MOD_SUB_DOCUMENTO_NUEVO:
    			$tarea = $this->getRow(['tar_mod_id' => $modulo, 'tar_item_id' => $item_id, 'tar_sub_item_id' => $subitem_id, 'tar_eliminado' => 0, 'tar_estado' => 0]);
    			
    			
    			$rsDcnDocumento = (new Documentos_Ds_DcnDocumento())->getRow(['dcu_id' => $item_id]);
    			
    		break;
    		case MOD_SUB_ORDENES_PAGO:
    			$tarea = $this->getRow(['tar_mod_id' => $modulo, 'tar_item_id' => $item_id, 'tar_eliminado' => 0, 'tar_estado' => 0]);
    			
    			$rsPrpOrdenPago = (new Programacion_Ds_PrpOrdenPago())->getRow(['pop_id' => $item_id]);
    			
    		break;
    		case MOD_SUB_LISTADO_FONDOS:
    			$tarea = $this->getRow(['tar_mod_id' => $modulo, 'tar_item_id' => $item_id, 'tar_eliminado' => 0, 'tar_estado' => 0]);
    			
    			$rsFondo = (new Fondos_Ds_Fondo())->getRow(['fon_id' => $item_id]);
    		break;
    		case MOD_SUB_PEDIDO:
    			$tarea = $this->getRow(['tar_mod_id' => $modulo, 'tar_item_id' => $item_id, 'tar_eliminado' => 0, 'tar_estado' => 0]);
    			
    			$rsPedido = (new Pedidos_Ds_Pedido())->getRow(['ped_id' => $item_id]);
    		break;
    		default: break;
    	}
    	
    	        
        $this->update([
            'tar_estado'            => 1,
            'tar_fecha_completado'  => (new DateTime())->format("Y-m-d H:i:s"),
            'tar_prs_id_completado' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
            'tar_hito_asignado'		=> $estado
        ], ['conditions' => 'tar_id = ?', 'bind' => [$tarea['tar_id']]]);
        	
        
        
        $tipo = 1;
        
        //----------------------------------------------- Estados de Documentos Nuevos -------------------------------------------------//
        
        switch($estado){
			case HITO_ORDEN_PAGO_REGISTRADO: 
				$personas = $_SESSION[FE_USER_SESSION]['__persona']['prs_id']; 
			break;
						
			case HITO_ORDEN_PAGO_INGRESADO: 
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);
				
        		if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		
			break;
			
			case HITO_ORDEN_PAGO_APROBADO: 
				if($rsDcnDocumento['dcu_loc_id'] != 1){
        			$rsPersonas= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
        		}else{
        			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
        		}
        		
        		if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
        		$personas = implode(',', $listaPersona);
			break;
			
			case HITO_ORDEN_PAGO_DESAPROBADO: 
				
				$personas = $rsDcnDocumento['dcu_prs_id_propietario'];
        		$tipo = 2;
        		
			break;
			
			case HITO_ORDEN_PAGO_VERIFICADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $key => $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
				$personas = implode(',', $listaPersona);
			break;
			
			case HITO_ORDEN_PAGO_APROBADO_ADM:
				 if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
            		if ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            		}elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            		} elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            		} elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
            			if (in_array($rsDcnDocumento['dcu_tdo_id'], [ID_TIPO_DOC_TRIBUTO, ID_TIPO_DOC_PLANILLA])) {
            				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            				$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            			} else{
            				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			}
            		}
				 }else{
				 	 $rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
				 }

				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $key => $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			break;
			
			case HITO_ORDEN_PAGO_DESAPROBADO_ADM:
				
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 2;
			break;
			
			case HITO_ORDEN_PAGO_PROGRAMADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 1;
			break;
			case HITO_ORDEN_PAGO_REPROGRAMADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 1;
			break;
			case HITO_ORDEN_PAGO_PAGADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 2;
			break;
			
			//----------------------------------------------- Estados de Documentos -------------------------------------------------//
			
			case HITO_DOCUMENTO_REGISTRADO: 
				$personas = $_SESSION[FE_USER_SESSION]['__persona']['prs_id']; 
			break;
						
			case HITO_DOCUMENTO_INGRESADO: 
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);
				
        		if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		
			break;
			
			case HITO_DOCUMENTO_APROBADO: 
				if($rsDcnDocumento['dcu_loc_id'] != 1){
        			$rsPersonas= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
        		}else{
        			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
        		}
        		
        		if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
        		$personas = implode(',', $listaPersona);
			break;
			
			case HITO_DOCUMENTO_DESAPROBADO: 
				
				$personas = $rsDcnDocumento['dcu_prs_id_propietario'];
        		$tipo = 2;
        		
			break;
			
			case HITO_DOCUMENTO_VERIFICADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $key => $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
				$personas = implode(',', $listaPersona);
			break;
			
			case HITO_DOCUMENTO_APROBADO_ADM:
				 if ($rsDcnDocumento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
            		if ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_FINANCIERO) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            		}elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_INTERNO) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            		} elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_SERVICIOS_PUBLICOS) {
            			$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            		} elseif ($rsDcnDocumento['dcu_cdo_id'] == ID_CLASIFICACION_OTROS) {
            			if (in_array($rsDcnDocumento['dcu_tdo_id'], [ID_TIPO_DOC_TRIBUTO, ID_TIPO_DOC_PLANILLA])) {
            				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            				$estado = HITO_ORDEN_PAGO_PROGRAMADO;
            			} else{
            				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            			}
            		}
				 }else{
				 	 $rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
				 }

				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $key => $item) {
                		if($item['usu_prs_id'] != ''){
                    		$listaPersona[] = $item['usu_prs_id'];
                		}
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			break;
			
			case HITO_DOCUMENTO_DESAPROBADO_ADM:
				
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsDcnDocumento['dcu_prs_id_propietario'], MOD_DOCUMENTOS);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 2;
			break;
			
			case HITO_DOCUMENTO_PROGRAMADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 1;
			break;
			case HITO_DOCUMENTO_REPROGRAMADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 1;
			break;
			case HITO_DOCUMENTO_PAGADO:
				
				$rsPersonas = $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_CONTADOR, $modulo, $rsDcnDocumento['dcu_emp_id'], $rsDcnDocumento['dcu_loc_id']);
            
				 if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		$personas = implode(',', $listaPersona);
        		$tipo = 2;
			break;
			
			//----------------------------------------------- Estados de Fondos -------------------------------------------------//
			
			case HITO_FONDO_REGISTRADO:
				
				$personas = $_SESSION[FE_USER_SESSION]['__persona']['prs_id']; 
				
			break;
			
			case HITO_FONDO_INGRESADO:
				
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsFondo['fon_prs_id_creador'], MOD_FONDOS);
				
				if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
 
			break;
			
			case HITO_FONDO_APROBADO:
				
				$rsPersonas= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsFondo['fon_emp_id'], $rsFondo['fon_loc_id']);
				
				if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
				
			break;
			
			case HITO_FONDO_DESAPROBADO:
			
				$personas = $rsFondo['fon_prs_id_creador'];
        		$tipo = 2;
        		
			break;
			
			case HITO_FONDO_EN_PROCESO:
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsFondo['fon_emp_id'], $rsFondo['fon_loc_id']);
				
				if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsFondo['fon_emp_id'], $rsFondo['fon_loc_id']);
        		
        		if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
				$personas = implode(',', $listaPersona);
				
			break;
			
			case HITO_FONDO_COMPLETADO:
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsFondo['fon_emp_id'], $rsFondo['fon_loc_id']);
				
				if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsFondo['fon_emp_id'], $rsFondo['fon_loc_id']);
        		
        		if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
        		
        		$tipo = 2;
				
			break;
			
			case HITO_FONDO_CANCELADO:
				
				$rsPersonas = (new Personas_Ds_PersonaPersona())->getSupervisores($rsFondo['fon_prs_id_creador'], MOD_FONDOS);
				
				if (count($rsPersonas) > 0) {
                	foreach ($rsPersonas as $item) {
                    		$listaPersona[] = $item['prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
        		
        		$tipo = 2;
				
			break;
			
			//----------------------------------------------- Estados de Orden Pago -------------------------------------------------//
			
			case HITO_PROGRAMACION_ORDEN_PAGO_REGISTRADO:
				
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
				
			break;
			
			case HITO_PROGRAMACION_ORDEN_PAGO_INGRESADO:
			
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			
			break;
			
			case HITO_PROGRAMACION_ORDEN_PAGO_APROBADO:
				
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			
			break;
			
			case HITO_PROGRAMACION_ORDEN_PAGO_DESAPROBADO:
				
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			
			break;
			
			case HITO_PROGRAMACION_ORDEN_PAGO_EJECUTADO:
				
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
			
			break;
			
			case HITO_PROGRAMACION_ORDEN_PAGO_PAGADO:
				
				$rsPersonasFinanciero= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_FINANCIERO, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
				
				if (count($rsPersonasFinanciero) > 0) {
                	foreach ($rsPersonasFinanciero as $financiero) {
                    		$listaPersona[] = $financiero['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasGerencial= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_GERENCIAL, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasGerencial) > 0) {
                	foreach ($rsPersonasGerencial as $gerencial) {
                    		$listaPersona[] = $gerencial['usu_prs_id'];
                	}
        		}
				
				$rsPersonasAdministrador= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministrador) > 0) {
                	foreach ($rsPersonasAdministrador as $administrador) {
                    		$listaPersona[] = $administrador['usu_prs_id'];
                	}
        		}
        		
        		$rsPersonasAdministradorPlanta= $this->getUsuariosPersonaTipoModuloEmpresaLocalidad(ID_USUARIO_ADMINISTRADOR_PLANTA, $modulo, $rsPrpOrdenPago['pop_emp_id'], $rsPrpOrdenPago['pop_loc_id']);
        		
        		if (count($rsPersonasAdministradorPlanta) > 0) {
                	foreach ($rsPersonasAdministradorPlanta as $administradorPlanta) {
                    		$listaPersona[] = $administradorPlanta['usu_prs_id'];
                	}
        		}
        		
        		$personas = implode(',', $listaPersona);
        		
        		$tipo = 2;
			
			break;
			
			//----------------------------------------------- Estados de Pedidos -------------------------------------------------//
			
			case HITO_PEDIDO_CREADO:
				
				$personas = $_SESSION[FE_USER_SESSION]['__persona']['prs_id']; 
				
			break;
			
			case HITO_PEDIDO_INGRESADO:
				
				$rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $rsPedido['ped_usu_id_creador']]);
				
				$rsSupervisores = (new Personas_Ds_PersonaPersona())->getSupervisores($rsUsuario['usu_prs_id'], MOD_PEDIDOS);
				
				if (count($rsSupervisores) > 0) {
                	foreach ($rsSupervisores as $supervisor) {
                    		$listaPersona[] = $supervisor['prs_id'];
                	}
        		}
        		
        		$listaPersona[] = $rsUsuario['usu_prs_id'];
        		
        		$personas = implode(',', $listaPersona);
				
			break;
			
			case HITO_PEDIDO_APROBADO:
				
				$rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $rsPedido['ped_usu_id_creador']]);
				
				$rsSupervisores = (new Personas_Ds_PersonaPersona())->getSupervisores($rsUsuario['usu_prs_id'], MOD_PEDIDOS);
				
				if (count($rsSupervisores) > 0) {
                	foreach ($rsSupervisores as $supervisor) {
                    		$listaPersona[] = $supervisor['prs_id'];
                	}
        		}
        		
        		$listaPersona[] = $rsUsuario['usu_prs_id'];
        		
        		$personas = implode(',', $listaPersona);
				
			break;
			case HITO_PEDIDO_ATENDIENDO:
				
				$rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $rsPedido['ped_usu_id_creador']]);
				
				$personas = $rsUsuario['usu_prs_id'];
				
			break;
			
			case HITO_PEDIDO_ATENDIDO:
				
				$rsUsuario = (new Usuarios_Ds_Usuario())->getRow(['usu_id' => $rsPedido['ped_usu_id_creador']]);
				
				$rsSupervisores = (new Personas_Ds_PersonaPersona())->getSupervisores($rsUsuario['usu_prs_id'], MOD_PEDIDOS);
				
				if (count($rsSupervisores) > 0) {
                	foreach ($rsSupervisores as $supervisor) {
                    		$listaPersona[] = $supervisor['prs_id'];
                	}
        		}
        		
        		$listaPersona[] = $rsUsuario['usu_prs_id'];
        		
        		$personas = implode(',', $listaPersona);
				
				$tipo = 2;
			break;
			
			default: 
						
			break;
        	
        }
        
	       	$dataTarea = [
	        	'tar_prs_id'    		=> $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
	            'tar_prs_id_para'       => $personas,
	            'tar_fecha_registro'    => (new DateTime())->format("Y-m-d H:i:s"),
	            'tar_fecha_limite'      => $this->getFechaFinalización($estado),
	            'tar_mod_id'            => $modulo,
	            'tar_item_id'           => $item_id,
	            'tar_emp_id'			=> $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'],
	            'tar_loc_id'			=> $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'],
	            'tar_tipo'				=> $tipo,
	            'tar_hito_creado'       => $estado
	        ];
	        
	        if($subitem_id != ''){
	        	$dataTarea['tar_sub_item_id'] = $subitem_id;
	        }
    	
    		if($tipo == 2){
    			$dataTarea['tar_estado'] = 1;
    			$dataTarea['tar_fecha_completado'] = (new DateTime())->format("Y-m-d H:i:s");
    			$dataTarea['tar_prs_id_completado'] = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
    			$dataTarea['tar_hito_asignado'] = $estado;
    		}
    		
    		$this->insert($dataTarea);
    	 
    }

    
    

    public function getListadoTareasPropio($params = '',$post = '')
    {
         $listaCampos =    [
            'idtarea'       => 'ta.tar_id',
            'empresa'		=> 'ta.tar_emp_id',
            'localidad'		=> 'ta.tar_loc_id',
            'f_creacion'    => 'ta.tar_fecha_registro',
            'f_vencido'     => 'ta.tar_fecha_limite',
            'f_completo'    => 'ta.tar_fecha_completado',
            'idTarea'   	=> 'ta.tar_id',
            'idTareaItem'   => 'ta.tar_item_id',
            'idTareaSubItem'=> 'ta.tar_sub_item_id'
        ]; 

         $listaOperadores =    [
            'eq'                => ['expr' => '%s = :%s', 'val' => '%s'],
            'neq'               => ['expr' => '%s != :%s', 'val' => '%s'],
            'isnull'            => ['expr' => '%s IS NULL', 'val' => '%s'],
            'isnotnull'         => ['expr' => '%s IS NOT NULL', 'val' => '%s'],
            'lt'                => ['expr' => '%s < :%s', 'val' => '%s'],
            'lte'               => ['expr' => '%s <= :%s', 'val' => '%s'],
            'gt'                => ['expr' => '%s > :%s', 'val' => '%s'],
            'gte'               => ['expr' => '%s >= :%s', 'val' => '%s'],
            'startswith'        => ['expr' => '%s LIKE :%s', 'val' => '%s%%'],
            'endswith'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s'],
            'contains'          => ['expr' => '%s LIKE :%s', 'val' => '%%%s%%'],
            'doesnotcontain'    => ['expr' => '%s NOT LIKE :%s', 'val' => '%%%s%%'],
            'isempty'           => ['expr' => 'TRIM(%s) IS NULL', 'val' => ''],
            'isnotempty'        => ['expr' => 'TRIM(%s) IS NOT NULL', 'val' => '']
        ];
        
        $modulos = [];
        $estado = [];
        
        
        
        $sql = new Fw_Ds_Select();

         $sql->select()
            ->from(array('ta' => $this->tableName))
            ->joinLeft(array('tat_c' => TBL_TAREA_TIEMPO), 'tat_c.tat_hito = ta.tar_hito_creado',array('hito_creado' => 'tat_c.tat_hito_descripcion','code_color_creado' => 'tat_c.tat_color_code'))
            ->joinLeft(array('tat_a' => TBL_TAREA_TIEMPO), 'tat_a.tat_hito = ta.tar_hito_asignado',array('hito_asignado' => 'tat_a.tat_hito_descripcion','code_color_asignado' => 'tat_a.tat_color_code'))
            ->joinLeft(array('prs' => TBL_PERSONA), 'prs.prs_id = ta.tar_prs_id',array('prs_id','prs_nombres','prs_apellido_paterno','prs_apellido_materno'))
            ->joinLeft(array('emp' => TBL_EMPRESA), 'emp.emp_id = ta.tar_emp_id', array('emp_nombre', 'emp_id'))
			->joinLeft(array('loc' => TBL_LOCALIDAD), 'loc.loc_id = ta.tar_loc_id', array('loc_nombre', 'loc_id'))
			->where('YEAR(tar_fecha_created_) = 2024', [], false);
            
            
            if($params[0]->_checkDocumentoNuevo != false || $params[0]->_checkFondo != false || $params[0]->_checkOrdenPago != false || $params[0]->_checkDocumento != false || $params[0]->_checkAviso != false || $params[0]->_checkPedido != false){
        	
	        	if($params[0]->_checkDocumentoNuevo != false){
	        		$modulos[] = MOD_SUB_DOCUMENTO_NUEVO;
	        	}
	         
	        	if($params[0]->_checkFondo != false){
	         		$modulos[] = MOD_SUB_LISTADO_FONDOS;
	        	}
	         
	        	if($params[0]->_checkOrdenPago != false){
	         		$modulos[] = MOD_SUB_ORDENES_PAGO;
	        	}
	        	if($params[0]->_checkDocumento != false){
	         		$modulos[] = MOD_SUB_DOCUMENTO;
	        	}
	        	if($params[0]->_checkAviso != false){
	         		$modulos[] = MOD_LISTADO_TAREAS;
	        	}
	        	if($params[0]->_checkPedido != false){
	         		$modulos[] = MOD_SUB_PEDIDO;
	        	}
	        	
        		$sql->where('ta.tar_mod_id in ('.implode(', ',$modulos).')',array(),false);
        	}
        	
     
	        if($params[0]->_checkPendiente != false){
	        	$estado[] = 0;
	        }
	        
	        if($params[0]->_checkCompleto != false){
	        	$estado[] = 1;
	        }
	        
	        if(implode(',',$estado) != ''){
	        
			$sql->where('ta.tar_estado in ('.implode(', ',$estado).')',array(),false);
			
	        }
	        
	        if($params[0]->_checkTag != ''){
	        	$sql->where( 'ta.tar_tags like "%,'.$params[0]->_checkTag.',%" or 
            			  ta.tar_tags like "'.$params[0]->_checkTag.',%" or
            			  ta.tar_tags like "%,'.$params[0]->_checkTag.'" or
            			  ta.tar_tags like "'.$params[0]->_checkTag.'"', array(),false);
	        }
	        
	        if($params[0]->_checkImportante != false){
	        	
	        	$sql->where('ta.tar_star = 1', array(), false);
	        }
	        
	        if($params[0]->_checkEliminado != false){
	        	$sql->where('ta.tar_eliminado = 1', array(), false);
	        }else{
	        	$sql->where('ta.tar_eliminado = 0', array(), false);
	        }
            
            if($_SESSION[FE_USER_SESSION]['__persona']['prs_id'] != 1){
            
            	$sql->where( 'ta.tar_prs_id_para like "%,'.$_SESSION[FE_USER_SESSION]['__persona']['prs_id'].',%" or 
            			  ta.tar_prs_id_para like "'.$_SESSION[FE_USER_SESSION]['__persona']['prs_id'].',%" or
            			  ta.tar_prs_id_para like "%,'.$_SESSION[FE_USER_SESSION]['__persona']['prs_id'].'" or
            			  ta.tar_prs_id_para like "'.$_SESSION[FE_USER_SESSION]['__persona']['prs_id'].'"', array(),false);
            }
            

        $order = 'tar_fecha_created_ DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y órdenes según envío del kendo
        {
        	if (is_object($params[0]->filter)) {
        		if (count($params[0]->filter->filters) <= 2) {
        			$where = [];
        			$valWhere = [];
        			foreach ($params[0]->filter->filters as $key => $filter) {
        				if (count($filter->filters) == 2) {
        					$iWhere = [];
        					$iValWhere = [];
        					foreach ($filter->filters as $iKey => $iFilter) {
        						if ($iFilter->field == 'f_creacion') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_vencido') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} else {
        							$iValFilter = $iFilter->value;
        						}
        						$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
        						$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
        					}
        					$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
        					$sql->where($iExpWhere, $iValWhere, TRUE);
        				} else {
        					if ($filter->field == 'f_creacion') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_vencido') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$valFilter = $filter->value;
        							}
        					} else {
        						$valFilter = $filter->value;
        					}
        					$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
        					$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
        				}
        			}
        			$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
        			$sql->where($expWhere, $valWhere, TRUE);
        		} else {
        			$where = [];
        			$valWhere = [];
        			foreach ($params[0]->filter->filters as $key => $filter) {
        				if (count($filter->filters) == 2) {
        					$iWhere = [];
        					$iValWhere = [];
        					foreach ($filter->filters as $iKey => $iFilter) {
        						if ($iFilter->field == 'f_creacion') // Excepción para campo del tipo fecha
        						{
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$iValFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} elseif ($iFilter->field == 'f_vencido') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						}elseif ($iFilter->field == 'f_completo') {
        							if ($iFilter->value != '') {
        								$fechaFiltro = new DateTime($iFilter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$iValFilter = $iFilter->value;
        							}
        						} else {
        							$iValFilter = $iFilter->value;
        						}
        						$iWhere[] = sprintf($listaOperadores[$iFilter->operator]['expr'], $listaCampos[$iFilter->field], $iFilter->field . $iKey);
        						$iValWhere[$iFilter->field . $iKey] = sprintf($listaOperadores[$iFilter->operator]['val'], $iValFilter);
        					}
        					$iExpWhere = implode(' ' . $filter->logic . ' ', $iWhere);
        					$sql->where($iExpWhere, $iValWhere, TRUE);
        				} else {
        					if ($filter->field == 'f_creacion') // Excepción para campo del tipo fecha
        					{
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					} elseif ($filter->field == 'f_vencido') {
        						if ($filter->value != '') {
        							$fechaFiltro = new DateTime($filter->value);
        							$fechaFiltro->sub(new DateInterval('PT5H'));
        							$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        						} else {
        							$valFilter = $filter->value;
        						}
        					}elseif ($filter->field == 'f_completo') {
        							if ($filter->value != '') {
        								$fechaFiltro = new DateTime($filter->value);
        								$fechaFiltro->sub(new DateInterval('PT5H'));
        								$valFilter = $fechaFiltro->format('Y-m-d H:i:s');
        							} else {
        								$valFilter = $filter->value;
        							}
        					} else {
        						$valFilter = $filter->value;
        					}
        					$where[] = sprintf($listaOperadores[$filter->operator]['expr'], $listaCampos[$filter->field], $filter->field . $key);
        					$valWhere[$filter->field . $key] = sprintf($listaOperadores[$filter->operator]['val'], $valFilter);
        				}
        			}
        			$expWhere = implode(' ' . $params[0]->filter->logic . ' ', $where);
        			$sql->where($expWhere, $valWhere, TRUE);
        		}
        	}
        	if (is_array($params[0]->sort)) {
        		$orders = [];
        		foreach ($params[0]->sort as $sort) {
        			$orders[] = $listaCampos[$sort->field] . ' ' . $sort->dir;
        		}
        		if (count($orders) > 0) {
        			$sql->order(implode(', ', $orders));
        		} else {
        			$sql->order($order);
        		}
        	} else {
        		$sql->order($order);
        	}
        } else {
        	$sql->order($order);
        }

        $sql->prepare();

        $TotalRegistros = count($sql->fetchAll());

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getFechaFinalización($hito)
    {
        $tiempos = (array) (new R())->get('ws_tarea_tiempo', 'tat_hito', $hito);

        $tiempos = explode(":", $tiempos['tat_horas']);

        $date = new DateTime();
        $date->modify('+' . $tiempos[0] . ' hours');
        $date->modify('+' . $tiempos[1] . ' minute');
        $date->modify('+' . $tiempos[2] . ' second');

        return $date->format("Y-m-d H:i:s");
    }

    public function getNumeroTarea($user)
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('ta' => $this->tableName), array('tar_numero_tarea'))
            ->where('ta.tar_eliminado = :eliminado', array('eliminado' => 0), true)
            ->where('ta.tar_usu_id_para = :idusuariopara', array('idusuariopara' => $user), true)
            ->order('ta.tar_numero_tarea DESC');

        $sql->prepare();

        return ($sql->fetchRow())['tar_numero_tarea'] + 1;
    }

    public function getUsuariosPersonaTipoModuloEmpresaLocalidad($tipo, $modulo, $empresa, $localidad)
    {
            
        if ($tipo != '' && $modulo != '' && $empresa != '' && $localidad != '') {
        	
            $sql = new Fw_Ds_Select();

        	$sql->select()
            	->from(array('uelmp' => TBL_UELMP),array('uelmp_usu_id'))
            	->joinLeft(array('us' => TBL_USUARIO), 'uelmp.uelmp_usu_id = us.usu_id',array('usu_prs_id'))
            	->joinLeft(array('em' => TBL_EMPRESA), 'uelmp.uelmp_emp_id = em.emp_id')
            	->joinLeft(array('lo' => TBL_LOCALIDAD), 'uelmp.uelmp_loc_id = lo.loc_id')
            	->joinLeft(array('mo' => TBL_MODULO), 'uelmp.uelmp_mod_id = mo.mod_id')
            	->where('em.emp_id = :empresa',array('empresa' => $empresa),true)
            	->where('lo.loc_id = :localidad', array('localidad' => $localidad),true)
            	->where('mo.mod_id = :modulo', array('modulo' => $modulo),true)
            	->where('uelmp.uelmp_permiso = :permiso', array('permiso' => $tipo),true);

            $sql->prepare();

            return $sql->fetchAll();
        }

        return [];
    }
}
