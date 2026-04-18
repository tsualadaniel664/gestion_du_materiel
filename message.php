<?php
	
	if(isset($_GET['msg']))
		$msg=$_GET['msg'];
	else
		$msg="";
	
	if(isset($_GET['color']))
		$color=$_GET['color'];
	else
		$color="v";
	
	if(isset($_GET['url']))
		$url=$_GET['url'];
	else
		$url=$_SERVER['HTTP_REFERER'];
		
	if($color=="v")
		$alerte='alert alert-success';
	elseif($color=="r")
		$alerte='alert alert-danger';
	elseif($color=="y")
		$alerte='alert alert-warning';
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8"/>
		<title> Les messages </title> 
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css">
		<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->
		<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->

		<style>
			body{
				font-family: 'Times New Roman', Times, serif;
				/* text-transform: uppercase; */
               background: linear-gradient(135deg, #71b7e6, #9b59b6);
			   background-size: cover;
			   background-attachment: fixed;
			}
			.one{
    height: 150px;
    width: 55%;
    border-radius: 50px;
    margin: 13px 50px 31px 20px;
    box-shadow: 0px 0px 8px 8px #ccc;
	text-align: center;
}
.one{
    margin-top: 122px;
    margin-left:300px;
}
h2{
	text-align: center;
}
	.container{
		margin-top: 122px;
		margin-left:300px
	}		
		</style>
	</head>
		
	<body>
	<br><br><br>
		<div class="container col-md-6 col-md-offset-3">
			
			<div class="<?php echo $alerte ?>" id="one">
				<h2>
					<?php
						echo $msg;
						header("refresh:2;url=$url");
					?>
				</h2>
			</div>
			
		</div>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
	</body>
</html>