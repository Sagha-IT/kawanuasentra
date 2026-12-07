<?php 

ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$agenrahasiasaghaitxiphone=@explode("iPhone",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2iphone=@explode("Safari/",$_SERVER['HTTP_USER_AGENT']);
if (!(session_start()))
{session_start();};
if (file_exists("systemfunction.php"))
{require ('systemfunction.php');
/*$getdatatoconvert="https://kawanuavipi.com/dataslide/e7b2eed15979b433df7d6b3c86a0bf1a.jpg";
$c = curl_init();
        curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($c, CURLOPT_URL, $getdatatoconvert);
        $testhijack = curl_exec($c);
        curl_close($c);

if (@count(@explode("404",$testhijack))>1)
{$finals=$lokasiweb."box/nonewsimage.jpg";}
else
{$finals=$getdatatoconvert;}
?>
<img src="<?php echo $finals; ?>"/>
<?php
die(); */
$notel=(lihatisikolomtertentu("tbl_profil","tahunberdiri",$tahunberdiri,"telpon")===''?$notel:lihatisikolomtertentu("tbl_profil","tahunberdiri",$tahunberdiri,"telpon"));
}
$sekarangdimana="beranda";
if (!empty($_REQUEST["page"]))
{$sekarangdimana=$_REQUEST["page"];}
?>
<?php
$pathzp = "./miyaryona/";
$isi_dirzp = @opendir($pathzp);
if (!($isi_dirzp))
{die("Wajib Hati2, ada yang mencoba meretas");}
$loopscans=$loopnumber=0;
while ($filezpx = readdir($isi_dirzp)) {
$gettodelete=substr($filezpx, 0, 2);
if (($filezpx=="index.php")||($filezpx=="..")||($filezpx==".")||($filezpx==".DS_Store")||($gettodelete=="._"))
{continue;};
@unlink($pathzp.$filezpx);
}
if ((@$gerdeweedysaghakey1!="")&&(@$gerdeweedysaghakey1!=mengacakstring("2025foreverptkawanuavipi",5)))
{
$forbayar="box/photoexp/".@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",$gerdeweedysaghakey1,"dataidutama_pioneer").".jpg";
if (($forbayar!="")&&(file_exists($forbayar)))
{

ini_set('memory_limit', -1);
ini_set("max_execution_time", 0); // unlimited
$image_path=$forbayar; $coffe_mug_path="./openmapsz/forcombinemark.png";
$image_path_temp=$pathzp.@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",$gerdeweedysaghakey1,"dataidutama_pioneer").".jpg";

@compresszz($image_path, $image_path_temp, 100,25,25 );
$tujuannyahasil=$pathzp.@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",$gerdeweedysaghakey1,"dataidutama_pioneer").'.png';
  $image = imagecreatefromstring(file_get_contents($coffe_mug_path));
  $coffe_mug= imagecreatefromstring(file_get_contents($image_path_temp));
@unlink($tujuannyahasil);
//$outputImage = imagecreatetruecolor(25, 41);
  // merge the two
//imagecopymerge(    GdImage $dst_image,  GdImage $src_image, int $dst_x, int $dst_y, int $src_x, int $src_y, int $src_width, int $src_height, int $pct ):
@unlink($image_path_temp);
  imagecopymerge($image, $coffe_mug, 0, 0, 0, 0, 25, 24, 100);

imagesavealpha($image, true);
$color = imagecolorallocatealpha($image, 0, 0, 0, 127);
imagefill($image, 0, 0, $color);
  imagepng($image, $tujuannyahasil);
  imagedestroy($image);
};
}
$notelwa="6282190606035"; // - mira
$notelwa2="6282299193045"; // - herman
$walink="https://".$webwa."/send?phone=".$notelwa."&text=Halo%20".@expimpd($namapt," ","%20")."%20Saya%20mau%20tanya%20...%0A%0A%0A";
$walink2="https://".$webwa."/send?phone=".$notelwa2."&text=Halo%20".@expimpd($namapt," ","%20")."%20Saya%20mau%20tanya%20...%0A%0A%0A";

?>

<!DOCTYPE html><html lang="id" class="no-js"> <head> 
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"> 
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta content="id" http-equiv="Content-Language"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1"> <title><?php echo $judulweb; ?></title> 
<link rel="icon" href="<?php echo $lokasiweb; ?>box/favicon.png"> 
<meta name="msapplication-TileColor" content="#ffffff"> 
<meta name="msapplication-TileImage" content="<?php echo $lokasiweb; ?>box/smd_logo.png"> 
<meta name="theme-color" content="#ffffff"> 
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800" rel="stylesheet"> 
<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/fa.css"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/bootstrap.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/style.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/themes.css" media="screen"> 
<link rel="stylesheet" type="text/css" href="<?php echo $lokasiweb; ?>plugins/custom.css" media="screen">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery-2.1.1.min.js.download"></script> <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/bootstrap.min.js.download"></script> <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery.plugins.js.download"></script> 
<script type='text/javascript' src='<?php echo $lokasiweb; ?>plugins/ajax_captcha-strap.js'></script>
<script type='text/javascript'>
  <?php
  if (file_exists('plugins/deweedyeditor.php'))
    {include('plugins/deweedyeditor.php');}
  ?>
</script>
<style>
#kotakformlogin{min-height: 10px;background:#fff;text-align:left;display: none;padding:5px !important;
box-shadow: 0 0 8px 2px #ccc;
}
@media (min-width:0px) and (max-width:600px){#kotakformlogin{width:99% !important;margin-top:0px !important;position: relative !important;} #kotakformlogin img{display: none !important;} .white-caret {opacity: 0 !important;}
}
@media (min-width:601px) {#kotakformlogin{width:200px !important;margin-top:-7px !important;position: absolute !important;}  #kotakformlogin img{display: block !important;}  .white-caret {opacity: 1 !important;}
 }
.judulberanimasiwhite {  background: -moz-linear-gradient(left, #fff, 0.4, #fff, 0.5, #4288c8, 0.6, #fff, #fff); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #fff),color-stop(0.4, #fff),color-stop(0.5, #4288c8),color-stop(0.6, #fff),color-stop(1, #fff)); 
color:#fff;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: auto;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;}

.judulberanimasi {  background: -moz-linear-gradient(left, #ff0000, 0.4, #ff0000, 0.5, #4288c8, 0.6, #ff0000, #ff0000); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #ff0000),color-stop(0.4, #ff0000),color-stop(0.5, #4288c8),color-stop(0.6, #ff0000),color-stop(1, #ff0000)); 
color:#ff0000;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: 100%;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;border-bottom:1px solid #ff0000;}

@-webkit-keyframes slidetounlock {
  0% {
    background-position: -720px 0;
  }
  100%{
    background-position: 720px 0;
  }
}
.bigtaber {width:95%;height:auto;padding:7px;margin:0 auto 20px auto;border-radius:7px;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;box-shadow:0 0 13px 1px #eee;}
.bigtaber:last-child {margin-bottom: 0;}
.bigtaber .tabhead {font-size: 123%;font-weight: bolder;letter-spacing: 1.1;cursor: pointer;}
.bigtaber .tabhead span {float:right;font-size:81%;}
.bigtaber .tabcontent {min-height: 50px;background:#fff;color:#000;display: none;padding:5px 5px 18px 5px;border:1px solid #0078a5;border-top:0;margin: 9px 0px 1px 0;border-radius:0 0 7px 7px;}
.btnpager {padding:5px !important;line-height:0px !important;height:30px !important;font-size:90% !important;}
.calact {background: -moz-linear-gradient(top, #00adee 0%, #0078a5 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#00adee), color-stop(100%,#0078a5)) !important;
background: -webkit-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
background: -o-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
background: -ms-linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00adee', endColorstr='#0078a5',GradientType=0 ) !important;
background: linear-gradient(top, #00adee 0%,#0078a5 100%) !important;
color:#fff !important;}
.calact:hover,.calactnow {background: -moz-linear-gradient(top, #2693bc 0%, #0f84b0 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#2693bc), color-stop(100%,#0f84b0)) !important;
background: -webkit-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
background: -o-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
background: -ms-linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#2693bc', endColorstr='#0f84b0',GradientType=0 ) !important;
background: linear-gradient(top, #2693bc 0%,#0f84b0 100%) !important;
color:#fff !important;}
.caleveact {background: -moz-linear-gradient(top, #60C480 0%, #3A7650 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#60C480), color-stop(100%,#3A7650)) !important;
background: -webkit-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
background: -o-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
background: -ms-linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#60C480', endColorstr='#3A7650',GradientType=0 ) !important;
background: linear-gradient(top, #60C480 0%,#3A7650 100%) !important;
color:#fff !important;cursor: pointer;}
.caleve {background: -webkit-gradient(linear, left top, left bottom, from(#dfe12b), to(#b8b92c)) !important;background: -moz-linear-gradient(top, #dfe12b, #b8b92c) !important;filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dfe12b, endColorstr=#b8b92c)' !important;-ms-filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dfe12b, endColorstr=#b8b92c)' !important;background-image: -o-linear-gradient(270deg,rgb(255,255,0),rgb(218,220,29)) !important;color:#fff !important;cursor: pointer;}
.caleveact:hover {background: -moz-linear-gradient(top, #00b342 0%, #009737 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#00b342), color-stop(100%,#009737)) !important;
background: -webkit-linear-gradient(top, #00b342 0%,#009737 100%) !important;
background: -o-linear-gradient(top, #00b342 0%,#009737 100%) !important;
background: -ms-linear-gradient(top, #00b342 0%,#009737 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#00b342', endColorstr='#009737',GradientType=0 ) !important;
background: linear-gradient(top, #00b342 0%,#009737 100%) !important;
color:#fff !important;cursor: pointer;}
.caleve:hover {background: -webkit-gradient(linear, left top, left bottom, from(#dadb49), to(#c9cb00)) !important;background: -moz-linear-gradient(top, #dadb49, #c9cb00) !important;filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dadb49, endColorstr=#c9cb00)' !important;-ms-filter: 'progid:DXImageTransform.Microsoft.gradient(startColorstr=#dadb49, endColorstr=#c9cb00)' !important;background-image: -o-linear-gradient(270deg,rgb(255,255,0),rgb(218,220,29)) !important;color:#fff !important;cursor: pointer;}
.calactdanger {background: -moz-linear-gradient(top, #ee0000 0%, #a5002f 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#ee0000), color-stop(100%,#a5002f)) !important;
background: -webkit-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
background: -o-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
background: -ms-linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ee0000', endColorstr='#a5002f',GradientType=0 ) !important;
background: linear-gradient(top, #ee0000 0%,#a5002f 100%) !important;
color:#fff !important;}
.calactdanger:hover {background: -moz-linear-gradient(top, #bc2634 0%, #b00f31 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#bc2634), color-stop(100%,#b00f31)) !important;
background: -webkit-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
background: -o-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
background: -ms-linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#bc2634', endColorstr='#b00f31',GradientType=0 ) !important;
background: linear-gradient(top, #bc2634 0%,#b00f31 100%) !important;
color:#fff !important;}
.pigoldbutton {background: -moz-linear-gradient(top, #fcb34c 0%, #df8301 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#fcb34c), color-stop(100%,#df8301)) !important;
background: -webkit-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
background: -o-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
background: -ms-linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#fcb34c', endColorstr='#df8301',GradientType=0 ) !important;
background: linear-gradient(top, #fcb34c 0%,#df8301 100%) !important;
color:#fff !important;cursor: pointer;}
.pigoldbutton:hover {background: -moz-linear-gradient(top, #df8301 0%, #df8301 100%) !important;
background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,#df8301), color-stop(100%,#df8301)) !important;
background: -webkit-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
background: -o-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
background: -ms-linear-gradient(top, #df8301 0%,#df8301 100%) !important;
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#df8301', endColorstr='#df8301',GradientType=0 ) !important;
background: linear-gradient(top, #df8301 0%,#df8301 100%) !important;
color:#fff !important;cursor: pointer;}

.caleve .harian-number {color:#000;}
.calact .harian-number,.caleve .harian-number,.caleveact .harian-number {background:transparent;}
.table-stripped th,.table-stripped thead th, .table-stripped thead td, .table-stripped td {border:1px solid #dadada !important;padding:5px 7px 5px 5px !important;vertical-align: top !important;}
.boxbuatan h5 {margin-bottom: 4px;font-weight: bolder;}
@media (min-width: 975px) {
.colbuatan2 {padding-left:23px;}
.colbuatan {padding:0 !important;}
.colbuatan select {width:100% !important;}
.colbuatan2 select,.colbuatan2 input[type="text"] {width:105% !important;}
.boxbuatan {margin-top: 0 !important;} .boxbr {display: block !important;}
.boxbr2 {display: none !important;}
}
@media (min-width: 0px) and (max-width: 974px) {
.boxbuatan {margin-top: 45px !important;}
.colbuatan2,.colbuatan {padding:0 !important;}
.colbuatan select,.colbuatan2 select,.colbuatan2 input[type="text"] {width:100% !important;}
 .boxbr {display: none !important;}
}
.tablejudul td {width:45px !important;border:0 !important;text-align: left !important;padding: 2px 5px !important;}
.deweedycustom {margin:4px 0 13px 0 !important;width:100% !important;min-height: 40px !important;} 

.tableuntukdicetak {width: 100%;}
.tableuntukdicetak th,.tableuntukdicetak td  {vertical-align: top;padding:15px 9px;border-left:1px solid #000;color:#000;background: #fff;border-top: 1px solid #000;}
.tableuntukdicetak th:last-child,.tableuntukdicetak td:last-child  {border-right: 1px solid #000;width: 75%;}
.tableuntukdicetak tr:last-child td {border-bottom: 1px solid #000; }

.blocklist {display: inline-flex;width: 28.5%;min-height: 198px; padding: 4px 9px;margin: 12px 10px 20px 9px;border: 1px solid #eaeaea;
vertical-align: top;box-shadow: 0 0 12px 0 rgba(234, 234, 234, 0.5);background: #fff !important;}
.blocklistbig {width:63%;display: inline-flex;min-height: 198px; padding: 4px 9px;margin: 12px 10px 20px 9px;border: 1px solid #eaeaea;
vertical-align: top;box-shadow: 0 0 12px 0 rgba(234, 234, 234, 0.5);background: #fff !important;}
.blocklist *:not(canvas),.blocklist * *:not(canvas) {position: relative;width: 100%;display: block;font-size: 100%;}
.blocklist style,.blocklist script {position: absolute !important;width: 100%;display: none !important;font-size: 100%;}
.blocklist table {font-size: 93%;padding: 6px 7px 6px 9px;width: 99% !important;border:0;position: relative;}
.blocklist table td {border:0;width: 100% !important;}
table.forformdata {width: 100% !important;}
table.forformdata td {border: 0 !important;}
.blocklist img {width: 100px !important;}
.blocklist h2 {text-align: center;}
.blocklist h3 {text-align: center;border-bottom: 1px solid #eaeaea;padding: 6px 7px 11px 7px;width: 96%;margin-bottom: 5px;}
.boxforpay {width:104% !important;text-align: left;border-top: 1px solid #eaeaea;padding: 11px 7px 6px 7px;width: 96%;margin: 5px 0 0 -10px;}
.blocklist .readmore, .postfoot {margin: 13px 0 7px 0px;font-size: 69%;} .postfoot {border-top: 1px solid #eaeaea;padding: 8px 1px 4px 7px;text-align: right;position: absolute;} .postfoot span { margin-right: 9px; } .postfoot i {margin-right: 4px;}
        @media (min-width: 1110px) {
            .blocklist {width: 30% !important;} .blocklistbig {width:63%;}
        }

        @media (min-width: 790px) and (max-width: 1110px) {
            .blocklist {width: 44.4% !important;} .contentboxsforall .blocklist {width: 30% !important;} .blocklistbig {width:63%;}
        }

        @media (min-width: 0px) and (max-width: 790px) {
            .blocklist,.blocklistbig {width: 97% !important;} 
        }



@media print{ .kotakisian2 {margin:4px 0 9px 0px;width:auto !important;height:30px;padding:5px;background: #fff;color:#000;border:0;}
p:last-child {border-bottom:0px !important;}
ul,ol {margin:0 !important;}
.cetakankotak {border-bottom:1px solid #000;margin:0 auto 18px auto;padding-bottom:13px;width:96%;}
.cetakankotaklast {border:0;}
label {text-transform: capitalize;}

@page 
        {
            size: auto;   /* auto is the current printer page size */
            margin: 0mm;  /* this affects the margin in the printer settings */
        }
body {margin: 0px;}
}
.page-header h2 {background: #F8F8F8 !important;}

<?php
if (@$runonmobile=="desk") 
  { ?>
::-webkit-scrollbar{height:16px;overflow:visible;width:16px}::-webkit-scrollbar-button{height:0;width:0}::-webkit-scrollbar-track{background-clip:padding-box;border:solid transparent;border-width:0 0 0 1px}::-webkit-scrollbar-track:horizontal{border-width:4px 0 0}::-webkit-scrollbar-track:hover{background-color:rgba(255,0,151,.05);box-shadow:inset 1px 0 0 rgba(255,0,151,.1)}::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(255,0,151,.1)}::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.05);box-shadow:inset 1px 0 0 rgba(255,0,151,.14),inset -1px 0 0 rgba(255,0,151,.07)}::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(255,0,151,.14),inset 0 -1px 0 rgba(255,0,151,.07)}.jfk-scrollbar-dark::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.25),inset -1px 0 0 rgba(0,151,222,.15)}.jfk-scrollbar-dark::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(0,151,222,.25),inset 0 -1px 0 rgba(0,151,222,.15)}::-webkit-scrollbar-thumb{background-color:rgba(255,0,151,.2);background-clip:padding-box;border:solid transparent;border-width:1px 1px 1px 1px;min-height:28px;padding:100px 0 0;box-shadow:inset 1px 1px 0 rgba(255,0,151,.1),inset 0 -1px 0 rgba(255,0,151,.07)}::-webkit-scrollbar-thumb:horizontal{border-width:6px 1px 1px;padding:0 0 0 100px;box-shadow:inset 1px 1px 0 rgba(255,0,151,.1),inset -1px 0 0 rgba(255,0,151,.07)}::-webkit-scrollbar-thumb:hover{background-color:rgba(255,0,151,.4);box-shadow:inset 1px 1px 1px rgba(255,0,151,.25)}::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.5);box-shadow:inset 1px 1px 3px rgba(255,0,151,.35)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb{background-color:rgba(0,151,222,.3);box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset 0 -1px 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:horizontal{box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset -1px 0 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:hover{background-color:rgba(0,151,222,.6);box-shadow:inset 1px 1px 1px rgba(0,151,222,.37)}.jfk-scrollbar-dark::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.75);box-shadow:inset 1px 1px 3px rgba(0,151,222,.5)}.jfk-scrollbar-borderless::-webkit-scrollbar-track{border-width:0 1px 0 1px}.jfk-scrollbar-borderless::-webkit-scrollbar-track:horizontal{border-width:6px 0 1px}.jfk-scrollbar-borderless::-webkit-scrollbar-track:hover{background-color:rgba(255,0,151,.035);box-shadow:inset 1px 1px 0 rgba(255,0,151,.14),inset -1px -1px 0 rgba(255,0,151,.07)}.jfk-scrollbar-borderless.jfk-scrollbar-dark::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.07);box-shadow:inset 1px 1px 0 rgba(0,151,222,.25),inset -1px -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar-borderless::-webkit-scrollbar-thumb{border-width:0 1px 0 6px}.jfk-scrollbar-borderless::-webkit-scrollbar-thumb:horizontal{border-width:6px 0 1px}::-webkit-scrollbar-corner{background:transparent}body::-webkit-scrollbar-track-piece{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:0 0 0 1px;box-shadow:inset 1px 0 0 rgba(255,0,151,.14),inset -1px 0 0 rgba(255,0,151,.07)}body::-webkit-scrollbar-track-piece:horizontal{border-width:3px 0 0;box-shadow:inset 0 1px 0 rgba(255,0,151,.14),inset 0 -1px 0 rgba(255,0,151,.07)}body::-webkit-scrollbar-thumb{border-width:1px 1px 1px 1px}body::-webkit-scrollbar-thumb:horizontal{border-width:5px 1px 1px}body::-webkit-scrollbar-corner{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:3px 0 0 1px;box-shadow:inset 1px 1px 0 rgba(255,0,151,.14)}.jfk-scrollbar::-webkit-scrollbar{height:16px;overflow:visible;width:16px}.jfk-scrollbar::-webkit-scrollbar-button{height:0;width:0}.jfk-scrollbar::-webkit-scrollbar-track{background-clip:padding-box;border:solid transparent;border-width:0 0 0 1px}.jfk-scrollbar::-webkit-scrollbar-track:horizontal{border-width:4px 0 0}.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(255,0,151,.05);box-shadow:inset 1px 0 0 rgba(255,0,151,.1)}.jfk-scrollbar::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(255,0,151,.1)}.jfk-scrollbar::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.05);box-shadow:inset 1px 0 0 rgba(255,0,151,.14),inset -1px 0 0 rgba(255,0,151,.07)}.jfk-scrollbar::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(255,0,151,.14),inset 0 -1px 0 rgba(255,0,151,.07)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:horizontal:hover{box-shadow:inset 0 1px 0 rgba(0,151,222,.2)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:active{background-color:rgba(0,151,222,.1);box-shadow:inset 1px 0 0 rgba(0,151,222,.25),inset -1px 0 0 rgba(0,151,222,.15)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:horizontal:active{box-shadow:inset 0 1px 0 rgba(0,151,222,.25),inset 0 -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar::-webkit-scrollbar-thumb{background-color:rgba(255,0,151,.2);background-clip:padding-box;border:solid transparent;border-width:1px 1px 1px 6px;min-height:28px;padding:100px 0 0;box-shadow:inset 1px 1px 0 rgba(255,0,151,.1),inset 0 -1px 0 rgba(255,0,151,.07)}.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:6px 1px 1px;padding:0 0 0 100px;box-shadow:inset 1px 1px 0 rgba(255,0,151,.1),inset -1px 0 0 rgba(255,0,151,.07)}.jfk-scrollbar::-webkit-scrollbar-thumb:hover{background-color:rgba(255,0,151,.4);box-shadow:inset 1px 1px 1px rgba(255,0,151,.25)}.jfk-scrollbar::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.5);box-shadow:inset 1px 1px 3px rgba(255,0,151,.35)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb{background-color:rgba(0,151,222,.3);box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset 0 -1px 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{box-shadow:inset 1px 1px 0 rgba(0,151,222,.15),inset -1px 0 0 rgba(0,151,222,.1)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:hover{background-color:rgba(0,151,222,.6);box-shadow:inset 1px 1px 1px rgba(0,151,222,.37)}.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-thumb:active{background-color:rgba(0,151,222,.75);box-shadow:inset 1px 1px 3px rgba(0,151,222,.5)}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track{border-width:0 1px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track:horizontal{border-width:6px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(255,0,151,.035);box-shadow:inset 1px 1px 0 rgba(255,0,151,.14),inset -1px -1px 0 rgba(255,0,151,.07)}.jfk-scrollbar-borderless.jfk-scrollbar-dark.jfk-scrollbar::-webkit-scrollbar-track:hover{background-color:rgba(0,151,222,.07);box-shadow:inset 1px 1px 0 rgba(0,151,222,.25),inset -1px -1px 0 rgba(0,151,222,.15)}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-thumb{border-width:0 1px 0 1px}.jfk-scrollbar-borderless.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:6px 0 1px}.jfk-scrollbar::-webkit-scrollbar-corner{background:transparent}body.jfk-scrollbar::-webkit-scrollbar-track-piece{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:0 0 0 1px;box-shadow:inset 1px 0 0 rgba(255,0,151,.14),inset -1px 0 0 rgba(255,0,151,.07)}body.jfk-scrollbar::-webkit-scrollbar-track-piece:horizontal{border-width:3px 0 0;box-shadow:inset 0 1px 0 rgba(255,0,151,.14),inset 0 -1px 0 rgba(255,0,151,.07)}body.jfk-scrollbar::-webkit-scrollbar-thumb{border-width:1px 1px 1px 1px}body.jfk-scrollbar::-webkit-scrollbar-thumb:horizontal{border-width:5px 1px 1px}body.jfk-scrollbar::-webkit-scrollbar-corner{background-clip:padding-box;background-color:#f5f5f5;border:solid #fff;border-width:3px 0 0 1px;box-shadow:inset 1px 1px 0 rgba(255,0,151,.14)}.goog-palette{outline:none;cursor:default}
<?php }; ?>
</style>

<?php
if ((!empty($_REQUEST["loginstatus"]))&&($_REQUEST["loginstatus"]=="sukses"))
{ ?>
<script>
jQuery(document).ready(function(){
window.location = "<?php echo $lokasiweb; ?>memberarea/";
})
</script>
<?php
}
?>
<script>
var lakukanlooping=0;
function jexpimp(data1,exps,imps="",indexin="deweedy")
{ if (data1=="")
{return "";}
var doextract=data1;doextract=doextract.split(exps);
if (indexin=="array")
{return doextract;}
if (indexin!="deweedy")
{indexin=parseFloat(indexin);indexin=Math.round(indexin);
 if (doextract[indexin]!="")
{ return doextract[indexin]; }
else
{ return "";}; }
else
{doextract=doextract.join(imps);
return doextract;}
}
function reverseString(str="") {
if (str=="")
  {return "";}
    // Step 1. Use the split() method to return a new array
    var splitString = str.split(""); // var splitString = "hello".split("");
    // ["h", "e", "l", "l", "o"]
 
    // Step 2. Use the reverse() method to reverse the new created array
    var reverseArray = splitString.reverse(); // var reverseArray = ["h", "e", "l", "l", "o"].reverse();
    // ["o", "l", "l", "e", "h"]
 
    // Step 3. Use the join() method to join all elements of the array into a string
    var joinArray = reverseArray.join(""); // var joinArray = ["o", "l", "l", "e", "h"].join("");
    // "olleh"
    
    //Step 4. Return the reversed string
    return joinArray; // "olleh"
}
function getdetectforinvalidsymb(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|:|-|/|-|;|-|?|-|"+'"'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb2(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|,|-|:|-|/|-|;|-|?|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb3(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-| |-|.|-|,|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb4(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function getdetectforinvalidsymb5(datatodo)
{ if (datatodo=="")
{return "";}
var dofilters="!|-|'|-|`|-|&|-|%|-|$|-|#|-|=|-|+|-|~|-|^|-|.|-|,|-|:|-|/|-|;|-|?|-|@|-|"+'"|-|'+'|'+"|-|\\"+"|-|<|-|>";
var dofilters2="";
var dofilindx=0; var doresultz=datatodo;
dofilters=jexpimp(dofilters,"|-|","","array");
for(dofilindx=0;dofilindx<dofilters.length;dofilindx++)
{dofilters2=dofilters[dofilindx];
doresultz=jexpimp(doresultz,dofilters[dofilindx],"");}
return doresultz;
}
function periksaform(variablenya,namakotaknya) {
if ((variablenya=="")||(namakotaknya==""))
{return "lewati";}
var dapatkanisiformnya=jQuery("#"+namakotaknya).val();
 if (jexpimp(variablenya,"^","","1")=="isnan")
{ if (dapatkanisiformnya=="")
  {return "hanyafokus";}
  else
  if (isNaN(dapatkanisiformnya))
  {return "kosongkanisiform";}
  else
  if (dapatkanisiformnya<1)
  {return "kosongkanisiform";}
  else
  {return "lewati";}
}
else
if (jexpimp(variablenya,"^","","1")=="mails")
{ if (dapatkanisiformnya=="")
{return "hanyafokus";}
else
{cekemail(dapatkanisiformnya);
if (emvalid==false)
{emvalid=true;return "kosongkanisiform";}
else
{emvalid=true;return "lewati";};}; }
else
if (jexpimp(variablenya,"^","","1")=="none")
{ if (dapatkanisiformnya=="")
{return "hanyafokus";}
else 
{return "lewati";}
}
else
{return "lewati";}
}
function aturulangtinggiiframe(idiframe,tinggitujuan) {
if ((idiframe=="")||(tinggitujuan==""))
{return false;}
jQuery("#"+idiframe).attr("height",(parseFloat(tinggitujuan)+9)+"px");
}
function formatRupiah(angka="", target="", prefix) {
  if (angka=="")
  {return "";}
  var number_string = angka.replace(/[^,\d]/g, "").toString(),
    split = number_string.split(","),
    sisa = split[0].length % 3,
    rupiah = split[0].substr(0, sisa),
    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  // tambahkan titik jika yang di input sudah menjadi angka ribuan
  if (ribuan) {
    separator = sisa ? "." : "";
    rupiah += separator + ribuan.join(".");
  }

  rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
  if (target=="")
  {return prefix == undefined ? rupiah : rupiah ? "Rp. " + rupiah : "";}
  else
  {jQuery("#"+target).val(prefix == undefined ? rupiah : rupiah ? prefix + rupiah : "");
  return false;}
}
</script>
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/jquery.PrintArea.js"></script>
<?php
$agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{ ?> <link rel=preconnect href="sdk.minepi.com"crossorigin>
 <script src="https://sdk.minepi.com/pi-sdk.js"></script> <?php }; ?>


<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/dataTables/css/jquery.dataTables.min.css" type="text/css" media="all">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/dataTables/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="<?php echo $lokasiweb; ?>plugins/dropdowncostum/chosen.css" type="text/css" media="all">
<script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/dropdowncostum/chosen.jquery.min.js"></script>

<script src="<?php echo $lokasiweb; ?>plugins/md5.min.js"></script>
<style>
.dt-btn {border:0 !important;padding:3px 6px !important;width: auto !important;}
</style>
<script type="text/javascript">

function fildusern(datatarget="") {
var getusernametodoold="";
var getusernametodo="";
if (datatarget=="")
{return false;}
getusernametodo=jQuery("#"+datatarget).val();
if (getusernametodo=="")
    {return false;}
getusernametodo=getdetectforinvalidsymb3(getusernametodo);
jQuery("#"+datatarget).val(getusernametodo);
return false;
}

  
  function recekusernames(datatarget="") {
var getusernametodoold="";
var getusernametodo="";
if (datatarget=="")
{return false;}
getusernametodo=jQuery("#"+datatarget).val();
if (getusernametodo=="")
    {return false;}
getusernametodo=getdetectforinvalidsymb3(getusernametodo);
jQuery("#"+datatarget).val(getusernametodo);
getusernametodoold=jQuery("#"+datatarget+"old").val();

if (getusernametodo!=getusernametodoold)
    {
            jQuery.get('<?php echo $lokasiweb; ?>?docommand=dorecheckusername&angkarupiah='+getusernametodo, function(data){
                if (data!="")
                {alert(data);jQuery("#"+datatarget).val("");jQuery("#"+datatarget).focus();}
            
            return false;
        });
}
return false;
}
var rpsebelumoog=0;
var pisebelumoog=0;

function perbaikitotalpi(angkane="") {
  jQuery.get('<?php echo $lokasiweb; ?>?docommand=chekongkirgk&dihitunglagipitotal=gk&angkarupiah='+(parseFloat(angkane)), function(hasilnyaxongs){
    
    pisebelumoog=parseFloat(hasilnyaxongs);
  })
}

</script>
<link rel="stylesheet" id="elementor-icons-fa-solid-css" href="<?php echo $lokasiweb; ?>/webfonts/solid.min.css" type="text/css" media="all">
<link rel="stylesheet" id="elementor-icons-shared-0-css" href="<?php echo $lokasiweb; ?>/webfonts/fontawesome.min.css" type="text/css" media="all">

<style>
.saghacordion{ -webkit-transition:all .5s ease-in-out !important;-moz-transition:all .5s ease-in-out  !important;cursor:pointer !important; }
.motomobiblocker h3 {text-align: left !important;padding-left:18px !important;}
.catmobieicon {display: block !important;position: absolute !important;margin:2px 0 9px -18px !important;}
.hideonmobileload {display: none !important;}
</style>
<script type="text/javascript">

function doopenpile(datapile="") {

jQuery(".saghacordion .catmobieicon").removeClass("fa-minus");
jQuery(".saghacordion .catmobieicon").addClass("fa-plus");
jQuery(".saghacordion .markernya").addClass("hideonmobileload");
jQuery(".saghacordion .boxuntuktombollihat").removeClass("hideonmobileload");

if (datapile!="") {
jQuery(".boxpileof"+datapile+" .boxuntuktombollihat").addClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .markernya").removeClass("hideonmobileload");
jQuery(".boxpileof"+datapile+" .catmobieicon").addClass("fa-minus");
jQuery(".boxpileof"+datapile+" .catmobieicon").removeClass("fa-plus");
}

}
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.4.1/jspdf.debug.js"></script> 

</head>
 <body class="skin-green" style="background:#fff !important;"  onoffline="klooff();" ononline="kloonlagi();" oncontextmenu="return false;">
<div style="opacity: 0 !important;position: absolute !important;z-index: -1;">
<?php echo $judulweb; ?> is marketplace using SDK (software development kit) of Pi-Network and registered legally at Pi-Network Ecosystem
</div>
<?php 
if (@$gerdeweedysaghakey1!="") { ?>
  <style type="text/css">
    :root {
        <?php for ($iloop=2;$iloop<=9;$iloop++)
        {echo "--purpletrans".$iloop."0:rgba(86,42,121,0.".$iloop.");";};
        ?>
    }

</style>

<script>
var stopreloadwhengone="";
var stbgforrep="";
var settimingg=1000;
var getcurrentonlines=0;
function actfornotfocus() {
stopreloadwhengone="stop";
//matrixreloader();
jQuery("#onlinecounted").load('<?php echo $lokasiweb; ?>?docommand2=cekwhoisonoff');
settimingg=10000;
return false;
}
function actfornotfocusforchatbox() {
stopreloadwhengone="stop";
//matrixreloader();
return false;
}
function actforonfocus() {
stopreloadwhengone="";
settimingg=1000;
matrixreloader();
reloadselectorforchat();
return false;
}
function matrixreloader() {
if (actforonfocus!="stop") {
jQuery("#onlinecounted").load('<?php echo $lokasiweb; ?>?docommand2=cekwhoisonoff&metodz=ceks');
//setTimeout("matrixreloader()", settimingg);
}
else
{jQuery("#onlinecounted").load('<?php echo $lokasiweb; ?>?docommand2=cekwhoisonoff');return false;}
}
 var cekketinggan=0;
function bukaataugk(todo="") {
if (todo=="buka")
{ reloadselectorforchat();
matrixreloader();
jQuery(".forfront").hide();jQuery(".mainboxofchat").show("slow");
}
else
{matrixreloader();jQuery(".mainboxofchat").hide();jQuery(".forfront").show();}
return false;
}
function reloadselectorforchat() {
if (parseFloat(jQuery("#onlinecounted").html())!=getcurrentonlines)
{getcurrentonlines=parseFloat(jQuery("#onlinecounted").html());
jQuery("#boxofswitchchatoofuser").load('<?php echo $lokasiweb; ?>?docommand2=cekwhoisonoff&metodz=loadforselect&selectz='+jQuery("#boxofswitchchatoofuser").val());
}

loadtochitchatbox();
return false;
}
function loadtochitchatbox() {
if ((stopreloadwhengone=="stop")&&(jQuery("#boxofswitchchatoofuser").val()!="")) {
return false;
}
jQuery("#chatzisi").html("Now Loading ...");
if (jQuery("#boxofswitchchatoofuser").val()=="")
{jQuery("#chatzisi").html("");return false;}
nu = new Date();
hr = nu.getHours();
min = nu.getMinutes();
sec = nu.getSeconds();
var getall="";
if(hr<="9"){hr = "0" + hr;} else {hr = "" + hr;}
if(min<="9"){min = "0" + min;} else {min = "" + min;}
if(sec<="9"){sec = "0" + sec;} else {sec = "" + sec;}
hrc = hr.substring(0,1);
hrd = hr.substring(1,2);
ex = "" + hrc + "" + hrd;
minc = min.substring(0,1);
mind = min.substring(1,2);
x2 = "" + minc +"" + mind;
secc = sec.substring(0,1);
secd = sec.substring(1,2);
z3 = "" + secc + "" + secd;
getall=ex+":"+x2+":"+z3;
jQuery("#chatzisi").load('<?php echo $lokasiweb; ?>?docommand2=loadisianchat&selectz='+jQuery("#boxofswitchchatoofuser").val()+"&tameng="+getall+"&getselrep="+stbgforrep);
return false;
}
function hapussorotasemen() {
jQuery(".sorotansemen").removeClass("sorotansemen");
}
function thisreplyfor(argument="") {
if (argument=="")
    {return false;}
  stbgforrep=argument;
jQuery(".sorotansemen").removeClass("sorotansemen");
jQuery("#chatboxfor"+argument).addClass("sorotansemen");
jQuery("#focusonchatboxfor"+argument).focus();
}
</script>
<style>
.chatxbox {background:#01afff !important; background: -moz-linear-gradient(left, #01afff, 0.4, #01afff, 0.7, #fcb34c, #fcb34c) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, #01afff),color-stop(0.4, #01afff),color-stop(0.7, #fcb34c),color-stop(1, #fcb34c)) !important; min-height: 13px;margin: 9px 0 !important;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;width: auto;cursor:pointer;background:var(--purpletrans90);min-height: 10px;max-height: 84%;margin:0px;padding:7px !important;overflow-x:hidden !important;overflow-y:auto !important;position: fixed;z-index: 9999;right:0;bottom:0;border:1px solid rgba(252,179,76,0.9);border-right: 0;border-bottom: 0; color:#fff;font-size: 90% !important;}
.mainboxofchat {width:82vw;min-height:50%;display:none;}
#chatzisi {width:98% !important;padding: 7px;background: #fff;margin:5px 0;overflow-x:hidden;overflow-y:auto !important;min-height: 27vh;max-height: 58vh;}
#chatertextbox {width:99% !important;padding:7px;background: #fff;color:#000;}
#boxofswitchchatoofuser {width:87% !important;color:#000 !important;}
.mainboxofchat .form-fields:first-child {width:93% !important;display: inline-flex !important;margin-left:-12px;vertical-align: top !important;} 
.mainboxofchat .form-fields:last-child {width:6% !important;display: inline-flex !important;padding: 17px 0 0 10px;vertical-align: top !important;}
#chatzisi div.rootbox {padding:6px 5px;margin-top:-20px;border-bottom:1px dashed var(--purpletrans90) !important;color:#000 !important;width:98% !important;}
#chatzisi div.rootbox:last-child {border-bottom:0;}
#chatzisi div.rootbox img {width: 99%;display:block;position:relative;margin:5px auto; }
#chatzisi div.littlenotifs {margin-top:8px;font-size: 50% !important;}
#chatzisi div.sorotansemen {background:var(--purpletrans70) !important; color:#fff !important;}
@media (min-width:0px) and (max-width:1000px){
    .mainboxofchat .form-fields:first-child {width:77% !important;} .mainboxofchat .form-fields:last-child {width:20% !important;}
    #boxofswitchchatoofuser {width: 82.5% !important;}
    #chatzisi {width: 93.5% !important;}
}
</style>
<div style="color:#fff !important;text-shadow: 0 0 2px #000 !important;" class="chatxbox forfront" onclick="bukaataugk('buka');">
Online: <span id="onlinecounted">0</span>
</div>

<div class="chatxbox mainboxofchat" onfocus="actforonfocus();" onkeyup="actforonfocus();"  onmouseover="actforonfocus();" onmouseout="actforonfocus();">
<select class="deweedycustom validate[required]" id="boxofswitchchatoofuser" >
</select> <i title='close chat box' class='calactdanger fas fa-minus' style='cursor:pointer;padding:9px !important;margin-left: 15px !important;'  onclick="bukaataugk('gk');"></i>
<div id="chatzisi">

</div>
<script type="text/javascript">
    function dorepling(datax="") {
      stbgforrep=datax;
        jQuery("#boxforshoetempe").html(jQuery("#showtempeof"+datax).html());
        jQuery("#boxforrepplying").val(datax);
        jQuery("#boxforshoetempe").show();
        jQuery("#chatertextbox").focus();
        jQuery("#boxtochat").val(jQuery("#boxofswitchchatoofuser").val());
    }
    function typimychat() {
        jQuery("#boxtochat").val(jQuery("#boxofswitchchatoofuser").val());
      jQuery("#coredetailingtypo").val(jQuery("#chatertextbox").html());
    }
    function kirim2pesannya() {
nu = new Date();
hr = nu.getHours();
min = nu.getMinutes();
sec = nu.getSeconds();
var getall="";
if(hr<="9"){hr = "0" + hr;} else {hr = "" + hr;}
if(min<="9"){min = "0" + min;} else {min = "" + min;}
if(sec<="9"){sec = "0" + sec;} else {sec = "" + sec;}
hrc = hr.substring(0,1);
hrd = hr.substring(1,2);
ex = "" + hrc + "" + hrd;
minc = min.substring(0,1);
mind = min.substring(1,2);
x2 = "" + minc +"" + mind;
secc = sec.substring(0,1);
secd = sec.substring(1,2);
z3 = "" + secc + "" + secd;
getall=ex+":"+x2+":"+z3;
stbgforrep="";
        jQuery.post('<?php echo $lokasiweb; ?>?docommand2=savechatbro&formname=inputanchateran'+"&tameng="+getall,jQuery("#formchattochats").serialize(), function(data){
stopreloadwhengone="";
settimingg=1000;
matrixreloader();
reloadselectorforchat();
hapusanchaterbox();
return false;
        });
        return false;
    }
    function hapusanchaterbox() {
      stbgforrep="";
        jQuery("#boxtochat").val(jQuery("#boxofswitchchatoofuser").val());
        jQuery("#boxforshoetempe").hide();
        jQuery("#boxforshoetempe").html("");
        jQuery("#boxforrepplying").val("");
        jQuery("#chatertextbox").html("");
        jQuery("#coredetailingtypo").val("");
        jQuery("#chatertextbox").focus();
    }
  </script>
<div style="min-height:30px;overflow-x: hidden;overflow-y:auto;border:1px solid #eaeaea;padding:5px;margin:13px 0 5px 0 !important;display: none;position:relative;background:#fff;color:#000;width:98.3%;" id="boxforshoetempe"></div>

<form style="padding: 0px 12px !important;margin-bottom: -4px !important;" class="dt-contact-form dt-form privacy-form" method="post" enctype='multipart/form-data' id="formchattochats" onsubmit="kirim2pesannya(); return false;">

<div class="form-fields">
<div contenteditable="true" id="chatertextbox" onkeyup="typimychat();" onblur="typimychat();" style="min-height:30px;overflow-x: hidden;overflow-y:auto;border:1px solid #eaeaea;padding:5px;margin-top:13px !important;" class="deweedycustom">
</div>
<textarea id="coredetailingtypo" readonly style="display: none;" class="deweedycustom validate[required]" placeholder="<?php echo @ucwords(@expimpd($formsource2[$iloopform],"_"," "));?>" name="inputanchateran[]" ><?php echo @lihatisikolomtertentu($tabletarget,$formsource[0],$loadfromiddata,$formsource[$iloopform]); ?></textarea>
<input type="text" id="boxforrepplying" name="inputanchateran[]" value="" style="display: none;">
<input type="text" id="boxfromchat" value="<?php echo @$gerdeweedysaghakey1; ?>" name="inputanchateran[]" style="display: none;"/> <input type="text" id="boxtochat" name="inputanchateran[]" value="" style="display: none;" >
</div>

<div class="form-fields">
    <button type="button" class="calactdanger" style="width: auto;padding:9px;border:0;border-radius:10% 0 0 10%;" onclick="hapusanchaterbox();"><i class='fas fa-eraser' style="color:#fff !important;"></i></button> <button type="submit" class="caleveact" style="width: auto;padding:9px;border:0;border-radius:0 10% 10% 0;"><i class='fas fa-mail-bulk' style="color:#fff !important;"></i></button></div>
</form>

</div>
<?php }; ?>
<div id="tempconsole2" style="display:none;position:absolute;z-index: -1;"></div>
<script type="text/javascript">
    jQuery(document).ready(function(){
<?php
if ($runonmobile!="mobile") { ?>
    document.body.addEventListener("keydown", function(event) {
  if (event.code == "F12") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
  if (event.getModifierState("Control")  && event.code == "KeyU") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
  if (event.getModifierState("Control") && event.getModifierState("Shift") && event.code == "KeyI") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
  if (event.getModifierState("Control") && event.getModifierState("Shift") && event.code == "KeyJ") {
    document.location='<?php echo $lokasiweb; ?>protection.php';
    event.preventDefault();
  }
});
   jQuery(document).bind("contextmenu",function(e) {
     e.preventDefault();
});
 <?php }; ?>
//        Pi.init({ version: "2.0", sandbox: true });
//        alert("This Website is still under construction");
    })
</script>

<script>
function klooff() {
jQuery("#globalbigbox").hide();
jQuery("#untukoffaja").show("slow");
}
function kloonlagi() {
jQuery("#untukoffaja").hide();
jQuery("#globalbigbox").show();
}
</script>
<div id="untukoffaja" style="display:none;margin:0 !important;padding:0 !important;clear:both;"><h1 style="width:100%;padding-top:13vh;text-align:center;">Koneksi Internet Anda terputus atau sedang tidak stabil</h1></div>


<div id="globalbigbox" style="margin:0 !important;padding:0 !important;clear:both;">  
<script type="text/javascript">
var globalusernamesz="";
var globalusernamesdonz="";
var globalusernamesztukformdaftar="";

var latz="<?php echo @expimpd(@lihatisikolomtertentu("nowilovemiyaryona","newloveer",@$deweedysaghakey1,"iwannakissher"),"**","","0x"); ?>"; 
var longz="<?php echo @expimpd(@lihatisikolomtertentu("nowilovemiyaryona","newloveer",@$deweedysaghakey1,"iwannakissher"),"**","","1x"); ?>";
var kodezpecahan="";
var kitishippecahan="";

var latzforkurir=""; 
var longzforkurir="";


function aturulangkodepos(boxofkodepos="",boxofcityname="") {
if ((boxofkodepos=="")||(boxofcityname==""))
{return false;}
if (latz!="") {
jQuery(boxofkodepos).val(kodezpecahan);
jQuery(boxofcityname).val(kitishippecahan);
}
}
function magicinmybones(bonlat="",bonlong="") {
if ((bonlat=="")||(bonlong==""))
{
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
return false;}
//jQuery("#justmeusos").attr("src","<?php echo $lokasiweb; ?>testmaps.php?dimanatuh=" + bonez.coords.latitude + "||" + bonez.coords.longitude);
jQuery.ajax({
  headers: { 'x-my-custom-header': 'localhost' },
crossDomain: true,
   dataType: 'jsonp',
              type: "GET",
              url: "https://api.opencagedata.com/geocode/v1/json?q="+bonlat+"+"+bonlong+"&key=f11c1de36cce45d98936c83757a325dd&no_annotations=1&language=en", 
              
              success: function(data){
                  if (data.status.code==200)
                  {
                      if (data.total_results>=1)
                      {
//                          jQuery("#addr").html(data.results[0].formatted);
                          kodezpecahan=data.results[0].formatted; kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-3)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");

                     if (isNaN(kodezpecahan)) {
                          kodezpecahan=data.results[0].formatted;
                           kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-2)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");    
                      }


  //                        jQuery("#addr").html(jQuery("#addr").html()+"<br/>"+kodezpecahan+" "+kitishippecahan);
                      }
                      else
                      {
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda");
  //                        jQuery("#addr").html("Alamat tidak diketahui");
                      }
                  }
                  else
                  {
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda");
    //                  jQuery("#addr").html("Alamat tidak diketahui");
                  }
              },
              error: function(xhr, err){
latz=""; 
longz="";
kodezpecahan="";
kitishippecahan="";
//alert("Terjadi Kegagalan Mendeteksi Lokasi Anda, saat ini fitur ini sedang diperbaiki");
//                  jQuery("#addr").html("Masih Error");
              }
          });
}
function alamatgkjalannih(bonlat="",bonlong="",boxtujuan="") {
if ((bonlat=="")||(bonlong=="")||(boxtujuan==""))
{return false;}
jQuery.ajax({
  headers: { 'x-my-custom-header': 'localhost' },
crossDomain: true,
   dataType: 'jsonp',
              type: "GET",
              url: "https://api.opencagedata.com/geocode/v1/json?q="+bonlat+"+"+bonlong+"&key=2526aa664d3744aba23700a5b41d59ab&no_annotations=1&language=en", 
              
              success: function(data){
                  if (data.status.code==200)
                  {
                      if (data.total_results>=1)
                      {
                          jQuery("#"+boxtujuan).html(data.results[0].formatted);
                          kodezpecahan=data.results[0].formatted; kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-3)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");

                     if (isNaN(kodezpecahan)) {
                          kodezpecahan=data.results[0].formatted;
                           kodezpecahan=kodezpecahan.split(","); kodezpecahan=kodezpecahan[(parseFloat(kodezpecahan.length)-2)];
                          kitishippecahan=kodezpecahan.split(" "); kitishippecahan=kitishippecahan[(parseFloat(kitishippecahan.length)-1)];
                          kitishippecahan=kodezpecahan.split(kitishippecahan); kitishippecahan=kitishippecahan.join("");
                          kodezpecahan=kodezpecahan.split(kitishippecahan); kodezpecahan=kodezpecahan.join("");    
                      }
//                        jQuery("#"+boxtujuan).html(jQuery("#"+boxtujuan).html()+"<br/>"+kodezpecahan+" "+kitishippecahan);
                      }
                      else
                      {
                          jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
                      }
                  }
                  else
                  {
                  jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
                  }
              },
              error: function(xhr, err){
                  jQuery("#"+boxtujuan).html("Alamat tidak diketahui");
              }
          });
}
function dapetinnihlokz() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(tamp1ilinlokz);
setTimeout("dapetinnihlokz()", 1000);
  } else { 
alert("<?php echo $resident[4]; ?>");
return false;
  }

}
function tamp1ilinlokz(bonez) {
if (latz==bonez.coords.latitude)
{return false;}
latz=bonez.coords.latitude; 
longz=bonez.coords.longitude;
jQuery("#tempconsole2").load("<?php echo $lokasiweb; ?>?docommand=simpemetaanlokasikurir&dataindexer="+ latz + "**" + longz);
//magicinmybones(latz,longz);
//jQuery("#justmeusos").attr("src","<?php echo $lokasiweb; ?>testmaps.php?dimanatuh=" + bonez.coords.latitude + "||" + bonez.coords.longitude);
}

jQuery(document).ready(function(){
dapetinnihlokz();
// alert(MD5.generate("Example string")); untuk generate md5 di javascript
})
function detectusn4low(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
}
function detectusn4low2(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb5(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
}
function detectusn4lowz(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
reselectculture('spesialpack16','spesialpackloadendpos','loadendpos');
}
function detectusn4lowz2(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}

if (jQuery("#"+boxtobox).val()=="")
{return false;}
tampungzuser=getdetectforinvalidsymb4(jQuery("#"+boxtobox).val());
jQuery("#"+boxtobox).val(tampungzuser);
reselectculture('spesialpack16','spesialpackloadendpos','loadendpos');
}
var getallforsbhow=""; var getallforsbhow1="";  var getallforsbhow2=""; var getallforsbhow3="";
function pindahannega(packx="") {
getallforsbhow=jQuery("#spesialpackcountry"+packx).val();
jQuery("#selectedcountri"+packx).attr("src","<?php echo $lokasiweb."box/fla1x1/"; ?>"+jexpimp(getallforsbhow,"**","","1x")+".svg");
getallforsbhow1=jexpimp(getallforsbhow,"**","","0x");
if (getallforsbhow1=="plus62") { jQuery(".theoldformforoutsideindo"+packx).hide();
jQuery(".pakdetailforindoonly"+packx+" * * ").attr("required","required"); jQuery(".pakdetailforindoonly"+packx+" select").attr("required","required");
jQuery(".pakdetailforindoonly"+packx).show();
if (packx=="vendor")
{ <?php for ($ivendor=13;$ivendor<=17;$ivendor++) { ?> jQuery("#mainvendorspesialpack<?php echo $ivendor; ?>").attr("readonly","readonly");  <?php }; ?>
}
} else {jQuery(".pakdetailforindoonly"+packx+" * * ").removeAttr("required");jQuery(".pakdetailforindoonly"+packx+" select").removeAttr("required"); jQuery(".pakdetailforindoonly"+packx).hide(); jQuery(".theoldformforoutsideindo"+packx).show();
if (packx=="vendor")
{ <?php for ($ivendor=13;$ivendor<=17;$ivendor++) { ?> jQuery("#mainvendorspesialpack<?php echo $ivendor; ?>").removeAttr("readonly");<?php }; ?>
}
 }
getallforsbhow1=jexpimp(getallforsbhow1,"lus","","1x");
//jQuery(".pakdetailforindoonly"+packx+" * * ").attr("style","opacity:0 !important;");
}

function cekformartangka() {
if (isNaN(jQuery("#mainspesialpack9").val())) {
    jQuery("#mainspesialpack9").val("");
}
getallforsbhow=jQuery("#spesialpackcountry").val();
getallforsbhow1=jexpimp(getallforsbhow,"**","","0x");
getallforsbhow1=jexpimp(getallforsbhow1,"lus","","1x");
getallforsbhow2=jQuery("#mainspesialpack9").val(); getallforsbhow3 = getallforsbhow2.substring(0, 1);
if (getallforsbhow3==0) {
getallforsbhow3 = getallforsbhow2.substring(1,getallforsbhow2.length);
 jQuery("#mainspesialpack9").val(getallforsbhow3);
}
getallforsbhow2=jQuery("#mainspesialpack9").val(); getallforsbhow3 = getallforsbhow2.substring(0, getallforsbhow1.length);
if (getallforsbhow3==getallforsbhow1) {
getallforsbhow3 = getallforsbhow2.substring(getallforsbhow1.length,getallforsbhow2.length);
 jQuery("#mainspesialpack9").val(getallforsbhow3);   
}
getallforsbhow2=jexpimp(getallforsbhow,"**","","0x");
getallforsbhow3="+"+jexpimp(getallforsbhow2,"lus","","1x")+jQuery("#mainspesialpack9").val();
jQuery("#mainphonstosave").val(getallforsbhow3);
}
<?php
if (empty($gerdeweedysaghakey1))
{ ?>
function loadxvideos(boxtobox="") {
var tampungzuser="";
if (boxtobox=="")
{return false;}
if (boxtobox=="parentreloadedbecauseitslogin")
{
window.location.href='<?php echo $lokasiweb; ?>memberarea/?<?php echo (@$_REQUEST["launchfor"]==="mobile"?"launchfor=mobile&":""); ?>';
return false;    
}
if (jQuery("#"+boxtobox).val()=="")
{ alert("Masukkan username terlebih dahulu"); jQuery("#"+boxtobox).focus();
return false;}
tampungzuser=getdetectforinvalidsymb3(jQuery("#"+boxtobox).val());
jQuery("#boxforxvideos").attr("src","<?php echo $lokasiweb; ?>saghatracez.php?outofbox="+tampungzuser);
jQuery("#boxforxvideos").show();
jQuery("#focusforfacedet"+boxtobox).focus();
jQuery("#"+boxtobox).val(tampungzuser);
//jQuery("#imgfrontdesk").hide();
}

<?php }; ?>

<?php $agenrahasiasaghaitx=@explode("PiBrowser",$_SERVER['HTTP_USER_AGENT']);$agenrahasiasaghaitx2=@explode("wv",$_SERVER['HTTP_USER_AGENT']);
if ($runonbroco=="mobilep1")
{ ?>const Pi = window.Pi; <?php }; ?>
  

</script>
<style type="text/css">
  .judulberanimasiblue2 {  background: -moz-linear-gradient(left, #ffffff, 0.4, #ffffff, 0.5, #1234ff, 0.6, #ffffff, #ffffff); 
  background: -webkit-gradient(linear,left top,right top,color-stop(0, #ffffff),color-stop(0.4, #ffffff),color-stop(0.5, #1234ff),color-stop(0.6, #ffffff),color-stop(1, #ffffff)); 
color:#ffffff;  
  -moz-background-clip: text;
  -webkit-background-clip: text;
  
  -moz-text-fill-color: transparent;
  -webkit-text-fill-color: transparent;
  -webkit-transition:all 2.5s ease-in-out ;-moz-transition:all 3.5s ease-in-out ;
  
  font-size:162%;
  font-weight: bolder;
  text-shadow: none;
  padding: 0;
  width: auto;
  -webkit-animation:slidetounlock 7s infinite;
  -webkit-text-size-adjust: none;}
</style>
  <!-- Preloader -->
<div id="preloader">
<div id="status">&nbsp;</div> </div> <!-- WRAPPER -->
<div class="wrapper"> <!-- HEADER --> <header style="border-color:#6E4A88; border-color:#6E4A88; background: #6E4A88; 
  background: -moz-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%, rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,rgba(49, 38, 0, 0.9)), color-stop(50%,rgba(204, 178, 0, 0.7)), color-stop(100%,rgba(49, 38, 0, 0.9)));  
  background: -webkit-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -o-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -ms-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%);   
  background: linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='rgba(49, 38, 0, 0.9)', endColorstr='rgba(204, 178, 0, 0.7)',GradientType=0 ); -moz-box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset; -webkit-box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset; box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset;" class="header sides header-simple">
<div style="">

<div class="hbottom right-pos">
<div class="container">


</div>
<div style="display:none !important;" class="col-md-4 col-sm-3 logo not-sticky"> <a href="#"><img src="<?php echo $lokasiweb; ?>box/logo_header.png" alt="<?php echo $judulweb; ?>"></a> </div>
<div style="display:none;" class="col-md-4 contact-info"> <a href="<?php echo $walink; ?>" target="_blank"><span class="phone">WA: <?php echo $notel; ?> </span></a> <a class="a-email" href="mailto:<?php echo $alamatemail; ?>"><?php echo $alamatemail; ?></a> </div>
<style>
.icon-bar {background:#fff !important;}
</style>
<script type="text/javascript">
  function changeburger() {
    if (jQuery(".custody").css("display")=="none")
      { jQuery("#tombolizasin").attr("style","color:#fff;font-size: 22px;");
        jQuery("#tombolizasin").removeClass("fa-language");
        jQuery("#tombolizasin").addClass("fa-chevron-up");
       }
    else
      { jQuery("#tombolizasin").attr("style","color:#fff;font-size: 36px;");
        jQuery("#tombolizasin").removeClass("fa-chevron-up");
        jQuery("#tombolizasin").addClass("fa-language");
      }
  }
</script>
<div style="display:none;" class="col-md-8 col-sm-10 mainmenu" onclick="changeburger();"> <button type="button" style="z-index:1;" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-collapse"> <span id="tombolizasin" style="color:#fff;font-size: 36px;" class="fa fa-language"></span> </button>
<style>
.navbar-nav li a {color:#fff !important;}
.navbar-nav li a:hover, .menuonactcure {color:#F8EF09 !important;} .menuonactcurex {color:#0790F1 !important;}
.whiledesk {font-size: 25px !important;margin-top:23px !important;}
  
@media (min-width:0px) and (max-width:767px){
.custody .caret {display: none !important;}

.whiledesk {display: none !important;} .whilehp {display: block;}
}
@media (min-width:768px) {
    .custody { right:0 !important;position:absolute !important; }
    .custody .dropdown-menu {    margin-top:-30px !important;}
.whiledesk {display: block !important;}  .whilehp {display: none;}
 }

</style>
<div class="collapse custody navbar-collapse" id="navbar-collapse"> <nav> <ul class="nav navbar-nav text-center">
 </nav> </div> </div> </div> </div>


<style>
.sidemenubuts {padding:5px 6px 5px 9px;
background:rgba(49, 38, 0, 0.8) !important; background: -moz-linear-gradient(left, rgba(49, 38, 0, 0.8), 0.4, rgba(49, 38, 0, 0.8), 0.7, rgba(204, 178, 0, 0.9), rgba(204, 178, 0, 0.9)) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, rgba(49, 38, 0, 0.8)),color-stop(0.4, rgba(49, 38, 0, 0.8)),color-stop(0.7, rgba(204, 178, 0, 0.9)),color-stop(1, rgba(204, 178, 0, 0.9))) !important;
  font-size: 117% !important;position: absolute !important;border-right: 2px solid rgba(123, 123, 123, 0.7);border-bottom: 2px solid rgba(123, 123, 123, 0.7);!important;color:#fff !important;
text-decoration:none;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;cursor:pointer;z-index: 9999;
overflow: hidden !important;
}
.sidemenubuts .mainicon.sidemenubuts .mainicon2 {font-size: 135% !important;}
.sidemenubuts .mainicon2 {font-size: 135% !important;float:right;margin:-28px -3px -28px -28px;display: none;}
.sidemenubuts .avengerxsquad {display: none;font-weight: bold !important;padding:0 8px 45px 0 !important;<?php echo (@$runonmobile==="desk"?"margin-top: 0px !important;":"margin-top: -28px !important;"); ?>height:100% !important;overflow-y: scroll !important;}
.sidemenubuts .avengerxsquad div {padding:7px 7px 7px 3px !important;}
.sidemenubuts .avengerxsquad * {color:rgba(255, 255, 255, 1) !important;-webkit-text-stroke-width: 2px; -webkit-text-stroke-color: rgba(2, 2, 2, 0.2) !important;letter-spacing: 1.5px !important; }
.sidemenubuts .avengerxsquad *:hover,.sidemenubuts .menuonactcurex {color:#ffff00 !important;}
</style>
<script>
  var sidemenubutspos="xxx";
  function onsidemenusopen() {
      jQuery(".sidemenubuts").attr("style","padding:30px 7px 5px 9px;height:100vh;border-bottom:0px;");
      jQuery(".avengerxsquad").show("slow");
      jQuery(".mainicon2").show("slow");
      jQuery(".mainicon").hide("slow");
      jQuery(".spanmenu").hide("slow");
  }

  function onsidemenusclose() {
          jQuery(".avengerxsquad").hide("slow");
      jQuery(".sidemenubuts").removeAttr("style");
      jQuery(".mainicon").show("slow");
      jQuery(".mainicon2").hide();
      jQuery(".spanmenu").show("slow");
  }
</script>

<div class="sidemenubuts">
  <i onclick="onsidemenusclose();" class="mainicon2 fas fa-window-close"></i>
  
<img onclick="onsidemenusopen();" class="mainicon " src="<?php echo $lokasiweb; ?>box/smd_logo.png" alt="<?php echo $judulweb; ?>" style="border:1px solid #fff !important;background:#fff !important;border-radius: 50% !important;width: 36px !important;"><br/><span class="spanmenu">menu</span>
<div class="avengerxsquad">


<div class="active" style="text-align:center !important;"><a href="<?php echo $lokasiweb; ?>">
<img src="<?php echo $lokasiweb; ?>box/smd_logo.png" alt="<?php echo $judulweb; ?>" style="border:1px solid #fff !important;background:#fff !important;border-radius: 50% !important;"></a> </div>
<div><a href="#" onclick="closeopenbigbox();"><i  class=' fas fa-shopping-cart '></i>&nbsp;<span class="wordofcars"><?php echo $muateigo1[3]; ?></span></a> </div>
<div><a href="#" onclick="getlangchange();"><i  class=' fas fa-magic '></i>&nbsp;<span><?php echo $resident[25]; ?></span></a>

<script type="text/javascript">
  function getlangchange() {
 if (jQuery(".discoverlang").css("display")=="none")
 {jQuery(".discoverlang").show("slow");}
else
 {jQuery(".discoverlang").hide("slow");}   
  }
</script>
<style type="text/css">
.discoverlang {width:100%;background:rgba(204, 178, 0, 0.9);padding:4px;display: none;margin-top: 7px !important;border:1px  dashed #a907e5;height: auto !important;}
.discoverlang li {list-style: none !important;padding:6px 3px;border-bottom:1px dashed #a907e5;}
.discoverlang li:last-child {border-bottom: 0;margin-bottom: -22px !important;}
.discoverlang * {vertical-align: top !important;color:#a907e5;} .discoverlang *:hover {color:#d18f00;}
.discoverlang img,.discoverlang li img {align: left !important;width:36px !important;height:27px !important;margin-right: 13px;}
</style>
<div class="discoverlang">
<script>
function kuranglangsing(siapa="en") {

  jQuery("#siapakuranglangsing").load("<?php echo $lokasiweb; ?>?docommand=bahasapanih&langsungpaham="+siapa);
window.location.href='<?php echo $lokasiweb; ?><?php echo ($sekarangdimana==="beranda"?"":$sekarangdimana."/"); ?><?php echo (@$_REQUEST["launchfor"]==="mobile"?"?launchfor=mobile&":""); ?>';
}
</script>
<div id="siapakuranglangsing" style="display:none;"></div>
<ul style="height: auto !important;">
<?php 
$pathzp = "nihongo/";
if (is_dir($pathzp))
{ $isi_dirzp = @opendir($pathzp);
if (!($isi_dirzp))
{die("Ada Bagian Folder Sistem yang tidak ada, harap hati-hati");}
$loopscans=$loopnumber=0;
while ($filezp = readdir($isi_dirzp)) {
$scanallfile = scandir($pathzp);
$filezpx=$scanallfile[$loopnumber];
$gettodelete=substr($filezpx, 0, 2);
$loopnumber=$loopnumber+1;
if (($filezpx=="index.php")||($filezpx=="..")||($filezpx==".")||($filezpx==".DS_Store")||($gettodelete=="._"))
{continue;};

if (is_dir($pathzp.$filezpx))
{
$namafiledatabasedefaultx="nihongo/".$filezpx."/detailnya.txt";
if (file_exists($namafiledatabasedefaultx)) // lakukan fungsi upload database
{ $datafilex = fopen($namafiledatabasedefaultx,"r+"); 
$bacafilenyax = fread($datafilex, filesize($namafiledatabasedefaultx));

?> 
<li><a href="#" onclick="kuranglangsing('<?php echo $filezpx; ?>');"><img src="<?php echo $lokasiweb."nihongo/".$filezpx."/susubendera.png"; ?>" ><span ><?php echo $bacafilenyax; ?></span></a></a> </li>

<?php 


}
}

}
closedir($isi_dirzp);
 }
?>
 </ul>
 </div>

</div>

<div><a href="<?php echo $lokasiweb; ?>donasi/"><i class=' fab fa-megaport <?php echo ($sekarangdimana==="donasi"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="donasi"?" menuonactcurex ":""); ?>">
<?php
if ((!empty($gerdeweedysaghakey1))&&(!empty($gerdeweedysaghakey3))&&(!empty($gerdeweedysaghakey2)))
{ $langs=$muateigo1[2];}
else
{ $langs=$muateigo1[1];} echo $langs; ?>
</span></a> </div>
<?php
if ((!empty($gerdeweedysaghakey1))&&(!empty($gerdeweedysaghakey3))&&(!empty($gerdeweedysaghakey2)))
{ ?>
<div><a href="<?php echo $lokasiweb; ?>memberarea/?directslinks=member"><i class=' fas fa-edit <?php echo ($sekarangdimana==="memberarea"?($_REQUEST["directslinks"]==="dapur"?"":" menuonactcurex "):""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="memberarea"?(@$_REQUEST["directslinks"]==="dapur"?"":" menuonactcurex "):""); ?>"><?php echo $muateigo1[4]; ?></span></a> </div>
<div><a href="<?php echo $lokasiweb; ?>?metode=logoutmarketplaces"><i  class=' fas fa-power-off'></i>&nbsp;<span class=""><?php echo $muateigo1[6]; ?></span></a></a> </div>

<?php
if ((@$gerdeweedysaghakey1==mengacakstring("2025foreverptkawanuavipi",5))||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="admin")||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="vendor")) {
 ?>
 
<div><a href="<?php echo $lokasiweb; ?>memberarea/?directslinks=dapur"><i class=' fas fa-screwdriver <?php echo ($sekarangdimana==="memberarea"?($_REQUEST["directslinks"]==="dapur"?" menuonactcurex ":""):""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="memberarea"?(@$_REQUEST["directslinks"]==="dapur"?" menuonactcurex ":""):""); ?>"><?php echo $muateigo1[12]; ?></span></a> </div>
<?php }; ?>

<?php if (@$gerdeweedysaghakey1==mengacakstring("2025foreverptkawanuavipi",5)) 
{ ?><div><a href="<?php echo $lokasiweb; ?>setan/"><i  class=' fas fa-ruler <?php echo ($sekarangdimana==="setan"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="setan"?" menuonactcurex ":""); ?>">Setting</span></a></a> </div>
<?php }; ?>
<div><a href="<?php echo $lokasiweb; ?>event/"><i  class=' fas fa-chess <?php echo ($sekarangdimana==="event"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="event"?" menuonactcurex ":""); ?>">Event</span></a></a> </div>


<?php if ((@$gerdeweedysaghakey1==mengacakstring("2025foreverptkawanuavipi",5))||(@lihatisikolomtertentu("data_pioneerweb","dataidutama_pioneer",@$gerdeweedysaghakey1,"level_akun")=="admin")) 
{ ?><div><a href="<?php echo $lokasiweb; ?>arts/"><i  class=' fas fa-book-open <?php echo ($sekarangdimana==="arts"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="arts"?" menuonactcurex ":""); ?>"><?php echo $muateigo1[5]; ?></span></a></a> </div>
<?php }; ?>

<div><a href="<?php echo $lokasiweb; ?>tukangkirim/"><i  class=' fas fa-shipping-fast <?php echo ($sekarangdimana==="tukangkirim"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="tukangkirim"?" menuonactcurex ":""); ?>"><?php echo $resident[7]; ?></span></a></a> </div>

<div><a href="<?php echo $lokasiweb; ?>laporan/"><i  class=' fas fa-briefcase <?php echo ($sekarangdimana==="laporan"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="laporan"?" menuonactcurex ":""); ?>"><?php echo $muateigox[23]; ?></span></a></a> </div>
<?php
}
 ?>
<div><a href="<?php echo $lokasiweb; ?>gems/"><i  class=' fas fa-gamepad <?php echo ($sekarangdimana==="gems"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="gems"?" menuonactcurex ":""); ?>">Games</span></a></a> </div>


<div><a href="<?php echo $lokasiweb; ?>about/"><i  class=' fas fa-hotel <?php echo ($sekarangdimana==="about"?" menuonactcurex ":""); ?>'></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="about"?" menuonactcurex ":""); ?>"><?php echo $muateigo1[7]; ?></span></a></a> </div>

<div><a href="<?php echo $lokasiweb; ?>video/"><i class="fas fa-video <?php echo ($sekarangdimana==="video"?" menuonactcurex ":""); ?>"></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="video"?" menuonactcurex ":""); ?>"><?php echo $muateigo1[10]; ?></span></a></div>
<div><a href="<?php echo $lokasiweb; ?>anggota/"><i class="fas fa-memory <?php echo ($sekarangdimana==="anggota"?" menuonactcurex ":""); ?>"></i>&nbsp;<span class=" <?php echo ($sekarangdimana==="anggota"?" menuonactcurex ":""); ?>"><?php echo $muateigo1[11]; ?></span></a></div>

</div>

</div>
  <style type="text/css">
  
 .sidewawalkslam {background:rgba(49, 38, 0, 0.8) !important; background: -moz-linear-gradient(left, rgba(49, 38, 0, 0.8), 0.4, rgba(49, 38, 0, 0.8), 0.7, rgba(204, 178, 0, 0.8), rgba(204, 178, 0, 0.8)) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, rgba(49, 38, 0, 0.8)),color-stop(0.4, rgba(49, 38, 0, 0.8)),color-stop(0.7, rgba(204, 178, 0, 0.8)),color-stop(1, rgba(204, 178, 0, 0.8))) !important;
  padding:5px 6px 3px 7px;border-radius:9px;width:auto !important;min-height: 9px;z-index: 9;cursor: pointer;position: absolute !important;margin:40px 9px 0 0px !important;right:0;}
 .sidewawalkslam div {margin-bottom:8px !important; }
 .sidewawalkslam * {color:#fff;font-size: 111% !important;} .sidewawalkslam span {display: none;}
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
<?php if ($sekarangdimana=="beranda") { ?>

<style>
.sidemenubuts2 {padding:5px 6px 5px 9px;
background:rgba(49, 38, 0, 1) !important; background: -moz-linear-gradient(left, rgba(49, 38, 0, 1), 0.4, rgba(49, 38, 0, 1), 0.7, rgba(204, 178, 0, 1), rgba(204, 178, 0, 1)) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, rgba(49, 38, 0, 1)),color-stop(0.4, rgba(49, 38, 0, 1)),color-stop(0.7, rgba(204, 178, 0, 1)),color-stop(1, rgba(204, 178, 0, 1))) !important;

  font-size: 117% !important;position: absolute !important;border-left: 2px solid rgba(123, 123, 123, 0.7);border-bottom: 2px solid rgba(123, 123, 123, 0.7);!important;color:#fff !important;
text-decoration:none;-webkit-transition:all .5s ease-in-out ;-moz-transition:all .5s ease-in-out ;cursor:pointer;z-index: 99;
overflow-x: hidden !important;overflow-y: auto !important;right: 0;
}
.sidemenubuts2 .x2mainicon.sidemenubuts2 .x2mainicon2 {font-size: 135% !important;}
.sidemenubuts2 .x2mainicon2 {font-size: 135% !important;float:right;margin:-28px -3px -28px -28px;display: none;}
.sidemenubuts2 .avengerxsquad2 {display: none;font-weight: bold !important;padding:0 8px 45px 0 !important;<?php echo (@$runonmobile==="desk"?"margin-top: 0px !important;":"margin-top: -28px !important;"); ?>height:100% !important;overflow-y: scroll !important;}
.sidemenubuts2 .avengerxsquad2 div {padding:7px 7px 7px 3px !important;}
.sidemenubuts2 .avengerxsquad2 * {color:#fff !important;}
.sidemenubuts2 .avengerxsquad2 *:hover,.sidemenubuts2 .menuonactcurex {color:#ffff00 !important;}
</style>
<script>
  var sidemenubuts2pos="xxx";
  function onsidemenusopen2() {
      jQuery(".sidemenubuts2").attr("style","padding:30px 7px 5px 9px;height:100vh;border-bottom:0px;");
      jQuery(".avengerxsquad2").show("slow");
      jQuery(".x2mainicon2").show("slow");
      jQuery(".x2mainicon").hide("slow");
  }

  function onsidemenusclose2() {
          jQuery(".avengerxsquad2").hide("slow");
      jQuery(".sidemenubuts2").removeAttr("style");
      jQuery(".x2mainicon").show("slow");
      jQuery(".x2mainicon2").hide();
  }
</script>

<div class="sidemenubuts2">
  <i onclick="onsidemenusclose2();" class="x2mainicon2 fas fa-window-close"></i>
  <i onclick="onsidemenusopen2();" class="x2mainicon fas fa-list"></i>
<div class="avengerxsquad2">
<?php
 $muateigox2=@explode("||",muateigo("beranda")); ?>
 <div><a href="#" onclick="reloadkolaknya();"><i  class=' fas fa-dharmachakra '></i>&nbsp; &nbsp;<span><?php echo $muateigox2[5]; ?></span></a> </div>
 <?php 
for ($iloopxcat=0;$iloopxcat<count($arrg);$iloopxcat++){
?>
 <div><a onclick="reloadkolaknya('<?php echo $arrg[$iloopxcat]; ?>');"><i  class=' fas <?php echo $arrg3[$iloopxcat]; ?> '></i>&nbsp; &nbsp;<span><?php echo $arrg2[$iloopxcat]; ?></span></a> </div>
<?php }
 ?>
</div>
  <?php }; ?>
</div>

 <div class="sidewawalkslam" >
 <div class="catcatbox"><a href="<?php echo $walink; ?>" ><i  class=' fab fa-whatsapp '></i> <span>Mira</span></a> </div>
 <div class="catcatbox"><a href="<?php echo $walink2; ?>" ><i  class=' fab fa-whatsapp '></i> <span>Herman</span></a> </div>
 
<div onclick="catcatclick();"><i id="betweenupanddown" class='fas fa-arrow-up '></i> </div>

</div>

  </header> <!-- /.header -->

 <style type="text/css">
.kelaskeranjang {
width:27px !important;height: 27px !important;position:fixed !important;z-index:999 !important;right:0;margin:15% 7px !important;cursor: pointer;
}
 </style>
 <script type="text/javascript">
var buatsusunan="";
var buatsusunan2="";
var buatsusunanlama="";
var xlop=0; var kuranginstoks=0; var jumlahbaru=0; var jumlaholddetect=0;  var detectedindex=0;

function matreload() {
  jQuery("#keranjangzforpro").html("now loading...");
    jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=reloadmybasketcase');
}

jQuery(document).ready(function(){
matreload();
})
function rearranges(newworld="") {
if ((newworld!="")&&(buatsusunanlama!=""))
{
buatsusunan="";
buatsusunan2=buatsusunanlama.split("|*-*|");
for(xlop=0;xlop<=buatsusunan2.length;xlop++)
{
  if ((buatsusunan2[xlop]==undefined)||(buatsusunan2[xlop]==""))
    {continue;}
  if (buatsusunan2[xlop]!=newworld)
  {buatsusunan=buatsusunan+"|*-*|"+buatsusunan2[xlop];}
}

if ((buatsusunan.substring(0,5)=="|*-*|")||(buatsusunan=="|*-*|"))
{buatsusunan=buatsusunan.substring(5);}
}
}

function hapusinfromlistx(newworld="") {
rearranges(newworld);
if (buatsusunan=="")
{buatsusunan="kosong";}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);
}
function doqty(newworld="",newworld2="") {
if ((newworld!="")&&(newworld2!="")&&(buatsusunanlama!=""))
{
rearranges(newworld2);
jumlahbaru=parseFloat(jexpimp(newworld2,"**","","1x"));

if (newworld=="down")
{
if (jumlahbaru<=1)
{ jumlahbaru=1;}
else
{ jumlahbaru=jumlahbaru-1;}
}
else
{jumlahbaru=jumlahbaru+1;}
buatsusunan=buatsusunan+"|*-*|"+jexpimp(newworld2,"**","","0x")+"**"+jumlahbaru+"**"+jexpimp(newworld2,"**","","2x");
}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);

}

function doaddtocart(newworld="",newworld2=0,newworld3=0) {
if ((newworld!="")&&(newworld2>0)&&(newworld3>0))
{buatsusunan=buatsusunanlama+"|*-*|"+newworld+"**"+newworld2+"**"+newworld3;
}
jQuery("#keranjangzforpro").load('<?php echo $lokasiweb; ?>?docommand=dostorekeranjang&isian='+buatsusunan);

}

   function closeopenbigbox() {
    if (jQuery(".bigboxes").css("display")=="none")
      { 

        jQuery(".bigboxes").show("slow");}
    else
      {jQuery(".bigboxes").hide("slow");
      }

   }

 </script>

<style>
.bigboxes {width: 100% !important;background:rgba(7, 144, 241, 0.8) !important;min-height: 108vh;margin:0px;padding:36px 0 0 0 !important;overflow-x:hidden !important;overflow-y:auto !important;position: fixed;display:none;z-index: 999;}
.bigboxes .onbox {width: 91% !important;min-height: 27px;padding:0 8px 5px 8px;margin: 0 0 0 4vw !important;position: absolute !important;}
#keranjangzforpro { width: 91% !important;padding:3px 7px;min-height: 10px;margin:10px auto;background:rgba(255,255,255,0.85);box-shadow: 0 0 10px 1px rgba(254,182,74,0.8); }
#keranjangzforpro .isi {padding: 4px 5px 4px 2px;border-bottom:1px dashed #000;min-height: 43px; }
#keranjangzforpro .isi:last-child {border-bottom: 0;} #keranjangzforpro .isi img.small {margin-right:6px;height: 36px;width: auto;float:left;}
#keranjangzforpro .isi img.small2 {margin:5px 0px 0 0;height: 16px;width: auto;float:right;cursor: pointer;}
#keranjangzforpro .isi span.small {float:right;margin-right: 6px;margin-left: 9px;font-size:80% !important; }
#keranjangzforpro .isi span.small3 {margin: 6px;font-size:70% !important; }
.cartsbuttons {border-radius:49% !important;position: fixed !important;right: 0;padding:1px 6px !important;cursor: pointer !important;font-size: 90% !important;}
</style>
<div class="bigboxes">
<div class="cartsbuttons" style="padding-top:2px !important;margin: 3px 65px 5px 5px !important;" >
  <a href="#" id="cartpayall"><img style="height: 29px !important; width: auto !important;" src='<?php echo $lokasiweb; ?>pi-coin.png'/></a></div>
<div class="caleveact cartsbuttons" style="margin: 5px 38px 5px 5px !important;" onclick="matreload();"><i class="fas fa-circle-notch"></i></div>
<div class="calactdanger cartsbuttons" style="margin: 5px !important;" onclick="closeopenbigbox();"><i class="fas fa-power-off"></i></div>
<h2 style="width:100%;text-align: center;padding-top: 13px !important;"><?php echo $muateigo1[3]; ?></h2><br/>
<div id="keranjangzforpro">
</div>
</div>


<?php
if ((file_exists("dasirrul/".$sekarangdimana.".php"))&&($sekarangdimana!="index"))
{require ("dasirrul/".$sekarangdimana.".php");}
else
{echo "<div style=\"padding:4% 8%;width:92%;\"><h2>".$muateigo1[(count($muateigo1)-2)]." ".$namasekolah."</h2>".$muateigo1[(count($muateigo1)-1)]."</div>";}
?>
<style type="text/css">
footer * {color:#fff !important;} footer *:hover {color:#000 !important;}
</style>
<footer style="background:rgba(204, 178, 0, 1)  !important;padding:13px 11px 13px 13px !important;text-align: center !important;" class="footer"> <!-- CONTAINER -->
<a href="<?php echo $lokasiweb; ?>" class="judulberanimasiblue2" style="text-shadow: 0px 0 3px #8f8f8f"><?php echo $namasekolah; ?> &copy; <?php echo date("Y");  ?></a> 
 <!-- /.container --> </footer> <!-- /.footer --> <a href="#" class="scrolltop"> <i class="custom-icon custom-icon-scrolltop"></i> </a> 
 <script type="text/javascript" src="<?php echo $lokasiweb; ?>plugins/template-script.js.download"></script>

</div>

</body> </html>