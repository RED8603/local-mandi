<?php
require_once 'include/header.php';
require_once 'include/database.php';
$inv_pro =1;
$pro_query = "SELECT 	code_inv FROM stockin ORDER by 	code_inv  ASC";
$select_pro = mysqli_query($con, $pro_query);
while ( $pro_row = mysqli_fetch_assoc($select_pro)) {
$inv_pro =$pro_row['code_inv'];
$inv_pro++;
};
if(isset($_GET['salebill'])){
	$status ='salebill';
}elseif ($_GET['salemall']) {
	$status ='salemall';
}elseif ($_GET['khared']){
	$status ='khared';
}


?>

<form action="createsalebill" method="get">
	<input type="hidden" name="<?php if(isset($_GET['salebill'])){
	echo 'salebill';
}elseif ($_GET['salemall']) {
	echo 'salemall';
}elseif ($_GET['khared']){
		echo 'khared';
} ?>" value='ok' id="">
	<input type="number" name='editid' placeholder='search bill'>

	<button style='border:none;' type="submit">🔎</button>
</form>
<form action="#" method="post" dir="rtl" class="form_container p-0 m-0">
	<fieldset class="p-0 m-0">
		<legend class="urdu" style='font-size:17px;'>مال فروخت کھاتہ
			<?php if(isset($_GET['action'])){
// echo $_GET['done'];
echo $_GET['action'];
} ?>

		</legend>


		<?php

if (isset($_GET['editid'])) {
$editid =$_GET['editid'];
$proedit = "SELECT * FROM stockin  where code_inv=$editid";
$seledit= mysqli_query($con, $proedit);
$rowedit = mysqli_fetch_assoc($seledit);
$rowedit['code_inv'];
} 

?>
		<div class="row " style='margin-right:5px;clear:both;'>
			<div class="col-md-12 col-sm-6 ">

				<div class="form-row">
					<div class="form-group  col-sm-1">
						<span class="urdu" style='font-size:25px;'>انوائس </span>
						<input type="hidden" name="editid" id='editidupdate'
							value="<?php if (isset($_GET['editid'])) {echo $editid; }?>">
						<input style='font-size:16px;' name="inv"
							<?php if ($_SESSION['status']!=='owner'){echo "readonly";}?> required type="text" id="pinv"
							value="<?php if (isset($_GET['editid'])) {echo $editid; }else{ echo $inv_pro ;}?>" />
					</div>
					<div class="form-group  col-sm-1">
						<span class="urdu" style='font-size:25px;'>تاریخ</span>
						<input name="date" style='font-size:16px;' class="datepicker"
							onfocusout="fetch_item_data();perc();mazdori();karaya();munshi();market();sumexptotal();sumexpsumgrandtotal();"
							required id="stockdate" type="text" value="<?php
if (isset($_GET['editid'])) {
$original_date =$rowedit['stockdate'];
$timestamp = strtotime($original_date);
echo $new_date = date("d-m-Y", $timestamp);
}else{
$original_date = date('Y-m-d');
$timestamp = strtotime($original_date);
$new_date = date("d-m-Y", $timestamp);
echo $new_date;
}
?>" />
					</div>

					<div class="form-group  col-sm-2 <?php  if(isset($_GET['khared'])){ echo 'd-none';} ?>">
						<span class="urdu" style='font-size:25px;' id='unameb'>
							<?php if(isset($_GET['editid'])){  $codeb =$rowedit['party_code'];
$pname= "SELECT * FROM sale_party where cus_id='$codeb'  ";
$selname = mysqli_query($con, $pname);
$rowname = mysqli_fetch_assoc($selname);
echo $rowname['cus_uname'];
}else{echo "  نام کھاتہ";} ;?></span>
						<input name="code_pur" id="party_code" list='part' autofocus class="urdu"
							style='font-size:16px;' required
							onkeyup="perc();mazdori();karaya();munshi();market();sumexptotal();sumexpsumgrandtotal();recalfun();"
							value="<?php if (isset($_GET['editid']) && !isset($_GET['khared'])) {echo $rowedit['party_code']; }  if(isset($_GET['khared'])){ echo '4011';}?>"
							type="text" />
					</div>

					
					<div class="form-group  col-sm-2 <?php  if(isset($_GET['salemall'])){ echo 'd-none';} ?>">
						<span class="urdu" style='font-size:25px;'>معرفت</span>
						<input name="mname" style='font-size:16px;' class="urdu" list="marfat"
							onkeyup="arabicValue(marfat_id)" id="marfat_id"
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['mname']; } ;?>" type="text" />
					</div>
					<datalist id="marfat">

					</datalist>
					<div class="form-group  col-sm-1">
						<span class="urdu" style='font-size:25px;' id='juname'><?php if(isset($_GET['editid'])){  $codej =$rowedit['ujins'];
$jname= "SELECT * FROM product where code_product=$codej  ";
$seljname = mysqli_query($con,$jname);
$rowjname = mysqli_fetch_assoc($seljname);
echo $rowjname['uname'];
}else{echo "جنس";} ;?></span>
						<input name="jins" class="urdu" style='font-size:16px;' id="jins_code"
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['ujins']; } ;?>" list="jinsss"
							type="text" />
					</div>


					<div class="form-group  col-sm-1 <?php  if(isset($_GET['salemall'])){ echo 'd-none';} ?>">
						<span class=" urdu" style='font-size:25px;'>مارکہ</span>
						<input name="marka" list="marka_list" class="" id="markain" style='font-size:16px;'
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['marka']; } ;?>" type="text" />
					</div>

					<datalist id="marka_list">
						<?php
$marka_query = "SELECT marka FROM stockin group by marka";
$select_marka = mysqli_query($con,$marka_query);
while ($marka_row = mysqli_fetch_assoc($select_marka)) {
?>
						<option value="<?php echo $marka_row['marka'] ?>">
							<?php echo $marka_row['marka'] ?></option>
						<?php } ?>
					</datalist>
					<div class="form-group  col-sm-1 ">
						<span class="  urdu" style='font-size:25px; '> کل نگ</span>
						<input name="nag" class="" style='font-size:16px;' id="tsumnag"
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['nag_party']; } ;?>" type="text" />
					</div>
					<?php  if(isset($_GET['salemall'])){ ?>
					<div class="form-group  col-sm-1 ">
						<span class="  urdu" style='font-size:25px; '>  خرید ریٹ</span>
						<input name="buyrate" class="" onkeyup='addvalue()' style='font-size:16px;' id="buyrate"
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['buyrate']; } ;?>" type="text" />
					</div>
					<div class="form-group  col-sm-1 ">
						<span class="  urdu" style='font-size:25px; '>   کل جمع  رقم </span>
						<input name="buyamo" class="" style='font-size:16px;' id="buyamo"
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['buyamo']; } ;?>" type="text" />
					</div>
					<?php } ?>
					<div class="form-group  col-sm-1 <?php  if(isset($_GET['salemall'])){ echo 'd-none';} ?>">
						<span class="  urdu" style='font-size:25px;'>گاڈی نمبر</span>
						<input name="vno" class="" id="vahin" style='font-size:16px;'
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['vehical']; } ;?>" type="text" />
					</div>
					<div class="form-group  col-sm-1 <?php  if(isset($_GET['salemall'])){ echo 'd-none';} ?>">
						<span class="urdu" style='font-size:25px;'>شراکت دار</span>
						<input name="patner" class="" id="patner" style='font-size:16px;' list='part' 
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['patner']; } ;?>" type="text" />
					</div>
					<div class="form-group  col-sm-1 <?php  if(isset($_GET['salemall'])){ echo 'd-none';} ?>">
						<span class="urdu" style='font-size:25px;'> واپسی کمیشن</span>
						<input name="bcam" class="" id="bcam" style='font-size:16px;' 
							value="<?php if (isset($_GET['editid'])){ echo $rowedit['bcam']; } ;?>" type="text" />
					</div>
					<datalist id="part">
						<?php
$pro_query1 = "SELECT * FROM sale_party where status='PURCHASE' ";
$select_pro1 = mysqli_query($con, $pro_query1);
while ($pro_row1 = mysqli_fetch_assoc($select_pro1)) {
?>
						<option value="<?php echo $pro_row1['cus_id'] ?>">
							<?php echo $pro_row1['cus_name'] ?><?php echo $pro_row1['cus_uname'] ?>
						</option>
						<?php } ?>
					</datalist>
					<?php
if (isset($_GET['editid'])){
$idexp =$_GET['editid'];
$exp = "SELECT * FROM exp where purid='$idexp' ";
$selexp = mysqli_query($con,$exp);
$chalexp = mysqli_fetch_assoc($selexp);
;} ?>


				</div>

			</div>
			<div class="<?php if(isset($_GET['salemall'])){ echo 'col-lg-12 col-md-12 col-sm-12 ';}else {echo 'col-lg-10 col-md-6 col-sm-6 ';}?>">
				<div class="form-row">
					<div class="form-group  col-sm-2">
						<span class="urdu" style='font-size:25px;'>تاریخ</span>
						<input class="" id="cdate" name="cdate" autocomplete="off" style='font-size:16px;' value="<?php
$original_date = date('Y-m-d');
// Creating timestamp from given date
$timestamp = strtotime($original_date);
// Creating new date format from that timestamp
$new_date = date("d-m-Y", $timestamp);
echo $new_date; // Outputs: 31-03-2019
?>" type="text" />
					</div>
					<div class="form-group  col-sm-3  ">
						<input type="hidden" name='bilstatus' id='bilstatus'
							value='<?php if(isset($_GET['salemall'])){echo 2;}; if(isset($_GET['salebill'])){echo 1;}  if(isset($_GET['khared'])){echo 3;}?>'>
						<input type="hidden" id='chide' name="" value="">
						<span class="urdu" style='font-size:25px;' id="urduname">نام</span>
						<input class="" name="cname" list="list" id="cname" autocomplete="off" style='font-size:16px;'
							value="" type="text" />
					</div>
					
					<div class="form-group  col-sm-1">
						<span class=" urdu" style='font-size:25px;'>نگ</span>
						<input class="" name="cnug" style='font-size:16px;' id="cnug"
							onfocusout="creteamo();sumexptotal();sumexpsumgrandtotal();" value="" type="text" />
					</div>
					<div class="form-group  col-sm-1">
						<span class="urdu" style='font-size:25px;'>ریٹ</span>
						<input class="" name="crate" style='font-size:16px;' autocomplete="off" onkeyup="creteamo();"
							id="crate" value="" type="text" />
					</div>
					<div class="form-group  col-sm-2 d-none">
						<span class="urdu" style='font-size:25px;'>جنس</span>
						<input class="" list='jinsss' name="jins2" style='font-size:16px;' autocomplete="off" id="jins2"
							value="" type="text" />
					</div>
					<datalist id="jinsss">
						<?php
$jisn_query = "SELECT * FROM product ";
$select_jins = mysqli_query($con,$jisn_query);
while ($jins_row = mysqli_fetch_assoc($select_jins)) {
?>
						<option value="<?php echo $jins_row['uname'] ?>">
							<?php echo $jins_row['ename'] ?> <?php echo $jins_row['code_product'] ?>
						</option>
						<?php } ?>
					</datalist>


					<div class="form-group  col-sm-1 ">
						<span class="  urdu" style='font-size:25px;'>لگانا</span>
						<input class="" style='font-size:16px;' name="claga" id="claga" 
							value="<?php if(isset($_GET['salemall'])){echo 0;}else{echo 20;}?>" type="text" />
					</div>

					<div class="form-group  col-sm-1 d-none">
						<span class="  urdu" style='font-size:25px;'>بپاری ریٹ</span>
						<input class="" style='font-size:16px;' name="c2rate" id="c2rate" value="0" type="text" />
					</div>
					<div class="form-group  col-sm-2">
						<span class="  urdu" style='font-size:25px;'>ٹوٹل رقم</span>
						<input class="" style='font-size:16px;' name="camo" id="camo" readonly value="0"
							onkeyup='rateavrg()' type="text" />
					</div>
					<div class="form-group  col-sm-1">
						<button class="btn btn-success"
							onclick="addc();perc();mazdori();karaya();munshi();market();sumexptotal();sumexpsumgrandtotal();"
							type="button" name="button">+</button>
					</div>
					<div class="form-group  col-sm-12 scroll-container" style="height: 250px; overflow-y: scroll;  ">
						<table class="table table-sm" style='margin:0px;table-layout:fixed;'>
							<thead>

							<tbody id="ctable">
								<?php if (isset($_GET['editid'])){
$idch =$_GET['editid'];
$srid=500;
$tlaga = 0 ;
$tsnug = 0 ;
$ttamo = 0 ;
$challan = "SELECT * FROM stock_out where purch_inv='$idch' ";
$selchallan = mysqli_query($con,$challan);
while ($challanrow = mysqli_fetch_assoc($selchallan)) {
?>
								<tr>
									<td class='addrow '
										contentEditable='true'> <input id='cdate<?php echo $srid ; ?>'
											class='form-control cdate' style='font-size:16px;width:120px;' type="text"
											value="<?php echo $challanrow['s_outdate']; ?>"> </td>
									<td class='addrow '
										contentEditable='true'>

										<input id='cname<?php echo $srid ; ?>' class='form-control cname'
											style='font-size:16px;width:60px;' type="text" name="cname[]"
											value="<?php echo $saname = $challanrow['pname']; ?>">
									</td>
									<td class='addrow '
										contentEditable='true'>
										<input id='urduname<?php echo $srid ;?>' class='form-control urduname'
											style='font-size:16px;width:180px;' type="text" name="urduname[]" value="<?php
$pnamesale ="SELECT * FROM sale_party  where cus_id=$saname";
$selname = mysqli_query($con, $pnamesale);
$namesale= mysqli_fetch_assoc($selname);
echo $namesale['cus_uname'];   ?>">
									</td>
									<td class='addrow' contentEditable='true'><input id='cnug<?php echo $srid ;?>'
											class='form-control cnug' style='font-size:16px;width:50px;'
											onkeyup='creteamo2(<?php echo $srid ;?>);recalfun();sumexptotal();sumexpsumgrandtotal();'
											type="text" name="cnug[]"
											value="<?php echo $snug = $challanrow['sale_nug'];  ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='crate<?php echo $srid ;?>'
											class='form-control crate' style='font-size:16px;width:80px;'
											onkeyup='creteamo2(<?php echo $srid ;?>);recalfun();sumexptotal();sumexpsumgrandtotal();'
											type="text" name="crate[]" value="<?php echo $challanrow['rateee']; ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='jins2<?php echo $srid ;?>'
											class='form-control jins2' style='font-size:16px;width:80px;' type="text"
											name="jins2[]" value="<?php echo $challanrow['ujins']; ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='claga<?php echo $srid ;?>'
											class='form-control claga' style='font-size:16px;width:50px;' type="text"
											onkeyup='creteamo2(<?php echo $srid ;?>);recalfun();sumexptotal();sumexpsumgrandtotal();'
											name="claga[]"
											value="<?php echo $challanrow['laagana']  ; $laga = $challanrow['sale_nug']  * $challanrow['laagana'] ;   ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='c2rate<?php echo $srid ;?>'
											class='form-control c2rate' style='font-size:16px;width:100px;' type="text"
											onkeyup='creteamo2(<?php echo $srid ;?>);recalfun();sumexptotal();sumexpsumgrandtotal();'
											name="c2rate[]" value="<?php echo $challanrow['diff_kata']; ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='khamamo<?php echo $srid ;?>'
											class='form-control khamamo' style='font-size:16px;width:110px;' type="text"
											name="khamamo[]" value="<?php
											if($challanrow['diff_kata']==0){$ratek = $challanrow['rateee'];}else{$ratek =$challanrow['diff_kata'];} 
											 echo  $tamo= $challanrow['sale_nug'] * ($ratek); ?>">
									</td>
									<td class='addrow' contentEditable='true'> <input id='camo<?php echo $srid ;?>'
											class='form-control camo' style='font-size:16px;width:110px;' type="text"
											name="camo[]"
											value="<?php echo  $challanrow['sale_nug'] * ( $challanrow['rateee'] + $challanrow['laagana'] ); ?>">
									</td>

									<td class='addrow d-none' contentEditable='true'> <input
											id='difamo<?php echo $srid ;?>' class='form-control difamo'
											style='font-size:16px;width:110px;' type="text" name="difamo[]"
											value="<?php if($challanrow['diff_kata']!=0){ echo ($challanrow['sale_nug'] *  $challanrow['rateee']) - ($challanrow['sale_nug'] *  $challanrow['diff_kata']) ; }; ?>">
									</td>
									<td class='addrow' contentEditable='true'> <button type="button"
											onclick="delnug(<?php echo$snug;?>);dellaga(<?php echo$laga;?>);delkhamamo(<?php echo$tamo;?>);delrow(this);"
											class="btn btn-danger" name="button">X</button> </td>

								</tr>
								<?php
$tsnug +=$snug;
$tlaga +=$laga;
$ttamo +=$tamo ;
$srid++;
}

} ;?>
							</tbody>

						</table>
					</div>
					<div class="form-group col-sm-12">
						<div class="form_grid_2">
							<span class="urdu">کل نگ </span>
							<input name="snug" readonly id="salenugsum"
								value="<?php if (isset($_GET['editid'])){ echo $tsnug; } ;?>" type="text" value="0">
							<input type="hidden" name="" id='hidenug'
								value="<?php if (isset($_GET['editid'])){ echo $tsnug; } ;?>">
						</div>

						<div class="form_grid_2">
							<span class="urdu">خام رقم </span>
							<input type="text" name="tsumamount" readonly id="tsumamount"
								value="<?php if (isset($_GET['editid'])){ echo $ttamo ; } ;?>">
							<input type="hidden" name="" id='hidekhamo'
								value="<?php if (isset($_GET['editid'])){ echo $ttamo; } ;?>">
						</div>
						<div class="form_grid_2">
							<span class="urdu">کل خرچہ</span>
							<input type="text" name="texpvalue" readonly id="texpvalue" value="0">


						</div>

						<div class="form_grid_2">
							<span class="urdu">صافی رقم </span>
							<input type="text" name="safiamo" readonly id="sumexptotalvalue"
								value="<?php if (isset($_GET['editid'])){ echo abs($rowedit['saleamountexp']); }else{echo 0 ;} ;?>">
						</div>

						<div class="form_grid_1">
							<span class="urdu">لگانا </span>
							<input name="lgana" readonly id="tsumamountlagana" type="text"
								value="<?php if (isset($_GET['editid'])){ echo $tlaga; } ;?>">
							<input type="hidden" name="" id='hidelagana'
								value="<?php if (isset($_GET['editid'])){ echo $tlaga; } ;?>">

						</div>
						<div class="form_grid_1">
							<span class="urdu">ڈیفرنس کھاتہ </span>
							<input name="lgana" readonly id="diffamo" type="text" readonly
								value="<?php if (isset($_GET['editid'])){ echo $diffamo; } ;?>">


						</div>
						<div class="form_grid_2">
							<span class="urdu"> اوسط </span>
							<input type="text" name="" id='avrg' readonly
								value="<?php if (isset($_GET['editid'])){ echo $diffamo; } ;?>">

						</div>
						<div class="form_grid_2">
							<input class="btn btn-warning urdu" value='بیجک نامکمل کریں Alt + n' accesskey="n"
								id='pending'
								type='<?php if(isset($_GET['khared'])){echo 'hidden';}else{echo'button';}?>'>

						</div>

					</div>
				</div>
			</div>
			<div class="col-lg-2 col-md-4 col-sm-6 exparea <?php if(isset($_GET['salemall'])){echo 'd-none';}?>">
				<div>
					<div class="row ">
						<div class="form-row">

							<div class="form-group  col-sm-2">
								<span class="urdu">کمیشن</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="cam1" id="cam_perc"
									onfocusout='perc();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;" type="text"
									value="<?php if (isset($_GET['editid'])){ echo round($chalexp['cams'], 1); } ;?>"
									placeholder="کمیشن" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="cam2" id="cam_perc2"
									onfocusout='perc1();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;" type="text" readonly
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['cams1']; } ;?>"
									placeholder="کمیشن" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu">کرایہ</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="karya1" type="text" id="karaya_perc"
									onfocusout='karaya();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){echo round($chalexp['karya1'] / $rowedit['nag_party'], 1);} ;?>"
									placeholder="کرایہ" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="karya2" type="text" id="karaya_perc1" readonly
									onfocusout='karaya1();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['karya1']; } ;?>"
									placeholder="کرایہ" />
							</div>
						</div>
					</div>
					<div class="row" style='display:none;'>
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu"> باردانہ</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="bardana" id="bardana" type="text"
									onfocusout='bardanafun();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo round($chalexp['bardana1'] / $rowedit['nag_party'], 1); } ;?>"
									placeholder="باردانہ 	" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="bardana1" id="bardana1" type="text" readonly
									onfocusout='bardanafun1();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['bardana1']; } ;?>"
									placeholder="باردانہ" />
							</div>
						</div>
					</div>
					<div class="row" style='display:none;'>
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu"> مزدا</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="local1" id="local_perc" type="text"
									onfocusout='oninputlocal();sumexptotal();sumexpsumgrandtotal();'
									class="urdu p-0 m-0" style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo round($chalexp['lcal'] / $rowedit['nag_party'], 1);} ;?>"
									placeholder="مزدا کرایہ" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="local_perc1" id="local_perc1" type="text" class="urdu p-0 m-0" readonly
									style="font-size:16px;"
									onfocusout='oninputlocal1();sumexptotal();sumexpsumgrandtotal();'
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['lcal']; } ;?>" placeholder=" مزدا کرایہ
" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-row ">
							<div class="form-group  col-sm-2">
								<span class="urdu">خرچہ</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="mazda1" id="mazda_perc" type="text"
									onfocusout='oninputmazda();sumexptotal();sumexpsumgrandtotal();'
									class="urdu p-0 m-0" style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo round($chalexp['mazda'] / $rowedit['nag_party'], 1);} ;?>"
									placeholder="خرچہ" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="mazda2" id="mazda_perc1" type="text" class="urdu p-0 m-0" readonly
									style="font-size:16px;"
									onfocusout='oninputmazda1();sumexptotal();sumexpsumgrandtotal();'
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['mazda']; } ;?>"
									placeholder="خرچہ" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu">مزدوری</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="maz1" id="maz_perc"
									onfocusout='mazdori();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									value="<?php if (isset($_GET['editid'])){ echo round($chalexp['mzdori1']  / $rowedit['nag_party'], 1);} ;?>"
									style="font-size:16px;" type="text" placeholder="مزدوری" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="maz2" id="maz_perc1" class="urdu p-0 m-0" readonly
									onfocusout='mazdori1();sumexptotal();sumexpsumgrandtotal();' style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['mzdori1']; } ;?>"
									type="text" placeholder="مزدوری" />
							</div>
						</div>
					</div>




					<div class="row">
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu"> مارکیٹ</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="mrket1" id="market_perc" type="text"
									onfocusout='market();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;" value="0" placeholder="مارکیٹ فیس	" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="mrket2" id="market_perc1" type="text" readonly
									onfocusout='market1();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['market'] ;} ;?>"
									placeholder="مارکٹ فیس	" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu">منشیانہ</span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="munshi1" id="munshi_perc" type="text" class="urdu p-0 m-0"
									onfocusout='munshi();sumexptotal();sumexpsumgrandtotal();' style="font-size:16px;"
									value="0" placeholder="منشیانہ" />
							</div>
							<div class="form-group  col-sm-6">
								<input name="munshi2" id="munshi_perc1" type="text" readonly class="urdu p-0 m-0"
									onfocusout='munshi112();;sumexptotal();sumexpsumgrandtotal();'
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['munshi1'] ;} ;?>"
									placeholder="منشیانہ" />
							</div>
						</div>
					</div>
					<div class="row">
						<div class="form-row">
							<div class="form-group  col-sm-2">
								<span class="urdu"> سٹور کرایہ </span>
							</div>
							<div class="form-group  col-sm-3">
								<input name="storename" id="storename" list='storelist' type="text" class="urdu p-0 m-0"
									style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['storename'] ;} ;?>"
									placeholder="سٹور " />
							</div>
							<div class="form-group  col-sm-6">
								<input name="storekarya" id="storekarya" type="text" class="urdu p-0 m-0"
									onfocusout='sumexptotal();sumexpsumgrandtotal();' style="font-size:16px;"
									value="<?php if (isset($_GET['editid'])){ echo $chalexp['storeamount'] ;} ;?>"
									placeholder="سٹور" />
							</div>
						</div>
					</div>
					<div class="form-row ">
						<div class="form-group  col-sm-4">
							<span class="urdu">نقدی بل اداہیگی</span>
						</div>
						<div class="form-group  col-sm-6">
							<input name="naqadamo" id="naqadamo" type="text"
								onfocusout='oninputmazda();sumexptotal();sumexpsumgrandtotal();' class="urdu p-0 m-0"
								style="font-size:16px;"
								value="<?php if (isset($_GET['editid'])){ echo $chalexp['mazda']; } ;?>"
								placeholder="نقدی" />
						</div>

					</div>
				</div>


				<div class="form-group  col-sm-12">
					<button type='button' class="btn btn-primary urdu" accesskey="m" id='savecha'>محطوظ کریں Alt +
						m</button>


				</div>
			</div>

			<div class="form_grid_12" id="addrow">

				<!--
			<a href="createsalebil?editid=<?php //echo $edit + 1; ?>"><img src="images/icon/forword.JPG" alt="pre"></a>
			<a href="createsalebil"><img src="images/icon/home.JPG" alt="pre"></a>
			<a href="createsalebil?editid=<?php // echo  $edit - 1; ?>"><img src="images/icon/pre.JPG" alt="pre"></a> -->
			</div>
			<datalist id="list">
				<?php
$pro_pname ="Select * FROM sale_party  where status='SALE' Group by cus_id";
$selectname = mysqli_query($con, $pro_pname);
while ( $proname= mysqli_fetch_assoc($selectname)) {
?>
				<option value="<?php echo $proname['cus_id'] ?>">
					<?php echo $proname['cus_name'] . $proname['cus_uname'] ; ?></option>
				<?php
} ?>
			</datalist>
			<datalist id="storelist">
				<?php
$pro_pname ="Select * FROM sale_party  where status='Store Khata' ";
$selectname = mysqli_query($con, $pro_pname);
while ( $proname= mysqli_fetch_assoc($selectname)) {
?>
				<option value="<?php echo $proname['cus_id'] ?>">
					<?php echo $proname['cus_name'] . $proname['cus_uname'] ; ?></option>
				<?php
} ?>
			</datalist>

		</div>

	</fieldset>
</form>

<div style='padding:0px 100px'>

	<script>
	window.onload = function() {
		fetch_item_data();
	};
	// // Select the button
	// const refreshBtn = document.getElementById('refreshBtn');

	// // Add a click event listener
	// refreshBtn.addEventListener('click', () => {
	// 	location.reload(); // Reload the current page
	// });
	</script>
	<form action="php_pro/get_sale_report.php" method="post">
		<table class="table">
			<thead class="thead-dark">
				<tr>
					<th colspan='11'> <a class='btn btn-primary urdu' target="_blanck" href="viewallbill?s=2">تمام بل
							خرید</a>
						<a class='btn btn-primary urdu' target="_blanck" href="viewallbill?s=1">تمام سیل مال </a>
						<a class='btn btn-primary urdu' target="_blanck" href="viewallbill?s=1&pending">تمام بقایا سیل
							مال
						</a>
						<a class='btn btn-primary urdu' target="_blanck" href="viewallbill?s=3">تمام کسٹمر وضاحت</a>
						<button class='btn btn-success urdu' type='submit'>بل پرنٹ</button>

					</th>
				</tr>

				<tr>
					<th class='urdu'>
						تمام بل
						<input type="checkbox" class='form-check-input' id="checkAll" onclick="toggleCheckboxes(this)">
					</th>
					<th>
						INV#
					</th>
					<th>
						Date
					</th>
					<th>
						Name
					</th>
					<th>
						معرفت
					</th>
					<th>
						جنس
					</th>
					<th>
						مارکہ
					</th>
					<th>
						نمبر
					</th>

					<th>
						نگ
					</th>

					<th>
						رقم
					</th>
					<th>


					</th>
				</tr>
			</thead>
			<tbody id='data_tbl_tools'>

			</tbody>
		</table>
	</form>

</div>

</div>

<script>
function toggleCheckboxes(source) {
	// Get all checkboxes with the name 'checkbox[]'
	const checkboxes = document.querySelectorAll('input[name="checkbox[]"]');
	checkboxes.forEach(checkbox => {
		checkbox.checked = source.checked;
	});
}
</script>

<script type="text/javascript" src="js/user_shan67.js"></script>
<script type="text/javascript" src="js1/jquery.js"></script>
<script type="text/javascript" src="stockout/insert.js"></script>

<script type="text/javascript" src='stockout/index.js'></script>
<script type="text/javascript" src='biltimall/index.js'></script>


<link href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>

</body>

<!-- Mirrored from www.lab.westilian.com/bingo-admin/form-xtras.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 21 May 2020 04:44:14 GMT -->

</html>