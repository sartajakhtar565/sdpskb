<?php 
// Include autoloader 
require_once 'dompdf/autoload.inc.php'; 
include("../configuration/function-include.php");
// Reference the Dompdf namespace 
use Dompdf\Dompdf; 
 
// Instantiate and use the dompdf class 
$dompdf = new Dompdf();

$sql_select = "Select * from sh_admission where id='".$_REQUEST['id']."'";
$query_select = mysqli_query($conn, $sql_select);
$res_select = mysqli_fetch_array($query_select);
				$img = file_get_contents('logo.jpg'); 
  
// Encode the image string data into base64 
$data = base64_encode($img); 	

// Load HTML content 
    $message="<table style='width: 100%;'><tr>
        <td></td>    <td bgcolor='#FFFFFF'>  <div style='padding: 15px; max-width: 600px;margin: 0 auto;display: block; border-radius: 0px;padding: 0px; '>
                
                <table style='padding: 10px;font-size:14px; width:100%;'>
                    <tr>
                        <td style='padding:10px;font-size:14px; width:100%;'>
                        <img src='data:image/jpeg;base64,.$data.' width='100px' >
                            <center style='display:inline-block;margin-left:70px'>
							S.D.PUBLIC SCHOOL(Recognised)<br><br>

20,Beadon Pura, Karol Bagh , N.D-5<br><br>

ADMISSION FORM<br><br>

SESSION 2021- 22<br><br>
							</center>
                            
					<br><br><br><br>		<br>";
							
						$message .="	<table style='background: #f1f1f1;padding:10px;width: 100%;'>
                                <tr>
                                    <td><b>Admission Details:</b></td>
                                    <th></th>
                                </tr>
                                <tr>
                                    <td>Name of the student :-</td>
                                    <td>".$res_select['name']."</td>
                                </tr>
                                <tr>
                                    <td>Class in which admission is sought :-</td>
                                    <td>".$res_select['class']."</td>
                                </tr>
								<tr>
                                    <td>Previous Class Studied :-</td>
                                    <td>".$res_select['pre_class']."</td>
                                </tr>
								<tr>
                                    <td>Date of Birth :-<br>
(In figures)</td>
                                    <td>".$res_select['dob']."</td>
                                </tr>
								<tr>
                                    <td>Date of Birth :-<br>
(In Words )</td>
                                    <td>".$res_select['word_dob']."</td>
                                </tr>
								<tr>
                                    <td>Father’s Name :-</td>
                                    <td>".$res_select['fath_name']."</td>
                                </tr>
								<tr>
                                    <td>Phone No :-</td>
                                    <td>".$res_select['fath_phone']."</td>
                                </tr>
								<tr>
                                    <td>Occupation  :-</td>
                                    <td>".$res_select['fath_occ']."</td>
                                </tr>
								<tr>
                                    <td>Mother’s Name :-</td>
                                    <td>".$res_select['moth_name']."</td>
                                </tr>
								<tr>
                                    <td>Phone :-</td>
                                    <td>".$res_select['moth_phone']."</td>
                                </tr>
								<tr>
                                    <td>Occupation  :-</td>
                                    <td>".$res_select['moth_occ']."</td>
                                </tr>
								<tr>
                                    <td>Residential Address :-</td>
                                    <td>".$res_select['address']."</td>
                                </tr>
								<tr>
                                    <td>Email (if any) :-</td>
                                    <td>".$res_select['email']."</td>
                                </tr>
								
                            </table>
                            <br>
								
						    <br>
							
							
                        </td>
                    </tr>
                    <tr style='position: fixed;
    bottom: 10px;
    left: 40%;'>
                        <td>
                            <div align='center' style='font-size:12px; margin-top:20px; padding:5px; width:100%; background:#eee;'>
                                Copyright ©2021 <a href='https://sdpskb.com/'>S.D.PUBLIC SCHOOL</a>. All rights reserved.
                            </div>
                        </td>
                    </tr>
                </table>";
            
                   
         
$dompdf->loadHtml($message); 
 
// (Optional) Setup the paper size and orientation 
$dompdf->setPaper('A4', 'portrait'); 
 
// Render the HTML as PDF 
$dompdf->render(); 
 
// Output the generated PDF to Browser 
$dompdf->stream();

?>