<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');
 //require_once("assets/dompdf/autoload.inc.php");
 
require_once APPPATH."../assets/dompdf/autoload.inc.php";
use Dompdf\Dompdf;
class Pdf extends DOMPDF
{
/**
 * Get an instance of CodeIgniter
 *
 * @access  protected
 * @return  void
 */
 public function __construct() {
        parent::__construct();
    }
protected function ci()
	{
		return get_instance();
	}
public function load_view($view, $data = array())
	{
		 //$dompdf = new Dompdf();
		$html = $this->ci()->load->view($view, $data, TRUE);

		$this->load_html($html);
		//$dompdf->setPaper('A4', 'Portrait');
    // Render the HTML as PDF
   // $this->render();
    // Output the generated PDF to Browser
   //$this->output();
	}	

}
?>