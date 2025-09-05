<?php
session_start();
error_reporting(0);

include('includes/dbconnection.php');

if(isset($_POST['submit']))
{
  $checkindate=$_POST['checkindate'];
  $checkoutdate=$_POST['checkoutdate'];
  $room=$_POST['room'];
 
$cdate=date('Y-m-d');
if($checkindate <  $cdate){
echo '<script>alert("Check in date must be greater than current date")</script>';
} else if($checkindate > $checkoutdate)
{
echo '<script>alert("Check out date must be equal to / greater than  check in date")</script>';	

} else if($room=='single') {

		echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=1'</script>";
}
else if($room=='double') {

	echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=2'</script>";
}
else if($room=='triple') {

	echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=3'</script>";
}
else if($room=='quad') {

	echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=4'</script>";
}
else if($room=='queen') {

	echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=5'</script>";
}
else if($room=='special') {

	echo "<script>window.location.href ='http://localhost/HogwartsHotel/hbms/category-details.php?catid=6'</script>";
}

else
  {
	   echo '<script>alert("Something Went Wrong. Please try again")</script>';
  }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Hotel Booking Management System | Home :: Page</title>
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
.check{
	padding-top:50px;
	padding-left:100px;
}
.home {

	text-align: center;
	width: 100%;
	display:flex;
    flex-direction: row;
    justify-content: center;
    align-items: center;
}
	    .wrapper{
            width: 260px;
			height:300px;
            background:white;
            border-radius:10px;
        }
        .wrapper h2{
			background:#8B4513;
			color:white;
			font-family: 'OpenSans-Regular';
            text-align: center;
            padding-top:10px;
			padding-bottom:10px;
            border-bottom: 1px solid silver;
			font-size:20px;
        }

        .wrapper p{
            text-align: center; 
        }

        .wrapper form{
            text-align: center; 
        }
		.form-group{
			padding-left:20px;
			padding-right:20px;
		}
      

  </style>

</head>
<body>
		<!--header-->
			<div class="header">
				<div class="container">
				<?php include_once('includes/header.php');?>
	<div class="home">
		<div class="slider">
			<div class="callbacks_container">
				  <ul class="rslides" id="slider">
						 <li>	          
							<h3>great choice of  <span>hotels</span> </h3>
						 </li>
						 <li>	          
							<h3>best rates  <span>guaranteed</span> </h3>  
						 </li>
						 <li>	          
							 <h3>the best place to <span>relax</span> </h3>
						</li>
					</ul>
				</div>
					</div>
					<div class="check">
				<div class="wrapper">
					<h2>Check Availability</h2>
					<form method="POST">

						<div class="form-group ">
						<br>
						<h5>Checkin Date</h5>
						<input  type="date" value="" class="form-control" name="checkindate" required="true">
						</div>

						<div class="form-group">
						<h5>Checkout Date</h5>
						<input  type="date" value="" class="form-control" name="checkoutdate" required="true">
						</div>

						<div class="form-group">
						<label for="room">Room category:</label>
						<select id="room" name="room" required="true">
						<option value="" disabled selected>Select Room</option>
						<option value="single">Single</option>
						<option value="double">Double</option>
						<option value="triple">Triple</option>
						<option value="quad">Quad</option>
						<option value="queen">Queen</option>
						<option value="special">Special</option>
						</select>
						</div>

						<div class="form-group">
							<input type="submit" class="btn btn-primary" value="Check" name="submit">
							<input type="reset" class="btn btn-default" value="Reset">
						</div>
						</form>
					</div>
				</div>
			</div>
			
		</div>
	</div>
<!--header-->

		<div class="content">
			
		<div class="features">
					<div class="container">
						<h3>Services</h3>
							<div class="features-grids">
								<?php
$sql="SELECT * from tblfacility order by rand() limit 4";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
								<div class="col-md-3 feature-grid">
								<div class="feature">
									
									<div class="feature1">
										<span class="glyphicon glyphicon-user" aria-hidden="true"></span>
										<h4><?php  echo htmlentities($row->FacilityTitle);?></h4>
									</div>
									<div class="feature2">
										<p><?php  echo htmlentities($row->Description);?>. </p>
									</div>
								</div>
								</div>
								<?php $cnt=$cnt+1;}} ?>
								
								
									<div class="clearfix"></div>
							</div>
					</div>
				</div>
	<!-- slider -->
	<div class="slider1">
		<div class="arrival-grids">			 
			 <ul id="flexiselDemo1">
				 <li>
					 <a href="index.php"><img src="images/s1.jpg" alt=""/>
					 </a>
				 </li>
				 <li>
					 <a href="index.php"><img src="images/s2.jpg" alt=""/>
					 </a>
				 </li>
				 <li>
					 <a href="index.php"><img src="images/s3.jpg" alt=""/>
					 </a>
				 </li>
				 <li>
					 <a href="index.php"><img src="images/s4.jpg" alt=""/>
					 </a>
				 </li>
				 <li>
					 <a href="index.php"><img src="images/s5.jpg" alt=""/>
					 </a>
				 </li>
				 <li>
					 <a href="index.php"><img src="images/s6.jpg" alt=""/>
					 </a>
				 </li>
				</ul>
				<script type="text/javascript">
				 $(window).load(function() {			
				  $("#flexiselDemo1").flexisel({
					visibleItems: 4,
					animationSpeed: 1000,
					autoPlay: true,
					autoPlaySpeed: 3000,    		
					pauseOnHover:true,
					enableResponsiveBreakpoints: true,
					responsiveBreakpoints: { 
						portrait: { 
							changePoint:480,
							visibleItems: 1
						}, 
						landscape: { 
							changePoint:640,
							visibleItems: 2
						},
						tablet: { 
							changePoint:768,
							visibleItems: 3
						}
					}
				});
				});
				</script>
				<script type="text/javascript" src="js/jquery.flexisel.js"></script>			 
		</div>
	</div>
	<!-- //slider -->
		
				<!--GET IN TOUCH-->
					<?php include_once('includes/getintouch.php');?>
			</div>
			<!--footer-->
		<?php include_once('includes/footer.php');?>
</body>
</html>
