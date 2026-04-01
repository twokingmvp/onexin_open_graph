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
 * @date	   2020-06-10
 * @author	   King
 * @copyright  Copyright (c) 2020 Onexin Platform Inc. (http://www.onexin.com)
 */
 
if(!defined('IN_DISCUZ')) {
	exit('Access Denied');
}

/*
//--------------Tall us what you think!----------------------------------
*/

            _onexin_og_mod_viewthread();
//        if(CURMODULE == 'viewthread'){
//        }
		
	function _onexin_og_mod_viewthread() {
        global $_G, $postlist;  
           
            // forum.php?mod=viewthread&tid=1974
		if(!$_G['tid']) return '';   
           
			$conf = $_G['cache']['plugin']['onexin_open_graph'];
			$conf['type'] = $conf['type'] ? $conf['type'] : 'article';
			$conf['site_name'] = $conf['site_name'] ? $conf['site_name'] : $_G['setting']['bbname'];
			$conf['msg_length'] = $conf['msg_length'] ? $conf['msg_length'] : '160';
            
        $msg = $postlist[$_G['forum_firstpid']]['message'];
		$author = $postlist[$_G['forum_firstpid']]['author'];
        
            $bigWidth = '400';
            $bigHeight = '400';		
            $attachfind = $attachreplace = $attachments = array();
            foreach ($postlist[$_G['forum_firstpid']]['attachments'] as $attach) {
                if ($attach['isimage'] == 0) {
                    continue;
                }
                if($attach['thumb']) $attach['attachment'] = $attach['attachment'].'.thumb.jpg';
                $attach['url'] = ($attach['remote'] ? $_G['setting']['ftp']['attachurl'] : $_G['setting']['attachurl']).'forum/'.$image['attachment'];
//				$attach['url'] = $_G['siteurl'] . getforumimg($attach['aid'], 1, $bigWidth, $bigHeight, 'fixnone');
                $attachfind[] = "/\[attach\]$attach[aid]\[\/attach\]/i";
                $attachreplace[] = '<img src="'. $attach['url'].'">';
            }
            
            if($attachfind) {
                $msg = preg_replace($attachfind, $attachreplace, $msg);
            }
        
        // VIDEO 增加封面
        if(preg_match("/https?:\/\/www.youtube.com\/(embed\/|v\/|watch\?v\=)([^?\/&]{11})/i", $msg, $matches)){
            $msg = '<img src="https://i.ytimg.com/vi/'.$matches[2].'/hqdefault.jpg">'.$msg;
        }
        
		// 主题封面
		$image = DB::fetch_first("SELECT * FROM ".DB::table('forum_threadimage')." WHERE tid = '$_G[tid]'");
		if(!empty($image['attachment'])){
			if($image['thumb']) $image['attachment'] = getimgthumbname($image['attachment']);
			$img = ($image['remote'] ? $_G['setting']['ftp']['attachurl'] : $_G['setting']['attachurl']).'forum/'.$image['attachment'];
			$msg = '<img src="'.$img.'">'.$msg;
		}
        
        
        /* [img] 还原为 <img> */
        $msg = preg_replace('|\[img(=\d+,\d+)?](.*?)\[/img\]|i', '<img src="\\2">', $msg);				
        
        // 过滤UBB
        $msg = preg_replace("#\[([a-z]+)(?:=[^\]]*)?\](.*?)\[/\\1\]#sim", '\2', $msg);
        
            if(in_array('forum_viewthread', $_G['setting']['rewritestatus'])) {
                $canonical = rewriteoutput('forum_viewthread', 1, '', $_G['tid'], 1, '', '');
            } else {
                $canonical = 'forum.php?mod=viewthread&tid='.$_G['tid'];
            }
                    
        // OGDATA
        $fdata = array(
            'title' => strip_tags($_G['forum_thread']['subject']),
            'description' => _onexin_ogsummary($msg, $conf['msg_length']),
            'type' => $conf['type'],
            'url' => $_G['siteurl'].$canonical,
            'site_name' => $conf['site_name'],
            'image' => _onexin_ogimage($msg, $conf['image_num']),
            'author' => $author,
        );
        unset($msg);
        
        // Open Graph Tags
        $_G['setting']['seohead'] = _onexin_ogcode($fdata) . $_G['setting']['seohead'];

	}