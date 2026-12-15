<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class ControllerExtensionFeedSmaddrozetka extends Controller {

    private $error = array();
    private $category_rozetka = array();
    public function install() {
        // Підключаємо модель модуля
        $this->load->model('extension/feed/sm_addrozetka');
        // Створюємо табличку зв'язків категорій, якщо її немає
        $this->model_extension_feed_sm_addrozetka->createTableConnetion();
        //Створюємо таблички для запису категорій Розетки, якщо її немає
        $this->model_extension_feed_sm_addrozetka->createTableCategoryRozetka();
        $this->model_extension_feed_sm_addrozetka->createTableCategoryRozetkaPath();
        $this->model_extension_feed_sm_addrozetka->AlterInProduct();
        //ЗАполняем демо данные по категориям Розетки
       // $this->model_extension_feed_sm_addrozetka->InsertTableCategoryRozetka();

    }
    public function uninstall() {
        // Підключаємо модель модуля
        $this->load->model('extension/feed/sm_addrozetka');
        // Створюємо табличку зв'язків категорій, якщо її немає
        $this->model_extension_feed_sm_addrozetka->DropTableConnetion();
        //Створюємо таблички для запису категорій Розетки, якщо її немає
        $this->model_extension_feed_sm_addrozetka->DropTableCategoryRozetkaPath();
        $this->model_extension_feed_sm_addrozetka->Dropsmrozetka_status();
        $this->model_extension_feed_sm_addrozetka->DropTableCategoryRozetka();
        $this->model_extension_feed_sm_addrozetka->DropFildProduct();
        //ЗАполняем демо данные по категориям Розетки
      //  $this->model_extension_feed_sm_addrozetka->InsertTableCategoryRozetka();

    }

    public function index() {
        $this->load->language('extension/feed/sm_addrozetka');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('setting/setting');

        // Підключаємо модель груп покупців
        $this->load->model('customer/customer_group');

        // Підключаємо модель категорій
        $this->load->model('catalog/category');

        // Підключаємо модель модуля
        $this->load->model('extension/feed/sm_addrozetka');

        // Підключаємо модель атрибутів
        $this->load->model('catalog/attribute');

        // Підключаємо модель локолізації
        $this->load->model('localisation/language');

        //$this->log->write($this->request->post);
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {



            // Отримуємо дані по мові яка налаширвана для російської (в розетці ця мова основна)


            $language_r = $this->model_extension_feed_sm_addrozetka->GetLanguageByCod( $this->request->post['sm_addrozetka_lang_ration']['ru']);
           // додаємо до налаштувань id рос. мови
            if(!empty($language_r[0]['language_id'])){
                $this->request->post['[sm_addrozetka_lang_id_ru'] = $language_r[0]['language_id'];
            } else {
                $this->request->post['sm_addrozetka_lang_id_ru'] =  $this->config->get('config_language_id');
            }

            // отримуємо назву та опис товарів для інших мов
            // видаляємо пусті значення
            $arr = $this->request->post['sm_addrozetka_lang_ration'];
            $array_filter = array_filter($arr, function($arr){return $arr <> '';} );
            // якщо залишилось більше ніж 1 ключ, бо одни точно буде для рос мови
            $language_cod_array = array();

            if(count($array_filter) > 1){
                // видаляємо російську мову
                unset($array_filter['ru']);
                // почерзі отримуємо дані для мов
                foreach($array_filter as $key=>$array_f){

                    $language_r = $this->model_extension_feed_sm_addrozetka->GetLanguageByCod($array_f);
                    $language_cod_array[$key]= Array('language_id' => $language_r['language_id'],
                        'code' => $array_f,
                        'rozetka_code' => $key
                    );

                }

            }
           // $this->request->post['sm_addrozetka_language_cod_array'] = json_encode($language_cod_array);
            $this->request->post['sm_addrozetka_language_cod_array'] =$language_cod_array;



            $this->model_setting_setting->editSetting('sm_addrozetka', $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');




            // Перебіраємо всі зв'язки і записуємо в базу
            if(isset($this->request->post['sm_connection'])) {


                foreach ($this->request->post['sm_connection'] as $sm_connection) {

                    // удаляем только те записи по которым были сделаны изменения и передается вся информ
                    if(!empty($sm_connection['options'])){
                        $this->model_extension_feed_sm_addrozetka->DeleteTableConnetionWithOption($sm_connection['rozetka_category_id'],$sm_connection['category_id']);

                        $sm_connection['options'] = json_encode($sm_connection['options']);
                        $this->model_extension_feed_sm_addrozetka->addTableConnetion($sm_connection);
                    }



                }
            }

            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed', true));
        }








        $data['heading_title'] = $this->language->get('heading_title');

        $data['text_edit'] = $this->language->get('text_edit');
        $data['text_enabled'] = $this->language->get('text_enabled');
        $data['text_disabled'] = $this->language->get('text_disabled');
        $data['text_import'] = $this->language->get('text_import');
        $data['text_none'] = $this->language->get('text_none');
        $data['text_category_shop'] = $this->language->get('text_category_shop');
        $data['text_category_rozetka'] = $this->language->get('text_category_rozetka');
        $data['text_adress'] = $this->language->get('text_adress');
        $data['text_adress_file'] = $this->language->get('text_adress_file');
        $data['text_yes'] = $this->language->get('text_yes');
        $data['text_no'] = $this->language->get('text_no');
        $data['button_import'] = $this->language->get('button_import');

        $data['text_sm_general'] = $this->language->get('text_sm_general');
        $data['text_sm_connection'] = $this->language->get('text_sm_connection');
        $data['text_option_id'] = $this->language->get('text_option_id');
        $data['text_sm_replace'] = $this->language->get('text_sm_replace');

        $data['entry_category'] = $this->language->get('entry_category');
        $data['entry_data_feed'] = $this->language->get('entry_data_feed');
        $data['entry_status'] = $this->language->get('entry_status');
        $data['entry_customer_group'] = $this->language->get('entry_customer_group');
        $data['entry_export_rozetka'] = $this->language->get('entry_export_rozetka');
        $data['entry_limit'] = $this->language->get('entry_limit');
        $data['entry_limit_start'] = $this->language->get('entry_limit_start');
        $data['entry_limit_limit'] = $this->language->get('entry_limit_limit');
        $data['entry_product_status'] = $this->language->get('entry_product_status');
        $data['entry_attribute_type'] = $this->language->get('entry_attribute_type');
        $data['entry_attribute_view'] = $this->language->get('entry_attribute_view');
        $data['entry_name_shop'] = $this->language->get('entry_name_shop');
        $data['entry_name_company'] = $this->language->get('entry_name_company');
        $data['entry_main_category'] = $this->language->get('entry_main_category');
        $data['entry_product_one_iter'] = $this->language->get('entry_product_one_iter');
        $data['entry_attribute_replace_img'] = $this->language->get('entry_attribute_replace_img');

        $data['entry_auth'] = $this->language->get('entry_auth');
        $data['entry_auth_username'] = $this->language->get('entry_auth_username');
        $data['entry_auth_pass'] = $this->language->get('entry_auth_pass');
        $data['entry_refresh_table_category'] = $this->language->get('entry_refresh_table_category');
        $data['entry_language_ratio'] = $this->language->get('entry_language_ratio');
        $data['entry_language_cod_rozetka'] = $this->language->get('entry_language_cod_rozetka');

        $data['text_enabled_product'] = $this->language->get('text_enabled_product');
        $data['text_disabled_product'] = $this->language->get('text_disabled_product');
        $data['text_disabled_enabled_product'] = $this->language->get('text_disabled_enabled_product');
        $data['text_lang_cod'] = $this->language->get('text_lang_cod');
        $data['text_leng_rozetka'] = $this->language->get('text_leng_rozetka');
        $data['text_create_connection'] = $this->language->get('text_create_connection');

        $data['warning_export_rozetka'] = $this->language->get('warning_export_rozetka');

        $data['button_save'] = $this->language->get('button_save');
        $data['button_cancel'] = $this->language->get('button_cancel');
        $data['button_category_add'] = $this->language->get('button_category_add');
        $data['button_remove'] = $this->language->get('button_remove');
        $data['button_add'] = $this->language->get('button_add');
        $data['user_token'] = $this->session->data['user_token'];

        $data['help_option'] = $this->language->get('help_option');
        $data['help_option_val'] = $this->language->get('help_option_val');
        $data['help_manufacturer_val'] = $this->language->get('help_manufacturer_val');
        $data['help_sku_val'] = $this->language->get('help_sku_val');
        $data['help_model_val'] = $this->language->get('help_model_val');
        $data['help_product_val'] = $this->language->get('help_product_val');
        $data['help_replace_img'] = $this->language->get('help_replace_img');
        $data['help_markup'] = $this->language->get('help_markup');
        $data['help_product_filtr'] = $this->language->get('help_product_filtr');
        $data['help_description_name'] = $this->language->get('help_description_name');
        $data['help_product_name_val'] = $this->language->get('help_product_name_val');
        $data['help_language_cod_rozetka'] = $this->language->get('help_language_cod_rozetka');

        $data['help_entry_auth'] = $this->language->get('help_entry_auth');
        $data['help_name_shop'] = $this->language->get('help_name_shop');
        $data['help_name_company'] = $this->language->get('help_name_company');
        $data['help_customer_group'] = $this->language->get('help_customer_group');
        $data['help_attribute_type'] = $this->language->get('help_attribute_type');
        $data['help_attribute_view'] = $this->language->get('help_attribute_view');
        $data['help_adress'] = $this->language->get('help_adress');
        $data['help_product_one_iter'] = $this->language->get('help_product_one_iter');
        $data['help_adress_file'] = $this->language->get('help_adress_file');





        $data['text_cat_language'] = $this->language->get('text_cat_language');
        $data['text_not_select'] = $this->language->get('text_not_select');




        $data['language_ru'] = $this->language->get('language_ru');
        $data['language_ua'] = $this->language->get('language_ua');


        // Дістаємо всі групи покупців
        $data['customer_groups'] = $this->model_customer_customer_group->getCustomerGroups();

        // Дістаємо всі атрибути
        $data['attributes'] = $this->model_catalog_attribute->getAttributes();

        // Мови на який є завантажені категорії
        $data['CategoryRpzetkaLeng'] =  $this->model_extension_feed_sm_addrozetka->getCategoryRozetkaLeng();

        // співідноення мови сайту та розетки

        // мови сайту
        $filter_data = array();
        $results = $this->model_localisation_language->getLanguages($filter_data);

        foreach ($results as $result) {
            $data['languages'][] = array(
                'language_id' => $result['language_id'],
                'name'        => $result['name'] . (($result['code'] == $this->config->get('config_language')) ? $this->language->get('text_default') : null),
                'code'        => $result['code'],
                'sort_order'  => $result['sort_order'],
            );
        }

        // Дістаємо дані зв'язків категорій
        if (isset($this->request->post['sm_connection'])) {
            $data['sm_connection_categories'] = $this->request->post['sm_connection'];
        } else {
            $data['sm_connection_categories']  = $this->model_extension_feed_sm_addrozetka->getTableConnetion();

            foreach( $data['sm_connection_categories'] as $key => $sm_connection_categor){

                // отримуємо дані по категорії розетки
                 if(!empty($sm_connection_categor['rozetka_category_id'])) {
                     $filter_data = array(
                         'filter_category_id' => $sm_connection_categor['rozetka_category_id'],
                         'start' => 0,
                         'limit' => 1
                     );
                     $results = $this->model_extension_feed_sm_addrozetka->getCategoryRozetka($filter_data);

                     // отримуємо назву категорії
                     foreach($results as $result){
                         $name  = '';
                         foreach($this->getAllSmCategoriesByName($result) as $cate){

                             if($name) {$pref = ' > ';} else {$pref = '';}

                             $name  = $cate['name'].$pref.$name;

                         }

                         $category_info = $this->model_catalog_category->getCategory($sm_connection_categor['category_id']);
                         if ($category_info) {
                             $cat_name =  ($category_info['path']) ? $category_info['path'] . ' &gt; ' . $category_info['name'] : $category_info['name'];
                         } else {
                             $cat_name = '-';
                         }
                         $data['sm_connection_categories'][$key]['category_name'] = $cat_name;
                         $data['sm_connection_categories'][$key]['rozetka_category_name'] = $name;

                     }

                 }
            }

        }






        // Посилання на функцію модуля, яка формує XML
        $data['sm_addrozetka_adress'] = HTTP_CATALOG . 'index.php?route=extension/feed/sm_addrozetka';
        $data['sm_addrozetka_adress_file'] = HTTP_CATALOG . 'smfeed/file.xml';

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
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed', true)
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/feed/sm_addrozetka', 'user_token=' . $this->session->data['user_token'], true)
        );

        $data['action'] = $this->url->link('extension/feed/sm_addrozetka', 'user_token=' . $this->session->data['user_token'], true);

        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=feed', true);

        $data['user_token'] = $this->session->data['user_token'];

        $data['data_feed'] = HTTP_CATALOG . 'index.php?route=extension/feed/sm_addrozetka';

        if (isset($this->request->post['sm_addrozetka_status'])) {
            $data['sm_addrozetka_status'] = $this->request->post['sm_addrozetka_status'];
        } else {
            $data['sm_addrozetka_status'] = $this->config->get('sm_addrozetka_status');
        }
        if (isset($this->request->post['sm_addrozetka_customer_group'])) {
            $data['sm_addrozetka_customer_group'] = $this->request->post['sm_addrozetka_customer_group'];
        } else {
            $data['sm_addrozetka_customer_group'] = $this->config->get('sm_addrozetka_customer_group');
        }
        if (isset($this->request->post['sm_addrozetka_auth_username'])) {
            $data['sm_addrozetka_auth_username'] = $this->request->post['sm_addrozetka_auth_username'];
        } else {
            $data['sm_addrozetka_auth_username'] = $this->config->get('sm_addrozetka_auth_username');
        }
        if (isset($this->request->post['sm_addrozetka_auth_pass'])) {
            $data['sm_addrozetka_auth_pass'] = $this->request->post['sm_addrozetka_auth_pass'];
        } else {
            $data['sm_addrozetka_auth_pass'] = $this->config->get('sm_addrozetka_auth_pass');
        }

        if (isset($this->request->post['sm_addrozetka_limit_start'])) {
            $data['sm_addrozetka_limit_start'] = $this->request->post['sm_addrozetka_limit_start'];
        } else {
            $data['sm_addrozetka_limit_start'] = $this->config->get('sm_addrozetka_limit_start');
        }

        if (isset($this->request->post['sm_addrozetka_lang_ration'])) {
          //  $data['sm_addrozetka_lang_ration'] = $this->request->post['sm_addrozetka_lang_ration'];
        } else {
            $data['sm_addrozetka_lang_ration'] = $this->config->get('sm_addrozetka_lang_ration');
        }






      /*  foreach($this->config->get('sm_addrozetka_lang_ration') as $key => $sm_addrozetka_lang_ration){
            $data['sm_addrozetka_lang_ration'][] = Array(
                    'site_code'=>$sm_addrozetka_lang_ration,
                    'code' => $key);
         }*/

        $data['sm_addrozetka_lang_rozetka'] = Array(
            '0' => Array (
                'code'=> 'ru',
                'name'=> $this->language->get('language_ru')
            ),
           '1' => Array(
               'code'=> 'ua',
               'name' => $this->language->get('language_ua')
           )
        );


        if (isset($this->request->post['sm_addrozetka_language_cod'])) {
            $data['sm_addrozetka_language_cod'] = $this->request->post['sm_addrozetka_language_cod'];
        } else {
            $data['sm_addrozetka_language_cod'] = $this->config->get('sm_addrozetka_language_cod');
        }

        if (isset($this->request->post['sm_addrozetka_replace_img'])) {
            $data['sm_addrozetka_replace_img'] = $this->request->post['sm_addrozetka_replace_img'];
        } else if($this->config->get('sm_addrozetka_replace_img')) {
            $data['sm_addrozetka_replace_img'] = $this->config->get('sm_addrozetka_replace_img');
        } else {
            $data['sm_addrozetka_replace_img'] = '';
        }

        // кількість товарів за одну ітерацію при форумуванні файлу

        if (isset($this->request->post['sm_addrozetka_product_iter'])) {
            $data['sm_addrozetka_product_iter'] = $this->request->post['sm_addrozetka_product_iter'];
        } else if ($this->config->get('sm_addrozetka_product_iter')) {
            $data['sm_addrozetka_product_iter'] = $this->config->get('sm_addrozetka_product_iter');
        } else {
            $data['sm_addrozetka_product_iter'] = 100;
        }
        if (isset($this->request->post['sm_addrozetka_limit_limit'])) {
            $data['sm_addrozetka_limit_limit'] = $this->request->post['sm_addrozetka_limit_limit'];
        } else {
            $data['sm_addrozetka_limit_limit'] = $this->config->get('sm_addrozetka_limit_limit');
        }

        if (isset($this->request->post['sm_addrozetka_product_status'])) {
            $data['sm_addrozetka_product_status'] = $this->request->post['sm_addrozetka_product_status'];
        } else {
            $data['sm_addrozetka_product_status'] = $this->config->get('sm_addrozetka_product_status');
        }
        if (isset($this->request->post['sm_addrozetka_param_type'])) {
            $data['sm_addrozetka_param_type'] = $this->request->post['sm_addrozetka_param_type'];
        } else {
            $data['sm_addrozetka_param_type'] = $this->config->get('sm_addrozetka_param_type');
        }
        if (isset($this->request->post['sm_addrozetka_param_name'])) {
            $data['sm_addrozetka_param_name'] = $this->request->post['sm_addrozetka_param_name'];
        } else {
            $data['sm_addrozetka_param_name'] = $this->config->get('sm_addrozetka_param_name');
        }
        if (isset($this->request->post['sm_addrozetka_param_view'])) {
            $data['sm_addrozetka_param_view'] = $this->request->post['sm_addrozetka_param_view'];
        } else {
            $data['sm_addrozetka_param_view'] = $this->config->get('sm_addrozetka_param_view');
        }
        if (isset($this->request->post['sm_addrozetka_param_view_name'])) {
            $data['sm_addrozetka_param_view_name'] = $this->request->post['sm_addrozetka_param_view_name'];
        } else {
            $data['sm_addrozetka_param_view_name'] = $this->config->get('sm_addrozetka_param_view_name');
        }
        if (isset($this->request->post['sm_addrozetka_name_shop'])) {
            $data['sm_addrozetka_name_shop'] = $this->request->post['sm_addrozetka_name_shop'];
        } else if($this->config->get('sm_addrozetka_name_shop')) {
            $data['sm_addrozetka_name_shop'] = $this->config->get('sm_addrozetka_name_shop');
        } else {
            $data['sm_addrozetka_name_shop'] = $this->config->get('config_name');

        }
        if (isset($this->request->post['sm_addrozetka_name_company'])) {
            $data['sm_addrozetka_name_company'] = $this->request->post['sm_addrozetka_name_company'];
        } else if($this->config->get('sm_addrozetka_name_company')) {
            $data['sm_addrozetka_name_company'] = $this->config->get('sm_addrozetka_name_company');
        } else {
            $data['sm_addrozetka_name_company'] = $this->config->get('config_name');
        }
        if (isset($this->request->post['sm_addrozetka_main_category'])) {
            $data['sm_addrozetka_main_category'] = $this->request->post['sm_addrozetka_main_category'];
        } else {
            $data['sm_addrozetka_main_category'] = $this->config->get('sm_addrozetka_main_category');
        }

        // Дістаємо всі категорії магазину
        $sm_categories = $this->model_extension_feed_sm_addrozetka->getAllCategories();

        // Формуємо правильний масив, з зв'язком батьківських елементів
        $data['sm_categories'] = $this->getAllSmCategories($sm_categories);

        // Дістаємо всі категорії Rozetka
        $sm_categories_rozetka = $this->model_extension_feed_sm_addrozetka->getAllCategoriesRozetka();

        // Формуємо правильний масив, з зв'язком батьківських елементів
        $data['sm_categories_rozetka'] = $this->getAllSmCategoriesRoz($sm_categories_rozetka);

        // Підключаємо модель категорій
        $this->load->model('catalog/product');
        $product_total = 0;
        foreach( $data['sm_connection_categories'] as $cat){
            $filter['filter_category'] = $cat['category_id'];
            $product = $this->model_catalog_product->getTotalProducts($filter);
            $product_total = $product_total + $product;
        }
         if($this->config->get('sm_addrozetk_product_iter')) { $product_to_one_iter =$this->config->get('sm_addrozetk_product_iter');} else {$product_to_one_iter =100;}
        if( round( $product_total/$product_to_one_iter,-1) == 0 ){
            $iter = 100;
        } else {
            $iter = round( $product_total/$product_to_one_iter,-1);
        }
        $data['all_product_total'] = 100/$iter;



        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/feed/sm_addrozetka', $data));

    }
    public function GetOptions(){
        $this->load->model('extension/feed/sm_addrozetka');
        $this->load->language('extension/feed/sm_addrozetka');

        // Список опцій
        $this->load->model('catalog/option');
        $filter_data_option = array(
            'sort'  =>  'od.name',
            'order' => 'ASC',
            'start' => 0,
            'limit' => 99999
        );
        $data['options'] = $this->model_catalog_option->getOptions($filter_data_option);


        $data['help_option'] = $this->language->get('help_option');
        $data['help_option_val'] = $this->language->get('help_option_val');
        $data['help_manufacturer_val'] = $this->language->get('help_manufacturer_val');
        $data['help_sku_val'] = $this->language->get('help_sku_val');
        $data['help_model_val'] = $this->language->get('help_model_val');
        $data['help_product_val'] = $this->language->get('help_product_val');
        $data['help_replace_img'] = $this->language->get('help_replace_img');
        $data['help_markup'] = $this->language->get('help_markup');
        $data['help_product_filtr'] = $this->language->get('help_product_filtr');
        $data['help_description_name'] = $this->language->get('help_description_name');
        $data['help_product_name_val'] = $this->language->get('help_product_name_val');

        $data['text_sm_general'] = $this->language->get('text_sm_general');
        $data['text_sm_connection'] = $this->language->get('text_sm_connection');
        $data['text_option_id'] = $this->language->get('text_option_id');
        $data['text_sm_replace'] = $this->language->get('text_sm_replace');

        $data['text_yes'] = $this->language->get('text_yes');
        $data['text_no'] = $this->language->get('text_no');


        if ($this->request->server['REQUEST_METHOD'] == 'POST') {
            $data['connection_row'] =  $this->request->post['connection_row'];
            if(isset($this->request->post['rozetka_category_id']) and isset($this->request->post['category_id'])) {
                $data['sm_connection_category']  = $this->model_extension_feed_sm_addrozetka->getTableConnetionByCatID($this->request->post['rozetka_category_id'],$this->request->post['category_id']);

            }

        }


        $this->response->addHeader('Content-Type: application/json');
       // $this->response->setOutput(json_encode($data['sm_connection_category']));

       $this->response->setOutput(json_encode($this->load->view('extension/feed/sm_addrozetka_options', $data)));
    }
    public function DeleteConnections(){


        $this->load->model('extension/feed/sm_addrozetka');
        if ($this->request->server['REQUEST_METHOD'] == 'POST') {
            if(isset($this->request->post['rozetka_category_id']) and isset($this->request->post['category_id'])) {
                $data['sm_connection_category']  =  $this->model_extension_feed_sm_addrozetka->DeleteTableConnetionWithOption($this->request->post['rozetka_category_id'],$this->request->post['category_id']);

            }

        }

        $this->response->addHeader('Content-Type: application/json');
       // $this->response->setOutput(json_encode($data['sm_connection_category']));

       $this->response->setOutput(json_encode($this->load->view('extension/feed/sm_addrozetka_options', $data)));
    }
    public function autocomplete() {
        $json = array();

        if (isset($this->request->get['filter_name'])) {
            $this->load->model('extension/feed/sm_addrozetka');

            if (isset($this->request->get['filter_name'])) {
                $filter_name = $this->request->get['filter_name'];
            } else {
                $filter_name = '';
            }


            $limit = 5;


            $filter_data = array(
                'filter_name' => $filter_name,
                'start' => 0,
                'limit' => $limit
            );

            $results = $this->model_extension_feed_sm_addrozetka->getCategoryRozetka($filter_data);
         //   $results_all = $this->model_extension_feed_sm_addrozetka->getAllCategoriesRozetka();


            // отримуємо назву категорії
            foreach($results as $key =>$result){
                $name  = '';
                foreach($this->getAllSmCategoriesByName($result) as $cate){

                    if($name) {$pref = ' > ';} else {$pref = '';}

                    $name  = $cate['name'].$pref.$name;

                }


                $data['sm_categories_rozetka'][] = Array(
                    'name' => $name,
                    'cat_id' => $result['category_id']
                );
            }





            $this->response->addHeader('Content-Type: application/json');
            $this->response->setOutput(json_encode($data['sm_categories_rozetka']));
        }
    }




    public function autocompleteCatShop() {
        $json = array();

        if (isset($this->request->get['filter_name'])) {
            $this->load->model('catalog/category');

            $filter_data = array(
                'filter_name' => $this->request->get['filter_name'],
                'sort'        => 'name',
                'order'       => 'ASC',
                'start'       => 0,
                'limit'       => 5
            );

            $results = $this->model_catalog_category->getCategories($filter_data);

            foreach ($results as $result) {
                $json[] = array(
                    'category_id' => $result['category_id'],
                    'name'        => strip_tags(html_entity_decode($result['name'], ENT_QUOTES, 'UTF-8'))
                );
            }
        }

        $sort_order = array();

        foreach ($json as $key => $value) {
            $sort_order[$key] = $value['name'];
        }

        array_multisort($sort_order, SORT_ASC, $json);

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    protected function validate() {
        $error_connection = 0;

        // Перебіраємо масив зв'язків
        if(isset($this->request->post['sm_connection'])){
            foreach($this->request->post['sm_connection'] as $sm_connect){
                $err_connection = 0;
                // Перебіраємо ще раз, щоб знайти однакові category_id
                // Допускається тільки одне співпадіння - це буде означати, що ми знайшли один і той же зв'язок
                foreach($this->request->post['sm_connection'] as $sm_conn){
                    if($sm_connect['category_id'] == $sm_conn['category_id']){
                        $err_connection++;
                    }
                    // Якщо знайдено 2 співпадіння - повідомляємо про це верхній цикл
                    if($err_connection >= 2){
                        $error_connection = 1;
                    }
                }
                // Якщо повідомлено про 2 співпадіння - виходимо із цикла і пишемо помилку
                if($error_connection == 1){
                    break;
                }
            }
        }


        if (!$this->user->hasPermission('modify', 'extension/feed/sm_addrozetka')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        // Якщо знайдено 2 співпадіння по будь-якій категорії - це помилка
        if ($error_connection == 1) {
            $this->error['warning'] = $this->language->get('error_category_shop');
        }

        return !$this->error;
    }


    // Функція формування масиву категорій (взято із стандартного контроллера категорій)
    private function getAllSmCategories($categories, $parent_id = 0, $parent_name = '') {
        $output = array();



        if (array_key_exists($parent_id, $categories)) {
            if ($parent_name != '') {
                //$parent_name .= $this->language->get('text_separator');
                $parent_name .= ' &gt; ';
            }

            foreach ($categories[$parent_id] as $category) {

                $output[$category['category_id']] = array(
                    'category_id' => $category['category_id'],
                    'name'        => $parent_name . str_replace("'","`",$category['name']),
                    'last_child' => 0
                );

                // Якщо в масиві категорій немає category_id як батьківської категорії - це остання категорія
                if (!array_key_exists($category['category_id'], $categories)) {
                    $output[$category['category_id']]['last_child'] = 1;
                }

                $output += $this->getAllSmCategories($categories, $category['category_id'], $parent_name . str_replace("'","`",$category['name']));
            }
        }

        uasort($output, array($this, 'smSortByName'));

        return $output;
    }
    // Функція формування масиву категорій (взято із стандартного контроллера категорій)
    private function getAllSmCategoriesRoz($categories, $parent_id = 0, $parent_name = '') {
        $output = array();



        if (array_key_exists($parent_id, $categories)) {
            if ($parent_name != '') {
                //$parent_name .= $this->language->get('text_separator');
                $parent_name .= ' &gt; ';
            }

            foreach ($categories[$parent_id] as $category) {

                $output[$category['category_id']] = array(
                    'category_id' => $category['category_id'],
                    'name'        => $parent_name . $category['name'],
                    'last_child' => 0
                );

                // Якщо в масиві категорій немає category_id як батьківської категорії - це остання категорія
                if (!array_key_exists($category['category_id'], $categories)) {
                    $output[$category['category_id']]['last_child'] = 1;
                }

                //  $output += $this->getAllSmCategories($categories, $category['category_id'], $parent_name . $category['name']);
            }
        }

        uasort($output, array($this, 'smSortByName'));

        return $output;
    }
    // Функція формування масиву категорій (взято із стандартного контроллера категорій)
    private function getAllSmCategoriesByName($data, $i=1  )
    {
            $output = array();

        $this->load->model('extension/feed/sm_addrozetka');

       // echo '<pre>-------';
      //    print_r($data);
        // якщо у категорії є парент
 ///echo $data['parent_id'].'<br>';
        if (!empty($data['parent_id'])) {
            $output[$data['category_id']] = array(
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'last_child' => $i
            );

            $results = $this->model_extension_feed_sm_addrozetka->getOneCategoryRozetka($data['parent_id']);
           $i++;

            $output +=  $this->getAllSmCategoriesByName($results,$i);


            //  uasort($output, array($this, 'smSortByLast'));




        }
       // return array_reverse($output,true);
        return $output;
    }

    function smSortByName($a, $b) {
        return strcmp($a['name'], $b['name']);
    }

    public function addRozetkaCategoryDataBase(){

        $this->load->language('extension/feed/sm_addrozetka');

        // Змінна для повернення результату
        $return = array();

        // Змінна для створення помилки
        $error = '0';

        // Змінні для авторизації
        $sm_addrozetka_auth_username = $this->config->get('sm_addrozetka_auth_username');
        // Згідно документації - пароль повинен бути в base64
        $sm_addrozetka_auth_pass = base64_encode($this->config->get('sm_addrozetka_auth_pass'));

        if(!isset($sm_addrozetka_auth_username) or empty($sm_addrozetka_auth_username)){
            $error = $this->language->get('error_save_module');
        }
        if(!isset($sm_addrozetka_auth_pass) or empty($sm_addrozetka_auth_pass)){
            $error = $this->language->get('error_save_module');
        }

        // Якщо функція була викликана методом POST
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate() && $error == '0') {

            // Якщо прийшла команда початку роботи
            if(isset($this->request->post['work']) and $this->request->post['work'] == 'start_refresh_rozetka'){

                // Авторизуємось в Розетка
                $auth = $this->Auth($sm_addrozetka_auth_username, $sm_addrozetka_auth_pass);

                // ТУТ ПОТРІБНО ЗРОБИТИ ПЕРЕВІРКУ НА ОТРИМАННЯ ПОМИЛОК ВІД РОЗЕТКИ (наприклад, може бути не вірний логін чи пароль)
                // Перевірка готова
                if(!empty($auth) and isset($auth['errors'])){
                    $error = $this->language->get('error_api_rozetka') . ' ' . $auth['errors']['message'];
                }


                if($error == '0'){
                    // Підключаємо модель модуля
                    $this->load->model('extension/feed/sm_addrozetka');
                    // Перед записом потрібно очистити таблицю по коду языка по которому происходить загрузка
                    if($this->request->post['page'] == 1) {
                        $this->model_extension_feed_sm_addrozetka->DeleteTableCategoryRozetka($this->request->post['language_cod']);
                    }

                    // Дістаємо дані по доступним категоріям Розетки
                   $result_page = $this->getCategoryRozetka($auth['content']['access_token'],$this->request->post['page'],$this->request->post['language_cod']);

                }
            }
        }




        if($error != '0'){
            $return['error'] = $error;

        }else if($result_page >0 ) {
           // echo '$result_page ='.$result_page;
            $return['page'] = $result_page;
        } else {
            $return['success'] = $this->language->get('success_refresh_category');
        }

        $this->response->setOutput(json_encode($return));
    }

    // Функція для авторизації
    function Auth($username, $password){
        //session_start();
        $json_value =Array(
            "username" => $username,
            //"password" => base64_encode($password)
            "password" => $password
        );

            $url = "https://api-seller.rozetka.com.ua/sites";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_ENCODING , "gzip");
        $output = curl_exec($ch);
        curl_close($ch);
        // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
        $output_decode = json_decode($output,true);

        return $output_decode;


    }

   // private $return_category_rozetka = array();

    // Функція для авторизації
    function getCategoryRozetka($user_token, $page, $language_cod){
        //session_start();
        $json_value =Array(
            "currentPage" => 1
        );



        $url = "https://api-seller.rozetka.com.ua/market-categories/search?page=" . $page;

        $headers = array(
            'Authorization: Bearer ' . $user_token,
            'Content-Language:'.$language_cod
        );

        $ch = curl_init();
        //curl_setopt($ch, CURLOPT_POST, 1);
        //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
        curl_setopt($ch, CURLOPT_HEADER, 0);
        //curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json', 'Authorization: Bearer ' . $user_token, 'currentPage: 2'));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json','Authorization: Bearer ' . $user_token, 'Content-Language:'.$language_cod));
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_ENCODING , "gzip");
        $output = curl_exec($ch);
        curl_close($ch);
        // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
        $output_decode = json_decode($output,true);
       // $this->log->write($output_decode);
         //print_r($output);
        // Перебіраємо отримані категорії і додаємо їх в масив, для повернення категорій
        if(!empty($output_decode['content']['marketCategorys'])) {
            foreach ($output_decode['content']['marketCategorys'] as $marketCat) {
               // $this->return_category_rozetka[] = $marketCat;

                $this->model_extension_feed_sm_addrozetka->addTableCategoryRozetka($marketCat,$language_cod);
            }
        }


        // Якщо ми не на останній сторінці - запускаємо ще раз функцію
        if($page < $output_decode['content']['_meta']['pageCount']){
        //if($page < 1){
          //  $this->getCategoryRozetka($user_token, $page + 1);
            $page_r['page'] = $page + 1;
            $page_r['totalCount'] =$output_decode['content']['_meta']['totalCount'];
        } else {
            $page_r =0;
        }


        return $page_r;


    }

/// генерация файла
/// генерация файла
/// генерация файла
/// генерация файла


    public function GenProductFeed($category_id,$rozetka_category_id,$cul_num,$options){

        $this->load->language('extension/feed/sm_addrozetka');

        // Змінна для повернення результату
        $return = array();

        // Змінна для створення помилки
        $error = '0';



        //////////////////////////////////////////// Глобальні налаштування   //////////////////////////////////////
        // Добавлять в выгрузку опции
        $option_setting = true;
        // додавати вробника в назву
        $option_manufacrurer_name = true;
        // додавати опцію в назву
        $option_option_name = true;
        /// додавати артикул в назву
        $option_article_name = true;
        // додавати модельв назву
        $option_model_name = true;
        // формировать название исключительно в соответствии с магазинов
        $option_product_name = false;

        // Змінна параметру "Тип"
        $sm_addrozetka_param_type = $this->config->get('sm_addrozetka_param_type');
        // Змінна параметру "Вид"
        $sm_addrozetka_param_view = $this->config->get('sm_addrozetka_param_view');
        // піввідношення мови розетки та сайту
        $sm_addrozetka_lang_ration = $this->config->get('sm_addrozetka_lang_ration');




            // Підключаємо модель модуля
           // $this->load->model('extension/feed/sm_addrozetka');
           $this->load->model('extension/feed/sm_addrozetka');

            // Підключаємо модель товару
            $this->load->model('catalog/product');

            $this->load->model('tool/image');



            // Масив для фільтру отримання товарів
            $filter = array();

            $sm_product_api = '';

            // Перебіраємо дані таблиці зв'язків для отримання товарів кожної вказаної категорії

                $limit = $this->config->get('sm_addrozetka_product_iter');
                $filter['filter_category_id']  = $category_id;
                $filter['start']  = ($cul_num >0)? $cul_num:0;
                $filter['limit']  = $limit;
                //додаємо в фильтр id групи покупців з налаштуванб модуля і в розрізі цієї групи отримуємо всі дані і ціну.
                $filter['filter_customer_group_id']  = $this->config->get('sm_addrozetka_customer_group');

                // Отримуємо товари категорії
                $products = $this->model_extension_feed_sm_addrozetka->getProducts($filter);

                //Змінна для зупинки скріпта
                $stop_row = 0;


                // Перебіраємо товари та заповнюємо змінну для надсилання по API
                foreach ($products as $key=>$product) {

                    // отримання назви та опису на інших мовах

                    if($this->config->get('sm_addrozetka_language_cod_array')){
                        foreach($this->config->get('sm_addrozetka_language_cod_array') as $language_cod_array) {

                          $result =   $this->model_extension_feed_sm_addrozetka->GetProductDescription($product['product_id'],$language_cod_array['language_id']);
                          if($result['name']){
                              $name_key = 'name_'.$language_cod_array['rozetka_code'];
                              $description_key = 'description_'.$language_cod_array['rozetka_code'];
                              $product[$name_key]= $result['name'];
                              $product[$description_key]= $result['description'];
                          }
                        }
                    }


                    // перевірка на наявність опцій
                    if ($option_setting && !empty($options['option_id'])) {
                        // Options

                        $product_options = $this->model_extension_feed_sm_addrozetka->getProductOptions($product['product_id'], $options['option_id']);
                        $product_options_all = array();


                        foreach ($product_options as $product_option) {

                            $product_option_value_data = array();

                            if (isset($product_option['product_option_value'])) {
                                foreach ($product_option['product_option_value'] as $product_option_value) {
                                    $product_option_value_data[] = array(
                                        'product_option_value_id' => $product_option_value['product_option_value_id'],
                                        'option_value_id' => $product_option_value['option_value_id'],
                                        'quantity' => $product_option_value['quantity'],
                                        'subtract' => $product_option_value['subtract'],
                                        'price' => $product_option_value['price'],
                                        'price_prefix' => $product_option_value['price_prefix'],
                                        'points' => $product_option_value['points'],
                                        'points_prefix' => $product_option_value['points_prefix'],
                                        'weight' => $product_option_value['weight'],
                                        'weight_prefix' => $product_option_value['weight_prefix']
                                    );
                                }
                            }

                            $product_options_all[] = array(
                                'product_option_id' => $product_option['product_option_id'],
                                'product_option_value' => $product_option_value_data,
                                'option_id' => $product_option['option_id'],
                                'name' => $product_option['name'],
                                'type' => $product_option['type'],
                                'value' => isset($product_option['value']) ? $product_option['value'] : '',
                                'required' => $product_option['required']
                            );
                        }
                    } else {
                        $product_options_all = false;
                    }

                    // Дістаємо дані стосовно зображень на товар
                    $product_images = $this->model_catalog_product->getProductImages($product["product_id"]);
                    $product_imes = $this->model_extension_feed_sm_addrozetka->getProductAttributes($product["product_id"]);

                    // Дізнаємось виробника товару
                    $manufacturer_info = $this->model_extension_feed_sm_addrozetka->getManufacturer($product["manufacturer_id"]);

                    //Дістаємо знижки для даного товару
                    $product_discounts = $this->model_extension_feed_sm_addrozetka->getProductDiscounts($product["product_id"]);


                    // якщо в налаштуваннях співвідношення категорій вказана опція то потрібно товари генерувати в розрізі цієї опції
                    if (!empty($options['option_id']) && $product_options_all) {

                        // проходоимо по  опції
                        foreach ($product_options_all as $product_option_value) {
                            // проходоимо по  значенню опції

                            // якщо кількість опцій менше або рівно нулю то товар в файл не тянемо


                            foreach ($product_option_value['product_option_value'] as $product_option_val) {

                                // вигружати товари лише з позитивним залишком
                                if ($product_option_val['quantity'] <= 0 && empty($options['get_product_quantity'])) {
                                    continue;
                                }

                                $option_value_query =   $this->model_extension_feed_sm_addrozetka->getOptionVal($product_option_val['product_option_value_id'],$product_option_value['product_option_id']);


                                    $option_price = 0;
                                    // Якщо кількість товару більше 0, то товар є в наявності
                                    if ($product_option_val['quantity'] > 0) {
                                        $sm_product_api .= '<offer id="' . $product["product_id"] . $product_option_value['option_id'] . $product_option_val['product_option_value_id'] . '" available="true">';
                                    } else { // Якщо ж кількість товару не більше 0 - товару немає в наявності
                                        $sm_product_api .= '<offer id="' . $product["product_id"] . $product_option_value['option_id'] . $product_option_val['product_option_value_id'] . '" available="false">';
                                    }
                                    //$sm_product_api .= '<url>' . HTTPS_SERVER . "product/product&product_id=" . $product['product_id']  . '</url>';
                                    //$sm_product_api .= '<url>' . $this->url->link('product/product', 'product_id=' . $product['product_id']) . '</url>';
                                    $sm_product_api .= '<url>' . HTTPS_CATALOG . 'index.php?route=product/product&amp;product_id=' . $product['product_id'] . '</url>';
                                    // формирование стоимости товара по опциям

                                    if ($product_option_value['type'] == 'select' || $product_option_value['type'] == 'radio' || $product_option_value['type'] == 'checkbox') {
                                        if ($product_option_val['price_prefix'] == '+') {
                                            $option_price += $product_option_val['price'];
                                        } elseif ($product_option_val['price_prefix'] == '-') {
                                            $option_price -= $product_option_val['price'];
                                        }
                                    }
                                    // Якщо на товар є знижка - ставимо цю знижку як ціну
                                    if ($product_discounts != array()) {
                                        $price = $product_discounts[0]['price'] + $option_price;
                                    } else {
                                        $price = $product['price'] + $option_price;
                                    }

                                        if ((float)$product['special'] ) {
                                            $special = $product['special'];
                                        } else {
                                            $special = false;
                                        }

                                        // якщо є знижка та в налаштуваннях вказано що її треба враховвувати
                                        if ((float)$product['special']  && $options['get_price_spesial'] ){
                                            /*якщо є націнка*/
                                            if ($options['markup']) {
                                                $price = $price + ($price * ($options['markup'] / 100));
                                                $special = $special + ($special * ($options['markup'] / 100));
                                            }

                                            $old_price =  str_replace(" ", "", $this->currency->format($price, 'UAH'));
                                            $price = str_replace(" ", "", $this->currency->format($special, 'UAH'));
                                            $price = strip_tags($price);
                                            $old_price = strip_tags($old_price);
                                        } else {


                                            /*якщо є націнка і її треба додавати до всіх*/
                                            if ($options['markup'] ){
                                                /* нацынку треба додавати до всіх*/
                                                if(empty($options['add_markup_action'])) {
                                                    $price = $price + ($price * ($options['markup'] / 100));
                                                } else {
                                                    /*націнка лише для акційних товарів*/
                                                    if( $special) {
                                                        $price = $price + ($price * ($options['markup'] / 100));
                                                    }
                                                }
                                            }
                                            $old_price = false;
                                            $price = str_replace(" ", "", $this->currency->format($price, 'UAH'));
                                            $price = strip_tags($price);

                                        }



                                if($old_price){

                                    $sm_product_api .= '<price_old>' . $old_price . '</price_old>';
                                    $sm_product_api .= '<price>' . $price . '</price>';

                                } else {

                                    $sm_product_api .= '<price>' . $price . '</price>';

                                }


                                    //  $sm_product_api .= '<price>' . round($product['price'])  . '</price>';
                                    $sm_product_api .= '<currencyId>UAH</currencyId>';


                                    $sm_product_api .= '<categoryId>' . $rozetka_category_id . '</categoryId>';
                                    // Якщо на товарі є зображення - пишемо його посилання
                                    if ($product['image'] != '') {
                                        $images = $this->model_tool_image->resize($product['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_height'));

                                        if ($this->config->get('sm_addrozetka_replace_img')) {
                                            $replace_img = explode(';', $this->config->get('sm_addrozetka_replace_img'));

                                            foreach ($replace_img as $replace) {
                                                $reps = explode('|', $replace);
                                                foreach ($reps as $rep) {
                                                    $search = (!$reps[0]) ? '' : $reps[0];
                                                    $replace = (!$reps[1]) ? '' : $reps[1];
                                                    $images = str_replace($search, $replace, $images);
                                                }
                                            }
                                        }

                                        $sm_product_api .= '<picture>' . $images . '</picture>';
                                    } else { // Якщо ж зображення немає, посилання не буде
                                        $sm_product_api .= '<picture></picture>';
                                    }

                                    // Якщо на товарі є додаткові зображення - записуємо їх
                                    if (!empty($product_images)) {
                                        $i = 0;
                                        foreach ($product_images as $product_image) {
                                            $images = $this->model_tool_image->resize($product_image['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_height'));

                                            if ($this->config->get('sm_addrozetka_replace_img')) {
                                                $replace_img = explode(';', $this->config->get('sm_addrozetka_replace_img'));

                                                foreach ($replace_img as $replace) {
                                                    $reps = explode('|', $replace);
                                                    foreach ($reps as $rep) {
                                                        $search = (!$reps[0]) ? '' : $reps[0];
                                                        $replace = (!$reps[1]) ? '' : $reps[1];
                                                        $images = str_replace($search, $replace, $images);
                                                    }
                                                }
                                            }
                                            if($i == 15) { break; }
                                            $sm_product_api .= '<picture>' . $images . '</picture>';
                                            $i++;
                                        }
                                    }
                                    if (!empty($manufacturer_info['name'])) {
                                        $sm_product_api .= '<vendor>' . $manufacturer_info['name'] . '</vendor>';
                                    }
                                  //  $sm_product_api .= '<stock_quantity>' . $product['quantity'] . '</stock_quantity>';
                                 // кількість беремо з опцій $product_option_val['quantity']
                                    $sm_product_api .= '<stock_quantity>' . $product_option_val['quantity']. '</stock_quantity>';


                                    // формуємо назву товару
                                    if ($options['option_product_name']) {
                                        $name = $product['name'];

                                        if(!empty($product['name_ua'])){
                                            $name_ua = $product['name_ua'];
                                        }

                                    } else {


                                        if (!empty($manufacturer_info['name'])) {
                                            $manufacturer = $manufacturer_info['name'];
                                        } else {
                                            $manufacturer = '';
                                        }

                                        /* Ручное создание названия товара */

                                        // отримуємо атрибут який налаштований в як тип товару в налаштуваннях


                                        foreach ($product_imes as $product_group_attr) {
                                            // Перебіраємо масив по кожному атрибуту
                                            foreach ($product_group_attr['attribute'] as $product_attr) {
                                                // Якщо attribute_id дорівнює змінній для параметру Тип з налаштувань модуля - беремо значення цього атрибуту в параметр Тип
                                                if ((int)$product_attr['attribute_id'] == (int)$sm_addrozetka_param_type) {
                                                    $type  = $product_attr['text'];


                                                }
                                            }
                                        }


                                        /* перевіряємо чи є в масці назви  атрибуту який треба підставляти*/
                                        if(strpos($options['description_name'],'{attr_') === 'false') {
                                        } else {

                                          // preg_replace('~[^0-9]+~','',$product['total'])
                                           $attr_id  =   preg_replace('~[^0-9]+~','',strtok(strstr($options['description_name'],'{attr_'), '}'));

                                           // Отримуэ значення атрибуту

                                         $attr_val =   $this->model_extension_feed_sm_addrozetka->getAttribytVal($attr_id,$product['product_id']);
                                         // якщо є змінна атрибут ід в назві то треба згенерувати текст який потім заміняти на значення
                                         $attr_val_search = '{attr_'.$attr_id.'}';
                                       }

                                        $attr_val = !empty($attr_val[0]['text'])?$attr_val[0]['text']:'';
                                        /*якщо є значення атрибуту то фраза яку замінюємо генерується з нього */
                                        $attr_val_search = !empty($attr_val_search)?$attr_val_search:'{attr_16}';
                                        $type = !empty($type)?$type:'';

                                        $search_data = array('{type}','{name}', '{option}', '{manufacturer}', '{sku}', '{model}',$attr_val_search);
                                        $replace_data = array($type, $product['name'], $option_value_query->row['name'], $manufacturer, $product['sku'], $product['model'],$attr_val);

                                        $name = str_replace($search_data, $replace_data, $options['description_name']);

                                        // Для Укр мовы
                                        if(!empty($product['name_ua'])){
                                            $replace_data_ua = array($type, $product['name_ua'], $option_value_query->row['name'], $manufacturer, $product['sku'], $product['model'],$attr_val);
                                            $name_ua = str_replace($search_data, $replace_data_ua, $options['description_name']);
                                        }


                                    }


                                    //В названии не допускается знак дефиса
                                if ($options['def_name']) {
                                    $name = str_replace('-', '_', $name);
                                    $name = strip_tags($name);
                                    $name = htmlspecialchars($name);

                                    if(!empty($name_ua)){
                                        $name_ua = str_replace('-', '_', $name_ua);
                                        $name_ua = strip_tags($name_ua);
                                        $name_ua = htmlspecialchars($name_ua);
                                    }
                                }


                                $sm_product_api .= '<name>' . $name . '</name>';
                                if(!empty($name_ua)) {
                                    $sm_product_api .= '<name_ua>' . $name_ua . '</name_ua>';
                                }
                                    $sm_product_api .= '<description><![CDATA[' . $product['description'] . ']]></description>';
                                if(!empty($product['description_ua'])) {
                                    $sm_product_api .= '<description_ua><![CDATA[' . $product['description_ua'] . ']]></description_ua>';
                                }
                                    // Перебіраємо масив атрибутів по групам атрибутів
                                    foreach ($product_imes as $product_group_attr) {
                                        // Перебіраємо масив по кожному атрибуту
                                        foreach ($product_group_attr['attribute'] as $product_attr) {
                                            // Якщо attribute_id дорівнює змінній для параметру Тип з налаштувань модуля - беремо значення цього атрибуту в параметр Тип
                                            if ((int)$product_attr['attribute_id'] == (int)$sm_addrozetka_param_type) {
                                                $sm_product_api .= '<param name="Тип">' .  htmlspecialchars(strip_tags($product_attr['text'])) . '</param>';


                                            }
                                            // Якщо attribute_id дорівнює змінній для параметру Вид з налаштувань модуля - беремо значення цього атрибуту в параметр Вид
                                            if ($product_attr['attribute_id'] == $sm_addrozetka_param_view) {
                                                $sm_product_api .= '<param name="Вид">' .  htmlspecialchars(strip_tags($product_attr['text'])) . '</param>';
                                            }
                                            // Якщо цей атрибут не дорівнює змінним Тип та Вид з налаштувань модуля - просто записуємо їх в параметри
                                            if ($product_attr['attribute_id'] != $sm_addrozetka_param_view and $product_attr['attribute_id'] != $sm_addrozetka_param_type) {
                                                $sm_product_api .= '<param name="' .  htmlspecialchars(strip_tags($product_attr['name'])) . '">' .  htmlspecialchars(strip_tags($product_attr['text'])) . '</param>';
                                            }
                                        }
                                    }

                                  //  $this->log->write(print_r($options,true));

                                    // если установлена опция добавлять опцию в атрибуты
                                    if (!empty($options['attr_def']) AND $options['attr_def'] == 1) {
                                        $opname = strip_tags($option_value_query->row['name']);
                                        $opname = htmlspecialchars($opname);
                                        $sm_product_api .= '<param name="' .  htmlspecialchars(strip_tags($product_option_value['name'])) . '">' . $opname . '</param>';
                                    }


                                // якщо є користувацькі атрибути


                                if($product['sm_rozetka_block']){
                                    $sm_rozetka_blocks = json_decode($product['sm_rozetka_block'],true);
                                    if(is_array($sm_rozetka_blocks) ) {
                                        foreach ($sm_rozetka_blocks as $sm_rozetka_block) {

                                            $sm_product_api .= '<' . $sm_rozetka_block['start'] . '>' . $sm_rozetka_block['value'] . '</' . $sm_rozetka_block['start'] . '>';

                                        }
                                    }

                                }

                                    $sm_product_api .= '</offer>';
                                    $stop_row++;

                            }
                        }


                } else {
                        // вигружати товари лише з позитивним залишком
                        if($product['quantity'] <= 0 && !empty($options['get_product_quantity'])) {
                            continue;
                        }
                        // Якщо кількість товару більше 0, то товар є в наявності
                        if ($product['quantity'] > 0) {
                            $sm_product_api .= '<offer id="' . $product["product_id"] . '" available="true">';
                        } else { // Якщо ж кількість товару не більше 0 - товару немає в наявності
                            $sm_product_api .= '<offer id="' . $product["product_id"] . '" available="false">';
                        }


                        $url =  HTTPS_CATALOG . 'index.php?route=product/product&product_id=' . $product['product_id'];
                        $url = htmlspecialchars($url );
                        $sm_product_api .= '<url>' . $url . '</url>';
                        // Якщо на товар є знижка - ставимо цю знижку як ціну
                        if ($product_discounts != array()) {
                            $price = $product_discounts[0]['price'];
                        } else {
                            $price = $product['price'];
                        }

                        if ((float)$product['special'] ) {
                            $special = $product['special'];
                        } else {
                            $special = false;
                        }

                        // якщо є знижка та в налаштуваннях вказано що її треба враховвувати
                        if ((float)$product['special']  && $options['get_price_spesial'] ){
                          /*якщо є націнка*/
                            if ($options['markup']) {
                                $price = $price + ($price * ($options['markup'] / 100));
                                $special = $special + ($special * ($options['markup'] / 100));
                            }

                            $old_price =  str_replace(" ", "", $this->currency->format($price, 'UAH'));
                            $price = str_replace(" ", "", $this->currency->format($special, 'UAH'));
                            $price = strip_tags($price);
                            $old_price = strip_tags($old_price);
                        } else {


                            /*якщо є націнка і її треба додавати до всіх*/
                            if ($options['markup'] ){
                                /* нацынку треба додавати до всіх*/
                                if(empty($options['add_markup_action'])) {
                                    $price = $price + ($price * ($options['markup'] / 100));
                                } else {
                                    /*націнка лише для акційних товарів*/
                                    if( $special) {
                                      $price = $price + ($price * ($options['markup'] / 100));
                                    }
                                }
                            }
                                $old_price = false;
                                $price = str_replace(" ", "", $this->currency->format($price, 'UAH'));
                            $price = strip_tags($price);

                        }

                        if($old_price){

                            $sm_product_api .= '<price_old>' . $old_price . '</price_old>';
                            $sm_product_api .= '<price>' . $price . '</price>';

                        } else {

                            $sm_product_api .= '<price>' . $price . '</price>';

                        }



                        $sm_product_api .= '<currencyId>UAH</currencyId>';


                        $sm_product_api .= '<categoryId>' . $rozetka_category_id . '</categoryId>';
                        // Якщо на товарі є зображення - пишемо його посилання
                        if ($product['image'] != '') {
                            $images = $this->model_tool_image->resize($product['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_height'));
                            if ($this->config->get('sm_addrozetka_replace_img')) {
                                $replace_img = explode(';', $this->config->get('sm_addrozetka_replace_img'));

                                foreach ($replace_img as $replace) {

                                    $reps = explode('|', $replace);

                                    $search = (empty($reps[0])) ? '' : $reps[0];
                                    $replace = (empty($reps[1])) ? '' : $reps[1];
                                    $images = str_replace($search, $replace, $images);

                                }
                            }

                            $sm_product_api .= '<picture>' . $images . '</picture>';
                        } else { // Якщо ж зображення немає, посилання не буде
                            $sm_product_api .= '<picture></picture>';
                        }

                        // Якщо на товарі є додаткові зображення - записуємо їх
                        if (!empty($product_images)) {
                            $i=0;
                            foreach ($product_images as $product_image) {
                                  $images = $this->model_tool_image->resize($product_image['image'], $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_width'), $this->config->get('theme_' . $this->config->get('config_theme') . '_image_popup_height'));

                                if ($this->config->get('sm_addrozetka_replace_img')) {
                                    $replace_img = explode(';', $this->config->get('sm_addrozetka_replace_img'));

                                    foreach ($replace_img as $replace) {
                                        $reps = explode('|', $replace);
                                        foreach ($reps as $rep) {
                                            $search = (empty($reps[0])) ? '' : $reps[0];
                                            $replace = (empty($reps[1])) ? '' : $reps[1];
                                            $images = str_replace($search, $replace, $images);
                                        }
                                    }
                                }
                                   if($i == 15){ break; }
                                $sm_product_api .= '<picture>' . $images . '</picture>';
                            $i++;
                            }
                        }
                        if (!empty($manufacturer_info['name'])) {
                            $sm_product_api .= '<vendor>' . $manufacturer_info['name'] . '</vendor>';
                        }
                        $sm_product_api .= '<stock_quantity>' . $product['quantity'] . '</stock_quantity>';

                        // формуємо назву товару
                        if ($options['option_product_name']) {
                            $name = $product['name'];
                            if(!empty($product['name_ua'])){
                                $name_ua = $product['name_ua'];
                            }
                        } else {

                            if (!empty($manufacturer_info['name'])) {
                                $manufacturer = $manufacturer_info['name'];
                            } else {
                                $manufacturer = '';
                            }


                            /* Ручное создание названия товара */
                            foreach ($product_imes as $product_group_attr) {
                                // Перебіраємо масив по кожному атрибуту
                                foreach ($product_group_attr['attribute'] as $product_attr) {
                                    // Якщо attribute_id дорівнює змінній для параметру Тип з налаштувань модуля - беремо значення цього атрибуту в параметр Тип
                                    if ((int)$product_attr['attribute_id'] == (int)$sm_addrozetka_param_type) {
                                        $type  = $product_attr['text'];


                                    }
                                }
                            }

                            //////
                            /* перевыряэмо чи є в масці назви шв атрибуту який треба підставляти*/

                            if(strpos($options['description_name'],'{attr_') === 'false') {
                            } else {


                                // preg_replace('~[^0-9]+~','',$product['total'])
                                $attr_id  =   preg_replace('~[^0-9]+~','',strtok(strstr($options['description_name'],'{attr_'), '}'));

                                // Отримуэ значення атрибуту

                                $attr_val =   $this->model_extension_feed_sm_addrozetka->getAttribytVal($attr_id,$product['product_id']);
                                // якщо є змінна атрибут ід в назві то треба згенерувати текст який потім заміняти на значення
                                $attr_val_search = '{attr_'.$attr_id.'}';
                            }

                            $attr_val = !empty($attr_val[0]['text'])?$attr_val[0]['text']:'';
                            /*якщо є значення атрибуту то фраза яку замінюємо генерується з нього */
                            $attr_val_search = !empty($attr_val_search)?$attr_val_search:'{attr_16}';
                            $type = !empty($type)?$type:'';

                            $search_data = array('{type}','{name}', '{option}', '{manufacturer}', '{sku}', '{model}',$attr_val_search);


                            $replace_data = array($type, $product['name'], '', $manufacturer, $product['sku'], $product['model'],$attr_val);

                            $name = str_replace($search_data, $replace_data, $options['description_name']);
                            // Для Укр мовы
                            if(!empty($product['name_ua'])){
                                $replace_data_ua = array($type, $product['name_ua'], '', $manufacturer, $product['sku'], $product['model'],$attr_val);
                                $name_ua = str_replace($search_data, $replace_data_ua, $options['description_name']);
                            }


                        }

                        //В названии не допускается знак дефиса

                        if ($options['def_name']) {
                            $name = str_replace('-', '_', $name);

                            $name = strip_tags($name);
                            $name = htmlspecialchars($name);
                            if(!empty( $name_ua)){
                                $name_ua = str_replace('-', '_', $name_ua);

                                $name_ua = strip_tags($name_ua);
                                $name_ua = htmlspecialchars($name_ua);

                            }

                        }
                      //  $this->log->write('---------------$name ---------------');
                      //  $this->log->write($name);

                        $sm_product_api .= '<name>' . $name . '</name>';
                        if(!empty($name_ua)){
                            $sm_product_api .= '<name_ua>' . $name_ua . '</name_ua>';
                        }
                        $sm_product_api .= '<description><![CDATA[' . $product['description'] . ']]></description>';
                        if(!empty($product['description_ua'])){
                            $sm_product_api .= '<description_ua><![CDATA[' . $product['description_ua'] . ']]></description_ua>';
                        }

                        // Перебіраємо масив атрибутів по групам атрибутів
                        foreach ($product_imes as $product_group_attr) {
                            // Перебіраємо масив по кожному атрибуту
                            foreach ($product_group_attr['attribute'] as $product_attr) {
                                // Якщо attribute_id дорівнює змінній для параметру Тип з налаштувань модуля - беремо значення цього атрибуту в параметр Тип
                                if ((int)$product_attr['attribute_id'] == (int)$sm_addrozetka_param_type) {
                                    $sm_product_api .= '<param name="Тип">' .  htmlspecialchars(strip_tags($product_attr['text'])) . '</param>';
                                }
                                // Якщо attribute_id дорівнює змінній для параметру Вид з налаштувань модуля - беремо значення цього атрибуту в параметр Вид
                                if ($product_attr['attribute_id'] == $sm_addrozetka_param_view) {
                                    $sm_product_api .= '<param name="Вид">' .  htmlspecialchars(strip_tags($product_attr['text'] )). '</param>';
                                }
                                // Якщо цей атрибут не дорівнює змінним Тип та Вид з налаштувань модуля - просто записуємо їх в параметри
                                if ($product_attr['attribute_id'] != $sm_addrozetka_param_view and $product_attr['attribute_id'] != $sm_addrozetka_param_type) {
                                    $sm_product_api .= '<param name="' .  htmlspecialchars(strip_tags($product_attr['name'])) . '">' .  htmlspecialchars(strip_tags($product_attr['text'])) . '</param>';
                                }
                            }
                        }

                        // якщо є користувацькі атрибути


                        if($product['sm_rozetka_block']){
                            $sm_rozetka_blocks = json_decode($product['sm_rozetka_block'],true);
                            if(is_array($sm_rozetka_blocks) ) {
                                foreach ($sm_rozetka_blocks as $sm_rozetka_block) {

                                    $sm_product_api .= '<' . $sm_rozetka_block['start'] . '>' . $sm_rozetka_block['value'] . '</' . $sm_rozetka_block['start'] . '>';

                                }
                            }

                        }
                        $sm_product_api .= '</offer>';
                        $stop_row++;

                }
            }




        if($error != '0'){
            $return = $error;

        }else{
            $return = $sm_product_api;
        }
        return $return;



    }


    function getSmCategoryRozetkaForming($category_id){

        // Дістаємо дані категорії яка прийшла (повинна прийти найнижча категорія)
        $info_category_rozetka = $this->model_extension_feed_sm_addrozetka->getOneCategoryRozetka($category_id);
        // Якщо такої категорії ще немає в масиві категорій - додаємо її
        if(!isset($this->category_rozetka[$category_id])){
            $this->category_rozetka[$category_id] = $info_category_rozetka;
        }


        // Якщо є дані категорії і є батьківська категорія
        if(!empty($info_category_rozetka)){
            if((int)$info_category_rozetka['parent_id'] != 0){
                // Викликаємо цю ж функцію ще раз, передаючи в неї parent_id
                $this->getSmCategoryRozetkaForming($info_category_rozetka['parent_id']);
            }
        }
        // Повертаємо масив з даними по кожній категорії з її батькіськими категоріями (тобто ієрархію усіх категорій які прийшли)
        return $this->category_rozetka;
    }

    private function StartGenFeed () {


        $this->load->language('extension/feed/sm_addrozetka');

        // Змінна для повернення результату
        $return = array();

        // Змінна назви магазину
        $sm_addrozetka_name_shop = $this->config->get('sm_addrozetka_name_shop');
        // Змінна назви компанії
        $sm_addrozetka_name_company = $this->config->get('sm_addrozetka_name_company');

            // Підключаємо модель модуля
            $this->load->model('extension/feed/sm_addrozetka');

            // Підключаємо модель виробників
            $this->load->model('catalog/manufacturer');

            // Підключаємо модель валют
            $this->load->model('localisation/currency');



            // Масив для фільтру отримання товарів
            $filter = array();
        $sm_product_api = '';


            // Дістаємо всі валюти сайту
            $currencies = $this->model_localisation_currency->getCurrencies();

            // Змінна для надсилання по API
        /*$sm_product_api = '<?xml version="1.0" encoding="UTF-8"?>';*/
           $sm_product_api .= '<!DOCTYPE yml_catalog SYSTEM "shops.dtd">';
            $sm_product_api .= '<yml_catalog date="' . date("Y-m-d H:i") . '">';
            $sm_product_api .= '<shop>';
            if(isset($sm_addrozetka_name_shop) and !empty($sm_addrozetka_name_shop)){
                $sm_product_api .= '<name>' . $sm_addrozetka_name_shop . '</name>';
            }else{
                $sm_product_api .= '<name>' . $this->config->get('config_name') . '</name>';
            }
            if(isset($sm_addrozetka_name_company) and !empty($sm_addrozetka_name_company)){
                $sm_product_api .= '<company>' . $sm_addrozetka_name_company . '</company>';
            }else{
                $sm_product_api .= '<company>' . $this->config->get('config_owner') . '</company>';
            }

            $sm_product_api .= '<url>' . HTTPS_CATALOG . '</url>';
            $sm_product_api .= '<currencies>';
            // Перебіраємо валюти
            foreach($currencies as $currency){
                // Якщо валюта ввімкнена
                if($currency['status'] == 1){
                    // Якщо дана валюта - гривня
                    if($currency['code'] == 'UAH'){
                        $sm_product_api .= '<currency id="UAH" rate="1"/>';
                    }else{ // Якщо це не гривня, додаємо також валюту, і rate записуємо як currency_id+1, щоб не було ні в якої валюти 1, тому що 1 повинна бути в гривні
                        $sm_product_api .= '<currency id="' . $currency['code'] . '" rate="' . ($currency['currency_id'] + 1) . '"/>';
                    }
                }
            }
            $sm_product_api .= '</currencies>';

// СТАРТ ЗАПИСУ КАТЕГОРІЙ
            // Дістаємо інформацію з таблиці зв'язків
            $info_connections = $this->model_extension_feed_sm_addrozetka->getTableConnetion();

            // Масив для отримання категорій Розетки із зв'язків
            $categories_rozetka = array();

            // Перебіраємо дані таблиці зв'язків і формуємо масив категорій Розетки
            foreach($info_connections as $info_connection){
                $categories_rozetka = $this->getSmCategoryRozetkaForming($info_connection['rozetka_category_id']);
            }

         //
            /*echo '<pre>';
            print_r($categories_rozetka);
            echo '</pre>';*/


            $sm_product_api .= '<categories>';
                if($categories_rozetka) {

                    // Перебіраємо масив категорій Розетки і записуємо їх в XML
                    foreach ($categories_rozetka as $category_rozetka) {
                        // Якщо це не дочірній елемент - це одна із головних категорій
                        if(!empty($category_rozetka)){

                            if ($category_rozetka['parent_id'] == 0) {
                                $sm_product_api .= '<category id="' . $category_rozetka["category_id"] . '">' . $category_rozetka["name"] . '</category>';
                            } else { // Якщо ж це дочірній елемент, записуємо його батькіський елемент для створення ієрархії
                                $sm_product_api .= '<category id="' . $category_rozetka["category_id"] . '" parentId="' . $category_rozetka["parent_id"] . '">' . $category_rozetka["name"] . '</category>';
                            }
                        }
                    }
                }

            $sm_product_api .= '</categories>';
// ЕНД ЗАПИСУ КАТЕГОРІЙ

           $sm_product_api .= '<offers>';
        /*     $sm_product_api .= '</offers>';
            $sm_product_api .= '</shop>';
            $sm_product_api .= '</yml_catalog>';*/

        return $sm_product_api;
    }


    public function genintofile($categories = Array(), $count=0){
        $limit = $this->config->get('sm_addrozetka_product_iter');
        if ($this->request->server['REQUEST_METHOD'] == 'POST'){
            $count =  $this->request->post['count'];
            $categories = (isset($this->request->post['categories']))?$this->request->post['categories']:false;
        }
        // якщо категорій немає
        if( $count == 0) {
            $my_file = '../smfeed/file.txt';
            $handle = fopen($my_file, 'w') or die('Cannot open file:  ' . $my_file); //implicitly creates file$my_file = 'file.txt';
            $result = $this->StartGenFeed();
            file_put_contents('../smfeed/file.txt', PHP_EOL . $result, FILE_APPEND);

            // отримуємо масив категорій
            $this->load->model('extension/feed/sm_addrozetka');
            // Дістаємо інформацію з таблиці зв'язків

            $info_connections = $this->model_extension_feed_sm_addrozetka->getTableConnetion();

            // формуємо масив з катогорій та кількістю товарів
            // Якщо існує змінна для статусу товарів
            if (isset($sm_addrozetka_product_status)) {
                // Якщо змінна для статусу == ввімкнено
                if ($sm_addrozetka_product_status == 1) {
                    $filter['filter_status'] = 1;
                    // Якщо змінна для статусу == вимкнено
                } elseif ($sm_addrozetka_product_status == 2) {
                    $filter['filter_status'] = 0;
                    // Якщо змінна для статусу == ввімкнено і вимкнено - то фільтр по статусу ставити не потрібно
                } elseif ($sm_addrozetka_product_status == 3) {
                    // Просто нічого не робимо :)
                }
            }
            $categories = Array();
            if($info_connections) {

                foreach ($info_connections as $info_connection) {
                    $filter['filter_category_id'] = $info_connection['category_id'];
                    // Отримуємо товари категорії
                    $products_total = $this->model_extension_feed_sm_addrozetka->getTotalProducts($filter);

                    $categories[] = Array('category_id' => $info_connection['category_id'],
                        'options' => $info_connection['options'],
                        'product_total' => $products_total,
                        'rozetka_category_id' => $info_connection['rozetka_category_id'],
                        'cul_num' => 0);
                }
            }

          //  echo '2222';
            $success_json = Array( 'categories' => $categories, 'count' => 1);
            $this->response->setOutput(json_encode($success_json));
            // exit;
        } else {

// якщо категорія є
            if ($categories) {

                // додаэмо товари
                // якщо всі товари по категорії вже вивантажені
                if ($categories[0]['cul_num'] == $categories[0]['product_total']) {
                    //видаляємо з масиву категорій категорію по якій всі товари вивантажені
                    unset($categories[0]);

                    // переназначаємо ключі масиву щоб масив з ключем 1 взяв ключ 0
                    $categories = array_merge($categories);

                    // якщо ще є категорії
                    if (isset($categories[0])) {
                        //      echo '-111-';
                        // визиваємо функцію формквання товарі але вже по іншій категорії
                        // $this->genintofile($categories, $count = 1);
                        $success_json = Array('categories' => $categories, 'count' => 1);
                        $this->response->setOutput(json_encode($success_json));
                    } else {

                        $sm_product_api = '</offers>';
                        $sm_product_api .= '</shop>';
                        $sm_product_api .= '</yml_catalog>';
                        $my_file = '../smfeed/file.txt';
                        $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file); //implicitly creates file$my_file = 'file.txt';
                        fwrite($handle, $sm_product_api);
                        fclose($handle);
                        //$success_json = Array('categories' => '', 'count' => 1);
                        $success_json = 'finish';
                        // на базі текстового файла робимо xml
                        $this->genXml();
                        //    echo '123';
                        $this->response->setOutput(json_encode($success_json));
                    }


                } else {
                     //   echo '-3333 если категория уже обрабатывалась но есть еще товары -';
                    // якщо товари ще є то дістаємо наступні 10 товарів


                    $res = $this->GenProductFeed($categories[0]['category_id'], $categories[0]['rozetka_category_id'], $categories[0]['cul_num'],$categories[0]['options']);




                    // записуємо інформацію в файл
                    $my_file = '../smfeed/file.txt';
                    $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file); //implicitly creates file$my_file = 'file.txt';
                    fwrite($handle, $res);
                    fclose($handle);

                    // якщо кількість товарів в каегорії менша або рівна кількості вивантажених товарів за всі ітерації
                    if ($categories[0]['product_total'] <= $categories[0]['cul_num'] + $limit) {
                        //   echo '-44444-';
                        // перезаписуємо масив з категоріями , а саме змінну з номером останнього вивантаженого товару
                        unset($categories[0]);
                        // переназначаємо ключі масиву щоб масив з ключем 1 взяв ключ 0
                        $categories = array_merge($categories);



                        // повертаємо новий масив без категорії по якій всі товари вже вивантажені
                        $success_json = Array('categories' => $categories, 'count' => 1);

                    } else {
                        //echo '-5555-';
                        //    //змінюємо кількість вже вивантажених товарі в категорії
                        $categories[0]['cul_num'] = $categories[0]['cul_num'] + $limit;
                        $success_json = Array('categories' => $categories, 'count' => 1);
                    }
                    //   echo 'respons';
                    $this->response->setOutput(json_encode($success_json));
                }
            } else {
              //  echo '-11111-';
                // закриваэмо файл тегом xml
                $sm_product_api = '</offers>';
                $sm_product_api .= '</shop>';
                $sm_product_api .= '</yml_catalog>';
                $my_file = '../smfeed/file.txt';
                $handle = fopen($my_file, 'a') or die('Cannot open file:  ' . $my_file); //implicitly creates file$my_file = 'file.txt';
                fwrite($handle, $sm_product_api);
                fclose($handle);
                //  $success_json = Array('categories' => '');
                // на базы текстового файла робимо xml
                $this->genXml();
                $success_json = 'finish';
                $this->response->setOutput(json_encode($success_json));
            }
        }
    }

    function genXml () {
        $sxe =  file_get_contents('../smfeed/file.txt',true);
       // $sxe = simplexml_load_string($sxe);
        $sxe = simplexml_load_string($sxe, 'SimpleXMLElement', LIBXML_COMPACT | LIBXML_PARSEHUGE);
        if ($sxe === false) {
            echo 'Error while parsing the document';
            exit;
        }
        $dom_sxe = dom_import_simplexml($sxe);
        if (!$dom_sxe) {
            echo 'Error while converting XML';
            exit;
        }
        $dom = new DOMDocument('1.0');
        $dom->encoding = 'UTF-8';
        $dom_sxe = $dom->importNode($dom_sxe, true);
        $dom_sxe = $dom->appendChild($dom_sxe);
        $dom->save('../smfeed/file.xml');
    }

    function GetOptionByProduct ($product_id) {

    }

    public function getInfoFileProductsOnRozetka(){
       // $auth =  $this->Auth($this->config->get('sm_addrozetka_auth_username'),$this->config->get('sm_addrozetka_auth_pass'));

        $sm_addrozetka_auth_username = $this->config->get('sm_addrozetka_auth_username');
        // Згідно документації - пароль повинен бути в base64
        $sm_addrozetka_auth_pass = base64_encode($this->config->get('sm_addrozetka_auth_pass'));

        $auth =  $this->Auth($sm_addrozetka_auth_username, $sm_addrozetka_auth_pass);


        if(!empty($auth) and isset($auth['errors'])){

            $error = $this->language->get('error_api_rozetka') . ' ' . $auth['errors']['message'];
        } else {

            // запустити формування файлу



            $marketId = $auth['content']['market']['id'];

            $url = "https://api-seller.rozetka.com.ua/items/get-export-data?marketId=" . $marketId;

            $headers = array(
                'Authorization:' . $auth['content']['access_token'],
                // 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')
            );

            $ch = curl_init();
            //curl_setopt($ch, CURLOPT_POST, 1);
            //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
            curl_setopt($ch, CURLOPT_HEADER, 0);
            //curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json', 'Authorization: Bearer ' . $user_token, 'currentPage: 2'));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json','Authorization: Bearer ' . $auth['content']['access_token'], 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')));
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_ENCODING , "gzip");
            $output = curl_exec($ch);

            curl_close($ch);
            // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
            $output_decode = json_decode($output,true);

           // $this->log->write('інформаця про фал товарів на розетці');
           // $this->log->write($output_decode);
            //print_r($output_decode);
              //якщо файл експорту не створено
            if($output_decode['success']==1 && !$output_decode['content']['created_export_file'] ) {
              $this->CreateFileProductsOnRozetka($auth['content']['access_token'],$marketId);
            } else {
                $this->getProductFile($auth['content']['access_token'],$marketId);
            }

            // Перебіраємо отримані категорії і додаємо їх в масив, для повернення категорій
            if(!empty($output_decode['content']['marketCategorys'])) {

            }
        }
    }
    private function CreateFileProductsOnRozetka($access_token,$marketId){

            // запустити формування файлу

            $url = "https://api-seller.rozetka.com.ua/items/create-export-file?marketId=" . $marketId;

            $headers = array(
                'Authorization: Bearer ' . $access_token,
                // 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')
            );

            $ch = curl_init();
            //curl_setopt($ch, CURLOPT_POST, 1);
            //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
            curl_setopt($ch, CURLOPT_HEADER, 0);
            //curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json', 'Authorization: Bearer ' . $user_token, 'currentPage: 2'));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json','Authorization: Bearer ' . $access_token, 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')));
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_ENCODING , "gzip");
            $output = curl_exec($ch);
            curl_close($ch);
            // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
            $output_decode = json_decode($output,true);

          //  $this->log->write('cтворення  фал товарів на розетці');
          //  $this->log->write($output_decode);
            //print_r($output);
            // Перебіраємо отримані категорії і додаємо їх в масив, для повернення категорій
            if(!empty($output_decode['content']['marketCategorys'])) {

            }




    }
     public function getProductFile ($access_token,$marketId){


             // запустити формування файлу

             $url = "https://api-seller.rozetka.com.ua/items/download-export-file?marketId=" . $marketId;

             $headers = array(
                 'Authorization: Bearer ' . $access_token,
                // 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')
             );

             $ch = curl_init();
             //curl_setopt($ch, CURLOPT_POST, 1);
             //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
             curl_setopt($ch, CURLOPT_HEADER, 0);
             //curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json', 'Authorization: Bearer ' . $user_token, 'currentPage: 2'));
             curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json','Authorization: Bearer ' . $access_token, 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')));
             curl_setopt($ch, CURLOPT_URL, $url);
             curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
             curl_setopt($ch, CURLOPT_ENCODING , "gzip");
             $output = curl_exec($ch);
             curl_close($ch);
             $file="test.xls";
             echo $file;
         file_put_contents($file, $output);


             // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
             $output_decode = json_decode($output,true);

          //   $this->log->write('отримуємо фал товари з розетки');
         //    $this->log->write($output_decode);
           //  print_r($output);
             // Перебіраємо отримані категорії і додаємо їх в масив, для повернення категорій
             if(!empty($output_decode['content']['marketCategorys'])) {

             }


     }

     public function test(){
         $sm_addrozetka_auth_username = $this->config->get('sm_addrozetka_auth_username');
         // Згідно документації - пароль повинен бути в base64
         $sm_addrozetka_auth_pass = base64_encode($this->config->get('sm_addrozetka_auth_pass'));

         $auth =  $this->Auth($sm_addrozetka_auth_username, $sm_addrozetka_auth_pass);


         if(!empty($auth) and isset($auth['errors'])){

             $error = $this->language->get('error_api_rozetka') . ' ' . $auth['errors']['message'];
         } else {

             // запустити формування файлу



            // $marketId = $auth['content']['market']['id'];

             $url = "https://api-seller.rozetka.com.ua/items/counts";

             $headers = array(
                 'Authorization:' . $auth['content']['access_token'],
                 // 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')
             );

             $ch = curl_init();
             //curl_setopt($ch, CURLOPT_POST, 1);
             //curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($json_value));
             curl_setopt($ch, CURLOPT_HEADER, 0);
             //curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json', 'Authorization: Bearer ' . $user_token, 'currentPage: 2'));
             curl_setopt($ch, CURLOPT_HTTPHEADER, array('Accept: application/json', 'Content-Type: application/json','Authorization: Bearer ' . $auth['content']['access_token'], 'Content-Language:'.$this->config->get('sm_addrozetka_language_cod')));
             curl_setopt($ch, CURLOPT_URL, $url);
             curl_setopt($ch,CURLOPT_RETURNTRANSFER, 1);
             curl_setopt($ch, CURLOPT_ENCODING , "gzip");
             $output = curl_exec($ch);

             curl_close($ch);
             // Декодуємо отриманий результат і  записуємо його в масив за допомогою "true", тому що, якщо його не ставити, то буде об'єкт
             $output_decode = json_decode($output,true);

             print_r($output_decode);

             // Перебіраємо отримані категорії і додаємо їх в масив, для повернення категорій
             if(!empty($output_decode['content']['marketCategorys'])) {

             }
         }
     }
    function Export_Database()
    {
        $this->load->model('extension/feed/sm_addrozetka');

        if ($this->user->hasPermission('modify', 'extension/feed/sm_addrozetka')) {

            $this->response->addheader('Pragma: public');
            $this->response->addheader('Expires: 0');
            $this->response->addheader('Content-Description: File Transfer');
            $this->response->addheader('Content-Type: application/octet-stream');
            $this->response->addheader('Content-Disposition: attachment; filename="SM_rozetka_settings_' . date('Y-m-d_H-i-s', time()) . '_backup.sql"');
            $this->response->addheader('Content-Transfer-Encoding: binary');

            $this->load->model('tool/backup');
            $tabls[] = array('table' => DB_PREFIX.'sm_addrozetka_category_connection');
            $tabls[] = array('code' => 'sm_addrozetka',
                'table' =>  DB_PREFIX.'setting'
            );

            $this->response->setOutput($this->model_extension_feed_sm_addrozetka->backup($tabls));

        } else {

            $this->session->data['error'] = $this->language->get('error_permission');

            $this->response->redirect($this->url->link('extension/feed/sm_addrozetka', 'token=' . $this->session->data['token'], true));
        }

    }
    public function GetProductOptions(){

        $data = '';
        if ($this->request->server['REQUEST_METHOD'] == 'POST') {
           $connection_row = $this->request->post['connection_row'];
            // Список опцій
            $this->load->model('catalog/option');
            $filter_data_option = array(
                'sort'  =>  'od.name',
                'order' => 'ASC',
                'start' => 0,
                'limit' => 99999
            );
            $options = $this->model_catalog_option->getOptions($filter_data_option);
            foreach($options as $option){
                $data .= " <div class='checkbox'>" ;
                $data .= '<label><input type="checkbox" name="sm_connection['.$connection_row.'][options][option_id][]" value="'.$option['option_id'].'"/>'.$option['name'].'</label>';

                $data .= "</div>";
            }

        } else {
            $data = '';
        }





        $this->response->addHeader('Content-Type: application/json');       

        $this->response->setOutput(json_encode($data));
    }

}