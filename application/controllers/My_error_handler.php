<?php
class My_error_handler extends CI_Controller {
    public function index() {
        $this->load->view('errors/custom_404'); // Buat view sesukamu
    }
}