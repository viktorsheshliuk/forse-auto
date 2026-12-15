<?php
class ModelExtensionModuleUpdateMeta extends Model {

	public function updateZero() {
		$this->db->query("UPDATE `" . DB_PREFIX . "product_description` SET `updates_meta` = '0'");
	}

    public function getProducts($category_id) {
        $query = $this->db->query("SELECT p.product_id,p.model, p.price, pd.name, pm.name as manufacturer_name FROM " . DB_PREFIX . "product p LEFT JOIN " . DB_PREFIX . "product_description pd ON (p.product_id = pd.product_id) LEFT JOIN " . DB_PREFIX . "product_to_category p2c ON (p.product_id = p2c.product_id) LEFT JOIN " . DB_PREFIX . "manufacturer pm ON (p.manufacturer_id = pm.manufacturer_id) WHERE pd.language_id = '" . (int)$this->config->get('config_language_id') . "' AND p2c.category_id = '" . (int)$category_id . "' AND pd.updates_meta = 0 ORDER BY pd.name ASC");

        return $query->rows;
    }
	public function getCategories() {
        $query = $this->db->query("SELECT category_id, name FROM " . DB_PREFIX . "category_description ORDER BY name ASC");

        return $query->rows;
    }
	public function getProductsSeo($category_id) {
        $query = $this->db->query("SELECT p.product_id, pd.name FROM " . DB_PREFIX . "product p LEFT JOIN " . DB_PREFIX . "product_description pd ON (p.product_id = pd.product_id) LEFT JOIN " . DB_PREFIX . "product_to_category p2c ON (p.product_id = p2c.product_id) WHERE p2c.category_id = '" . (int)$category_id . "'");

        return $query->rows;
    }
	public function SetUpdate_meta() {
	
        $query = $this->db->query("SELECT count(COLUMN_NAME) as tab_meta FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = '" . DB_PREFIX . "product_description' AND COLUMN_NAME='updates_meta'");
		if (!$query->row['tab_meta']) {
		$this->db->query("ALTER TABLE `" . DB_PREFIX . "product_description` ADD `updates_meta` TINYINT(1) NOT NULL AFTER `meta_keyword`");
			
			}
        
    }

    public function updateMetaProduct($data){

        $sql = "UPDATE " . DB_PREFIX .$this->db->escape($data['type'])."_description SET ";

        foreach ($data['meta'] as  $item) {
            $sql .= $item;
        }

        $sql .= " WHERE ".$this->db->escape($data['type'])."_id = '". (int)$data['product_id']."'";

        $this->db->query($sql);
    }

    public function getStructure($table) {
        $this->db->query("SET wait_timeout = 3000000");
        $query = $this->db->query("SHOW COLUMNS FROM ".DB_PREFIX.$this->db->escape($table)."");

        return $query->rows;
    }
	public function setUrl($type, $id, $seo_url) {
        $query = $this->db->query("INSERT INTO " . DB_PREFIX . "seo_url  SET store_id = '" . (int)$this->config->get('config_store_id') . "', language_id = '" . (int)$this->config->get('config_language_id') . "',query = '" . $this->db->escape($type) . "=" . (int)$id . "', keyword = '" . $this->db->escape($seo_url) . "'");
		        
    }
	public function getUrl($type, $id) {
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "seo_url  WHERE query = '" . $this->db->escape($type) . "=" . (int)$id . "' AND language_id = '" . (int)$this->config->get('config_language_id') . "' AND store_id = '" . (int)$this->config->get('config_store_id') . "'");
		if (empty($query->row['keyword']) && !empty($query->row['query'])) {
			$this->db->query("DELETE FROM " . DB_PREFIX . "seo_url  WHERE query = '" . $this->db->escape($type) . "=" . (int)$id . "' AND language_id = '" . (int)$this->config->get('config_language_id') . "' AND store_id = '" . (int)$this->config->get('config_store_id') . "'");
			return false;
		} else if (!empty($query->row['keyword']) && !empty($query->row['query'])){
			return true;
		}
		else {
			return false;
		}
        
    }
	public function getDubli() {
        $query = $this->db->query("SELECT ua1.query, ua1.keyword FROM " . DB_PREFIX . "seo_url ua1 JOIN " . DB_PREFIX . "seo_url ua2 WHERE ua1.keyword = ua2.keyword AND ua1.query <> ua2.query AND ua1.keyword != '' GROUP BY ua1.query ORDER BY ua1.keyword");

        return $query->rows;
    }
	public function setDubUrl($query, $seo_url) {
        $query = $this->db->query("UPDATE " . DB_PREFIX . "seo_url  SET keyword = '" . $this->db->escape($seo_url) . "' WHERE query = '" . $this->db->escape($query) . "'");
		        
    }
}