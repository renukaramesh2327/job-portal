<?php
class User extends BusinessObject
{
    private $_db;
    
    public function __Construct($db = null) {
        if ($db != null) {
            $this->_db = $db;
        }
		else {
			$this->_db = $this->_db();
		}
    }
    
    private function _setUserId($id) {
        $this->_userId = $id;
    }
    
    public function getUserId() {
        $this->_userId;
    }
    
    /**
     * getUserDetailsById - Used to get the USER details
     * @param: $userId - integer - user_id
     * @return: $data- Object - Details of User
     */
    public function getUserDetailsByName($name, $editUser = false) {
        $userData = array();
        $userId = $this->validateEmail($userId);
		
		if(empty($userId))
		{
			return false;
		}
        
        $whereClause = ' AND user_status_id = 1';
		if ($editUser)
            $whereClause = ' AND user_status_id != 2';
        
        $sql = "SELECT *
                FROM users u 
                WHERE u.user_id = " . $userId .  $whereClause ." 
                LIMIT 1";
        $result = $this->_db->query($sql);
        
        if (!empty($result) && $this->_db->numrows($result)) {        
            while ($data = $this->_db->fetch($result)) {
                $this->_setUserId($data->user_id);
                return $data;
            }
        }
        return $userData;
    }
    
    /**
     * getUserByName - Used to get the User data by user_name
     * @param: $userId - integer - user_id
     * @return: $userData - Object - Details of User
     */
    public function getUserByName($userName) 
	{
		$userName = $this->_db->escape_string($userName);
      
		if(empty($userName))
		{
			return false;
		}
		
        $userData = array();
        $sql = "SELECT * 
                FROM users 
                WHERE user_name = '" . $userName . "' 
                AND user_status = 1 LIMIT 1";
       
        $result = $this->_db->query($sql);
        
        if ($result && $this->_db->numrows($result)) {
            while ($userData = $this->_db->fetch($result)) {
               return $userData;
            }
        }
        return $userData;
    }
    
    
    /**
     * getUserName - used to get the User name of specific user.
     * @param: $id - int - user_id.
     * @return: $userData - object - name
     */
    public function getUserNameId($id){
    	$id = $this->validateInteger($id);
		
        if(empty($id))
		{
			return false;
		}
		
    	$sql = "SELECT user_id, user_name as name, email 
                FROM users 
                WHERE user_id = ". $id . "
                LIMIT 1";
                
    	$result = $this->_db->query($sql);
        
        if ($this->_db->numrows($result)) {
            while ($userData = $this->_db->fetch($result)) {
               return $userData;
            }
        }
        return false;
    }
	


	/**
     * insertUserDetails - used to insert User details.
     * @param: $user - array - $_POST values.
     * @return: boolean.
    */
    public function insertUserDetails($userName, $email, $password)
    {   
        $userName = $this->_db->escape_string($userName);
        $emailId  = $this->_db->escape_string($email);
		$password = $this->_db->escape_string($password);
		
		//Create random salt for password
		$random_salt = hash('sha512', uniqid(mt_rand(1, mt_getrandmax()), true));
		// Create salted password (Careful not to over season)
        $salted_password = hash('sha512', $password . $random_salt);
		

		$createdOn = date('Y-m-d H:i:s');
		$sql   = "insert into users (user_name, email, password, salt, user_status, created_on) values ( 
										  '" . $this->_db->escape_string($userName) . "',
										  '" . $emailId . "',
										  '" . $salted_password . "', 
										  '" . $random_salt . "',  1, 
										  '" . $createdOn . "');";
										  //echo $sql;exit;
										  
		$userResult = $this->_db->query($sql); //var_dump($userResult);
        if (!empty($userResult)) 
        {
            return true;
        }
        return false;
	}
	
	/**
     * insertUserProfile - used to insert User details.
     * @param: $user - array - $_POST values.
     * @return: boolean.
    */
    public function insertUserProfile($userdetails, $userId)
    {   
        $modeOfJob = $this->validateInteger($userdetails['modeOfJob']);
        $phone  = $this->validateInteger($userdetails['phone']);
		$jobCatId = $this->validateInteger($userdetails['jobCatId']);
		$coverLetter = $this->_db->escape_string($userdetails['coverLetter']);
		$location = $this->_db->escape_string($userdetails['location']);		
		$createdOn = date('Y-m-d H:i:s');
		
		$sql   = "insert into user_profile (user_id, job_mode_id, job_cat_id, phone, cover_letter, location, created_on, user_profile_status) values ( 
										  '" . $this->validateInteger($userId) . "',
										  '" . $modeOfJob . "',
										  '" . $jobCatId . "', 
										  '" . $phone . "',  
										  '" . $coverLetter . "',
										  '" . $location . "', 
										  '" . $createdOn . "', 1);";
										  
										  //echo $sql;exit;
										  
		$userResult = $this->_db->query($sql); 
        if (!empty($userResult)) 
        {
            return true;
        }
        return false;
	}
    
    /**
     * setWhereClause - used to set the where conditions.
     * @param: $where - array.
     */
    public function setWhereClause($where = array()) {
        $this->whereClause = "";    
        if(count($where) > 0) {
            foreach($where as $key => $value) {
                switch ($key) {
                    case "alphaName":
                        $whereClause[] = " ud.first_name LIKE '" . $value . "%'";
                        break;
                    case "firstName":
                        $whereClause[] = " ud.first_name" . " =('" . $value . "')";
                        break;
                    case "userId":
                        $whereClause[] = " ud.user_id" . " =(" . $value . ")";
                        break;
                    default:
                        $whereClause[] = " AND " . $key . " = " . $value;
                        break;
                }
            }
            
            $this->whereClause = " AND " .implode( " AND ", $whereClause);
        }     
    }

      
    /**
     * isUserExists - used to get Ambassador id's from ppo_users table.
     * @param: $id - int - user_id.
     * @return: number of rows of result.
     */ 
    public function isUserExists($emailId, $userName)
    {
        if(empty($emailId) || empty($userName))
		{
			return false;
		}
		
		$sql = "SELECT user_id 
                FROM users 
                WHERE user_name = '" . $userName . "' or email= '" . $emailId . "'";
         
        $result = $this->_db->query($sql);
        //var_dump($result);exit; 
        if(!empty($result)){
            return $this->_db->numrows($result);
        }
        return 0;
    }
    
        
    /**
     * _getMaxId - Used to get maximum value of id.
     * @return: $number->id + 1 - maximun id value incremented by 1.
     */
    private function _getMaxUserId(){
        $sql = "SELECT max(user_id) as id FROM users";
        $result = $this->_db->query($sql);
        if(!empty($result)){
            while ($number = $this->_db->fetch($result)) {
               return $number->id + 1;
            } 
        }
        return 0;
    }
	
	 /**
     * _getMaxId - Used to get maximum value of id.
     * @return: $number->id + 1 - maximun id value incremented by 1.
     */
    public function getUserprofileId($userId){
        $sql = "SELECT user_profile_id as id FROM user_profile WHERE user_id = " . $this->validateInteger($userId);
        $result = $this->_db->query($sql);
        if(!empty($result)){
            while ($number = $this->_db->fetch($result)) {
               return $number->id;
            } 
        }
        return 0;
    }
	
	/**
     * getJobCategory - Used to get the job category Details
     * @param: 
     * @return: $jobCat - Object - Details of User
     */
    public function getJobCategory() 
	{
		
        $jobCat = array();
        $sql = "SELECT * 
                FROM job_category";
       
        $result = $this->_db->query($sql);
        
        if ($result && $this->_db->numrows($result)) {
            while ($category = $this->_db->fetch($result)) {
                $jobCat[$category->job_cat_id] = $category->cat_name;
            }
        }
		//var_dump($jobCat);exit;
        return $jobCat;
    }
	
	/**
     * getModeOfJobs - Used to get the job category Details
     * @param: 
     * @return: $modeOfJob - Object - Details of User
     */
    public function getModeOfJobs() 
	{
		
        $modeOfJob = array();
        $sql = "SELECT * 
                FROM mode_of_job";
       
        $result = $this->_db->query($sql);
        
        if ($result && $this->_db->numrows($result)) {
            while ($category = $this->_db->fetch($result)) {
                $modeOfJob[$category->job_mode_id] = $category->mode_name;
            }
        }
		//var_dump($jobCat);exit;
        return $modeOfJob;
    }
    
}
?> 