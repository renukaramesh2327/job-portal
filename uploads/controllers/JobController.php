<?php
/**
 * JobController: All actions related to jobs search
 * Add/Edit/Delete/Search Jobs
 *  
 */
class JobController extends Controller 
{
    public $userId;
	public $jobId;
    private $error;
    private $job;
	
    function __Construct() {
        parent::__Construct("job");
        $this->job = new Job($this->db);		
    }
	
	public function index()
	{
		$this->search();
	}

	public function search()
	{
		if (!empty($_POST)) {
			//todo:: Search in db for selected cat and name to display
			
		}
		
		$this->view->category = $this->job->getJobCategory();
		$modeOfJobs = $this->job->getModeOfJobs();
		$this->view->modeOfJobs = $modeOfJobs;
		$this->view->title = "Job Search";
		$this->view->display("job\search.tpl");
	}
	
}
