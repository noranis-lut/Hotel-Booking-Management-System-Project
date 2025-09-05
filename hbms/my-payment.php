<?php
include('includes/dbconnection.php');
session_start();
error_reporting(0);
if (strlen($_SESSION['hbmsuid']==0)) {
  header('location:logout.php');
  } else{
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Hotel Booking Management System | Hotel :: My Payment</title>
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
		<!-- typography -->
	<div class="typography">
			<!-- container-wrap -->
			<div class="container">
				<div class="typography-info">
					<h2 class="type">My Payment Details</h2>
				</div>
				
				<div class="bs-docs-example">
					<table class="table table-bordered">
						<thead>
							<tr>
								<th>#</th>
                                <th>Reference Number</th>
								<!-- <th>Booking Number</th> -->
								<th>Name</th>
								<th>Mobile Number</th>
								<th>Email</th>
								<th>Status Payment</th>
                                <th>Proof</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
                                            $uid= $_SESSION['hbmsuid'];
$sql="SELECT tbluser.*,tblpayment.BookingID as bid,tblpayment.Status,tblpayment.ID,tblpayment.RefNum,tblpayment.image
from tblpayment
 join tbluser on tblpayment.UserID=tbluser.ID
  where UserID=:uid";

$query = $dbh -> prepare($sql);
$query-> bindParam(':uid', $uid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
							<tr>
								<td><?php echo htmlentities($cnt);?></td>
                                <td><?php  echo htmlentities($row->RefNum);?></td>
								<!-- <td><?php  echo htmlentities($row->BookingNum);?></td> -->
								<td><?php  echo htmlentities($row->FullName);?></td>
								<td><?php  echo htmlentities($row->MobileNumber);?></td>
								<td><?php  echo htmlentities($row->Email);?></td>
								<?php if($row->Status==""){ ?>

                     <td><?php echo "Payment Pending"; ?></td>
<?php } else { ?>                  <td><?php  echo htmlentities($row->Status);?>
                  </td>
                  
                  <?php } ?>
                            <td> 
                            <img src="images/<?php echo htmlentities($row->image);?>" width="100" height="100" value="<?php echo $row->image;?>">
                            <!-- <img src="admin/images/<?php echo $row->image;?>" width="100" height="100" value="<?php echo $row->image;?>"> -->
                            </td>
							 <td><a href="view-application-payment.php?viewid=<?php echo htmlentities ($row->bid);?>" class="btn btn-danger">View</a>
                                                    </td>
							</tr>
							<?php $cnt=$cnt+1;}} ?>
							
						</tbody>
					</table>
				</div>
			
			</div>
			<!-- //container-wrap -->
	</div>
	<!-- //typography -->

			<?php include_once('includes/getintouch.php');?>
			</div>
			<!--footer-->
				<?php include_once('includes/footer.php');?>
</body>
</html><?php }  ?>
