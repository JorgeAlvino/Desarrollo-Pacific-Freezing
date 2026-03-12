<?php

//Entidad de DB:Webapp Table:ws_dcn_documento

class Documentos_Ds_DcnDocumento extends Fw_Ds_Ds
{
    private $tableName = 'ws_dcn_documento';
    private $tableId = 'dcu_id';
    private $tableEstado = 'dcu_estado';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getListadoDocumentosPendientes($idUsuario)
    {
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblPersonaPersona = new Personas_Ds_PersonaPersona();

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
            }

            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* POR INGRESAR (ACCIÓN QUE DEBO HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id'))
                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_REGISTRADO), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPorIngresar = $sql->fetchAll();

                foreach ($itemsPorIngresar as $item) {
                    $total['DOCUMENTOS_POR_INGRESAR'][] = $item['dcu_id'];
                }

                /* SI SOY SUPERVISOR */
                if (!empty($rsPersonaUsuario)) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    /* POR APROBAR (ACCIÓN QUE DEBO HACER)*/
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id'))
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO), TRUE)
                        ->where('dcu_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                    $sql->prepare();
                    $itemsPorAprobar = $sql->fetchAll();

                    foreach ($itemsPorAprobar as $item) {
                        $total['DOCUMENTOS_POR_APROBAR'][] = $item['dcu_id'];
                    }
                } else {
                    /* PENDIENTES POR APROBAR (ACCIÓN QUE MI SUPERVISOR DEBE HACER) */
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id'))
                        ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO), TRUE)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                    $sql->prepare();
                    $itemsPendientesPorAprobar = $sql->fetchAll();

                    foreach ($itemsPendientesPorAprobar as $item) {
                        $total['DOCUMENTOS_PENDIENTES_POR_APROBAR'][] = $item['dcu_id'];
                    }
                }
            }

            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* PENDIENTES POR APROBAR-ADM (ACCIÓN QUE DEBO HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id'))
                    ->where('do.dcu_cdo_id <> :clasedocumento', array('clasedocumento' => ID_CLASIFICACION_NOTAS), TRUE)
                    ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPorAprobarAdm = $sql->fetchAll();

                foreach ($itemsPorAprobarAdm as $item) {
                    $total['DOCUMENTOS_POR_APROBAR_ADM'][] = $item['dcu_id'];
                }
            } elseif ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR APROBAR-ADM (ACCIÓN QUE EL ADMINSTRADOR DE PLANTA DEBE HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id'))
                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPendientesPorAprobarAdm = $sql->fetchAll();

                foreach ($itemsPendientesPorAprobarAdm as $item) {
                    $total['DOCUMENTOS_PENDIENTES_POR_APROBAR_ADM'][] = $item['dcu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                /* PENDIENTES POR VERIFICAR (ACCIÓN QUE DEBO HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_loc_id', 'dcu_estado'))
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPorVerificar = $sql->fetchAll();

                foreach ($itemsPorVerificar as $item) {
                    if ($item['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $total['DOCUMENTOS_POR_VERIFICAR'][] = $item['dcu_id'];
                        }
                    } else {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $total['DOCUMENTOS_POR_VERIFICAR'][] = $item['dcu_id'];
                        }
                    }
                }

                /* SI SOY CONTADOR-SUPERVISOR */
                if (in_array($idUsuario, $listaPersonaUsuario)) {
                    /* PENDIENTES POR PROGRAMAR (ACCIÓN QUE DEBO HACER) */
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id'))
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO), TRUE)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                    $sql->prepare();
                    $itemsPorProgramar = $sql->fetchAll();

                    foreach ($itemsPorProgramar as $item) {
                        $total['DOCUMENTOS_POR_PROGRAMAR'][] = $item['dcu_id'];
                    }
                }
            } elseif ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR VERIFICAR (ACCIÓN QUE EL CONTADOR DEBE HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_loc_id', 'dcu_estado'))
                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPendientesPorVerificar = $sql->fetchAll();

                foreach ($itemsPendientesPorVerificar as $item) {
                    if ($item['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                            $total['DOCUMENTOS_PENDIENTE_POR_VERIFICAR'][] = $item['dcu_id'];
                        }
                    } else {
                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                            $total['DOCUMENTOS_PENDIENTE_POR_VERIFICAR'][] = $item['dcu_id'];
                        }
                    }
                }

                /* PENDIENTES POR PROGRAMAR (ACCIÓN QUE EL CONTADOR-SUPERVISOR DEBE HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id'))
                    ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO), TRUE)
                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPendientesPorProgramar = $sql->fetchAll();

                foreach ($itemsPendientesPorProgramar as $item) {
                    $total['DOCUMENTOS_PENDIENTES_POR_PROGRAMAR'][] = $item['dcu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* PENDIENTES POR REGULARIZAR (ACCIÓN QUE DEBO HACER) */
                $sql->select()
                    ->from(array('do' => $this->tableName), array('dcu_id'))
                    ->where('do.dcu_tdo_id = :tipodocumento', array('tipodocumento' => 3), TRUE) // FACTURA POR REGULARIZAR
                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_PAGADO), TRUE)
                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPorRegularizar = $sql->fetchAll();

                foreach ($itemsPorRegularizar as $item) {
                    $total['DOCUMENTOS_POR_REGULARIZAR'][] = $item['dcu_id'];
                }
            }

            return $total;
        }

        return 0;
    }

    public function getDocumentosPendientes($idUsuario)
    {
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $tblLocalidad = new Main_Ds_Localidad();
            $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();

            $empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();
            $clasificaciones = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_DOCUMENTO);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
            }

            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* POR INGRESAR (ACCIÓN QUE DEBO HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchAll();

                            $count = 0;
                            foreach ($items as $key => $item) {
                                if ($item['op_estado'] != null) { //Es documento nuevo
                                    if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                                        $count++;
                                    }
                                } else { //Es documento antiguo
                                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_REGISTRADO) {
                                        $count++;
                                    }
                                }
                            }

                            $total['DOCUMENTOS_POR_INGRESAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                        }
                    }
                }

                /* SI SOY SUPERVISOR */
                if (!empty($rsPersonaUsuario)) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    /* POR APROBAR (ACCIÓN QUE DEBO HACER)*/
                    foreach ($empresasAsignadas as $empresa) {
                        $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                        foreach ($localidadesAsignadas as $localidad) {
                            foreach ($clasificaciones as $clasificacion) {
                                $sql->select()
                                    ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                    ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                    ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                    ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                    ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                    ->where('dcu_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
                                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                                            $count++;
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                } else {
                    /* PENDIENTES POR APROBAR (ACCIÓN QUE MI SUPERVISOR DEBE HACER) */
                    foreach ($empresasAsignadas as $empresa) {
                        $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                        foreach ($localidadesAsignadas as $localidad) {
                            foreach ($clasificaciones as $clasificacion) {
                                $sql->select()
                                    ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                    ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                    ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                    ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                    ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                    ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                                            $count++;
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_PENDIENTE_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                }
            }

            if ($tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* PENDIENTES POR APROBAR-ADM (ACCIÓN QUE DEBO HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            if ($clasificacion['cdo_id'] != ID_CLASIFICACION_NOTAS) {
                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_POR_APROBAR_ADM'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                }
            } elseif ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR APROBAR-ADM (ACCIÓN QUE EL ADMINSTRADOR DE PLANTA DEBE HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            if ($localidad['loc_id'] != ID_LOCALIDAD_LIMA) {
                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_PENDIENTE_POR_APROBAR_ADM'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                }
            }

            if ($tipoUsuario == ID_USUARIO_CONTADOR) {
                /* PENDIENTES POR VERIFICAR */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchAll();

                            $count = 0;
                            if ($localidad['loc_id'] == ID_LOCALIDAD_LIMA) {
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                            $count++;
                                        }
                                    }
                                }
                            } else {
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                            $count++;
                                        }
                                    }
                                }
                            }

                            $total['DOCUMENTOS_POR_VERIFICAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                        }
                    }
                }

                if (in_array($idUsuario, $listaPersonaUsuario)) {
                    /* PENDIENTES POR PROGRAMAR */
                    foreach ($empresasAsignadas as $empresa) {
                        $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                        foreach ($localidadesAsignadas as $localidad) {
                            foreach ($clasificaciones as $clasificacion) {
                                $sql->select()
                                    ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                    ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                    ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                    ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                    ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                    ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                foreach ($items as $key => $item) {
                                    if ($item['op_estado'] != null) { //Es documento nuevo
                                        if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                            $count++;
                                        }
                                    } else { //Es documento antiguo
                                        if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                            $count++;
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_POR_PROGRAMAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                }
            } elseif ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA || $tipoUsuario == ID_USUARIO_GERENCIAL) {
                /* PENDIENTES POR VERIFICAR (ACCIÓN QUE EL CONTADOR DEBE HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            if ($clasificacion['cdo_id'] != ID_CLASIFICACION_NOTAS) {
                                $sql->prepare();
                                $items = $sql->fetchAll();

                                $count = 0;
                                if ($localidad['loc_id'] == ID_LOCALIDAD_LIMA) {
                                    foreach ($items as $key => $item) {
                                        if ($item['op_estado'] != null) { //Es documento nuevo
                                            if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                                $count++;
                                            }
                                        } else { //Es documento antiguo
                                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                                                $count++;
                                            }
                                        }
                                    }
                                } else {
                                    foreach ($items as $key => $item) {
                                        if ($item['op_estado'] != null) { //Es documento nuevo
                                            if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                                $count++;
                                            }
                                        } else { //Es documento antiguo
                                            if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                                                $count++;
                                            }
                                        }
                                    }
                                }

                                $total['DOCUMENTOS_PENDIENTE_POR_VERIFICAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                            }
                        }
                    }
                }

                /* PENDIENTES POR PROGRAMAR (ACCIÓN QUE EL CONTADOR-SUPERVISOR DEBE HACER) */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchAll();

                            $count = 0;
                            foreach ($items as $key => $item) {
                                if ($item['op_estado'] != null) { //Es documento nuevo
                                    if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                        $count++;
                                    }
                                } else { //Es documento antiguo
                                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                                        $count++;
                                    }
                                }
                            }

                            $total['DOCUMENTOS_PENDIENTE_POR_PROGRAMAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                        }
                    }
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_CONTADOR || $tipoUsuario == ID_USUARIO_GERENCIAL || $tipoUsuario == ID_USUARIO_ADMINISTRADOR_PLANTA) {
                /* PENDIENTES POR REGULARIZAR */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        foreach ($clasificaciones as $clasificacion) {
                            $sql->select()
                                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                                ->joinLeft(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                                ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), TRUE)
                                ->where('do.dcu_tdo_id = :tipodocumento', array('tipodocumento' => 3), TRUE) // FACTURA POR REGULARIZAR
                                ->where('do.dcu_usu_id_propietario = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_PAGADO), TRUE)
                                ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchAll();

                            $count = 0;
                            foreach ($items as $key => $item) {
                                if ($item['op_estado'] != null) { //Es documento nuevo
                                    if ($item['op_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                                        $count++;
                                    }
                                } else { //Es documento antiguo
                                    if ($item['dcu_estado'] == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                                        $count++;
                                    }
                                }
                            }

                            $total['DOCUMENTOS_POR_REGULARIZAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                        }
                    }
                }
            }

            return $total;
        }

        return 0;
    }

    public function getDocumentoPendientesGerencia()
    {
        $sql = new Fw_Ds_Select;

        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();
        $tblDcnClaseDocumento = new Documentos_Ds_DcnClaseDocumento();

        $empresas = $tblEmpresa->getAll(['emp_estado' => 1]);
        $localidades = $tblLocalidad->getAll(['loc_estado' => 1]);
        $clasificaciones = $tblDcnClaseDocumento->getAll(['cdo_estado' => 1]);

        /* POR INGRESAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    //Todos los documentos se INGRESAN luego de ser REGISTRADOS
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_REGISTRADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    //Todos los documentos se INGRESAN luego de ser REGISTRADOS
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_REGISTRADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //$total['DOCUMENTOS_POR_INGRESAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                    $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['DOCUMENTOS_POR_INGRESAR'][$clasificacion['cdo_nombre']] = $count;
                }
            }
        }

        /* POR APROBAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    //Todos los documentos se APRUEBAN luego de ser INGRESADOS
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    //Todos los documentos se APRUEBAN luego de ser INGRESADOS
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //$total['DOCUMENTOS_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                    $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['DOCUMENTOS_POR_APROBAR'][$clasificacion['cdo_nombre']] = $count;
                }
            }
        }

        /* POR APROBAR ADM */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    //Los documentos que NO son de LIMA se APRUEBAN ADM luego de ser APROBADOS
                    //Las notas no se APRUEBAN ADM
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    //Los documentos que NO son de LIMA se APRUEBAN ADM luego de ser APROBADOS
                    //Las notas no se APRUEBAN ADM
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_INGRESADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //$total['DOCUMENTOS_POR_APROBAR_ADM'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                    $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['DOCUMENTOS_POR_APROBAR_ADM'][$clasificacion['cdo_nombre']] = $count;
                }
            }
        }


        /* POR VERIFICAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    //Los documentos que sí son de LIMA se VERIFICAN luego de ser APROBADOS
                    //Las notas, servicios públicos, planillas y tributos no se VERIFICAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id = :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_cdo_id != :serviciopublico', array('serviciopublico' => ID_CLASIFICACION_SERVICIOS_PUBLICOS), true)
                        ->where('do.dcu_tdo_id != :planilla', array('planilla' => ID_TIPO_DOC_PLANILLA), true)
                        ->where('do.dcu_tdo_id != :tributo', array('tributo' => ID_TIPO_DOC_TRIBUTO), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    //Los documentos que sí son de LIMA se VERIFICAN luego de ser APROBADOS
                    //Las notas, servicios públicos, planillas y tributos no se VERIFICAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id = :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_cdo_id != :serviciopublico', array('serviciopublico' => ID_CLASIFICACION_SERVICIOS_PUBLICOS), true)
                        ->where('do.dcu_tdo_id != :planilla', array('planilla' => ID_TIPO_DOC_PLANILLA), true)
                        ->where('do.dcu_tdo_id != :tributo', array('tributo' => ID_TIPO_DOC_TRIBUTO), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los documentos que NO son de LIMA se VERIFICAN luego de ser APROBADOS ADM
                    //Las notas, servicios públicos, planillas y tributos no se VERIFICAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_cdo_id != :serviciopublico', array('serviciopublico' => ID_CLASIFICACION_SERVICIOS_PUBLICOS), true)
                        ->where('do.dcu_tdo_id != :planilla', array('planilla' => ID_TIPO_DOC_PLANILLA), true)
                        ->where('do.dcu_tdo_id != :tributo', array('tributo' => ID_TIPO_DOC_TRIBUTO), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los documentos que NO son de LIMA se VERIFICAN luego de ser APROBADOS ADM
                    //Las notas, servicios públicos, planillas y tributos no se VERIFICAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id != :notas', array('notas' => ID_CLASIFICACION_NOTAS), true)
                        ->where('do.dcu_cdo_id != :serviciopublico', array('serviciopublico' => ID_CLASIFICACION_SERVICIOS_PUBLICOS), true)
                        ->where('do.dcu_tdo_id != :planilla', array('planilla' => ID_TIPO_DOC_PLANILLA), true)
                        ->where('do.dcu_tdo_id != :tributo', array('tributo' => ID_TIPO_DOC_TRIBUTO), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //$total['DOCUMENTOS_POR_VERIFICAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                    $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['DOCUMENTOS_POR_VERIFICAR'][$clasificacion['cdo_nombre']] = $count;
                }
            }
        }

        /* POR PROGRAMAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    //Los documentos VERIFICADOS luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    //Los documentos VERIFICADOS luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los servicios públicos, planillas y tributos APROBADOS de LIMA luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id = :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id = :serviciopublico OR do.dcu_tdo_id = :planilla OR do.dcu_tdo_id = :tributo', array(
                            'serviciopublico'   => ID_CLASIFICACION_SERVICIOS_PUBLICOS,
                            'planilla'          => ID_TIPO_DOC_PLANILLA,
                            'tributo'           => ID_TIPO_DOC_TRIBUTO,
                        ), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los servicios públicos, planillas y tributos APROBADOS de LIMA luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id = :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id = :serviciopublico OR do.dcu_tdo_id = :planilla OR do.dcu_tdo_id = :tributo', array(
                            'serviciopublico'   => ID_CLASIFICACION_SERVICIOS_PUBLICOS,
                            'planilla'          => ID_TIPO_DOC_PLANILLA,
                            'tributo'           => ID_TIPO_DOC_TRIBUTO,
                        ), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los servicios públicos, planillas y tributos APROBADOS ADM de NO LIMA luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id = :serviciopublico OR do.dcu_tdo_id = :planilla OR do.dcu_tdo_id = :tributo', array(
                            'serviciopublico'   => ID_CLASIFICACION_SERVICIOS_PUBLICOS,
                            'planilla'          => ID_TIPO_DOC_PLANILLA,
                            'tributo'           => ID_TIPO_DOC_TRIBUTO,
                        ), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //Los servicios públicos, planillas y tributos APROBADOS ADM de NO LIMA luego se PROGRAMAN
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_loc_id != :lima', array('lima' => ID_LOCALIDAD_LIMA), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_cdo_id = :serviciopublico OR do.dcu_tdo_id = :planilla OR do.dcu_tdo_id = :tributo', array(
                            'serviciopublico'   => ID_CLASIFICACION_SERVICIOS_PUBLICOS,
                            'planilla'          => ID_TIPO_DOC_PLANILLA,
                            'tributo'           => ID_TIPO_DOC_TRIBUTO,
                        ), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    //$total['DOCUMENTOS_POR_PROGRAMAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                    $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['DOCUMENTOS_POR_PROGRAMAR'][$clasificacion['cdo_nombre']] = $count;
                }
            }
        }

        /* POR REGULARIZAR */
        //Por ahora no se considera porque es tanta información que se bugea el dashboard
        /* foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                foreach ($clasificaciones as $clasificacion) {
                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_tdo_id = :tipodocumento', array('tipodocumento' => ID_TIPO_DOC_FACTURA_POR_REGULARIZAR), true)
                        ->where('do.dcu_version = :version', array('version' => 1), true)
                        ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_PAGADO), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count = count($items);

                    $sql->select()
                        ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado'))
                        ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_id', 'op_estado'))
                        ->where('do.dcu_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                        ->where('do.dcu_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                        ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $clasificacion['cdo_id']), true)
                        ->where('do.dcu_tdo_id = :tipodocumento', array('tipodocumento' => ID_TIPO_DOC_FACTURA_POR_REGULARIZAR), true)
                        ->where('do.dcu_version = :version', array('version' => 2), true)
                        ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), true)
                        ->where('op.op_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_PAGADO), true)
                        ->where('op.op_eliminado = :eliminado', array('eliminado' => 0), true);

                    $sql->prepare();
                    $items = $sql->fetchAll();
                    $count += count($items);

                    $total['DOCUMENTOS_POR_REGULARIZAR'][$empresa['emp_nombre']][$localidad['loc_nombre']][$clasificacion['cdo_nombre']] = $count;
                }
            }
        } */

        return $total;
    }

    public function showPreviousDocument($idDocumento = '', $idClasificacion = '', $idTipoUsuario = '')
    {
        if ($idDocumento != '' && $idClasificacion != '' && $idTipoUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('do' => $this->tableName), array('dcu_id'))
                ->where('do.dcu_id < :iddocumento', array('iddocumento' => $idDocumento), TRUE)
                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $idClasificacion), TRUE)
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE);

            $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            $sql->where('dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
            $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

            if ($idTipoUsuario == 1) // Recepcionista
            {
                $sql->where('do.dcu_estado = :registrado', array('registrado' => 0), TRUE); // Estado registrado
                $sql->where('do.dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
            } elseif ($idTipoUsuario == 2) // Propietario
            {
                $tblPersonaPersona = new Personas_Ds_PersonaPersona();

                $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

                if ($rsPersonaUsuario !== FALSE) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

                    if ($whereOrCreator) {
                        $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    } else {
                        $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    }
                } else {
                    $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                }
            } elseif ($idTipoUsuario == 6) // Almacenero
            {
                $sql->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false); // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            }

            $sql->order('do.dcu_id desc');

            $sql->prepare();

            return $sql->fetchRow();
        }

        return 0;
    }

    public function showNextDocument($idDocumento = '', $idClasificacion = '', $idTipoUsuario = '')
    {
        if ($idDocumento != '' && $idClasificacion != '' && $idTipoUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('do' => $this->tableName), array('dcu_id'))
                ->where('do.dcu_id > :iddocumento', array('iddocumento' => $idDocumento), TRUE)
                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => $idClasificacion), TRUE)
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE);

            $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            $sql->where('dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
            $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

            if ($idTipoUsuario == 1) // Recepcionista
            {
                $sql->where('do.dcu_estado = :registrado', array('registrado' => 0), TRUE); // Estado registrado
                $sql->where('do.dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
            } elseif ($idTipoUsuario == 2) // Propietario
            {
                $tblPersonaPersona = new Personas_Ds_PersonaPersona();

                $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

                if ($rsPersonaUsuario !== FALSE) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

                    if ($whereOrCreator) {
                        $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    } else {
                        $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    }
                } else {
                    $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                }
            } elseif ($idTipoUsuario == 6) // Almacenero
            {
                $sql->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false); // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            }

            $sql->order('do.dcu_id asc');

            $sql->prepare();

            return $sql->fetchRow();
        }

        return 0;
    }

    public function getNotasByRuc($ruc = '')
    {
        if ($ruc != '') {
            //Notas documentos nuevos
            $sql1 = new Fw_Ds_Select();
            $sql1->select()
                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_emp_id', 'dcu_serie_numero', 'concepto' => 'IF(dcu_tnc_id != "", tnc_descripcion, tnd_descripcion)', 'dcu_importe'))
                ->joinInner(array('op' => TBL_DCN_DOCUMENTO_ORDEN_PAGO), 'do.dcu_id = op.op_dcu_id', array('op_estado'))
                ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
                ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion'))
                ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion'))
                ->where('do.dcu_rte_numero = :ruc', array('ruc' => $ruc), TRUE)
                ->where('op.op_estado = :estado1 OR op.op_estado = :estado2 OR op.op_estado = :estado3', array('estado1' => 2, 'estado2' => 18, 'estado3' => 19), TRUE) // 2: Aprobado - 14: Aplicado
                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                ->where("do.dcu_version = :version", ["version" => 2], true);
            $sql1->prepare();
            $sql1 = $sql1->fetchAll();

            //Notas documentos antiguos
            $sql2 = new Fw_Ds_Select();
            $sql2->select()
                ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_emp_id', 'dcu_serie_numero', 'concepto' => 'IF(dcu_tnc_id != "", tnc_descripcion, tnd_descripcion)', 'dcu_importe'))
                ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
                ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion'))
                ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion'))
                ->where('do.dcu_rte_numero = :ruc', array('ruc' => $ruc), TRUE)
                ->where('do.dcu_estado = :estado1 OR do.dcu_estado = :estado2 OR do.dcu_estado = :estado3', array('estado1' => 2, 'estado2' => 18, 'estado3' => 19), TRUE) // 2: Aprobado - 14: Aplicado
                ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                ->where("do.dcu_version = :version", ["version" => 1], true);
            $sql2->prepare();
            $sql2 = $sql2->fetchAll();

            return array_merge($sql1, $sql2);
        }

        return [];
    }

    public function getDocumentos($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_cdo_id != :clasificacion', array('clasificacion' => 5), TRUE) // Todo menos notas
            ->where('do.dcu_fod_id IS NULL', [], false)
            ->where('do.dcu_estado != :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_PAGADO), TRUE) // Todo menos pagado
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);
        $sql->where('do.dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // DOCUMENTOS DE CLASIFICACION **FINANCIERO**

    public function getDocumentosFinancierosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    public function getDocumentosFinancierosPropietario($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);
        
       
        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }
        $sql->prepare();
        
        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if (count($rsPersonaUsuario) > 0) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    public function getDocumentosFinancierosAlmacenero($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'contiene'          => 'do.dcu_contiene',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'detraccion'        => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")',
            'retencion'         => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")', 'drc_importe_total'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_fod_id', 'dcu_fondo_nuevo', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe', 'dcu_importe_neto', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_tdo_id', 'dcu_version'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id')
            ->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id and dc.dre_dcc_id IS NULL', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_nuevo', 'fon_fot_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 1), TRUE) // Documentos financieros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    // DOCUMENTOS DE CLASIFICACION **INTERNO**

    public function getDocumentosInternosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'  => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'do.dcu_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'semana'        => 'pi.pdi_numero',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);
        //->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosInternosPropietario($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'  => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'do.dcu_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'semana'        => 'pi.pdi_numero',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);
        //->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosInternosContador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'  => 'do.dcu_id',
            'fondo_codigo'  => 'fo.fon_codigo',
            'estado'        => 'do.dcu_estado',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'creador'       => 'CONCAT(pe.prs_nombres," ",pe.prs_apellido_paterno," ",pe.prs_apellido_materno)',
            'importe'       => 'do.dcu_importe',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'ea.ema_area',
            'localidad'     => 'lo.loc_nombre',
            'codigo_libro'  => 'do.dcu_codigo_libro',
            'correlativo'   => 'do.dcu_correlativo_libro',
            'semana'        => 'pi.pdi_numero',
            'f_registro'    => 'do.dcu_fecha_registro',
            'tipo_pago'     => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_estado', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie' => 'IF(dcu_serie != "", dcu_serie, "- - -")', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision' => 'IF(dcu_fecha_emision != "", dcu_fecha_emision, "0000-01-01")', 'dcu_importe', 'dcu_estado', 'dcu_contiene' => 'CASE WHEN dcu_contiene = 1 THEN "- - -" WHEN dcu_contiene = 2 THEN "LE" ELSE "FN" END', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 2), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);
        //->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // DOCUMENTOS DE CLASIFICACION **SERVICIOS PÚBLICOS**

    public function getDocumentosServiciosPublicosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_ruc'        => 'do.dcu_rte_numero',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'suministro'        => 'do.dcu_numero_suministro',
            'recibo'            => 'do.dcu_numero_recibo',
            'p_facturacion'     => 'do.dcu_periodo_facturacion',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_nota_dcu_id', 'dcu_anexos',  'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_rte_numero', 'dcu_numero_suministro', 'dcu_numero_recibo', 'dcu_periodo_facturacion', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 3), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosServiciosPublicosPropietario($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_ruc'        => 'do.dcu_rte_numero',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'suministro'        => 'do.dcu_numero_suministro',
            'recibo'            => 'do.dcu_numero_recibo',
            'p_facturacion'     => 'do.dcu_periodo_facturacion',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_nota_dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_rte_numero', 'dcu_numero_suministro', 'dcu_numero_recibo', 'dcu_periodo_facturacion', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'do.dcu_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT(prs_nombres," ",prs_apellido_paterno," ",prs_apellido_materno)'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 3), TRUE) // Documentos internos
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();
        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            //var_dump($iValWhere);
                            $sql->where($iExpWhere, $iValWhere, TRUE);
                        } else {
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    // DOCUMENTOS DE CLASIFICACIÓN **OTROS**

    public function getDocumentosOtrosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);


        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    public function getDocumentosOtrosPropietario($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    public function getDocumentosOtrosAlmacenero($params = "", $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'fondo_codigo'      => 'fo.fon_codigo',
            'estado'            => 'do.dcu_estado',
            'emisor_nombre'     => 'do.dcu_rte_nombre',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'f_vencimiento'     => 'do.dcu_fecha_vencimiento',
            'importe'           => 'do.dcu_importe',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'semana'            => 'pi.pdi_numero',
            'banco'             => 'IF(ef.efi_id != "", efi_id, "0")',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'tipo_pago'         => 'ti.dtp_nombre'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo IS NULL', [], false);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros1 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql1 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'fd.fod_fon_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id = :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros2 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql2 = $sql->fetchAll();

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_numero' => 'IF(dcu_numero != "", dcu_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_codigo_cda' => 'IF(dcu_codigo_cda != "", dcu_codigo_cda, "- - -")', 'dcu_importe', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'dcu_fondo_nuevo'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            //->joinLeft(array('dr' => TBL_DCN_DOCUMENTO_REGIMEN), 'dr.dcr_dcu_id = do.dcu_id', array('dcr_id', 'detraccion' => 'IF(dr.dcr_tipo_regimen = 2, dr.drc_monto_pct, "- - -")', 'retencion' => 'IF(dr.dcr_tipo_regimen = 3, dr.drc_monto_pct, "- - -")'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('dc' => TBL_DCN_DOCUMENTO_DCN_REMITENTE_CUENTA), 'dc.dre_dcu_id = do.dcu_id', array('dre_id'))
            ->joinLeft(array('rc' => TBL_DCN_REMITENTE_CUENTA), 'dc.dre_drc_id = rc.drc_id', array('drc_id'))
            ->joinLeft(array('ef' => TBL_ENTIDAD_FINANCIERA), 'rc.drc_efi_id = ef.efi_id', array('efi_id', 'efi_abreviacion' => 'IF(efi_abreviacion != "", efi_abreviacion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ti' => TBL_DCN_TIPO_PAGO), 'do.dcu_dtp_id = ti.dtp_id', array('dtp_nombre'))
            //->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'do.dcu_fod_id = fd.fod_id', array('fod_id'))
            ->joinLeft(array('fo' => TBL_FONDO), 'do.dcu_fod_id = fo.fon_id', array('fon_id', 'fon_codigo' => 'IF(fon_codigo != "", fon_codigo, "- - -")', 'fon_pfp_id'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 4), TRUE) // Documentos otros
            ->where('do.dcu_ema_id in (9, 58, 94, 114, 116)', [], false) // Solo facturas del área de logística ws_empresa_area ema_area like %logistica%
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE)
            ->where('do.dcu_fondo_nuevo = :fondonuevo', array('fondonuevo' => 1), true)
            ->where('fo.fon_fot_id != :reembolso', array('reembolso' => 3), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_vencimiento') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
                                }
                            } elseif ($iFilter->field == 'f_vencimiento') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        $TotalRegistros3 = count($sql->fetchAll());

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        $sql3 = $sql->fetchAll();

        $resultado = array_merge($sql3, $sql2, $sql1);

        $ids  = array_column($resultado, 'dcu_id');
        array_multisort($ids, SORT_DESC, $resultado);

        $TotalRegistros = $TotalRegistros1 + $TotalRegistros2 + $TotalRegistros3;

        return ['rs' => $resultado, 'total' => $TotalRegistros];
    }

    // DOCUMENTOS DE CLASIFICACIÓN **NOTAS**

    public function getDocumentosNotasAdministrador($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie', 'dcu_numero', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe','dcu_importe_aplicable', 'dcu_tnc_id', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'tipo_nota_credito' => 'IF(do.dcu_tnc_id != "", nc.tnc_descripcion, "- - -")', 'tipo_nota_debito' => 'IF(do.dcu_tnd_id != "", nd.tnd_descripcion, "- - -")'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion'))
            ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getDocumentosNotasPropietario($params = '', $esReporte = false)
    {
        $listaCampos = [
            'id_documento'      => 'do.dcu_id',
            'tipo_documento'    => 'do.dcu_tdo_id',
            'estado'            => 'do.dcu_estado',
            'estado_sunat'      => 'ds.dcs_consulta_xml_code',
            'ruc_dni'           => 'do.dcu_rte_numero',
            'persona'           => 'do.dcu_rte_nombre',
            'serie'             => 'do.dcu_serie',
            'numero'            => 'do.dcu_numero',
            'f_emision'         => 'do.dcu_fecha_emision',
            'importe'           => 'do.dcu_importe',
            'tipo_nota_credito' => 'do.dcu_tnc_id',
            'tipo_nota_debito'  => 'do.dcu_tnd_id',
            'importe'           => 'do.dcu_importe',
            'empresa'           => 'do.dcu_emp_id',
            'area'              => 'ea.ema_area',
            'localidad'         => 'lo.loc_nombre',
            'codigo_libro'      => 'do.dcu_codigo_libro',
            'correlativo'       => 'do.dcu_correlativo_libro',
            'f_registro'        => 'do.dcu_fecha_registro',
            'h_registro'        => 'do.dcu_hora_registro'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('do' => $this->tableName), array('dcu_id', 'dcu_anexos', 'dcu_correlativo_libro', 'dcu_codigo_libro', 'dcu_serie', 'dcu_numero', 'dcu_rte_numero', 'dcu_rte_nombre', 'dcu_fecha_emision', 'dcu_importe','dcu_importe_aplicable', 'dcu_tnc_id', 'dcu_estado', 'dcu_prs_id_propietario', 'dcu_usu_id_propietario', 'dcu_fecha_registro', 'dcu_hora_registro', 'tipo_nota_credito' => 'IF(do.dcu_tnc_id != "", nc.tnc_descripcion, "- - -")', 'tipo_nota_debito' => 'IF(do.dcu_tnd_id != "", nd.tnd_descripcion, "- - -")'))
            ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'ds.dcs_dcu_id = do.dcu_id', array('dcs_consulta_xml_code', 'dcs_consulta_xml_description'))
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('nc' => TBL_FCT_TIPO_NOTA_CREDITO), 'do.dcu_tnc_id = nc.tnc_id', array('tnc_id', 'tnc_descripcion' => 'IF(nc.tnc_id != "", tnc_descripcion, "- - -")'))
            ->joinLeft(array('nd' => TBL_FCT_TIPO_NOTA_DEBITO), 'do.dcu_tnd_id = nd.tnd_id', array('tnd_id', 'tnd_descripcion' => 'IF(nd.tnd_id != "", tnd_descripcion, "- - -")'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_cdo_id = :clasificacion', array('clasificacion' => 5), TRUE) // Documentos notas
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('do.dcu_version = :version', array('version' => 1), TRUE);

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('do.dcu_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('do.dcu_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $tblPersonaPersona = new Personas_Ds_PersonaPersona();

        $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_DOCUMENTOS);

        if ($rsPersonaUsuario !== FALSE) {
            foreach ($rsPersonaUsuario as $item) {
                $listaItems[] = $item['usu_id'];
            }

            $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

            if ($whereOrCreator) {
                $sql->whereOr('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            } else {
                $sql->where('dcu_usu_id_propietario IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
            }
        } else {
            $sql->where('dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        }

        $order = 'do.dcu_id DESC';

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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($filter->field == 'f_emision') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // Excepción para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
                                    } else {
                                        $iValFilter = $iFilter->value;
                                    }
                                } elseif ($iFilter->field == 'f_emision') {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // Excepción para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $valFilter = $filter->value;
                                }
                            } elseif ($iFilter->field == 'f_emision') {
                                if ($iFilter->value != '') {
                                    $fechaFiltro = new DateTime($iFilter->value);
                                    $iValFilter = $fechaFiltro->format('Y-m-d');
                                } else {
                                    $iValFilter = $iFilter->value;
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

        if (!$esReporte) {
            if ($params != '' && is_array($params)) {
                if (is_object($params[0])) {
                    $sql->limit($params[0]->skip, $params[0]->pageSize);
                }
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    /*funciones para creacion de cargo*/
    public function getDocumentosPropietarioPrepare($idsDocumentos = [], $params = '')
    {
        $listaCampos = [
            'clase'         => 'do.dcu_cdo_id',
            'tipo'          => 'do.dcu_tdo_id',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'do.dcu_ema_id',
            'localidad'     => 'do.dcu_loc_id',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'persona'       => 'do.dcu_rte_nombre',
            'estado'        => 'do.dcu_estado',
            'importe'       => 'do.dcu_importe',
            'f_registro'    => 'do.dcu_fecha_registro'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['do' => $this->tableName])
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        if (is_array($idsDocumentos) && count($idsDocumentos) > 0) {
            $sql->where('do.dcu_id IN(' . implode(',', $idsDocumentos) . ')', [], FALSE);
        } else {
            $sql->where('do.dcu_id IN(:iddocumento)', ['iddocumento' => 0], TRUE);
        }

        $order = 'do.dcu_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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

    public function getDocumentosPropietarioSituacionTenencia($params = '')
    {
        $listaCampos = [
            'clase'         => 'do.dcu_cdo_id',
            'tipo'          => 'do.dcu_tdo_id',
            'empresa'       => 'do.dcu_emp_id',
            'area'          => 'do.dcu_ema_id',
            'localidad'     => 'do.dcu_loc_id',
            'ruc_dni'       => 'do.dcu_rte_numero',
            'persona'       => 'do.dcu_rte_nombre',
            'estado'        => 'do.dcu_estado',
            'importe'       => 'do.dcu_importe',
            'f_registro'    => 'do.dcu_fecha_registro'
        ];

        $listaOperadores = [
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

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['do' => $this->tableName])
            ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre', 'tdo_abreviatura'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'do.dcu_pdi_id = pi.pdi_id', array('pdi_numero' => 'IF(pdi_numero != "", pdi_numero, "- - -")'))
            ->joinLeft(array('tm' => TBL_FCT_TIPO_MONEDA), 'do.dcu_tim_id = tm.tim_id', array('tim_id', 'tim_descripcion', 'tim_simbolo', 'tim_terminacion'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'do.dcu_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'do.dcu_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'do.dcu_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->where('do.dcu_situacion = :situacion', array('situacion' => DCN_DOCUMENTO_SITUACION_TENENCIA), TRUE)
            ->where('do.dcu_estado = :estado', array('estado' => DCN_DOCUMENTO_ESTADO_ID_REGISTRADO), TRUE)
            ->where('do.dcu_eliminado = :eliminado', array('eliminado' => 0), TRUE);

        $sql->where('do.dcu_usu_id_propietario = :idpropietario', array('idpropietario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);

        $order = 'do.dcu_id DESC';

        if ($params != '' && is_array($params)) //para aplicacion de filtros y ordenes segun envio del kendo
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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
                                if ($iFilter->field == 'f_registro') // excepcion para campo del tipo fecha
                                {
                                    if ($iFilter->value != '') {
                                        $fechaFiltro = new DateTime($iFilter->value);
                                        $iValFilter = $fechaFiltro->format('Y-m-d');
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
                            if ($filter->field == 'f_registro') // excepcion para campo del tipo fecha
                            {
                                if ($filter->value != '') {
                                    $fechaFiltro = new DateTime($filter->value);
                                    $valFilter = $fechaFiltro->format('Y-m-d');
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

    public function actualizarEstado($idDocumento = '', $estado = '', $motivo = '')
    {
        if ($idDocumento != '' && $estado != '') {
            //registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            $listaEstadoDocumento = [
                1 => HITO_DOCUMENTO_INGRESADO,
                2 => HITO_DOCUMENTO_APROBADO,
                3 => HITO_DOCUMENTO_DESAPROBADO,
                4 => HITO_DOCUMENTO_VERIFICADO,
                5 => HITO_DOCUMENTO_ANULADO,
                6 => HITO_DOCUMENTO_PROGRAMADO,
                7 => HITO_DOCUMENTO_CANCELADO,
                8 => HITO_DOCUMENTO_EJECUTADO,
                9 => HITO_DOCUMENTO_PAGADO,
                10 => HITO_DOCUMENTO_EN_CUOTAS,
                11 => HITO_DOCUMENTO_REPROGRAMADO,
                12 => HITO_DOCUMENTO_APROBADO_ADM,
                13 => HITO_DOCUMENTO_DESAPROBADO_ADM,
                14 => HITO_DOCUMENTO_ANULADO_NOTA_CREDITO,
                15 => HITO_DOCUMENTO_APLICADO,
                18 => HITO_DOCUMENTO_APLICADO_COMPLETO,
                19 => HITO_DOCUMENTO_APLICADO_PARCIAL
            ];

            $this->update(['dcu_estado' => $estado], ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);

            /*registrar suceso*/
            $idSuceso = $scs->registrarSuceso(PROC_DOCUMENTO, $idDocumento, $listaEstadoDocumento[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                if ($estado == DCN_DOCUMENTO_ESTADO_ID_INGRESADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_INGRESADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notificar al supervisor
                    $ntf->notificarIngresoDocumentoSupervisor($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APROBADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica a contabilidad
                    $ntf->notificarAprobacionDocumentoContador($idSuceso, $idDocumento);

                    // Notifica al propietario del documento
                    $ntf->notificarAprobacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    $ntf->notificarDesaprobacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_VERIFICADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_VERIFICADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al contador supervisor
                    $ntf->notificarVerificacionDocumentoContador($idSuceso, $idDocumento);

                    // Notifica al propietario del documento
                    $ntf->notificarVerificacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_ANULADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_ANULADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al supervisor del propietario
                    $ntf->notificarAnulacionDocumentoSupervisor($idSuceso, $idDocumento);

                    // Notifica al propietario
                    $ntf->notificarAnulacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_PROGRAMADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    $ntf->notificarProgramacionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_CANCELADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_CANCELADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    $ntf->notificarCancelacionDocumentoPropietario($idSuceso, $idDocumento);

                    // Notifica al contador
                    $ntf->notificarCancelacionDocumentoContador($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_EJECUTADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_EJECUTADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    $ntf->notificarEjecucionDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_PAGADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_PAGADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    $ntf->notificarPagoDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_EN_CUOTAS,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_REPROGRAMADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);

                    // Notifica al propietario del documento
                    //$ntf->notificarPagoDocumentoPropietario($idSuceso, $idDocumento);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO_ADM,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_ANULADO_NOTA_CREDITO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_APLICADO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APLICADO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APLICADO_COMPLETO,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                } elseif ($estado == DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL) {
                    // Registrar la acción
                    $tblDcnDocumentoAccion = new Documentos_Ds_DcnDocumentoAccion();

                    $fechaRegistro = new DateTime();

                    $datosDocumentoAccion = [
                        'dca_dcu_id'            => $idDocumento,
                        'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_APLICADO_PARCIAL,
                        'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosDocumentoAccion['dca_comentario'] = $motivo;
                    } else {
                        $datosDocumentoAccion['dca_comentario'] = '';
                    }

                    $tblDcnDocumentoAccion->insert($datosDocumentoAccion);
                }
                
                try {
                        //Completar tarea de registrado
                        $tblTarea = new Tareas_Ds_Tarea();
                        $tblTarea->crearTarea($idDocumento,'', $listaEstadoDocumento[$estado], MOD_SUB_DOCUMENTO);
                        //$tblTarea->completarTareaDocumentoNuevoPorIngresar($idOrden);
                        //$tblTarea->crearTareaDocumentoNuevoPorAprobar($idOrden);
                    } catch (\Throwable $th) {
                        $fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
                        $str = $th->getMessage();
                        fwrite($fd, $th->getMessage() . "\n\n");
                        fclose($fd);
                    }
            }
        }
    }

    /*cambios de estado*/
    public function cambiarEstado($idDocumento = '', $estado = '')
    {
        if ($idDocumento != '' && !is_null($estado)) {
            $this->update(['dcu_estado' => $estado], ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);
        }
    }

    /*cambio de situacion*/
    public function cambiarSituacion($idDocumento = '', $situacion = '')
    {
        if ($idDocumento != '' && $situacion != '') {
            $this->update(['dcu_situacion' => $situacion], ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);
        }
    }

    public function verificarEstado($idDocumento = '', $estado = '')
    {
        if ($idDocumento != '' && !is_null($estado)) {
            $rsDcnDocumento = $this->getRow(['dcu_id' => $idDocumento, 'dcu_estado' => $estado]);

            if ($rsDcnDocumento !== FALSE) {
                return TRUE;
            }
        }

        return FALSE;
    }

    /*cambio de propietario*/
    public function cambiarPropietario($idDocumento = '', $idPersona = '', $idUsuario = '')
    {
        if ($idDocumento != '' && $idPersona != '' && $idUsuario != '') {
            $this->update(['dcu_prs_id_propietario' => $idPersona, 'dcu_usu_id_propietario' => $idUsuario, 'dcu_prs_id_posesionario' => $idPersona, 'dcu_usu_id_posesionario' => $idUsuario, 'dcu_situacion' => DCN_DOCUMENTO_SITUACION_TENENCIA], ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);
        }
    }

    /*cambio de posesionario*/
    public function cambiarPosesionario($idDocumento = '', $idPersona = '', $idUsuario = '')
    {
        if ($idDocumento != '' && $idPersona != '' && $idUsuario != '') {
            $this->update(['dcu_prs_id_posesionario' => $idPersona, 'dcu_usu_id_posesionario' => $idUsuario, 'dcu_situacion' => DCN_DOCUMENTO_SITUACION_TENENCIA], ['conditions' => 'dcu_id = ?', 'bind' => [$idDocumento]]);
        }
    }

    public function sePuedeCambiarPropietario($idDocumento = '')
    {
        if ($idDocumento != '') {
            $rsDcnDocumento = $this->getRow(['dcu_id' => $idDocumento]);

            if ($rsDcnDocumento !== FALSE) {
                if ((int)$rsDcnDocumento['dcu_estado'] < DCN_DOCUMENTO_ESTADO_ID_APROBADO) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function verificarExistenciaDocumento($rucEmisor = '', $serie = '', $correlativo = '', $tipoDocumento = '')
    {
        if ($tipoDocumento == '') {
            if ($rucEmisor != '' && $serie != '' && $correlativo != '') {
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['do' => $this->tableName])
                    ->where('do.dcu_rte_numero = :ruc', ['ruc' => $rucEmisor], TRUE)
                    ->where('do.dcu_serie = :serie', ['serie' => $serie], TRUE)
                    ->where('do.dcu_numero = :numero', ['numero' => $correlativo], TRUE)
                    ->where('do.dcu_estado != :desaprobado', ['desaprobado' => DCN_DOCUMENTO_ESTADO_ID_DESAPROBADO], true)
                    ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                    //->where('YEAR(do.dcu_fecha_registro) = YEAR(NOW())', [], FALSE);
                    ->where('YEAR(do.dcu_fecha_registro) BETWEEN YEAR(CURDATE()) - 3 AND YEAR(CURDATE())', [], false);

                $sql->prepare();
                $rsDocumento = $sql->fetchRow();

                if (count($rsDocumento) > 0) {
                    return $rsDocumento;
                }
            }
        } else {
            if ($rucEmisor != '' && $serie != '' && $correlativo != '') {
                $sql = new Fw_Ds_Select();

                $sql->select()
                    ->from(['do' => $this->tableName])
                    ->where('do.dcu_rte_numero = :ruc', ['ruc' => $rucEmisor], TRUE)
                    ->where('do.dcu_serie = :serie', ['serie' => $serie], TRUE)
                    ->where('do.dcu_numero = :numero', ['numero' => $correlativo], TRUE)
                    ->where('do.dcu_tdo_id = :tipo', ['tipo' => $tipoDocumento], TRUE)
                    ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], TRUE)
                    //->where('YEAR(do.dcu_fecha_registro) = YEAR(NOW())', [], FALSE);
                    ->where('YEAR(do.dcu_fecha_registro) BETWEEN YEAR(CURDATE()) - 3 AND YEAR(CURDATE())', [], false);

                $sql->prepare();
                $rsDocumento = $sql->fetchRow();

                if (count($rsDocumento) > 0) {
                    return $rsDocumento;
                }
            }
        }


        return FALSE;
    }

    /**** FUNCIONES DE ACCESO ****/
    public function verificarVerDocumento($idDocumento = '')
    {
        if ($idDocumento != '') {
            $rsDcnDocumento = $this->getRow(['dcu_id' => $idDocumento]);

            if ($rsDcnDocumento !== FALSE) {
                // Tiene acceso cuando es administrador
                if ($_SESSION[FE_USER_SESSION]['usu_id'] == 1) {
                    return TRUE;
                }

                // Tiene acceso cuando la empresa del documento es igual a la empresa del entorno de trabajo
                if ($rsDcnDocumento['dcu_emp_id'] == $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']) {
                    return TRUE;
                }
            }
        }

        return FALSE;
    }

    public function formatearDocumento($idDocumento = '')
    {
        if ($idDocumento != '') {
            $this->update([
                'dcu_estado' => DCN_DOCUMENTO_ESTADO_ID_REGISTRADO,
                'dcu_formateo' => 1,
            ], [
                'conditions'    => 'dcu_id = ?',
                'bind'          => [$idDocumento],
            ]);

            $fechaRegistro = new DateTime();

            (new Documentos_Ds_DcnDocumentoAccion())->insert([
                'dca_dcu_id'            => $idDocumento,
                'dca_usu_id'            => $_SESSION[FE_USER_SESSION]['usu_id'],
                'dca_tipo'              => DCN_DOCUMENTO_ESTADO_ID_FORMATEADO,
                'dca_comentario'        => '',
                'dca_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                'dca_hora_registro'     => $fechaRegistro->format('H:i:s')
            ]);

            return true;
        }

        return false;
    }
    
    public function cantidadDocumentosRegistradosPorTipo($tipoDocumento = ''){
    	
    	$rsDocumentos = $this->getAll(['dcu_tdo_id' => $tipoDocumento]);
    	
    	return count($rsDocumentos);
    }
}
