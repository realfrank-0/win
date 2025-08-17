<?php 

include './inc/Db.php';
include './inc/form.php';
//include './inc/select.php';




$sql = "SELECT * FROM users ORDER BY RAND() LIMIT 1";
$result = mysqli_query($conn, $sql);

$users = [];
if ($result && mysqli_num_rows($result) > 0) {
        $users = mysqli_fetch_all($result,MYSQLI_ASSOC );
    mysqli_free_result($result);
}
?>






<!DOCTYPE html>
<html lang="en" dir = "rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.rtl.min.css" >
    <link rel ="stylesheet" href="./css/style.css">
    <title>Document</title>
</head>
<body>
    

<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
        <img src="./images/" alt="">
        <h1 class="display-4 fw-normal">اربح مع ديكستر</h1>
        <p class="lead fw-normal">باقي علي فتح التسجيل ساعه.</p>
        <h3 id="countdown"></h3>
        <a class="btn btn-outline-secondary" href="#">للسحب لربح نسخ مجانيه</a>
    </div>
    <h3>لدحول بالسحب انظر ما يلي </h3>
<ul class="list-group list-group-flush">
    <li class="list-group-item">تابع البث المباشر</li>
    <li class="list-group-item">ساقوم ببث مباشر لمده ساع</li>
    <li class="list-group-item">خلال فتره الساعه سيتم فتح التسجيل </li>
    <li class="list-group-item">بنهايه البث سيتم اختيار اسم واحد</li>
    <li class="list-group-item">الرابح سيحصل علي نسخه مجانيه</li>
</ul>
</div>

    <div class="container">
<div class="position-relative  text-center">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
<form  action="<?PHP $_SERVER['PHP_SELF']?>" method="POST">
    <h3>الرجاء ادخل معلوماتك</h3>
    
    <div class="mb-3">
        <label for="firstname" class="form-label">الاسم الاول</label>
        <input type="text" name="firstname" class="form-control" id="firstname">
    </div> 

    <div class="mb-3">
        <label for="lastname" class="form-label">الاسم الاخير</label>
        <input type="text" name="lastname" class="form-control" id="lastname">
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">البريد الالكتروني</label>
        <input type="email" name="email" class="form-control" id="email">
    </div>

    <button type="submit" name="submit" class="btn btn-primary">ارسال معلومات</button>
</form>

</div>
    
    </div>

<!-- زرار فتح المودال -->
<button type="button" id="winner" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#Modal">
    اختيار الرابح
</button>

<!-- المودال -->
<div class="modal fade" id="Modal" tabindex="-1" aria-labelledby="ModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="ModalLabel">الرابح في المسابقة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
        <?php foreach ($users as $user): ?>
            <h1 class="card-title">
            <?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']); ?>
            </h1>
        <?php endforeach; ?>
        </div>
    </div>
    </div>
</div>




<div id="cards" class="row mb-5 pb-5">



    <!---
    <h3>
        
    
        <div class="col-sm-6">
            <div class="card my-2 bg-light">
                <div class="card-body">
                    <h5 class="card-title">
                        
                    </h5>
                    <p class="card-text">
                       ///
                </div>
            </div>
        </div>
    
</div>
    </h3>
    */
    -->







<?php include_once'./parts/footer.php';?>






<?php
if (isset($conn) && $conn instanceof mysqli && $conn->ping()) {
    mysqli_close($conn);
}
?>
