<?php 

class Logout {

    // Proses logout
    public function logout()
    {
        session_unset();
        session_destroy();

        header('Location: ' . BASEURL . '/login/index');

        exit;
    }
}


?>