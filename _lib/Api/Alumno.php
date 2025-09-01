<?php

namespace Api;

class Alumno{

	public function insertarLengua(){

		global $db;

		$row = array('len_nombre'=>"Nueva Lengua");

		$db->insert(TBL_LENGUAS,$row);

	}
}