<?php
require_once(dirname(dirname(__FILE__)) . '/core/mssql_pivot.php');

// AVISO //

// Este archivo no esta funcionando, en el caso de que funcione esta aliado a un archivo del servidor de DESARROLLO //
// La ubicacion de desarrollo es en la carpeta Erp / syncproduccion / syncPlanillaProduccion.php //

//  Este script como el otro ejecutan la sincronizacion de los trabajadores de todas las empresas, el script de desarrollo es mas completo //

$empresas = [
    19 => 'PLMSG',
    20 => 'PLPFZ',
    31 => 'PLPSWAKA',
    42 => 'PLMARCAMPO',
    43 => 'PLPFM',
];

$tblPersona = new Personas_Ds_Persona();
$tblPersonaEmpresa = new Personas_Ds_PersonaEmpresa();
$tblEmpresaArea = new Empresas_Ds_EmpresaArea();
$tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
$tblEmpresaTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
$tblPersonaLocalidad = new Personas_Ds_PersonaLocalidad();

regCronLog('Inició', 'syncPlanillaStarsoft');
foreach ($empresas as $keyEmpresa => $empresa) {
    $trabajadores = (new Fw_Ds_MsSqlPivot())->mainGetAll('_MAIN_FETCH_ALL', $empresa, 'TRABAJADORES');
    var_dump("Empresa: $empresa");
    foreach ($trabajadores as $keyTrabajador => $trabajador) {
        if (trim($trabajador['DOCIDEN']) != '') {
            $tipoDocumento = (array) (new R())->get(TBL_TIPO_DOCUMENTO_IDENTIDAD, 'tdi_codigo', $trabajador['TIPDOC']);
            $rsPersona = $tblPersona->getRow([
                'prs_doi_id'        => $tipoDocumento['tdi_id'],
                'prs_doi_numero'    => $trabajador['DOCIDEN'],
                'prs_invisible'     => 0,
            ]);
            $sexo = ($trabajador['SEXO'] == 0) ? 2 : 1;
            $estadoCivil = [
                //Starsoft => ERP
                0 => 1, //Soltero
                1 => 2, //Casado
                2 => 5, //Conviviente
                3 => 4, //Divorciado
                4 => 3, //Viudo
            ];

            if ($trabajador['SITUACIÓN'] == 0 || $trabajador['SITUACIÓN'] == 1) {
                $estado = ID_PERSONA_ESTADO_ACTIVO;
            } elseif ($trabajador['SITUACIÓN'] == 2 || $trabajador['SITUACIÓN'] == 3) {
                $estado = ID_PERSONA_ESTADO_DE_BAJA;
            } else {
                $estado = ID_PERSONA_ESTADO_BLOQUEADO;
            }

            if ($rsPersona === false) {
                $fechaRegistro = new DateTime();
                $dataPersona = [
                    'prs_codigo_unico'      => $tblPersona->generarCodigoUnicoPersona(),
                    'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                    'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                    'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                    'prs_gro_id'            => $sexo,
                    'prs_doi_id'            => $tipoDocumento['tdi_id'],
                    'prs_doi_numero'        => $trabajador['DOCIDEN'],
                    'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                    'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                    'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                    'prs_telefono_1'        => $trabajador['TELEFONO'],
                    'prs_fecha_registro'    => $fechaRegistro->format('Y-m-d'),
                    'prs_hora_registro'     => $fechaRegistro->format('H:i:s'),
                    'prs_estado'            => $estado,
                    'prs_situacion'         => $trabajador['SITUACIÓN'],
                ];
                $idPersona = $tblPersona->insert($dataPersona);
            } else {
                $idPersona = $rsPersona['prs_id'];
                $dataPersona = [
                    'prs_nombres'           => trim(bmgIsoToUtf($trabajador['NOMBRE'])),
                    'prs_apellido_paterno'  => trim(bmgIsoToUtf($trabajador['APEPAT'])),
                    'prs_apellido_materno'  => trim(bmgIsoToUtf($trabajador['APEMAT'])),
                    'prs_gro_id'            => $sexo,
                    'prs_fecha_nacimiento'  => $trabajador['FECHANAC'],
                    'prs_stc_id'            => $estadoCivil[$trabajador['ESTADOCIVIL']],
                    'prs_email_1'           => trim(bmgIsoToUtf($trabajador['EMAIL'])),
                    'prs_telefono_1'        => $trabajador['TELEFONO'],
                    'prs_estado'            => $estado,
                    'prs_situacion'         => $trabajador['SITUACIÓN'],
                ];
                $tblPersona->update($dataPersona, ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
            }

            $rsPersonaEmpresa = $tblPersonaEmpresa->getRow([
                'phe_prs_id' => $idPersona,
                'phe_emp_id' => $keyEmpresa,
                'phe_estado' => 1,
            ]);
            $rsEmpresaArea = $tblEmpresaArea->getRow([
                'ema_codigo' => $trabajador['AREA'],
                'ema_emp_id' => $keyEmpresa,
                'ema_estado' => 1,
            ]);
            $rsEmpresaCargo = $tblEmpresaCargo->getRow([
                'emc_codigo' => $trabajador['COD_CARGO'],
                'emc_emp_id' => $keyEmpresa,
                'emc_estado' => 1,
            ]);
            $rsEmpresaTipoTrabajador = $tblEmpresaTipoTrabajador->getRow([
                'etr_codigo' => $trabajador['TIPOTRAB'],
                'etr_emp_id' => $keyEmpresa,
                'etr_estado' => 1,
            ]);

            $tblPersonaEmpresa->update([
                'phe_ema_id' => null,
                'phe_emc_id' => null,
                'phe_etr_id' => null,
                'phe_principal' => 0,
            ], ['conditions' => 'phe_prs_id = ?', 'bind' => [$idPersona]]);

            if ($rsPersonaEmpresa === false) {
                $tblPersonaEmpresa->insert([
                    'phe_prs_id'    => $idPersona,
                    'phe_emp_id'    => $keyEmpresa,
                    'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                    'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                    'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                    'phe_estado'    => 1,
                    'phe_principal' => 1,
                ]);
            } else {
                $tblPersonaEmpresa->update([
                    'phe_ema_id'    => $rsEmpresaArea['ema_id'],
                    'phe_emc_id'    => $rsEmpresaCargo['emc_id'],
                    'phe_etr_id'    => $rsEmpresaTipoTrabajador['etr_id'],
                    'phe_principal' => 1,
                    'phe_estado'    => 1,
                ], ['conditions' => 'phe_id = ?', 'bind' => [$rsPersonaEmpresa['phe_id']]]);
            }

            if ($keyEmpresa == 42) { //MCP sí hay forma de identificar la localidad en TIPOCUENTATRAB
                $localidad = ID_LOCALIDAD_LIMA; // Lima
                if (trim($trabajador['TIPCTAX']) != '') {
                    if (in_array($trabajador['TIPCTAX'], [1])) {
                        $localidad = ID_LOCALIDAD_LIMA; // Lima
                    } elseif (in_array($trabajador['TIPCTAX'], [2, 3, 6])) {
                        $localidad = ID_LOCALIDAD_PAITA;  // Paita
                    } elseif (in_array($trabajador['TIPCTAX'], [4, 5, 7])) {
                        $localidad = ID_LOCALIDAD_SULLANA;  // Sullana
                    } elseif (in_array($trabajador['TIPCTAX'], [8])){
                    	$localidad = ID_LOCALIDAD_CHALACALA;  // Chalacala
                    }
                    
                    $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                        'prl_prs_id'    => $idPersona,
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                        'prl_loc_id'    => $localidad,
                    ]);
                } else {
                    $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                        'prl_prs_id'    => $idPersona,
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                    ]);
                }

                $tblPersonaLocalidad->update([
                    'prl_estado'    => 2,
                    'prl_presente'  => 0,
                ], ['conditions' => 'prl_prs_id = ?', 'bind' => [$idPersona]]);

                if ($rsPersonaLocalidad !== false) {
                    $tblPersonaLocalidad->update([
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                    ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                } else {
                    $tblPersonaLocalidad->insert([
                        'prl_prs_id'    => $idPersona,
                        'prl_loc_id'    => $localidad,
                        'prl_estado'    => 1,
                        'prl_presente'  => 1,
                    ]);
                }
            } else {
                $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                    'prl_prs_id'    => $idPersona,
                    'prl_estado'    => 1,
                    'prl_presente'  => 1,
                ]);
                if ($rsPersonaLocalidad === false) {
                    $rsPersonaLocalidad = $tblPersonaLocalidad->getRow([
                        'prl_prs_id' => $idPersona,
                        'prl_loc_id' => ID_LOCALIDAD_LIMA,
                    ]);
                    if ($rsPersonaLocalidad !== false) {
                        $tblPersonaLocalidad->update([
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ], ['conditions' => 'prl_id = ?', 'bind' => [$rsPersonaLocalidad['prl_id']]]);
                    } else {
                        $tblPersonaLocalidad->insert([
                            'prl_prs_id'    => $idPersona,
                            'prl_loc_id'    => ID_LOCALIDAD_LIMA,
                            'prl_estado'    => 1,
                            'prl_presente'  => 1,
                        ]);
                    }
                }
            }

            $tblPersona->update([
                'prs_sync_starsoft' => 1,
            ], ['conditions' => 'prs_id = ?', 'bind' => [$idPersona]]);
        } else {
            var_dump('Error(Empresa: ' . $empresa . ', CODTRAB: ' . $trabajador['CODTRAB']);
        }
        
        var_dump('Trabajador: '.$idPersona . ' - Localidad: '.$localidad);
    }
    var_dump('N° trabajadores: ' . count($trabajadores));
}

$tblPersona->update([
    'prs_estado' => ID_PERSONA_ESTADO_ACTIVO,
], ['conditions' => 'prs_sync_starsoft != ?', 'bind' => [1]]);

var_dump('Se bloquearon los usuarios que no figuran en el Starsoft');

$tblPersona->update([
    'prs_sync_starsoft' => 0,
], ['conditions' => 'prs_id is not ?', 'bind' => [null]]);

var_dump('Finalizo la sincronizacion');

regCronLog('Finalizó', 'syncPlanillaStarsoft');
