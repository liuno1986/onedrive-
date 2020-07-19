<?php view::layout('layout')?>
<?php 
function file_ico($item){
  $ext = strtolower(pathinfo($item['name'], PATHINFO_EXTENSION));
  if(in_array($ext,['bmp','jpg','jpeg','png','gif'])){
  	return "image";
  }
  if(in_array($ext,['mp4','mkv','webm','avi','mpg', 'mpeg', 'rm', 'rmvb', 'mov', 'wmv', 'mkv', 'asf'])){
  	return "ondemand_video";
  }
  if(in_array($ext,['ogg','mp3','wav'])){
  	return "audiotrack";
  }
  return "insert_drive_file";
}
?>

<?php view::begin('content');?>

<?php if(is_login()):?>
<div class="mdui-container-fluid" >
	<div class="nexmoe-item">
	<button class="mdui-btn mdui-ripple" id="pagesearch">过滤</button>
	<button class="mdui-btn mdui-ripple" id="newfolder">新建文件夹</button>
	<button class="mdui-btn mdui-ripple" id="file_upload">上传文件</button>
	<button class="mdui-btn mdui-ripple multiopt" id="deleteall" style="display: none;">删除</button>
	<button class="mdui-btn mdui-ripple multiopt" id="copybtn" onclick="copy()" style="display: none;">复制</button>
	<button class="mdui-btn mdui-ripple multiopt" id="cutbtn" onclick="cut()" style="display: none;">剪切</button>
	<button class="mdui-btn mdui-ripple" id="pastebtn"  onclick="paste()" style="display: none;">粘贴</button>
	<button class="mdui-btn mdui-ripple singleopt" id="rename" style="display: none;">重命名</button>
	<button class="mdui-btn mdui-ripple multiopt" id="sharebtn" style="display: none;">分享</button>
	</div>
</div>
<?php endif;?> 


<div class="mdui-container-fluid">
<?php if($head):?>
<div class="mdui-typo" style="padding: 20px;">
	<?php e($head);?>
</div>
<?php endif;?>
<style>
.thumb .th{
	display: none;
}
.thumb .mdui-text-right{
	display: none;
}
.thumb .mdui-list-item a ,.thumb .mdui-list-item {
	width:217px;
	height: 230px;
	float: left;
	margin: 10px 10px !important;
}

.thumb .mdui-col-xs-12,.thumb .mdui-col-sm-7{
	width:100% !important;
	height:230px;
}

.thumb .mdui-list-item .mdui-icon{
	font-size:100px;
	display: block;
	margin-top: 40px;
	color: #7ab5ef;
}
.thumb .mdui-list-item span{
	float: left;
	display: block;
	text-align: center;
	width:100%;
	position: absolute;
    top: 180px;
}
/*loading动画*/
.simple-spinner {
  height: 100%;
  border: 8px solid rgba(150, 150, 150, 0.2);
  border-radius: 50%;
  border-top-color: rgb(150, 150, 150);
  animation: rotate 1s 0s infinite ease-in-out alternate;
}
@keyframes rotate {
  0%   { transform: rotate(0);      }
  100% { transform: rotate(360deg); }
}
</style>
<div class="nexmoe-item">
	<div class="mdui-row">
		<ul class="mdui-list">
			<li class="mdui-list-item th" id="indexsort">
			<?php if(is_login()):?>
				<label class="mdui-checkbox"><input type="checkbox" value="" id="checkall" onclick="checkall()"><i
						class="mdui-checkbox-icon"></i></label>
				<?php endif;?> 
			<div class="mdui-col-xs-12 mdui-col-sm-7">文件 <i class="mdui-icon material-icons icon-sort" data-sort="name" data-order="downward">expand_more</i></div>
			<div class="mdui-col-sm-3 mdui-text-right">修改时间 <i class="mdui-icon material-icons icon-sort" data-sort="date" data-order="downward">expand_more</i></div>
			<div class="mdui-col-sm-2 mdui-text-right">大小 <i class="mdui-icon material-icons icon-sort" data-sort="size" data-order="downward">expand_more</i></div>
			</li>
			<?php if($path != '/'):?>
			<li class="mdui-list-item mdui-ripple" id="backtolast">
				<a href="<?php echo get_absolute_path($root.$path.'../');?>">
				<div class="mdui-col-xs-12 mdui-col-sm-7">
					<i class="mdui-icon material-icons">arrow_upward</i>
					..
				</div>
				<div class="mdui-col-sm-3 mdui-text-right"></div>
				<div class="mdui-col-sm-2 mdui-text-right"></div>
				</a>
			</li>
			<?php endif;?>
			
			<li class="mdui-list-item mdui-ripple filter" id="pending" style="display:none;"><div class="simple-spinner" id="loading"></div>文件加载中~~~
			</li>
			<?php foreach((array)$items as $item):?>
				<?php if(!empty($item['folder'])):?>

			<li class="mdui-list-item mdui-ripple filter" data-sort 
						data-sort-name="<?php echo $item['name'] ;?>"
						data-sort-date="<?php echo $item['lastModifiedDateTime'];?>"
						data-sort-size="<?php echo $item['size'];?>" 
						id="<?php echo $item["id"] ?>">
				<div class="simple-spinner loading-gif" style="display: none;"></div>
				<?php if(is_login()):?>
				<label class="mdui-checkbox">
					<input type="checkbox" value="<?php echo $item["id"] ?>" name="itemid" onclick="onClickHander()">
					<i class="mdui-checkbox-icon"></i></label>
				<?php endif;?> 		
				<a href="<?php echo get_absolute_path($root.$path.rawurlencode($item['name']));?>">
				<div class="mdui-col-xs-12 mdui-col-sm-7 mdui-text-truncate">
					<i class="mdui-icon material-icons">folder_open</i>
					<span><?php echo $item['name'];?></span>
				</div>
				<div class="mdui-col-sm-3 mdui-text-right"><?php echo date("Y-m-d H:i:s", $item['lastModifiedDateTime']);?></div>
				<div class="mdui-col-sm-2 mdui-text-right"><?php echo onedrive::human_filesize($item['size']);?></div>
				</a>
			</li>
				<?php else:?>
			<li class="mdui-list-item file mdui-ripple filter" data-sort
						data-sort-name="<?php echo $item['name'];?>"
						data-sort-date="<?php echo $item['lastModifiedDateTime'];?>"
						data-sort-size="<?php echo $item['size'];?>" 
						id="<?php echo $item["id"] ?>">
				<div class="simple-spinner loading-gif" style="display: none;"></div>
						<?php if(is_login()):?>
				<label class="mdui-checkbox">
					<input type="checkbox" value="<?php echo $item["id"] ?>" name="itemid" onclick="onClickHander()">
					<i class="mdui-checkbox-icon"></i></label>
				<?php endif;?> 	
				<a href="<?php echo get_absolute_path($root.$path).rawurlencode($item['name']);?>" target="_blank">
				<div class="mdui-col-xs-12 mdui-col-sm-7 mdui-text-truncate">
					<i class="mdui-icon material-icons"><?php echo file_ico($item);?></i>
					<span><?php e($item['name']);?></span>
				</div>
				<div class="mdui-col-sm-3 mdui-text-right"><?php echo date("Y-m-d H:i:s", $item['lastModifiedDateTime']);?></div>
				<div class="mdui-col-sm-2 mdui-text-right"><?php echo onedrive::human_filesize($item['size']);?></div>
				</a>
			</li>
				<?php endif;?>

				<?php endforeach;?>
		</ul>
	</div>
</div>
<?php if($readme):?>
<div class="mdui-typo mdui-shadow-3" style="padding: 20px;margin: 20px; ">
	<div class="mdui-chip">
	  <span class="mdui-chip-icon"><i class="mdui-icon material-icons">face</i></span>
	  <span class="mdui-chip-title">README.md</span>
	</div>
	<?php e($readme);?>
</div>
<?php endif;?>
</div>

<div class="mdui-fab-wrapper" id="myFab">
    <button class="mdui-fab mdui-ripple mdui-color-theme-accent">
      <i class="mdui-icon material-icons">add</i>
      <i class="mdui-icon mdui-fab-opened material-icons">mode_edit</i>
    </button>
    <div class="mdui-fab-dial">
	  
      <button class="mdui-fab mdui-fab-mini mdui-ripple mdui-color-pink" onclick="location.href='/?/offline'" style="display: <?php if(!$manager['offline']) echo "none" ;else echo "inline" ?>;"><i class="mdui-icon material-icons">cloud_upload</i>
      </button>
      <button class="mdui-fab mdui-fab-mini mdui-ripple mdui-color-red" id="search" style="display: <?php if(!is_login()) echo "none" ;else echo "inline" ?>;"><i class="mdui-icon material-icons">&#xe8b6;</i>
      </button>
      <button class="mdui-fab mdui-fab-mini mdui-ripple mdui-color-orange" onclick="location.href='/?/admin'"><i class="mdui-icon material-icons">account_circle</i>
      </button>
      <button class="mdui-fab mdui-fab-mini mdui-ripple mdui-color-blue" onclick="thumb()"><i class="mdui-icon material-icons" id="format_list">format_list_bulleted</i>
      </button>
    </div>
</div>

<div class="mdui-container">
  <div class="mdui-dialog" id="fileupload-dialog">
    <div class="mdui-dialog-title">文件上传</div>
    <div class="mdui-dialog-content">
		<form id="filesubmit" action="?/onlinefileupload" method="post" enctype="multipart/form-data" >
			<input class="mdui-center" type="file" style="margin: 50px 0;" name="onlinefile" />
			<input type="text" style="display: none;" name="uploadurl" value="<?php echo $_SERVER['REQUEST_URI']; ?>"/>
		</form>
		<div class="mdui-row-xs-3">
			<div class="mdui-col"></div>
				<div class="mdui-col">
					<button class="mdui-btn mdui-btn-block mdui-color-theme-accent mdui-ripple" onclick="submitForm()">上传</button>
				</div>
		</div>
	</div>
    <div class="mdui-dialog-actions">
      <button class="mdui-btn mdui-ripple" mdui-dialog-cancel>取消</button>
    </div>
  </div>
</div>

<div class="mdui-container">
 <div class="mdui-dialog" id="search_form">
    <div class="mdui-dialog-content">
		<form action="?/search" method="post">
			<div class="mdui-textfield mdui-textfield-floating-label">
				<label class="mdui-textfield-label">输入关键词</label>
				<input class="mdui-textfield-input" type="text" style="margin: 20px 0;" name="keyword" />
				<div class="mdui-row-xs-3">
				<div class="mdui-col"></div>
					<div class="mdui-col">
						<button class="mdui-btn mdui-btn-block mdui-color-theme-accent mdui-ripple">提交</button>
					</div>
				</div>
			</div>
		</form>
	</div>
  </div>
</div>

<div class="mdui-container">
 <div class="mdui-dialog" id="share">
    <div class="mdui-dialog-content">
			<div class="mdui-textfield mdui-textfield-floating-label">
				<label class="mdui-textfield-label">选中的项目链接</label>
				<textarea class="mdui-textfield-input" style="margin: 20px 0;" rows="5" readonly id="sharelinks"></textarea>
			</div>
	</div>
  </div>
</div>
<!-- <script src="https://cdn.jsdelivr.net/gh/xieqifei/OneindexN@v1.31/statics/js/nexmoe.js"></script> -->

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5/dist/jquery.min.js" ></script>
<script src="https://cdn.bootcdn.net/ajax/libs/clipboard.js/2.0.6/clipboard.min.js"></script>
<script>
    function copy(){
    document.cookie="copyitems="+JSON.stringify(check_val);
    document.getElementById('copybtn').style.display="none";
    document.getElementById('pastebtn').style.display="";
    document.getElementById('cutbtn').style.display="none";
}
//点击剪切
function cut(){
    document.cookie="cutitems="+JSON.stringify(check_val);
    document.getElementById('pastebtn').style.display="";
    document.getElementById('cutbtn').style.display="none";
    document.getElementById('copybtn').style.display="none";
}
//判断cookie是否有复制和粘贴
var pastebtn = document.getElementById('pastebtn');
if(!getCookie('cutitems')&&!getCookie('copyitems')){
    pastebtn.style.display="none";
}else{
    pastebtn.style.display="";
}
//点击粘贴
function paste(){
    $('#pending').css('display',null);
    if(getCookie('cutitems')){
    	// var json_data = {cutitems:getCookie('cutitems'),url:window.location.href};
    	var json_data = '{"cutitems":'+getCookie('cutitems')+',"url":"'+window.location.href+'"}';
        var httpRequest = new XMLHttpRequest();
            httpRequest.open('POST', '?/paste', true);
            httpRequest.setRequestHeader("Content-type","application/json");//设置请求头 注：post方式必须设置请求头（在建立连接后设置请求头）
            // var query=JSON.stringify(json_data);
            httpRequest.send(json_data);
            var itemsid=JSON.parse(getCookie('cutitems'));
            httpRequest.onreadystatechange = function () {
                if (httpRequest.readyState == 4 && httpRequest.status == 200) {
                    var resp_json = JSON.parse(httpRequest.responseText);
                    var resperror = 0;
                    var errormsg ='';
                    for(var i=0;i<resp_json.length;i++){
                    	var item_json=JSON.parse(resp_json[i]);
                    	if(item_json.id){
                    		var $item_domstr = getListDom(item_json);
                    		if($('#backtolast').length>0){
			                    $('#backtolast').after($item_domstr);
			                }else{
			                     $('#indexsort').after($item_domstr);
			                }
                    	}
                    	else if(item_json.error){
                    		resperror = 1;
                    		errormsg = item_json['error']['message'];
                    	}
                    }
                    if(resperror==1){
                    	alert('移动失败，错误代码：'+errormsg);
                    }
                    $('#pending').css('display','none');
                    document.cookie = "cutitems=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.getElementById('pastebtn').style.display='none';
                    document.getElementById('cutbtn').style.display="";
                    document.getElementById('copybtn').style.display="";    
                }
                if(httpRequest.status==502&&httpRequest.readyState==4){
                	$('#pending').css('display','none');
                	document.cookie = "cutitems=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.getElementById('pastebtn').style.display='none';
                    document.getElementById('cutbtn').style.display="";
                    document.getElementById('copybtn').style.display=""; 
                    alert('服务器无响应！');
                }
            };
    }else if(getCookie('copyitems')){
    	// var json_data = {cutitems:getCookie('cutitems'),url:window.location.href};
    	var json_data = '{"copyitems":'+getCookie('copyitems')+',"url":"'+window.location.href+'"}';
        var httpRequest = new XMLHttpRequest();
            httpRequest.open('POST', '?/paste', true);
            httpRequest.setRequestHeader("Content-type","application/json");
            httpRequest.send(json_data);
            var resperror=0;
            var respsuccess=0
            httpRequest.onreadystatechange = function () {
                if (httpRequest.readyState == 4 && httpRequest.status == 200) {
                    var resp = JSON.parse(httpRequest.responseText);
                    for(var i=0;i<resp.length;i++){
                    	var resp_data = resp[i];
                    	if(resp_data.http_code!=202){
                    		resperror++;
                    	}else if(resp_data.http_code==202){
                    		respsuccess++;
                    	}
                    }
                    document.cookie = "copyitems=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.getElementById('pastebtn').style.display='none';
                    document.getElementById('cutbtn').style.display="";
                    document.getElementById('copybtn').style.display="";
                    $('#pending').css('display','none');
                	alert('共'+respsuccess+'个文件复制成功,'+resperror+'个文件复制失败,大文件复制时间较长，请自行刷新页面！');
                }else{
                	//需要删除
                	$('#pending').css('display','none');
                    document.cookie = "copyitems=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.getElementById('pastebtn').style.display='none';
                    document.getElementById('cutbtn').style.display="";
                    document.getElementById('copybtn').style.display="";  
                }
            };
    }
    
}
//获取cookie
function getCookie(cname){
    var name = cname + "=";
    var ca = document.cookie.split(';');
    for(var i=0; i<ca.length; i++) {
        var c = ca[i].trim();
        if (c.indexOf(name)==0) { 
            return c.substring(name.length,c.length); 
        }
    }
    return false;
}
//获取新的dom
function getListDom(item){
	var $domstr='';
	var path=item.parentReference.path.replace("/drive/root:","?")+"/"+item.name;
	if(item['folder']){
		$domstr='<li class="mdui-list-item mdui-ripple filter" data-sort data-sort-name="'+item.name+'" data-sort-date="'+item.lastModifiedDateTime+'" data-sort-size="'+item.size+'" id="'+item.id+'"><label class="mdui-checkbox"><input type="checkbox" value="'+item.id+'" name="itemid" onclick="onClickHander()"><i class="mdui-checkbox-icon"></i></label><a href="'+path+'"><div class="mdui-col-xs-12 mdui-col-sm-7 mdui-text-truncate"><i class="mdui-icon material-icons">folder_open</i><span>'+item.name+'</span></div><div class="mdui-col-sm-3 mdui-text-right">'+item.lastModifiedDateTime.replace(/[a-zA-Z]/g,' ')+'</div><div class="mdui-col-sm-2 mdui-text-right">'+item.size+'</div></a></li>';
	}else{
		$domstr='<li class="mdui-list-item file mdui-ripple filter" data-sort data-sort-name="'+item.name+'" data-sort-date="'+item.lastModifiedDateTime+'" data-sort-size="'+item.size+'" id="'+path+'"><label class="mdui-checkbox"><input type="checkbox" value="'+item.id+'" name="itemid" onclick="onClickHander()"><i class="mdui-checkbox-icon"></i></label><a href="'+path+'" target="_blank"><div class="mdui-col-xs-12 mdui-col-sm-7 mdui-text-truncate"><i class="mdui-icon material-icons">insert_drive_file</i><span>'+item.name+'</span></div><div class="mdui-col-sm-3 mdui-text-right">'+item.lastModifiedDateTime.replace(/[a-zA-Z]/g,' ')+'</div><div class="mdui-col-sm-2 mdui-text-right">'+item.size+'</div></a></li>';
	}
	return $domstr;
}
</script>
<?php view::end('content');?>
