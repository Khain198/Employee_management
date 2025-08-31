<?php
    class AccountModel {
        // LAY THONG TIN TAT CA TAI KHOAN
        public function getAccounts() {
            $sql = "SELECT * FROM accounts";
            return getAll($sql);
        }
        // LAY THONG TIN TAI KHOAN
        public function getAccount($value, $name = "username") {
            $sql = "SELECT * FROM accounts JOIN roles ON accounts.role_id = roles.role_id WHERE $name = '$value'";
            return getOne($sql);
        }
        // KIEM TRA THONG TIN TAI KHOAN
        public function checkAccount($model, $username, $password) {
            $listAccount = $model->getAccounts();
            // echo var_dump($listAccount);
            foreach($listAccount as $account) {
                if ($username == $account['username']) {
                    if ($password == $account['password']) {
                        return 1;
                    }
                }
            }
            return 0;
        }
        // LAY VAI TRO CUA TAI KHOAN
        public function getRole($model, $username) {
            $info = $model->getAccount($username);
            return $info['role_name'];
        }
        //
        public function isPOST() {
            return $_SERVER['REQUEST_METHOD'] == 'POST';
        }
        public function selectedBtn($btnName) {
            return isset($_POST[$btnName]);
        }
    }