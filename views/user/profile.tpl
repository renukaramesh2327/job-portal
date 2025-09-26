<!DOCTYPE html>
<html>
<head>
	<title>Job Portal Form</title>
	<link rel="stylesheet" href="../styles.css">
	<link rel="stylesheet" href="../jobApplication.css">
</head>
<body>
	<div class="container">
		<h2>Job Application Form</h2>	
		
    <div class="error" style="{if $error}display:block;{else}display:none;{/if}color:red;">
			<span>{$error}</span><br clear="all"/>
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
					{if $smarty.post.modeOfJob != ''}
						{assign var=selectedmodeOfJob value=$smarty.post.modeOfJob}  
					{/if}
					{if $smarty.post.modeOfJob == ''}
						<option value="">Select</option>
					{/if}
					{html_options options=$modeOfJobs selected=$selectedmodeOfJob}
						<!--option value="">select Category</option>
						<option value="onlinemode">Online Mode</option>
						<option value="offlinemode">Offline Mode</option>
						<option value="partTime">Part time</option -->	
					</select></td>
				</tr>
			<tr>
			  <td><label for="job-category">Job Category:</label></td>
			<td><select id="job-category" name="jobCatId" required>
			
			{if $smarty.post.jobCatId != ''}
                {assign var=selectedCategory value=$smarty.post.jobCatId}  
            {/if}
            {if $smarty.post.jobCatId == ''}
                <option value="">Select</option>
            {/if}
            {html_options options=$jobCategory selected=$selectedCategory}
            
            </select></td>
			</tr>
			<tr>
				<td><label for="location">Location:</label></td>
				<td><input type="text" id="location" name="location" {if isset($smarty.post.location)} value="{$smarty.post.location}"{else} value="" {/if} required></td>
			</tr>
			
			<!-- Section 2: Applicant Details -->
			<tr><td colspan="2"><h3>Applicant Details</h3></td></tr>
			<tr>
				<td><label for="name">Full Name:</label></td>
				<td><input type="text" id="name" name="full_name" value="{$userData->name}" required></td>
			</tr>
			<div class="form-group">
				<td><label for="email">Email:</label></td>
				<td><input type="email" id="email" name="email" value="{$userData->email}" required></td>
			</div>
			<tr>
				<td><label for="phone">Phone:</label></td>
				<td><input type="tel" id="phone" name="phone"  {if isset($smarty.post.phone)} value="{$smarty.post.phone}"{else} value="" {/if} required></td>
			</tr>
			
			<!-- Section 3: Resume and Cover Letter -->
			<tr><td colspan="2"><h3>Resume and Cover Letter</h3></td></tr>
			<tr>
				<td><label for="resume">Resume:</label>
				<td><input type="file" id="resume" name="resume" required>
			</tr>
			<tr>
				<td><label for="cover-letter">Cover Letter:</label></td>
				<td><textarea id="cover-letter" name="coverLetter" rows="5" required>{if isset($smarty.post.coverLetter)}{$smarty.post.coverLetter}{else} {/if}</textarea></td>
			</tr>
			
			<!-- Submit Button -->
			<tr><td colspan="2" style="text-align: center;"><button class="button" type="submit">Apply Now</button></td></tr>
			</table>
		</form>
	</div>
</div>
</body>
</html>
</html>