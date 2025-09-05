<?php
include('includes/dbconnection.php');
session_start();
error_reporting(0);
if (strlen($_SESSION['hbmsuid']==0)) {
  header('location:logout.php');
  } else{

 if(isset($_POST['submit']))
  {

$refnum=($_POST['refnum']);
$uid=$_SESSION['hbmsuid'];
// $bookingnum=$_POST['bookingnum'];
$bookid=intval($_GET['bid']);
//  $bookingid= "SELECT tblbooking.ID as bid from tblbooking where tblbooking.BookingNumber=:bookingnum";
    //  $idtype=$_POST['idtype'];
    // $gender=$_POST['gender'];
    // $address=$_POST['address'];
//  $checkindate=$_POST['checkindate'];
//  $checkoutdate=$_POST['checkoutdate'];
$paymentdate=$_POST['paymentdate'];
$image=$_POST['image'];
$amount=$_POST['amount'];
$ret="select BookingID from tblpayment where BookingID=:bookid";
$query= $dbh -> prepare($ret);
$query-> bindParam(':bookid', $bookid, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);

 $cdate=date('d-m-Y');
if($paymentdate <= $cdate){
 echo '<script>alert("Payment date must equal current date")</script>';
}  else if ($query -> rowCount() == 0) {
$sql="insert into tblpayment
(RefNum,UserID,PaymentDate,amount,image,BookingID)values(:refnum,:uid,:paymentdate,:amount,:image,:bookid)";
$query=$dbh->prepare($sql);
$query->bindParam(':refnum',$refnum,PDO::PARAM_STR);
// $query->bindParam(':bookingnum',$bookingnum,PDO::PARAM_STR);
$query->bindParam(':uid',$uid,PDO::PARAM_STR);
// $query->bindParam(':idtype',$idtype,PDO::PARAM_STR);
// $query->bindParam(':gender',$gender,PDO::PARAM_STR)
// $query->bindParam(':address',$address,PDO::PARAM_STR);
$query->bindParam(':paymentdate',$paymentdate,PDO::PARAM_STR);
$query->bindParam(':amount',$amount,PDO::PARAM_STR);
$query->bindParam(':image',$image,PDO::PARAM_STR);
$query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
 $query->execute();

   $LastInsertId=$dbh->lastInsertId();
   if ($LastInsertId>0) {
   echo '<script>alert("Your proof of payment has been recorded successfully. Reference Number is "+"'.$refnum.'")</script>';

echo "<script>window.location.href ='my-payment.php'</script>";
  }
  else
    {
         echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }

  }
  else
{

echo "<script>alert('This Booking already in a process of identify payment or Paid. Please try again');</script>";
}
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Hotel Booking Management System | Hotel :: Make Payment</title>
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all">
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />

<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/responsiveslides.min.js"></script>
 <script>
    $(function () {
      $("#slider").responsiveSlides({
      	auto: true,
      	nav: true,
      	speed: 500,
        namespace: "callbacks",
        pager: true,
      });
    });
  </script>
 <style>
	  .header{
	background:url(images/home1.jpg) no-repeat 0px 0px;
	background-size:cover;
   -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    -ms-background-size: cover;
	min-height:764px;
	padding-bottom: 4em;
}
.header-top {
    margin-top: 1em;
	background:	#8B4513;
}
.navbar {
    border-radius: 0px;
	background:black;
}

.navbar-default .navbar-nav > li > a {
    color: #fff;
	font-family: 'OpenSans-Regular';
    font-size: 1.4em;
}
.navbar-default .navbar-nav > li > a:hover, .navbar-default .navbar-nav > li > a:focus {
    color: #fff;
    background-color: rgba(249, 255, 247, 0.43);
}
.navbar-default .navbar-nav > .active > a, .navbar-default .navbar-nav > .active > a:hover, .navbar-default .navbar-nav > .active > a:focus {
    color: #fff;
    background-color: rgba(249, 255, 247, 0.43);
}
.dropdown-menu > li > a:hover, .dropdown-menu > li > a:focus {
    color: #fff;
    text-decoration: none;
    background-color: #5ab645
}
.navbar {
    position: relative;
    min-height: 50px;
    margin-bottom: 0;
    border: 1px solid transparent;
}
.navbar-brand {
    float: left;
    height: 0px;
    padding: 0px 15px;
    font-size: 18px;
    line-height: 20px;
}
.navbar-default .navbar-nav > .open > a, .navbar-default .navbar-nav > .open > a:hover, .navbar-default .navbar-nav > .open > a:focus {
    color: #fff;
    background-color: rgba(249, 255, 247, 0.43);
}
.dropdown-menu > li > a {
    display: block;
    padding: 10px 20px;
	color: #000;
	font-family: 'OpenSans-Regular';
	font-size: 1.2em;
}

.footer-section{
	padding:2em 0;
	text-align:center;
	background: #8B4513;
}
p{
    text-align:center;
}

  </style>
</head>
<body>
		<!--header-->
			<div class="header head-top">
				<div class="container">
			<?php include_once('includes/header.php');?>
		</div>
</div>
<!--header-->
		<!--about-->
		
			<div class="content">
				<div class="contact">
				<div class="container">
					<h2>Paid Your Room Via Online Banking</h2>
                    <p>If you want to pay for your booking via online banking for your booking, <br>
                        you can transfer to<br>
                       03120020148051<br>
                       (BANK ISLAM)<br>
                       (HOGWARTS PALACE HOTEL). <br>
                       Please insert the information below after you make the payment.<br>
                    </p>

				<div class="contact-grids">
					
						<div class="col-md-6 contact-right">
                       
							<form method="post">
					
									
								</select>
								<?php
// $uid=$_SESSION['hbmsuid'];
$bookid=$_GET['bid'];
// $sql="SELECT * from  tbluser where ID=:uid";
$sql="SELECT tbluser.FullName,tbluser.IC,tbluser.Email,tbluser.MobileNumber,tblbooking.BookingNumber
from tblbooking 
join tbluser on tblbooking.UserID=tbluser.ID 
where tblbooking.ID=:bookid" ;
$query = $dbh -> prepare($sql);
// $query->bindParam(':uid',$uid,PDO::PARAM_STR);
$query->bindParam(':bookid',$bookid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                   
                                <h5>Name</h5>
								<input type="text"  value="<?php  echo $row->FullName;?>" name="name" class="form-control" required="true" readonly="true">
								<h5>Identification Number</h5>
								<input type="text"  value="<?php  echo $row->IC;?>" name="name" class="form-control" required="true" readonly="true">
								<h5>Mobile Number</h5>
								<input type="text" name="phone" class="form-control" required="true" maxlength="10" pattern="[0-9]+" value="<?php  echo $row->MobileNumber;?>" readonly="true">
								<h5>Email Address</h5>
								<input  type="email" value="<?php  echo $row->Email;?>" class="form-control" name="email" required="true" readonly="true"><?php $cnt=$cnt+1;}} ?>
								<!-- <h5>ID Type</h5>
								<select  type="text" value="" class="form-control" name="idtype" required="true" class="form-control">
									<option value="">Choose ID Type</option>
									<option value="Voter Card">Voter Card</option>
									<option value="Adhar Card">Adhar Card</option>
									<option value="Driving Licence Card">Driving Licence Card</option>
									<option value="Passport">Passport</option>
									</select> -->
								
								<!-- <h5>Gender</h5>
								<input type="text" value="<?php  echo $row->Gender;?>" name="gender" class="form-control" required="true" readonly='true'>
								<h5>Address</h5>
								<input type="text" class="form-control" value="<?php  echo $row->Address;?>" name="address" required="true" readonly='true'> -->
								 <h5>Booking Number</h5>
								<input  type="text" value="<?php  echo $row->BookingNumber;?>" class="form-control" name="bookingnum" required="true" readonly='true'>
                                <h5>Reference Number</h5>
								<input  type="text" value="" class="form-control" name="refnum" required="true">
								<h5>Payment Date</h5>
								<input  type="date" value="" class="form-control" name="paymentdate" required="true">
                                <h5>Amount Paid </h5>
								<input  type="text" value="" class="form-control" name="amount" required="true">
                                <div class="form-group"> <label for="exampleInputEmail1">Proof Payment</label> <input type="file" class="form-control" name="image" value="" required='true'> </div>
								 <input type="submit" value="send" name="submit">
						 	 </form>
                            
						</div>
                        <div class="col-md-6 contact-right">
							
						 	 <img src="images/transparent.png" width="500" height="500" />

						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
		<?php include_once('includes/getintouch.php');?>
			</div>
			<?php include_once('includes/footer.php');?>
</html><?php }  ?>
