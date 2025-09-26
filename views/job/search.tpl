<!DOCTYPE html>
<html>
<head>
	<title>Job Portal Form | {$title}</title>
	<link rel="stylesheet" href="styles.css">
	<link rel="stylesheet" href="/jobApplication.css">
</head>
<body>
<div class="success" style="color:green;">
    {$success}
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
						 {html_options options=$category selected='$smarty.post.category'}
					</select>
				</span> <br/>
				<span class="searchOptions">
					Mode Of Job
				<select id="mode of job" name="modeOfJob" required>
					{if $smarty.post.modeOfJob != ''}
						{assign var=selectedmodeOfJob value=$smarty.post.modeOfJob}  
					{/if}
					{if $smarty.post.modeOfJob == ''}
						<option value="">Select</option>
					{/if}
					{html_options options=$modeOfJobs selected=$selectedmodeOfJob}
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
	{if empty($smarty.session.user_id) && empty($smarty.session.userProfileId)}
	<div id="nav">
		Not a User?    <a href="/user/register">Sign Up</a> <br> 
		Already User	<a href="/user/login">Login</a>
	{/if}
</div>
</div>

</body>
</html>