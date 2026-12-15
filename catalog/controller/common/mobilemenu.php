<?php
class ControllerCommonMobilemenu extends Controller {
	public function index() {
		$this->load->language('common/mobilemenu');

		// Menu
		$this->load->model('catalog/category');

		$this->load->model('catalog/product');

		$data['categories'] = array();
		$language_id = $this->config->get('config_language_id'); 
$data['poster_status_verhmenu1'] = $this->config->get('module_poster_status_verhmenu1');
$data['poster_status_verhmenu2'] = $this->config->get('module_poster_status_verhmenu2');
$data['poster_status_verhmenu3'] = $this->config->get('module_poster_status_verhmenu3');
$data['poster_status_verhmenu4'] = $this->config->get('module_poster_status_verhmenu4');
$data['poster_status_verhmenu5'] = $this->config->get('module_poster_status_verhmenu5');
$data['poster_status_verhmenu6'] = $this->config->get('module_poster_status_verhmenu6');
$data['text_verhmenu1'] = $this->config->get('module_poster_verhmenu1')[$language_id];
$data['text_verhmenu2'] = $this->config->get('module_poster_verhmenu2')[$language_id];
$data['text_verhmenu3'] = $this->config->get('module_poster_verhmenu3')[$language_id];
$data['text_verhmenu4'] = $this->config->get('module_poster_verhmenu4')[$language_id];
$data['text_verhmenu5'] = $this->config->get('module_poster_verhmenu5')[$language_id];
$data['text_verhmenu6'] = $this->config->get('module_poster_verhmenu6')[$language_id];
$data['text_verhmenussil1'] = $this->config->get('module_poster_verhmenussil1')[$language_id];
$data['text_verhmenussil2'] = $this->config->get('module_poster_verhmenussil2')[$language_id];
$data['text_verhmenussil3'] = $this->config->get('module_poster_verhmenussil3')[$language_id];
$data['text_verhmenussil4'] = $this->config->get('module_poster_verhmenussil4')[$language_id];
$data['text_verhmenussil5'] = $this->config->get('module_poster_verhmenussil5')[$language_id];
$data['text_verhmenussil6'] = $this->config->get('module_poster_verhmenussil6')[$language_id];

		$data['wishlist'] = $this->url->link('account/wishlist', '', true);
		$data['compare'] = $this->url->link('product/compare'); 
		$data['account'] = $this->url->link('account/account', '', true);
		$data['order'] = $this->url->link('account/order', '', true);
		
		$categories = $this->model_catalog_category->getCategories(0);

		foreach ($categories as $category) {
			if ($category['top']) {
				// Level 2
				$children_data = array();

				$children = $this->model_catalog_category->getCategories($category['category_id']);

				foreach ($children as $child) {
					$filter_data = array(
						'filter_category_id'  => $child['category_id'],
						'filter_sub_category' => true
					);
$children_3_data = array();
			$children_3 = $this->model_catalog_category->getCategories($child['category_id']);
			foreach ($children_3 as $child_3) {
			$filter_3_data = array(
			'filter_category_id'  => $child_3['category_id'],
			'filter_sub_category' => true
			);
			$children_3_data[] = array(
			'name'  => $child_3['name'] . ($this->config->get('config_product_count') ? ' (' . $this->model_catalog_product->getTotalProducts($filter_3_data) . ')' : ''),
			'href'  => $this->url->link('product/category', 'path=' . $category['category_id'] . '_' . $child['category_id'] . '_' . $child_3['category_id'])
			);
}
					$children_data[] = array(
						'name'  => $child['name'] . ($this->config->get('config_product_count') ? ' (' . $this->model_catalog_product->getTotalProducts($filter_data) . ')' : ''),
						            'href'  => $this->url->link('product/category', 'path=' . $category['category_id'] . '_' . $child['category_id']),
			'children' => $children_3_data
					);
				}

				// Level 1
				$data['categories'][] = array(
					'name'     => $category['name'],
					'children' => $children_data,
					'column'   => $category['column'] ? $category['column'] : 1,
					'href'     => $this->url->link('product/category', 'path=' . $category['category_id'])
				);
			}
		}

		return $this->load->view('common/mobilemenu', $data);
	}
}
