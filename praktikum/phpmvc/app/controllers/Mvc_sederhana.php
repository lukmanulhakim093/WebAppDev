<?php 

Class Mvc_sederhana extends Controller {

	public function index()
	{
		$data['kursus_sederhana'] = $this->model('Kursus_sederhana')->getDataKategori();
		$this->view('kursus_sederhana', $data);
	}
}


 ?>