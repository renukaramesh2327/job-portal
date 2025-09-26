<?php
/**
 * UserController: All actions related to Users like login
 * Add/Edit/Delete/Search User
 *  
 */
class UserController extends Controller 
{
    public $user;
    private $error;
	private $role;
	private $userDetails;
	private $userProfileDetails;
	private $uploads_dir;
	private $uploadOk;
	private $profileName;
	private $fileSize;
	private $fileType;
    
    function __Construct() {
        parent::__Construct("user");
        $this->user = new User($this->db);		
    }
	
	public function index()
	{
		$this->view->display("home\index.tpl");
	}
	
    /**
     * login - used for login.
     * TODO: Display a login form.
     */
    public function login () {
        if (isset($_POST["username"], $_POST["password"])) {
            if ($this->_userLogin()) {				
              header('Location: /user/profile');
			  $this->db->destructor();
            }
            else {
                $this->view->error = $this->error; 
				$this->view->title = "Login";//var_dump($this->view);exit;
                $this->view->display("user\login.tpl");
				$this->db->destructor();
				//header('Location: ' . $_SERVER["REQUEST_URI"]);
               
            }
        } else {
            if (!$this->checkAuthenticate()) {
                //Display login forms
                $this->view->error = $this->error;
				$this->view->title = "Login";
                $this->view->display("user\login.tpl");
				$this->db->destructor();
                exit;
            } elseif(!empty($_SESSION['userProfileId'])) {
                
				header("Location: /user/");
				$this->db->destructor();
            }
			else
			{
				header("Location: /user/register");
				$this->db->destructor();
			}
        }
        
    }
	
	/**
     * Register - used for Register.
     * TODO: Display a login form.
     */
    public function register () 
	{
		if(!empty($_POST))	
		{
			$email= $_POST['email'];
			$name = $_POST['name'];
			$password = $_POST['password'];
		
			if (!$this->user->isUserExists($email, $name))
        	{  
		    	$userData  = $this->user->insertUserDetails($name, $email, $password);
	            if (!empty($userData)) {
	                $_SESSION['success'] = 1;
                    header("Location: /user/login");
	            }
        	    else 
                {
                    $this->error = "Register is Not successful!.Please try again.";
                }
        	}
        	else 
        	{
        		$this->error  = "USERNAME/EMAIL ALREADY EXISTS.";				
        	}    
        }
		$this->view->error = $this->error;
		$this->view->title = "Sign Up";
		$this->view->display("user\userRegister.tpl");	
		
    }
	
	/**
     * jobApplication - used for applying job
     * TODO: Display a login form.
     */
    public function profile () {
        $url = $_SERVER["REQUEST_URI"];
		//var_dump($_SESSION);exit;
		 
		if (!$this->checkAuthenticate()) {
            $this->error();
        }
		
		if(!empty($_POST))	
		{
			if(!$this->_createProfile())
			{
				$this->view->error = $this->error;
			}
			else
			{
				$_SESSION['profile'] = 1;
				$this->view->success = "Successfully your  profile created.";
				header("Location: /user/");
			}
		}
		
		$jobCat = $this->user->getJobCategory();
		$modeOfJobs = $this->user->getModeOfJobs();		
		$this->view->userData = $this->userDetails;
		$this->view->jobCategory = $jobCat; 
		$this->view->modeOfJobs = $modeOfJobs;
		$this->view->display("user\profile.tpl");
    }
	
    
	private function _validatePassword($pwd)
    {
        $passwordRules =array('![0-9]+!', //one digit
							  '![a-z]+!', //one Lower char
							  '![A-Z]+!', //One upper char
							  '!\W+!'	  // One special char
							);
        //Bad Words
        $lower   = "abcdefghijklmnopqrstuvwxyz";
        $upper   = strtoupper($lower);
        $numbers = "0123456789";
        $qwerty  = "qwertyuiopasdfghjklzxcvbnm";
        $badwordsPattern = array($lower, $upper, $numbers, $qwerty);
        
		//If user enters 4 pin(only digits) then allow them to login
        if(strlen($pwd) === 4 && preg_match("![0-9]{4}!", $pwd)) 
        {
            return true;
        }
        //Length validation
        if( strlen($pwd) < 8 || strlen($pwd) > 12) {
            return false;
        }
        
		//Same char seq validation
        if(preg_match('/(.)\1\1/', $pwd))
        {
            return false;
        }
		
        foreach($passwordRules as $rule)
        {
            if(!preg_match($rule, $pwd) ) {
               return false;
            }
        }
        
        $len = strlen($pwd);
        foreach($badwordsPattern as $data) 
	    {
	       for($j=0; $j <= ($len - 3); $j++) 
	       {
				if(strpos($data, substr($pwd, $j, 3)) !== false)
				{
					$seq = substr($pwd, $j, 3);
				}
	       }   	  
		   if($seq)
		   {
				if (strpos($data, $seq) >= 0 )
				{
	                return false;
		        }
		   }       
	    }
        return true;
    }
	
    /**
     * _userLogin - used to check login attempts.
     * @return: boolean.
     */
    private function _userLogin() {
        $username = stripslashes($_POST["username"]);
        $password = stripslashes($_POST["password"]);
	    //$this->homePage = '';
        
        //Get the user details id, password, salt from DB by username
        $userData = $this->user->getUserByName($username);
		
        // If the user exists check the login attempt by the User.
        if(!empty($userData)) {
            $password = hash('sha512', $password . $userData->salt); 
                       
            // Check if the password in the database matches the password the user submitted. 
            if($userData->password == $password) { // Password is correct!
                // Get the user-agent string of the user
                $user_browser = $_SERVER['HTTP_USER_AGENT']; 
                
                // XSS protection as we might print this value
                $user_id = preg_replace("/[^0-9]+/", "", $userData->user_id);
                $username = preg_replace("/[^a-zA-Z0-9_\-]+/", "", 
                                            $userData->user_name);
                // regenerated the session, delete the old one after sucessful Login.  
				if (!empty(session_id())) {
					session_regenerate_id(true);    
				}
				else {
					session_start();
				}
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['login_string'] = hash('sha512', $user_id.$user_browser);
                $_SESSION['loggedIn_time'] = time();
				
                // Login successful.
                return true;                
            } else { //password is incorrect
                $this->error = "Entered Password is incorrect.";              
                return false;
            }
        } 
		else {  // No User exists. 
            $this->error = "User name does not exists.Please <a href='register'>SIGN UP.</a>";
            return false;
        }
    }
	
    
    /**
     * checkAuthenticate - used for authentication.
     */
    public function checkAuthenticate($id = '') {
        $loggedIn = false;
        $userId = 0;
        
        // Check if all session variables are set
        if(isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['login_string']) || (!empty($id))) {
            $user_id      = (!empty($id)) ? $id : $_SESSION['user_id'];
            $login_string = $_SESSION['login_string'];
            $username     = $_SESSION['username'];

            $user_browser = $_SERVER['HTTP_USER_AGENT']; // Get the user-agent string of the user.            
            $userData = $this->user->getUserNameId($user_id);
            $userProfileId = $this->user->getUserprofileId($user_id);
			
            if ($user_id) {
                $login_check = hash('sha512', $userData->user_id . $user_browser);
                if($login_check == $login_string || $login_check == $userData->login_string) {// Logged In!!!!
                    $loggedIn = true;
                    $userId = $userData->user_id;
					$this->userDetails = $userData;
                }
            }
			if ($userProfileId)
			{
				$_SESSION['userProfileId'] = $userProfileId;
			}
        }
        if (!empty($id)) {
            $this->db->destructor();
            echo $loggedIn;exit;
        }
        
        return $loggedIn;
    }
    
	private function _createProfile()
	{
		if (isset($_POST))
		{
			var_dump($_POST);
			$userData = $this->user->getUserByName($_SESSION['username']);
        	/** file upload code goes here.. after successful insert profile details to db
			* else display same page to upload file again
			*/
			if (!$this->_fileUpload()) {
				//$this->error = "File upload is not successful.Please try again."; //Sorry, your file was not uploaded.
				return false; 
			}
			else
			{
				$successMess = "The file ". htmlspecialchars( basename( $this->profileName)). " has been uploaded.";
				
				$userData  = $this->user->insertUserProfile($_POST, $userData->user_id);
				if (!empty($userData)) {
					$_SESSION['success'] = 1;
					return true;
				}
				else 
				{
					$this->error = "Register is Not successful!.Please try again.";
					return false;
				}
			}
		}
		else 
		{
			$this->error = "Job Application is not created.Please try again.";
			return false;
		}
		
	}
	
	private function _fileUpload()
	{
		$this->uploads_dir = APP_ROOT . "/uploads/";
		$allowedExtension = array("doc", "docx", "pdf");
		//var_dump($_FILES['resume']);exit;
		$this->profileName = $this->uploads_dir . basename($_FILES["resume"]["name"]);
		$this->uploadOk = 1;
		$this->fileType = strtolower(pathinfo($this->profileName, PATHINFO_EXTENSION));
		$this->fileSize = $_FILES["resume"]["size"];
		//var_dump(in_array($this->fileType, $allowedExtension));exit;
		
		
		// Allow certain file formats
		if(!empty($this->fileType) &&
			!in_array($this->fileType, $allowedExtension))
		{
			$this->error = "Sorry, only DOC, DOCX & PDF files are allowed.";
			$this->uploadOk = 0;
			return false;
		}
		elseif ($this->fileSize == 0 || $this->fileSize > 2000000)
		{
			$this->error = "Sorry, allowed file size is 2MB.";
			$this->uploadOk = 0;
			return false;
		}
		else
	    {
		  if (move_uploaded_file($_FILES["resume"]["tmp_name"], $this->profileName)) 
		  {
				return true;
		  } else 
		  {
			$this->uploadOk = 0; 
			$this->error =  "Sorry, there was an error uploading your file.";
			return false;
		  }
	    }
		return $this->uploadOk;
	}
    
    /**
     * logout - used to logout.
     * @param: $id - int - Using Ambassador id value from session. 
     */
    public function logout($id = "") {
        $user_id = (!empty($id)) ? $id : $_SESSION["user_id"];
        $this->user->updateUserLoggedInStatus($user_id, '');
        
        //sec_session_start();
        // Unset all session values
        $_SESSION = array();
        // get session parameters 
        $params = session_get_cookie_params();
        // Delete the actual cookie.
        setcookie(session_name(), '', time() - 42000, 
                  $params["path"], $params["domain"], 
                  $params["secure"], $params["httponly"]);
        // Destroy session
        session_destroy();
		$this->db->destructor();
        header('Location: /');
    }
}
?>