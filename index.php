<?php
include("config.php");

$msg = "";


// ====================== แจ้งเตือนบันทึกสำเร็จ ======================

if(isset($_GET['save'])){

    $msg = "บันทึกข้อมูลเรียบร้อย";
}



// ====================== นับจำนวนคดีใกล้ครบกำหนด ======================

$sql_alert = "
    SELECT COUNT(*) AS total_alert
    FROM court_case
    WHERE DATEDIFF(due_date,CURDATE()) <= 3
";

$qry_alert = mysql_query($sql_alert);

$rs_alert = mysql_fetch_array($qry_alert);

$total_alert = $rs_alert['total_alert'];



// ====================== บันทึกข้อมูล ======================

if(isset($_POST['save'])){

    $black_case = trim($_POST['black_case']);
    $red_case   = trim($_POST['red_case']);
    $order_date = trim($_POST['order_date']);
    $due_date   = trim($_POST['due_date']);
    $ems_no     = trim($_POST['ems_no']);

    $status_case = "รอดำเนินการ";

    if($black_case != '' && $red_case != ''){

        $sql = "
            INSERT INTO court_case(
                black_case,
                red_case,
                order_date,
                due_date,
                ems_no,
                status_case
            )
            VALUES(
                '$black_case',
                '$red_case',
                '$order_date',
                '$due_date',
                '$ems_no',
                '$status_case'
            )
        ";

        mysql_query($sql);

        header("location:index.php?save=success");

        exit();
    }
}



// ====================== ลบข้อมูล ======================

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    mysql_query("DELETE FROM court_case WHERE id='$id'");

    header("location:index.php");

    exit();
}

?>

<!DOCTYPE html>
<html lang="th">

<head>

<meta charset="utf-8">

<title>ระบบบันทึกข้อมูลคดี</title>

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
    background:linear-gradient(to right,#0b2c56,#184a8c);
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

.top-header p{
    margin-top:5px;
}

.main-card{
    background:#fff;
    margin-top:30px;
    border-radius:15px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.form-label{
    font-weight:bold;
    color:#0b2c56;
}

.btn-save{
    background:#0b2c56;
    color:#fff;
    font-size:18px;
    border-radius:10px;
    padding:10px;
}

.btn-save:hover{
    background:#184a8c;
    color:#fff;
}

.btn-due{
    background:#b30000;
    color:#fff;
    font-size:18px;
    border-radius:10px;
    padding:10px;
}

.btn-due:hover{
    background:#d10000;
    color:#fff;
}

.alert-count{
    background:#fff;
    color:#b30000;
    padding:3px 10px;
    border-radius:30px;
    font-weight:bold;
    margin-left:8px;
}

.table thead{
    background:#0b2c56;
    color:#fff;
}

.footer{
    text-align:center;
    margin-top:30px;
    color:#777;
    font-size:14px;
}

.badge-status{
    font-size:14px;
    padding:8px 12px;
}

</style>

</head>

<body>

<div class="top-header">

    <img src="image/logo.png">

    <h2>ระบบบันทึกข้อมูลคดี</h2>

    <p>Court Case Management System</p>

</div>

<div class="container">


    <!-- ฟอร์ม -->

    <div class="main-card">

        <?php if($msg != ''){ ?>

        <div class="alert alert-success">

            <i class="fa fa-check-circle"></i>
            <?php echo $msg; ?>

        </div>

        <?php } ?>

        <form method="post">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        เลขคดีดำ
                    </label>

                    <input type="text"
                    name="black_case"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        เลขคดีแดง
                    </label>

                    <input type="text"
                    name="red_case"
                    class="form-control"
                    required>

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        วันที่ศาลมีคำสั่ง
                    </label>

                    <input type="date"
                    name="order_date"
                    class="form-control">

                </div>

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        วันครบกำหนด
                    </label>

                    <input type="date"
                    name="due_date"
                    class="form-control">

                </div>

            </div>



            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        เลข EMS
                    </label>

                    <input type="text"
                    name="ems_no"
                    class="form-control"
                    placeholder="กรอกเลข EMS">

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        สถานะการดำเนินการ
                    </label>

                    <input type="text"
                    class="form-control"
                    value="รอดำเนินการ"
                    readonly>

                </div>

            </div>



            <!-- ปุ่ม -->

            <div class="row">

                <div class="col-md-6 mb-2">

                    <div class="d-grid">

                        <button type="submit"
                        name="save"
                        class="btn btn-save">

                            <i class="fa fa-save"></i>
                            บันทึกข้อมูล

                        </button>

                    </div>

                </div>

                <div class="col-md-6 mb-2">

                    <div class="d-grid">

                        <a href="due_list.php"
                        class="btn btn-due">

                            <i class="fa fa-clock"></i>

                            รายการครบกำหนด

                            <span class="alert-count">

                                <?php echo $total_alert; ?>

                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </form>

    </div>



    <!-- ตารางรายการ -->

    <div class="main-card">

        <h4 class="mb-4 text-primary">

            <i class="fa fa-folder-open"></i>
            รายการข้อมูลคดี

        </h4>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th width="60">ลำดับ</th>
                        <th>เลขคดีดำ</th>
                        <th>เลขคดีแดง</th>
                        <th>วันที่ศาลมีคำสั่ง</th>
                        <th>วันครบกำหนด</th>
                        <th>เลข EMS</th>
                        <th width="170">สถานะ</th>
                        <th width="120">จัดการ</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $sql = "SELECT * FROM court_case ORDER BY id DESC";

                $qry = mysql_query($sql);

                $i=1;

                while($rs=mysql_fetch_array($qry)){

                    $status = $rs['status_case'];

                    if($status == 'รอดำเนินการ'){

                        $badge = "bg-warning text-dark";

                    }else{

                        $badge = "bg-success";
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
                            <?php echo $rs['order_date']; ?>
                        </td>

                        <td align="center">
                            <?php echo $rs['due_date']; ?>
                        </td>

                        <td align="center">

                            <?php echo $rs['ems_no']; ?>

                        </td>

                        <td align="center">

                            <span class="badge <?php echo $badge; ?> badge-status">

                                <?php echo $status; ?>

                            </span>

                        </td>

                        <td align="center">

                            <a href="?delete=<?php echo $rs['id']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('ยืนยันการลบข้อมูล ?')">

                                <i class="fa fa-trash"></i>
                                ลบ

                            </a>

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

        ระบบบันทึกข้อมูลคดี © 2026

    </div>

</div>

</body>
</html>