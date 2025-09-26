<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disability Job Portal | {$title} </title>
    <link rel="stylesheet" href="/styles.css">
	  <script src="/js/script.js"></script> 
</head>
<body>
	
    <div class="login-container">
        <h1>Login</h1>
		
		<div class="error" style="{if $error}display:block;{else}display:none;{/if}color:red;">
			<span>{$error}</span>.<br clear="all"/>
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
</html>