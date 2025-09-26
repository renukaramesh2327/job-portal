<?php
/* Smarty version 5.4.1, created on 2024-11-05 08:49:01
  from 'file:user\userRegister.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67298ea5330008_18788604',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '10938608d940b8b07121b961dd9aaab9f47fd44c' => 
    array (
      0 => 'user\\userRegister.tpl',
      1 => 1727264813,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67298ea5330008_18788604 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\xampp\\htdocs\\djob\\views\\user';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disability Job Portal | Register </title>
	<link rel="stylesheet" href="/styles.css">
	  <?php echo '<script'; ?>
 src="/js/script.js"><?php echo '</script'; ?>
> 
</head>
<body>
    <div class="container">
        <h1>Sign Up</h1>
		
		<div class="error" style="<?php if ($_smarty_tpl->getValue('error')) {?>display:block;<?php } else { ?>display:none;<?php }?>color:red;">
			<span><?php echo $_smarty_tpl->getValue('error');?>
</span><br clear="all"/>
		</div>
        <form id="register" action="register" method="post">
        <table style="padding-left: 2px; font-size: 12px;border-collapse:inherit;border-spacing:5px;">
        <tr>
            <td><label for="name">Name:</label></td>
            <td><input type="text" id="name" name="name" required></td>
		</tr>
        <tr>
            <td>  
				<label for="email">Email:</label></td>
           <td><input type="email" id="email" name="email" required></td>
		</tr>
        <tr>
            <td>   <label for="password">Password:</label></td>
            <td><input type="password" id="password" name="password" required></td>
		</tr>
        <tr>
            <td>    <label for="confirm-password">Confirm Password:</label></td>
            <td><input type="password" id="confirmPassword" name="confirmPassword" required></td>
		</tr>
		<tr>
            <td><input type="submit" value="Sign Up" class="button-style" onclick="return validatePass();"/></td><td></td>
        </tr> 	
		
		<tr>
            <td><p>Already have an account? <a href="login">Log In</a></p></td><td></td></tr>
		</table>
		
        </form>
        
    </div>
</body>
</html><?php }
}
