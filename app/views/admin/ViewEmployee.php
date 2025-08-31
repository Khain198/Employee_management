<?php
    $html_info_family = "";
    $html_infoTraining = "";
    $html_infoWorking = "";

    foreach($infoFamily as $member){
        $html_info_family .= '<div class="box_info_member">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="full_name_1">Họ và tên: </label>
                                        <input type="text" name="full_name_1" value="'.$member['full_name'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="birth_year_1">Năm sinh: </label>
                                        <input type="text" name="birth_year_1" value="'.$member['birth_year'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="relationship_1">Quan hệ: </label>
                                        <input type="text" name="relationship_1" value="'.$member['relationship'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="job_1">Công việc: </label>
                                        <input type="text" name="job_1" value="'.$member['job'].'" disabled>
                                    </div>
                                </div>
                                <div class="form__input r2">
                                    <label for="workplace_1">Nơi làm việc: </label>
                                    <input type="text" name="workplace_1" value="'.$member['workplace'].'" disabled>
                                </div>
                            </div>';
    }
    foreach($infoTraining as $process){
        $html_infoTraining .= '<div class="box_info_training">
                                    <div class="r1">
                                        <div class="form__input">
                                            <label for="start_date_training_1">Thời gian bắt đầu: </label>
                                            <input type="date" name="start_date_training_1" value="'.$process['start_day'].'" disabled>
                                        </div>
                                        <div class="form__input">
                                            <label for="end_date_training_1">Thời gian kết thúc: </label>
                                            <input type="date" name="end_date_training_1" value="'.$process['end_day'].'" disabled>
                                        </div>
                                    </div>
                                    <div class="form__input">
                                        <label for="training_place_1">Nơi đào tạo: </label>
                                        <input type="text" name="training_place_1" value="'.$process['training_place'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="major_1">Nghành học: </label>
                                        <input type="text" name="major_1" value="'.$process['major'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="training_form_1">Hình thức đào tạo: </label>
                                        <input type="text" name="training_form_1" value="'.$process['training_form'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="certificate_1">Văn bằng chứng chỉ: </label>
                                        <input type="text" name="certificate_1" value="'.$process['certificate'].'" disabled>
                                    </div>
                                </div>';
    }
    foreach($infoWorking as $process){
        $html_infoWorking .= '<div class="box_info_working">
                                <div class="r1">
                                    <div class="form__input">
                                        <label for="start_date_working_1">Thời gian bắt đầu: </label>
                                        <input type="date" name="start_date_working_1" value="'.$process['start_day'].'" disabled>
                                    </div>
                                    <div class="form__input">
                                        <label for="end_date_working_1">Thời gian kết thúc: </label>
                                        <input type="date" name="end_date_working_1" value="'.$process['end_day'].'" disabled>
                                    </div>
                                </div>
                                <div class="form__input">
                                    <label for="working_place_1">Nơi làm việc: </label>
                                    <input type="text" name="working_place_1" value="'.$process['working_place'].'" disabled>
                                </div>
                                <div class="form__input">
                                    <label for="position_1">Vị trí: </label>
                                    <input type="text" name="position_1" value="'.$process['position'].'" disabled>
                                </div>
                            </div>';
    }
    $imgSRC = $baseURL."/assets/imgs/24.jpg";
?>

<!-- THÔNG TIN NHÂN VIÊN - START -->
<form class="info__employee" id="info__employee" enctype="multipart/form-data">
    <div class="input_info">
        <div class="form__flexbox">
            <!-- HÌNH ẢNH -->
            <div class="form__image">
                <img src="<?=$imgSRC?>" alt="" id="img__upload" class="img__employee">
            </div>

            <!-- THÔNG TIN CÁ NHÂN -->
            <div class="form__right">
                <div class="form__flexbox input__profile__c1">
                    <!-- Input Họ và tên -->
                    <div class="form__input r1">
                        <label for="full_name">Họ và tên: </label>
                        <input type="text" name="full_name" value="<?=$profile['full_name']?>" disabled>
                    </div>
                    <!-- Input Ngày tháng năm sinh -->
                    <div class="form__input r2">
                        <label for="dob">Ngày tháng năm sinh: </label>
                        <input type="date" name="dob" value="<?=$profile['dob']?>" disabled>
                    </div>
                    <!-- Input Dân tộc -->
                    <div class="form__input r3">
                        <label for="peoples">Dân tộc: </label>
                        <input type="text" name="peoples" value="<?=$profile['peoples']?>" disabled>
                    </div>
                </div>
                <div class="form__flexbox input__profile__c2">
                    <!-- Input Giới tính -->
                    <div class="form__input">
                        <label for="gender">Giới tính: </label>
                        <input type="text" name="gender" value="<?=$profile['gender']?>" disabled>
                    </div>
                    <!-- Input Nơi sinh -->
                    <div class="form__input">
                        <label for="birth_place">Nơi sinh: </label>
                        <input type="text" name="birth_place" value="<?=$profile['birth_place']?>" disabled>
                    </div>
                    <!-- Input Tôn giáo -->
                    <div class="form__input">
                        <label for="religion">Tôn giáo: </label>
                        <input type="text" name="religion" value="<?=$profile['religion']?>" disabled>
                    </div>
                </div>
            </div>
        </div>
        <!-- THÔNG TIN CÁ NHÂN CHI TIẾT -->
        <div class="form__box__02">
            <!-- Input Nguyên quán -->
            <div class="form__input r1">
                <label for="place_of_origin">Nguyên quán: </label>
                <input type="text" name="place_of_origin" value="<?=$profile['place_of_origin']?>" disabled>
            </div>
            <!-- Input Địa chỉ thường trú -->
            <div class="form__input r2">
                <label for="permanent_address">Địa chỉ thường trú: </label>
                <input type="text" name="permanent_address" value="<?=$profile['permanent_address']?>" disabled>
            </div>
            <!-- Địa chỉ hiện tại -->
            <div class="form__input r3">
                <label for="current_address">Địa chỉ hiện tại: </label>
                <input type="text" name="current_address" value="<?=$profile['current_address']?>" disabled>
            </div>
            <div class="r4">
                <div class="c1">
                    <!-- Input CCCD -->
                    <div class="form__input">
                        <label for="cccd">Số CCCD/CMND: </label>
                        <input type="text" name="cccd" value="<?=$profile['cccd']?>" disabled>
                    </div>
                    <!-- Input Email -->
                    <div class="form__input">
                        <label for="email">Email: </label>
                        <input type="text" name="email" value="<?=$profile['email']?>" disabled>
                    </div>
                    <!-- Input SĐT -->
                    <div class="form__input">
                        <label for="phone">Số điện thoại: </label>
                        <input type="text" name="phone" value="<?=$profile['phone']?>" disabled>
                    </div>
                </div>
                <div class="c2">
                    <div class="form__input">
                        <label for="academic_standard">Trình độ học vấn: </label>
                        <input type="text" name="academic_standard" value="<?=$profile['academic_standard']?>" disabled>
                    </div>
                    <div class="form__input">
                        <label for="date_join_Union">Ngày vào Đoàn: </label>
                        <input type="date" name="date_join_Union" value="<?=$profile['date_join_union']?>" disabled>
                    </div>
                    <div class="form__input">
                        <label for="date_join_Party">Ngày vào Đảng: </label>
                        <input type="date" name="date_join_Party" value="<?=$profile['date_join_party']?>" disabled>
                    </div>
                    <div class="form__input">
                        <label for="start_date">Ngày bắt đầu làm việc: </label>
                        <input type="date" name="start_date" value="<?=$profile['start_date']?>" disabled>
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
    <!-- THÔNG TIN GIA ĐÌNH - END -->

    <!-- THÔNG TIN ĐÀO TẠO - START -->
    <div class="title__box">
        <p>Quá trình đào tạo</p>
    </div>
    <div class="info__training" id="info__training">
        <input type="hidden" name="count_training" id="count_training" value="2">
        <?=$html_infoTraining?>
    </div>
    <!-- THÔNG TIN ĐÀO TẠO - END -->

    <!-- THÔNG TIN LÀM VIỆC - START -->
    <div class="title__box">
        <p>Quá trình làm việc</p>
    </div>
    <div class="info__working" id="info__working">
        <input type="hidden" name="count_working" id="count_working" value="3">
        <?=$html_infoTraining?>
    </div>
    <!-- THÔNG TIN LÀM VIỆC - END -->
</form>
<!-- THÔNG TIN NHÂN VIÊN - END -->