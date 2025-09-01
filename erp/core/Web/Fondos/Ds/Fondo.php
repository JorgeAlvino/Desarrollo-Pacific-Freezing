<?php

// Entidad de DB:Webapp Table: ws_fondo

class Fondos_Ds_Fondo extends Fw_Ds_Ds
{
    private $tableName = TBL_FONDO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function getListadoFondosPendientes($idUsuario)
    {
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblPersonaPersona = new Personas_Ds_PersonaPersona();

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
            }

            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                /* POR INGRESAR (ACCIÓN QUE DEBO HACER) */
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('fon_id'))
                    ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_REGISTRADA), TRUE)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsPorIngresar = $sql->fetchAll();

                foreach ($itemsPorIngresar as $item) {
                    $total['FONDOS_POR_INGRESAR'][] = $item['fon_id'];
                }

                /* SI SOY SUPERVISOR */
                if (!empty($rsPersonaUsuario)) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    /* POR APROBAR (ACCIÓN QUE DEBO HACER) */
                    $sql->select()
                        ->from(array('fo' => $this->tableName), array('fon_id'))
                        ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_INGRESADO), TRUE)
                        ->where('fo.fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
                        ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                    $sql->prepare();
                    $itemsPorAprobar = $sql->fetchAll();

                    foreach ($itemsPorAprobar as $item) {
                        $total['FONDOS_POR_APROBAR'][] = $item['fon_id'];
                    }
                } else {
                    /* PENDIENTES POR APROBAR (ACCIÓN QUE MI SUPERVISOR DEBE HACER) */
                    $sql->select()
                        ->from(array('fo' => $this->tableName), array('fon_id'))
                        ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_INGRESADO), TRUE)
                        ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                        ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                    $sql->prepare();
                    $itemsPendientesPorAprobar = $sql->fetchAll();

                    foreach ($itemsPendientesPorAprobar as $item) {
                        $total['FONDOS_PENDIENTES_POR_APROBAR'][] = $item['fon_id'];
                    }
                }

                /* POR SUSTENTAR (ACCIÓN QUE DEBO HACER) */
                /* TRANSFERENCIA / CHEQUE */
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('fon_id'))
                    ->where('fo.fon_pfp_id IN (:formapago1, :formapago2)', array('formapago1' => 2, 'formapago2' => 3), TRUE)
                    ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_APROBADO), TRUE)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();
                $itemsTransferenciaCheque = $sql->fetchAll();

                foreach ($itemsTransferenciaCheque as $item) {
                    $total['FONDOS_POR_SUSTENTAR'][] = $item['fon_id'];
                }

                /* EFECTIVO */
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('fon_id'))
                    ->joinLeft(array('fr' => TBL_FONDO_RENDICION), 'fo.fon_id = fr.fre_fon_id', array('fre_id'))
                    ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 'fr.fre_id = rd.frd_fre_id', array('frd_id'))
                    ->where('fo.fon_pfp_id = :formapago', array('formapago' => 1), TRUE)
                    ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                    ->where('rd.frd_estado = :estado2', array('estado2' => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO), TRUE)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                $sql->prepare();

                $itemsEfectivo = $sql->fetchAll();

                foreach ($itemsEfectivo as $item) {
                    $total['FONDOS_POR_SUSTENTAR'][] = $item['fon_id'];
                }
            }

            return $total;
        }

        return 0;
    }

    public function getFondosPendientes($idUsuario)
    {
        if ($idUsuario != '') {
            $sql = new Fw_Ds_Select;

            $tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
            $tblPersonaPersona = new Personas_Ds_PersonaPersona();
            $tblLocalidad = new Main_Ds_Localidad();

            $empresasAsignadas = $tblPersonaEmpresa->getEmpresasEntornoTrabajoPersona();

            $tblUsuario = new Usuarios_Ds_Usuario();
            $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
            if ($rsUsuario['usu_nuevo_permiso'] == 0) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_SUB_LISTADO_FONDOS);
            } elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
                $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_FONDOS);
            }

            $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

            if (count($rsPersonaUsuario) > 0) {
                foreach ($rsPersonaUsuario as $item) {
                    $listaPersonaUsuario[] = $item['usu_id'];
                }
            }

            if ($tipoUsuario == ID_USUARIO_OPERADOR || $tipoUsuario == ID_USUARIO_ADMINISTRADOR) {
                /* PENDIENTES POR INGRESAR */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        $sql->select()
                            ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                            ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                            ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                            ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                            ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_REGISTRADA), TRUE)
                            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                        $sql->prepare();
                        $items = $sql->fetchRow();

                        $total['FONDOS_POR_INGRESAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
                    }
                }

                /* SI SOY SUPERVISOR */
                if (!empty($rsPersonaUsuario)) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    foreach ($empresasAsignadas as $empresa) {
                        $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                        foreach ($localidadesAsignadas as $localidad) {
                            $sql->select()
                                ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                                ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_INGRESADO), TRUE)
                                ->where('fo.fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE)
                                ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchRow();

                            $total['FONDOS_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
                        }
                    }
                } else {
                    foreach ($empresasAsignadas as $empresa) {
                        $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                        foreach ($localidadesAsignadas as $localidad) {
                            $sql->select()
                                ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                                ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                                ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                                ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_INGRESADO), TRUE)
                                ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                                ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                            $sql->prepare();
                            $items = $sql->fetchRow();

                            $total['FONDOS_PENDIENTES_POR_APROBAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $items['items'];
                        }
                    }
                }

                /* PENDIENTES POR SUSTENTAR */
                foreach ($empresasAsignadas as $empresa) {
                    $localidadesAsignadas = $tblLocalidad->getLocalidadesAsignadas($empresa['emp_id'], $_SESSION[FE_USER_SESSION]['__persona']['prs_id']);

                    foreach ($localidadesAsignadas as $localidad) {
                        /* TRANSFERENCIA / CHEQUE */
                        $sql->select()
                            ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                            ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                            ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                            ->where('fo.fon_pfp_id IN (:formapago1, :formapago2)', array('formapago1' => 2, 'formapago2' => 3), TRUE)
                            ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                            ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_APROBADO), TRUE)
                            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE);

                        $sql->prepare();
                        $itemsTransferenciaCheque = $sql->fetchRow();

                        /* EFECTIVO */
                        $sql->select()
                            ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                            ->joinLeft(array('fr' => TBL_FONDO_RENDICION), 'fo.fon_id = fr.fre_fon_id', array('fre_id'))
                            ->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 'fr.fre_id = rd.frd_fre_id', array('frd_id'))
                            ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), TRUE)
                            ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), TRUE)
                            ->where('fo.fon_pfp_id = :formapago', array('formapago' => 1), TRUE)
                            ->where('fo.fon_usu_id_creador = :usuario', array('usuario' => $idUsuario), TRUE)
                            ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_APROBADO), TRUE)
                            ->where('rd.frd_estado = :estado2', array('estado2' => FONDO_RENDICION_DETALLE_ESTADO_ID_ENTREGADO), TRUE)
                            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                            ->group('rd.frd_id');

                        $sql->prepare();
                        $itemsEfectivo = $sql->fetchRow();

                        $total['FONDOS_POR_SUSTENTAR'][$empresa['emp_nombre']][$localidad['loc_nombre']] = $itemsTransferenciaCheque['items'] + $itemsEfectivo['items'];
                    }
                }
            }

            return $total;
        }

        return 0;
    }

    public function getFondosPendientesGerencia()
    {
        $sql = new Fw_Ds_Select;

        $tblEmpresa = new Empresas_Ds_Empresa();
        $tblLocalidad = new Main_Ds_Localidad();

        $empresas = $tblEmpresa->getAll(['emp_estado' => 1]);
        $localidades = $tblLocalidad->getAll(['loc_estado' => 1]);

        /* PENDIENTES POR INGRESAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                    ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                    ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                    ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_REGISTRADA), true)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), true);

                $sql->prepare();
                $items = $sql->fetchRow();

                $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['FONDOS_POR_INGRESAR'] = $items['items'];
            }
        }

        /* PENDIENTES POR APROBAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                    ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                    ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                    ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_INGRESADO), true)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), true);

                $sql->prepare();
                $items = $sql->fetchRow();

                $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['FONDOS_POR_APROBAR'] = $items['items'];
            }
        }

        /* PENDIENTES POR SUSTENTAR */
        foreach ($empresas as $empresa) {
            foreach ($localidades as $localidad) {
                $sql->select()
                    ->from(array('fo' => $this->tableName), array('items' => 'COUNT(fo.fon_id)'))
                    ->where('fo.fon_emp_id = :empresa', array('empresa' => $empresa['emp_id']), true)
                    ->where('fo.fon_loc_id = :localidad', array('localidad' => $localidad['loc_id']), true)
                    ->where('fo.fon_estado = :estado', array('estado' => FONDO_ESTADO_ID_EN_PROCESO), true)
                    ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), true);

                $sql->prepare();
                $items = $sql->fetchRow();

                $total[$empresa['emp_nombre']][$localidad['loc_nombre']]['FONDOS_POR_SUSTENTAR'] = $items;
            }
        }

        return $total;
    }

    public function showPreviousFondo($idFondo = '', $idTipoUsuario = '')
    {
        if ($idFondo != '' && $idTipoUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fo' => $this->tableName), array('fon_id'))
                ->where('fo.fon_id < :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fo.fon_eliminado = :eliminado', ['eliminado' => 0], TRUE);

            $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            $sql->where('fo.fon_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
            $sql->where('fo.fon_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

            if ($idTipoUsuario == 1) // Operador
            {
                $tblPersonaPersona = new Personas_Ds_PersonaPersona();

                $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

                if ($rsPersonaUsuario !== FALSE) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

                    if ($whereOrCreator) {
                        $sql->whereOr('fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    } else {
                        $sql->where('fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    }
                } else {
                    $sql->where('fon_usu_id_creador = :idusuario', array('idusuario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                }
            }

            $sql->order('fo.fon_id desc');
            $sql->prepare();

            return $sql->fetchRow();
        }

        return 0;
    }

    public function showNextFondo($idFondo = '', $idTipoUsuario = '')
    {
        if ($idFondo != '' && $idTipoUsuario != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fo' => $this->tableName), array('fon_id'))
                ->where('fo.fon_id > :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fo.fon_eliminado = :eliminado', ['eliminado' => 0], TRUE);

            $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
            $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

            $sql->where('fo.fon_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
            $sql->where('fo.fon_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

            if ($idTipoUsuario == 1) // Operador
            {
                $tblPersonaPersona = new Personas_Ds_PersonaPersona();

                $rsPersonaUsuario = $tblPersonaPersona->getListaPersonaUsuarioDependienteModulo($_SESSION[FE_USER_SESSION]['usu_prs_id'], MOD_FONDOS);

                if ($rsPersonaUsuario !== FALSE) {
                    foreach ($rsPersonaUsuario as $item) {
                        $listaItems[] = $item['usu_id'];
                    }

                    $listaItems[] = $_SESSION[FE_USER_SESSION]['usu_id'];

                    if ($whereOrCreator) {
                        $sql->whereOr('fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    } else {
                        $sql->where('fon_usu_id_creador IN (' . implode(', ', $listaItems) . ')', array(), FALSE);
                    }
                } else {
                    $sql->where('fon_usu_id_creador = :idusuario', array('idusuario' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
                }
            }

            $sql->order('fo.fon_id asc');
            $sql->prepare();

            return $sql->fetchRow();
        }

        return 0;
    }

    public function getLastInsertId()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(array('fo' => $this->tableName), array('fon_id'))
            ->order('fo.fon_hora_registro DESC');

        $sql->prepare();
        $LastInsertId = $sql->fetchRow();

        if (count($LastInsertId) > 0) {
            return $LastInsertId;
        }

        return FALSE;
    }

    public function getCorrelativo($idEmpresa, $idperiodo)
    {
        if ($idEmpresa != '') {
            $sql = new Fw_Ds_Select();

            $tblPeriodo = new Main_Ds_Periodo();

            $rsPeriodo = $tblPeriodo->getPeriodoActual();

            $sql->select()
                ->from(array('fo' => $this->tableName), array('actual' => 'MAX(fon_correlativo)'))
                ->where('fon_prd_id = ?', $idperiodo)
                ->where('fon_emp_id = ?', $idEmpresa);

            $sql->prepare();
            $rsRecord = $sql->fetchRow();

            if ($rsRecord['actual'] !== NULL) {
                return $rsRecord['actual'];
            } else {
                return 0;
            }
        }

        return FALSE;
    }

    public function getFondoByItem($idFondoDetalle)
    {
        if ($idFondoDetalle != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('fod_id'))
                ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id')
                ->where('fd.fod_id = :idfondodetalle', array('idfondodetalle' => $idFondoDetalle), TRUE);

            $sql->prepare();

            $recorSet = $sql->fetchRow();
            return $recorSet;
        }

        return 0;
    }

    public function getFondoByDocumento($idDocumento)
    {
        if ($idDocumento != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('do' => TBL_DCN_DOCUMENTO), array('dcu_id'))
                ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'fd.fod_id = do.dcu_fod_id', array('fod_id'))
                ->joinLeft(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id', array('fon_codigo' => 'IF(fo.fon_codigo is null, "- - -", fo.fon_codigo)'))
                ->where('do.dcu_id = :iddocumento', array('iddocumento' => $idDocumento), TRUE);

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getFondoCantidadItems($idFondo)
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('numero_items' => 'COUNT(fd.fod_id)'))
                ->where('fd.fod_fon_id = :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getFondoItemsEnProceso($idFondo)
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('numero_items' => 'COUNT(fd.fod_id)'))
                ->where('fd.fod_fon_id = :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fd.fod_estado = :estado', array('estado' => FONDO_ESTADO_ID_EN_PROCESO), TRUE)
                ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getFondoItemsCompletado($idFondo)
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('numero_items' => 'COUNT(fd.fod_id)'))
                ->where('fd.fod_fon_id = :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fd.fod_estado = :estado', array('estado' => FONDO_ESTADO_ID_COMPLETADO), TRUE)
                ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getNumeroSumatoriaItemsFondo($idFondo)
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('numero_items' => 'COUNT(fd.fod_id)', 'importe_sumado' => 'SUM(fd.fod_monto_estimado)'))
                ->where('fd.fod_fon_id = :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getNumeroSumatoriaItemsFondoNuevo($idFondo)
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select;

            $sql->select()
                ->from(array('fd' => TBL_FONDO_DETALLE), array('importe_sumado' => 'SUM(fd.fod_monto_estimado)', 'importe_sumado_simbolo' => 'CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))'))
                ->joinInner(array('fo' => TBL_FONDO), 'fo.fon_id = fd.fod_fon_id', array('fon_id'))
                ->joinInner(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id'))
                ->where('fd.fod_fon_id = :idfondo', array('idfondo' => $idFondo), TRUE)
                ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
                ->group('fd.fod_fon_id');

            $sql->prepare();
            $recorSet = $sql->fetchRow();

            return $recorSet;
        }

        return 0;
    }

    public function getListadoFondosAdministrador($params = '', $esReporte = false)
    {
        $listaCampos =    [
            'idfondo'       => 'fo.fon_id',
            'periodo'       => 'fo.fon_prd_id',
            'semana'        => 'pi.pdi_numero',
            'codigo'        => 'fo.fon_codigo',
            'area'          => 'ea.ema_area',
            'tipo_pago'     => 'fo.fon_ptp_id',
            'forma_pago'    => 'fo.fon_pfp_id',
            'tipo_moneda'   => 'fo.fon_tim_id',
            'f_registro'    => 'fo.fon_fecha_registro',
            'h_registro'    => 'fo.fon_hora_registro',
            'estado'        => 'fo.fon_estado',
            'motivo_fondo'  => 'fo.fon_motivo',
            'tipo_fondo'    => 'fo.fon_fot_id',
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
            ->from(array('fo' => $this->tableName), array('fon_id', 'fon_nuevo', 'fon_motivo', 'fon_pri_id', 'fon_fot_id', 'fon_correlativo', 'fon_codigo', 'fon_fecha_registro', 'fon_hora_registro', 'fon_estado', 'fon_usu_id_creador', 'fon_prs_id_creador', 'numero_items' => 'LPAD(COUNT(fd.fod_id ),2,"0")', 'sumatoria_estimado' => 'CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))', 'sumatoria_real' => 'CONCAT(mo.tim_simbolo, " ", SUM(IFNULL(do.dcu_importe,00.00)))'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'fo.fon_id = fd.fod_fon_id', array('fod_id'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id'))
            ->joinLeft(array('re' => TBL_FONDO_RENDICION), 'fo.fon_id = re.fre_fon_id', array('fre_id'))
            ->joinLeft(array('ft' => TBL_FONDO_TIPO), 'fo.fon_fot_id = ft.fot_id', array('fot_id', 'fot_nombre'))
            ->joinLeft(array('pd' => TBL_PRIORIDAD), 'fo.fon_pri_id = pd.pri_id', array('pri_id', 'pri_nombre'))
            ->joinLeft(array('pr' => TBL_PERIODO), 'fo.fon_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'fo.fon_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'fo.fon_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fo.fon_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fo.fon_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'fo.fon_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
            ->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'fo.fon_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
            ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_descripcion', 'tim_simbolo'))
            ->joinLeft(array('us' => TBL_USUARIO), 'fo.fon_usu_id_creador = us.usu_id', array('usu_id'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'fo.fon_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->group('fo.fon_id');

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('fo.fon_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('fo.fon_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);

        $order = 'fo.fon_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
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

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function getListadoFondosOperador($params = '')
    {
        $listaCampos =    [
            'idfondo'       => 'fo.fon_id',
            'periodo'       => 'fo.fon_prd_id',
            'semana'        => 'pi.pdi_numero',
            'codigo'        => 'fo.fon_codigo',
            'area'          => 'ea.ema_area',
            'tipo_pago'     => 'fo.fon_ptp_id',
            'forma_pago'    => 'fo.fon_pfp_id',
            'tipo_moneda'   => 'fo.fon_tim_id',
            'f_registro'    => 'fo.fon_fecha_registro',
            'h_registro'    => 'fo.fon_hora_registro',
            'estado'        => 'fo.fon_estado',
            'motivo_fondo'  => 'fo.fon_motivo',
            'tipo_fondo'    => 'fo.fon_fot_id',
            'creador'		=> 'CONCAT_WS(" ", pe.prs_nombres, pe.prs_apellido_paterno, pe.prs_apellido_materno)'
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
            ->from(array('fo' => TBL_FONDO), array('fon_id', 'fon_sustento_terminado', 'fon_nuevo', 'fon_motivo', 'fon_pri_id', 'fon_fot_id', 'fon_correlativo', 'fon_codigo', 'fon_fecha_registro', 'fon_hora_registro', 'fon_estado', 'fon_usu_id_creador', 'fon_prs_id_creador', 'numero_items' => 'LPAD(COUNT(fd.fod_id ),2,"0")', 'sumatoria_estimado' => 'CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))', 'sumatoria_real' => 'CONCAT(mo.tim_simbolo, " ", SUM(IFNULL(do.dcu_importe,00.00)))'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'fo.fon_id = fd.fod_fon_id', array('fod_id'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id'))
            ->joinLeft(array('re' => TBL_FONDO_RENDICION), 'fo.fon_id = re.fre_fon_id', array('fre_id'))
            ->joinLeft(array('ft' => TBL_FONDO_TIPO), 'fo.fon_fot_id = ft.fot_id', array('fot_id', 'fot_nombre'))
            ->joinLeft(array('pd' => TBL_PRIORIDAD), 'fo.fon_pri_id = pd.pri_id', array('pri_id', 'pri_nombre'))
            ->joinLeft(array('pr' => TBL_PERIODO), 'fo.fon_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'fo.fon_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'fo.fon_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fo.fon_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fo.fon_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'fo.fon_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
            ->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'fo.fon_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
            ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_descripcion', 'tim_simbolo'))
            ->joinLeft(array('us' => TBL_USUARIO), 'fo.fon_usu_id_creador = us.usu_id', array('usu_id'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'fo.fon_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->group('fo.fon_id');

        $idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];

        $sql->where('fo.fon_emp_id = :empresa', array('empresa' => $idEmpresa), TRUE);
        $sql->where('fo.fon_loc_id = :localidad', array('localidad' => $idLocalidad), TRUE);
        
        if($_SESSION[FE_USER_SESSION]['usu_prs_id'] != 16953 && $_SESSION[FE_USER_SESSION]['usu_prs_id'] != 17708  && $_SESSION[FE_USER_SESSION]['usu_prs_id'] != 165 && $_SESSION[FE_USER_SESSION]['usu_prs_id'] != 19 && $_SESSION[FE_USER_SESSION]['usu_prs_id'] != 52 && $_SESSION[FE_USER_SESSION]['usu_prs_id'] != 168){
        	
        
            $sql->where('fon_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
        	
        }
        
        $order = 'fo.fon_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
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

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }

    public function actualizarEstado($idFondo = '', $estado = '', $motivo = '')
    {
        if ($idFondo != '' && $estado != '') {
            // Registro sucesos
            global $scs;

            //registro notificacion
            global $ntf;

            $listaEstadoFondo = [
                1 => HITO_FONDO_INGRESADO,
                2 => HITO_FONDO_APROBADO,
                3 => HITO_FONDO_DESAPROBADO,
                4 => HITO_FONDO_EN_PROCESO,
                5 => HITO_FONDO_COMPLETADO,
                6 => HITO_FONDO_CANCELADO
            ];

            $listaEstadoFondoDetalle =    [
                1 => HITO_FONDO_DETALLE_INGRESADO,
                2 => HITO_FONDO_DETALLE_APROBADO,
                3 => HITO_FONDO_DETALLE_DESAPROBADO,
                4 => HITO_FONDO_DETALLE_EN_PROCESO,
                5 => HITO_FONDO_DETALLE_COMPLETADO,
                6 => HITO_FONDO_DETALLE_CANCELADO
            ];

            $this->update(['fon_estado' => $estado], ['conditions' => 'fon_id = ?', 'bind' => [$idFondo]]);

            // Registrar suceso
            $idSuceso = $scs->registrarSuceso(PROC_FONDO, $idFondo, $listaEstadoFondo[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

            if ($idSuceso !== FALSE) {
                if ($estado == FONDO_ESTADO_ID_INGRESADO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'            => $idFondo,
                        'foa_usu_id_creador'    => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'    => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'              => FONDO_ESTADO_ID_INGRESADO,
                        'foa_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar el ingreso del fondo al supervisor
                    $ntf->notificarIngresoFondoSupervisor($idSuceso, $idFondo);

                    //Actualizamos el estado de todos los documentos si el fondo es de reposición
                    $fondo = (array) (new R())->get(TBL_FONDO, 'fon_id', $idFondo);
                    if ($fondo['fon_fot_id'] == 3) {
                        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                        $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);
                        foreach ($rsFondoDetalle as $itemFondo) {
                            /*$ordenPago = R::get('ws_orden_pago', 'op_dcu_id', $itemFondo['dcu_id']);
                            $idOrden = $ordenPago->op_id;
                            if ($idOrden != '') {
                                $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
                                $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
                            }*/
                            $tblDcnDocumento = new Documentos_Ds_DcnDocumento();
                            $tblDcnDocumento->actualizarEstado($itemFondo['dcu_id'], DCN_DOCUMENTO_ESTADO_ID_INGRESADO);
                        }
                    }
                } elseif ($estado == FONDO_ESTADO_ID_APROBADO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'                     => $idFondo,
                        'foa_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'                         => FONDO_ESTADO_ID_APROBADO,
                        'foa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar la aprobación del fondo al usuario que solicitó el fondo
                    $ntf->notificarAprobacionFondoSolicitante($idSuceso, $idFondo);

                    //Actualizamos el estado de todos los documentos si el fondo es de reposición
                    /* $fondo = R::get('ws_fondo', 'fon_id', $idFondo);
                    if ($fondo->fon_fot_id == 3) {
                        $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                        $rsFondoDetalle = $tblFondoDetalle->getFondoItems($idFondo);
                        foreach ($rsFondoDetalle as $itemFondo) {
                            $ordenPago = R::get('ws_orden_pago', 'op_dcu_id', $itemFondo['dcu_id']);
                            $idOrden = $ordenPago->op_id;
                            if ($idOrden != '') {
                                $tblOrden = new Documentos_Ds_DcnDocumentoOrdenPago();
                                $tblOrden->actualizarEstadoNuevo($idOrden, DCN_DOCUMENTO_ESTADO_ID_APROBADO);
                            }
                        }
                    } */
                } elseif ($estado == FONDO_ESTADO_ID_DESAPROBADO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'                     => $idFondo,
                        'foa_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'                         => FONDO_ESTADO_ID_DESAPROBADO,
                        'foa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar la desaprobación del fondo al usuario que solicitó el fondo 
                    $ntf->notificarDesaprobacionFondoSolicitante($idSuceso, $idFondo);
                } elseif ($estado == FONDO_ESTADO_ID_EN_PROCESO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'                     => $idFondo,
                        'foa_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'                         => FONDO_ESTADO_ID_EN_PROCESO,
                        'foa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar el procesamiento del fondo al usuario de finanzas
                    //$ntf->notificarProcesamientoFondoFinanzas($idSuceso, $idFondo);
                } elseif ($estado == FONDO_ESTADO_ID_COMPLETADO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'                     => $idFondo,
                        'foa_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'               => FONDO_ESTADO_ID_COMPLETADO,
                        'foa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar el cumplimiento del fondo al usuario de finanzas
                    //$ntf->notificarCumplimientoFondoSolicitante($idSuceso, $idFondo);
                } elseif ($estado == FONDO_ESTADO_ID_CANCELADO) {
                    // Registrar la acción
                    $tblFondoAccion = new Fondos_Ds_FondoAccion();

                    $fechaRegistro = new DateTime();

                    $datosFondoAccion = [
                        'foa_fon_id'             => $idFondo,
                        'foa_usu_id_creador'     => $_SESSION[FE_USER_SESSION]['usu_id'],
                        'foa_prs_id_creador'     => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
                        'foa_tipo'                 => FONDO_ESTADO_ID_CANCELADO,
                        'foa_fecha_registro'     => $fechaRegistro->format('Y-m-d'),
                        'foa_hora_registro'     => $fechaRegistro->format('H:i:s')
                    ];

                    if ($motivo != '') {
                        $datosFondoAccion['foa_observacion'] = $motivo;
                    } else {
                        $datosFondoAccion['foa_observacion'] = '';
                    }

                    $tblFondoAccion->insert($datosFondoAccion);

                    // Notificar el cumplimiento del fondo al usuario de finanzas
                    //$ntf->notificarCumplimientoFondoSolicitante($idSuceso, $idFondo);
                }

                $tblFondo = new Fondos_Ds_Fondo();
                $tblFondoDetalle = new Fondos_Ds_FondoDetalle();
                $tblFondoRendicion = new Fondos_Ds_FondoRendicion();
                $tblFondoRendicionDetalle = new Fondos_Ds_FondoRendicionDetalle();

                $tblFondoDetalle->update(['fod_estado' => $estado], ['conditions' => 'fod_fon_id = ?', 'bind' => [$idFondo]]);

                $rsFondoDetalle = $tblFondoDetalle->getAll(['fod_fon_id' => $idFondo]);

                if ($rsFondoDetalle !== FALSE) {
                    foreach ($rsFondoDetalle  as $item) {
                        $scs->registrarSuceso(PROC_FONDO_DETALLE, $item['fod_id'], $listaEstadoFondoDetalle[$estado], $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                    }
                }

                /* SOLO PARA RENDICIONES */
                if ($estado == FONDO_ESTADO_ID_COMPLETADO) {
                    $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);

                    if ($rsFondoRendicion !== FALSE) {
                        // COMPLETA RENDICIÓN
                        $tblFondoRendicion->update(['fre_estado' => FONDO_RENDICION_ESTADO_ID_COMPLETADO], ['conditions' => 'fre_fon_id = ?', 'bind' => [$idFondo]]);
                        $scs->registrarSuceso(PROC_FONDO_RENDICION, $rsFondoRendicion['fre_id'], HITO_FONDO_RENDICION_COMPLETADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                        // COMPLETA DETALLE RENDICIÓN
                        $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getAll(['frd_fre_id' => $rsFondoRendicion['fre_id']]);

                        if ($rsFondoRendicionDetalle !== FALSE) {
                            $tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_COMPLETADO], ['conditions' => 'frd_fre_id = ?', 'bind' => [$rsFondoRendicion['fre_id']]]);

                            foreach ($rsFondoRendicionDetalle  as $item) {
                                $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $item['frd_id'], HITO_FONDO_RENDICION_DETALLE_COMPLETADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                            }
                        }
                    }
                } elseif ($estado == FONDO_ESTADO_ID_CANCELADO) {
                    $rsFondoRendicion = $tblFondoRendicion->getRow(['fre_fon_id' => $idFondo]);

                    if ($rsFondoRendicion !== FALSE) {
                        // CANCELA RENDICION
                        $tblFondoRendicion->update(['fre_estado' => FONDO_RENDICION_ESTADO_ID_CANCELADO], ['conditions' => 'fre_fon_id = ?', 'bind' => [$idFondo]]);
                        $scs->registrarSuceso(PROC_FONDO_RENDICION, $rsFondoRendicion['fre_id'], HITO_FONDO_RENDICION_CANCELADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);

                        // CANCELA RENDICION DETALLE
                        $rsFondoRendicionDetalle = $tblFondoRendicionDetalle->getAll(['frd_fre_id' => $rsFondoRendicion['fre_id']]);

                        if ($rsFondoRendicionDetalle !== FALSE) {
                            $tblFondoRendicionDetalle->update(['frd_estado' => FONDO_RENDICION_DETALLE_ESTADO_ID_CANCELADO], ['conditions' => 'frd_fre_id = ?', 'bind' => [$rsFondoRendicion['fre_id']]]);

                            foreach ($rsFondoRendicionDetalle  as $item) {
                                $scs->registrarSuceso(PROC_FONDO_RENDICION_DETALLE, $item['frd_id'], HITO_FONDO_RENDICION_DETALLE_CANCELADO, $_SESSION[FE_USER_SESSION]['__persona_empresa']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_area']['ema_id']);
                            }
                        }
                    }
                }
                
            	try {
                	//Completar tarea de registrado
					$tblTarea = new Tareas_Ds_Tarea();
					$tblTarea->crearTarea($idFondo,'', $listaEstadoFondo[$estado], MOD_SUB_LISTADO_FONDOS);
        
				} catch (\Throwable $th) {
					$fd = fopen(DOC_ROOT . DS . 'tarea.log', "a");
					$str = $th->getMessage();
					fwrite($fd, $th->getMessage() . "\n\n");
					fclose($fd);
				}
            }
        }
    }

    public function getFondoSustento($idFondo = '')
    {
        if ($idFondo != '') {
            $sql = new Fw_Ds_Select();

            $sql->select()
                ->from(array('fo' => $this->tableName))
                //->joinLeft(array('rd' => TBL_FONDO_RENDICION_DETALLE), 'fd.fod_id = rd.frd_fod_id', array('frd_id', 'frd_monto_entregado', 'frd_estado'))
                ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fo.fon_id = do.dcu_fod_id', array('dcu_id', 'dcu_estado', 'dcu_cdo_id', 'dcu_usu_id_propietario', 'dcu_serie', 'dcu_numero', 'dcu_serie_numero' => 'IF(dcu_serie_numero != "", dcu_serie_numero, "- - -")', 'dcu_tdo_id', 'dcu_fecha_recepcion', 'dcu_fecha_emision', 'dcu_fecha_vencimiento', 'dcu_rte_numero' => 'IF(dcu_rte_numero != "", dcu_rte_numero, "- - -")', 'dcu_rte_nombre' => 'IF(dcu_rte_nombre != "", dcu_rte_nombre, "- - -")', 'dcu_importe', 'importe' => 'dcu_importe', 'dcu_importe' => 'IF(dcu_importe_neto != "", CONCAT(tim_simbolo," ",dcu_importe_neto), "- - -")', 'fecha_registro_format' => 'DATE_FORMAT(do.dcu_fecha_registro, "%d/%m/%Y")'))
                ->joinLeft(array('ds' => TBL_DCN_DOCUMENTO_SUNAT), 'do.dcu_id = ds.dcs_dcu_id', array('dcs_id', 'dcs_nombre_archivo_xml'))
                //->joinLeft(array('da' => TBL_DCN_DOCUMENTO_ARCHIVO), 'do.dcu_id = da.dca_dcu_id', array('dca_id'))
                ->joinLeft(array('td' => TBL_DCN_TIPO_DOCUMENTO), 'do.dcu_tdo_id = td.tdo_id', array('tdo_id', 'tdo_nombre' => 'IF(tdo_nombre != "", tdo_nombre, "- - -")'))
                ->joinLeft(array('em' => TBL_EMPRESA), 'fo.fon_emp_id = em.emp_id', array('emp_id', 'emp_nombre'))
                ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fo.fon_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
                ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fo.fon_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
                ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_simbolo', 'tim_descripcion'))
                ->where('do.dcu_fondo_nuevo = :fondoNuevo', ['fondoNuevo' => 1], true)
                ->where('fo.fon_id = :idFondo', ['idFondo' => $idFondo], true)
                ->where('do.dcu_eliminado = :eliminado', ['eliminado' => 0], true)
                ->where('fo.fon_eliminado = :eliminado', ['eliminado' => 0], true);

            $sql->prepare();

            return $sql->fetchAll();
        }
        return [];
    }

    public function getSumatoriaDocumentosValidadosReembolso($documentosSustentados)
    {
        $suma = 0;
        $documentosAprobados = [
            ID_TIPO_DOC_PLANILLA_MOVILIDAD,
            ID_TIPO_DOC_RECIBO_INTERNET,
            ID_TIPO_DOC_RECIBO_LUZ,
            ID_TIPO_DOC_RECIBO_AGUA,
            ID_TIPO_DOC_RECIBO_GAS,
            ID_TIPO_DOC_RECIBO_TELEFONIA,
            ID_TIPO_DOC_OTRO_SERVICIO_PUBLICO,
            ID_TIPO_DOC_PLANILLA,
            ID_TIPO_DOC_TRIBUTO,
            ID_TIPO_DOC_COMPROBANTE_PAGO_BANCARIO,
        ];
        $documentosVerificados = [
        	ID_TIPO_DOC_PLANILLA_MOVILIDAD,
            ID_TIPO_DOC_FACTURA_ELECTRONICA,
            ID_TIPO_DOC_FACTURA_MANUAL,
            ID_TIPO_DOC_FACTURA_POR_REGULARIZAR,
            ID_TIPO_DOC_RECIBO_HONORARIO_ELECTRONICO,
            ID_TIPO_DOC_RECIBO_HONORARIO_MANUAL,
            ID_TIPO_DOC_FACTURA_NO_DOMICILIADA,
            ID_TIPO_DOC_OTRO_DOCUMENTO,
        ];
        foreach ($documentosSustentados as $key => $documento) {
            switch ($documento['dcu_estado']) {
                case DCN_DOCUMENTO_ESTADO_ID_APROBADO:
                    if ($documento['dcu_loc_id'] == ID_LOCALIDAD_LIMA) {
                        if (in_array($documento['dcu_tdo_id'], $documentosAprobados)) {
                            $suma += $documento['dcu_importe_sin_simbolo'];
                        }
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_APROBADO_ADM:
                    if ($documento['dcu_loc_id'] != ID_LOCALIDAD_LIMA) {
                        if (in_array($documento['dcu_tdo_id'], $documentosAprobados)) {
                            $suma += $documento['dcu_importe_sin_simbolo'];
                        }
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_VERIFICADO:
                    if (in_array($documento['dcu_tdo_id'], $documentosVerificados)) {
                        $suma += $documento['dcu_importe_sin_simbolo'];
                    }
                    break;
                case DCN_DOCUMENTO_ESTADO_ID_PAGADO:
                    $suma += $documento['dcu_importe_sin_simbolo'];
                    break;
                default:
                    # code...
                    break;
            }
        }
        return $suma;
    }
    
    
    
    
    
    
    
    
    
    public function getListadoFondos($params = '',$tipo)
    {
        $listaCampos =    [
            'idfondo'       => 'fo.fon_id',
            'periodo'       => 'fo.fon_prd_id',
            'semana'        => 'pi.pdi_numero',
            'codigo'        => 'fo.fon_codigo',
            'area'          => 'ea.ema_area',
            'tipo_pago'     => 'fo.fon_ptp_id',
            'forma_pago'    => 'fo.fon_pfp_id',
            'tipo_moneda'   => 'fo.fon_tim_id',
            'f_registro'    => 'fo.fon_fecha_registro',
            'h_registro'    => 'fo.fon_hora_registro',
            'estado'        => 'fo.fon_estado',
            'motivo_fondo'  => 'fo.fon_motivo',
            'tipo_fondo'    => 'fo.fon_fot_id',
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
            ->from(array('fo' => $this->tableName), array('fon_id', 'fon_sustento_terminado', 'fon_nuevo', 'fon_motivo', 'fon_pri_id', 'fon_fot_id', 'fon_correlativo', 'fon_codigo', 'fon_fecha_registro', 'fon_hora_registro', 'fon_estado', 'fon_usu_id_creador', 'fon_prs_id_creador', 'numero_items' => 'LPAD(COUNT(fd.fod_id ),2,"0")', 'sumatoria_estimado' => 'CONCAT(mo.tim_simbolo, " ", SUM(fd.fod_monto_estimado))', 'sumatoria_real' => 'CONCAT(mo.tim_simbolo, " ", SUM(IFNULL(do.dcu_importe,00.00)))'))
            ->joinLeft(array('fd' => TBL_FONDO_DETALLE), 'fo.fon_id = fd.fod_fon_id', array('fod_id'))
            ->joinLeft(array('do' => TBL_DCN_DOCUMENTO), 'fd.fod_id = do.dcu_fod_id', array('dcu_id'))
            ->joinLeft(array('re' => TBL_FONDO_RENDICION), 'fo.fon_id = re.fre_fon_id', array('fre_id'))
            ->joinLeft(array('ft' => TBL_FONDO_TIPO), 'fo.fon_fot_id = ft.fot_id', array('fot_id', 'fot_nombre'))
            ->joinLeft(array('pd' => TBL_PRIORIDAD), 'fo.fon_pri_id = pd.pri_id', array('pri_id', 'pri_nombre'))
            ->joinLeft(array('pr' => TBL_PERIODO), 'fo.fon_prd_id = pr.prd_id', array('prd_id', 'prd_periodo'))
            ->joinLeft(array('pi' => TBL_PERIODO_SEMANA_ISO), 'fo.fon_pdi_id = pi.pdi_id', array('pdi_id', 'pdi_numero'))
            ->joinLeft(array('em' => TBL_EMPRESA), 'fo.fon_emp_id = em.emp_id', array('emp_id', 'emp_nombre', 'emp_abreviatura'))
            ->joinLeft(array('lo' => TBL_LOCALIDAD), 'fo.fon_loc_id = lo.loc_id', array('loc_id', 'loc_nombre'))
            ->joinLeft(array('ea' => TBL_EMPRESA_AREA), 'fo.fon_ema_id = ea.ema_id', array('ema_id', 'ema_area'))
            ->joinLeft(array('tp' => TBL_PRP_TIPO_PAGO), 'fo.fon_ptp_id = tp.ptp_id', array('ptp_id', 'ptp_nombre'))
            ->joinLeft(array('fp' => TBL_PRP_FORMA_PAGO), 'fo.fon_pfp_id = fp.pfp_id', array('pfp_id', 'pfp_nombre'))
            ->joinLeft(array('mo' => TBL_FCT_TIPO_MONEDA), 'fo.fon_tim_id = mo.tim_id', array('tim_id', 'tim_codigo', 'tim_descripcion', 'tim_simbolo'))
            ->joinLeft(array('us' => TBL_USUARIO), 'fo.fon_usu_id_creador = us.usu_id', array('usu_id'))
            ->joinLeft(array('pe' => TBL_PERSONA), 'fo.fon_prs_id_creador = pe.prs_id', array('creador' => 'CONCAT_WS(" ", prs_nombres, prs_apellido_paterno, prs_apellido_materno)'))
            ->where('fo.fon_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->where('fd.fod_eliminado = :eliminado', array('eliminado' => 0), TRUE)
            ->group('fo.fon_id');
            
            $sql->where('fo.fon_emp_id = :empresa', array('empresa' => $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']), TRUE);
            
            if($_SESSION[FE_USER_SESSION]['usu_id'] != 1){
            	
            	 if($tipo != ID_USUARIO_ADMINISTRADOR && $tipo != ID_USUARIO_FINANCIERO){
            	
            		$sql->where('fo.fon_loc_id = :localidad', array('localidad' => $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id']), TRUE);
            	
            		if($tipo != ID_USUARIO_OPERADOR){
            		
            			$sql->where('fon_usu_id_creador = :idcreador', array('idcreador' => $_SESSION[FE_USER_SESSION]['usu_id']), TRUE);
            		}
            	
            	}

            }

        $order = 'fo.fon_id DESC';

        if ($params != '' && is_array($params)) // Para aplicación de filtros y ordenes segun envio del kendo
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

        if ($params != '' && is_array($params)) {
            if (is_object($params[0])) {
                $sql->limit($params[0]->skip, $params[0]->pageSize);
            }
        }

        $sql->prepare();

        return ['rs' => $sql->fetchAll(), 'total' => $TotalRegistros];
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
}
