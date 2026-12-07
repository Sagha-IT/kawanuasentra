<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("about"));
$muateigo2x=@explode("||",muateigo("privacy"));
$muateigo2x2=@explode("||",muateigo("terms"));
?>

<div class="content">

<div class="highlight" style="padding-left:9px !important;padding-right:9px !important;">


<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $resident[24]; ?></h2></a> </div></div>
<div class="row" style="text-align:justify !important;">
<p><?php echo $muateigo2x[0]; ?> <strong><?php echo $namapt; ?></strong>, <?php echo $muateigo2x[1]; ?>:</p>
<p><b>1. <?php echo $muateigo2x[10]; ?>.</b></p>
<p><b>2. <?php echo $muateigo2x[19]; ?>.</b></p>
<p><b>3. <?php echo $muateigo2x[29]; ?>.</b></p>
</div> </div> <!-- CONTAINER -->

<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo1[8]; ?></h2></a> </div></div>
<div class="row" style="text-align:justify !important;">
<p><b>1. <?php echo $muateigo2x2[2]; ?>.</b></p>
<p><b>2. <?php echo $muateigo2x2[3]; ?>.</b></p>
<p><b>3. <?php echo $muateigo2x2[4]; ?>.</b></p>
    </div> </div> <!-- CONTAINER -->



 <!-- CONTAINER: Pendaftaran -->

<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
