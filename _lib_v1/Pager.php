<?php

class Pager
{
  private $select;
  private $currPage;
  private $pageSize;
  private $baseUrl;
 // private $totalPages;
  private $totalRegs;
  private $currentPageSize;
	private $db;
  private $abrev; //agredado por gerson para abreviar el paginador
  public $selectToString; //agredado por gerson para ver la sentencia Sql
	public $imagesPrevNext; //agregado por gerson para colocar imagenes en lugar de textos: array('prev' => '...imagen...', 'next' => '...imagen...')
  private $selectCount;
  private $classcss;
  private $style;

  public function style($style)
  {
    $this->style=$style;
  }

  public function currentPageSize()
  {
    return $this->currentPageSize;
  }

  public function recordCount()
  {
    return $this->totalRegs;
  }

	public function totalPages()
  {
    return $this->totalPages;
  }

	public function lastRow()
  {
    return $this->lastRow;
  }

  public function __construct($select,$baseUrl,$currPage=1,$pageSize=20,$dbQuery=null,$selectCount='',$abrev=FALSE,$imagesPrevNext = array())
  {
		global $db;

		if($dbQuery==null)
		{
			$this->db=$db;
		}else{
			$this->db=$dbQuery;
		}



    if (intval($currPage)<=0)
    {
      $this->currPage=1;

    }else{
      $this->currPage=$currPage;
    }

    if (intval($pageSize)<=0)
    {
      $this->pageSize=20;
    }else{
      $this->pageSize=$pageSize;
    }

    $this->baseUrl=$baseUrl;

    $this->select=$select;

    $this->abrev = $abrev; //agredado por gerson para abreviar el paginador

    $this->selectCount=$selectCount;

		$this->imagesPrevNext = $imagesPrevNext;


  }

  public function fetchAll()
  {
    return $this->query();
  }

  public function query()
  {
    /*global $db;*/

    // crear la nueva consulta usando el where
    /*
    $countSelect= clone $this->select;
    $countSelect->reset(Zend_Db_Select::LIMIT_COUNT);
    $countSelect->reset(Zend_Db_Select::LIMIT_OFFSET);
    $countSelect->reset(Zend_Db_Select::ORDER);
    $countSelect->reset(Zend_Db_Select::COLUMNS);

    echo $countSelect;)
    //$countSelect->from('',array('regs'=>'COUNT(*)'));
    */


    if($this->selectCount!='')
    {
      $result=$this->db->fetchAll($this->selectCount);

      $this->totalRegs=$result->cantidad;
    }else{
      $registros=$this->db->fetchAll($this->select);
      $this->totalRegs=count($registros);
    }

    //$this->totalRegs=count($registros);

    if ($this->totalRegs>0)
    {
      $this->totalPages=ceil($this->totalRegs/$this->pageSize);
    }else{
      $this->totalPages=0;
    }

    // select for data

    $this->select->limitPage($this->currPage,$this->pageSize);

    
    
    if(function_exists('loadFromCache'))
    {
      $rows=loadFromCache($this->select,$this->db);
    }else{
      $rows=$this->db->fetchAll($this->select);
    }

		//agregado por Gerson para ver el esquema de la sentencia sql
		$this->selectToString = $this->select;

		// Contar los registros de la consulta actual (pagina actual)
    $this->currentPageSize=count($rows);
    /*contabilizar los registros*/
    if($rows)
		{
		 $i=($this->pageSize*($this->currPage-1))+1;

		 $this->lastRow=$i;
		}
    /*fin*/
    return $rows;

  }


  public function getNavigation()
  {

    if(isset($_SESSION['lang']['nav']))
    {
      $trad=$_SESSION['lang']['nav'];
    }else{
      $trad=array('anterior'=>'Anterior',
                  'siguiente'=>'Siguiente',
                  'irprev'=>'Ir a la p&aacute;gina anterior',
                  'irnext'=>'Ir a la p&aacute;gina siguiente',
                  'ir'=>'Ir a la p&aacute;gina '
                  );
    }

    $data=$this->calcular();

		if ($this->totalPages>1)
		{



      //Línea agregada para versiones móbiles (Gerson)
			if(is_array($this->imagesPrevNext) && count($this->imagesPrevNext) > 0)
			{
				$anterior = $this->imagesPrevNext['prev'];
			}
			else
			{
				$anterior = $this->abrev ? '&#171;' :  '&#171; ' . $trad['anterior'];
			}

      if ($this->currPage > 1)
			{

				$li.='<li class="previous"><a href="'.$this->baseUrl.'/' . ($this->currPage-1).'" class="previous">'.$anterior.'</a></li>';

      }
      else
      {

				$li.='<li class="previous"><a href="#" class="previous">'.$anterior.'</a></li>';
      }

  		if(!$this->abrev) //agredado por gerson para abreviar el paginador
      {
        for ($x=$data['f'];$x<=$data['l'];$x++)
  		  {
          if ($x==$this->currPage)
  		    {

						$li.='<li><a href="'.$this->baseUrl.'/' . ($this->currPage).'" class="current">'.$x.'</a></li>';
  		    }else{

						$li.='<li><a href="'.$this->baseUrl.'/' . $x.'" class="">'.$x.'</a></li>';
  				}
  			}
			}

			//Línea agregada para versiones móbiles (Gerson)
      if(is_array($this->imagesPrevNext) && count($this->imagesPrevNext) > 0)
			{
				$siguiente = $this->imagesPrevNext['next'];
			}
			else
			{
				$siguiente = $this->abrev ? ' &#187;' :  $trad['siguiente'] . ' &#187;';
			}

			if($this->totalPages > $this->currPage)
			{

				$li.='<li class="next"><a href="'.$this->baseUrl.'/' . ($this->currPage+1).'" class="next">'.$siguiente.'</a></li>';
      }
      else
      {

				$li.='<li class="next"><a href="#" class="next">'.$siguiente.'</a></li>';

      }

			$ul='<ul class="'.$this->style.'">' . $li . '</ul>';

      $div='<div id="eyNavigation">'.$ul.'</div>';

      return $div;
		}
		return '';
  }

  private function calcular()
  {

    if (($this->currPage+4)>$this->totalPages)
    {
      $lPage=$this->totalPages;
    }else{
      $lPage=$this->currPage+4;
    }

    if (($this->currPage-4)<1)
    {
      $fPage=1;
    }else{
      $fPage=$this->currPage-4;
    }

    $data=array('f'=>$fPage,'l'=>$lPage);

    return $data;
  }
}
