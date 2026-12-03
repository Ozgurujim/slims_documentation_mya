<?php
/**
 * Plugin Name: <b style="color: #2566BE;">SLiMS လမ်းညွှန်စာတမ်း
 * Plugin URI:https://github.com/Ozgurujim/ 
 * Description: SLiMS အတွက် လက်စွဲစာအုပ်အဖြစ် အသုံးပြုသည့် ရှာဖွေနိုင်သော စာမျက်နှာများ စုစည်းမှု
 * Version: 0.9
 * Author: jim richardson
 * Author URI: https://github.com/Ozgurujim/
 * This is the Myanmar version with translation and editing by Daw Ah Win
 */

// get instance of plugin object
$plugin = \SLiMS\Plugins::getInstance();

// registering our plugin into home menu
$plugin->registerMenu('system', __('SLiMS လမ်းညွှန်စာတမ်း'), __DIR__ . '/launch-SLIMSdocs.html'); 