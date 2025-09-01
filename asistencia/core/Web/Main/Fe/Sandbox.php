<?php

class Main_Fe_Sandbox
{

    private $tableName = 'ws_empresa_tipo_trabajador';

    public function render()
    {
        $this->getidobreros();
        exit();
    }

    private function getidobreros()
    {
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['etp' => $this->tableName], ['ids' => 'group_concat(etp.etr_id)'])
            ->where('etp.etr_codigo = :codigo', ['codigo' => 20], true)
            ->where('etp.etr_descripcion like :descripcion', ['descripcion' => '%obrero%'], true)
            //->where('etp.etr_estado = :estado', ['estado' => 1], true);
        ;

        $sql->group('etr_codigo');

        $sql->prepare();

        $array1 = explode(',', $sql->fetchRow()['ids']);

        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['etp' => $this->tableName], ['ids' => 'group_concat(etp.etr_id)'])
            ->where('etp.etr_codigo in (64, 76)', [], false)
            //->where('etp.etr_emp_id = :farms', ['farms' => 43], true)
            //->where('etp.etr_estado = :estado', ['estado' => 1], true);
        ;

        $sql->group('etr_codigo');

        $sql->prepare();

        $array2 = explode(',', $sql->fetchRow()['ids']);

        //return [2, 19, 39, 57, 67, 85, 95, 113, 122, 140, 150, 168, 177];


        var_dump(array_merge($array1, $array2));
    }

    private function test07062022()
    {
        $tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
        $rs = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();
        var_dump($rs);
        exit();
        $sql = new Fw_Ds_Select();

        $sql->select()
            ->from(['pe' => 'ws_persona'])
            ->joinInner(['pem' => 'ws_persona_ws_empresa'], 'prs_id=phe_prs_id')
            ->where('pe.prs_invisible = 0', [], true)
            ->where('pem.phe_emp_id = 42', [], true)
            ->where('pem.phe_principal = 1', [], true)
            ->where('pem.phe_estado = 1', [], true);

        $sql->prepare();

        $result = $sql->fetchAll();

        foreach ($result as $key => $persona) {

            $dniPersona = $persona['prs_codigo_unico'];
            $tipoAsistencia = '1'; //1 entrada 2 salida
            $contenidoComision = $_POST['iptContenidoComision'];
            $keyLocalidad = $_POST['keyLocalidad'];

            $tblUsuario = new Main_Ds_Usuario();

            $dsRegistry = new Fw_Ds_Registry();

            $valorValidacion = $dsRegistry->getCampoValidacionAsistenciaEmpleado();

            $tblPersona = new Main_Ds_Persona();

            $rsPersonaTmp = $tblPersona->getPersonaIdToDni($dniPersona);


            $tblEmpresaTipoTrabajador = new Main_Ds_EmpresaTipoTrabajador();
            $idsTipoTrabajadorObrero = $tblEmpresaTipoTrabajador->getIdTipoTrabajadorObrero();

            if ($rsPersonaTmp !== false) {
                if (!in_array($rsPersonaTmp['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) {
                    $rsPersona = $tblPersona->getPersonaIdToDni($dniPersona, 1, $valorValidacion);
                } else {
                    $rsPersona = $rsPersonaTmp;
                }
            }

            $status = 1;

            if ($rsPersona !== false) {
                $rsPersona['key_localidad'] = $keyLocalidad;

                $tblLocalidad = new Main_Ds_Localidad();
                $tblLocalidadAcceso = new Main_Ds_LocalidadAcceso();

                $rsLocalidadAcceso = $tblLocalidadAcceso->getRow(['loa_key' => $keyLocalidad, 'loa_estado' => 1]);
                $rsLocalidad = $tblLocalidad->getRow(['loc_id' => $rsLocalidadAcceso['loa_loc_id']]);

                $rsPersona['localidad_id'] = $rsLocalidad['loc_id'];

                $rsPersona['persona_ficha_html'] = (new Main_Fe_Wgt_FichaPersona())->render($rsPersona);

                if ($rsPersona['persona_estado'] == 1) { //activo
                    if ($tipoAsistencia == 3 || $tipoAsistencia == 4 || $tipoAsistencia == 5 || $tipoAsistencia == 6) {
                    } else {
                        if ($rsPersona['persona_ingreso'] == 0 && $tipoAsistencia == 1) { //el personal NO esta en planta y es ingreso
                            $tblPersonaTarjetaAsistencia = new Main_Ds_PersonaTarjetaAsistencia();

                            if (in_array($rsPersona['persona_tipo_trabajador_id'], $idsTipoTrabajadorObrero)) { //cuando es personal obrero
                                if (!$tblPersonaTarjetaAsistencia->verificarDni($rsPersona['persona_dni'])) { //verificar que aun no este en uso en la tabla temporal
                                    $status = 2;
                                } else {
                                    $error = 'Aún figura el registro como INGRESO';
                                }
                            } else {
                                /* if ($valorValidacion == 'CODIGO') {
                                    $valorVerificacion = $rsPersona['persona_codigo'];
                                } else {
                                    $valorVerificacion = $rsPersona['persona_dni'];
                                }

                                if (!$tblPersonaTarjetaAsistencia->verificarDni($valorVerificacion)) { //verificar que aun no este en uso en la tabla temporal
                                    $tblPersonaAsistencia = new Main_Ds_PersonaAsistencia();

                                    if (!$tblPersonaAsistencia->existeRegistroHoy($rsPersona['persona_id'])) { // solo se regista un ingreso y una salida //Se da paso que las multiples marcaciones en día y noche
                                        $idAsistencia = $tblPersonaAsistencia->registrarIngresoAsistencia($rsPersona);

                                        if ($idAsistencia !== FALSE) {
                                            $status = 2;

                                            $rsPersonaAsistencia = $tblPersonaAsistencia->getRow(['pra_id' => $idAsistencia]);
                                        } else {
                                            $error = 'No se ha podido registrar su acceso';
                                        }
                                    } else {
                                        $error = 'Ups! Ya tiene un registro de inicio y salida el día de hoy.';
                                    }
                                } else {
                                    $error = 'Aún figura el registro como INGRESO';
                                } */
                            }
                        } else {
                            $error = 'YA tiene un registro de INGRESO';
                        }
                    }
                } else {
                    continue;
                    $error = 'La Persona no puede ingresar, Consultar con Recursos Humanos';
                }
            } else {
                $error = 'El DNI/CODIGO no existe';
            }

            $response = ['status' => $status, 'data' => $persona['prs_doi_numero'] . ': ' . $persona['prs_codigo_unico'], 'error' => $error];

            echo json_encode($response) . '<br>';
        }
    }
}
