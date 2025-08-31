<?php
    require_once '../app/models/connect.php';
    require_once '../app/models/EmployeeModel.php';
    class EmployeeController extends Controller {
        public function index(){
            return $this->view('dashboard', 'employee');
        }
    }