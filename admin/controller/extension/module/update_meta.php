<?php

class ControllerExtensionModuleUpdateMeta extends Controller {
	private $error = array();
	private $fields = array();
	private $count_product = array();
	private $count_seourl = array();
	public $result;

	public function index() {
		$this->load->language('extension/module/update_meta');
        $this->load->model('setting/setting');
        $this->load->model('catalog/category');
		$this->load->model('extension/module/update_meta');
		$this->model_extension_module_update_meta->SetUpdate_meta();
		$this->document->setTitle($this->language->get('heading_title'));

		$this->load->model('setting/setting');

		if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
			
			if (!$this->config->get('module_update_meta_status')) {
				$this->request->post['module_update_meta_status'] = true;
			}
			$this->model_setting_setting->editSetting('module_update_meta', $this->request->post);

			$this->session->data['success'] = $this->language->get('text_success');

			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
		}

		

        $data['run'] = htmlspecialchars_decode($this->url->link('extension/module/update_meta/run', 'user_token=' . $this->session->data['user_token'], true));
		$data['seo_url'] = htmlspecialchars_decode($this->url->link('extension/module/update_meta/seo_url', 'user_token=' . $this->session->data['user_token'], true));
		$data['seo_url_dubli'] = htmlspecialchars_decode($this->url->link('extension/module/update_meta/seo_url_dubli', 'user_token=' . $this->session->data['user_token'], true));
        $data['reset'] = htmlspecialchars_decode($this->url->link('extension/module/update_meta/reset', 'user_token=' . $this->session->data['user_token'], true));

		if (isset($this->error['warning'])) {
			$data['error_warning'] = $this->error['warning'];
		} else {
			$data['error_warning'] = '';
		}

		$data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/module/update_meta', 'user_token=' . $this->session->data['user_token'], true)
		);


		$data['action'] = $this->url->link('extension/module/update_meta', 'user_token=' . $this->session->data['user_token'], true);

		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

		if (isset($this->request->post['module_update_meta']['meta-meta_h1-product'])) {
			$data['meta_h1_product'] = $this->request->post['module_update_meta']['meta-meta_h1-product'];
		} else {
			$data['meta_h1_product'] = $this->config->get('module_update_meta')['meta-meta_h1-product'];
		}

        if (isset($this->request->post['module_update_meta']['meta-meta_title-product'])) {
            $data['meta_title_product'] = $this->request->post['module_update_meta']['meta-meta_title-product'];
        } else {
            $data['meta_title_product'] = $this->config->get('module_update_meta')['meta-meta_title-product'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_keyword-product'])) {
            $data['meta_keyword_product'] = $this->request->post['module_update_meta']['meta-meta_keyword-product'];
        } else {
            $data['meta_keyword_product'] = $this->config->get('module_update_meta')['meta-meta_keyword-product'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_description-product'])) {
            $data['meta_description_product'] = $this->request->post['module_update_meta']['meta-meta_description-product'];
        } else {
            $data['meta_description_product'] = $this->config->get('module_update_meta')['meta-meta_description-product'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_h1-category'])) {
            $data['meta_h1_category'] = $this->request->post['module_update_meta']['meta-meta_h1-category'];
        } else {
            $data['meta_h1_category'] = $this->config->get('module_update_meta')['meta-meta_h1-category'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_title-category'])) {
            $data['meta_title_category'] = $this->request->post['module_update_meta']['meta-meta_title-category'];
        } else {
            $data['meta_title_category'] = $this->config->get('module_update_meta')['meta-meta_title-category'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_keyword-category'])) {
            $data['meta_keyword_category'] = $this->request->post['module_update_meta']['meta-meta_keyword-category'];
        } else {
            $data['meta_keyword_category'] = $this->config->get('module_update_meta')['meta-meta_keyword-category'];
        }

        if (isset($this->request->post['module_update_meta']['meta-meta_description-category'])) {
            $data['meta_description_category'] = $this->request->post['module_update_meta']['meta-meta_description-category'];
        } else {
            $data['meta_description_category'] = $this->config->get('module_update_meta')['meta-meta_description-category'];
        }
		if (isset($this->request->post['module_update_meta_chpucat'])) {
            $data['update_meta_chpucat'] = $this->request->post['module_update_meta_chpucat'];
        } else {
            $data['update_meta_chpucat'] = $this->config->get('module_update_meta_chpucat');
        }
		
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/update_meta', $data));
	}
	public function seo_url(){
		$this->load->language('extension/module/update_meta');
        $this->load->model('extension/module/update_meta');
		$this->load->model('catalog/category');
		
		$categories = $this->model_catalog_category->getCategories(0);
		
        foreach ($categories as $category){
			
			if (!$this->model_extension_module_update_meta->getUrl('category_id', $category['category_id'])) {
				
				if ($this->request->post['chpucat']) {
					$this->model_extension_module_update_meta->setUrl('category_id', $category['category_id'], preg_replace("/nbsp-nbsp-/", '', $this->trans(htmlspecialchars_decode($category['name']))));
				} else {
					$cat_name = explode('nbsp-nbsp-',$this->trans(htmlspecialchars_decode($category['name'])));
					$this->model_extension_module_update_meta->setUrl('category_id', $category['category_id'], array_pop($cat_name));
				}
				$this->count_seourl[] = $category['category_id'];
				
			}
			$products = $this->model_extension_module_update_meta->getProductsSeo($category['category_id']);
			foreach ($products as $product) {
				if (!$this->model_extension_module_update_meta->getUrl('product_id', $product['product_id'])) {
				$this->model_extension_module_update_meta->setUrl('product_id', $product['product_id'], $this->trans($product['name']));
				$this->count_seourl[] = $product['product_id'];
				
			}
				
			}
		}

            			
		
		$json['success'] = sprintf($this->language->get('text_chpu'),count($this->count_seourl));

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
	}
	public function seo_url_dubli(){
		$arr = array();
		$dubli = array();
		$this->load->language('extension/module/update_meta');
        $this->load->model('extension/module/update_meta');
		$dubli = $this->model_extension_module_update_meta->getDubli();
		
		 foreach ($dubli as $d){
			$arr[$d['keyword']][] = $d;
		 }
		 foreach ($arr as $dub){
			 foreach (array_splice($dub,1) as $key => $dubl){
				 //echo '<pre>'; print_r($dubl); echo '</pre>';
				$this->model_extension_module_update_meta->setDubUrl($dubl['query'], $dubl['keyword'].'-'.($key+1));
			 }
			
		 }
		
		
		$json['success'] = sprintf($this->language->get('text_dubli_upd'),count($dubli));

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
	}
	public function run(){
        $this->load->language('extension/module/update_meta');
        $this->load->model('extension/module/update_meta');
        $this->load->model('catalog/category');

        $data = $this->newFormatData($this->request->post['module_update_meta']);

        foreach ($data as $type => $item) {
            unset($item);
            $array_field[$type] = $this->model_extension_module_update_meta->getStructure($type.'_description');

            foreach ($array_field[$type] as $key => $value) {
                $this->fields[$type][$value['Field']] = '';
            }
        }

        $categories = $this->model_extension_module_update_meta->getCategories(0);

        foreach ($categories as $item){

            $array = [
                'name' => $item['name'],
                'meta' => $data['category']
            ];

            $meta = $this->meta($array);

            foreach ($meta['meta'] as $meta_name => $meta_value) {
                if (array_key_exists($meta_name, $this->fields['category'])) {
                    $meta_array[] = $meta_name .'="'.trim($meta_value).'",';
                }
            }

            $last_key = key(array_slice( $meta_array, -1, 1, TRUE ));
            $meta_array[$last_key] = rtrim($meta_array[$last_key], ',');

            $result = [
                'meta' => $meta_array,
                'type' => 'category',
                'product_id' => $item['category_id'],
            ];

            $this->model_extension_module_update_meta->updateMetaProduct($result);
            unset($result); unset($meta_array); unset($meta);
				
				$this->result = $this->update_Meta($item['category_id'], $data);
        }

        
        $json['success'] = sprintf($this->language->get('text_count'),$this->result);

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    function update_Meta($category_id, $data)
    {
            $products = $this->model_extension_module_update_meta->getProducts($category_id);
			if (!empty($products)) {
				
			foreach ($products as $count => $product) {
			
                $array = [
                    'name' => $product['name'],
                    'model' => $product['model'],
                    'price' => $product['price'],
                    'manufacturer' => $product['manufacturer_name'],
                    'meta' => $data['product']
                ];

                $meta = $this->meta($array);
				
                foreach ($meta['meta'] as $meta_name => $meta_value) {
                    if (array_key_exists($meta_name, $this->fields['product'])) {
                        $meta_array[] = $meta_name .' = "'.trim($meta_value).'",';
                    }
                }

                $meta_array[] = 'updates_meta = "1"';

                $last_key = key(array_slice( $meta_array, -1, 1, TRUE ));
                $meta_array[$last_key] = rtrim($meta_array[$last_key], ',');

                $result = [
                    'meta' => $meta_array,
                    'type' => 'product',
                    'product_id' => $product['product_id']
                ];

                $this->model_extension_module_update_meta->updateMetaProduct($result);
                unset($meta_array); unset($result); unset($array);

         
            
			$this->count_product[] = $count;
			}
			}
       
        return count($this->count_product);
    }

    public function meta($data) {
        
        $replace = array('{n}', '{p}', '{m}', '{md}');

        $sub = [
            0 => isset($data['name']) ? $data['name'] : '',
            1 => isset($data['price']) ? $data['price'] : '',
            2 => isset($data['manufacturer']) ? $data['manufacturer'] : '',
            3 => isset($data['model']) ? $data['model'] : '',
        ];

        foreach ($data['meta'] as $key => $value) {
            $meta_result[$key] = str_replace($replace, $sub, $value);
        }

        return $meta_result;
    }

	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/update_meta')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}

    public function newFormatData($data){
        if ($data) {
            foreach ($data as $name => $value) {
                $element = explode('-', $name);
                switch ($name) {
                    case $element[0] . '-' . $element[1] . '-' . $element[2]:
                        $result[$element[2]][$element[0]][$element[1]] = htmlspecialchars(trim($value));
                        break;
                }
            }

            return $result;
        }
    }

    public function reset(){
        $this->load->language('extension/module/update_meta');
        $this->load->model('extension/module/update_meta');
        $this->model_extension_module_update_meta->updateZero();

	    $json['success'] = $this->language->get('success_reset');

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
	public function trans($title) {
		
        $alf = array(
            'а' => 'a', 'б' => 'b', 'в' => 'v',
            'г' => 'g', 'д' => 'd', 'е' => 'e',
            'ё' => 'e', 'ж' => 'zh', 'з' => 'z',
            'и' => 'i', 'й' => 'y', 'к' => 'k',
            'л' => 'l', 'м' => 'm', 'н' => 'n',
            'о' => 'o', 'п' => 'p', 'р' => 'r',
            'с' => 's', 'т' => 't', 'у' => 'u',
            'ф' => 'f', 'х' => 'h', 'ц' => 'c',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
            'ь' => '', 'ы' => 'y', 'ъ' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V',
            'Г' => 'G', 'Д' => 'D', 'Е' => 'E',
            'Ё' => 'E', 'Ж' => 'Zh', 'З' => 'Z',
            'И' => 'I', 'Й' => 'Y', 'К' => 'K',
            'Л' => 'L', 'М' => 'M', 'Н' => 'N',
            'О' => 'O', 'П' => 'P', 'Р' => 'R',
            'С' => 'S', 'Т' => 'T', 'У' => 'U',
            'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sch',
            'Ь' => '', 'Ы' => 'Y', 'Ъ' => '',
            'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
        );

        $title = strtr($title, $alf);
        $title = mb_strtolower($title);
        $title = mb_ereg_replace('[^-0-9a-z]', '-', $title);
        $title = mb_ereg_replace('[-]+', '-', $title);
        $title = trim($title, '-');
        return $title;
    }
}