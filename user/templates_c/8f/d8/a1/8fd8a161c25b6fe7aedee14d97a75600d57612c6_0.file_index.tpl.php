<?php
/* Smarty version 5.4.1, created on 2024-11-05 08:48:03
  from 'file:home\index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67298e6b956642_13264763',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8fd8a161c25b6fe7aedee14d97a75600d57612c6' => 
    array (
      0 => 'home\\index.tpl',
      1 => 1727271011,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67298e6b956642_13264763 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'D:\\xampp\\htdocs\\djob\\views\\home';
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<head>
	<meta name="viewport" content="width=device-width" />
    <meta name='robots' content='noindex,nofollow' />
	<title>Disability Job Portal</title>
    <!-- link rel="stylesheet" href="styles.css" -->
	<style>
		body {
			background-image: url('image-url');
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
		}
	</style>
</head>
<body>
<div class="success" style="color:green;">
    <?php if ((null !== ($_SESSION['profileSuccess'] ?? null)) && $_SESSION['profileSuccess'] == 1) {?>
		Successfully your  profile created.
	<?php }?>	
</div>
<div id="page" class="order-main">
  <div id="errMessage" style="display:none;"></div>
   <div id="content" style="position: absolute; top: 100px;">

	<div id="main-content">
		<h2> Welcome to Disability Job Portal Website</h2>
		
	</div>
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
