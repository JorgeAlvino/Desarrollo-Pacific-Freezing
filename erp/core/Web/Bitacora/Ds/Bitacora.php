<?php

class Bitacora_Ds_Bitacora extends Fw_Ds_Ds
{
    private $tableName = TBL_BITACORA;
    private $tableId = 'ws_bit_id';
    private $tableEstado = 'ws_bit__edo_id';

    public function getTable() {
        return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
    }

    function __construct()
    {
        $this->table = $this->tableName;
    }
    
    public function Listado($datos){

        $listaCampos = [
            'ws_bit_id' => '_b.ws_bit_id',
            'orderId' => '_b.ws_bit_id',
            'ws_bit__edo_id' => '_b.ws_bit__edo_id', // estado
            'ws_bit__mod_id' => '_b.ws_bit__mod_id', // modulo
            'ws_bit_sub__mod_id' => '_b.ws_bit_sub__mod_id', // sub modulo
            'ws_bit_root_id' => '_b.ws_bit_root_id', // root id
            'ws_bit_entidad' => '_b.ws_bit_entidad', // entidad
            'ws_bit_entidad_id' => '_b.ws_bit_entidad_id', // id de la entidad
            'ws_bit_parent_id' => '_b.ws_bit_parent_id', // id del padre
            'ws_bit__acc_id' => '_b.ws_bit__acc_id', // accion
            'ws_bit_impacto' => '_b.ws_bit_impacto', // impacto
            'ws_bit_event_id' => '_b.ws_bit_event_id', // event id
            'ws_bit__usu_id' => '_b.ws_bit__usu_id', // usuario
            'ws_bit__prs_id' => '_b.ws_bit__prs_id', // persona
            'ws_bit__emp_id' => '_b.ws_bit__emp_id', // empresa
            'ws_bit__loc_id' => '_b.ws_bit__loc_id', // localidad
            'ws_bit_ip' => '_b.ws_bit_ip', // ip
            'ws_bit_fecha_created_' => "DATE_FORMAT( CONVERT_TZ(_b.ws_bit_fecha_created_, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')", // start
            'ws_bit_fecha_updated_' => '_b.ws_bit_fecha_updated_', // end
            'start' => "DATE_FORMAT( CONVERT_TZ(_b.ws_bit_fecha_created_, @@session.time_zone, '+00:00')  ,'%Y-%m-%dT%H:%i:%s.000Z')", // start
        ];

        $jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

        $joins = [
            'modulo' => $jsonJoin->modulo ?? true,
            'submodulo' => $jsonJoin->submodulo ?? true,
            'accion' => $jsonJoin->accion ?? true,
            'usuario' => $jsonJoin->usuario ?? true,
            'persona' => $jsonJoin->persona ?? true,
            'empresa' => $jsonJoin->empresa ?? true,
            'localidad' => $jsonJoin->localidad ?? true,
            'estado' => $jsonJoin->estado ?? true
        ];
        
        $sql = new Fw_Ds_Select();
        
        $sql->select()
            ->from(['_b' => $this->tableName]);

        if($joins['modulo']){ $sql->joinLeft(['_mod' => TBL_MODULO], '_mod.mod_id = _b.ws_bit__mod_id', ['mod_id', 'mod_nombre']); }

        if($joins['submodulo']){ $sql->joinLeft(['_smod' => TBL_MODULO], '_smod.mod_id = _b.ws_bit_sub__mod_id', ['smod_id' => '_smod.mod_id', 'smod_nombre' => '_smod.mod_nombre']); }

        if($joins['accion']){ $sql->joinLeft(['_acc' => TBL_ACCION], '_acc.acc_id = _b.ws_bit__acc_id', ['acc_id', 'acc_nombre', 'acc_descripcion', 'acc_color', 'acc_icon']); }

        if($joins['usuario']){ $sql->joinLeft(['_usu' => TBL_USUARIO], '_usu.usu_id = _b.ws_bit__usu_id', ['usu_id', 'usu_usuario']); }

        if($joins['persona']){ $sql->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _b.ws_bit__prs_id', ['prs_id', 'prs_nombres', 'prs_apellido_paterno', 'prs_apellido_materno', 'prs_doi_numero']); }

        if($joins['empresa']){ $sql->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _b.ws_bit__emp_id', ['emp_id', 'emp_nombre']); }

        if($joins['localidad']){ $sql->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _b.ws_bit__loc_id', ['loc_id', 'loc_nombre']); }

        if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _b.ws_bit__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

        ($datos['id']) ? $sql->where('_b.ws_bit_id = :id', ['id' =>  $datos['id']], true) : '';

        $datos = $this->paramsNuevo('', $sql , json_decode($datos['params']) , $listaCampos);

        return $datos;

    }

    public function VerificarCambiosBitacora($old, $new, array $ignore = []){

        $cambios = [];

        $oldArr = is_null($old) ? [] : (array) $old;
        $newArr = is_null($new) ? [] : (array) $new;

        $esCreate = empty($oldArr);

        foreach ($newArr as $key => $newValue) {

            if (in_array($key, $ignore, true)) {
                continue;
            }

            // CREATE → todo es nuevo
            if ($esCreate) {
                $cambios[$key] = [
                    'antes'   => null,
                    'despues' => $newValue
                ];
                continue;
            }

            // UPDATE → solo si existe en old
            if (!array_key_exists($key, $oldArr)) {
                continue;
            }

            $oldValue = $oldArr[$key];

            if (self::normalizarValor($oldValue) !== self::normalizarValor($newValue)) {
                $cambios[$key] = [
                    'antes'   => $oldValue,
                    'despues' => $newValue
                ];
            }
        }

        return $cambios;

    }

    function normalizarValor($value){
        if (is_null($value)) {
            return null;
        }

        // Números como string → número
        if (is_numeric($value)) {
            return $value + 0;
        }

        // Strings → trim
        if (is_string($value)) {
            return trim($value);
        }

        return $value;
    }
}
