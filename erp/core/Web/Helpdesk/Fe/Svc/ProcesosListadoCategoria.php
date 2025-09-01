<?php
	class Helpdesk_Fe_Svc_ProcesosListadoCategoria
	{
		public function listadoCategoria()
		{
			$callback = $_GET['callback'];

      if($_POST['params'] != '')
      {
        $_SESSION['mod_helpdesk']['listado_categoria']['filters'] = $_POST['params'];

        $params = json_decode($_POST['params']);
        //var_dump($params);
      }

			$tblHelpdeskCategoria = new Helpdesk_Ds_Categoria();

			$rsHelpdeskCategoria = $tblHelpdeskCategoria->getListadoCategoria($params);

			$listadoCategoria = [];

			if(count($rsHelpdeskCategoria['rs']) > 0)
			{
				foreach ($rsHelpdeskCategoria['rs'] as $item)
				{
					$tool = '<a id="tool'.$item['hca_id'].'" class="mdl-button mdl-js-button mdl-button--icon">
            				<i class="material-icons">more_vert</i>
          				</a>
          				<ul class="mdl-menu mdl-menu--bottom-left mdl-js-menu mdl-js-ripple-effect mdl-menu__main-top-_ext" for="tool'.$item['hca_id'].'">';


          $tool.= '<li class="mdl-menu__item"><a class="LI_lnkEditarCategoria" href="#" data-idcategoria="'.$item['hca_id'].'"><i class="material-icons">edit</i> <span>Editar</span></a></li>';

          if($item['hca_estado'] == 1)
          {
          	$estado = 'Activo';
          	$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LI_lnkBloquearCategoria" data-idcategoria="'.$item['hca_id'].'" href="#"><i class="material-icons">assignment</i> <span>Bloquear</span></a></li>';
          }
          else
          {
          	$estado = 'Bloqueado';
          	$tool.= '<li class="mdl-menu__item mdl-menu__item--full-bleed-divider"><a class="LI_lnkActivarCategoria" data-idcategoria="'.$item['hca_id'].'" href="#"><i class="material-icons">assignment</i> <span>Activar</span></a></li>';
          }

	        $tool.= '<li class="mdl-menu__item"><a class="LI_lnkEliminarCategoria" data-idcategoria="'.$item['hca_id'].'" href="#"><i class="material-icons">delete</i> <span>Eliminar</span></a></li>';
          
          $tool.= '</ul>';

					$listadoCategoria[] = ['tool' => $tool,
																 'categoria_id' => $item['hca_id'],
																 'categoria' => $item['hca_nombre'],
																 'padre' => $item['padre_nombre'],
																 'f_registro' => $item['hca_fecha_registro'],
																 'hora_registro' => $item['hca_hora_registro'],
																 'estado_format' => $estado,
																 'estado' => $item['hca_estado']];
				}
			}

			$response = ['data' => $listadoCategoria, 'count' => $rsHelpdeskCategoria['total']];

			echo $callback . '(' . json_encode($response) . ')';
		}

		public function contenidoNuevaCategoria()
		{
			echo Helpdesk_Fe_Wgt_ContenidoNuevaCategoria::render();
		}

		public function contenidoEditarCategoria()
		{
			echo Helpdesk_Fe_Wgt_ContenidoEditarCategoria::render();
		}

		public function guardarCategoria()
		{
			header('Content-Type: application/json');

			if($_POST['HC_iptCategoria'] == '')
			{
				$error['HC_iptCategoria'] = 'Ingrese la categoría';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$fechaRegistro = new DateTime();

			if($_POST['HC_iptCategoriaPadre'] == 0)
			{
				$nivel = 0;
			}
			else
			{
				$nivel = 1;
			}

			$dataCategoria = ['hca_nombre' => $_POST['HC_iptCategoria'],
												'hca_padre' => $_POST['HC_iptCategoriaPadre'],
												'hca_nivel' => $nivel,
												'hca_estado' => 1,
												'hca_fecha_registro' => $fechaRegistro->format('Y-m-d'),
												'hca_hora_registro' => $fechaRegistro->format('H:i:s'),
												'hca_eliminado' => 0
												];

			$tblCategoria = new Helpdesk_Ds_Categoria();

			$idCategoria = $tblCategoria->insert($dataCategoria);

			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function ActualizarCategoria()
		{
			header('Content-Type: application/json');

			if($_POST['HC_iptIdCategoria'] == '')
			{
				$error['HC_iptIdCategoria'] = 'No esta definido la categoría';
			}

			if($_POST['HC_iptCategoria'] == '')
			{
				$error['HC_iptCategoria'] = 'Ingrese la categoría';
			}

			if(count($error) > 0)
			{
				$response = ['status' => 1, 'error' => $error];
				echo json_encode($response);
				exit();
			}

			$fechaRegistro = new DateTime();

			if($_POST['HC_iptCategoriaPadre'] == 0)
			{
				$nivel = 0;
			}
			else
			{
				$nivel = 1;
			}

			$dataCategoria = ['hca_nombre' => $_POST['HC_iptCategoria'],
												'hca_padre' => $_POST['HC_iptCategoriaPadre'],
												'hca_nivel' => $nivel
												];

			$tblCategoria = new Helpdesk_Ds_Categoria();

			$idCategoria = $tblCategoria->update($dataCategoria, ['conditions' => 'hca_id = ?', 'bind' => $_POST['HC_iptIdCategoria']]);
			
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function ActivarCategoria()
		{
			header('Content-Type: application/json');

			if($_POST['idCategoria'] != '')
			{
				$tblCategoria = new Helpdesk_Ds_Categoria();

				$tblCategoria->update(['hca_estado' => 1], ['conditions' => 'hca_id = ?', 'bind' => $_POST['idCategoria']]);
			}
			
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function BloquearCategoria()
		{
			header('Content-Type: application/json');

			if($_POST['idCategoria'] != '')
			{
				$tblCategoria = new Helpdesk_Ds_Categoria();

				$tblCategoria->update(['hca_estado' => 0], ['conditions' => 'hca_id = ?', 'bind' => $_POST['idCategoria']]);
			}
			
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function EliminarCategoria()
		{
			header('Content-Type: application/json');

			if($_POST['idCategoria'] != '')
			{
				$tblCategoria = new Helpdesk_Ds_Categoria();

				$tblCategoria->update(['hca_eliminado' => 1], ['conditions' => 'hca_id = ?', 'bind' => $_POST['idCategoria']]);
			}
			
			$response = ['status' => 2];
			echo json_encode($response);
			exit();
		}

		public function jsonListadoCategoriaPadre()
		{
			header('Content-Type: application/json');

			$tblCategoria = new Helpdesk_Ds_Categoria();

			$rsCategorias = $tblCategoria->getAll(['hca_padre' => 0, 'hca_eliminado' => 0]);

			$jsnCategorias[] = ['id' => 0, 'name' => '---'];

			if(count($rsCategorias) > 0)
			{
				foreach ($rsCategorias as $item)
				{
					$jsnCategorias[] = ['id' => $item['hca_id'], 'name' => $item['hca_nombre']];
				}
			}

      echo json_encode($jsnCategorias);
		}

		public function jsonListadoEstado()
		{
			header('Content-Type: application/json');

			$jsnEstados[] = ['id' => 0, 'name' => 'Bloqueado'];
			$jsnEstados[] = ['id' => 1, 'name' => 'Activo'];

      echo json_encode($jsnEstados);
		}

	}