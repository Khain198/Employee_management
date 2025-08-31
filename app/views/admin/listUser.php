<?php
    $html_list = "";
    if($currentPage != 1) {
        $stt = 12 * ($currentPage - 1) + 1;
    } else $stt = 1;

    foreach ($listEmployees as $employee) {
        $html_list .= '<tr>
                    <td>'.$stt.'</td>
                    <td class="list_fullname">'.$employee['full_name'].'</td>
                    <td>'.$employee['gender'].'</td>
                    <td>'.$employee['dob'].'</td>
                    <td><a href="infoEmployee?id='.$employee['employee_id'].'">Xem</a></td>
                    <td><a href="editEmployee?id='.$employee['employee_id'].'">Chỉnh sửa</a></td>
                    <td><a href="deleteEmployee?id='.$employee['employee_id'].'" onclick="alert(\'Xóa thành công!!!\')">Xóa</a></td>
                </tr>';
        $stt++;
    }
    $nextPage = $currentPage + 1;
    if($currentPage > 1) {
        $previousPage = $currentPage - 1;
    } else $previousPage = 1;
    $html_pagination = '<span><a href="?page=1"><<</a></span>
                        <span><a href="?page='.$previousPage.'"><</a></span>
                        <span>'.$currentPage.'</span>
                        <span><a href="?page='.$nextPage.'">></a></span>
                        <span><a href="?page='.$totalPage.'">>></a></span>';
?>

<div class="list__employees" id="list__employees">
    <table>
        <tr>
            <th class="w45px">STT</th>
            <th>Họ và tên</th>
            <th>Giới tính</th>
            <th>Ngày sinh</th>
            <th class="w90px">Xem</th>
            <th class="w90px">Chỉnh sửa</th>
            <th class="w90px">Xóa</th>
        </tr>
        <?=$html_list?>
    </table>
    <div class="chuyen_trang">
        <?=$html_pagination?>
    </div>
</div>