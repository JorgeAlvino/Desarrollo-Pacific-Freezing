<?php

class Main_Fe_Wgt_CalendarioSemanasTrabajo
{
	public function render()
	{
		$tblPeriodoSemana = new Main_Ds_PeriodoSemana();
		$tblPeriodo = new Main_Ds_Periodo();

		$rsPeriodo = $tblPeriodo->getPeriodoActual();

		$rsPeriodoSemanas = $tblPeriodoSemana->getAll(['pds_prd_id' => $rsPeriodo['prd_id']]);

		if($rsPeriodoSemanas !== FALSE)
		{
			foreach($rsPeriodoSemanas as $itemPeriodoSemana)
			{
				$fi = new DateTime($itemPeriodoSemana['pds_fecha_inicio']);
				$tti = $fi->getTimestamp();
				$fa = new DateTime($itemPeriodoSemana['pds_fecha_inicio']);
				$tta = $fa->getTimestamp();

				//$calendario[$fi->format('m')]['nombre_mes'] = $tti->format('F');
				$calendario[$fi->format('m')]['nombre_mes'] = strftime("%B", $tti);
					
				$diasSemana['J'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['V'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['S'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['D'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['L'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['M'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));
				$diasSemana['X'] = $fa->format('d');
				$fa->add(new DateInterval('P1D'));

				$calendario[$fi->format('m')]['semanas'][$itemPeriodoSemana['pds_numero']] = $diasSemana;
			}
		}
		//var_dump($calendario);
		$volt= new Volt();
    $volt->test_the_if = true;

    $volt->calendario = $calendario;    
    	
    return $volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'wgt_calendario_semanas_trabajo.tpl');

	}
}