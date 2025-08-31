<?php

class Controller {
    public function model($model, $role = '') {
        if($role == '') {
            require_once '../app/models/'.$model.'.php';
        } else {
            require_once '../app/models/'.$model.'.php';
        }
        return new $model;
    }

    public function view($view, $role = '', $data = []) {
        if($view == 'login') {
            require_once '../app/views/'.$view.'.php';
        } else {
            extract($data);
            require_once '../app/views/'.$role.'/'.$view.'.php';
        }
    }
}
