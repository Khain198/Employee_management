<?php
    $baseURL = '/Employee_management/public';
    if (!isset($mode)) {
        $mode = 'index';
    }
    switch ($mode) {
        case 'view':
            $html_linkCSS = '<link rel="stylesheet" href="'.$baseURL.'/assets/css/admin_ViewEmployee.css">';
            break;
        case 'edit':
            $html_linkCSS = '<link rel="stylesheet" href="'.$baseURL.'/assets/css/admin_EditEmployee.css">';
            break;
        case 'del':
            //
            break;
        default:
            $html_linkCSS = '<link rel="stylesheet" href="'.$baseURL.'/assets/css/admin_ListEmployee.css">';
            break;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard</title>
    <link rel="stylesheet" href="<?=$baseURL?>/assets/css/base.css">
    <link rel="stylesheet" href="<?=$baseURL?>/assets/css/admin_Layout.css">
    <link rel="stylesheet" href="<?=$baseURL?>/assets/css/admin_FormAddEmployee.css">
    <?=$html_linkCSS?>
</head>
<body>
    <!-- HEADER -->
    <div class="admin__header">
        <div class="right__header">

            <div class="bell">
                <p style="margin: 0; border: 1px solid black;">
                    Thông báo
                </p>
            </div>
            <div class="name">
                Nguyen Quoc Khai
            </div>
        </div>
    </div>