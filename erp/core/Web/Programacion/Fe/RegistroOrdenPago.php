<?php

class Programacion_Fe_RegistroOrdenPago
{

	public function render()
  {
    if(!bmgLogged(FE_USER_SESSION))
    {
      bmgRedirect('/main/login');
    }

    $tblPeriodo = new Main_Ds_Periodo();
    $tblPeriodoSemanaIso = new Main_Ds_PeriodoSemanaIso();
    $tblLocalidad = new Main_Ds_Localidad();
    $tblPrpTipoPago = new Programacion_Ds_PrpTipoPago();
    $tblPrpFormaPago = new Programacion_Ds_PrpFormaPago();
    $tblEntidadFinanciera = new Main_Ds_EntidadFinanciera();
    $tblFctTipoMoneda = new Facturacion_Ds_FctTipoMoneda();
    $tblPrpTipoProceso = new Programacion_Ds_PrpTipoProceso();
    $tblProgramacionDetalle = new Programacion_Ds_PrpProgramacionDetalle();

    $rsPeriodoActual = $tblPeriodo->getPeriodoActual();
    $rsPeriodoSemanaPosteriores = $tblPeriodoSemanaIso->getPeriodoSemanaActualyPosteriores();
    $rsPeriodoSemana = $tblPeriodoSemanaIso->getPeriodoSemanaActual();
    $rsEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_nombre'];
    $idEmpresaEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'];
    $idLocalidadEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'];
    $rsLocalidadEntornoTrabajo = $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_organizacion'];
    $idPersona = $_SESSION[FE_USER_SESSION]['__persona']['prs_id'];
    $rsLocalidad = $tblLocalidad->getLocalidadesAsignadas($idEmpresaEntornoTrabajo, $idPersona);
    $rsPrpTipoPago = $tblPrpTipoPago->getAll(['ptp_estado' => 1 ]);
    $rsPrpFormaPago = $tblPrpFormaPago->getAll(['pfp_ptp_id' => 2 ]);
    $rsEntidadFinanciera = $tblEntidadFinanciera->getAll(['efi_estado' => 1 ]);
    $rsFctTipoMoneda = $tblFctTipoMoneda->getAll();
    $rsPrpTipoProceso = $tblPrpTipoProceso->getAll();

    $disponiblesProgramacionDetalle = $tblProgramacionDetalle->Listado([
        'params' => $this->crearParamsKendo([
            [ 'field' => 'pgd_eliminado', 'operator' => 'eq', 'value' => 0],
            [ 'field' => 'pgd_situacion', 'operator' => 'eq', 'value' => 1 ],
            [ 'field' => 'pgd_emp_id', 'operator' => 'eq', 'value' => $idEmpresaEntornoTrabajo ],
            [ 'field' => 'pgd_loc_id', 'operator' => 'eq', 'value' => $idLocalidadEntornoTrabajo ],
            [
              'logic' => 'or',
              'filters' => [
                [ 'field' => 'pgd_estado', 'operator' => 'eq', 'value' => 0 ],
                [ 'field' => 'pgd_estado', 'operator' => 'eq', 'value' => 3 ]
              ]
            ]
        ])
    ]);
  
 		$fechaProceso = new DateTime(); // Solo para traer la fecha actual en caso la entidad financiera sea BCP

    $volt= new Volt();
    $volt->test_the_if = true;

    $volt->rsPeriodoActual = $rsPeriodoActual;
    $volt->rsPeriodoSemanaPosteriores = $rsPeriodoSemanaPosteriores;
    $volt->rsPeriodoSemana = $rsPeriodoSemana;
    $volt->rsEmpresaEntornoTrabajo = $rsEmpresaEntornoTrabajo;
    $volt->idEmpresaEntornoTrabajo = $idEmpresaEntornoTrabajo;
    $volt->rsLocalidadEntornoTrabajo = $rsLocalidadEntornoTrabajo;
    $volt->idLocalidadEntornoTrabajo = $idLocalidadEntornoTrabajo;
    $volt->rsLocalidad = $rsLocalidad;
    $volt->rsPrpTipoPago = $rsPrpTipoPago;
    $volt->rsPrpFormaPago = $rsPrpFormaPago;
    $volt->rsEntidadFinanciera = $rsEntidadFinanciera;
    $volt->rsFctTipoMoneda = $rsFctTipoMoneda;
    $volt->rsPrpTipoProceso = $rsPrpTipoProceso;
    $volt->fechaProcesoFormat = $fechaProceso->format('d/m/Y');
    $volt->disponibles = $disponiblesProgramacionDetalle['total'];

    // sendJson ($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'registro_orden_pago.tpl'));
    sendJson ($volt->render(PROGRAMACION_FE_DIR . DS . 'tpl' . DS . 'registro_orden_pago.tpl'));

  }

  function crearParamsKendo(array $filtros, string $logic = 'and', ?int $skip = null, ?int $take = null): string {
      $operadoresSinValor = ['isnull', 'isnotnull', 'isempty', 'isnotempty'];

      // Esta función interna permite procesar niveles infinitos
      $procesarNivel = function($data, $logicSugerida) use (&$procesarNivel, $operadoresSinValor) {
          // Si el elemento ya define su propia lógica (como tu bloque OR), la respetamos
          $resultado = [
              'logic' => $data['logic'] ?? $logicSugerida,
              'filters' => []
          ];

          // Determinamos si estamos ante un array de filtros o un objeto con la propiedad 'filters'
          $items = $data['filters'] ?? $data;

          foreach ($items as $f) {
              if (isset($f['filters'])) {
                  // Si el item tiene hijos, bajamos un nivel (Recursividad)
                  $resultado['filters'][] = $procesarNivel($f, $f['logic'] ?? 'and');
              } else {
                  // Si es un filtro simple, lo formateamos
                  $resultado['filters'][] = [
                      'field'    => $f['field'],
                      'operator' => $f['operator'],
                      'value'    => in_array($f['operator'], $operadoresSinValor)
                                      ? ''
                                      : ($f['value'] ?? '')
                  ];
              }
          }
          return $resultado;
      };

      $obj = [
          'filter' => $procesarNivel($filtros, $logic)
      ];

      if ($skip !== null) $obj['skip'] = $skip;
      if ($take !== null) {
          $obj['take'] = $take;
          $obj['pageSize'] = $take;
      }

      return json_encode([$obj]);
  }
}