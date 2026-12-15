<?php
	class ModelExtensionModuleProductMainCategory extends Model {
		
		public function update($data) {		
			$query = $this->db->query("SHOW COLUMNS FROM " . DB_PREFIX . "product_to_category LIKE  'main_category'" ); 
			
			if(!$query->num_rows) {			
				$this->db->query("ALTER TABLE "  . DB_PREFIX . "product_to_category ADD main_category tinyint(1) NOT NULL DEFAULT  '0'"); 			
			}
			
			if($data['radio_chek']== 3){
				
				$this->db->query("UPDATE " . DB_PREFIX . "product_to_category SET main_category = '0'");
			}
			
			if($data['radio_chek']== 4){
				
				$sql = "SELECT DISTINCT p2c.product_id"
				. " FROM " . DB_PREFIX . "product_to_category as p2c"
				. " WHERE p2c.product_id NOT IN (SELECT product_id FROM " . DB_PREFIX . "product_to_category WHERE main_category = '1')";
				
				//echo $sql;
				
				$query = $this->db->query($sql);
				
				if ($query->num_rows > 0) {
					foreach ($query->rows as $row) {
						$main_category_id = $this->solveMainCategory($row['product_id']);
						
						//   echo $row['product_id'] . " -- $main_category_id<br>";
						
						$sql = "UPDATE " . DB_PREFIX . "product_to_category SET main_category = '1' WHERE product_id = '" . (int)$row['product_id'] . "' AND category_id = '" . (int)$main_category_id . "'";
						
						$query = $this->db->query($sql);
					}
				}		
			}
			
		}
		
		public function getProductMainCategoryId($product_id) {
			$query = $this->db->query("SELECT category_id FROM " . DB_PREFIX . "product_to_category WHERE product_id = '" . (int)$product_id . "' AND main_category = '1' LIMIT 1");
			
			return ($query->num_rows ? (int)$query->row['category_id'] : 0);
		}
		
		function solveMainCategory($product_id) {
			
			$result_category_id = 0;
			
			$sql = "SELECT category_id FROM " . DB_PREFIX . "product_to_category WHERE product_id = '" . (int)$product_id . "'";
			
			$query = $this->db->query($sql);
			
			if (1 == $query->num_rows) {
				$result_category_id = $query->row['category_id'];
			}
			
			if ($query->num_rows > 1) {
				// Определяем главную категорию товара по уровню вложенности
				// Но!
				// Товар может принадлежать двум подкатегориями с одинаковым уровнем вложенности,
				// которые при это имеют совершенно разные родительские категории!!

				$array = [];
				
				foreach ($query->rows as $row) {
					$level = $this->getPath($row['category_id']);
					
					$array[$row['category_id']] = $level;
				}
				
				$max_level = max($array);
				
				foreach ($array as $category_id => $level) {
					if ($level < $max_level) {
						unset($array[$category_id]);
					}
				}
				
				$result_category_id = max(array_keys($array));
				
			}
			
			return $result_category_id;
		}
		
		function getPath($category_id) {
			
			$sql = "SELECT level FROM " . DB_PREFIX . "category_path  WHERE category_id = '" . (int)$category_id . "' AND path_id = '" . (int)$category_id . "'";
			
			$query = $this->db->query($sql);
			
			return $query->row['level'];
		}
		
	}
?>