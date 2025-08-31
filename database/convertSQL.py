import pandas as pd

def convertSQL(fileName):
    df = pd.read_excel(f"database/excels/{fileName}.xlsx")
    with open(f"database/sql/{fileName}.sql", "w", encoding="utf-8") as file:
        for i in range(df.shape[0]):
            # Tạo một chuỗi bao gôm tên của các cột
            columnNames = ""
            insertValues = ""
            for columnName in df.columns:
                columnNames += f"{columnName}, "
                insertValues += f"'{df.loc[i][columnName]}', "

            sql = f'INSERT INTO {fileName} ({columnNames[:-2]}) VALUES ({insertValues[:-2]});\n'
            file.write(sql)

def main():
    convertSQL("employees")
    convertSQL("accounts")

main()