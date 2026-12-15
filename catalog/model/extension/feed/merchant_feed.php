<?php
class ModelExtensionFeedMerchantFeed extends Model {
    public function getProducts($data = array()) {
		$product_array = array();
		
		$part = '';
		
		if($data['gtin']) {
			$part .= 'p.' . $this->db->escape($data['gtin']) . ',';
		}
		
		if($data['mpn']) {
			$part .= 'p.' . $this->db->escape($data['mpn']) . ',';
		}
		
		$sql = "SELECT DISTINCT p.product_id, pd.name, p.price, p.model, p.quantity, p.stock_status_id, (SELECT ptc2.category_id FROM " . DB_PREFIX . "product_to_category ptc2 WHERE ptc2.product_id = p.product_id ORDER BY ptc2.category_id DESC LIMIT 1) AS category_id, " . $part . " (SELECT price FROM " . DB_PREFIX . "product_special ps WHERE ps.product_id = p.product_id AND ps.customer_group_id = '" . (int)$this->config->get('config_customer_group_id') . "' AND ((ps.date_start = '0000-00-00' OR ps.date_start < NOW()) AND (ps.date_end = '0000-00-00' OR ps.date_end > NOW())) ORDER BY ps.priority ASC, ps.price ASC LIMIT 1) AS special, (SELECT date_start FROM " . DB_PREFIX . "product_special ps WHERE ps.product_id = p.product_id AND ps.customer_group_id = '" . (int)$this->config->get('config_customer_group_id') . "' AND ((ps.date_start = '0000-00-00' OR ps.date_start < NOW()) AND (ps.date_end = '0000-00-00' OR ps.date_end > NOW())) ORDER BY ps.priority ASC, ps.price ASC LIMIT 1) AS date_start, (SELECT date_end FROM " . DB_PREFIX . "product_special ps WHERE ps.product_id = p.product_id AND ps.customer_group_id = '" . (int)$this->config->get('config_customer_group_id') . "' AND ((ps.date_start = '0000-00-00' OR ps.date_start < NOW()) AND (ps.date_end = '0000-00-00' OR ps.date_end > NOW())) ORDER BY ps.priority ASC, ps.price ASC LIMIT 1) AS  date_end, p.image, pd.description, pd.meta_description, m.name AS manufacturer";
		
		if(!empty($data['size_attr'])) {
			$sql .= ", (SELECT GROUP_CONCAT(DISTINCT text ORDER BY text SEPARATOR '/') FROM " . DB_PREFIX . "product_attribute WHERE attribute_id = '" . (int)$data['size_attr'] . "' AND product_id = p.product_id) AS size";
		} elseif (!empty($data['size_option'])) {
			$sql .= ", (SELECT GROUP_CONCAT(DISTINCT ovd.name ORDER BY ovd.name SEPARATOR '/') FROM " . DB_PREFIX . "product_option_value pov LEFT JOIN " . DB_PREFIX . "option_value_description ovd ON(pov.option_id = ovd.option_id) WHERE pov.product_id = p.product_id AND pov.option_id = '" . (int)$data['size_option'] . "') AS size";
		}
		
		$sql .= " FROM " . DB_PREFIX . "product p LEFT JOIN " . DB_PREFIX . "product_description pd ON(p.product_id = pd.product_id) LEFT JOIN " . DB_PREFIX . "product_to_store pts ON(p.product_id = pts.product_id) LEFT JOIN " . DB_PREFIX . "product_special ps ON(p.product_id = ps.product_id) LEFT JOIN " . DB_PREFIX . "manufacturer m ON(p.manufacturer_id = m.manufacturer_id) LEFT JOIN " . DB_PREFIX . "product_to_category ptc ON(p.product_id = ptc.product_id)";
		
		$sql .= " WHERE pd.language_id = '" . (int)$data['language_id'] . "' AND pts.store_id = '" . (int)$data['store_id'] . "'";
		
		if(!empty($data['status'])) {
			$sql .= " AND p.status > 0";
		}	
		
		if(empty($data['quantity'])) {
			$sql .= " AND p.quantity > 0";
		}	
		
		if(!empty($data['category'])) {
			$category_array = implode(",", $data['category']);
			
			$sql .= " AND ptc.category_id IN(" . $this->db->escape($category_array) . ")";
		}	
		
		if(!empty($data['manufacturer'])) {
			$manufacturer_array = implode(",", $data['manufacturer']);
			
			$sql .= " AND p.manufacturer_id IN(" . $this->db->escape($manufacturer_array) . ")";
		}	
		
		if(!empty($data['black_list'])) {
			$black_list = implode(",", $data['black_list']);
			
			$sql .= " AND p.product_id NOT IN(" . $this->db->escape($black_list) . ")";
		}
		
		$query = $this->db->query($sql);
	
		foreach ($query->rows as $product) {
			if(!empty($product['size'])) {
				
				$i = 1;
				
				$sizes = explode('/', $product['size']);
				
				$product_id = $this->config->get('feed_merchant_feed_product_id') ? $product['product_id'] : $product['model'];
	
				foreach($sizes as $size) {
					$product_array[] = array(
						'item_group_id' 	=> $product_id . '-' . $i,
						'product_id' 		=> $product['product_id'],
						'category' 			=> $this->getPathCategory($product['category_id'], $data['language_id']),
						'name' 				=> $this->fixRepleace($product['name']),
						'price' 			=> $product['price'],
						'model' 			=> $product['model'],
						'quantity' 			=> $product['quantity'],
						'special' 			=> $product['special'],
						'date_start' 		=> $product['date_start'],
						'date_end' 			=> $product['date_end'],
						'image' 			=> $product['image'],
						'images' 			=> $this->getAddImage($product['product_id']),
						'description' 		=> $product['description'],
						'stock_status_id' 	=> $product['stock_status_id'],
						'meta_description' 	=> $this->fixRepleace($product['meta_description']),
						'manufacturer' 		=> $this->fixRepleace($product['manufacturer']),
						'gtin' 				=> $data['gtin'] ? $product[$data['gtin']] : '',
						'mpn' 				=> $data['mpn'] ? $product[$data['mpn']] : '',
						'size' 				=> $size
					);
					
					$i++;
				}
			} else {
				$product_array[] = array(
					'product_id' 		=> $product['product_id'],
					'category' 			=> $this->getPathCategory($product['category_id'], $data['language_id']),
					'name'				=> $this->fixRepleace($product['name']),
					'price' 			=> $product['price'],
					'model' 			=> $product['model'],
					'quantity' 			=> $product['quantity'],
					'special' 			=> $product['special'],
					'date_start' 		=> $product['date_start'],
					'date_end' 			=> $product['date_end'],
					'image' 			=> $product['image'],
					'stock_status_id' 	=> $product['stock_status_id'],
					'images' 			=> $this->getAddImage($product['product_id']),
					'description' 		=> $product['description'],
					'meta_description' 	=> $this->fixRepleace($product['meta_description']),
					'manufacturer' 		=> $this->fixRepleace($product['manufacturer']),
					'gtin' 				=> $data['gtin'] ? $product[$data['gtin']] : '',
					'mpn' 				=> $data['mpn'] ? $product[$data['mpn']] : '',
					'size' 				=> ''
				);
			}
		}
			
		return $product_array;
    }
	
	private function getPathCategory($category_id, $language_id) {
		$query = $this->db->query("SELECT GROUP_CONCAT(cd1.name ORDER BY level SEPARATOR ' > ') AS category FROM " . DB_PREFIX . "category_path cp LEFT JOIN " . DB_PREFIX . "category_description cd1 ON (cp.path_id = cd1.category_id) WHERE cp.category_id = '" . (int)$category_id . "' AND cd1.language_id = '" . (int)$language_id . "' GROUP BY cp.category_id");
		
		if(isset($query->row['category'])) {
			return $query->row['category'];
		} else {
			return '';
		}
	}
	
	private function getAddImage($product_id) {
		$query = $this->db->query("SELECT image FROM " . DB_PREFIX . "product_image WHERE product_id = '" . (int)$product_id . "' LIMIT 10");
		
		return $query->rows;
	}
	
	private function fixRepleace($string) {
        $string = str_replace("&amp;lt;", "&lt;", $string);
        $string = str_replace("&amp;gt;", "&gt;", $string);
        $string = str_replace("&amp;quot;", "&quot;", $string);
        $string = str_replace("&amp;amp;", "&amp;", $string);
        $string = str_replace("&", "&amp;", $string);
        
		return $string;
    }
}