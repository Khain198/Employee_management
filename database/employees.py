from faker import Faker
import pandas as pd
import time
from datetime import date
import random
import json
from mylib import getLastName, getYear, removeTone

faker = Faker('vi_VN')

# Tạo Họ và tên
def setFullName():
    firstName = [
        "Đặng", "Đỗ", "Nguyễn", "Võ", "Lê", "Vũ", "Lưu", "Phạm", 
        "Trương", "Trần", "Ngô", "Phan", "Mai", "Từ", "Lã", 
        "Bùi", "Chu", "Lương", "Đinh", "Huỳnh", "Hồ"
    ]
    middleName = [
        "Đình", "Xuân", "Văn", "Anh", "Quang", "Hải", "Thị",
        "Công", "Thanh", "Ngọc", "Duy", "Đông", "Đức", "Thái", "Tiến", "Trung", "Chí", "Hữu"
    ]
    lastName = [
        "Tôn", "Hùng", "Liên", "Tuấn", "Nam", "Huệ", "Phương", "Phùng", "Lan", "Thu", "Anh", "Cảnh", "Đức", "Khiêm",
        "Kiên", "Vinh", "Vĩnh", "Hồng", "Đạt", "Lộc", "Toàn", "Hoa", "Nhi", "Ngọc", "Chi", "Dung", "Hằng", "Linh", 
        "Ly", "Nga", "Ngân", "Thúy", "Trang", "Bích", "Diệp", "Hân", "Mi", "Quyên", "Giang", "Thi", "Thư", "Vân"
    ]
    name = [
        "Từ Quang Hiển", "Nguyễn Duy Hoan", "Lã Văn Kính", "Nguyễn Thị Lan", "Nguyễn Xuân Trạch", 
        "Nguyễn Đông Anh", "Lê Văn Cảnh", "Phạm Đức Chính", "Nguyễn Thái Chung", "Bùi Văn Ga", "Nguyễn Lạc Hồng", 
        "Nguyễn Hay", "Lương Công Nhớ",
    ]
    results = []
    count = 0
    # Thêm các tên đặc biệt vào kết quả
    for i in name:
        count += 1
        print(f"{count} - {i}")
        results.append(i)
    # Tạo các tên ngẫu nhiên
    for i in firstName:
        for j in middleName:
            for k in lastName:
                str = f"{i} {j} {k}"
                results.append(str)
                count += 1
                print(f"{count} - {str}")
    random.shuffle(results)
    return results

# Tạo Giới tính
def setGender(listFullName):
    listGender = []
    for i in listFullName:
        lastName = getLastName(i)
        if lastName in ("Liên", "Huệ", "Lan", "Thu", "Hoa", "Nhi", "Ngọc", "Chi", "Dung", "Hằng", "Linh", "Ly", "Nga", "Ngân", "Thúy", "Trang", "Bích", "Diệp", "Hân", "Mi", "Quyên", "Giang", "Thi", "Thư", "Vân"):
            listGender.append("Nữ")
        else:
            listGender.append("Nam")
    return listGender

# Tạo Ngày sinh
def setDob(length):
    listDob = []
    for _ in range(length):
        dates = faker.date_of_birth(minimum_age=23, maximum_age=60).strftime("%Y/%m/%d")
        listDob.append(dates)
    return listDob

# Tạo nơi sinh


# Tạo Nguyên Quán
def setPlaceofOrigin(length):
    tinh = [
        "Long An", "Cần Thơ", "Sóc Trăng", "Hậu Giang", "Bến Tre", "Trà Vinh", "Vĩnh Long", "Tiền Giang", "Đồng Tháp", 
        "Bạc Liêu", "Cà Mau", "Kiên Giang", "An Giang"
    ]
    listPlaceofOrigin = []
    for _ in range(length):
        result = random.choice(tinh)
        listPlaceofOrigin.append(result)
    return listPlaceofOrigin

# Lấy Code bằng tên Tỉnh
def getCode(name):
    with open("database/jsons/tinh_tp.json", "r", encoding="utf-8") as file:
        data = json.load(file)

    for i in range(80, 97):
        if data.get(str(i)) == None:
            continue
        if data[str(i)]['name'] == name:
            return str(i)
    print("Không tìm thấy tỉnh tương ứng.")
    return 0
    
# Lấy DS code các Huyện bằng Code một Tỉnh
def getListDistrict(code):
    results = []
    with open("database/jsons/quan_huyen.json", "r", encoding="utf-8") as file:
        data = json.load(file)

    for i in range(794, 974):
        if data.get(str(i)) == None:
            continue
        if data[str(i)]['parent_code'] == code:
            results.append(str(i))
    return results

# Lấy DS code các Phường, Xã bằng Code một Huyện
def getListWard(code):
    results = []
    with open("database/jsons/xa_phuong.json", "r", encoding="utf-8") as file:
        data = json.load(file)

    for i in range(27685, 32249):
        if data.get(str(i)) == None:
            continue
        if data[str(i)]['parent_code'] == code:
            results.append(str(i))
    return results

# Lấy địa chỉ bằng code 1 Phường, Xã
def getAddress(code):
    with open("database/jsons/xa_phuong.json", "r", encoding="utf-8") as file:
        data = json.load(file)
    result = data[code]["path_with_type"]
    return result

# Tạo Địa chỉ thường trú
def setPermanentAddress(listPlaceofOrigin):
    listPermanentAddress = []
    index = 1
    for i in listPlaceofOrigin:
        print(f"{index} setPermanentAddress")
        index+=1
        listDistrict = getListDistrict(getCode(i))
        listWard = getListWard(random.choice(listDistrict))
        listPermanentAddress.append(getAddress(random.choice(listWard)))
    return listPermanentAddress

# Tạo Địa chỉ hiện tại
def setCurrentAddress(listPermanentAddress):
    listCurrentAddress = []
    for i in listPermanentAddress:
        listCurrentAddress.append(i)
    return listCurrentAddress

# Tạo Dân tộc
def setPeoples(length):
    listPeoples = []
    for _ in range(length):
        value_rd = random.random()
        if value_rd > 0.95:
            listPeoples.append("Mường")
        elif value_rd > 0.9:
            listPeoples.append("Thái")
        elif value_rd > 0.85:
            listPeoples.append("Tày")
        else:
            listPeoples.append("Kinh")      
    return listPeoples

# Tạo Tôn Giáo
def setReligion(length):
    listReligion = []
    for _ in range(length):
        value_rd = random.random()
        if value_rd > 0.99:
            listReligion.append("Cao Đài")
        elif value_rd > 0.95:
            listReligion.append("Tin Lành")
        elif value_rd > 0.88:
            listReligion.append("Phật Giáo")
        else:
            listReligion.append("Không")
    return listReligion

# Tạo Trình độ học vấn
def setAcademicStandard(length):
    listAcademicStandard = []
    academicStandard = ["Cao đẳng", "Đại học", "Thạc sĩ","Tiến Sĩ"]
    for _ in range(length):
        listAcademicStandard.append(random.choice(academicStandard))
    return listAcademicStandard

# Tạo Số CCCD
def setCCCD(length):
    listCCCD = []
    for _ in range(length):
        cccd = ""
        for _ in range(12):
            cccd += str(random.randint(0, 9))
        listCCCD.append(cccd)
    return listCCCD

# Tạo Email
def setEmail(listFullName):
    listEmail = []
    index = 1
    for i in listFullName:
        lastName = removeTone(getLastName(i))
        email = f"{index}{lastName.lower()}@gmail.com"
        listEmail.append(email)
        index += 1
    return listEmail

# Tạo SĐT
def setNumberPhone(length):
    prefixes = ['032', '033', '034', '035', '036', '037', '038', '039', '070', '079', 
                '077', '076', '078', '090', '093', '089', '056', '058', '099']
    listNumberPhone = []
    for _ in range(length):
        phone = random.choice(prefixes)
        for _ in range(7):
            phone += str(random.randint(0, 9))
        listNumberPhone.append(phone)
    return listNumberPhone

# Tạo Ngày vào Đoàn
def setNgayVaoDoan(listDob):
    listNgayVaoDoan = []
    for dob in listDob:
        year = int(getYear(dob)) + random.randint(15, 30)
        m_d = faker.date_between(start_date="-10y", end_date="-5y").strftime("%m/%d")
        y_m_d = f"{year}/{m_d}"
        if y_m_d > str(date.today()):
            listNgayVaoDoan.append("Chưa vào Đoàn")
        else:
            listNgayVaoDoan.append(y_m_d)
    # print(listNgayVaoDoan)
    return listNgayVaoDoan

# Tạo Ngày vào Đảng
def setNgayVaoDang(listNgayVaoDoan, listDob):
    listNgayVaoDang = []
    for i in range(len(listDob)):
        ngayVaoDoan = listNgayVaoDoan[i]
        dob = listDob[i]
        if ngayVaoDoan == "Chưa vào Đoàn":
            listNgayVaoDang.append("Chưa vào Đảng")
            continue
        # Từ ngày vào Đoàn -> 60 tuổi
        max = int(getYear(dob)) + 60 - int(getYear(ngayVaoDoan))
        year = int(getYear(ngayVaoDoan)) + random.randint(3, max)
        m_d = faker.date_between(start_date="-10y", end_date="-5y").strftime("%m/%d")   # random ngày tháng
        y_m_d = f"{year}/{m_d}"
        if y_m_d > str(date.today()):
            listNgayVaoDang.append("Chưa vào Đảng")
        else:
            listNgayVaoDang.append(y_m_d)
    # print(listNgayVaoDang)
    return listNgayVaoDang

# Tạo Ngày bắt đầu làm việc
def setStartDate(length):
    listStartDate = []
    for _ in range(length):
        day = faker.date_between(start_date="-10y", end_date="today").strftime("%Y/%m/%d")
        listStartDate.append(day)
    return listStartDate

# Tạo position_id
def setPositionID(length):
    listPositionID = []
    for _ in range(length):
        listPositionID.append(5)
    return listPositionID

# Tạo department_id
def setDepartmentID(length):
    listDepartmentID = []
    for _ in range(length):
        listDepartmentID.append(random.randint(1, 15))
    return listDepartmentID

def main():
    listFullName = setFullName()
    listGender = setGender(listFullName)

    data = {
        "full_name": listFullName[200:],
        "gender": listGender[200:]
    }
    df = pd.DataFrame(data)
    df.to_excel("database/excels/full_name.xlsx")

    length = 200
    listDob = setDob(length)
    listPlaceofOrigin = setPlaceofOrigin(length)
    listPermanentAddress = setPermanentAddress(listPlaceofOrigin)
    listStartDate = setStartDate(length)
    listNgayVaoDoan = setNgayVaoDoan(listDob)
    listNgayVaoDang = setNgayVaoDang(listNgayVaoDoan, listDob)
    listCurrentAddress = setCurrentAddress(listPermanentAddress)
    listPeoples = setPeoples(length)
    listReligion = setReligion(length)
    listReligion = setReligion(length)
    listAcademicStandard = setAcademicStandard(length)
    listNumberPhone = setNumberPhone(length)
    listCCCD = setCCCD(length)
    listEmail = setEmail(listFullName[:200])
    listPositionID = setPositionID(length)
    listDepartmentID = setDepartmentID(length)

    data = {
        "full_name": listFullName[0:200],
        "gender": listGender[:200],
        "dob": listDob,
        "birthplace": listPlaceofOrigin,
        "place_of_origin": listPlaceofOrigin,
        "permanent_address": listPermanentAddress,
        "current_address": listCurrentAddress,
        "peoples": listPeoples,
        "religion": listReligion,
        "academic_standard": listAcademicStandard,
        "cccd": listCCCD,
        "email": listEmail,
        "phone": listNumberPhone,
        "ngay_vao_Doan": listNgayVaoDoan,
        "ngay_vao_Dang": listNgayVaoDang,
        "start_date": listStartDate,
        "position_id": listPositionID,
        "department_id": listDepartmentID
    }
    df = pd.DataFrame(data)
    print(df)
    df.index.name = "employee_id"
    df.index += 1
    df.to_excel("database/excels/employees.xlsx")

main()