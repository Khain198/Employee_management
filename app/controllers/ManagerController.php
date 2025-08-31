<?php
    require_once '../app/models/connect.php';
    require_once '../app/models/ManagerModel.php';
    class ManagerController extends Controller {
        public function index(){
            return $this->view('dashboard', 'manager');
        }
    }