<?php

class ControllerExtensionFeedRozetka extends Controller
{
    /**
     * @var array
     */
    private array $error = [];
    
    /**
     * @return void
     */
    final public function index(): void
    {
        $this->load->language('extension/feed/rozetka');
        $this->document->setTitle($this->language->get('page_title'));
        $this->load->model('setting/setting');
        
        if (($this->request->server['REQUEST_METHOD'] === 'POST') && ($this->validate())) {
            if (isset($this->request->post['feed_rozetka_categories'])) {
                $this->request->post['feed_rozetka_categories'] = implode(
                    ',',
                    $this->request->post['feed_rozetka_categories']
                );
            }
            
            $this->model_setting_setting->editSetting('feed_rozetka', $this->request->post);
            
            $this->session->data['success'] = $this->language->get('text_success');
            
            $this->response->redirect(
                $this->url->link(
                    'marketplace/extension',
                    'user_token='.$this->session->data['user_token'].'&type=feed',
                    true
                )
            );
        }
        
        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
        
        $data['breadcrumbs'] = [];
        
        $data['breadcrumbs'][] = [
            'href'      => $this->url->link('common/dashboard', 'user_token='.$this->session->data['user_token'], true),
            'text'      => $this->language->get('text_home'),
            'separator' => false,
        ];
        
        $data['breadcrumbs'][] = [
            'href'      => $this->url->link(
                'marketplace/extension',
                'user_token='.$this->session->data['user_token'].'&type=feed',
                true
            ),
            'text'      => $this->language->get('text_feed'),
            'separator' => ' :: ',
        ];
        
        $data['breadcrumbs'][] = [
            'href'      => $this->url->link(
                'extension/feed/yml',
                'user_token='.$this->session->data['user_token'],
                true
            ),
            'text'      => $this->language->get('page_title'),
            'separator' => ' :: ',
        ];
        
        $data['action'] = $this->url->link(
            'extension/feed/rozetka',
            'user_token='.$this->session->data['user_token'],
            true
        );
        
        $data['cancel'] = $this->url->link(
            'marketplace/extension',
            'user_token='.$this->session->data['user_token'].'&type=feed',
            true
        );
        
        if (isset($this->request->post['feed_rozetka_status'])) {
            $data['feed_rozetka_status'] = $this->request->post['feed_rozetka_status'];
        } else {
            $data['feed_rozetka_status'] = $this->config->get('feed_rozetka_status');
        }
        
        $data['data_feed'] = HTTP_CATALOG.'index.php?route=extension/feed/rozetka';
        
        if (isset($this->request->post['feed_rozetka_shopname'])) {
            $data['feed_rozetka_shopname'] = $this->request->post['feed_rozetka_shopname'];
        } else {
            $data['feed_rozetka_shopname'] = $this->config->get('feed_rozetka_shopname');
        }
        
        if (isset($this->request->post['feed_rozetka_company'])) {
            $data['feed_rozetka_company'] = $this->request->post['feed_rozetka_company'];
        } else {
            $data['feed_rozetka_company'] = $this->config->get('feed_rozetka_company');
        }
        
        if (isset($this->request->post['feed_rozetka_currency'])) {
            $data['feed_rozetka_currency'] = $this->request->post['feed_rozetka_currency'];
        } else {
            $data['feed_rozetka_currency'] = $this->config->get('feed_rozetka_currency');
        }
        
        if (isset($this->request->post['feed_rozetka_in_stock'])) {
            $data['feed_rozetka_in_stock'] = $this->request->post['feed_rozetka_in_stock'];
        } elseif ($this->config->get('feed_rozetka_in_stock')) {
            $data['feed_rozetka_in_stock'] = $this->config->get('feed_rozetka_in_stock');
        } else {
            $data['feed_rozetka_in_stock'] = 7;
        }
        
        if (isset($this->request->post['feed_rozetka_out_of_stock'])) {
            $data['feed_rozetka_out_of_stock'] = $this->request->post['feed_rozetka_out_of_stock'];
        } elseif ($this->config->get('feed_rozetka_in_stock')) {
            $data['feed_rozetka_out_of_stock'] = $this->config->get('feed_rozetka_out_of_stock');
        } else {
            $data['feed_rozetka_out_of_stock'] = 5;
        }
        
        // rozetka_delivery_name
        if (isset($this->request->post['feed_rozetka_delivery_desc'])) {
            $data['feed_rozetka_delivery_desc'] = $this->request->post['feed_rozetka_delivery_desc'];
        } else {
            $data['feed_rozetka_delivery_desc'] = $this->config->get('feed_rozetka_delivery_desc');
        }
        // rozetka_delivery_name
        
        if (isset($this->request->post['feed_rozetka_image'])) {
            $data['feed_rozetka_image'] = $this->request->post['feed_rozetka_image'];
        } elseif ($this->config->get('feed_rozetka_image')) {
            $data['feed_rozetka_image'] = $this->config->get('feed_rozetka_image');
        } else {
            $data['feed_rozetka_image'] = 1;
        }
        
        if (isset($this->request->post['feed_rozetka_image_size'])) {
            $data['feed_rozetka_image_size'] = $this->request->post['feed_rozetka_image_size'];
        } elseif ($this->config->get('feed_rozetka_image_size')) {
            $data['feed_rozetka_image_size'] = $this->config->get('feed_rozetka_image_size');
        } else {
            $data['feed_rozetka_image_size'] = 1;
        }
        
        if (isset($this->request->post['feed_rozetka_sales_notes'])) {
            $data['feed_rozetka_sales_notes'] = $this->request->post['feed_rozetka_sales_notes'];
        } else {
            $data['feed_rozetka_sales_notes'] = $this->config->get('feed_rozetka_sales_notes');
        }
        
        $this->load->model('localisation/stock_status');
        
        $data['stock_statuses'] = $this->model_localisation_stock_status->getStockStatuses();
        
        $this->load->model('catalog/category');
        
        $data['categories'] = $this->model_catalog_category->getCategories(0);
        
        if (isset($this->request->post['feed_rozetka_categories'])) {
            $data['feed_rozetka_categories'] = $this->request->post['feed_rozetka_categories'];
        } elseif ($this->config->get('feed_rozetka_categories') != '') {
            $data['feed_rozetka_categories'] = explode(',', $this->config->get('feed_rozetka_categories'));
        } else {
            $data['feed_rozetka_categories'] = [];
        }
        
        $this->load->model('localisation/currency');
        $currencies         = $this->model_localisation_currency->getCurrencies();
        $allowed_currencies = array_flip(['UAH']);
        $data['currencies'] = array_intersect_key($currencies, $allowed_currencies);
        
        $data['header']      = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer']      = $this->load->controller('common/footer');
        
        $this->response->setOutput($this->load->view('extension/feed/rozetka', $data));
    }
    
    /**
     * @return bool
     */
    private function validate(): bool
    {
        if ( ! $this->user->hasPermission('modify', 'extension/feed/rozetka')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }
        
        if ( ! $this->error) {
            return true;
        }
        
        return false;
    }
}
