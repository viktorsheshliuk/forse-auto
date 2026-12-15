<?php
class ControllerExtensionModuleProductMainCategory extends Controller {
    private $error = array();

    public function index() {
        $this->language->load('extension/module/productmaincategory');
		$this->load->model('extension/module/productmaincategory');

        $this->document->setTitle($this->language->get('heading_title'));

			if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {	
            $this->model_extension_module_productmaincategory->update($this->request->post);
			$this->session->data['success'] = $this->language->get('text_success');
			
			$this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
		}
                  
        $data['heading_title'] = $this->language->get('heading_title');
		
        $data['tab_create'] = $this->language->get('tab_create');
        $data['tab_support'] = $this->language->get('tab_support');
		
        $data['text_support'] = $this->language->get('text_support');
		
        $data['text_save'] = $this->language->get('text_save');
        $data['text_insert'] = $this->language->get('text_insert');
        $data['text_insert_v'] = $this->language->get('text_insert_v');
        $data['text_insert_all'] = $this->language->get('text_insert_all');
        $data['text_delete'] = $this->language->get('text_delete');
		$data['text_cancel'] = $this->language->get('text_cancel'); 
		
		$data['text_help_insert_v'] = $this->language->get('text_help_insert_v'); 
		$data['text_help_insert'] = $this->language->get('text_help_insert'); 
		$data['text_help_insert_all'] = $this->language->get('text_help_insert_all'); 
		$data['text_help_delete'] = $this->language->get('text_help_delete'); 
		
        $data['text_success'] = $this->language->get('text_success');
        $data['error_warning'] = $this->language->get('error_warning');
  
        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
		
		if (isset($this->session->data['success'])) {
			$data['success'] = $this->session->data['success'];
		
			unset($this->session->data['success']);
		}

        $data['breadcrumbs'] = array();

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_home'),
			'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('text_extension'),
			'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'], true)
		);

		$data['breadcrumbs'][] = array(
			'text' => $this->language->get('heading_title'),
			'href' => $this->url->link('extension/module/productmaincategory', 'user_token=' . $this->session->data['user_token'], true)
		);
       $data['action'] = $this->url->link('extension/module/productmaincategory', 'user_token=' . $this->session->data['user_token'], true);
		$data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'], true);
		
		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view('extension/module/productmaincategory', $data));
		
			}

        	protected function validate() {
		if (!$this->user->hasPermission('modify', 'extension/module/productmaincategory')) {
			$this->error['warning'] = $this->language->get('error_permission');
		}

		return !$this->error;
	}
		
		
      	protected function validateForm() { 
    	if (!$this->user->hasPermission('modify', 'catalog/product')) {
      		$this->error['warning'] = $this->language->get('error_permission');
    	}        
		
		if ($this->error && !isset($this->error['warning'])) {
			$this->error['warning'] = $this->language->get('error_warning');
		}
					
    	if (!$this->error) {
			return true;
    	} else {
      		return false;
    	}
  	}
}
?>