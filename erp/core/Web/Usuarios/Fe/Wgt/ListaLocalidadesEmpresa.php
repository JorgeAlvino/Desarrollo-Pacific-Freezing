<?php

class Usuarios_Fe_Wgt_ListaLocalidadesEmpresa
{
    public function render()
    {
        $idEmpresa = $_POST['idEmpresa'];

        $tblEmpresaOrganizacion = new Empresas_Ds_EmpresaOrganizacion();
        $tblLocalidad = new Main_Ds_Localidad();

        $rsEmpresaOrganizacion = $tblEmpresaOrganizacion->getAll(['emo_emp_id' => $idEmpresa, 'emo_estado' => 1]);

        $rsLocalidades = [];

        foreach ($rsEmpresaOrganizacion as $key => $empresaOrganizacion) {
            $rsLocalidades[] = $tblLocalidad->getRow(['loc_id' => $empresaOrganizacion['emo_loc_id']]);
        }

        $volt = new Volt();

        $volt->rsLocalidades = $rsLocalidades;

        return $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_localidades_empresa.tpl');
    }
}
