<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disability Job Portal | Register </title>
	<link rel="stylesheet" href="/styles.css">
	  <script src="/js/script.js"></script> 
</head>
<body>
    <div class="container">
        <h1>Sign Up</h1>
		
		<div class="error" style="{if $error}display:block;{else}display:none;{/if}color:red;">
			<span>{$error}</span><br clear="all"/>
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
</html>