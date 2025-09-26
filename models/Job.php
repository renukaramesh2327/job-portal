<?php
class Job extends BusinessObject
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
     * getUserByName - Used to get the User data by user_name
     * @param: $userId - integer - user_id
     * @return: $userData - Object - Details of User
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
		
        return $modeOfJob;
    }
	
}
?>