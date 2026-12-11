<?php 

// Membuat class Home sebagai halaman home
// Home adalah controller default yang dipanggil ketika root folder diakses dari URL
class Login extends Controller {

    private $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('User_model');
    }

    // Method index digunakan sebagai method default
    public function index()
    {

        $this->view('home/login');
    }

    // Memproses login
    public function login()
    {
        // Memastikan request berasal dari POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header('Location: ' . BASEURL . '/login/index');
            exit;

        }

        // Mengambil data form
        $login = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';


        // Validasi input
        if ($login === '' || $password === '') {

            echo "<script>
                alert('Username/email dan password wajib diisi!');
                window.location = '" . BASEURL . "/login/index';
            </script>";

            exit;

        }


        // Memanggil model
        try {

            $data = $this->userModel->login($login, $password);

            if ($data) {

                // Regenerasi session ID
                //session_regenerate_id(true);

                // Menyimpan data pengguna ke session
                $_SESSION['user_id'] = $data['id'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['email'] = $data['email'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['role'] = $data['role'];


                // Redirect berdasarkan role
                switch ($data['role']) {

                    case 'admin':
                        header('Location: ' . BASEURL . '/admin');
                        break;

                    case 'dosen':
                        header('Location: ' . BASEURL . '/dosen');
                        break;

                    case 'mahasiswa':
                        header('Location: ' . BASEURL . '/mahasiswa/index');
                        break;

                    default:
                        session_unset();
                        session_destroy();

                        header('Location: ' . BASEURL . '/login/index');
                        break;

                }

                exit;

            } else {

                echo "<script>
                    alert('Username/email atau password salah!');
                    window.location = '" . BASEURL . "/login/index';
                </script>";

                exit;

            }

        } catch (Throwable $e) {

            error_log($e->getMessage());

            echo "Terjadi kesalahan saat login.";

        }

    }
}
