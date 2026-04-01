<?php

/**
 *      This is NOT a freeware, use is subject to license terms
 *      应用名称: ①Open Graph 论坛组件 3.6
 *      下载地址: https://addon.dismall.com/plugins/onexin_open_graph.html
 *      应用开发者: ONEXIN大数据
 *      开发者QQ: 58389886
 *      更新日期: 202604012312
 *      授权域名: prasopkan.com
 *      授权码: 2025032214R0uT09EHwT
 *      未经应用程序开发者/所有者的书面许可，不得进行反向工程、反向汇编、反向编译等，不得擅自复制、修改、链接、转载、汇编、发表、出版、发展与之有关的衍生产品、作品等
 */

/**
 * Open Graph For Discuz!X 2.0+
 * ============================================================================
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和使用；
 * 不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * @package    onexin_open_graph
 * @date	   2013-06-26
 * @author	   King
 * @copyright  Copyright (c) 2013 Onexin Platform Inc. (http://www.onexin.com)
 */
 
if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/*
//--------------Tall us what you think!----------------------------------
*/

            _onexin_og_mod_forumdisplay();
//        if(CURMODULE == 'forumdisplay'){
//        }
	
	function _onexin_og_mod_forumdisplay() {
		global $_G;	
			
            // forum.php?mod=forumdisplay&fid=40
		if(!$_G['fid']) return '';
				
			$conf = $_G['cache']['plugin']['onexin_open_graph'];
			$conf['type'] = $conf['type'] ? $conf['type'] : 'article';
			$conf['site_name'] = $conf['site_name'] ? $conf['site_name'] : $_G['setting']['bbname'];
			$conf['msg_length'] = $conf['msg_length'] ? $conf['msg_length'] : '160';
            
        if(in_array('forum_forumdisplay', $_G['setting']['rewritestatus'])) {
            $canonical = rewriteoutput('forum_forumdisplay', 1, '', $_G['fid'], 1, '');
        } else {
            $canonical = 'forum.php?mod=forumdisplay&fid='.$_G['fid'];
        }
					
		// OGDATA
		$fdata = array(
			'title' => strip_tags($_G['forum']['name']),
			'description' => _onexin_ogsummary($_G['forum']['description'], $conf['msg_length']),
			'type' => 'website',//$conf['type'],
			'url' => $_G['siteurl'].$canonical,
			'site_name' => $conf['site_name'],
            'image' => _onexin_ogimage($_G['forum']['description'], $conf['image_num']),
		);
        $fdata['image'][] = $_G['forum']['icon'];
		unset($msg);
		
		// Open Graph Tags
		$_G['setting']['seohead'] = _onexin_ogcode($fdata) . $_G['setting']['seohead'];

	}