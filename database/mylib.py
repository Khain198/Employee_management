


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

# Lấy năm
def getYear(date):
    year = ""
    for c in date:
        if c == "/":
            break
        year += c
    return year
