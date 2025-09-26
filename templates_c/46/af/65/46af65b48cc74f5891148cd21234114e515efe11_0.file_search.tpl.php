<?php
/* Smarty version 5.4.1, created on 2024-11-05 08:47:22
  from 'file:job\search.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67298e42a59781_06091851',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '46af65b48cc74f5891148cd21234114e515efe11' => 
    array (
      0 => 'job\\search.tpl',
      1 => 1727264813,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67298e42a59781_06091851 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\xampp\\htdocs\\djob\\views\\job';
?><!DOCTYPE html>
<html>
<head>
	<title>Job Portal Form | <?php echo $_smarty_tpl->getValue('title');?>
</title>
	<link rel="stylesheet" href="styles.css">
	<link rel="stylesheet" href="/jobApplication.css">
</head>
<body>
<div class="success" style="color:green;">
    <?php echo $_smarty_tpl->getValue('success');?>

</div>
<br/>
<div class="container">
	<h1> Jobs </h1>
    <div class="form-group">
        <form name="jobForm" action="/job/search/" method="post">
               <span class="searchOptions">
					Job Category
					<select name="category" id="category">
						 <option value=''>Select</option>
						 <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('category'),'selected'=>'$smarty.post.category'), $_smarty_tpl);?>

					</select>
				</span> <br/>
				<span class="searchOptions">
					Mode Of Job
				<select id="mode of job" name="modeOfJob" required>
					<?php if ($_POST['modeOfJob'] != '') {?>
						<?php $_smarty_tpl->assign('selectedmodeOfJob', $_POST['modeOfJob'], false, NULL);?>  
					<?php }?>
					<?php if ($_POST['modeOfJob'] == '') {?>
						<option value="">Select</option>
					<?php }?>
					<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('modeOfJobs'),'selected'=>$_smarty_tpl->getValue('selectedmodeOfJob')), $_smarty_tpl);?>

				</span> <br/>
				<span class="searchOptions">
                <input type="submit" value="Search" name="submit" id="search"/>
                </span><br/>
        </form>
    </div>
      <!--  Products display -->
      <div id="productResults">
        Job search results will goes here.....
    </div>
	<br/><br/><br/>
	<?php if (empty($_SESSION['user_id']) && empty($_SESSION['userProfileId'])) {?>
	<div id="nav">
		Not a User?    <a href="/user/register">Sign Up</a> <br> 
		Already User	<a href="/user/login">Login</a>
	<?php }?>
</div>
</div>

</body>
</html><?php }
}
