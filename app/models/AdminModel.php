<?php
    class AdminModel {
        // THÊM GIÁ TRỊ VÀO BẢNG EMPLOYEES
        public function insertEmployee($full_name, $gender, $dob, $birth_place, $place_of_origin, $permanent_address, $current_address, $peoples, $religion, $academic_standard, $cccd, $email, $phone, $date_join_Union, $date_join_Party, $start_date) {
            $sql = "INSERT INTO employees (full_name, gender, dob, birth_place, place_of_origin, permanent_address, current_address, peoples, religion, academic_standard, cccd, email, phone, date_join_union, date_join_party, start_date, position_id, department_id) 
                    VALUES ('$full_name', '$gender', '$dob', '$birth_place', '$place_of_origin', '$permanent_address', '$current_address', '$peoples', '$religion', '$academic_standard', '$cccd', '$email', '$phone', '$date_join_Union', '$date_join_Party', '$start_date', '1', '1')";
            return getAll($sql);
        }

        // SỬA GIÁ TRỊ BẢNG EMPLOYEES
        public function updateEmployee($id, $full_name, $gender, $dob, $birth_place, $place_of_origin, $permanent_address, $current_address, $peoples, $religion, $academic_standard, $cccd, $email, $phone, $date_join_Union, $date_join_Party, $start_date) {
            $sql = "UPDATE employees 
                    SET full_name = '$full_name', gender = '$gender', dob = '$dob', birth_place = '$birth_place', place_of_origin = '$place_of_origin', 
                        permanent_address = '$permanent_address', current_address = '$current_address', peoples = '$peoples', religion = '$religion', 
                        academic_standard = '$academic_standard', cccd = '$cccd', email = '$email', phone = '$phone', date_join_Union = '$date_join_Union',
                        date_join_Party = '$date_join_Party', start_date = '$start_date'
                    WHERE employee_id = $id;";
            
            return getOne($sql);
        }

        // SỬA GIÁ TRỊ BẢNG FAMILY
        public function updateFamily($id, $family_member) {
            $sql = "UPDATE family_members SET ";
            foreach ($family_member as $key => $value) {
                $sql.= "$key = '$value', ";
            }
            $sql = substr($sql, 0, -2);
            $sql.= " WHERE employee_id = $id;";
            
            return getAll($sql);
        }

        // SỬA GIÁ TRỊ BẢNG TRAINING MEMBER
        public function updateTrainingProcess($id, $training_process) {
            $sql = "UPDATE training_process SET ";
            foreach ($training_process as $key => $value) {
                $sql.= "$key = '$value', ";
            }
            $sql = substr($sql, 0, -2);
            $sql.= " WHERE employee_id = $id;";
            echo $sql;
            return getAll($sql);
        }

        // SỬA GIÁ TRỊ BẢNG WORKING MEMBER
        public function updateWorkingProcess($id, $working_process) {
            $sql = "UPDATE working_process SET ";
            foreach ($working_process as $key => $value) {
                $sql.= "$key = '$value', ";
            }
            $sql = substr($sql, 0, -2);
            $sql.= " WHERE employee_id = $id;";
            return getAll($sql);
        }

        // THÊM GIÁ TRỊ VÀO BẢNG TRAINING MEMBER
        public function insertTrainingProcess($training) {
            $sql = "INSERT INTO training_process (start_day, end_day, training_place, major, training_form, certificate, employee_id) VALUES (";
            foreach($training as $key => $value){
                $sql = $sql."'$value', ";
            }
            $sql = substr($sql, 0, -2).");";    // Bỏ 2 ký tự cuối và thêm ");" vào cuối lệnh SQL

            return getAll($sql);
        }

        // THÊM GIÁ TRỊ VÀO BẢNG WORKING PROCESS
        public function insertWorkingProcess($working) {
            $sql = "INSERT INTO working_process (start_day, end_day, working_place, position, employee_id) VALUES (";
            foreach($working as $key => $value){
                $sql = $sql."'$value', ";
            }
            $sql = substr($sql, 0, -2).");";    // Bỏ 2 ký tự cuối và thêm ");" vào cuối lệnh SQL

            return getAll($sql);
        }

        // THÊM GIÁ TRỊ VÀO BẢNG FAMILY MEMBER
        public function insertFamilyMember($family_member) {
            $sql = "INSERT INTO family_members (full_name, birth_year, relationship, job, workplace, employee_id) VALUES (";
            // Chèn giá trị vào phần VALUES trong câu lệnh SQL
            foreach($family_member as $key => $value){
                $sql = $sql."'$value', ";
            }
            $sql = substr($sql, 0, -2).");";    // Bỏ 2 ký tự cuối và thêm ");" vào cuối lệnh SQL

            return getAll($sql);
        }

        // XÓA THÔNG TIN BẰNG ID NHÂN VIÊN
        public function deleteInfo($table, $id){
            $sql = "DELETE FROM $table WHERE employee_id = '$id';";
            // echo $sql;
            return getAll($sql);
        }

        // XÓA NHÂN VIÊN BẰNG ID
        public function deleteEmployee($id){
            $this->deleteInfo('family_members', $id);
            $this->deleteInfo('working_process', $id);
            $this->deleteInfo('training_process', $id);

            $sql = "DELETE FROM employees WHERE employee_id = ".$id;

            return getOne($sql);
        }

        // LẤY GIÁ TRỊ INDEX LỚN NHẤT CỦA BẢNG $table
        public function getMaxIndex($table) {
            $id = substr($table, 0, -1)."_id";
            $sql = "SELECT $id FROM $table
                    ORDER BY $id DESC";
            return getOne($sql); 
        }

        // LẤY LIST TỪ BẢNG EMPLOYEES
        public function getEmployees($offset, $itemPerPage) {
            $sql = "SELECT * FROM employees LIMIT ".$offset.", ".$itemPerPage;
            return getAll($sql);
        }

        // LẤY THÔNG TIN CỦA 1 NHÂN VIÊN BẰNG ID
        public function getEmployee($id){
            $sql = "SELECT * FROM employees WHERE employee_id = $id;";
            
            return getOne($sql);
        }

        // LẤY THÔNG TIN GIA ĐÌNH CỦA 1 NHÂN VIÊN BẰNG ID
        public function getFamily($id){
            $sql = "SELECT * FROM family_members WHERE employee_id = $id;";
            
            return getAll($sql);
        }

        // LẤY THÔNG TIN ĐÀO TẠO CỦA 1 NHÂN VIÊN BẰNG ID
        public function getTraining($id){
            $sql = "SELECT * FROM training_process WHERE employee_id = $id;";
            
            return getAll($sql);
        }

        // LẤY THÔNG TIN LÀM VIỆC CỦA 1 NHÂN VIÊN BẰNG ID
        public function getWorking($id){
            $sql = "SELECT * FROM working_process WHERE employee_id = $id;";
            
            return getAll($sql);
        }

        // ĐẾM SỐ LƯƠNG DỮ LIỆU TRONG BẢNG
        public function countData() {
            $sql = "SELECT COUNT(*) AS total FROM employees";
            $result = getAll($sql);

            return $result[0]['total'];
        }
    }