<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       http://rextheme.com/
 * @since      1.0.0
 *
 * @package    Wpvr
 * @subpackage Wpvr/admin/partials
 */
?>
<?php
$post = '';
$id = '';
$postdata = array();
$post = get_post();
$id = $post->ID;
$postdata = get_post_meta( $id, 'panodata', true );
$panoid = 'pano'.$id;
if (isset($postdata['vidid'])) {
  ?>
  <div class="iframe-wrapper">
    <i class="fa fa-times" id="cross"></i>
    <div id="custom-ifram" style="display: none;">

    </div>
    <div id="<?php echo 'pano'.$id; ?>" class="pano-wrap" style="height: 100%;">
          <?php  
          echo $postdata['panoviddata'];
          ?>
        <?php
        if ($postdata['vidtype'] == 'selfhost') {
          ?>
            <script>
            videojs(<?php echo $postdata['vidid']; ?>, {
                plugins: {
                    pannellum: {}
                }
            });
          </script>
          <?php
        }
        ?>  
    </div>
  </div>

  <div class="rex-add-coordinates" style="text-align: center;">
    <ul>
      <li>
        <div id="panodata" style="text-align: center; font-weight: bold;">  
        </div>
      </li>
      <li class="rex-hide-coordinates add-pitch">
          <span class="rex-tooltiptext">Add This Position into active Hotspot</span>
          <i class="fa fa-arrow-down toppitch"></i>
      </li>
    </ul>
  </div>
  <?php
}
else {
$control = false;
if (isset($postdata['showControls'])) {
  $control = $postdata['showControls'];
}
$compass = false;
  if (isset($postdata['compass'])) {
    $compass = $postdata['compass'];
  }
$autoload = false;
if (isset($postdata['autoLoad'])) {
  $autoload = $postdata['autoLoad'];
}

$default_scene = '';
if (isset($postdata['defaultscene'])) {
  $default_scene = $postdata['defaultscene'];
}

$preview = '';
if (isset($postdata['preview'])) {
  $preview = $postdata['preview'];
}

$autorotation = '';
if (isset($postdata["autoRotate"])) {
  $autorotation = $postdata["autoRotate"];
}
$autorotationinactivedelay = '';
if (isset($postdata["autoRotateInactivityDelay"])) {
  $autorotationinactivedelay = $postdata["autoRotateInactivityDelay"];
}
$autorotationstopdelay = '';
if (isset($postdata["autoRotateStopDelay"])) {
  $autorotationstopdelay = $postdata["autoRotateStopDelay"];
}

$scene_fade_duration = '';
if (isset($postdata['scenefadeduration'])) {
  $scene_fade_duration = $postdata['scenefadeduration'];
}

$panodata = '';
if (isset($postdata['panodata'])) {
  $panodata = $postdata['panodata'];
}


  $default_data = array();
  $default_data = array(__( "firstScene" )=>$default_scene,__( "sceneFadeDuration" )=>$scene_fade_duration);
  $scene_data = array();

  if (!empty($panodata)) {
    foreach ($panodata["scene-list"] as $panoscenes) {
      $hotspot_datas = array();
      if (isset($panoscenes["hotspot-list"])) {
        $hotspot_datas = $panoscenes["hotspot-list"];
      }
      
      $hotspots = array();
      foreach ($hotspot_datas as $hotspot_data) {

        $hotspot_info = array(
          __( "text" )=>$hotspot_data["hotspot-title"],
          __( "pitch" )=>$hotspot_data["hotspot-pitch"],
          __( "yaw" )=>$hotspot_data["hotspot-yaw"],
          __( "type" )=>$hotspot_data["hotspot-type"],
          __( "URL" )=>$hotspot_data["hotspot-url"],
          __( "clickHandlerArgs" )=>$hotspot_data["hotspot-content"],
          __( "createTooltipArgs" )=>$hotspot_data["hotspot-hover"],
          __( "sceneId" )=>$hotspot_data["hotspot-scene"]);
        array_push($hotspots, $hotspot_info);
      }

      $scene_info = array();
      $scene_info = array(__( "type" )=>$panoscenes["scene-type"],__( "panorama" )=>$panoscenes["scene-attachment-url"],__( "hotSpots" )=>$hotspots);
      $scene_array = array();
      $scene_array = array(
        __($panoscenes["scene-id"])=>$scene_info
      );
      $scene_data[$panoscenes["scene-id"]] = $scene_info;
    }
  }


  $pano_id_array = array();
  $pano_id_array = array(__( "panoid" )=>$panoid);
  $pano_response = array();
  $pano_response = array(__( "autoLoad" )=>$autoload,__( "showControls" )=>$control,__( 'compass' )=>$compass,__( "preview" )=>$preview,__( "autoRotate" )=>$autorotation,__( "autoRotateInactivityDelay" )=>$autorotationinactivedelay,__( "autoRotateStopDelay" )=>$autorotationstopdelay,__( "default" )=>$default_data,__( "scenes" )=>$scene_data);

  if (empty($autorotation)) {
      unset($pano_response['autoRotate']);
      unset($pano_response['autoRotateInactivityDelay']);
      unset($pano_response['autoRotateStopDelay']);
  }
  if (empty($autorotationinactivedelay)) {
      unset($pano_response['autoRotateInactivityDelay']);
  }
  if (empty($autorotationstopdelay)) {
      unset($pano_response['autoRotateStopDelay']);
  }
      
  $response = array();
  $response = array($pano_id_array,$pano_response);
  if (!empty($response)) {
  $response = json_encode($response);
  }
?>

<div class="iframe-wrapper">
  <i class="fa fa-times" id="cross"></i>
  <div id="custom-ifram" style="display: none;">

  </div>
  <div id="<?php echo 'pano'.$id; ?>" class="pano-wrap">

  </div>
</div>

<div class="rex-add-coordinates" style="text-align: center;">
  <ul>
    <li>
      <div id="panodata" style="text-align: center; font-weight: bold;">  
      </div>
    </li>
    <li class="rex-hide-coordinates add-pitch">
        <span class="rex-tooltiptext">Add This Position into active Hotspot</span>
        <i class="fa fa-arrow-down toppitch"></i>
    </li>
  </ul>
</div>


<script>

  var response = <?php echo $response; ?>;
  var scenes = response[1];
  if (scenes) {
    $.each(scenes.scenes, function (i) {    
        $.each(scenes.scenes[i]['hotSpots'], function (key, val) {            
            if (val["clickHandlerArgs"] != "") {
              val["clickHandlerFunc"] = wpvrhotspot;
            }
            if (val["createTooltipArgs"] != "") {
              val["createTooltipFunc"] = wpvrtooltip;
            }                
        });
    });
  }

  if (response[1]['scenes'] != "") {
    var panoshow = pannellum.viewer(response[0]["panoid"], scenes);
  }

  function wpvrhotspot(hotSpotDiv, args) {
      var argst = args.replace(/\\/g, '');
      $("#custom-ifram").html(argst);
      $("#custom-ifram").fadeToggle();
      $(".iframe-wrapper").toggleClass("show-modal");
  }

  function wpvrtooltip(hotSpotDiv, args) {
      hotSpotDiv.classList.add('custom-tooltip');
      var span = document.createElement('span');
      console.log(args);
      if (args != null) {
        args = args.replace(/\\/g, "");  
      }
      span.innerHTML = args;
      hotSpotDiv.appendChild(span);
      // span.style.width = span.scrollWidth - 20 + 'px';
      span.style.marginLeft = -(span.scrollWidth - hotSpotDiv.offsetWidth) / 2 + 'px';
      span.style.marginTop = -span.scrollHeight - 12 + 'px';
  }
    
  jQuery(document).ready(function($){
   $("#cross").on("click", function(e){
         e.preventDefault();
         $("#custom-ifram").fadeOut();
         $(".iframe-wrapper").removeClass("show-modal");
         $('iframe').attr('src', $('iframe').attr('src'));
      });
  });
</script>
  <?php
}



