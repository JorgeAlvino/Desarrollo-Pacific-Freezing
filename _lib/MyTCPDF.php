<?php

//include_once(LIB_ROOT . DS . 'tcpdf' . DS . 'tcpdf.php');
include_once(__DIR__ . DIRECTORY_SEPARATOR . 'tcpdf' . DIRECTORY_SEPARATOR . 'tcpdf.php');

class MyTCPDF extends TCPDF
{
	public $viewLogoHeader = true;
	public $headerTextoIzquierdo = '';
	public $headerTextoCentral = '';
	
	private $headerParam;
    private $footerParam;
	//Page header
	public function Header()
	{
		if ($this->header_xobjid < 0) {
			// start a new XObject Template
			$this->header_xobjid = $this->startTemplate($this->w, $this->tMargin);
			$headerfont = $this->getHeaderFont();
			$headerdata = $this->getHeaderData();
			$this->y = $this->header_margin;
			if ($this->rtl) {
				$this->x = $this->w - $this->original_rMargin;
			} else {
				$this->x = $this->original_lMargin;
			}
			if($this->viewLogoHeader)
			{
				if (($headerdata['logo']) AND ($headerdata['logo'] != K_BLANK_IMAGE)) {
					$imgtype = TCPDF_IMAGES::getImageFileType(K_PATH_IMAGES.$headerdata['logo']);
					if (($imgtype == 'eps') OR ($imgtype == 'ai')) {
						$this->ImageEps(K_PATH_IMAGES.$headerdata['logo'], '', '', $headerdata['logo_width']);
					} elseif ($imgtype == 'svg') {
						$this->ImageSVG(K_PATH_IMAGES.$headerdata['logo'], '', '', $headerdata['logo_width']);
					} else {
						$this->Image(K_PATH_IMAGES.$headerdata['logo'], '', '', $headerdata['logo_width']);
					}
					$imgy = $this->getImageRBY();
				} else {
					$imgy = $this->y;
				}
			}
			else
			{
				$imgy = $this->y;
			}
			$cell_height = round(($this->cell_height_ratio * $headerfont[2]) / $this->k, 2) + 1;  //cambiado a 1 de 7;
			// set starting margin for text data cell
			if ($this->getRTL()) {
				$header_x = $this->original_rMargin + ($headerdata['logo_width'] * 1.1);
			} else {
				$header_x = $this->original_lMargin + ($headerdata['logo_width'] * 1.1);
			}
			$cw = $this->w - $this->original_lMargin - $this->original_rMargin - ($headerdata['logo_width'] * 1.1);
			$this->SetTextColorArray($this->header_text_color);
			
			// header string
			$this->SetFont($headerfont[0], $headerfont[1], $headerfont[2]-3);
			$this->SetX($this->original_lMargin);
			//$this->MultiCell($cw, $cell_height, $headerdata['string'] . ' - ' . $cw, 0, '', 0, 1, '', '', true, 0, false, true, 0, 'T', false);			
			$this->Cell(0, $cell_height, $this->headerTextoIzquierdo, 0, false, 'L', 0, '', 0, false);

			// header title
			$this->SetFont($headerfont[0], 'B', $headerfont[2] + 1);
			$this->SetX(0);
			//$this->Cell($cw, $cell_height, $headerdata['title'], 0, 1, '', 0, '', 0);
			$this->Cell(0, $cell_height, $this->headerTextoCentral, 0, 1, 'C', 0, '', 0, false);

			
			// print an ending header line
			$this->SetLineStyle(array('width' => 0.85 / $this->k, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $headerdata['line_color']));
			$this->SetY((2.835 / $this->k) + max($imgy, $this->y));
			if ($this->rtl) {
				$this->SetX($this->original_rMargin);
			} else {
				$this->SetX($this->original_lMargin);
			}
			$this->Cell(($this->w - $this->original_lMargin - $this->original_rMargin), 0, '', 'T', 0, 'C');
			$this->endTemplate();
		}
		// print header template
		$x = 0;
		$dx = 0;
		if (!$this->header_xobj_autoreset AND $this->booklet AND (($this->page % 2) == 0)) {
			// adjust margins for booklet mode
			$dx = ($this->original_lMargin - $this->original_rMargin);
		}
		if ($this->rtl) {
			$x = $this->w + $dx;
		} else {
			$x = 0 + $dx;
		}
		$this->printTemplate($this->header_xobjid, $x, 0, 0, 0, '', '', false);
		if ($this->header_xobj_autoreset) {
			// reset header xobject template at each page
			$this->header_xobjid = -1;
		}

		//paginador
		$this->SetFont($headerfont[0], $headerfont[1], $headerfont[2]-3);
			$this->SetX($this->original_lMargin);
			//$this->MultiCell($cw, $cell_height, $headerdata['string'] . ' - ' . $cw, 0, '', 0, 1, '', '', true, 0, false, true, 0, 'T', false);			
			$this->Cell(0, $cell_height, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false);

	  /*// Logo
		$image_file = K_PATH_IMAGES.'logo_example.jpg';
		$this->Image($image_file, 10, 10, 15, '', 'JPG', '', 'T', false, 300, '', false, false, 0, false, true, false);
		// Set font
		$this->SetFont('helvetica', 'N', 8);
		$this->Cell(10, 10, 'Almacen', 0, false, 'L', 0, '', 0, false, 'M', 'B');

		// Title
		$this->SetFont('helvetica', 'B', 12);
		$this->Cell(0, 10, 'Orden de Atención', 0, false, 'C', 0, '', 0, false, 'M', 'B');

		$this->SetFont('helvetica', 'N', 8);
		$this->Cell(10, 10, 'Pag. '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'M', 'B');

		// print an ending header line
			$this->SetLineStyle(array('width' => 0.85 / $this->k, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => $headerdata['line_color']));
			$this->SetY((2.835 / $this->k) + max($imgy, $this->y));
			if ($this->rtl) {
				$this->SetX($this->original_rMargin);
			} else {
				$this->SetX($this->original_lMargin);
			}
			$this->Cell(($this->w - $this->original_lMargin - $this->original_rMargin), 0, '', 'T', 0, 'C');*/
	}
			
	// Page footer
	/*public function Footer()
	{
		// Position at 15 mm from bottom
		$this->SetY(-15);
		// Set font
		$this->SetFont('helvetica', 'I', 8);
		// Page number
		$this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
	}*/
}