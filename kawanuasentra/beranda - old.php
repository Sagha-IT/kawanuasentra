<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("beranda"));
?>
<marquee style="position: absolute;width:100vw !important;background:rgba(1, 29, 57, 0.8) !important; background: -moz-linear-gradient(left, rgba(1, 29, 57, 0.8), 0.4, rgba(1, 29, 57, 0.8), 0.7, rgba(1, 29, 58, 0.8), rgba(1, 29, 58, 0.8)) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, rgba(1, 29, 57, 0.8)),color-stop(0.4, rgba(1, 29, 57, 0.8)),color-stop(0.7, rgba(1, 29, 58, 0.8)),color-stop(1, rgba(1, 29, 58, 0.8))) !important;font-size: 107% !important;color:#fff !important;padding:6px;" id="loadwpx" BEHAVIOR="scroll" DIRECTION="left"> <?php echo $muateigoat[0].": ";
$querysql="select * from tbl_berita where jenis!='berita' order by dibuatsaat desc";
$isipengumuman="";
$hasil = queryuniverse($querysql);
$jml=queryuniverse($querysql,"num");
if (($hasil)&&($jml))
{while($tampilkanperkolomdata=mysqli_fetch_array($hasil))
{ $isipengumuman.='<span>'.$tampilkanperkolomdata["judul_berita"]."</span> - "; } echo substr($isipengumuman,0,-3);}
else
{echo $muateigo1[(count($muateigo1)-7)];}
?>
</marquee>

   <!-- HOME -->
 <!-- CONTENT -->

<style type="text/css">
  
 .sidewalkslam {background:rgba(7,144,241, 0.8);padding:5px 6px 3px 7px;border-radius:9px;width:auto !important;min-height: 9px;z-index: 9;cursor: pointer;position: fixed !important;top:0;margin:27vh 0px 0 5px !important;left:0;display: none !important;}
 .sidewalkslam div {margin-bottom:8px !important; }
 .sidewalkslam * {color:#fff;font-size: 111% !important;} .sidewalkslam span {display: none;}
</style>
<script>
function catcatclick() {

if (jQuery(".catcatbox").css("display")=="none")
  { jQuery("#betweenupanddown").removeClass("fa-arrow-down");
jQuery("#betweenupanddown").addClass("fa-arrow-up");
    jQuery(".catcatbox").show("slow");}
else
  {jQuery(".catcatbox").hide("slow");
jQuery("#betweenupanddown").removeClass("fa-arrow-up");
jQuery("#betweenupanddown").addClass("fa-arrow-down");}

}

</script>
<?php
 $muateigox2=@explode("||",muateigo("beranda"));
?>
 <div class="sidewalkslam" >
 <div><a href="#" onclick="recatkolak('all');"><i  class=' fas fa-dharmachakra '></i> <span><?php echo $muateigox2[5]; ?></span></a> </div>
 <?php 
for ($iloopxcat=0;$iloopxcat<count($arrg);$iloopxcat++){
?>
 <div class="catcatbox"><a href="#" onclick="recatkolak('<?php echo $arrg[$iloopxcat]; ?>');"><i  class=' fas <?php echo $arrg3[$iloopxcat]; ?> '></i> <span id="spandexcats<?php echo $arrg[$iloopxcat]; ?>"><?php echo $arrg2[$iloopxcat]; ?></span></a> </div>
<?php }
 ?>

<div onclick="catcatclick();"><i id="betweenupanddown" class='fas fa-arrow-up '></i> </div>

</div>



<div class="content">
  <style>

        @media (min-width: 790px)  {
  .framewlak {
  
  height: 529px !important;
  
  }
        }

        @media (min-width: 0px) and (max-width: 790px) {
  .framewlak {
    height: 289px !important;
  }

        }
      </style>

<iframe class="framewlak" src="<?php $lokasiweb; ?>ftxnow.php" style="width:100%;height:579px;overflow: hidden !important;background:#f8f8f8 !important;margin: -8px 0 -24px 0 !important;" scrolling="no" frameborder="0"></iframe>


<div class="highlight">

<div style="min-height:459px !important;" class="container text-center">
<style type="text/css">
  .btnx {padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;}
</style>


<script type="text/javascript">
var currentycatload="";
function reloadkolaknya(getnexcat="all") {
jQuery("#searchingboxes").val("");
jQuery("#fullmarketseach").hide("slow");jQuery("#fullmarketseach").html("");
if (getnexcat!="")
{ jQuery("#boxunited").html("<img src='<?php $lokasiweb; ?>loadingbarberblue.gif'/>");
  jQuery("#boxunited").load("<?php echo $lokasiweb ?>?docommand=SaGhafortheworld&variablex="+getnexcat);
jQuery("#boxunited").show("slow");jQuery("#boxcategorify").hide("slow");}
else
{jQuery("#boxunited").html("");jQuery("#boxunited").hide("slow");jQuery("#boxcategorify").show("slow");}
}
function recatkolak(catcall="") {
reloadkolaknya(catcall);
}
function loadsomemorenow(doitnow=""){
jQuery("#nexdatafornext"+doitnow).load("<?php echo $lokasiweb ?>?docommand=SaGhafortheworld2&nextchap="+doitnow);
}

</script>
<style type="text/css">
  #fullmarkets {display: inline-block;margin-left:7px !important;width: 100% !important;}
  .kolak {background:#fff;box-shadow:0 0 15px 0.5px rgba(10,143, 238, 0.3) !important;border-radius:10px !important;margin:9px 15px 19px 9px !important;padding-bottom:9px;display:inline-flex;position: relative !important;}
.kolak img { border-radius:10px 10px 0 0 !important; width:100% !important;}  
@media (min-width:601px){
  .kolak {width:30% !important;}
  .kolak * {font-size: 92% !important;}
  .kolak h2.title {font-size: 121% !important;}
.kolak div { width:100% !important;height:auto !important; }
.kolak img { height:189px !important; }  
}
@media (min-width:0px) and (max-width:600px){
  .kolak {width:40% !important;}
  .kolak * {font-size: 88% !important;}
  .kolak h2.title {font-size: 115% !important;}
.kolak div { width:100% !important;height:auto !important; }
 .kolak img { height:153px !important; } 
}
</style>



<script>
function opendetailsmarkets(dataids="")
{ if (dataids!="")
{ jQuery("#marketfocus").focus();
jQuery("#fullmarketseach").html('<div class="col-sm-4">'+"<img src='"+jQuery("#gambaran"+dataids).attr("src")+"' style='width:98.5%;height: auto;margin:0 1px 8px 0;' align='left'/></div>"+'<div class="col-sm-8"><div style="padding-top:9px !important;">'+jQuery("#fulldetailed"+dataids).html()+'<br/> <input type="button" value="<?php echo $muateigo1[(count($muateigo1)-8)]; ?>" style="" class="btn btn-warning btnx" onclick="opendetailsmarkets();"/></div></div><div class="col-sm-12">'+jQuery("#fulldetailed2"+dataids).html()+'<br/></div>'); jQuery("#fullmarketseach #speakfull"+dataids).attr("src","<?php $lokasiweb; ?>?docommand=loadusingGT&loadfrom="+dataids);jQuery("#fullmarketseach").show("slow");jQuery("#boxunited").hide("slow");
jQuery("#marketfocus").blur();
}
else
{jQuery("#fullmarketseach").hide("slow");jQuery("#boxunited").show("slow");jQuery("#fullmarketseach").html("");}
}
</script>

<script type="text/javascript">
  function cariindonganggotanya() {
jQuery.post('<?php echo $lokasiweb; ?>?docommand=SaGhafortheworld', jQuery('#mencariprodukku').serialize(), function(hasilnya){
jQuery("#marketfocus").focus();
if (hasilnya!="")
{  jQuery("#boxunited").html("<img src='<?php $lokasiweb; ?>loadingbarberblue.gif'/>");
  jQuery("#boxunited").html(hasilnya);
}
jQuery("#fullmarketseach").hide("slow");jQuery("#boxunited").show("slow");jQuery("#fullmarketseach").html("");
jQuery("#marketfocus").blur();
return false;
})
return false;
}
jQuery(document).ready(function(){
  reloadkolaknya();
})


</script>
<form id="mencariprodukku" name="mencariprodukku" style="width: 92vw !important;margin:0 auto !important;" onsubmit="return cariindonganggotanya(); return false;">
<?php
if (@count(@explode("Chrome",@$_SERVER['HTTP_USER_AGENT']))>1)
{ $agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco!="mobilep1")
{ ?>
<script src="<?php echo $lokasiweb; ?>speechRecognition.js"></script>
<button type="button" id="startaix" class="calactdanger" onclick="mulaiindong();" style="border:0;padding:8px !important;"><i title='Search Text By Voice' class='fas fa-microphone' style='cursor:pointer;'></i></button>
<?php }; }; ?>
<input type="text" placeholder="<?php echo @ucwords(@expimpd($muateigo2[(count($muateigo2)-1)],"_"," ")); ?>" value="" name="searchingboxes" id="searchingboxes" required style="width:54%;margin-right: 7px;">
 <button type="submit" class="calactdanger" style="border:0;padding:8px !important;"><i title='Search Text' class='fas fa-search' style='cursor:pointer;'></i></button>
<button type="button" class="calact" style="border:0;padding:8px !important;" onclick="reloadkolaknya();"><i title='Search Text' class='fas fa-recycle' style='cursor:pointer;'></i></button>
</form>
<br/><br/><div id="judulnofir"></div>


<input type="text" id="marketfocus" style="opacity: 0;position: absolute;z-index: -1;width: 1px;height: 1px;" readonly/>
<div id="fullmarketseach" style="display: none;text-align: left;" class="row"></div>
<div id="boxunited">

</div>
</div> <!-- CONTAINER -->


<div style="width:100%;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
