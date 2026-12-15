<?php

class ControllerExtensionFeedSmaddrozetka extends Controller {

    private $category_rozetka = array();


    public function index(){
        // Змінна назви магазину
        $sm_addrozetka_name_shop = $this->config->get('sm_addrozetka_name_shop');
        // Змінна назви компанії
        $sm_addrozetka_name_company = $this->config->get('sm_addrozetka_name_company');
        // Підключаємо модель модуля
        $this->load->model('extension/feed/sm_addrozetka');
        // Змінна для створення помилки
        $error = '0';
        // Змінна параметру "Тип"
        $sm_addrozetka_param_type = $this->config->get('sm_addrozetka_param_type');
        // Змінна параметру "Вид"
        $sm_addrozetka_param_view = $this->config->get('sm_addrozetka_param_view');

        // Добавлять в выгрузку опции
        $option_setting = true;
        // Підключаємо модель модуля
        $this->load->model('extension/feed/sm_addrozetka');

        // Підключаємо модель виробників
        $this->load->model('catalog/manufacturer');

        // Підключаємо модель валют
        $this->load->model('localisation/currency');
        // Підключаємо модель товару
        $this->load->model('catalog/product');

        $this->load->model('tool/image');

        // Дістаємо всі валюти сайту
        $currencies = $this->model_localisation_currency->getCurrencies();



        // Змінна для надсилання по API
        $sm_product_api = '<?xml version="1.0" encoding="UTF-8"?>';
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

        $sm_product_api .= '<url>' . HTTPS_SERVER . '</url>';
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


        $sm_product_api .= '<categories>';
        if($categories_rozetka) {

            // Перебіраємо масив категорій Розетки і записуємо їх в XML
            foreach ($categories_rozetka as $key=> $category_rozetka) {



                // Якщо це не дочірній елемент - це одна із головних категорій
                if(!empty($category_rozetka)){

                  if(!empty($category_rozetka)){


                          if ($category_rozetka['parent_id'] == 0) {
                              $sm_product_api .= '<category id="' . $category_rozetka["category_id"] . '">' . $category_rozetka["name"] . '</category>';
                          } else { // Якщо ж це дочірній елемент, записуємо його батькіський елемент для створення ієрархії
                              $sm_product_api .= '<category id="' . $category_rozetka["category_id"] . '" parentId="' . $category_rozetka["parent_id"] . '">' . $category_rozetka["name"] . '</category>';
                          }


                  }
                }

            }
        }




        $sm_product_api .= '</categories>';
// ЕНД ЗАПИСУ КАТЕГОРІЙ

// Початок формування товарів
        $sm_product_api .= '<offers>';

        $categories = Array();
    /*якщо є категорії для вивантаження*/
        if($info_connections) {

            foreach ($info_connections as $info_connection) {
                $filter['filter_category_id'] = $info_connection['category_id'];
                // Отримуємо товари категорії
             //   $products_total = $this->model_extension_feed_sm_addrozetka->getTotalProducts($filter);
            /*формцэмо масив з данними по категорыям ы кылькосты товарыв в них*/
                $categories[] = Array('category_id' => $info_connection['category_id'],
                    'options' => $info_connection['options'],
               //     'product_total' => $products_total,
                    'rozetka_category_id' => $info_connection['rozetka_category_id'],
                    'cul_num' => 0);
            }

            /*налаштування для отримання товарыв*/
            $limit = $this->config->get('sm_addrozetka_product_iter');
            //додаємо в фильтр id групи покупців з налаштуванб модуля і в розрізі цієї групи отримуємо всі дані і ціну.
            $filter['filter_customer_group_id']  = $this->config->get('sm_addrozetka_customer_group');
            $filter['start']  = 0;
            $filter['limit']  = 999999;
            /*перебіраємо всі категоріїї*/

            foreach($categories as $category){
                $filter['filter_category_id']  = $category['category_id'];
                // Отримуємо товари категорії
                $products = $this->model_extension_feed_sm_addrozetka->getProducts($filter);

                // Перебіраємо товари та заповнюємо змінну для надсилання по API
                foreach ($products as $product) {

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

                    if ($option_setting && !empty($category['options']['option_id'])) {
                        // Options

                        $product_options = $this->model_extension_feed_sm_addrozetka->getProductOptions($product['product_id'], $category['options']['option_id']);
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
                    $product_discounts = $this->model_catalog_product->getProductDiscounts($product["product_id"]);


                    // якщо в налаштуваннях співвідношення категорій вказана опція то потрібно товари генерувати в розрізі цієї опції
                    if (!empty($category['options']['option_id']) && $category['options']['option_id'] != 0 && $product_options_all) {

                        // проходоимо по  опції
                        foreach ($product_options_all as $product_option_value) {
                            // проходоимо по  значенню опції

                            // якщо кількість опцій менше або рівно нулю то товар в файл не тянемо


                            foreach ($product_option_value['product_option_value'] as $product_option_val) {

                                // вигружати товари лише з позитивним залишком
                                if ($product_option_val['quantity'] <= 0 && empty($category['options']['get_product_quantity'])) {
                                    continue;
                                }
                                $option_value_query = $this->db->query("SELECT pov.option_value_id, pov.quantity, pov.subtract, pov.price, pov.price_prefix, pov.points, pov.points_prefix, pov.weight, pov.weight_prefix, ovd.name FROM " . DB_PREFIX . "product_option_value pov LEFT JOIN " . DB_PREFIX . "option_value_description ovd ON (pov.option_value_id = ovd.option_value_id) WHERE pov.product_option_value_id = '" . (int)$product_option_val['product_option_value_id'] . "' AND pov.product_option_id = '" . (int)$product_option_value['product_option_id'] . "' AND ovd.language_id = '" . (int)$this->config->get('config_language_id') . "'");


                                $option_price = 0;
                                // Якщо кількість товару більше 0, то товар є в наявності
                                if ($product_option_val['quantity'] > 0) {
                                    $sm_product_api .= '<offer id="' . $product["product_id"] . $product_option_value['option_id'] . $product_option_val['product_option_value_id'] . '" available="true">';
                                } else { // Якщо ж кількість товару не більше 0 - товару немає в наявності
                                    $sm_product_api .= '<offer id="' . $product["product_id"] . $product_option_value['option_id'] . $product_option_val['product_option_value_id'] . '" available="false">';
                                }
                                $url =  $this->url->link('product/product', 'product_id=' . $product['product_id'] );
                                $url = htmlspecialchars($url);
                                $sm_product_api .= '<url>' . $url . '</url>';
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
                                if ((float)$product['special']  && $category['options']['get_price_spesial'] ){
                                    /*якщо є націнка*/
                                    if ($category['options']['markup']) {
                                        $price = $price + ($price * ($category['options']['markup'] / 100));
                                        $special = $special + ($special * ($category['options']['markup'] / 100));
                                    }

                                    $old_price =  str_replace(" ", "", $this->currency->format($price, 'UAH'));
                                    $price = str_replace(" ", "", $this->currency->format($special, 'UAH'));
                                    $price = strip_tags($price);
                                    $old_price = strip_tags($old_price);
                                } else {


                                    /*якщо є націнка і її треба додавати до всіх*/
                                    if ($category['options']['markup'] ){
                                        /* нацынку треба додавати до всіх*/
                                        if(empty($category['options']['add_markup_action'])) {
                                            $price = $price + ($price * ($category['options']['markup'] / 100));
                                        } else {
                                            /*націнка лише для акційних товарів*/
                                            if( $special) {
                                                $price = $price + ($price * ($category['options']['markup'] / 100));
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


                                $sm_product_api .= '<categoryId>' . $category['rozetka_category_id'] . '</categoryId>';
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
                                    $i=0;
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
                                          if($i==15){ break; }
                                        $sm_product_api .= '<picture>' . $images . '</picture>';
                                 $i++;
                                    }
                                }
                                if (!empty($manufacturer_info['name'])) {
                                    $sm_product_api .= '<vendor>' . $manufacturer_info['name'] . '</vendor>';
                                }
                                $sm_product_api .= '<stock_quantity>' . $product_option_val['quantity'] . '</stock_quantity>';


                                // формуємо назву товару
                                if ($category['options']['option_product_name']) {
                                    $name = $product['name'];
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


                                    /* перевыряэмо чи є в масці назви шв атрибуту який треба підставляти*/
                                    if(strpos($category['options']['description_name'],'{attr_') === 'false') {
                                    } else {

                                        // preg_replace('~[^0-9]+~','',$product['total'])
                                        $attr_id  =   preg_replace('~[^0-9]+~','',strtok(strstr($category['options']['description_name'],'{attr_'), '}'));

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

                                    $name = str_replace($search_data, $replace_data, $category['options']['description_name']);


                                    // Для Укр мовы
                                    if(!empty($product['name_ua'])){
                                        $replace_data_ua = array($type, $product['name_ua'], $option_value_query->row['name'], $manufacturer, $product['sku'], $product['model'],$attr_val);
                                        $name_ua = str_replace($search_data, $replace_data_ua,  $category['options']['description_name']);
                                    }

                                }


                                //В названии не допускается знак дефиса
                                if ($category['options']['def_name']) {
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
                                            $sm_product_api .= '<param name="Тип">' . $product_attr['text'] . '</param>';


                                        }
                                        // Якщо attribute_id дорівнює змінній для параметру Вид з налаштувань модуля - беремо значення цього атрибуту в параметр Вид
                                        if ($product_attr['attribute_id'] == $sm_addrozetka_param_view) {
                                            $sm_product_api .= '<param name="Вид">' . $product_attr['text'] . '</param>';
                                        }
                                        // Якщо цей атрибут не дорівнює змінним Тип та Вид з налаштувань модуля - просто записуємо їх в параметри
                                        if ($product_attr['attribute_id'] != $sm_addrozetka_param_view and $product_attr['attribute_id'] != $sm_addrozetka_param_type) {
                                            $sm_product_api .= '<param name="' . $product_attr['name'] . '">' . $product_attr['text'] . '</param>';
                                        }
                                    }
                                }


                                // если установлена опция добавлять опцию в атрибуты
                                if ($category['options']['attr_def']) {
                                    $opname = strip_tags($option_value_query->row['name']);
                                    $opname = htmlspecialchars($opname);
                                    $sm_product_api .= '<param name="' . $product_option_value['name'] . '">' . $opname . '</param>';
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

                                $sm_product_api .= '';

                                $sm_product_api .= '</offer>';


                            }
                        }


                    } else {
                        // вигружати товари лише з позитивним залишком
                        if($product['quantity'] <= 0 && !empty($category['options']['get_product_quantity'])) {
                            continue;
                        }
                        // Якщо кількість товару більше 0, то товар є в наявності
                        if ($product['quantity'] > 0) {
                            $sm_product_api .= '<offer id="' . $product["product_id"] . '" available="true">';
                        } else { // Якщо ж кількість товару не більше 0 - товару немає в наявності
                            $sm_product_api .= '<offer id="' . $product["product_id"] . '" available="false">';
                        }
                        $url =  $this->url->link('product/product', 'product_id=' . $product['product_id'] );
                        $url = htmlspecialchars($url);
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
                        if ((float)$product['special']  && $category['options']['get_price_spesial'] ){
                            /*якщо є націнка*/
                            if ($category['options']['markup']) {
                                $price = $price + ($price * ($category['options']['markup'] / 100));
                                $special = $special + ($special * ($category['options']['markup'] / 100));
                            }

                            $old_price =  str_replace(" ", "", $this->currency->format($price, 'UAH'));
                            $price = str_replace(" ", "", $this->currency->format($special, 'UAH'));
                            $price = strip_tags($price);
                            $old_price = strip_tags($old_price);
                        } else {


                            /*якщо є націнка і її треба додавати до всіх*/
                            if ($category['options']['markup'] ){
                                /* нацынку треба додавати до всіх*/
                                if(empty($category['options']['add_markup_action'])) {
                                    $price = $price + ($price * ($category['options']['markup'] / 100));
                                } else {
                                    /*націнка лише для акційних товарів*/
                                    if( $special) {
                                        $price = $price + ($price * ($category['options']['markup'] / 100));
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


                        $sm_product_api .= '<categoryId>' . $category['rozetka_category_id'] . '</categoryId>';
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
                            $i =0;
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
                                if($i==15){ break; }
                                $sm_product_api .= '<picture>' . $images . '</picture>';
                            $i++;
                            }
                        }
                        if (!empty($manufacturer_info['name'])) {
                            $sm_product_api .= '<vendor>' . $manufacturer_info['name'] . '</vendor>';
                        }
                        $sm_product_api .= '<stock_quantity>' . $product['quantity'] . '</stock_quantity>';

                        // формуємо назву товару
                        if ($category['options']['option_product_name']) {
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

                            if(strpos($category['options']['description_name'],'{attr_') === 'false') {
                            } else {


                                // preg_replace('~[^0-9]+~','',$product['total'])
                                $attr_id  =   preg_replace('~[^0-9]+~','',strtok(strstr($category['options']['description_name'],'{attr_'), '}'));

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

                            $name = str_replace($search_data, $replace_data, $category['options']['description_name']);
                            // Для Укр мовы
                            if(!empty($product['name_ua'])){
                                $replace_data_ua = array($type, $product['name_ua'], '', $manufacturer, $product['sku'], $product['model'],$attr_val);
                                $name_ua = str_replace($search_data, $replace_data_ua, $category['options']['description_name']);
                            }


                        }

                        //В названии не допускается знак дефиса

                        if ($category['options']['def_name']) {
                            $name = str_replace('-', '_', $name);

                            $name = strip_tags($name);
                            $name = htmlspecialchars($name);
                            if(!empty( $name_ua)){
                                $name_ua = str_replace('-', '_', $name_ua);

                                $name_ua = strip_tags($name_ua);
                                $name_ua = htmlspecialchars($name_ua);

                            }
                        }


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
                                    $sm_product_api .= '<param name="Тип">' . $product_attr['text'] . '</param>';
                                }
                                // Якщо attribute_id дорівнює змінній для параметру Вид з налаштувань модуля - беремо значення цього атрибуту в параметр Вид
                                if ($product_attr['attribute_id'] == $sm_addrozetka_param_view) {
                                    $sm_product_api .= '<param name="Вид">' . $product_attr['text'] . '</param>';
                                }
                                // Якщо цей атрибут не дорівнює змінним Тип та Вид з налаштувань модуля - просто записуємо їх в параметри
                                if ($product_attr['attribute_id'] != $sm_addrozetka_param_view and $product_attr['attribute_id'] != $sm_addrozetka_param_type) {
                                    $sm_product_api .= '<param name="' . $product_attr['name'] . '">' . $product_attr['text'] . '</param>';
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

                        $sm_product_api .= '';


                        $sm_product_api .= '</offer>';


                    }
                }


            }



        }




        $sm_product_api .= '</offers>';
// Кінець формування товарів
      /*  echo '<pre>';
        print_r($categories_rozetka);
        echo '</pre>';*/
        // $sm_product_api .= '</offers>';
        $sm_product_api .= '</shop>';
        $sm_product_api .= '</yml_catalog>';
 /*формуємо файл*/
        $return = $sm_product_api;


        $this->response->addHeader('Content-Type: application/xml');
        $this->response->setOutput($return);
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




}