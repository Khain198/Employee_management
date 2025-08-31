<?php
    require_once '../app/models/connect.php';
    require_once '../app/models/AdminModel.php';
    class AdminController extends Controller {
        private $baseURL = '/Employee_management/public/Admin';
        
        public function index(){
            $model = $this->model('AdminModel');

            // KIỂM TRA GIÁ TRỊ page
            if (isset($_GET['page']) && $_GET['page'] != "") {
                $page = (int)$_GET['page'];
            } else $page = 1;

            $itemPerPage = 12;
            $offset = ($page - 1)*$itemPerPage ;

            // TÍNH TỔNG SỐ TRANG
            $totalData = $model->countData();
            $totalPage = ceil($totalData / $itemPerPage); 

            $listEmployees = $model->getEmployees($offset, $itemPerPage);

            return $this->view('dashboard', 'admin', ['listEmployees' => $listEmployees,
                                                                        'currentPage' => $page,
                                                                        'totalPage' => $totalPage,
                                                                        'mode' => 'viewList']);
        }

        public function addEmployee() {
            $model = $this->model('AdminModel');
            
            // KIEM TRA FORM LA PHUONG THUC POST
            if(!$this->isPOST()) {
                return $this->view('dashboard', "admin");
            }

            // KIEM TRA USER DA NHAN DANG NHAP
            $btnName = 'btnAdd';
            if(!$this->selectedBtn($btnName)) {
                return $this->view('dashboard', "admin");
            }

            // KIỂM TRA ĐẦU VÀO FORM
            // ...

            // THÊM NGƯỜI DÙNG
            $full_name = $_POST['full_name'];
            $gender = $_POST['gender'];
            $dob = $_POST['dob'];
            $birth_place = $_POST['birth_place'];
            $place_of_origin = $_POST['place_of_origin'];
            $permanent_address = $_POST['permanent_address'];
            $current_address = $_POST['current_address'];
            $peoples = $_POST['peoples'];
            $religion = $_POST['religion'];
            $academic_standard = $_POST['academic_standard'];
            $cccd = $_POST['cccd'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $date_join_Union = $_POST['date_join_Union'];
            $date_join_Party = $_POST['date_join_Party'];
            $start_date = $_POST['start_date'];
            $model->insertEmployee($full_name, $gender, $dob, $birth_place, $place_of_origin, $permanent_address, $current_address, $peoples, $religion, $academic_standard, $cccd, $email, $phone, $date_join_Union, $date_join_Party, $start_date);
            
            $maxID = $model->getMaxIndex('employees');
            // THÊM THÀNH VIÊN GIA ĐINH
            $index = 1;
            while (true) {
                if(isset($_POST['full_name_'.$index]) && $_POST['full_name_'.$index] != ""){
                    $family_member = [
                        "full_name" => $_POST['full_name_'.$index],
                        "birth_year" => $_POST['birth_year_'.$index],
                        "relationship" => $_POST['relationship_'.$index],
                        "job" => $_POST['job_'.$index],
                        "workplace" => $_POST['workplace_'.$index],
                        "employee_id" => $maxID[0]
                    ];
                    $model->insertFamilyMember($family_member);
                    $index += 1;
                } else break;
            };

            // THÊM QUÁ TRÌNH ĐÀO TẠO
            $index = 1;
            while (true) {
                if(isset($_POST['start_date_training_'.$index]) && $_POST['start_date_training_'.$index] != ""){
                    $training = [
                        "start_date_training" => $_POST['start_date_training_'.$index],
                        "end_date_training" => $_POST['end_date_training_'.$index],
                        "training_place" => $_POST['training_place_'.$index],
                        "major" => $_POST['major_'.$index],
                        "training_form" => $_POST['training_form_'.$index],
                        "certificate" => $_POST['certificate_'.$index],
                        "employee_id" => $maxID[0]
                    ];
                    $model->insertTrainingProcess($training);
                    $index += 1;
                } else break;
            }

            // THÊM QUÁ TRÌNH LÀM VIỆC
            $index = 1;
            while (true) {
                if(isset($_POST['start_date_working_'.$index]) && $_POST['start_date_working_'.$index] != ""){
                    $working = [
                        "start_date_working" => $_POST['start_date_working_'.$index],
                        "end_date_working" => $_POST['end_date_working_'.$index],
                        "working_place" => $_POST['working_place_'.$index],
                        "position" => $_POST['position_'.$index],
                        "employee_id" => $maxID[0]
                    ];
                    $model->insertWorkingProcess($working);
                    $index += 1;
                } else break;
            }

            // XỬ LÝ HÌNH ẢNH
            $upload_dir = __DIR__.'/../../public/assets/imgs/';
            $imageFileType = strtolower(pathinfo($_FILES["inputImage"]["name"], PATHINFO_EXTENSION));
            $image_name = $maxID[0].'.'.$imageFileType;
            move_uploaded_file($_FILES['inputImage']['tmp_name'], $upload_dir.= $image_name);

            $baseURL = '/Employee_management/public';
            header("Location: $baseURL/Admin/index");
        }

        public function editEmployee(){
            $model = $this->model('AdminModel');
            $id = $_GET['id'];
            $btnName = 'btnEditEmployee';

            if(!$this->selectedBtn($btnName)) {
                // TẢI FORM EDIT
                return $this->view('dashboard', 'admin', ['profile' => $model->getEmployee($id),
                                                                                'infoFamily' => $model->getFamily($id),
                                                                                'infoTraining' => $model->getTraining($id),
                                                                                'infoWorking' => $model->getWorking($id),
                                                                                'mode' => 'edit']);
            } else {
                // THAY ĐỔI THÔNG TIN
                $full_name = $_POST['full_name'];
                $gender = $_POST['gender'];
                $dob = $_POST['dob'];
                $birth_place = $_POST['birth_place'];
                $place_of_origin = $_POST['place_of_origin'];
                $permanent_address = $_POST['permanent_address'];
                $current_address = $_POST['current_address'];
                $peoples = $_POST['peoples'];
                $religion = $_POST['religion'];
                $academic_standard = $_POST['academic_standard'];
                $cccd = $_POST['cccd'];
                $email = $_POST['email'];
                $phone = $_POST['phone'];
                $date_join_Union = $_POST['date_join_Union'];
                $date_join_Party = $_POST['date_join_Party'];
                $start_date = $_POST['start_date'];
                $model->updateEmployee($id, $full_name, $gender, $dob, $birth_place, $place_of_origin, $permanent_address, $current_address, $peoples, $religion, $academic_standard, $cccd, $email, $phone, $date_join_Union, $date_join_Party, $start_date);

                $index = 1;
                while (true) {
                    if(isset($_POST['full_name_'.$index]) && $_POST['full_name_'.$index] != ""){
                        $family_member = [
                            "full_name" => $_POST['full_name_'.$index],
                            "birth_year" => $_POST['birth_year_'.$index],
                            "relationship" => $_POST['relationship_'.$index],
                            "job" => $_POST['job_'.$index],
                            "workplace" => $_POST['workplace_'.$index],
                        ];
                        $model->updateFamily($id, $family_member);
                        $index += 1;
                    } else break;
                };

                $index = 1;
                while (true) {
                    if(isset($_POST['start_date_training_'.$index]) && $_POST['start_date_training_'.$index] != ""){
                        $training = [
                            "start_day" => $_POST['start_date_training_'.$index],
                            "end_day" => $_POST['end_date_training_'.$index],
                            "training_place" => $_POST['training_place_'.$index],
                            "major" => $_POST['major_'.$index],
                            "training_form" => $_POST['training_form_'.$index],
                            "certificate" => $_POST['certificate_'.$index],
                        ];
                        $model->updateTrainingProcess($id, $training);
                        $index += 1;
                    } else break;
                }

                $index = 1;
                while (true) {
                    if(isset($_POST['start_date_working_'.$index]) && $_POST['start_date_working_'.$index] != ""){
                        $working = [
                            "start_day" => $_POST['start_date_working_'.$index],
                            "end_day" => $_POST['end_date_working_'.$index],
                            "working_place" => $_POST['working_place_'.$index],
                            "position" => $_POST['position_'.$index],
                        ];
                        $model->updateWorkingProcess($id, $working);
                        $index += 1;
                    } else break;
                }

                $baseURL = '/Employee_management/public';
                header("Location: $baseURL/Admin/index");
            }
        }

        public function deleteEmployee(){
            $model = $this->model('AdminModel');

            if(isset($_GET['id']) && $_GET['id'] != "") {
                $id = $_GET['id'];

                $model->deleteEmployee($id);
            }
            // echo "<script>alert('Xin chào từ PHP!');</script>";
            header("location: $this->baseURL/index");
        }

        public function infoEmployee(){
            $model = $this->model('AdminModel');

            if(isset($_GET['id']) && $_GET['id'] != "") {
                $id = $_GET['id'];

                return $this->view('dashboard', 'admin', ['profile' => $model->getEmployee($id),
                                                                                'infoFamily' => $model->getFamily($id),
                                                                                'infoTraining' => $model->getTraining($id),
                                                                                'infoWorking' => $model->getWorking($id),
                                                                                'mode' => 'view']);
            }
        }

        // KIỂM TRA CÓ PHẢI LÀ PHƯƠNG THỨC POST KHÔNG
        public function isPOST() {
            return $_SERVER['REQUEST_METHOD'] == 'POST';
        }

        // KIỂM TRA BUTTON ĐÃ ĐƯỢC CLICK CHƯA
        public function selectedBtn($btnName) {
            return isset($_POST[$btnName]);
        }
    }