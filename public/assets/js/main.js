// THAO TÁC ẨN HIỆN FORM ADD
function showFormAddEmployee(isShowed = 0) {
    btnShow = document.getElementById("btnShowFormAddEmployee");
    btn = document.getElementById("form__addUser");
    listEmployee = document.getElementById("list__employees");

        if (isShowed == 0){
            btnShow.onclick = function () {
                showFormAddEmployee(1);
            }
            btn.style.display = "block";
            listEmployee.style.display = "none";
        } else {
            btnShow.onclick = function () {
                showFormAddEmployee();
            }
            btn.style.display = "none";
            listEmployee.style.display = "block";
        }
}

function addInput(type) {
    let count_member = document.getElementById("count_member").value;
    let count_training = document.getElementById("count_training").value;
    let count_working = document.getElementById("count_working").value;

    if (type == "family_member") {
        count_member++;
        html = `
        <div class="box_info_member">
            <div class="r1">
                <div class="form__input">
                    <label for="full_name_${count_member}">Họ và tên: </label>
                    <input type="text" name="full_name_${count_member}">
                </div>
                <div class="form__input">
                    <label for="birth_year_${count_member}">Năm sinh: </label>
                    <input type="text" name="birth_year_${count_member}" id="birth_year_${count_member}">
                </div>
                <div class="form__input">
                    <label for="relationship_${count_member}">Quan hệ: </label>
                    <input type="text" name="relationship_${count_member}">
                </div>
                <div class="form__input">
                    <label for="job_${count_member}">Công việc: </label>
                    <input type="text" name="job_${count_member}">
                </div>
            </div>
            <div class="form__input r2">
                <label for="workplace_${count_member}">Nơi làm việc: </label>
                <input type="text" name="workplace_${count_member}">
            </div>
        </div>`;
        element = document.getElementById("info__familymember");
        element.insertAdjacentHTML("beforeend", html);
        document.getElementById("count_member").value = count_member;
    } else if (type == "training") {
        count_training++;
        html = `
        <div class="box_info_training">
            <div class="r1">
                <div class="form__input">
                    <label for="start_date_training_${count_training}">Thời gian bắt đầu: </label>
                    <input type="date" name="start_date_training_${count_training}">
                </div>
                <div class="form__input">
                    <label for="end_date_training_${count_training}">Thời gian kết thúc: </label>
                    <input type="date" name="end_date_training_${count_training}">
                </div>
            </div>
            <div class="form__input">
                <label for="training_place_${count_training}">Nơi đào tạo: </label>
                <input type="text" name="training_place_${count_training}">
            </div>
            <div class="form__input">
                <label for="major_${count_training}">Nghành học: </label>
                <input type="text" name="major_${count_training}">
            </div>
            <div class="form__input">
                <label for="training_form_${count_training}">Hình thức đào tạo: </label>
                <input type="text" name="training_form_${count_training})">
            </div>
            <div class="form__input">
                <label for="certificate_${count_training}">Văn bằng chứng chỉ: </label>
                <input type="text" name="certificate_${count_training}">
            </div>
        </div>`;
        element = document.getElementById("info__training");
        element.insertAdjacentHTML("beforeend", html);
        document.getElementById("count_training").value = count_training;
    } else if (type = 'working') {
        count_working++;
        html = `
        <div class="box_info_working">
            <div class="r1">
                <div class="form__input">
                    <label for="start_date_working_${count_working}">Thời gian bắt đầu: </label>
                    <input type="date" name="start_date_working_${count_working}">
                </div>
                <div class="form__input">
                    <label for="end_date_working_${count_working}">Thời gian kết thúc: </label>
                    <input type="date" name="end_date_working_${count_working}">
                </div>
            </div>
            <div class="form__input">
                <label for="working_place_${count_working}">Nơi làm việc: </label>
                <input type="text" name="working_place_${count_working}">
            </div>
            <div class="form__input">
                <label for="position_${count_working}">Vị trí: </label>
                <input type="text" name="position_${count_working}">
            </div>
        </div>`;
        element = document.getElementById("info__working");
        element.insertAdjacentHTML("beforeend", html);
        document.getElementById("count_working").value = count_working;
    }
}

document.getElementById('inputImage').addEventListener('change', function(event) {
    const file = event.target.files[0]; // lấy file đầu tiên người dùng chọn
    console.log('OOO');
    
    if (file) {
        const reader = new FileReader(); // tạo đối tượng FileReader để đọc file
        reader.onload = function(e) {    // khi file đọc xong
            const img = document.getElementById('img__upload');
            const element = document.getElementById('button__upload');
            img.src = e.target.result;   // gán dữ liệu ảnh vào src của <img>
            img.style.display = 'block'; // hiện ảnh lên
            element.style.display = 'none';
        }
        reader.readAsDataURL(file);      // đọc file thành chuỗi base64 (data URL)
    }
});

function validForm() {
    // KIỂM TRA SỐ CCCD 
    cccd = document.getElementById('cccd').value;
    if(cccd.length != 12) {
        alert("Số CCCD không hợp lệ!!!");
        return false;
    }

    // KIỂM TRA EMAIL 
    email = document.getElementById('email').value;
    end_email = '@gmail.com';
    if(!email.endsWith(end_email)) {
        alert("Email không hợp lệ!!!");
        return false;
    }

    // KIỂM TRA SĐT 
    phone = document.getElementById('phone').value;
    if(phone.length != 10) {
        alert("Số điện thoại không hợp lệ!!!");
        return false;
    }

    // KIỂM TRA NĂM SINH 
    count_member = document.getElementById('count_member').value;
    for(i = 1; i <= count_member; i++){
        birth_year = document.getElementById(`birth_year_${i}`).value;
        currentYear = new Date().getFullYear();
        if(birth_year == "") continue;

        if(birth_year.length != 4 || Number(birth_year) >= currentYear || Number(birth_year) < 1900){
            alert("Năm sinh thành viên gia đình không hợp lệ!!!");
            return false;
        }
    }
}