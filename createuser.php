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
	 
		
	<div class="col-sm-12">
		 
		
	 
			<div class="row">
	 
		<div class="col-sm-6 col-sm-offset-3">
	<div class="panel panel-success text-center panel-relative">
      <div class="panel-heading" style="background-color: #FEC528;font-size: 40px;"><b>VERIFICATION COMPLETE</b></div>
      <div class="panel-body"><h4><b>You successfully verified your account. You may now sign in your account.</b></h4>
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
<?php
$email = $_GET['email'];
$password = $_GET['password'];
$name = $_GET['name'];
?>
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
	var email = "<?php echo $email ?>";
	var password = "<?php echo $password ?>";
	var name = "<?php echo $name ?>";
	
 
if(email && password){
var rate=5.0;
var rate1=5.0;
    firebase.auth().createUserWithEmailAndPassword(email,password).then(function(user){
    //    console.log('everything went fine');
      //  console.log('user object:' + user);
        //you can save the user data here.
			
				var userVal = user.uid;
			
					firebase.database().ref('Users/' + userVal).set({
					email: email,
					name: name,
					password : password
					});
					firebase.database().ref('DefaultInterest/' + userVal).set({
					rate: rate,
					rate1: rate1
					});
					 
		
    }).catch(function(error) {
        console.log('there was an error');
        var errorCode = error.code;
        var errorMessage = error.message;
        console.log(errorCode + ' - ' + errorMessage);
    });

} else {
    console.log('fill in both fields');
}  
 
});

	</script>
	<script src="datatables/jquery.dataTables.min.js"></script>
<script src="datatables/dataTables.bootstrap.min.js"></script>
 
</body>
</html>