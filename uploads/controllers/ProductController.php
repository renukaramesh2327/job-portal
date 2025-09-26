<?php
/**
 * ProductController: All actions related to product
 * Create/Edit/Delete/Search/Find product
 */
class ProductController extends controller {
	
	public function __construct() {
	    parent::__Construct("product");
        //Check whether user is logged in or not.(if user is not loggedin ask user to login again.)
        if (empty($_SESSION["ppo_user_id"])) {
            $this->error();
        }
	
		if ((isset($_GET['userId'])  &&  ($_GET['userId'] != $_SESSION["ppo_user_id"]))
			&& ($_SESSION['role'] != "7" && $_SESSION['role'] != "1")) {
			 $this->error(true);
		}
		
        $this->product = new Product($this->db);
        $this->user = new User($this->db);
	}
    
    public function index() {
        $this->search();
    }
	
    /**
     * search - used searching products.
     */
	public function search() 
    {
		if (!empty($_POST["order"]) && ($this->roleId != 5 && $this->roleId != 7 && $this->roleId != 1)) {
			$this->error(true);
		}
		elseif (empty($_POST["order"]) && $this->roleId != 1 && $this->roleId != 2) {
			$this->error(true);
		}
		
        $alphabets = range("A", "Z");
	    $productData = array();
	    $where = array();
              
	    if (!empty($_REQUEST['alpha']) && $_REQUEST['alpha'] != "All") {
	       $where["alphaName"] = $_REQUEST['alpha'];	   
	    }
	   
	   if (!empty($_POST)) {
            if (!empty($_POST["name"])) {
                $where["product_name"] = $_POST["name"];
            }
            if (!empty($_POST["pId"])) {
                $where["product_code"] = $_POST["pId"];   
            }
            
            if (!empty($_POST["cName"])) {
                //$cId = $this->product->getCategoryByName($_POST["cName"]);
                $where["category_id"] = $cId;   
            }
            
			if (!empty($_POST["category"])) {
                $where["category_id"] = "'" . $_POST["category"] . "'";   
            }
            
	        if (!empty($_POST["product_category"])) {
                $where["product_category"] = $_POST["product_category"];   
            }
            
            if (!empty($_POST["category"]) && $_POST['category'] == Constants::HOSTESS_DISCOUNT_CATEGORY) {
                $where["category_id"] .= ", '" . Constants::PARTY_CATEGORY . "'";
            }
            
        }
        
        $this->product->setWhereClause($where);
        //Set the 1000 as limit for admin pages (datatables.js will take care of pagination)
        if (!empty($_POST["order"])) 
            $this->product->setLimitClause(Constants::PRODUCT_OFFSET, Constants::PRODUCT_LIMIT);
        else 
            $this->product->setLimitClause(Constants::PRODUCT_OFFSET, Constants::PRODUCT_MAX_LIMIT);
        
	    
        
        $productData = $this->product->getAllProducts(false, $_POST["order"]);
		$this->view->productData = $productData;
		
        if (!empty($_REQUEST["currency"])) 
            $this->view->currency = $_REQUEST["currency"];
		
        if (!empty($_POST["order"])) {
            $this->view->userId = $_REQUEST["userId"];
			$this->db->destructor();
            $this->view->display("product/hostessGiftProduct.tpl");
            exit;
        }
        else {
            list(, $queryString) = explode("?", $_SERVER["HTTP_REFERER"]);
            $urlParts = explode("&", $queryString);
            foreach ($urlParts as $part) {
                list($queryParam, $queryValue) = explode("=", $part);
                $referer[$queryParam] = $queryValue;
            }
            
            if ($referer["a"] == "create" && isset($_SESSION['success'])) {
                $this->view->success = "Product details saved successfully";
                unset($_SESSION['success']);
            }
			
			if ($referer["a"] == "edit" && isset($_SESSION['success'])) {
                $this->view->success = "Successfully updated the product details";
                unset($_SESSION['success']);
            }
			
			$category = $this->product->getCategory();        
			$productCategory = $this->product->getAllProductCategories(); 
			
			$this->view->alphabets = $alphabets;
			$this->view->alpha = (empty($_REQUEST['alpha']) ? 'All' : $_REQUEST['alpha']);
			$this->view->productCategory = $productCategory;
            $this->view->category = $category;
        	$this->view->pageName = "product-search";
            $this->view->pageTitle = "PRODUCT SEARCH";
			$this->db->destructor();
            $this->view->display("product/products.tpl");
        }
	}

	/**
     * specialProducts - used to get all special products.
     */
    public function specialProducts() 
    {
        $where = array();
        if (!empty($_REQUEST)) {
            $where["category_id"] = "'" . $_REQUEST["category"] . "'";
        }
        $this->product->setWhereClause($where);
        $this->product->setLimitClause(Constants::PRODUCT_OFFSET, Constants::PRODUCT_MAX_LIMIT);
        
        $productData = $this->product->getAllProducts(true, true);
        
        $this->view->productData = $productData;
        if (!empty($_REQUEST["currency"])) 
            $this->view->currency = $_REQUEST["currency"];
        
        if (empty($_REQUEST["ajax"])) {
            $this->view->pageName = "special-offers";
            $this->view->pageTitle = "EXCLUSIVE OFFERS";
        }
        $this->db->destructor();
        $this->view->display("product/specialProducts.tpl");
    }
    
    
    /**
     * create - used to save product details to DB.
     */
	public function create()
    {
		if ($this->roleId != 1 && $this->roleId != 2) {
            $this->error(true);
        }
        $error = "";
        
        if (!empty($_POST)) 
        {
        	$productCode = $_POST['product_code'];
            if (!$this->product->isProductCodeExists($productCode))
            {
	        	$productId = $this->product->saveProduct($_POST);
	            if (!empty($productId)) {
	            	$_SESSION['success'] = 1;
					$this->db->destructor();
	                header("Location: /PPO/product/?a=search");
	            }
	            else 
	            {
	                $error = "PRODUCT DATA NOT SAVED!!.";
	            }
	        }
            else 
            {
                $error  = "PRODUCT CODE ALREADY EXISTS.";
            }       
        }
        $category = $this->product->getCategory();
        $productCategory = $this->product->getAllProductCategories(); 
		$productStatus = $this->product->getAllProductStatus(); 
		
        $this->view->error = $error;
      	$this->view->productCategory = $productCategory;
        $this->view->category = $category;
		$this->view->productStatus = $productStatus;
        $this->view->pageName = "product-create";
        $this->view->pageTitle = "CREATE NEW PRODUCT";
		$this->db->destructor();
        $this->view->display("product/createProduct.tpl");
    }   
    
    /**
     * edit - used to update product details.
     */
    public function edit()
    {
        if ($this->roleId != 1 && $this->roleId != 2) 
        {
            $this->error(true);
        }
        
        if (empty($_REQUEST['productCode'])) {
            header("Location: /PPO/product/?a=search");
        }
        
        $productData = array();
        
        if (!empty($_POST)) {
            $result = $this->product->updateProduct($_POST, $_GET['productCode']);
            if (!empty($result)) {
            	$_SESSION['success'] = 1;
				$this->db->destructor();
                header("Location: /PPO/product/?a=search");
            }
            else {
                $error = "Product is not saved!!.";
            }
        }
        
        $productData = $this->product->getProductById($_GET['productCode']);
        if($productData->display_start_date == '0000-00-00')
        {
            $startDate = '';	
        }
        else 
        {
        	$startDate = $productData->display_start_date;  
        }
		
        if($productData->display_end_date == '0000-00-00')
        {
            $endDate = ''; 
        }
        else 
        {
            $endDate = $productData->display_end_date;  
        }
		
        $category = $this->product->getCategory();
        $productCategory = $this->product->getAllProductCategories();
		$productStatus = $this->product->getAllProductStatus(); 
		
		$this->view->productStatus = $productStatus;
		$this->view->productCategory = $productCategory;
        $this->view->error = $error;   
        $this->view->startDate = $startDate;   
        $this->view->endDate = $endDate;        
        $this->view->category = $category;         
        $this->view->productData = $productData;
        $this->view->pageName = "product-edit";
        $this->view->pageTitle = "EDIT PRODUCT DETAILS";
		$this->db->destructor();
        $this->view->display("product/createProduct.tpl");
    } 
    
    /**
     * delete - used to set the product status to inactive.
     * 
     */
    public function delete()
    {
        if ($this->roleId != 1 && $this->roleId != 2) {
            $this->error(true);
        }
        $result = $this->product->deleteProduct($_GET['productCode']);
        if($result) 
        {
			$this->db->destructor();
            header("Location: /PPO/product/?a=search");
        }
        else {
            $error = "Product is not deleted!!.";
        }
    }
    
    /**
     * findProduct - used to find the product.
     */
	public function findProduct()
    {
		$productData = array();
	    $where = array();
        
	    //Set empty wher clause
        $this->product->setWhereClause($where);
        
        //Get all the records, data table js will take care  for pagination & sorting
	    $this->product->setLimitClause(Constants::PRODUCT_OFFSET, 5000);
        
	    $productData = $this->product->getAllProducts();
        
        //Get the user data
        $userData =  $this->user->getUserDetailsById($_SESSION["ppo_user_id"]);
        
        $this->view->productData = $productData;
        $this->view->pageName = "find-product";
        $this->view->pageTitle = "FIND PRODUCT";
		$this->db->destructor();
	    $this->view->display("product/findCode.tpl");       
	}
}
?> 	