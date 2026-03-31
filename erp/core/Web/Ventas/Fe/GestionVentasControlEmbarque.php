<?php

class Ventas_Fe_GestionVentasControlEmbarque
{
    public function render()
    {

        $volt = new Volt();

        $volt->semanas = $this->generarSemanasDelAño(date('Y'));
        
        $volt->idUser = $_SESSION[FE_USER_SESSION]['usu_id'];
        $volt->idEmpresa = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
        $volt->idLocalidad = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
        
        sendJson($volt->render(VENTAS_FE_DIR . DS . 'tpl' . DS . 'gestion_ventas_control_embarque.tpl'));
    }

    function generarSemanasDelAño($año) {
    
        // Función auxiliar: Encuentra el inicio exacto de la Semana 1
        $obtenerInicioSemanaUno = function($year) {
            $ultimoDiaAnterior = new DateTime(($year - 1) . "-12-31");
            while ($ultimoDiaAnterior->format('N') != 2) { 
                $ultimoDiaAnterior->modify('-1 day');
            }
            $inicioSemanaUno = clone $ultimoDiaAnterior;
            $inicioSemanaUno->modify('-6 days');
            return $inicioSemanaUno;
        };
    
        $inicioSemanaActual = $obtenerInicioSemanaUno($año);
        $inicioSemanaProximoAño = $obtenerInicioSemanaUno($año + 1);
        
        $semanas = [];
        $numeroSemana = 1;
    
        // 1. Generamos todas las semanas del año
        while ($inicioSemanaActual < $inicioSemanaProximoAño) {
            
            $fechaInicioStr = $inicioSemanaActual->format("Y-m-d"); 
            
            $finSemana = (clone $inicioSemanaActual)->modify("+6 days");
            $fechaFinStr = $finSemana->format("Y-m-d");
    
            // Guardamos en el array (por defecto, activo es false)
            $semanas[] = [
                'semana'       => $numeroSemana,
                'fecha_inicio' => $fechaInicioStr,
                'fecha_final'  => $fechaFinStr,
                'hidden'       => true,
                'actual'       => false
            ];
    
            $inicioSemanaActual->modify("+7 days");
            $numeroSemana++;
        }
    
        // =========================================================
        // 2. LÓGICA DE ACTIVACIÓN (Semana actual +/- 1 semana)
        // =========================================================
        
        $hoy = date('Y-m-d'); // Fecha actual del servidor
        $indiceActual = -1;
    
        // Buscamos qué semana (índice del array) contiene la fecha de hoy
        foreach ($semanas as $index => $semana) {
            if ($hoy >= $semana['fecha_inicio'] && $hoy <= $semana['fecha_final']) {
                $indiceActual = $index;
                break; // Ya la encontramos, detenemos la búsqueda
            }
        }
    
        // Si encontramos la semana actual dentro de este año, encendemos los estados
        if ($indiceActual !== -1) {
            
            // Activamos la semana actual
            $semanas[$indiceActual]['hidden'] = false;
            $semanas[$indiceActual]['actual'] = true;
            
            // Activamos la semana anterior (Validando que exista en el array de este año)
            if (isset($semanas[$indiceActual - 1])) {
                $semanas[$indiceActual - 1]['hidden'] = false;
            }
            
            // Activamos la semana siguiente (Validando que exista en el array de este año)
            if (isset($semanas[$indiceActual + 1])) {
                $semanas[$indiceActual + 1]['hidden'] = false;
            }
        }
    
        return $semanas;
    }
    
}
