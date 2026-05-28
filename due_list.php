<?php
include("config.php");

$msg = "";


// ======================= UPDATE STATUS =======================

if(isset($_POST['update_status'])){

    $id = intval($_POST['id']);

    $status_case = trim($_POST['status_case']);

    mysql_query("
        UPDATE court_case
        SET status_case='$status_case'
        WHERE id='$id'
    ");

    $msg = "อัปเดตสถานะเรียบร้อย";
}

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="utf-8">

<title>คดีจัดการมรดกที่ใกล้ครบออกหนังสือรับรองคดีถึงที่สุด</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#edf2f7;
    font-family:tahoma;
}

.top-header{
    background:linear-gradient(to right,#7a0000,#b30000);
    color:#fff;
    text-align:center;
    padding:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
}

.top-header img{
    width:90px;
    margin-bottom:10px;
}

.top-header h2{
    margin:0;
    font-size:32px;
    font-weight:bold;
}

.main-card{
    background:#fff;
    margin-top:30px;
    border-radius:15px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.table thead{
    background:#7a0000;
    color:#fff;
}

.badge-status{
    font-size:14px;
    padding:8px 12px;
}

.day-alert{
    font-weight:bold;
    color:#c00000;
}

.footer{
    text-align:center;
    margin-top:30px;
    color:#777;
    font-size:14px;
}

</style>

</head>

<body>

<div class="top-header">

    <img src="image/logo.png">

    <h2>คดีจัดการมรดกที่ใกล้ครบออกหนังสือรับรองคดีถึงที่สุด</h2>

    <p>ระบบติดตามวันครบกำหนดคดี</p>

</div>

<div class="container">

    <div class="main-card">

        <?php if($msg != ''){ ?>

        <div class="alert alert-success">

            <i class="fa fa-check-circle"></i>
            <?php echo $msg; ?>

        </div>

        <?php } ?>

        <h4 class="mb-4 text-danger">

            <i class="fa fa-clock"></i>
            รายการใกล้ครบกำหนดภายใน 3 วัน

        </h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th width="60">ลำดับ</th>
                        <th>เลขคดีดำ</th>
                        <th>เลขคดีแดง</th>
                        <th>วันครบกำหนด</th>
                        <th width="150">คงเหลือ</th>
                        <th>เลข EMS</th>
                        <th width="250">สถานะ</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $today = date("Y-m-d");

                $sql = "
                    SELECT *,
                    DATEDIFF(due_date,CURDATE()) AS remain_day
                    FROM court_case
                    WHERE DATEDIFF(due_date,CURDATE()) <= 3
                    ORDER BY due_date ASC
                ";

                $qry = mysql_query($sql);

                $i=1;

                while($rs=mysql_fetch_array($qry)){

                    $status = $rs['status_case'];

                    if($status == 'รอดำเนินการ'){
                        $badge = "bg-warning text-dark";
                    }
                    else if($status == 'ออกหนังสือรับรองคดีแล้ว'){
                        $badge = "bg-success";
                    }
                    else{
                        $badge = "bg-primary";
                    }

                ?>

                    <tr>

                        <td align="center">
                            <?php echo $i; ?>
                        </td>

                        <td>
                            <?php echo $rs['black_case']; ?>
                        </td>

                        <td>
                            <?php echo $rs['red_case']; ?>
                        </td>

                        <td align="center">

                            <?php echo $rs['due_date']; ?>

                        </td>

                        <td align="center">

                            <span class="day-alert">

                            <?php

                            if($rs['remain_day'] < 0){

                                echo "เลยกำหนด";

                            }else{

                                echo $rs['remain_day']." วัน";
                            }

                            ?>

                            </span>

                        </td>

                        <td align="center">

                            <?php echo $rs['ems_no']; ?>

                        </td>

                        <td>

                            <form method="post">

                                <input type="hidden"
                                name="id"
                                value="<?php echo $rs['id']; ?>">

                                <div class="input-group">

                                    <select name="status_case"
                                    class="form-select">

                                        <option value="รอดำเนินการ"
                                        <?php
                                        if($status=='รอดำเนินการ'){
                                            echo "selected";
                                        }
                                        ?>>

                                            รอดำเนินการ

                                        </option>

                                        <option value="ออกหนังสือรับรองคดีแล้ว"
                                        <?php
                                        if($status=='ออกหนังสือรับรองคดีแล้ว'){
                                            echo "selected";
                                        }
                                        ?>>

                                            ออกหนังสือรับรองคดีแล้ว

                                        </option>

                                    </select>

                                    <button type="submit"
                                    name="update_status"
                                    class="btn btn-success">

                                        <i class="fa fa-save"></i>

                                    </button>

                                </div>

                            </form>

                            <div class="mt-2">

                                <span class="badge <?php echo $badge; ?> badge-status">

                                    <?php echo $status; ?>

                                </span>

                            </div>

                        </td>

                    </tr>

                <?php
                $i++;
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="footer">

        ระบบติดตามวันครบกำหนด © 2026

    </div>

</div>

</body>
</html>