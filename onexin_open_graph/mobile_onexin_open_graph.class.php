<?php

/**
 *      This is NOT a freeware, use is subject to license terms
 *      应用名称: ①Open Graph 优化版 6.0
 *      下载地址: https://addon.dismall.com/plugins/onexin_open_graph.html
 *      应用开发者: ONEXIN大数据
 *      开发者QQ: 58389886
 *      更新日期: 202604012311
 *      授权域名: prasopkan.com
 *      授权码: 2025032214h78gN4Dn7o
 *      未经应用程序开发者/所有者的书面许可，不得进行反向工程、反向汇编、反向编译等，不得擅自复制、修改、链接、转载、汇编、发表、出版、发展与之有关的衍生产品、作品等
 */

/**
 * Open Graph For Discuz!X 2.0+
 * ============================================================================
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和使用；
 * 不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * @package    onexin_open_graph
 * @date	   2021-06-30
 * @author	   King
 * @copyright  Copyright (c) 2021 Onexin Platform Inc. (http://www.onexin.com)
 */
 
if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

require_once DISCUZ_ROOT . './source/plugin/onexin_open_graph/function_open_graph.php';

/*
//--------------Tall us what you think!----------------------------------

# Step 1 - Open Graph Protocol
Open Graph types
http://ogp.me/
http://developers.facebook.com/docs/opengraph#types

# Step 2 - Get Open Graph Tags
<meta property="og:title" content="The Rock" />
<meta property="og:type" content="video.movie" />
<meta property="og:url" content="http://www.imdb.com/title/tt0117500/" />
<meta property="og:image" content="http://ia.media-imdb.com/images/rock.jpg" />

/-------------Add - Get Open Graph Tags---------------------
width:height = 1.91:1

<meta content="362330673960860" property="fb:app_id">

https://developers.facebook.com/apps

*/	

class mobileplugin_onexin_open_graph {

	var $conf = array();
	var $isopen = FALSE;

	function __construct() {
		global $_G;		
		if(!isset($_G['cache']['plugin'])){
			loadcache('plugin');
		}
		$this->isopen = $_G['cache']['plugin']['onexin_open_graph']['isopen'] ? TRUE : FALSE;
	}

	function global_header_mobile() {
		global $_G;		
		if(!$this->isopen) return '';
        
        $yourself_file = DISCUZ_ROOT.'./source/plugin/onexin_open_graph/protocol/mod.'.CURMODULE.'.php';
        if(file_exists($yourself_file)){
		    include_once $yourself_file;
        }else{
		    include_once DISCUZ_ROOT.'./source/plugin/onexin_open_graph/protocol/mod.index.php';
        }
        
        return '';
	}

}