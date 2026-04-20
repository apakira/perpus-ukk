<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'third_party/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

class Pdf extends Dompdf {

    public function __construct(){
        parent::__construct();
    }

    // 🔥 METHOD TAMBAHAN (BIAR SUPPORT generate())
    public function generate($html, $filename = 'document')
    {
        $this->loadHtml($html);
        $this->setPaper('A4', 'portrait');
        $this->render();
        $this->stream($filename . ".pdf", array("Attachment" => 0));
    }
}