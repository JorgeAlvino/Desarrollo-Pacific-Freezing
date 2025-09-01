<?php

class Personas_Fe_Wgt_VistaFotocheck
{
	public function render()
	{
		$idPersona = $_POST['idPersona'];

		$tblPersona = new Personas_Ds_Persona();
		
		$rsPersona = $tblPersona->getPersonaDatosGeneral(array('id' => $idPersona));
		
		$tblPersona->generarFotoCheck($idPersona);

		$volt= new Volt();

		$volt->rsPersona = $rsPersona;

	  $volt->test_the_if = true;

	  echo $volt->render(PERSONAS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_fotocheck.tpl');

	}
}