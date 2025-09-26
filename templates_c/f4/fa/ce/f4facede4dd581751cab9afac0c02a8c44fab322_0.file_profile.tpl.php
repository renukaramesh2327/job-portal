<?php
/* Smarty version 5.4.1, created on 2024-11-05 08:49:52
  from 'file:user\profile.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67298ed85327f7_26608974',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f4facede4dd581751cab9afac0c02a8c44fab322' => 
    array (
      0 => 'user\\profile.tpl',
      1 => 1727264813,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67298ed85327f7_26608974 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\xampp\\htdocs\\djob\\views\\user';
?><!DOCTYPE html>
<html>
<head>
	<title>Job Portal Form</title>
	<link rel="stylesheet" href="../styles.css">
	<link rel="stylesheet" href="../jobApplication.css">
</head>
<body>
	<div class="container">
		<h2>Job Application Form</h2>	
		
    <div class="error" style="<?php if ($_smarty_tpl->getValue('error')) {?>display:block;<?php } else { ?>display:none;<?php }?>color:red;">
			<span><?php echo $_smarty_tpl->getValue('error');?>
</span><br clear="all"/>
		</div>
	<div class="form-group">
		<form id="jobApplication" action="/user/profile?a=create" method="post" enctype="multipart/form-data">			
			 <table style="padding-left: 2px; font-size: 12px;border-collapse:inherit;border-spacing:5px;">
			 <!-- Section 1: Job Details -->
			    <tr><td colspan="2"><h3>Job Details</h3></td></tr>
				<tr>
				<td><label for="mode of job">Job: </label></td>
				<td>
					<select id="mode of job" name="modeOfJob" required>
					<?php if ($_POST['modeOfJob'] != '') {?>
						<?php $_smarty_tpl->assign('selectedmodeOfJob', $_POST['modeOfJob'], false, NULL);?>  
					<?php }?>
					<?php if ($_POST['modeOfJob'] == '') {?>
						<option value="">Select</option>
					<?php }?>
					<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('modeOfJobs'),'selected'=>$_smarty_tpl->getValue('selectedmodeOfJob')), $_smarty_tpl);?>

						<!--option value="">select Category</option>
						<option value="onlinemode">Online Mode</option>
						<option value="offlinemode">Offline Mode</option>
						<option value="partTime">Part time</option -->	
					</select></td>
				</tr>
			<tr>
			  <td><label for="job-category">Job Category:</label></td>
			<td><select id="job-category" name="jobCatId" required>
			
			<?php if ($_POST['jobCatId'] != '') {?>
                <?php $_smarty_tpl->assign('selectedCategory', $_POST['jobCatId'], false, NULL);?>  
            <?php }?>
            <?php if ($_POST['jobCatId'] == '') {?>
                <option value="">Select</option>
            <?php }?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('jobCategory'),'selected'=>$_smarty_tpl->getValue('selectedCategory')), $_smarty_tpl);?>

            
            </select></td>
			</tr>
			<tr>
				<td><label for="location">Location:</label></td>
				<td><input type="text" id="location" name="location" <?php if ((null !== ($_POST['location'] ?? null))) {?> value="<?php echo $_POST['location'];?>
"<?php } else { ?> value="" <?php }?> required></td>
			</tr>
			
			<!-- Section 2: Applicant Details -->
			<tr><td colspan="2"><h3>Applicant Details</h3></td></tr>
			<tr>
				<td><label for="name">Full Name:</label></td>
				<td><input type="text" id="name" name="full_name" value="<?php echo $_smarty_tpl->getValue('userData')->name;?>
" required></td>
			</tr>
			<div class="form-group">
				<td><label for="email">Email:</label></td>
				<td><input type="email" id="email" name="email" value="<?php echo $_smarty_tpl->getValue('userData')->email;?>
" required></td>
			</div>
			<tr>
				<td><label for="phone">Phone:</label></td>
				<td><input type="tel" id="phone" name="phone"  <?php if ((null !== ($_POST['phone'] ?? null))) {?> value="<?php echo $_POST['phone'];?>
"<?php } else { ?> value="" <?php }?> required></td>
			</tr>
			
			<!-- Section 3: Resume and Cover Letter -->
			<tr><td colspan="2"><h3>Resume and Cover Letter</h3></td></tr>
			<tr>
				<td><label for="resume">Resume:</label>
				<td><input type="file" id="resume" name="resume" required>
			</tr>
			<tr>
				<td><label for="cover-letter">Cover Letter:</label></td>
				<td><textarea id="cover-letter" name="coverLetter" rows="5" required><?php if ((null !== ($_POST['coverLetter'] ?? null))) {
echo $_POST['coverLetter'];
} else { ?> <?php }?></textarea></td>
			</tr>
			
			<!-- Submit Button -->
			<tr><td colspan="2" style="text-align: center;"><button class="button" type="submit">Apply Now</button></td></tr>
			</table>
		</form>
	</div>
</div>
</body>
</html>
</html><?php }
}
