<?php 

// Membuat class Home sebagai halaman home
// Home adalah controller default yang dipanggil ketika root folder diakses dari URL
class Register extends Controller {

    // Method index digunakan sebagai method default
    public function index()
    {
        $this->view('home/register');
    }
}
