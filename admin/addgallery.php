<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addgallery';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_gallery where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	if(!empty($_REQUEST['DID'])){
		
		if($_FILES["img"]["name"]){
			$photo=$_FILES["img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$f_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["img"]["tmp_name"],"../upload/gallery/".$f_name);
			$sql_update="update sh_gallery set img = '".$f_name."' where id='".$_GET['DID']."'";
			$result=mysqli_query($conn, $sql_update);
		}
		
		$sql_update = "update sh_gallery set albumID = '".$_REQUEST['albumID']."', title = '".$_REQUEST['title']."', imgalt = '".$_REQUEST['imgalt']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:managegallery.php");
		
		
	} else {
		
		if($_FILES["img"]["name"]){
			$photo=$_FILES["img"]["name"];
			$photo_arr = explode('.',$photo);
			$len1=count($photo_arr);
			$len1-=1;
			$f_name = time().".".$photo_arr[$len1];
			move_uploaded_file($_FILES["img"]["tmp_name"],"../upload/gallery/".$f_name);
		}
		
		$sql_insert = "insert into sh_gallery set albumID = '".$_REQUEST['albumID']."', title = '".$_REQUEST['title']."', img = '".$f_name."', imgalt = '".$_REQUEST['imgalt']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin', displayorder = '0', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:managegallery.php");

	}
}


/********To Delete Image**********/
if(!empty($_GET['delimg'])){

	$sql_img = "select * from sh_gallery where id = '".$_GET['delimg']."'";
	$result = mysqli_query($conn, $sql_img);
	$row_img = mysqli_fetch_array($result);
	
	$sql = "update sh_gallery set img = '' where id='".$_GET['delimg']."'";
	$result = mysqli_query($conn, $sql);

	@unlink("../upload/gallery/".$row_img['img']);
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
  <title>Add Gallery :: <?php echo $websitedname;?></title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.5 -->
  <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/select2.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include("top-include.php");?>
  
  <!-- Left side column. contains the logo and sidebar -->
  <?php include("left-include.php");?>
  

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Gallery
        <small>company gallery</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Gallery</a></li>
        <li class="active">Add Gallery</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Gallery</h3>
                    <hr>
                </div>
                
                <form method="post" action="" name="datafrm" id="datafrm" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-9">
                        	
                            <div class="form-group">
                                <label>Album</label>
                                <select class="form-control select2" name="albumID" id="albumID">
                                	<option value="">-- Select --</option>
                                	<?php
										$sql_album = "Select * from sh_album where status =1";
										$query_album = mysqli_query($conn, $sql_album);
											while($res_album = mysqli_fetch_array($query_album)){
									?>
                                  	<option value="<?php echo $res_album['id'];?>" <?php if($res_select['albumID'] == $res_album['id']){ ?> selected="selected" <?php } ?>><?php echo $res_album['title'];?></option>
                                  	<?php } ?>
                                </select>
                              </div>
              
                            <div class="form-group">
                                <label>Title</label>
                                <input class="form-control input-lg" type="text" name="title" id="title" value="<?php echo $res_select['title'];?>" />
                            </div>
                            
                            <div class="form-group">
                                <label>Image</label>
                                <?php if(!empty($res_select['img'])){ ?>
                                	<img src="../upload/gallery/<?php echo $res_select['img'];?>" class="img-responsive" style="height:100px;" />
                                	<a href="addgallery.php?delimg=<?php echo $res_select['id'];?>" class="btn btn-block btn-danger btn-sm" style="width:100px; margin-top:20px;">Remove Image</a>
                                	<input type="hidden" name="img" id="img" value="<?php echo $res_select['img']?>" />
                                <?php } else { ?>
                                	<input class="form-control input-lg" type="file" name="img" id="img" value="" />
                                <?php } ?>
                            </div>
                            
                            <div class="form-group">
                                <label>Image Alt</label>
                                <input class="form-control input-lg" type="text" name="imgalt" id="imgalt" value="<?php echo $res_select['imgalt'];?>" />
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
<!-- Select2 -->
<script src="plugins/select2/select2.full.min.js"></script>
<!-- InputMask -->
<script src="plugins/input-mask/jquery.inputmask.js"></script>
<script src="plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script src="plugins/input-mask/jquery.inputmask.extensions.js"></script>
<!-- SlimScroll 1.3.0 -->
<script src="plugins/slimScroll/jquery.slimscroll.min.js"></script>
<!-- iCheck 1.0.1 -->
<script src="plugins/iCheck/icheck.min.js"></script>
<!-- FastClick -->
<script src="plugins/fastclick/fastclick.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/app.min.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- Page script -->
<script>
  $(function () {
    //Initialize Select2 Elements
    $(".select2").select2();

  });
</script>
</body>
</html>
