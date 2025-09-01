<?php

class Personas_Fe_NuevaPersona
{
    public function render()
    {
        exit();
        if (!bmgLogged(FE_USER_SESSION)) {
            bmgRedirect('/main/login');
        }

        $tblTipoDocumentoIdentidad = new Fw_Ds_TipoDocumentoIdentidad();
        $rsTipoDocumentoIdentidad = $tblTipoDocumentoIdentidad->getLista();

        $tblPersonaEstadoCivil = new Personas_Ds_PersonaEstadoCivil();
        $rsEstadoCivil = $tblPersonaEstadoCivil->getLista();

        $tblEmpresa = new Empresas_Ds_Empresa();
        $rsEmpresas = $tblEmpresa->getLista();

        $tblEmpresaArea = new Empresas_Ds_EmpresaArea();
        $rsEmpresaAreas = $tblEmpresaArea->getLista();

        $tblEmpresaCargo = new Empresas_Ds_EmpresaCargo();
        $rsEmpresaCargos = $tblEmpresaCargo->getLista();

        $tblTipoTrabajador = new Empresas_Ds_EmpresaTipoTrabajador();
        $rsTipoTrabajador = $tblTipoTrabajador->getListaFormat();

        $tblLocalidad = new Main_Ds_Localidad();
        $rsLocalidades = $tblLocalidad->getLista();

        $fotoNombreRandom = strtolower(bmgRandomString('6'));

        $volt = new Volt();

        $volt->rsTipoDocumentoIdentidad = $rsTipoDocumentoIdentidad;
        $volt->rsEstadoCivil = $rsEstadoCivil;
        $volt->rsEmpresas = $rsEmpresas;
        $volt->rsEmpresaAreas = $rsEmpresaAreas;
        $volt->rsEmpresaCargos = $rsEmpresaCargos;
        $volt->rsTipoTrabajador = $rsTipoTrabajador;
        $volt->rsLocalidades = $rsLocalidades;
        $volt->fotoNombreRandom = $fotoNombreRandom;

        sendJson($volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'nueva_persona.tpl'));
    }
}
