from faker import Faker
from mylib import getYear
import pandas as pd
import random

faker = Faker("vi_VN")

name_used = []

def getFirstName(name):
    firstName = ""
    for c in name:
        if c == " ":
            break
        firstName += c
    return firstName

# Họ và tên
def setFullName(list):
    listFullName = []
    df = pd.read_excel("database/full_name.xlsx")
    for name in list:
        firstName = getFirstName(name)
        for i in df['full_name']:
            if firstName == getFirstName(i) and i not in name_used:
                listFullName.append(i)
                name_used.append(i)
                break
        for i in range(len(df['gender'])):
            gender = df.loc[i, 'gender']
            fullName = df.loc[i, 'full_name']
            if gender == "Nữ" and fullName not in name_used:
                listFullName.append(fullName)
                name_used.append(fullName)
                break
    # print(listFullName)
    return listFullName

# Năm sinh, mối quan hệ, ID nhân viên
def setData(listDob):
    listBirthYear = []
    listRelationship = []
    listEmployeeID = []
    index = 1
    for dob in listDob:
        year = getYear(dob)
        
        listBirthYear.append(int(year) - random.randint(20, 28))
        listBirthYear.append(int(year) - random.randint(18, 28))

        listRelationship.append("Cha")
        listRelationship.append("Mẹ")

        listEmployeeID.append(index)
        listEmployeeID.append(index)
        index += 1

    # print(listEmployeeID)
    return listBirthYear, listRelationship, listEmployeeID

# Công việc
def setJob(length):
    listJob = []
    for _ in range(length):
        job = faker.job()
        listJob.append(job)
    return listJob

# Nơi làm việc
def setCompany(length):
    listCompany = []
    # ...
    return listCompany

def main():
    df = pd.read_excel("database/excels/employees.xlsx")

    listFullName = setFullName(df['full_name'])
    length = len(listFullName)
    listBirthYears, listRelationship, listEmployeeID = setData(df['dob'])
    print(len(listBirthYears))
    listJobs = setJob(length)
    # listCompany = setCompany(length)
    
    data = {
        "full_name": listFullName,
        "birth_year": listBirthYears,
        "relationship": listRelationship,
        "job": listJobs,
        # "workplace": listCompany,
        "employee_id": listEmployeeID
    }
    df = pd.DataFrame(data)
    df.index.name = "member_id"
    df.index += 1

    df.to_excel("database/excels/family_member.xlsx")

main()