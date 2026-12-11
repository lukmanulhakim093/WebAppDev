<?php

class User_model {

    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }


    // Proses login
    public function login($login, $password)
    {
        $query = "SELECT *
                  FROM users
                  WHERE (username = :username OR email = :email)
                  AND status = 'aktif'
                  LIMIT 1";

        $this->db->query($query);

        $this->db->bind('username', $login);
        $this->db->bind('email', $login);

        // Mengambil satu data pengguna
        $user = $this->db->single();

        // Verifikasi password
        if ($user && password_verify($password, $user['password'])) {

            return $user;

        }

        return false;
    }


    // Mengambil profil pengguna
    public function getProfile($id)
    {
        $query = "SELECT *
                  FROM users
                  WHERE id = :id";

        $this->db->query($query);

        $this->db->bind('id', $id);

        return $this->db->single();
    }

}