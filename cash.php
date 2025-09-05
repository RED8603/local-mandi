<?php


require_once 'include/header.php';
require_once 'include/database.php';


$pro_query = "SELECT 	* FROM stockin ORDER by 		stock_id  ASC";
$select_pro = mysqli_query($con, $pro_query);

?>
<div id="content">
    <div class="grid_container">

        <div class="grid_11">

            <div class="widget_wrap">
                <div class="widget_top">
                    <span class="h_icon blocks_images"></span>

                    <h3 class="urdu" style="font-size:30px;">کیش بک</h3>
                </div>

                <div class="widget_content">
                    <form class="" action="php_pro/laber.php" method="get">
                        <input type="date" name="date" value="<?php echo date('Y-m-d');?>" autofocus placeholder="From"
                            class="">

                        <button class="btn btn-outline-primary m-5 " name="btn_cash" type="submit">Check Cash
                            Book</button>
                    </form>

                </div>
            </div>

        </div>
        <span class="clear"></span>
    </div>



    </body>

    </html>