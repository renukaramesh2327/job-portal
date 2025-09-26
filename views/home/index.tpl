<!DOCTYPE html>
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
    {if isset($smarty.session.profileSuccess) && $smarty.session.profileSuccess == 1}
		Successfully your  profile created.
	{/if}	
</div>
<div id="page" class="order-main">
  <div id="errMessage" style="display:none;"></div>
   <div id="content" style="position: absolute; top: 100px;">

	<div id="main-content">
		<h2> Welcome to Disability Job Portal Website</h2>
		
	</div>
{if empty($smarty.session.user_id) && empty($smarty.session.userProfileId)}
	<div id="nav">
		Not a User?    <a href="/user/register">Sign Up</a> <br> 
		Already User	<a href="/user/login">Login</a>
	{/if}
	</div>

</div>

</body>
</html>