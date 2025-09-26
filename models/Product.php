<?php
class  Product extends BusinessObject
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
    
    public function setProductId($id) {
        $this->_productId = $Id;
    }
    
    public function getProductId() {
        return $this->_productId;
    }
    
    public function setLimitClause($offset = 0, $limit = 20) {
        $this->limitClause = " LIMIT " . $offset . "," . $limit;
    }
    
    public function getLimitClause() {
        return $this->limitClause;
    }
    
    /**
     * getProductById - Used to get the product details by product code.
     * @param: $id - integer - product_code.
     * @return: $productData- Object - Details of product.
     */
    public function getProductById($id) {
		$id = $this->validateInteger($id);
        $productData = array();
        $sql = "SELECT * 
                FROM ppo_product_master 
                WHERE product_code = " . $id . " 
                LIMIT 1";
                
        $result = $this->_db->query($sql);
        
        if ($result && $this->_db->numrows($result)) {
            while ($productData = $this->_db->fetch($result)) {
               return $productData;
            }
        }
        return $productData;
    }
    
    /**
     * getProductPrice - Used to get the product price.
     * @param: $ids,$currency - integer,varchar - product_code,price_GPB.
     * @return: $productData- array - Details of product.
     */
    public function getProductPrice($ids, $currency = 'GBP') {
        $productData = array();
        $date = date("Y-m-d");
        $sql = "SELECT product_code, product_name, price_GBP, price_EUR, product_size, 
                       p.product_order_line_cat, discount_price_GBP, discount_price_EUR, pog.discount_applicable 
                FROM ppo_product_master p 
                JOIN ppo_product_order_category pog on pog.product_cat_id = p.product_order_line_cat 
                WHERE product_code in (" . $ids . ") AND (status_code = 1  or status_code = 7 or status_code = 8)
                AND (display_start_date is NULL or display_start_date <='" . $date ."' or display_start_date = '0000-00-00') 
                AND (display_end_date is NULL or display_end_date >='" . $date ."' or display_end_date = '0000-00-00') " 
                . $this->whereClause;
        
        $result = $this->_db->query($sql);
        if ($result && $this->_db->numrows($result)) {
            while ($product = $this->_db->fetch($result)) {
                $productData[$product->product_code]["name"] = $product->product_name;
                $productData[$product->product_code]["size"] = $product->product_size;
                if ($currency == "GBP") {
                    $productData[$product->product_code]["price"] = $product->price_GBP;
					$productData[$product->product_code]["dPrice"] = $product->discount_price_GBP;
                } else  {
                    $productData[$product->product_code]["price"] = $product->price_EUR;
					$productData[$product->product_code]["dPrice"] = $product->discount_price_EUR;
				}
                $productData[$product->product_code]["category"] = $product->product_order_line_cat;
				$productData[$product->product_code]["discount_applicable"] = $product->discount_applicable;
            }
        }
        return $productData;
    }
    
    /**
     * getAllProducts - used to get all the products from the product_master table
     * @param: $speicals - boolean determines whether to select dictinct product name or not
     * @return: $productData - array of product detail objects
     */
    public function getAllProducts($specials = false, $active= true) {
        $productData = array();      
        $date = date("Y-m-d");
		$status = "(status_code = 1  or status_code = 7 or status_code = 8) ";
		if (!$active) 
			$status = "status_code != 6 ";
			
        $sql = "SELECT product_name, product_code, product_size, product_cat_desc, product_colour, 
					   p.product_category, p.product_order_line_cat, price_GBP, 
					   price_EUR, items_per_order, product_img_code, discount_price_GBP,
                       discount_price_EUR, pog.discount_applicable 
                FROM ppo_product_master p 
				JOIN ppo_product_order_category pog on pog.product_cat_id = p.product_order_line_cat 
                WHERE " . $status . " 
                AND (display_start_date is NULL or display_start_date <='" . $date ."' or display_start_date = '0000-00-00') 
                AND (display_end_date is NULL or display_end_date >='" . $date ."' or display_end_date = '0000-00-00') "
                . $this->whereClause . (($specials == 1) ? " Group By product_name " : "") . $this->limitClause;  
        
        $result = $this->_db->query($sql);
        if (!empty($result)){
            while ($product = $this->_db->fetch($result)) {
               $productData[] = $product;
            }
        }
        
        return $productData;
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
                        $whereClause[] = " AND product_name LIKE '" . $value . "%'";
                        break;
    	   	   	    case "product_name":
                        $whereClause[] = " AND " . $key . " LIKE '%" . $value . "%'";
                        break;
                    case "category_id":
                        $whereClause[] = " AND p.product_order_line_cat" . " in(" . $value . ")";
                        break;
                    case "product_category":
                        $whereClause[] = " AND p.product_category" . " =('" . $value . "')";
                        break;    
    	   	   	    default:
                        $whereClause[] = " AND " . $key . " = " . $value;
                        break;
    	   	    }
            }
            
            $this->whereClause = implode( " ", $whereClause);
        } 	  
    }
    
    /**
     * getCategory - used to get product category details.
     * @return: $categoryData - array - product_cat_id as key,product_cat_desc as value.
     */
    public function getCategory() {
        $categoryData = array();
        
        $sql = "SELECT product_cat_id, product_cat_desc
                FROM ppo_product_order_category" ; 
       
        $result = $this->_db->query($sql);
        
        if (!empty($result)){
            while ($category = $this->_db->fetch($result)) {
              $categoryData[$category->product_cat_id] = $category->product_cat_desc;
            }
        }        
        return $categoryData;
    }
    
    /**
     * getCategoryByName - used to get product category by name.
     * @param: $cName - varchar - product_cat_desc.
     * @return: $category->product_cat_id 
     */
    public function getCategoryByName($cName) {
        $categoryData = array();
        $name = $this->_db->escape_string($cName);
        
        $sql = "SELECT product_cat_id 
                FROM ppo_category 
                WHERE product_cat_desc= '" . $name . "'" ; 
       
        $result = $this->_db->query($sql);
        
        if (!empty($result)){
            while ($category = $this->_db->fetch($result)) {
              return $category->product_cat_id;
            }
        }        
        return false;
    }
    
    /**
     * isProductExists - used to get product codes.
     * @param: $pcode,$validation - int,char - product_code,boolean.
     * @return: $productCodes - array - productCodes.
     */
    public function isProductExists($pcode, $validation = false) {
        $productCodes = array();
        $date = date("Y-m-d");
        
        $sql = "SELECT product_code, items_per_order
                FROM ppo_product_master p
                WHERE (status_code = 1  or status_code = 7 or status_code = 8) AND product_code IN (" . $pcode . ") 
                AND (display_start_date is NULL or display_start_date <='" . $date ."' or display_start_date = '0000-00-00') 
                AND (display_end_date is NULL or display_end_date >='" . $date ."' or display_end_date = '0000-00-00') "
                . $this->whereClause;
               
        $result = $this->_db->query($sql);
        
        if (!empty($result)){
            while ($product = $this->_db->fetch($result)) {
                if ($validation) 
                    $productCodes[$product->product_code] = $product->items_per_order;
                else 
                    $productCodes[] = $product->product_code;
            }
            return $productCodes;
        }       
        
        return $productCodes;
    }
    /**
     * saveProduct - Used to save the product data 
     * @param: $product - Object 
     * @return: boolean
     */    
    public function saveProduct($product)
    {   
        
        $id = $this->validateInteger($product['product_code']) ;
        $name = $this->_db->escape_string($product['product_name']);
        $productOrderLineCategory = $this->_db->escape_string($product['product_order_line_cat']);
        $size = $this->_db->escape_string($product['product_size']);
        $color = $this->_db->escape_string($product['product_colour']);
        $priceGBP = (float) $product['price_GBP'];
        $priceEuro = (float) $product['price_EUR'];
        if($product['product_category'] == 'Other')
        {
        	$product['product_category'] = $product['other'];
        }
        
        $productCategory = $this->_db->escape_string($product['product_category']);
        $orgSequenceNumber = $this->validateInteger($product['organiser_seq_num']);
        $startDate = $this->_db->escape_string($product['display_start_date']);
        $endDate = $this->_db->escape_string($product['display_end_date']);
        $specialPriceGBP = (float) $product['special_price_GBP'];
		$specialPriceEUR = (float) $product['special_price_EUR'];
        $itemsPerOrder = $this->validateInteger($product['items_per_order']);
        $productImageCode = $this->_db->escape_string($product['product_img_code']);
        $startDate = (empty($startDate)) ? '0000-00-00' : $startDate;
        $endDate = (empty($endDate)) ? '0000-00-00' : $endDate;
        $statusCode = $this->validateInteger($product['product_status']);
		$itemsPerOrder = ($itemsPerOrder == 0) ? 99 : $itemsPerOrder;

        $sql = "CALL insertProduct('" . $id . "',
                                    '" . $name . "','" . $productOrderLineCategory . "',
                                    '" . $productOrderLineCategory . "','" . $size. "',
                                    '" . $color . "',
                                    '" . $priceGBP . "','" . $priceEuro . "', '" . $statusCode . "', 
									'" . $productCategory . "','" . $orgSequenceNumber. "',
                                    '" . $startDate . "','" . $endDate . "','" . $itemsPerOrder. "',
									'" . $productImageCode . "','" . $specialPriceGBP. "', 
									'" . $specialPriceEUR . "', 
									'0000-00-00 00:00:00', '" . date("Y-m-d H:i:s") . "', 
                                    '" . $_SESSION["ppo_user_id"] . "')";
        
        $result = $this->_db->query($sql);   
        if (!empty($result)) {
            return true;
        }
        return false;
    }
    
    /**
     * updateProduct - Used to update the product data by product code.
     * @param: $product,$id - Object,int
     * @return: boolean
     */  
    public function updateProduct($product, $id)
    {
        $id = $this->validateInteger($product['product_code']) ;
        $name = $this->_db->escape_string($product['product_name']);
        $productOrderLineCategory = $this->_db->escape_string($product['product_order_line_cat']);
        $size = $this->_db->escape_string($product['product_size']);
        $color = $this->_db->escape_string($product['product_colour']);
        $priceGBP = (float) $product['price_GBP'];
        $priceEuro = (float) $product['price_EUR'];
        if($product['product_category'] == 'Other')
        {
            $product['product_category'] = $product['other'];
        }
        $productCategory = $this->_db->escape_string($product['product_category']);
        $orgSequenceNumber = $this->validateInteger($product['organiser_seq_num']);
        $startDate = $this->_db->escape_string($product['display_start_date']);
        $endDate = $this->_db->escape_string($product['display_end_date']);
        $specialPriceGBP = (float) $product['special_price_GBP'];
		$specialPriceEUR = (float) $product['special_price_EUR'];
        $itemsPerOrder = $this->validateInteger($product['items_per_order']);
        $productImageCode = $this->_db->escape_string($product['product_img_code']);
        $startDate = (empty($startDate)) ? '0000-00-00' : $startDate;
        $endDate = (empty($endDate)) ? '0000-00-00' : $endDate;
        $statusCode = $this->validateInteger($product['product_status']);
		$itemsPerOrder = ($itemsPerOrder == 0) ? 99 : $itemsPerOrder;

        $sql = "CALL updateProduct('" . $id . "',
                        '" . $name . "','" . $productOrderLineCategory . "',
                        '" . $size. "',
                        '" . $color . "',
                        '" . $priceGBP . "','" . $priceEuro . "', '" . $statusCode . "', 
						'" . $productCategory . "','" . $orgSequenceNumber. "',
                        '" . $startDate . "','" . $endDate . "','" . $specialPriceGBP. "', 
						'" . $specialPriceEUR . "','" . $itemsPerOrder. "',
                        '" . $productImageCode . "', '0000-00-00 00:00:00', '" . 
						date("Y-m-d H:i:s") . "', '" . $_SESSION["ppo_user_id"] . "')";
        $result = $this->_db->query($sql);  
        if(!empty($result)){
            return true;
        }
        return false;
    }
    
    /**
     * deleteProduct - Used to delete product data by using product code.
     * @param: $id -int - product code
     * @return: boolean
     */ 
    public function deleteProduct($id)
    {
        $id = $this->validateInteger($id);
		$sql =" UPDATE ppo_product_master SET  
                status_code = '6'
                WHERE product_code = " . $id;
        // print $sql;     
        $result = $this->_db->query($sql);
        if(!empty($result)){
            return true;
        }
        return false;
    }
    
    /**
     * getDiscountPrice - Used to get discount details.
     * @param: $cat - varchar - product_cat_id
     * @return: $data->discount_applicable
     */ 
    public function getDiscountPrice($cat) 
    {
        $cat = $this->_db->escape_string($cat);
		$sql ="SELECT discount_applicable
               FROM ppo_product_order_category 
               WHERE product_cat_id = '" . $cat . "'";
                
        // print $sql;     
        $result = $this->_db->query($sql);
        if(!empty($result) && $this->_db->numrows($result)){
            while($data = $this->_db->fetch($result)) {
                return $data->discount_applicable;
            }
        }
        return false;
    }
    
    /**
     * getAllProductCategories - Used to get unique product category.
     * @return: $category - array - category as key and value.
     */ 
    public function getAllProductCategories() {
        $category = array();
        $sql = "SELECT DISTINCT(product_category) AS category 
                FROM ppo_product_master 
                WHERE product_category IS NOT NULL AND product_category != '' ";
        $result = $this->_db->query($sql);
        
        if (!empty($result)) {                
            while($categoryData = $this->_db->fetch($result)) {
                $category[$categoryData->category] = $categoryData->category;
            }
        }
        return $category;
    }
    
    /**
     * isProductCodeExists - Used to get product codes.
     * @param: $pcode - int - product_code
     * @return: number of rows of result.
     */ 
    public function isProductCodeExists($pcode)
    {
        $sql = "SELECT product_code 
                FROM ppo_product_master
                WHERE product_code = " . $pcode;
                
        $result = $this->_db->query($sql);
        
        if(!empty($result)){
            return $this->_db->numrows($result);
        }
        return 0;
    }
	
	/**
     * getAllProductStatus - Used to get all product status.
     * @return: $productStatus - array - prod_status_code as key and prod_status as value.
     */ 
	public function getAllProductStatus() {
		$productStatus = array();
        $sql = "SELECT prod_status_code, prod_status 
                FROM ppo_product_status";
        $result = $this->_db->query($sql);
        
        if (!empty($result)) {                
            while($statusData = $this->_db->fetch($result)) {
                $productStatus[$statusData->prod_status_code] = $statusData->prod_status;
            }
        }
        return $productStatus;
	}
}
?>
