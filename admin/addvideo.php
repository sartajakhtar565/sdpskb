<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addvideo';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_video where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);

$url1=trim(str_replace("v=","",strstr($res_select['link'],"v=")));


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
	if(!empty($_REQUEST['DID'])){
		
		$sql_update = "update sh_video set title = '".$_REQUEST['title']."', link = '".$_REQUEST['link']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:managevideo.php");
		
		
	} else {
		
		$sql_insert = "insert into sh_video set title = '".$_REQUEST['title']."', link = '".$_REQUEST['link']."', update_date_time = '".date("Y-m-d h:i:sa")."', update_admin_user = 'admin', displayorder = '0', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:managevideo.php");

	}
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Video :: <?php echo $websitedname;?></title>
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
<div class="wrapper">

  <?php include("top-include.php");?>
  
  <!-- Left side column. contains the logo and sidebar -->
  <?php include("left-include.php");?>
  

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Video
        <small>company video</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Video</a></li>
        <li class="active">Add Video</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Video</h3>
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
                                <label>Youtube Link</label>
                                <?php if(!empty($_REQUEST['DID'])){?>
                                <!--<img src="http://img.youtube.com/vi/<?php echo $url1?>/default.jpg" />-->
                                <br>
                                <object width="385" height="311"><param name="movie" value="http://www.youtube.com/v/<?php echo $url1;?>?fs=1&hl=en_US"></param><param name="allowFullScreen" value="true"></param><param name="allowscriptaccess" value="always"></param>
        <param name="wmode" value="transparent" />
        <embed src="http://www.youtube.com/v/<?php echo $url1;?>?fs=1&hl=en_US" type="application/x-shockwave-flash" allowscriptaccess="always" allowfullscreen="true" width="385" height="311" wmode="transparent"></embed></object>
        
        <br />
        
                                <input class="form-control input-lg" type="text" name="link" id="link" value="<?php echo $res_select['link'];?>" />
                                <?php } else { ?>
                                <input class="form-control input-lg" type="text" name="link" id="link" value="" />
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
	CKEDITOR.replace('editor2');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
</script>
</body>
</html>
