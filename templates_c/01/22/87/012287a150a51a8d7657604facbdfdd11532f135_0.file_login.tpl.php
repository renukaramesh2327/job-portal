<?php
/* Smarty version 5.4.1, created on 2024-11-05 08:49:36
  from 'file:user\login.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67298ec8d8f122_28001172',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '012287a150a51a8d7657604facbdfdd11532f135' => 
    array (
      0 => 'user\\login.tpl',
      1 => 1727264813,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67298ec8d8f122_28001172 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\xampp\\htdocs\\djob\\views\\user';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disability Job Portal | <?php echo $_smarty_tpl->getValue('title');?>
 </title>
    <link rel="stylesheet" href="/styles.css">
	  <?php echo '<script'; ?>
 src="/js/script.js"><?php echo '</script'; ?>
> 
</head>
<body>
	
    <div class="login-container">
        <h1>Login</h1>
		
		<div class="error" style="<?php if ($_smarty_tpl->getValue('error')) {?>display:block;<?php } else { ?>display:none;<?php }?>color:red;">
			<span><?php echo $_smarty_tpl->getValue('error');?>
</span>.<br clear="all"/>
		</div>
		
        <form id="loginForm" action="login" method="post">
            <table style="padding-left: 2px; font-size: 12px;border-collapse:inherit;border-spacing:5px;">
        <tr><td></td></tr>
        <tr><td></td></tr>
        <tr>
            <td><label for="username">USER NAME:</label></td>
            <td><input type="text" name="username" id="username" value="" size="30" required/></td>
        </tr>
        <tr>
            <td><label for="password">PASSWORD:</td>
            <td><input type="password" name="password" id="password" size="30" required/></td>
        </tr>
        <tr>
            <td colspan="2"><input type="submit" value="SUBMIT" class="button-style" onclick="return validateLogin();"/></td>
        </tr>    
		<tr>
            <td colspan="2">Have Not Registered already?  <a href="register">Sign Up</a></td>
        </tr>    
     </table></form>
    </div>
</body>
</html><?php }
}
