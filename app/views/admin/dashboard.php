<?php
    require_once('../app/views/admin/header.php');
?>

<!-- BODY -->
    <div class="admin__body">
        <div class="admin__nav">
            Nav
        </div>
        
        <div class="admin__content">
            <div class="content__line">
                <button id="btnShowFormAddEmployee" onclick="showFormAddEmployee()">Thêm</button>
            </div>
            <!-- FORM THÊM NGƯỜI DÙNG -->
            <?php
                require_once('FormAddUser.php');
            ?>
            <!-- DANH SÁCH NHÂN VIÊN -->
            <?php
                switch ($mode) {
                    case 'edit':
                        require_once('EditEmployee.php');
                        break;
                    case 'view':
                        require_once('ViewEmployee.php');
                        break;
                    case 'viewList':
                        require_once('listUser.php');
                        break;
                    default:
                        //
                        break;
                }
            ?>
        </div>
    </div>

<?php
    require_once('../app/views/admin/footer.php');
?>