import pandas as pd

# Xóa dấu
def removeTone(str):
    charA = ['á', 'à', 'ả', 'ã', 'ạ', 'ă', 'ắ', 'ằ', 'ẵ', 'ẳ', 'ặ', 'â', 'ấ', 'ầ', 'ẩ', 'ẫ', 'ậ']
    charE = ['é', 'è', 'ẻ', 'ẽ', 'ẹ', 'ê', 'ế', 'ề', 'ể', 'ễ', 'ệ']
    charO = ['ó', 'ò', 'ỏ', 'õ', 'ọ', 'ô', 'ố', 'ồ', 'ổ', 'ỗ', 'ộ', 'ơ', 'ớ', 'ờ', 'ở', 'ỡ', 'ợ']
    charI = ['í', 'ì', 'ỉ', 'ĩ', 'ị']
    charU = ['ú', 'ù', 'ủ', 'ũ', 'ụ', 'ư', 'ứ', 'ừ', 'ử', 'ữ', 'ự']
    charD = ['đ']
    charY = ['ý', 'ỳ', 'ỷ', 'ỹ', 'ỵ']
    result = ""
    for i in str:
        if i in charA:
            result += "a"
        elif i in charE:
            result += "e"
        elif i in charO:
            result += "o"
        elif i in charI:
            result += "i"
        elif i in charU:
            result += "u"
        elif i in charD:
            result += "d"
        elif i in charY:
            result += "y"
        else:
            result += i
    return result

# Lấy tên
def getLastName(fullName):
    lastName = ""
    for i in reversed(fullName):
        if i != " ":
            lastName += i
        else:
            break
    result = "".join(reversed(lastName))
    return result

# Tạo username
def setUsernames(listFullName):
    listUsernames = []
    index = 1
    for fullName in listFullName:
        lastName = getLastName(fullName).lower()
        listUsernames.append(f"{index}{removeTone(lastName)}")
        index += 1
    return listUsernames

# Tạo password
def setPassword(length):
    listPassword = []
    for _ in range(length):
        listPassword.append("12345")
    return listPassword

# Tạo role_id
def setRoleID(length):
    listRoleID = []
    for _ in range(length):
        listRoleID.append(3)
    return listRoleID

# Tạo employee_id
def setEmployeeID(length):
    listEmployeeID = []
    for i in range(length):
        listEmployeeID.append(i+1)
    return listEmployeeID

def main():
    df = pd.read_excel('database/excels/employees.xlsx')
    listFullName = df['full_name']
    listUsernames = setUsernames(listFullName)
    listPassword = setPassword(len(listFullName))
    listRoleID = setRoleID(len(listFullName))
    listEmployeeID = setEmployeeID(len(listFullName))

    data = {
        "username": listUsernames,
        "password": listPassword,
        "role_id": listRoleID,
        "employee_id": listEmployeeID
    }
    df = pd.DataFrame(data)
    df.index.name = "account_id"
    df.index += 1
    df.to_excel("database/excels/accounts.xlsx")

main()