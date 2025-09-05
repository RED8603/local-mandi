<?php


require_once 'include/database.php';

ob_start();
?>
<!DOCTYPE HTML>
<html>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/login-01.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:31 GMT -->

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width" />
	<title>usoftland</title>
	<link rel="website Icon" href="images/favicon.png" type='png'>
	<link href="css/reset.css" rel="stylesheet" type="text/css">
	<link href="css/layout.css" rel="stylesheet" type="text/css">
	<link href="css/themes.css" rel="stylesheet" type="text/css">
	<link href="css/typography.css" rel="stylesheet" type="text/css">
	<link href="css/styles.css" rel="stylesheet" type="text/css">
	<link href="css/shCore.css" rel="stylesheet" type="text/css">
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css">
	<link href="css/jquery.jqplot.css" rel="stylesheet" type="text/css">
	<link href="css/jquery-ui-1.8.18.custom.css" rel="stylesheet" type="text/css">
	<link href="css/data-table.css" rel="stylesheet" type="text/css">
	<link href="css/form.css" rel="stylesheet" type="text/css">
	<link href="css/ui-elements.css" rel="stylesheet" type="text/css">
	<link href="css/wizard.css" rel="stylesheet" type="text/css">
	<link href="css/sprite.css" rel="stylesheet" type="text/css">
	<link href="css/gradient.css" rel="stylesheet" type="text/css">
	<!--[if IE 7]>
<link rel="stylesheet" type="text/css" href="css/ie/ie7.css" />
<![endif]-->
	<!--[if IE 8]>
<link rel="stylesheet" type="text/css" href="css/ie/ie8.css" />
<![endif]-->
	<!--[if IE 9]>
<link rel="stylesheet" type="text/css" href="css/ie/ie9.css" />
<![endif]-->
	<!-- Jquery -->
	<script src="js/jquery-1.7.1.min.js"></script>
	<script src="js/jquery-ui-1.8.18.custom.min.js"></script>
	<script src="js/jquery.ui.touch-punch.js"></script>
	<script src="js/chosen.jquery.js"></script>
	<script src="js/uniform.jquery.js"></script>
	<script src="js/bootstrap-dropdown.js"></script>
	<script src="js/bootstrap-colorpicker.js"></script>
	<script src="js/sticky.full.js"></script>
	<script src="js/jquery.noty.js"></script>
	<script src="js/selectToUISlider.jQuery.js"></script>
	<script src="js/fg.menu.js"></script>
	<script src="js/jquery.tagsinput.js"></script>
	<script src="js/jquery.cleditor.js"></script>
	<script src="js/jquery.tipsy.js"></script>
	<script src="js/jquery.peity.js"></script>
	<script src="js/jquery.simplemodal.js"></script>
	<script src="js/jquery.jBreadCrumb.1.1.js"></script>
	<script src="js/jquery.colorbox-min.js"></script>
	<script src="js/jquery.idTabs.min.js"></script>
	<script src="js/jquery.multiFieldExtender.min.js"></script>
	<script src="js/jquery.confirm.js"></script>
	<script src="js/elfinder.min.js"></script>
	<script src="js/accordion.jquery.js"></script>
	<script src="js/autogrow.jquery.js"></script>
	<script src="js/check-all.jquery.js"></script>
	<script src="js/data-table.jquery.js"></script>
	<script src="js/ZeroClipboard.js"></script>
	<script src="js/TableTools.min.js"></script>
	<script src="js/jeditable.jquery.js"></script>
	<script src="js/duallist.jquery.js"></script>
	<script src="js/easing.jquery.js"></script>
	<script src="js/full-calendar.jquery.js"></script>
	<script src="js/input-limiter.jquery.js"></script>
	<script src="js/inputmask.jquery.js"></script>
	<script src="js/iphone-style-checkbox.jquery.js"></script>
	<script src="js/meta-data.jquery.js"></script>
	<script src="js/quicksand.jquery.js"></script>
	<script src="js/raty.jquery.js"></script>
	<script src="js/smart-wizard.jquery.js"></script>
	<script src="js/stepy.jquery.js"></script>
	<script src="js/treeview.jquery.js"></script>
	<script src="js/ui-accordion.jquery.js"></script>
	<script src="js/vaidation.jquery.js"></script>
	<script src="js/mosaic.1.0.1.min.js"></script>
	<script src="js/jquery.collapse.js"></script>
	<script src="js/jquery.cookie.js"></script>
	<script src="js/jquery.autocomplete.min.js"></script>
	<script src="js/localdata.js"></script>
	<script src="js/excanvas.min.js"></script>
	<script src="js/jquery.jqplot.min.js"></script>
	<script src="js/chart-plugins/jqplot.dateAxisRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.cursor.min.js"></script>
	<script src="js/chart-plugins/jqplot.logAxisRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.canvasTextRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.canvasAxisTickRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.highlighter.min.js"></script>
	<script src="js/chart-plugins/jqplot.pieRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.barRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.categoryAxisRenderer.min.js"></script>
	<script src="js/chart-plugins/jqplot.pointLabels.min.js"></script>
	<script src="js/chart-plugins/jqplot.meterGaugeRenderer.min.js"></script>
	<script src="js/custom-scripts.js"></script>
	<script type="text/javascript">
	$(function() {
		$(window).resize(function() {
			$('.login_container').css({
				position: 'absolute',
				left: ($(window).width() - $('.login_container').outerWidth()) / 2,
				top: ($(window).height() - $('.login_container').outerHeight()) / 2
			});
		});
		// To initially run the function:
		$(window).resize();
	});
	</script>
	<SCRIPT TYPE="text/javascript">
	var message = "Sorry,Dear don't try it again may be its ";
	///////////////////////////////////
	function clickIE() {
		if (document.all) {
			(message);
			return false;
		}
	}

	function clickNS(e) {
		if (document.layers || (document.getElementById && !document.all)) {
			if (e.which == 2 || e.which == 3) {
				(message);
				return false;
			}
		}
	}
	if (document.layers) {
		document.captureEvents(Event.MOUSEDOWN);
		document.onmousedown = clickNS;
	} else {
		document.onmouseup = clickNS;
		document.oncontextmenu = clickIE;
	}
	document.oncontextmenu = new Function("return false")

	$(window).on('keydown', function(event) {
		if (event.keyCode == 123) {
			alert('Entered F12');
			return false;
		} else if (event.ctrlKey && event.shiftKey && event.keyCode == 73) {
			alert('Entered ctrl+shift+i')
			return false; //Prevent from ctrl+shift+i
		} else if (event.ctrlKey && event.keyCode == 73) {
			alert('Entered ctrl+shift+i')
			return false; //Prevent from ctrl+shift+i
		}
	});
	$(document).on("contextmenu", function(e) {
		alert('Right Click Not Allowed')
		e.preventDefault();
	});

	document.onkeydown = function(e) {
		if (e.ctrlKey &&
			(e.keyCode === 67 ||
				e.keyCode === 86 ||
				e.keyCode === 85 ||
				e.keyCode === 117)) {
			return false;
		} else {
			return true;
		}
	};
	$(document).keypress("u", function(e) {
		if (e.ctrlKey) {
			return false;
		} else {
			return true;
		}
	});
	</script>
</head>

<body id="theme-default" class="full_block">

	<div id="login_page">

		<div class="login_container">


			<div class="login_header blue_lgel">
				<ul class="login_branding">
					<li>
						<div class="logo_small">
							<h3>usoftland</h3>
						</div>
						<span class="">Welcome <?php echo $tital ?> </span>
					</li>
					<li class="right go_to"><a href="https://usoftland.com/" title="Go to Main Site" class="home">Go To
							Main Site</a></li>
				</ul>
			</div>

			<?php if (isset($_POST['btn'])) {
		  $email =$_POST['email'];
		  $pass = $_POST['pass'];
		  $sql1="SELECT * FROM user_penal where  username='$email' and pass ='$pass'";
		  $result1 = mysqli_query($con,$sql1);
		  $row1 =mysqli_fetch_assoc($result1);
		  if ($row1['username']==$email and $row1['pass']==$pass ) {
		    $_SESSION['username'] = $row1['username'];
		    $_SESSION['name'] = $row1['name'];
		    $_SESSION['status'] =$row1['status'];
		    $_SESSION['marka'] =$row1['marka'];

		    // echo $_SESSION['username'];
		    //  echo $_SESSION['name'];
		    //  echo  $_SESSION['status'] ;
		    header("location:index");
		  }else{
		    echo "<div class='login_invalid'>
					<span class='icon'></span>Invalid Username/Password
				</div>";
		  }
		}
		if (isset($_GET['action'])) {
	 echo "<div class='login_invalid'>
		 <span class='icon'></span> " .  $_GET['action'] 	 . " </div>";
		}
 ?>

			<form action="#" method="POST">
				<div class="login_form">
					<h3 class="blue_d">Login</h3>

					<ul>
						<li class="login_user">
							<input name="email" value="" type="text" placholder='Username'>
						</li>
						<li class="login_pass">
							<input name="pass" type="password" value="123456" placeholder="Password">
						</li>
					</ul>
				</div>
				<input class="login_btn blue_lgel" name="btn" value="Login" type="submit">
				<ul class="login_opt_link">
					<li><a href="forgot-pass.html">Forgot Password?</a></li>
					<li class="remember_me right">
						<input name="" class="rem_me" type="checkbox" value="checked">
						Remember Me
					</li>
				</ul>
			</form>
		</div>
	</div>
</body>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/login-01.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:32 GMT -->

</html>