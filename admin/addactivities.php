<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addactivities';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_activities where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	if(!empty($_REQUEST['DID'])){
		
		if($_FILES["big_img"]["name"]){
			$photo=$_FILES["big_img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$f_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["big_img"]["tmp_name"],"../upload/big_img/".$f_name);
			$sql_update="update sh_activities set big_img = '".$f_name."' where id='".$_GET['DID']."'";
			$result=mysqli_query($conn, $sql_update);
		}
		
		if($_FILES["small_img"]["name"]){
			$photo=$_FILES["small_img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$p_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["small_img"]["tmp_name"],"../upload/small_img/".$p_name);
			$sql_update="update sh_activities set small_img = '".$p_name."' where id='".$_GET['DID']."'";
			$result=mysqli_query($conn, $sql_update);
		}
		
		$sql_update = "update sh_activities set title = '".$_REQUEST['title']."', update_date_time = '".date("Y-m-d h:i:sa")."' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:manageactivities.php");
		
		
	} else {
		
		if($_FILES["big_img"]["name"]){
			$photo=$_FILES["big_img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$f_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["big_img"]["tmp_name"],"../upload/big_img/".$f_name);
		}
		
		if($_FILES["small_img"]["name"]){
			$photo=$_FILES["small_img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$p_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["small_img"]["tmp_name"],"../upload/small_img/".$p_name);
		}
		
		$sql_insert = "insert into sh_activities set title = '".$_REQUEST['title']."', big_img = '".$f_name."', small_img = '".$p_name."', update_date_time = '".date("Y-m-d h:i:sa")."',displayorder = '0', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:manageactivities.php");

	}
}


/********To Delete Image**********/
if(!empty($_GET['delbigimg'])){

	$sql_img = "select * from sh_activities where id = '".$_GET['delbigimg']."'";
	$result = mysqli_query($conn, $sql_img);
	$row_img = mysqli_fetch_array($result);
	
	$sql = "update sh_activities set big_img = '' where id='".$_GET['delbigimg']."'";
	$result = mysqli_query($conn, $sql);

	@unlink("../upload/big_img/".$row_img['big_img']);
	header("location: $_SERVER[HTTP_REFERER]");
  	exit();
}

if(!empty($_GET['delsmallimg'])){

	$sql_img = "select * from sh_activities where id = '".$_GET['delsmallimg']."'";
	$result = mysqli_query($conn, $sql_img);
	$row_img = mysqli_fetch_array($result);
	
	$sql = "update sh_activities set small_img = '' where id='".$_GET['delsmallimg']."'";
	$result = mysqli_query($conn, $sql);

	@unlink("../upload/small_img/".$row_img['small_img']);
	header("location: $_SERVER[HTTP_REFERER]");
  	exit();
}
/**********End of Code************/
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Activities :: <?php echo $websitedname;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">

  <?php include("top-include.php");?>


  <!-- Left side column. contains the sidebar -->
  <?php include("left-include.php");?>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Activities
        <small>Activities</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Activities</a></li>
        <li class="active">Add Activities</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Activities</h3>
                    <hr>
                </div>
                
                <form method="post" action="" name="datafrm" id="datafrm" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-9">
                            <div class="form-group">
                                <label>Title</label>
                                <input class="form-control input-lg" type="text" name="title" id="title" value="<?php echo $res_select['title'];?>" />
                            </div>
                            
                            <div class="form-group">
                                <label>Small Image</label> <span style="color:red">(Image size should be 271px*180px)</span>
                                <?php if(!empty($res_select['small_img'])){ ?>
                                	<img src="../upload/small_img/<?php echo $res_select['small_img'];?>" class="img-responsive" style="height:100px;" />
                                	<a href="addactivities.php?delsmallimg=<?php echo $res_select['id'];?>" class="btn btn-block btn-danger btn-sm" style="width:100px; margin-top:20px;">Remove Image</a>
                                	<input type="hidden" required name="small_img" id="small_img" value="<?php echo $res_select['small_img']?>" />
                                <?php } else { ?>
                                	<input class="form-control input-lg" required type="file" name="small_img" id="small_img" value="" />
                                <?php } ?>
                            </div>
                            
                            <div class="form-group">
                                <label>Big Image</label>
                                <?php if(!empty($res_select['big_img'])){ ?>
                                	<img src="../upload/big_img/<?php echo $res_select['big_img'];?>" class="img-responsive" style="height:100px;" />
                                	<a href="addactivities.php?delbigimg=<?php echo $res_select['id'];?>" class="btn btn-block btn-danger btn-sm" style="width:100px; margin-top:20px;">Remove Image</a>
                                	<input type="hidden" required name="big_img" id="big_img" value="<?php echo $res_select['big_img']?>" />
                                <?php } else { ?>
                                	<input class="form-control input-lg" type="file" name="big_img" required id="big_img" value="" />
                                <?php } ?>
                            </div>
                            
                            <div class="form-group">
                            	<input type="submit" class="btn btn-block btn-primary btn-lg" style="width:140px;" name="datafrmSubmit" id="datafrmSubmit" value="Submit" />
                            </div>
                        </div>
                    </div>
                </div>
                </form>
                
            </div>
        </div>
    </div>
    
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <?php include("footer-include.php");?>
  

  <!-- Control Sidebar -->
  <?php include("sidebar-include.php");?>
  <!-- /.control-sidebar -->
  
</div>
<!-- ./wrapper -->

<!-- jQuery 2.2.0 -->
<script src="plugins/jQuery/jQuery-2.2.0.min.js"></script>
<!-- Bootstrap 3.3.5 -->
<script src="bootstrap/js/bootstrap.min.js"></script>
<!-- SlimScroll -->
<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- FastClick -->
<script src="plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- CK Editor -->
<script src="https://cdn.ckeditor.com/4.4.3/standard/ckeditor.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script>
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
</script>
</body>
</html>
