import pandas as pd
from mylib import getYear

# Ngày bắt đầu
def setStartDay(listDob):
    listStartDay = []
    for date in listDob:
        year = getYear(date)
        trainingYear = 5
        # Tiểu học, THCS, THPT
        startDay = int(year) + 6
        listStartDay.append(f"{startDay}/09")
        for _ in range(2):
            listStartDay.append(f"{int(year) + trainingYear}/09")
            trainingYear -= 1
        # Đại học
        # ...
    # print(listStartDay)
    return listStartDay

# Ngày kết thúc
def setEndDay(listStartDay):
    listEndDay = []
    for date in listStartDay:
        year = getYear(date)
        trainingYear = 5
        # Tiểu học, THCS, THPT
        for _ in range(3):
            listEndDay.append(f"{int(year) + trainingYear}/09")
            trainingYear -= 1
        # Đại học
        # ...
    # print(listEndDay)
    return listEndDay

# Nơi đào tạo
def setTrainingPlace():
    listTrainingPlace = []
    # ...
    return listTrainingPlace

# Nghành học - major
def setMajor(length):
    listMajor = []
    for _ in range(length):
        listMajor.append("Tiểu học")
        listMajor.append("THCS")
        listMajor.append("THPT")
        # ...
    return listMajor

# Hình thức đào tạo - training form
def setTrainingForm(length):
    listTrainingForm = []
    for _ in range(length):
        for _ in range(3):
            listTrainingForm.append("Chính quy")
    return listTrainingForm

# Văn bằng chứng chỉ
def setCertificate(length):
    listCertificate = []
    for _ in range(length):
        for _ in range(3):
            listCertificate.append("Tốt nghiệp")
    return listCertificate

# ID nhân viên
def setEmployeeID(length):
    listEmployeeID = []
    for i in range(length):
        for _ in range(3):
            listEmployeeID.append(i+1)
    return listEmployeeID

def main():
    df = pd.read_excel("database/excels/employees.xlsx")
    length = len(df['full_name'])

    listStartDay = setStartDay(df['dob'])
    listEndDay = setEndDay(listStartDay)
    # listTrainingPlace = setTrainingPlace()
    listMajor = setMajor(length)
    listTrainingForm = setTrainingForm(length)
    listCertificate = setCertificate(length)
    listEmployeeID = setEmployeeID(length)

    # data = {
    #     "start_day": listStartDay,
    #     "end_day": listEndDay,
    #     # "training_place": listTrainingPlace,
    #     "major": listMajor,
    #     "training_form": listTrainingForm,
    #     "certificate": listCertificate,
    #     "employee_id": listEmployeeID
    # }

    # df = pd.DataFrame(data)
    # df.index.name = "id"
    # df.index += 1
    # df.to_excel("database/excels/training_process.xlsx")

main()