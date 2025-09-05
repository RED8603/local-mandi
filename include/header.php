<?php
ob_start();
require_once 'database.php';
if (empty($_SESSION['status'] and $_SESSION['marka'] == $marka)) {
  header("location:login?action=Sorry your are not approved by Admin");
}
$userlogin=$_SESSION['username'];

date_default_timezone_set("Asia/Karachi");

?>
<!DOCTYPE HTML>
<html>

<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta name="viewport" content="width=device-width" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php if(isset($_GET['title'])){echo $_GET['title'];}else{echo "Usoftland";}; ?></title>
	<!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
	<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/fixedheader/3.1.9/js/dataTables.fixedHeader.min.js"></script>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>

	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />
	<link rel="stylesheet" type="text/css"
		href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
	<link rel="stylesheet" type="text/css"
		href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/css/bootstrap-tokenfield.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tokenfield/0.12.0/bootstrap-tokenfield.js"></script>

	<link rel="website Icon" href="images/favicon.png" type='png'>
	<link href="css/reset.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/clock.css" rel="stylesheet" type="text/css" media="screen">

	<link href="css/layout.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/themes.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/typography.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/styles.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/shCore.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/jquery.jqplot.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/jquery-ui-1.8.18.custom.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/data-table.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/form.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/ui-elements.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/wizard.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/sprite.css" rel="stylesheet" type="text/css" media="screen">
	<link href="css/gradient.css" rel="stylesheet" type="text/css" media="screen">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css" rel="stylesheet" />
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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


	<style>
	@font-face {
		font-family: 'JameelKhushkhatiRegular';
		src: url('fonts/a.ttf') format('truetype');
		font-weight: normal;
		font-style: normal;
	}

	.urdu {
		font-family: 'JameelKhushkhatiRegular';
		font-size: 20px;
		float: right;

	}

	.urdu2 {
		font-family: 'JameelKhushkhatiRegular';
		font-size: 20px;
	}

	.addrow {
		padding: 0px !important;
		width: 0px !important;
	}

	.addrow>input {
		font-size: 17px !important;
		background-color: bisque;
		padding: 0px !important;
		font-weight: bold;
	}


	/* font-size:30px;
font-family: 'Lateef' cursive; */
	/* font-family: 'jameel';
font-size:30px; */
	/* font-weight: normal;
font-style: normal; */
	/* } */
	abbr[title] {
		border-bottom: none !important;
		cursor: inherit !important;
		text-decoration: none !important;
	}

	input[readonly] {
		background: lightblue;
	}

	.label_intro {
		color: black !important;
		font-weight: 900;
	}

	input {
		font-weight: 800 !important;
		font-size: 20px !important;
	}
	</style>
</head>

<body id="theme-default" class="full_block">
	<div id="actionsBox" class="actionsBox">
		<div id="actionsBoxMenu" class="menu">
			<span id="cntBoxMenu">0</span>
			<a class="button box_action">Archive</a>
			<a class="button box_action">Delete</a>
			<a id="toggleBoxMenu" class="open"></a>
			<a id="closeBoxMenu" class="button t_close">X</a>
		</div>
		<div class="submenu">
			<a class="first box_action">Move...</a>
			<a class="box_action">Mark as read</a>
			<a class="box_action">Mark as unread</a>
			<a class="last box_action">Spam</a>
		</div>
	</div>
	<div id="left_bar">
		<div id="primary_nav" class="g_blue ">
			<ul style=''>
				<li><a href="index" title="Dashboard"><img src="images/bg1.png" class="img-fluid pull-xs-left"
							alt="..."></a></li>
				<li>
					<a href="sale-party?title=ایڈ نیو کسٹمر " class='urdu pt-2'
						style='color:white;font-size:25px;text-align:center;' target="_blank" title="New Customer">
						نیو کسٹمر</a>
				</li>
				<li>
					<a href="product?title=ایڈ%20نیو%20جنس" class='urdu pt-2'
						style='color:white;font-size:25px;text-align:center;' target="_blank" title="New Customer">
						نیو جنس</a>
				</li>
				<li>
					<a href="marft?title=ایڈ%20نیو%20معرفت" class='urdu pt-2'
						style='color:white;font-size:25px;text-align:center;' target="_blank" title="New Customer">
						نیو معرفت</a>
				</li>

				<li>
					<a href="createsalebil?title=سیل مال&salebill=ok" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>سیل مال </a>
				</li>
				<li>
					<a href="createsalebil?title=خرید بل&salemall=ok" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>خرید بل</a>
				</li>
				<!-- <li>
					<a href="createsalebil?title= کسٹمر خرید&khared=ok" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> کسٹمر خرید</a>
				</li> -->
				<li>
					<a href="viewmall?title=تمام%20بل" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>بل پرنٹ</a>
				</li>
				<li>
					<a href="salemall?title=بنام%20اگراھی" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> بنام گاہک</a>
				</li>
				<li>
					<a href="jinsdet?title=اسٹاک%20لیجر" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> مال کھاتہ</a>
				</li>

				<li><a href="logout" title="Logout"><span class="icon_block m_settings">Logout</span></a></li>
			</ul>
		</div>
		<div id="start_menu">
			<ul>
				<li class="jtop_menu">
					<div class="icon_block black_gel">
						<span class="start_icon">Quick Menu</span>
					</div>
					<ul class="black_gel">
						<li>
							<a href="logout"><span class="stats_icon lightbulb_sl">&nbsp;</span> لا گ آوٹ<span
									class="mnu_tline">Log Out</span></a>
						</li>
						<li><a href="dailybook"><span class="stats_icon bank_sl">&nbsp;</span>رو‍‍‍‍‍‍‍‍‍‍‍زنامچہ<span
									class="mnu_tline">Daily Book</span></a>
						</li>
						<li><a href="cash"><span class="stats_icon bank_sl">&nbsp;</span>کیش بک<span
									class="mnu_tline">Cash Book</span></a>
						</li>
						<li><a href="#"><span class="list-icon documents_b">&nbsp;</span>انوائس <span
									class="mnu_tline">Reports</span></a>
							<ul>
								<li><a href="party"><span class="list-icon money_b">&nbsp;</span>پارٹی لیجر <span
											class="mnu_tline">Party Ledger</span></a></li>
								<li><a href="salemall"><span class="list-icon graph_b">&nbsp;</span>سیل مال <span
											class="mnu_tline">Sale Male</span></a></li>
								<li><a href="jinsmallreport"><span class="list-icon graph_b">&nbsp;</span>سیل مال
										جنس<span class="mnu_tline">Jins Report</span></a></li>
								<li><a href="viewmall"><span class="list-icon graph_b">&nbsp;</span>سیل بل <span
											class="mnu_tline">Sale Bill</span></a></li>
								<li><a href="agrai"><span class="list-icon graph_b">&nbsp;</span>اگراہی <span
											class="mnu_tline">Agrai Reports</span></a></li>
								<li><a href="agsheet"><span class="list-icon graph_b">&nbsp;</span>اگراہی شیٹ<span
											class="mnu_tline">Daily Reciver Agrai </span></a></li>
								<li><a href="bal"><span class="list-icon graph_b">&nbsp;</span>بیلنس شیٹ <span
											class="mnu_tline">Balance Report</span></a></li>

							</ul>
						</li>
						<li><a href="#"><span class="list-icon users_b">&nbsp;</span>نیو کیش لین دین<span
									class="mnu_tline">New Cash</span></a>
							<ul>
								<li><a href="cradit"><span class="list-icon money_b">&nbsp;</span>جمع رقم <span
											class="mnu_tline">New Credit</span></a></li>
								<li><a href="debit"><span class="list-icon user_2_b">&nbsp;</span>بنام رقم <span
											class="mnu_tline">New Debit</span></a></li>
								<li><a href="reciv"><span class="list-icon user_2_b">&nbsp;</span>اگراہی<span
											class="mnu_tline">New Agrai Debit</span></a></li>
							</ul>
						</li>
						<li><a href="#"><span class="list-icon users_b">&nbsp;</span>نیو نام<span class="mnu_tline">New
									Accounts</span></a>
							<ul>
								<li><a href="product"><span class="list-icon money_b">&nbsp;</span>نیو جنس<span
											class="mnu_tline">New product</span></a></li>
								<li><a href="sale-part"><span class="list-icon user_2_b">&nbsp;</span>ایڈ نیو کسٹمر<span
											class="mnu_tline">Add New Customer</span></a></li>
								<li><a href="marft"><span class="list-icon user_2_b">&nbsp;</span>معرفت<span
											class="mnu_tline">Add New Refrence</span></a></li>
								<li><a href="updatecus"><span class="list-icon user_2_b">&nbsp;</span>update<span
											class="mnu_tline">Update All Customer</span></a></li>
							</ul>
						</li>
					</ul>
				</li>
			</ul>
		</div>


		</li>
		</ul>
	</div>
	<div id="right_bar">
		<div id="primary_nav" class="g_blue ">
			<ul style=''>
				<li><a href="index" title="Dashboard"><img src="images/bg1.png" class="img-fluid pull-xs-left"
							alt="..."></a></li>

				<li>
					<a href="debit?title=بنام" class='urdu pt-2 ' style='color:white;font-size:25px;text-align:center;'>
						بنام رقم </a>
				</li>
				<li>
					<a href="cradit?title=جمع رقم" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>جمع رقم</a>
				</li>
				<li><a href="reciv?title=جمع اگراھی " class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>وصولی رقم </a></li>
				<li><a href="agrai?title=اگراھی شیٹ" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>شیٹ </a></li>
				<li>
					<a href="cash?title=کیش بک" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'>کیش بک</a>
				</li>
				<li>
					<a href="dailybook?title=روزنامچہ" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> رو‍‍‍‍‍‍‍‍‍‍‍زنامچہ</a>
				</li>
				<li>
					<a href="bal?title=بیلنس%20شیٹ" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> بیلنس </a>
				</li>
				<li>
					<a href="party?title=پارٹی%20لیجر" class='urdu pt-2 '
						style='color:white;font-size:25px;text-align:center;'> کھاتہ پارٹی </a>
				</li>
			</ul>
		</div>



		</li>
		</ul>
	</div>

	<div class="grid_container">
		<div class="grid_10 full_block" style='background-color:#b8daff;'>