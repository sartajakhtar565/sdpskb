<?php
ob_start();
include("../configuration/function-include.php");

$nav = 'addadmission';

if(!empty($_REQUEST['DID'])){ $_REQUEST['DID'] = $_REQUEST['DID']; } else { $_REQUEST['DID'] = ''; }
if(!empty($_REQUEST['datafrmSubmit'])){ $_REQUEST['datafrmSubmit'] = $_REQUEST['datafrmSubmit']; } else { $_REQUEST['datafrmSubmit'] = ''; }

//Fetch Data From Database...............
$sql_select = "Select * from sh_admission where id = '".$_REQUEST['DID']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);


//Insert & Update Data in Database......
if($_REQUEST['datafrmSubmit'] == 'Submit'){
	
		
	
	   $name=mysqli_real_escape_string($conn,$_REQUEST['name']);
    	 $class=mysqli_real_escape_string($conn,$_REQUEST['class']);
    	 $pre_class=mysqli_real_escape_string($conn,$_REQUEST['pre_class']);
    	 $dob=mysqli_real_escape_string($conn,$_REQUEST['dob']);
    	 $word_dob=mysqli_real_escape_string($conn,$_REQUEST['word_dob']);
    	 $fath_name=mysqli_real_escape_string($conn,$_REQUEST['fath_name']);
    	 $fath_phone=mysqli_real_escape_string($conn,$_REQUEST['fath_phone']);
    	 $fath_occ=mysqli_real_escape_string($conn,$_REQUEST['fath_occ']);
    	 $moth_name=mysqli_real_escape_string($conn,$_REQUEST['moth_name']);
    	 $moth_phone=mysqli_real_escape_string($conn,$_REQUEST['moth_phone']);
	     $moth_occ=mysqli_real_escape_string($conn,$_REQUEST['moth_occ']);
    	 $address=mysqli_real_escape_string($conn,$_REQUEST['address']);
    	 $email=mysqli_real_escape_string($conn,$_REQUEST['email']);
		
	if(!empty($_REQUEST['DID'])){
		
		$sql_update = "update sh_admission set  name = '".$name."',class = '".$class."',pre_class = '".$pre_class."',dob = '".$dob."',word_dob = '".$word_dob."',fath_name = '".$fath_name."',fath_occ = '".$fath_occ."',fath_phone = '".$fath_phone."', moth_name = '".$moth_name."',moth_phone = '".$moth_phone."',moth_occ = '".$moth_occ."',address = '".$address."',email = '".$email."',  created = '".date("Y-m-d h:i:sa")."' where id = '".$_REQUEST['DID']."'";
		$query_update = mysqli_query($conn, $sql_update);
		$_SESSION['msg'] = "Record updated successfully.";
		header("location:manageadmission.php");
		
		
	} else {
	   
	    $sql_insert = "insert into sh_admission set name = '".$name."',class = '".$class."',pre_class = '".$pre_class."',dob = '".$dob."',word_dob = '".$word_dob."',fath_name = '".$fath_name."',fath_occ = '".$fath_occ."',fath_phone = '".$fath_phone."', moth_name = '".$moth_name."',moth_phone = '".$moth_phone."',moth_occ = '".$moth_occ."',address = '".$address."',email = '".$email."',  created = '".date("Y-m-d h:i:sa")."', status = '1'";
		$query_insert = mysqli_query($conn, $sql_insert);
		$_SESSION['msg'] = "New record added successfully.";
		header("location:manageadmission.php");

	}
}


?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Add Admission :: <?php echo $websitedname;?></title>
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
        Admission
        <small>CMS Admission</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="#">Admission</a></li>
        <li class="active">Add Admission</li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
    
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header">
                    <h3 class="box-title">Add Admission</h3>
                    <hr>
                </div>
                
                <form method="post" action="" name="datafrm" id="datafrm" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="row">
                        <div class="col-lg-9">
                             <div class="form-group row">
                                            <label for="name" class="col-sm-4 col-form-label">Name of the student :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="<?php echo $res_select['name'];?>" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="class" class="col-sm-4 col-form-label">Class in which admission is sought :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="class" name="class" placeholder="Enter Class" value="<?php echo $res_select['class'];?>" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="pre_class" class="col-sm-4 col-form-label">Previous Class Studied :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="pre_class" name="pre_class" value="<?php echo $res_select['pre_class'];?>" placeholder="Enter Previous Class">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="dob" class="col-sm-4 col-form-label">Date of Birth :- <br>(In figures)</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="dob" name="dob" value="<?php echo $res_select['dob'];?>" placeholder="Enter Date of Birth" required>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="word_dob" class="col-sm-4 col-form-label">Date of Birth :- <br>(in words )</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="word_dob" value="<?php echo $res_select['word_dob'];?>" name="word_dob" placeholder="Enter Date of Birth">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_name" class="col-sm-4 col-form-label">Father’s Name :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_name" value="<?php echo $res_select['fath_name'];?>" required name="fath_name" placeholder="Enter Father’s Name">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_phone" class="col-sm-4 col-form-label">Phone No :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_phone" value="<?php echo $res_select['fath_phone'];?>" required name="fath_phone" placeholder="Enter Phone No">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="fath_occ" class="col-sm-4 col-form-label">Occupation :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="fath_occ" value="<?php echo $res_select['fath_occ'];?>" required name="fath_occ" placeholder="Enter Occupation">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_name" class="col-sm-4 col-form-label">Mother’s Name :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_name" value="<?php echo $res_select['moth_name'];?>" name="moth_name" placeholder="Enter Mother’s Name">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_phone" class="col-sm-4 col-form-label">Phone No :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_phone" value="<?php echo $res_select['moth_phone'];?>" name="moth_phone" placeholder="Enter Phone No">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="moth_occ" class="col-sm-4 col-form-label">Occupation :-</label>
                                            <div class="col-sm-8">
                                              <input type="text" class="form-control" id="moth_occ" value="<?php echo $res_select['moth_occ'];?>" name="moth_occ" placeholder="Enter Occupation">
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="address" class="col-sm-4 col-form-label">Residential Address :-</label>
                                            <div class="col-sm-8">
                                              <textarea class="form-control" col="3" row="80" name="address" placeholder="Enter Address"><?php echo $res_select['address'];?></textarea>
                                            </div>
                                          </div>
                                          <div class="form-group row">
                                            <label for="inputEmail3" class="col-sm-4 col-form-label">Email  (if any)</label>
                                            <div class="col-sm-8">
                                              <input type="email" class="form-control" id="inputEmail3" value="<?php echo $res_select['email'];?>"name="email" placeholder="Email">
                                            </div>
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
