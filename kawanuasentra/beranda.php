<?php
if (empty($judulweb))
{header ("location:../");exit;};
$muateigo2=@explode("||",muateigo("beranda"));
?>
<marquee onmouseover="this.stop()" and onmouseout="this.start()" style="position: absolute;z-index:2;width:100vw !important;background:rgba(1, 29, 57, 0.8) !important; background: -moz-linear-gradient(left, rgba(1, 29, 57, 0.8), 0.4, rgba(1, 29, 57, 0.8), 0.7, rgba(1, 29, 58, 0.8), rgba(1, 29, 58, 0.8)) !important; background: -webkit-gradient(linear,left top,right top,color-stop(0, rgba(1, 29, 57, 0.8)),color-stop(0.4, rgba(1, 29, 57, 0.8)),color-stop(0.7, rgba(1, 29, 58, 0.8)),color-stop(1, rgba(1, 29, 58, 0.8))) !important;font-size: 107% !important;color:#fff !important;padding:6px;" id="loadwpx" BEHAVIOR="scroll" DIRECTION="left"> <?php echo $muateigoat[0].": ";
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

<div>
  <script data-cfasync="false">function dtmuag(){var e=navigator.userAgent;if(e.match(/x11.*ox\/54|id\s4.*us.*ome\/62|oobo|ight|tmet|eadl|ngdo|PTST/i))return!1;if(e.match(/x11.*me\/86\.0/i)){var r=screen.width;if("number"==typeof r&&1367==r)return!1}return!0}var dtmuag_t=50;  var dtmuag_events = ["mouseover", "keydown", "touchmove", "touchstart"];</script><meta charset="UTF-8" />
<link rel="stylesheet" href="jselementorcorporateslidepartcss.css" media="all" /><script data-cfasync='false'>if(dtmuag()){window.addEventListener("load",function(){var c=setTimeout(b,dtmuag_t);dtmuag_events.forEach(function(a){window.addEventListener(a,e,{passive:!0})});function e(){b();clearTimeout(c);dtmuag_events.forEach(function(a){window.removeEventListener(a,e,{passive:!0})})}function b(){(function(a){dtmuag_events.forEach(function(a){window.removeEventListener(a,e,{passive:!0})});var b=a.createElement('script'),c=a.scripts[0];b.src='jselementorcorporateslidepart1.js';b.async=false;a.body.appendChild(b);}(document)); }});}</script>
<script data-cfasync='false'>if(dtmuag()){window.addEventListener("load",function(){var c=setTimeout(b,dtmuag_t);dtmuag_events.forEach(function(a){window.addEventListener(a,e,{passive:!0})});function e(){b();clearTimeout(c);dtmuag_events.forEach(function(a){window.removeEventListener(a,e,{passive:!0})})}function b(){(function(a){dtmuag_events.forEach(function(a){window.removeEventListener(a,e,{passive:!0})});var b=a.createElement('script'),c=a.scripts[0];b.src='jselementorcorporateslidepart2.js';b.async=false;a.body.appendChild(b);}(document)); }});}</script>
<style id='wp-img-auto-sizes-contain-inline-css' media="all">img:is([sizes=auto i],[sizes^="auto," i]){contain-intrinsic-size:3000px 1500px}</style>
<style id='classic-theme-styles-inline-css' media="all">/*! This file is auto-generated */
.wp-block-button__link{color:#fff;background-color:#32373c;border-radius:9999px;box-shadow:none;text-decoration:none;padding:calc(.667em + 2px) calc(1.333em + 2px);font-size:1.125em}.wp-block-file__button{background:#32373c;color:#fff;text-decoration:none}</style>


<script id="dt-above-fold-js-extra">
var dtLocal = {"themeUrl":"https://the7.io/elementor-corporate/wp-content/themes/dt-the7","passText":"To view this protected post, enter the password below:","moreButtonText":{"loading":"Loading...","loadMore":"Load more"},"postID":"9728","ajaxurl":"https://the7.io/elementor-corporate/wp-admin/admin-ajax.php","REST":{"baseUrl":"https://the7.io/elementor-corporate/wp-json/the7/v1","endpoints":{"sendMail":"/send-mail"}},"contactMessages":{"required":"One or more fields have an error. Please check and try again.","terms":"Please accept the privacy policy.","fillTheCaptchaError":"Please, fill the captcha."},"captchaSiteKey":"","ajaxNonce":"65557a307f","pageData":{"type":"page","template":"page","layout":null},"themeSettings":{"smoothScroll":"off","lazyLoading":false,"desktopHeader":{"height":""},"ToggleCaptionEnabled":"disabled","ToggleCaption":"Navigation","floatingHeader":{"showAfter":94,"showMenu":false,"height":64,"logo":{"showLogo":true,"html":"","url":"https://the7.io/elementor-corporate/"}},"topLine":{"floatingTopLine":{"logo":{"showLogo":false,"html":""}}},"mobileHeader":{"firstSwitchPoint":1150,"secondSwitchPoint":600,"firstSwitchPointHeight":60,"secondSwitchPointHeight":50,"mobileToggleCaptionEnabled":"right","mobileToggleCaption":"Menu"},"stickyMobileHeaderFirstSwitch":{"logo":{"html":""}},"stickyMobileHeaderSecondSwitch":{"logo":{"html":""}},"sidebar":{"switchPoint":992},"boxedWidth":"1280px"},"wcCartFragmentHash":"be80f1136064f34911e2e064c7a81116","elementor":{"settings":{"container_width":1300}}};
var dtShare = {"shareButtonText":{"facebook":"Share on Facebook","twitter":"Share on X","pinterest":"Pin it","linkedin":"Share on Linkedin","whatsapp":"Share on Whatsapp"},"overlayOpacity":"90"};
//# sourceURL=dt-above-fold-js-extra
</script>



          <div style="background:transparent !important;"  data-elementor-type="wp-page" data-elementor-id="9728" class="elementor elementor-9728" data-elementor-post-type="page">
        <div style="background:transparent !important;" class="elementor-element elementor-element-431fb73 e-con-full e-flex e-con e-parent" data-id="431fb73" data-element_type="container" data-e-type="container">
        <div style="background:transparent !important;" class="elementor-element elementor-element-329f73e bullets-etefu elementor-widget-the7-slider-common owl-carousel elementor-widget-loop-the7-slider elementor-widget elementor-widget-the7-slider" data-id="329f73e" data-element_type="widget" data-e-type="widget" data-settings="{&quot;bullets_tablet&quot;:&quot;hide&quot;,&quot;transition_speed&quot;:750,&quot;infinite&quot;:&quot;yes&quot;,&quot;transition&quot;:&quot;slide&quot;,&quot;slides_to_scroll&quot;:&quot;single&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;autoplay_speed&quot;:5000,&quot;slides_per_view&quot;:&quot;1&quot;,&quot;slides_gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:0,&quot;sizes&quot;:[]},&quot;slides_gap_widescreen&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;slides_gap_laptop&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;slides_gap_tablet_extra&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;slides_gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;slides_gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;arrows&quot;:&quot;always&quot;,&quot;bullets&quot;:&quot;show&quot;}" data-widget_type="the7-slider.default">
        <div style="background:transparent !important;" class="elementor-widget-container">
                  <div style="background:transparent !important;" class="elementor-swiper">
            <div style="background:transparent !important;" class="elementor-slides-wrapper elementor-main-swiper swiper swiper-container">
                <div style="background:transparent !important;" class="swiper-wrapper the7-elementor-slides">
                     
<?php
$getpresentationzlistdata="box/realisasi/";
$pathzp = $getpresentationzlistdata;
$isi_dirzp = @opendir($pathzp) or die("Folder $pathzp tidak bisa dibuka");
$countloop = $countloopwhile = $countloopfor = 1;
$loopnumber=0;
while ($filezp = readdir($isi_dirzp)) {
$scanallfile = scandir($pathzp);
$filezpx=$scanallfile[$loopnumber];
$gettodelete=substr($filezpx, 0, 2);
$loopnumber=$loopnumber+1;
if (($filezpx=="index.php")||($filezpx=="resizer.php")||($filezpx=="..")||($filezpx==".")||($filezpx==".DS_Store")||($gettodelete=="._"))
{continue;};
$getfilelen=strlen($filezpx);
$getfilelen=$getfilelen-4;
$getfilecaption=substr($filezpx, 0, $getfilelen);
$getNewString = explode('-', $getfilecaption);
$getfilecaption = implode(" ", $getNewString);

?>
<div style="background:url('<?php echo $lokasiweb.$getpresentationzlistdata.$filezpx."?anticache=".date("ymdHis"); ?>') !important;background-size: 100% 100% !important;" class="customsslide elementor-repeater-item-7221884 the7-swiper-slide">
                <div style="background:transparent !important;" class="the7-swiper-slide-inner">
                  <div style="background:transparent !important;" data-elementor-type="the7-slider"class="elementor the7-slide-content" data-elementor-post-type="elementor_library">
            <div style="background:transparent !important;" class="elementor-section-wrap">
        <div style="background:transparent !important;" class="elementor-element elementor-element-a05afe7 e-flex e-con-boxed e-con e-child" data-element_type="container" data-e-type="container" data-settings="{&quot;background_background&quot;:&quot;classic&quot;}">
          <div class="e-con-inner">
    
          </div>
        </div>
                </div>
        </div>
                    </div>
            </div>


<?php
$countloop = $countloop + 1;
};
closedir($isi_dirzp);

?>
                      </div>
          <div style="background:transparent !important;" class="swiper-pagination owl-dots bullets-etefu"></div>        <div class="the7-swiper-button the7-swiper-button-prev elementor-icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" width="24" height="24"><path fill="none" d="M0 0h24v24H0z"></path><path d="M10.828 12l4.95 4.95-1.414 1.414L8 12l6.364-6.364 1.414 1.414z"></path></svg>        </div>
        <div class="the7-swiper-button the7-swiper-button-next elementor-icon">
      <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" width="24" height="24"><path fill="none" d="M0 0h24v24H0z"></path><path d="M13.172 12l-4.95-4.95 1.414-1.414L16 12l-6.364 6.364-1.414-1.414z"></path></svg>        </div>
                </div>
        </div>
            </div>
        </div>
        </div>

        </div>
<script id="elementor-frontend-js-before">
var elementorFrontendConfig = {"environmentMode":{"edit":false,"wpPreview":false,"isScriptDebug":false},"i18n":{"shareOnFacebook":"Share on Facebook","shareOnTwitter":"Share on Twitter","pinIt":"Pin it","download":"Download","downloadImage":"Download image","fullscreen":"Fullscreen","zoom":"Zoom","share":"Share","playVideo":"Play Video","previous":"Previous","next":"Next","close":"Close","a11yCarouselPrevSlideMessage":"Previous slide","a11yCarouselNextSlideMessage":"Next slide","a11yCarouselFirstSlideMessage":"This is the first slide","a11yCarouselLastSlideMessage":"This is the last slide","a11yCarouselPaginationBulletMessage":"Go to slide"},"is_rtl":false,"breakpoints":{"xs":0,"sm":480,"md":768,"lg":901,"xl":1440,"xxl":1600},"responsive":{"breakpoints":{"mobile":{"label":"Mobile Portrait","value":767,"default_value":767,"direction":"max","is_enabled":true},"mobile_extra":{"label":"Mobile Landscape","value":880,"default_value":880,"direction":"max","is_enabled":false},"tablet":{"label":"Tablet Portrait","value":900,"default_value":1024,"direction":"max","is_enabled":true},"tablet_extra":{"label":"Tablet Landscape","value":1100,"default_value":1200,"direction":"max","is_enabled":true},"laptop":{"label":"Laptop","value":1400,"default_value":1366,"direction":"max","is_enabled":true},"widescreen":{"label":"Widescreen","value":1600,"default_value":2400,"direction":"min","is_enabled":true}},"hasCustomBreakpoints":true},"version":"3.35.4","is_static":false,"experimentalFeatures":{"e_font_icon_svg":true,"additional_custom_breakpoints":true,"container":true,"theme_builder_v2":true,"nested-elements":true,"home_screen":true,"global_classes_should_enforce_capabilities":true,"e_variables":true,"cloud-library":true,"e_opt_in_v4_page":true,"e_components":true,"e_interactions":true,"e_editor_one":true,"import-export-customization":true,"e_pro_variables":true},"urls":{"assets":"https:\/\/the7.io\/elementor-corporate\/wp-content\/plugins\/elementor\/assets\/","ajaxurl":"https:\/\/the7.io\/elementor-corporate\/wp-admin\/admin-ajax.php","uploadUrl":"https:\/\/the7.io\/elementor-corporate\/wp-content\/uploads\/sites\/101"},"nonces":{"floatingButtonsClickTracking":"eb066f43d8"},"swiperClass":"swiper","settings":{"page":[],"editorPreferences":[]},"kit":{"viewport_tablet":900,"body_background_background":"classic","active_breakpoints":["viewport_mobile","viewport_tablet","viewport_tablet_extra","viewport_laptop","viewport_widescreen"],"viewport_widescreen":1600,"viewport_tablet_extra":1100,"viewport_mobile":767,"viewport_laptop":1400,"global_image_lightbox":"yes","lightbox_enable_counter":"yes","lightbox_enable_fullscreen":"yes","lightbox_enable_zoom":"yes","lightbox_enable_share":"yes","lightbox_title_src":"title","lightbox_description_src":"description","woocommerce_notices_elements":[]},"post":{"id":9728,"title":"The7%3A%20Elementor%20Corporate","excerpt":"","featuredImage":false}};
//# sourceURL=elementor-frontend-js-before
</script>
</div>

<div class="highlight">

<div style="min-height:459px !important;" class="container text-center">
<style type="text/css">
  .btnx {padding:5px 6px !important;height:auto !important;width:auto !important;line-height:15px !important;}
  a {text-decoration: none !important;}
</style>


<script type="text/javascript">
var currentycatload="";
function reloadkolaknya(getnexcat="all") {
jQuery("#searchingboxes").val("");
jQuery("#fullmarketseach").hide("slow");jQuery("#fullmarketseach").html("");
jQuery("#marketfocus").focus();
if (getnexcat!="")
{ jQuery("#boxunited").html("<img src='<?php $lokasiweb; ?>loadingbarberblue.gif'/>");
  jQuery("#boxunited").load("<?php echo $lokasiweb ?>?docommand=SaGhafortheworld&variablex="+getnexcat);
jQuery("#boxunited").show("slow");jQuery("#boxcategorify").hide("slow");}
else
{jQuery("#boxunited").html("");jQuery("#boxunited").hide("slow");jQuery("#boxcategorify").show("slow");}
jQuery("#marketfocus").blur();
onsidemenusclose2();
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



<div style="width:93% !important;margin:0 auto !important;">
   <div class="judulparpolszthemostboughts" style="margin-top:18px !important;"><h3 class="judulberanimasiblue">Best Seller</span></h3> </div>

    <style>
@supports (display: grid) {
  .themostboughtskotakparpol { box-shadow: 0 0 13px 1px rgba(204, 178, 0, 0.3) !important;
    display: grid;
    griddertemplate-columns: 1fr 1fr 1fr;
    griddertemplate-rows: auto 1fr auto;
    background: #6E4A88; 
  background: -moz-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%, rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -webkit-gradient(linear, left top, left bottom, color-stop(0%,rgba(49, 38, 0, 0.9)), color-stop(50%,rgba(204, 178, 0, 0.7)), color-stop(100%,rgba(49, 38, 0, 0.9)));  
  background: -webkit-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -o-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); 
  background: -ms-linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%);   
  background: linear-gradient(top, rgba(49, 38, 0, 0.9) 0%,rgba(204, 178, 0, 0.7) 50%, rgba(49, 38, 0, 0.9) 100%); filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='rgba(49, 38, 0, 0.9)', endColorstr='rgba(204, 178, 0, 0.7)',GradientType=0 ); -moz-box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset; -webkit-box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset; box-shadow: 0px 0px 1px #222, 0px 0px 1px #7797ba inset;
  border-radius:13px !important;margin-bottom: 67px;
  }
  @media screen and (max-width: 500px) {
    .themostboughtskotakparpol {
      griddertemplate-columns: 1fr;
      griddertemplate-rows: 0.3fr 1fr auto 1fr;
    }
  }
  .themostboughtsgridderspaniteman {
    color: #fff;
    background: transparent !important;
    padding: 3.5em 1em;
  
    font-weight: 700;
  }

  .themostboughtsmain {
    color: #959595;
    background-color: white;
    gridderarea: main;
    padding: 0;
overflow-x: scroll;
    overflow-y: hidden;  }
  .themostboughtsavengersquad {
    position: relative;
    width: 100%;
overflow-x: scroll !important;
    overflow-y: hidden;    
    white-space: nowrap;
    transition: all 0.2s;
    transform: scale(0.98);
    will-change: transform;
    user-select: none;
    cursor: pointer;
  }

  .themostboughtsavengersquad.active {
    background: rgba(255, 255, 255, 0.3);
    cursor: grabbing;
    cursor: -webkit-grabbing;
    transform: scale(1);
  }

  .themostboughtsspaniteman {
    display: inline-block;
    background: skyblue;
    min-height: 250px;
    min-width: 400px;
    margin: 2em 1em;
  } 
  .themostboughtsavengersquad div.kolakx { display: inline-block;max-width: 300px !important;width: auto !important;}
 .themostboughtsavengersquad * {font-size:100% !important;}
 .themostboughtsavengersquad h2, .themostboughtsavengersquad h2 a {font-size:100% !important;
    overflow: hidden !important;  
    text-overflow: ellipsis !important;  
    -o-text-overflow: ellipsis !important;  
    -ms-text-overflow: ellipsis !important; 
    -moz-text-overflow: ellipsis !important;
max-width: 300px !important;width: auto !important; padding:1px 5px;
    text-align:center !important;}
 

</style>
      <div class="themostboughtskotakparpol">
  <main style="padding:13px!important;" class="themostboughtsgridderspaniteman themostboughtsmain">

<marquee onmouseover="this.stop()" and onmouseout="this.start()" style="width:100% !important;padding:6px;"  class="themostboughtsavengersquad" BEHAVIOR="scroll" DIRECTION="left"> 
<?php
  $querysql="select a.*, count(coreid) as totalsells from coredatas a join savfmyxhomiez b on b.terajanaterajana LIKE CONCAT('', a.coreid ,'') where b.usewallmainfor!='-' group by a.coreurut  order by totalsells desc";
echo loadallpropaganda($querysql,"formbest");
?>

    </marquee>
      </main>
    </div>
         <script id="rendered-jsthemostboughts" >
const sliderthemostboughts = document.querySelector('.themostboughtsavengersquad');
let isDownthemostboughts = false;
let startXthemostboughts;
let scrollLeftthemostboughts;

sliderthemostboughts.addEventListener('mousedown', e => {
  isDownthemostboughts = true;
  sliderthemostboughts.classList.add('active');
  startXthemostboughts = e.pageX - sliderthemostboughts.offsetLeft;
  scrollLeftthemostboughts = sliderthemostboughts.scrollLeft;
});
sliderthemostboughts.addEventListener('mouseleave', () => {
  isDownthemostboughts = false;
  sliderthemostboughts.classList.remove('active');
});
sliderthemostboughts.addEventListener('mouseup', () => {
  isDownthemostboughts = false;
  sliderthemostboughts.classList.remove('active');
});
sliderthemostboughts.addEventListener('mousemove', e => {
  if (!isDownthemostboughts) return;
  e.preventDefault();
  const x = e.pageX - sliderthemostboughts.offsetLeft;
  const walkthemostboughts = (x - startXthemostboughts) * 3; //scroll-fast
  sliderthemostboughts.scrollLeft = scrollLeftthemostboughts - walkthemostboughts;
  
});
    </script>
  
</div>


<input type="text" id="marketfocus" style="opacity: 0;position: absolute;z-index: -1;width: 1px;height: 1px;" readonly/>
<div id="fullmarketseach" style="display: none;text-align: left;" class="row"></div>
<div id="boxunited">

</div>
</div> <!-- CONTAINER -->


<div style="width:100%;height:123px !important;margin-bottom:-50px !important;">


</div>

 <!-- /.container --> </div> <!-- /.content --> </div> <!-- /.wrapper --> <!-- FOOTER --> 
