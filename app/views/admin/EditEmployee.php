<?php
    $html_info_family = "";
    $html_infoTraining = "";
    $html_infoWorking = "";
    $html_optGender = "";

    // // TẠO HTML CHO PHẦN HIỂN THỊ QUAN HỆ 1
    // if($profile['relationship_1'] == "Ông") {
    //     $html_optRelationship_1 = '<select name="relationship_1">
    //                                 <option value="Ông">Ông</option>
    //                                 <option value="Khác">Khác</option>
    //                                 <option value="Bà">Bà</option>
    //                                 <option value="Cha">Cha</option>
    //                                 <option value="Mẹ">Mẹ</option>
    //                             </select>';
    // } elseif($profile['relationship_1'] == "Bà") {
    //     $html_optRelationship_1 = '<select name="relationship_1">
    //                                 <option value="Bà">Bà</option>
    //                                 <option value="Ông">Ông</option>
    //                                 <option value="Khác">Khác</option>
    //                                 <option value="Cha">Cha</option>
    //                                 <option value="Mẹ">Mẹ</option>
    //                             </select>';
    // } elseif($profile['relationship_1'] == "Cha") {
    //     $html_optRelationship_1 = '<select name="relationship_1">
    //                                 <option value="Cha">Cha</option>
    //                                 <option value="Bà">Bà</option>
    //                                 <option value="Ông">Ông</option>
    //                                 <option value="Khác">Khác</option>
    //                                 <option value="Mẹ">Mẹ</option>
    //                             </select>';
    // } elseif($profile['relationship_1'] == "Mẹ") {
    //     $html_optRelationship_1 = '<select name="relationship_1">
    //                                 <option value="Mẹ">Mẹ</option>
    //                                 <option value="Bà">Bà</option>
    //                                 <option value="Ông">Ông</option>
    //                                 <option value="Khác">Khác</option>
    //                                 <option value="Cha">Cha</option>
    //                             </select>';
    // } else {
    //     $html_optRelationship_1 = '<select name="relationship_1">
    //                                 <option value="Khác">Khác</option>
    //                                 <option value="Ông">Ông</option>
    //                                 <option value="Bà">Bà</option>
    //                                 <option value="Cha">Cha</option>
    //                                 <option value="Mẹ">Mẹ</option>
    //                             </select>';
    // }

    // TẠO HTML CHO PHẦN THÀNH VIÊN GIA ĐÌNH
    if(empty($infoFamily)) {
        $html_info_family = '<div class="box_info_member">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="full_name_1">Họ và tên: </label>
                                        <input type="text" name="full_name_1">
                                    </div>
                                    <div class="form__input">
                                        <label for="birth_year_1">Năm sinh: </label>
                                        <input type="text" name="birth_year_1">
                                    </div>
                                    <div class="form__input">
                                        <label for="relationship_1">Quan hệ: </label>
                                        <input type="text" name="relationship_1">
                                    </div>
                                    <div class="form__input">
                                        <label for="job_1">Công việc: </label>
                                        <input type="text" name="job_1">
                                    </div>
                                </div>
                                <div class="form__input r2">
                                    <label for="workplace_1">Nơi làm việc: </label>
                                    <input type="text" name="workplace_1">
                                </div>
                            </div>
                            <div class="box_info_member">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="full_name_2">Họ và tên: </label>
                                        <input type="text" name="full_name_2">
                                    </div>
                                    <div class="form__input">
                                        <label for="birth_year_2">Năm sinh: </label>
                                        <input type="text" name="birth_year_2">
                                    </div>
                                    <div class="form__input">
                                        <label for="relationship_2">Quan hệ: </label>
                                        <input type="text" name="relationship_2">
                                    </div>
                                    <div class="form__input">
                                        <label for="job_2">Công việc: </label>
                                        <input type="text" name="job_2">
                                    </div>
                                </div>
                                <div class="form__input r2">
                                    <label for="workplace_2">Nơi làm việc: </label>
                                    <input type="text" name="workplace_2">
                                </div>
                            </div>';
    } else {
        foreach($infoFamily as $member){
            // TẠO HTML CHO PHẦN HIỂN THỊ QUAN HỆ
            $index = 1;
            if($member['relationship'] == "Ông") {
                $html_optRelationship = '<select name="relationship_'.$index.'">
                                            <option value="Ông">Ông</option>
                                            <option value="Khác">Khác</option>
                                            <option value="Bà">Bà</option>
                                            <option value="Cha">Cha</option>
                                            <option value="Mẹ">Mẹ</option>
                                        </select>';
            } elseif($member['relationship'] == "Bà") {
                $html_optRelationship = '<select name="relationship_'.$index.'">
                                            <option value="Bà">Bà</option>
                                            <option value="Ông">Ông</option>
                                            <option value="Khác">Khác</option>
                                            <option value="Cha">Cha</option>
                                            <option value="Mẹ">Mẹ</option>
                                        </select>';
            } elseif($member['relationship'] == "Cha") {
                $html_optRelationship = '<select name="relationship_'.$index.'">
                                            <option value="Cha">Cha</option>
                                            <option value="Bà">Bà</option>
                                            <option value="Ông">Ông</option>
                                            <option value="Khác">Khác</option>
                                            <option value="Mẹ">Mẹ</option>
                                        </select>';
            } elseif($member['relationship'] == "Mẹ") {
                $html_optRelationship = '<select name="relationship_'.$index.'">
                                            <option value="Mẹ">Mẹ</option>
                                            <option value="Bà">Bà</option>
                                            <option value="Ông">Ông</option>
                                            <option value="Khác">Khác</option>
                                            <option value="Cha">Cha</option>
                                        </select>';
            } else {
                $html_optRelationship = '<select name="relationship_'.$index.'">
                                            <option value="Khác">Khác</option>
                                            <option value="Ông">Ông</option>
                                            <option value="Bà">Bà</option>
                                            <option value="Cha">Cha</option>
                                            <option value="Mẹ">Mẹ</option>
                                        </select>';
            }
            $index += 1;

            $html_info_family .= '<div class="box_info_member">
                                    <div class="r1">
                                        <div class="form__input">
                                            <label for="full_name_1">Họ và tên: </label>
                                            <input type="text" name="full_name_1" value="'.$member['full_name'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="birth_year_1">Năm sinh: </label>
                                            <input type="text" name="birth_year_1" value="'.$member['birth_year'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="relationship_1">Quan hệ: </label>
                                            '.$html_optRelationship.'
                                        </div>
                                        <div class="form__input">
                                            <label for="job_1">Công việc: </label>
                                            <input type="text" name="job_1" value="'.$member['job'].'">
                                        </div>
                                    </div>
                                    <div class="form__input r2">
                                        <label for="workplace_1">Nơi làm việc: </label>
                                        <input type="text" name="workplace_1" value="'.$member['workplace'].'">
                                    </div>
                                </div>';
        }
    }

    // TẠO HTML CHO PHẦN QUÁ TRÌNH ĐÀO TẠO
    if(empty($infoTraining)) {
        $html_infoTraining = '<div class="box_info_training">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_training_1">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_training_1">
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_training_1">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_training_1">
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="training_place_1">Nơi đào tạo: </label>
                                    <input type="text" name="training_place_1">
                                </div>
                                <div class="form__input">
                                    <label for="major_1">Nghành học: </label>
                                    <input type="text" name="major_1">
                                </div>
                                <div class="form__input">
                                    <label for="training_form_1">Hình thức đào tạo: </label>
                                    <input type="text" name="training_form_1">
                                </div>
                                <div class="form__input">
                                    <label for="certificate_1">Văn bằng chứng chỉ: </label>
                                    <input type="text" name="certificate_1">
                                </div>
                            </div>
                            <div class="box_info_training">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_training_2">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_training_2">
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_training_2">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_training_2">
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="training_place_2">Nơi đào tạo: </label>
                                    <input type="text" name="training_place_2">
                                </div>
                                <div class="form__input">
                                    <label for="major_2">Nghành học: </label>
                                    <input type="text" name="major_2">
                                </div>
                                <div class="form__input">
                                    <label for="training_form_2">Hình thức đào tạo: </label>
                                    <input type="text" name="training_form_2">
                                </div>
                                <div class="form__input">
                                    <label for="certificate_2">Văn bằng chứng chỉ: </label>
                                    <input type="text" name="certificate_2">
                                </div>
                            </div>';
    } else {
        foreach($infoTraining as $process){
            $html_infoTraining .= '<div class="box_info_training">
                                        <div class="r1">
                                            <div class="form__input">
                                                <label for="start_date_training_1">Thời gian bắt đầu: </label>
                                                <input type="date" name="start_date_training_1" value="'.$process['start_day'].'">
                                            </div>
                                            <div class="form__input">
                                                <label for="end_date_training_1">Thời gian kết thúc: </label>
                                                <input type="date" name="end_date_training_1" value="'.$process['end_day'].'">
                                            </div>
                                        </div>
                                        <div class="form__input">
                                            <label for="training_place_1">Nơi đào tạo: </label>
                                            <input type="text" name="training_place_1" value="'.$process['training_place'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="major_1">Nghành học: </label>
                                            <input type="text" name="major_1" value="'.$process['major'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="training_form_1">Hình thức đào tạo: </label>
                                            <input type="text" name="training_form_1" value="'.$process['training_form'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="certificate_1">Văn bằng chứng chỉ: </label>
                                            <input type="text" name="certificate_1" value="'.$process['certificate'].'">
                                        </div>
                                    </div>';
        }
    }

    // TẠO HTML CHO PHẦN QUÁ TRÌNH LÀM VIỆC
    if(empty($infoWorking)) {
        $html_infoWorking = '<div class="box_info_working">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_working_1">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_working_1">
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_working_1">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_working_1">
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="working_place_1">Nơi làm việc: </label>
                                    <input type="text" name="working_place_1">
                                </div>
                                <div class="form__input">
                                    <label for="position_1">Vị trí: </label>
                                    <input type="text" name="position_1">
                                </div>
                            </div>
                            <div class="box_info_working">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_working_2">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_working_2">
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_working_2">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_working_2">
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="working_place_2">Nơi làm việc: </label>
                                    <input type="text" name="working_place_2">
                                </div>
                                <div class="form__input">
                                    <label for="position_2">Vị trí: </label>
                                    <input type="text" name="position_2">
                                </div>
                            </div>
                            <div class="box_info_working">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_working_3">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_working_3">
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_working_3">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_working_3">
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="working_place_3">Nơi làm việc: </label>
                                    <input type="text" name="working_place_3">
                                </div>
                                <div class="form__input">
                                    <label for="position_3">Vị trí: </label>
                                    <input type="text" name="position_3">
                                </div>
                            </div>';
    } else {
        foreach($infoWorking as $process){
            $html_infoWorking .= '<div class="box_info_working">
                                    <div class="r1">
                                        <div class="form__input">
                                            <label for="start_date_working_1">Thời gian bắt đầu: </label>
                                            <input type="date" name="start_date_working_1" value="'.$process['start_day'].'">
                                        </div>
                                        <div class="form__input">
                                            <label for="end_date_working_1">Thời gian kết thúc: </label>
                                            <input type="date" name="end_date_working_1" value="'.$process['end_day'].'">
                                        </div>
                                    </div>
                                    <div class="form__input">
                                        <label for="working_place_1">Nơi làm việc: </label>
                                        <input type="text" name="working_place_1" value="'.$process['working_place'].'">
                                    </div>
                                    <div class="form__input">
                                        <label for="position_1">Vị trí: </label>
                                        <input type="text" name="position_1" value="'.$process['position'].'">
                                    </div>
                                </div>';
        }
    }

    // TẠO HTML CHO PHẦN HIỂN THỊ GIỚI TÍNH
    if($profile['gender'] == "Nam") {
        $html_optGender = '<select name="gender">
                                <option value="Nam">Nam</option>
                                <option value="Nu">Nữ</option>
                                <option value="Khác">Khác</option>
                            </select>';
    } elseif($profile['gender'] == "Nữ") {
        $html_optGender = '<select name="gender">
                                <option value="Nu">Nữ</option>
                                <option value="Nam">Nam</option>
                                <option value="Khác">Khác</option>
                            </select>';
    } else {
        $html_optGender = '<select name="gender">
                                <option value="Khác">Khác</option>
                                <option value="Nam">Nam</option>
                                <option value="Nu">Nữ</option>
                            </select>';
    }

    // TẠO HTML CHO PHẦN HIỂN THỊ DÂN TỘC
    if($profile['peoples'] == "Kinh") {
        $html_optPeople = '<select name="peoples">
                                <option value="Kinh">Kinh</option>
                                <option value="Khác">Khác</option>
                            </select>';
    } else {
        $html_optPeople = '<select name="peoples">
                                <option value="Khác">Khác</option>
                                <option value="Kinh">Kinh</option>
                            </select>';
    }

    // TẠO HTML CHO PHẦN HIỂN THỊ TRÌNH ĐỘ HỌC VẤN
    if($profile['academic_standard'] == "Đại học") {
        $html_optAcademic = '<select name="academic_standard">
                                <option value="Đại học">Đại học</option>
                                <option value="Tiến Sĩ">Tiến Sĩ</option>
                                <option value="Thạc Sĩ">Thạc Sĩ</option>
                                <option value="THPT">THPT</option>
                                <option value="THCS">THCS</option>
                            </select>';
    } elseif($profile['academic_standard'] == "Tiến Sĩ") {
        $html_optAcademic = '<select name="academic_standard">
                                <option value="Tiến Sĩ">Tiến Sĩ</option>
                                <option value="Đại học">Đại học</option>
                                <option value="Thạc Sĩ">Thạc Sĩ</option>
                                <option value="THPT">THPT</option>
                                <option value="THCS">THCS</option>
                            </select>';
    } elseif($profile['academic_standard'] == "Thạc Sĩ") {
        $html_optAcademic = '<select name="academic_standard">
                                <option value="Thạc Sĩ">Thạc Sĩ</option>
                                <option value="Tiến Sĩ">Tiến Sĩ</option>
                                <option value="Đại học">Đại học</option>
                                <option value="THPT">THPT</option>
                                <option value="THCS">THCS</option>
                            </select>';
    } elseif($profile['academic_standard'] == "THPT") {
        $html_optAcademic = '<select name="academic_standard">
                                <option value="THPT">THPT</option>
                                <option value="Thạc Sĩ">Thạc Sĩ</option>
                                <option value="Tiến Sĩ">Tiến Sĩ</option>
                                <option value="Đại học">Đại học</option>
                                <option value="THCS">THCS</option>
                            </select>';
    } elseif($profile['academic_standard'] == "THCS") {
        $html_optAcademic = '<select name="academic_standard">
                                <option value="THCS">THCS</option>
                                <option value="THPT">THPT</option>
                                <option value="Thạc Sĩ">Thạc Sĩ</option>
                                <option value="Tiến Sĩ">Tiến Sĩ</option>
                                <option value="Đại học">Đại học</option>
                            </select>';
    }

    // TẠO HTML CHO PHẦN HIỂN THỊ TÔN GIÁO
    if($profile['religion'] == "Phật") {
        $html_optReligion = '<select name="religion">
                                <option value="Không">Không</option>
                                <option value="Phật">Phật Giáo</option>
                                <option value="Chúa">Thiên Chúa Giáo</option>
                                <option value="Khác">Khác</option>
                            </select>';
    }elseif ($profile['religion'] == "Chúa") {
        $html_optReligion = '<select name="religion">
                                <option value="Chúa">Thiên Chúa Giáo</option>
                                <option value="Không">Không</option>
                                <option value="Phật">Phật Giáo</option>
                                <option value="Khác">Khác</option>
                            </select>';
    }elseif ($profile['religion'] == "Không") {
        $html_optReligion = '<select name="religion">
                                <option value="Không">Không</option>
                                <option value="Chúa">Thiên Chúa Giáo</option>
                                <option value="Phật">Phật Giáo</option>
                                <option value="Khác">Khác</option>
                            </select>';
    } else {
        $html_optReligion = '<select name="religion">
                                <option value="Khác">Khác</option>
                                <option value="Không">Không</option>
                                <option value="Phật">Phật Giáo</option>
                                <option value="Chúa">Thiên Chúa Giáo</option
                            </select>';
    }
?>

<!-- THÔNG TIN NHÂN VIÊN - START -->
<form class="info__employee" id="info__employee" method="POST" action="<?=$baseURL?>/Admin/editEmployee?id=<?=$profile['employee_id']?>" enctype="multipart/form-data">
    <div class="input_info">
        <div class="form__flexbox">
            <!-- HÌNH ẢNH -->
            <div class="form__image">
                <div class="form__input" id="button__upload">
                    <label class="form__inputImage" id="form__inputImage" for="inputImage">Chọn ảnh</label>
                    <input type="file" name="inputImage" id="inputImage" accept="image/*" hidden>
                </div>
                <img src="" alt="" id="img__upload" class="img__upload">
            </div>

            <!-- THÔNG TIN CÁ NHÂN -->
            <div class="form__right">
                <div class="form__flexbox input__profile__c1">
                    <!-- Input Họ và tên -->
                    <div class="form__input r1">
                        <label for="full_name">Họ và tên: </label>
                        <input type="text" name="full_name" value="<?=$profile['full_name']?>">
                    </div>
                    <!-- Input Ngày tháng năm sinh -->
                    <div class="form__input r2">
                        <label for="dob">Ngày tháng năm sinh: </label>
                        <input type="date" name="dob" value="<?=$profile['dob']?>">
                    </div>
                    <!-- Input Dân tộc -->
                    <div class="form__input r3">
                        <label for="peoples">Dân tộc: </label>
                        <?=$html_optPeople?>
                    </div>
                </div>
                <div class="form__flexbox input__profile__c2">
                    <!-- Input Giới tính -->
                    <div class="form__input">
                        <label for="gender">Giới tính: </label>
                        <!-- <input type="text" name="gender" value="<?=$profile['gender']?>"> -->
                        <?=$html_optGender?>
                    </div>
                    <!-- Input Nơi sinh -->
                    <div class="form__input">
                        <label for="birth_place">Nơi sinh: </label>
                        <input type="text" name="birth_place" value="<?=$profile['birth_place']?>">
                    </div>
                    <!-- Input Tôn giáo -->
                    <div class="form__input">
                        <label for="religion">Tôn giáo: </label>
                        <?=$html_optReligion?>
                    </div>
                </div>
            </div>
        </div>
        <!-- THÔNG TIN CÁ NHÂN CHI TIẾT -->
        <div class="form__box__02">
            <!-- Input Nguyên quán -->
            <div class="form__input r1">
                <label for="place_of_origin">Nguyên quán: </label>
                <input type="text" name="place_of_origin" value="<?=$profile['place_of_origin']?>">
            </div>
            <!-- Input Địa chỉ thường trú -->
            <div class="form__input r2">
                <label for="permanent_address">Địa chỉ thường trú: </label>
                <input type="text" name="permanent_address" value="<?=$profile['permanent_address']?>">
            </div>
            <!-- Địa chỉ hiện tại -->
            <div class="form__input r3">
                <label for="current_address">Địa chỉ hiện tại: </label>
                <input type="text" name="current_address" value="<?=$profile['current_address']?>">
            </div>
            <div class="r4">
                <div class="c1">
                    <!-- Input CCCD -->
                    <div class="form__input">
                        <label for="cccd">Số CCCD/CMND: </label>
                        <input type="text" name="cccd" value="<?=$profile['cccd']?>">
                    </div>
                    <!-- Input Email -->
                    <div class="form__input">
                        <label for="email">Email: </label>
                        <input type="text" name="email" value="<?=$profile['email']?>">
                    </div>
                    <!-- Input SĐT -->
                    <div class="form__input">
                        <label for="phone">Số điện thoại: </label>
                        <input type="text" name="phone" value="<?=$profile['phone']?>">
                    </div>
                </div>
                <div class="c2">
                    <div class="form__input">
                        <label for="academic_standard">Trình độ học vấn: </label>
                        <?=$html_optAcademic?>
                    </div>
                    <div class="form__input">
                        <label for="date_join_Union">Ngày vào Đoàn: </label>
                        <input type="date" name="date_join_Union" value="<?=$profile['date_join_union']?>">
                    </div>
                    <div class="form__input">
                        <label for="date_join_Party">Ngày vào Đảng: </label>
                        <input type="date" name="date_join_Party" value="<?=$profile['date_join_party']?>">
                    </div>
                    <div class="form__input">
                        <label for="start_date">Ngày bắt đầu làm việc: </label>
                        <input type="date" name="start_date" value="<?=$profile['start_date']?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- THÔNG TIN GIA ĐÌNH - START -->
    <div class="title__box">
        <p>Thông tin gia đình</p>
    </div>
    <div id="info__familymember" class="info__familymember">
        <input type="hidden" name="count_member" id="count_member" value="2">
        <?=$html_info_family?>
    </div>
    <button type="button" id="btnAddInput" onclick="addInput('family_member')">Thêm</button>
    <!-- THÔNG TIN GIA ĐÌNH - END -->

    <!-- THÔNG TIN ĐÀO TẠO - START -->
    <div class="title__box">
        <p>Quá trình đào tạo</p>
    </div>
    <div class="info__training" id="info__training">
        <input type="hidden" name="count_training" id="count_training" value="2">
        <?=$html_infoTraining?>
    </div>
    <button type="button" id="btnAddInput" onclick="addInput('training')">Thêm</button>
    <!-- THÔNG TIN ĐÀO TẠO - END -->

    <!-- THÔNG TIN LÀM VIỆC - START -->
    <div class="title__box">
        <p>Quá trình làm việc</p>
    </div>
    <div class="info__working" id="info__working">
        <input type="hidden" name="count_working" id="count_working" value="3">
        <?=$html_infoWorking?>
    </div>
    <button type="button" id="btnAddInput" onclick="addInput('working')">Thêm</button>
    <!-- THÔNG TIN LÀM VIỆC - END -->
     
    <input type="submit" value="Submit" name="btnEditEmployee">
</form>
<!-- THÔNG TIN NHÂN VIÊN - END -->