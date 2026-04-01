<?php

/**
 *      This is NOT a freeware, use is subject to license terms
 *      应用名称: ①Open Graph 门户组件 3.0
 *      下载地址: https://addon.dismall.com/plugins/onexin_open_graph.html
 *      应用开发者: ONEXIN大数据
 *      开发者QQ: 58389886
 *      更新日期: 202604012313
 *      授权域名: prasopkan.com
 *      授权码: 2025032214awSyjqgyqW
 *      未经应用程序开发者/所有者的书面许可，不得进行反向工程、反向汇编、反向编译等，不得擅自复制、修改、链接、转载、汇编、发表、出版、发展与之有关的衍生产品、作品等
 */

/**
 * Open Graph For Discuz!X 2.0+
 * ============================================================================
 * 这不是一个自由软件！您只能在不用于商业目的的前提下对程序代码进行修改和使用；
 * 不允许对程序代码以任何形式任何目的的再发布。
 * ============================================================================
 * @package    onexin_open_graph
 * @date	   2020-03-16
 * @author	   King
 * @copyright  Copyright (c) 2020 Onexin Platform Inc. (http://www.onexin.com)
 */
 
if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/*
//--------------Tall us what you think!----------------------------------
*/

            _onexin_og_mod_view();
//        if(CURMODULE == 'view'){
//        }
		
	function _onexin_og_mod_view() {
        global $_G, $article, $content;
           
            // portal.php?mod=view&aid=182
		if(!$article['aid']) return '';   
        
			$conf = $_G['cache']['plugin']['onexin_open_graph'];
			$conf['type'] = $conf['type'] ? $conf['type'] : 'article';
			$conf['site_name'] = $conf['site_name'] ? $conf['site_name'] : $_G['setting']['bbname'];
			$conf['msg_length'] = $conf['msg_length'] ? $conf['msg_length'] : '160';
			
        	$desc = !empty($article['summary']) ? $article['summary'] : $content['content'];
        
        if(in_array('portal_article', $_G['setting']['rewritestatus'])) {
            $canonical = rewriteoutput('portal_article', 1, '', $article['aid'], 1, '');
        } else {
            $canonical = 'portal.php?mod=view&aid='.$article['aid'];
        }
        
        // OGDATA
        $fdata = array(
            'title' => strip_tags($article['title']),
            'description' => _onexin_ogsummary($desc, $conf['msg_length']),
            'type' => $conf['type'],
            'url' => $_G['siteurl'].$canonical,					
            'site_name' => $conf['site_name'],
            'image' => _onexin_ogimage($content['content'], $conf['image_num']),
        );
        
        // Open Graph Tags
        $_G['setting']['seohead'] = _onexin_ogcode($fdata) . $_G['setting']['seohead'];
		
	}