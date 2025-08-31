<?php
    require_once '../app/models/connect.php';
    require_once '../app/models/AccountModel.php';

    class AccountController extends Controller{
        public function login() {
            $baseURL = '/Employee_management/public';
            $model = $this->model('AccountModel');

            // KIEM TRA FORM LA PHUONG THUC POST
            if(!$model->isPOST()) {
                return $this->view('login');
            }

            // KIEM TRA USER DA NHAN DANG NHAP
            $btnName = 'btnlogin';
            if(!$model->selectedBtn($btnName)) {
                return $this->view('login');
            }

            // KIEM TRA TAI KHOAN
            $username = $_POST['username'];
            $password = $_POST['pwd'];
            if(!$model->checkAccount($model, $username, $password)) {
                echo "Tên tài khoản hoặc mật khẩu không chính xác";
                return $this->view('login');
                // header("Location: $baseURL/");
            }

            // CHUYEN HUONG
            $role = $model->getRole($model, $username);
            switch ($role) {
                case 'admin':
                    header("Location: $baseURL/Admin/index");
                    break;
                case 'quản lý':
                    header("Location: $baseURL/Manager/index");
                    break;
                case 'giáo viên':
                    header("Location: $baseURL/Employee/index");
                    break;
                default:
                    $this->view('login');
                    break;
            }
            
        }
    }