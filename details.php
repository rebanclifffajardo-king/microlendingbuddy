<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Micro-Lending Buddy</title>
	<link href="css/bootstrap.min.css" rel="stylesheet">
	<link href="css/font-awesome.min.css" rel="stylesheet">
	<link href="css/datepicker3.css" rel="stylesheet">
	<link href="css/styles.css" rel="stylesheet">
	
	<!--Custom Font-->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">
	<!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
	<link rel="stylesheet" href="datatables/dataTables.bootstrap.css">
</head>
<body>
	<nav class="navbar navbar-custom navbar-fixed-top" role="navigation">
		<div class="container-fluid">
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#sidebar-collapse"><span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span></button>
				<a class="navbar-brand" href="#"><span>Micro-Lending Buddy</span> App</a>
				 
			</div>
		</div><!-- /.container-fluid -->
	</nav>
	<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
		<div class="profile-sidebar">
			<div class="profile-userpic">
				<img src="http://placehold.it/50/30a5ff/fff" class="img-responsive" alt="">
			</div>
			<div class="profile-usertitle">
				<div class="profile-usertitle-name">Administrator</div>
				<div class="profile-usertitle-status"><span class="indicator label-success"></span>Online</div>
			</div>
			<div class="clear"></div>
		</div>
		<div class="divider"></div>
		 
		<ul class="nav menu">
		<li class="active"><a href="index.html"><em class="fa fa-address-card-o">&nbsp;</em> Verification</a></li>
				<li><a href="accounts.html"><em class="fa fa-users">&nbsp;</em>Admin Accounts</a></li>
				<li ><a href="settings.html"><em class="fa fa-cogs">&nbsp;</em> Settings</a></li>
		 
			<!--<li><a href="parents.html"><em class="fa fa-users">&nbsp;</em> Parents</a></li>
			<li><a href="teachers.html"><em class="fa fa-user-secret">&nbsp;</em> Teachers</a></li>
			<!--	<li><a href="groups.html"><em class="fa fa-user-circle-o">&nbsp;</em> Groups</a></li>
		<li><a href="setting.html"><em class="fa fa-cogs">&nbsp;</em> Settings</a></li>
			 -->
			<li><a href="login/index.html"><em class="fa fa-close">&nbsp;</em> Logout</a></li>
		</ul>
	</div><!--/.sidebar-->
		
	<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
		<div class="row">
			<ol class="breadcrumb">
				<li><a href="#">
					<em class="fa fa-home"></em>
				</a></li>
				<li class="active">Accounts</li>
			</ol>
		</div><!--/.row-->
		
		<div class="row">
			<div class="col-lg-12">
				<h1 class="page-header">
<?php
$myID = $_GET['id'];
$myName = $_GET['name'];
echo $myName;
?>
</h1>
			</div>
		</div><!--/.row-->
		<div id="confirmModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
								<div class="modal-dialog">
								<div class="modal-content">
								<form class="form">
								<div class="modal-header">
								<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
								<h4>Confirmation</h4>
							
								</div>
								<div class="modal-body">
									 <h4>
									<div class="col-sm-12">
									Are you sure do you want to <span id="statustxt"> </span> this account?
									</div>	
									</h4>
									<br/><br/><br/>
								</div>
								<div class="modal-footer">
							

								<button type='button' id='confirmbtn' class='btn btn-lg btn-success'> CONFIRM </button>
								</div>
								</form>
								</div>
								</div>
								</div>
			<div class="row">
		<div class="col-sm-12">
	
		<div class="panel panel-container">
		
		<table id="accountsData"  class="table table-bordered table-striped" data-role="datatable" data-searching="true">
					<legend><h3>Identification</h3></legend>
						<thead>
					<tr>
				
					<th>Identification 1</th>
					<th>Identification 2</th>
					<th>Identification 3</th>
		 <th>Status</th>
					</tr>
					</thead>
  
		</table>	
		 
			</div>
		</div>
			<div class="col-sm-12">
	
		<div class="panel panel-container">
			<div class="col-md-12">
				<div class="panel panel-info">
					<div class="panel-heading">Personal Details</div>
					<div class="panel-body">
						<div class="col-md-6">
								<div class="form-group has-success">
									<label>Name</label>
									<input class="form-control" name="name" id="name" readonly>
							   </div>
							   <div class="form-group has-success">
									<label>Address</label>
									<input class="form-control" name="address" id="address" readonly>
							   </div>
							      <div class="form-group has-success">
									<label>Birthdate</label>
									<input class="form-control" name="birthdate" id="birthdate" readonly>
							   </div>
							      <div class="form-group has-success">
									<label>Contact Number</label>
									<input class="form-control" name="contact" id="contact" readonly>
							   </div>
							      <div class="form-group has-success">
									<label>Gender</label>
									<input class="form-control" name="gender" id="gender" readonly>
							   </div>
						</div>	 
								<div class="col-md-6"> 		
								   <div class="form-group has-success">
									<label>Profile Picture</label>
										<img src="http://placehold.it/50/30a5ff/fff" id="profpic" class="img-responsive" alt="">
								
							   </div>
							</div>	
					</div>
				</div>
			</div>
		 
		 
					
			</div>
		</div>
	  </div>
	</div>	<!--/.main-->
	
	<script src="js/jquery-1.11.1.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/chart.min.js"></script>
	<script src="js/chart-data.js"></script>
	<script src="js/easypiechart.js"></script>
	<script src="js/easypiechart-data.js"></script>
	<script src="js/bootstrap-datepicker.js"></script>
	<script src="js/custom.js"></script>
	<script>
		window.onload = function () {
	var chart1 = document.getElementById("line-chart").getContext("2d");
	window.myLine = new Chart(chart1).Line(lineChartData, {
	responsive: true,
	scaleLineColor: "rgba(0,0,0,.2)",
	scaleGridLineColor: "rgba(0,0,0,.05)",
	scaleFontColor: "#c5c7cc"
	});
};
	</script>
	<script src="https://www.gstatic.com/firebasejs/4.9.0/firebase.js"></script>
<script>
  // Initialize Firebase
  var config = {
    apiKey: "AIzaSyAOG0zI3zxmCzt6YY9ekoX9lEwJMcZu6Gk",
    authDomain: "microlendingbuddy-43123.firebaseapp.com",
    databaseURL: "https://microlendingbuddy-43123.firebaseio.com",
    projectId: "microlendingbuddy-43123",
    storageBucket: "microlendingbuddy-43123.appspot.com",
    messagingSenderId: "314893135866"
  };
  firebase.initializeApp(config);
</script>		
	<script type="text/javascript">
	$(function() {
	
firebase.auth().onAuthStateChanged(function(user) {
	var status_sel ="verified";
    var currentuser_ = "<?php echo $myID ?>";
  if (user) {
	  

  /* student */
  var table = $('#accountsData').DataTable();
  var database = firebase.database().ref('Verification/'+currentuser_);
   database.on('value', function(snapshot){
        if(snapshot.exists()){
			table.clear();
            var content = '';
			var status =snapshot.val().status;
			var key =currentuser_;
			var statusHTML ="<td style='text-align:center;'><button type='button' class='btn btn-xs btn-success'> VERIFIED </button></td>";
				if(status=="verified")statusHTML ="<td style='text-align:center;'><button type='button' class='btn btn-xs btn-success'> VERIFIED </button></td>";
				if(status=="declined")statusHTML ="<td style='text-align:center;'><button type='button' class='btn btn-xs btn-danger'> DECLINED </button></td>";
				if(status=="pending")statusHTML =
				"<td style='text-align:center;'><button type='button' id='acceptbtn' class='btn btn-lg btn-success'> ACCEPT </button>  &nbsp;&nbsp;&nbsp;&nbsp;<button type='button'  id='declinebtn' class='btn btn-lg btn-danger'> DECLINE </button> </td>";
				
				
			table.row.add( $(
				"<tr>"+
				"<td><img src='"+snapshot.val().validid+"'  width='250px' height='250px' alt=''></td>"+
				"<td><img src='"+snapshot.val().selfie+"' width='250px' height='250px' alt=''></td>"+
				"<td><img src='"+snapshot.val().selfie1+"'  width='250px' height='250px' alt=''></td>"+
				statusHTML+
				 "</tr>"
				)[0] ).draw();
          
     
        }
    }); 
	 
	  var database = firebase.database().ref('Profile/'+currentuser_);
   database.on('value', function(snapshot){
        if(snapshot.exists()){
            var content = '';

			$('#name').val(snapshot.val().name);
			$('#address').val(snapshot.val().address);
			$('#birthdate').val(snapshot.val().bdate);
     	    $('#contact').val(snapshot.val().contact);
			$('#gender').val(snapshot.val().gender);
			$('#profpic').val(snapshot.val().address);
			$('#profpic').attr('src',snapshot.val().image);
        }
    }); 
	




	
  }  else {
    window.location="login/index.html";
  }
  

$(document).on('click', '#acceptbtn', function () {
		$("#statustxt").text("ACCEPT");
		$("#confirmbtn").html('ACCEPT');
		$("#confirmbtn").attr("class","btn btn-lg btn-success");
		status_sel="verified";
    	$('#confirmModal').modal('show');
  	});
	
	
$(document).on('click', '#declinebtn', function () {
		$("#statustxt").text("DECLINE");
		$("#confirmbtn").html('DECLINE');
		$("#confirmbtn").attr("class","btn btn-lg btn-danger");
		status_sel="declined";
    	$('#confirmModal').modal('show');
  	});

	$(document).on('click', '#confirmbtn', function () {
	  
    	$('#confirmModal').modal('hide');
		
		 
			// var database = firebase.database().ref('Verification/'+currentuser_);
			firebase.database().ref('Verification/'+currentuser_).update({ status: status_sel });
  	});  
  
});

	});

	</script>
	<script src="datatables/jquery.dataTables.min.js"></script>
<script src="datatables/dataTables.bootstrap.min.js"></script>
<script type="text/javascript">
$('#accountsData').DataTable({
   	"paging": true,
      "lengthChange": true,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false
   });
</script>
</body>
</html>