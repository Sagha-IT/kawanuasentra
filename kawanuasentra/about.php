<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("about"));
$muateigo2x=@explode("||",muateigo("privacy"));
$muateigo2x2=@explode("||",muateigo("terms"));
?>

<div class="content">

<div class="highlight">
<iframe style="box-shadow: 0 0 13px 1px rgba(108, 25, 168, 0.7);" width="101%" height="315" src="https://www.youtube.com/embed/iL1orikTBDw?si=n6ZXDOA3hFK5SkQm" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>


<div class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo2[7]; ?></h2> </div> </div>
<div class="row">

<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.699256791203!2d106.82897987399082!3d-6.303188793685978!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69edf73a12ff73%3A0x88917aa5f3db168a!2sJl.%20Sepat%20No.4%2C%20RT.6%2FRW.2%2C%20Kebagusan%2C%20Ps.%20Minggu%2C%20Kota%20Jakarta%20Selatan%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2012520!5e0!3m2!1sid!2sid!4v1778337101444!5m2!1sid!2sid" height="450" frameborder="0" style="border:0;width:100%;" allowfullscreen></iframe>

<br/>
<address> <?php echo $muateigo1[(count($muateigo1)-5)]; ?> 1 : <a href="tel:+622184283668" target="_blank">+622184283668</a> <br> <a href="mailto:<?php echo @$alamatemail; ?>"><?php echo @$alamatemail; ?></a><br> <br>
Jl. Sepat No.4, RT.6/RW.2, Kebagusan<br/>Ps. Minggu, Kota Jakarta Selatan<br/>Daerah Khusus Ibukota Jakarta 12520  

</address>
</div> </div> <!-- CONTAINER -->


<div class="container">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo2[1]; ?></h2></a> </div></div>
<div class="row" style="text-align:justify !important;">
<p><?php echo $muateigo2[3]; ?>
</div> </div> <!-- CONTAINER -->

<div class="container ">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo2[2]; ?></h2></a> </div></div>
<div class="row" style="text-align:justify !important;">
<?php echo $muateigo2[4]; ?>
    </div> </div> <!-- CONTAINER -->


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


<div style="position: relative !important;display: block !important;" class="container text-center">
<div class="row">
<div class="page-header col-sm-8 col-sm-offset-2"> <h2><?php echo $muateigo2[8]; ?> <?php echo $namasekolah; ?></h2> </div> </div>
<script>
function opendetails(dataids="")
{ if (parseFloat(dataids)>0)
{jQuery("#fullnewseach").html('<div class="col-sm-4">'+"<img src='"+jQuery("#gambaran"+dataids).attr("src")+"' style='width:98.5%;height: auto;margin:0 1px 8px 0;' align='left'/></div>"+'<div class="col-sm-8"><div style="padding-top:9px !important;">'+jQuery("#fulldetailed"+dataids).html()+'<br/> <input type="button" value="tutup" style="padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;" class="btn btn-warning" onclick="opendetails();"/></div></div>');jQuery("#fullnewseach").show("slow");jQuery("#fullnews").hide("slow");}
else
{jQuery("#fullnewseach").hide("slow");jQuery("#fullnews").show("slow");jQuery("#fullnewseach").html("");}
}

</script>

<div id="fullnewseach" style="display: none;text-align: left;" class="row"></div>
<div id="fullnews" class="row">
<?php
$querysql="select * from tbl_berita where jenis='berita' order by dibuatsaat desc";
$hasil = queryuniverse($querysql);
$jml=queryuniverse($querysql,"num");
if (($hasil)&&($jml))
{while($tampilkanperkolomdata=mysqli_fetch_array($hasil))
{ ?>
<div style="position: relative !important;display: inline-flex !important;" class="col-md-4"> <div class="post-module"><div class="thumbnail"> <div class="date">
<div class="day"><?php echo date("d",strtotime($tampilkanperkolomdata["dibuatsaat"])); ?></div>
<div class="month"><?php echo date("M",strtotime($tampilkanperkolomdata["dibuatsaat"])); ?></div> </div> <img src="<?php 
if (file_exists("box/kotakberita/".$tampilkanperkolomdata["id_berita"].".jpg"))
{echo $lokasiweb."box/kotakberita/".$tampilkanperkolomdata["id_berita"].".jpg";}
else
{echo $lokasiweb."box/nonewsimage.jpg";}; ?>" id="gambaran<?php echo $tampilkanperkolomdata["id_berita"]; ?>" style="width:400px;min-height: 257px !important;" alt="<?php echo $tampilkanperkolomdata["judul_berita"]; ?>" /> </div> <!-- Post Content-->
<div class="post-content">
 <h2 class="title"> <a id="titleforurl<?php echo $tampilkanperkolomdata["id_berita"]; ?>" gojek="<?php echo strtolower($tampilkanperkolomdata["judul_berita"]); ?>" onclick="opendetails('<?php echo $tampilkanperkolomdata["id_berita"]; ?>');" title="<?php echo $tampilkanperkolomdata["judul_berita"]; ?>"><?php echo $tampilkanperkolomdata["judul_berita"]; ?></a></h2> <p class="description">

<?php echo '<input type="button" value="selengkapnya" style="padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;" class="btn btn-warning" onclick="'."opendetails('".$tampilkanperkolomdata["id_berita"]."');".'">'; ?>

</p>
<div id="fulldetailed<?php echo $tampilkanperkolomdata["id_berita"]; ?>" style="display: none;position: absolute;"><?php echo $tampilkanperkolomdata["isi_berita"]; ?>
<div style="font-size:11px !important;margin-top: 13px;"></i>Dibuat pada: <?php echo date("l, d F Y H:i:s",strtotime($tampilkanperkolomdata["dibuatsaat"])); ?></div>
</div>
<div class="post-meta"><span class="timestamp"><i class="fa fa-edit"></i> <?php echo date("l, d F Y H:i:s",strtotime($tampilkanperkolomdata["dibuatsaat"])); ?></span></div> </div> </div> </div>
<?php } }
else
{echo $muateigo1[(count($muateigo1)-7)];}
?>
</div> 
</div> <!-- CONTAINER -->
 <!-- CONTAINER: Pendaftaran -->

<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
