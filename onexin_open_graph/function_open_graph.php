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

/*
//--------------Tall us what you think!----------------------------------

og:title         标题
og:type          类型 article book movie
og:image         略缩图地址
og:url           页面地址
og:description   页面的简单描述
og:site_name     页面所在网站名
og:videosrc      视频或者Flash地址
og:audiosrc      音频地址


<meta property="og:title" content="{title}" />
<meta property="og:url" content="{url}" />
<meta property="og:image" content="{pic}" />
<meta property="og:description" content="{description}" />
<meta property="og:site_name" content="{sitename}" />
<meta property="og:type" content="{type}" />
<meta property="og:article:author" content="{author}" />


https://cards-dev.twitter.com/validator

<meta property="twitter:card" content="summary" />
<meta property="twitter:image" content="{pic}" />
<meta property="twitter:title" content="{title}" />
<meta property="twitter:creator" content="{author}" />
<meta property="twitter:site" content="{sitename}" />
<meta property="twitter:description" content="{description}" />
  
*/
	
// Open Graph TAGS
function _onexin_ogcode($data = array()){
    global $_G;
    $data['title'] = !empty($data['title']) ? $data['title'] : $data['site_name'];
    $data['description'] = !empty($data['description']) ? $data['description'] : $data['title'];
    $langcore = lang('core');
    $data['description'] = str_replace(array($langcore['fullblankspace'], "\t", "\r", "\n", '\'', '"'), '', $data['description']);
    
    $ogdata = $_G['cache']['plugin']['onexin_open_graph']['seohead']."\r\n";
    // og:
    foreach($data as $key => $val){
        if($key == 'image') {
            if(empty($val[0])){
                continue;
            }
            foreach($val as $vv){
                # vv#width#height
                $ogdata .= "<meta property=\"og:image\" content=\"".dhtmlspecialchars($vv)."\" />\r\n";
                $ogdata .= "<meta property=\"og:image:width\" content=\"600\" />\r\n";
                $ogdata .= "<meta property=\"og:image:height\" content=\"314\" />\r\n";  
            }
        }elseif($key == 'author') {
            $ogdata .= "<meta property=\"og:article:".$key."\" content=\"".dhtmlspecialchars($val)."\" />\r\n";
        }else{
            $ogdata .= "<meta property=\"og:".$key."\" content=\"".dhtmlspecialchars($val)."\" />\r\n";
        }
    }
	
	// twitter:
	$ogdata .= "<meta property=\"twitter:card\" content=\"summary\" />\r\n";
	foreach($data as $key => $val){
        if($key == 'image') {
            if(empty($val[0])){
                continue;
            }
            foreach($val as $kk => $vv){
				// 350x196 or 262x262
				if($kk > 0) continue;
                $ogdata .= "<meta property=\"twitter:image\" content=\"".dhtmlspecialchars($vv)."\" />\r\n"; 
            }
        }elseif($key == 'author') {
            $ogdata .= "<meta property=\"twitter:creator\" content=\"@".dhtmlspecialchars($val)."\" />\r\n";
        }elseif($key == 'site_name') {
            $ogdata .= "<meta property=\"twitter:site\" content=\"@".dhtmlspecialchars($val)."\" />\r\n";
        }elseif($key == 'type') {
			//
		}else{
            $ogdata .= "<meta property=\"twitter:".$key."\" content=\"".dhtmlspecialchars($val)."\" />\r\n";
        }
    }
	
    return $ogdata;
}
	
function _onexin_ogimage($message, $num = '10') {
    global $_G;
    
    $search = $replace = array();
    $search[] = "/\<img src=\"[^\"]*(image\/smiley|images\/bgimg)[^>]*\>/";
    $replace[] = '';        
    $search[] = "/src=\"[^>]*\" file=\"/";
    $replace[] = 'src="';        
    $search[] = '/<img [^>]*="forum.php/';
    $replace[] = '<img src="'. $_G['siteurl'] .'forum.php';        
    $search[] = '/src="(\.\/)?data\/attachment\//';
    $replace[] = 'src="'. $_G['siteurl'] .'data/attachment/';        
    $message = preg_replace($search, $replace, $message);
    
    preg_match_all("/\<img\s+[^>]*src=[\'\"]([^'\"]+)[\'\"\s\>]+/i", $message, $mathes);
    $pics = array_unique($mathes[1]);
    $image_list = array();
    $image_list = ( count($pics) > $num ) ? array_slice($pics, 0, $num) : $pics;
    return $image_list;
}

function _onexin_ogsummary($content, $length = 200) {
	$s = $r = array();
	$s[] = "/\[attach\].*?\[\/attach\]/";$r[] = '';
	$s[] = "/\[video\].*?\[\/video\]/";$r[] = '';
	$s[] = "/\[flash.*?\].*?\[\/flash\]/";$r[] = '';
	$s[] = "/\&[a-z]+\;/i";$r[] = '';
	$s[] = "/\<script.*?\<\/script\>/is";$r[] = '';
	$s[] = "/\<style.*?\<\/style\>/is";$r[] = '';
	$s[] = "/\<ignore_js_op\>.*?<\/ignore_js_op\>/is";$r[] = '';
	$s[] = "/\[hide=?\d*\](.*?)\[\/hide\]/is";$r[] = '';
	$s[] = "/\[.*?\]/";$r[] = '';
	$content = preg_replace($s, $r, $content);
	$content = cutstr(strip_tags($content), $length);
	return dhtmlspecialchars($content);
}