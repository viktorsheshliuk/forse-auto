<?php
class ControllerExtensionModuleSm1c extends Controller {
    //Сработает только 1 раз при установке
    public function install() {
        $this->load->model('setting/event');
        $this->model_setting_event->addEvent('sm-send-order-1c', 'catalog/model/checkout/order/addOrder/after', 'extension/module/sm1c/Send');
    }

    //Сработает только 1 раз при удалении (удалит действие)
    public function uninstall() {
        $this->load->model('setting/event');
        $this->model_setting_event->deleteEvent('sm-send-order-1c');
    }

    private $error = array();

    public function index() {
        $this->load->language('extension/module/sm1c');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('module_sm1c', $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
        }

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
            'href' => $this->url->link('extension/module/sm1c', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['action'] = $this->url->link('extension/module/sm1c', 'user_token=' . $this->session->data['user_token'], true);

        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);

        if (isset($this->request->post['module_sm1c_status'])) {
            $data['module_sm1c_status'] = $this->request->post['module_sm1c_status'];
        } else {
            $data['module_sm1c_status'] = $this->config->get('module_sm1c_status');
        }
        if (isset($this->request->post['module_sm1c_update_code'])) {
            $data['module_sm1c_update_code'] = $this->request->post['module_sm1c_update_code'];
        } else {
            $data['module_sm1c_update_code'] = $this->config->get('module_sm1c_update_code');
        }
        if (isset($this->request->post['module_sm1c_update_code_1'])) {
            $data['module_sm1c_update_code_1'] = $this->request->post['module_sm1c_update_code_1'];
        } else {
            $data['module_sm1c_update_code_1'] = $this->config->get('module_sm1c_update_code_1');
        }
        if (isset($this->request->post['module_sm1c_pass_order'])) {
            $data['module_sm1c_pass_order'] = $this->request->post['module_sm1c_pass_order'];
        } else {
            $data['module_sm1c_pass_order'] = $this->config->get('module_sm1c_pass_order');
        }
        if (isset($this->request->post['module_sm1c_login_order'])) {
            $data['module_sm1c_login_order'] = $this->request->post['module_sm1c_login_order'];
        } else {
            $data['module_sm1c_login_order'] = $this->config->get('module_sm1c_login_order');
        }
        if (isset($this->request->post['module_sm1c_avtoris_order'])) {
            $data['module_sm1c_avtoris_order'] = $this->request->post['module_sm1c_avtoris_order'];
        } else {
            $data['module_sm1c_avtoris_order'] = $this->config->get('module_sm1c_avtoris_order');
        }
        if (isset($this->request->post['module_sm1c_pass_getproduct'])) {
            $data['module_sm1c_pass_getproduct'] = $this->request->post['module_sm1c_pass_getproduct'];
        } else {
            $data['module_sm1c_pass_getproduct'] = $this->config->get('module_sm1c_pass_getproduct');
        }
        if (isset($this->request->post['module_sm1c_login_getproduct'])) {
            $data['module_sm1c_login_getproduct'] = $this->request->post['module_sm1c_login_getproduct'];
        } else {
            $data['module_sm1c_login_getproduct'] = $this->config->get('module_sm1c_login_getproduct');
        }
        if (isset($this->request->post['module_sm1c_cron_key'])) {
            $data['module_sm1c_cron_key'] = $this->request->post['module_sm1c_cron_key'];
        } else {
            $data['module_sm1c_cron_key'] = $this->config->get('module_sm1c_cron_key');
        }
        if (isset($this->request->post['module_sm1c_attr_group_id'])) {
            $data['module_sm1c_attr_group_id'] = $this->request->post['module_sm1c_attr_group_id'];
        } else {
            $data['module_sm1c_attr_group_id'] = $this->config->get('module_sm1c_attr_group_id');
        }
        if (isset($this->request->post['module_sm1c_update_product_status'])) {
            $data['module_sm1c_update_product_status'] = $this->request->post['module_sm1c_update_product_status'];
        } else {
            $data['module_sm1c_update_product_status'] = $this->config->get('module_sm1c_update_product_status');
        }
        if (isset($this->request->post['module_sm1c_add_product_parent_cat'])) {
            $data['module_sm1c_add_product_parent_cat'] = $this->request->post['module_sm1c_add_product_parent_cat'];
        } else {
            $data['module_sm1c_add_product_parent_cat'] = $this->config->get('module_sm1c_add_product_parent_cat');
        }


        if (isset($this->request->post['module_sm1c_cron_key'])) {
            $data['module_sm1c_cron_link'] =  'wget -O - '.HTTP_CATALOG.'index.php?route=extension/module/sm1c/Getproducts&cronkey='.$this->request->post['module_sm1c_cron_key'].' /dev/null 2>&1';
        } elseif ($this->config->get('module_sm1c_cron_key')){
            $data['module_sm1c_cron_link'] =   'wget -O - '.HTTP_CATALOG.'index.php?route=extension/module/sm1c/Getproducts&cronkey='.$this->config->get('module_sm1c_cron_key').' /dev/null 2>&1';
        } else{
            $data['module_sm1c_cron_link'] = $this->language->get('text_cron_key_help');
        }



        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/module/sm1c', $data));
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/sm1c')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        return !$this->error;
    }



}
