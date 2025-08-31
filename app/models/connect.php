<?php
    function connectdb() {
        $servername = "localhost";
        $username = "root";
        $password = "";

        try {
            $conn = new PDO("mysql:host=$servername;dbname=employee_management", $username, $password);
            // set the PDO error mode to exception
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "Connected successfully";
        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
        return $conn;
    }
    function getOne($sql){
        $conn = connectdb();
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        // $result = $stmt->setFetchMode(PDO::FETCH_ASSOC); // ???
        $conn = null;
        return $stmt->fetch();
    }
    function getAll($sql){
        $conn = connectdb();
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        // $result = $stmt->setFetchMode(PDO::FETCH_ASSOC); // ???
        $conn = null;
        return $stmt->fetchAll();
    }