<?php
class ControllerExtensionModuleSm1c extends Controller {
    private function GetToken(){

        $pass = base64_encode('');
        $url = "https://main.tdx.by/prg04/hs/catalog/login";

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "login: ".$this->config->get('module_sm1c_login_order'),
            "password: ".$this->config->get('module_sm1c_pass_order'),
            "Authorization: ".$this->config->get('module_sm1c_avtoris_order'),
            "Content-Type: application/json",
            "Content-Length: 0",
        );


        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
//for debug only!
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $resp = curl_exec($curl);
        curl_close($curl);
        $resul = json_decode($resp,true);
        $token =  $resul['access_token'];

        return $token;

    }
    public function Send(&$route, &$args, &$output)  {





        $this->log->write(print_r($args,true));




$pass = base64_encode('');
$url = "https://main.tdx.by/prg04/hs/catalog/login";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
    "login: haff",
    "password: ghjujy",
    "Authorization: Basic QjJCOkIyQg==",
    "Content-Type: application/json",
    "Content-Length: 0",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$resp = curl_exec($curl);
curl_close($curl);
$resul = json_decode($resp,true);
$token =  $resul['access_token'];
echo $token;
echo '<br>';

//$token = 'C80DC4F653FF70CCD297E1ACBBF2F58C7BF7ED2E';
$url = "https://main.tdx.by/prg04/hs/order/add";
//$url = "http://aveilop3/2.php";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$headers = array(
    "Token:".$token."",
    "Authorization: Basic QjJCOkIyQg==",
    "Content-Type: application/json",
);
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);


        if($args) {
            $Items = '';

            foreach($args[0]['products'] as $key => $products){
                if($key >0) {
                    $Items .= ',';
                }
                $Items .= '{"PRODUCT_ID": "'.$products['model'].'","NUMBER_ID": "'.$products['sku'].'","COUNT": '.$products['quantity'].'}';
            }

            $data = '{
                "Header": {
                    "Address": "'.$args[0]['shipping_address_1'].'",
                    "Comment": "'.$args[0]['comment'].'"
                },
                "Items": ['.$Items.']
            }';
        }

//echo json_encode($data);

curl_setopt($curl, CURLOPT_POSTFIELDS,$data);

//for debug only!
curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
//curl_setopt($curl, CURLINFO_HEADER_OUT ,true);



$resp = curl_exec($curl);
curl_close($curl);
$resp = json_decode($resp,true);
var_dump($resp);




    }
    public function Getproducts(){

        if ($this->request->get['cronkey'] == $this->config->get('module_sm1c_cron_key')) {

            $this->load->model('extension/module/sm1c');
            $this->load->model('localisation/language');
            $languages = $this->model_localisation_language->getLanguages();

            $products =   $this->Connect1c();

    //    $products =  $result,true);

        $data = array();
        $i = 0;

        $name_prefix = 'Компьютер HAFF ';
        if(!empty($products['Data'])){
            foreach($products['Data'] as $product){

                foreach($languages as $language){

                    if(!empty($product['product_description'][$language['language_id']])){
                        $data[$i]['product_description'][$language['language_id']] = Array (
                            'name' => $product['product_description'][$language['language_id']]['name'],
                            'meta_h1' => '',
                            'meta_title' =>'',
                            'meta_description' =>'',
                            'meta_keyword' =>'',
                            'description' => $product['product_description'][$language['language_id']]['description'],
                            'tag' =>'',
                            'importer' => (!empty($product['product_description'][$language['language_id']]['importer']))? $product['product_description'][$language['language_id']]['importer']:'',
                            'cusmanufacturer' => (!empty($product['product_description'][$language['language_id']]['cusmanufacturer']))? $product['product_description'][$language['language_id']]['cusmanufacturer']:'',
                            'servicecenter' =>(!empty($product['product_description'][$language['language_id']]['servicecenter']))? $product['product_description'][$language['language_id']]['servicecenter']:'',
                            'promodescription' => (!empty($product['product_description'][$language['language_id']]['promodescription']))? $product['product_description'][$language['language_id']]['promodescription']:'',
                            'manufacturecountry' =>(!empty($product['product_description'][$language['language_id']]['manufacturecountry']))? $product['product_description'][$language['language_id']]['manufacturecountry']:'',
                            'guarantee' => (!empty($product['product_description'][$language['language_id']]['guarantee']))? $product['product_description'][$language['language_id']]['guarantee']:'',
                        );
                    } else {
                        $data[$i]['product_description'][$language['language_id']] = Array (
                            'name' => '',
                            'meta_h1' => '',
                            'meta_title' =>'',
                            'meta_description' =>'',
                            'meta_keyword' =>'',
                            'description' =>'',
                            'tag' =>''
                        );
                    }
// временно для этого проэкта
                    $data[$i]['product_description'][$language['language_id']] = Array (
                        'name' => $name_prefix.$product['product_description'][0]['name'],
                        'meta_h1' => '',
                        'meta_title' => 'Компьютер HAFF'. $product['product_description'][0]['name'] .' | Обзор | Цена | Купить',
                        'meta_description' =>'Игровой и домашний ПК '. $product['product_description'][0]['name'] .' в фирменном магазине HAFF. Рассрочка 0% и покупка по картам рассрочки, бесплатная доставка по всей Беларуси! Лучшие цены и индивидуальный подбор комплектующих - +375 (29) 154-77-73',
                        'meta_keyword' =>'',
                        'description' => $product['product_description'][0]['description'],
                        'tag' =>''
                    );


                }
                $data[$i]['model']=$product['model'];
                $data[$i]['sku'] = $product['sku'];
                $data[$i]['upc'] = '';
                $data[$i]['ean'] = '';
                $data[$i]['jan'] = '';
                $data[$i]['isbn'] = '';
                $data[$i]['mpn'] = '';
                $data[$i]['location'] = '';
                $data[$i]['price'] = $product['price'];
                $data[$i]['tax_class_id'] = 0;
                $data[$i]['quantity'] = 99;
                $data[$i]['minimum'] = 1;
                $data[$i]['subtract'] = 1;
                $data[$i]['stock_status_id'] = 7;
                $data[$i]['shipping'] = 1;
                $data[$i]['date_available'] = '2021-12-14';
                $data[$i]['length'] = $product['length'];
                $data[$i]['width'] = $product['width'];
                $data[$i]['height'] = $product['height'];
                $data[$i]['length_class_id'] = 2;
                $data[$i]['weight'] = $product['weight'];
                $data[$i]['weight_class_id'] = 1;
                $data[$i]['status'] = 1;
                $data[$i]['sort_order'] = 1;
                $data[$i]['manufacturer'] = '';
                $data[$i]['manufacturer_id'] = '';
 // category
                if(!empty( $product['category'])){
                  $categories =  $result =  $this->model_extension_module_sm1c->GetCategoryByName($product['category']);
                    $data[$i]['category'] = '';
                    $data[$i]['product_category'] = $categories['parrent'];
                    // mein category select last parent category
                    $data[$i]['main_category_id'] = end($categories['parrent']);
                } else {
                    $data[$i]['category'] = '';
                    $data[$i]['product_category'] = Array();
                    $data[$i]['main_category_id'] = '';
                }

 //    end category


                $data[$i]['filter'] = '';
                $data[$i]['product_store'] = Array('0'=>0);
                $data[$i]['download'] = '';
                $data[$i]['related'] = '';
                $data[$i]['product_related_article_input'] = '';
// атрибуты
                  if(!empty( $product['product_attribute'])) {
                      $e = 0;
                      // проходим по группам атрибутов
                      foreach ($product['product_attribute'][0] as $key => $attr_group) {

                          foreach( $attr_group as $attr_name => $attr_c){

                              $attr_name = str_replace('_',' ',$attr_name);

                              $arrtibuts = $this->model_extension_module_sm1c->GetAttributByName($attr_name);
                              // если атрибута нет то создаетм
                              if ($arrtibuts->num_rows == 0) {
                                  $attribute_id = $this->CreateAttribute($attr_name);
                                  $data[$i]['product_attribute'][$e]['name'] = $attr_name;
                                  $data[$i]['product_attribute'][$e]['attribute_id'] = $attribute_id;
                                  foreach ($languages as $language) {
                                      $data[$i]['product_attribute'][$e]['product_attribute_description'][$language['language_id']] = array(
                                          'text' => $attr_c
                                      );
                                  }

                              } else {
                                  $data[$i]['product_attribute'][$e]['nme'] = $attr_name;
                                  $data[$i]['product_attribute'][$e]['attribute_id'] = $arrtibuts->row['attribute_id'];
                                  foreach ($languages as $language) {
                                      $data[$i]['product_attribute'][$e]['product_attribute_description'][$language['language_id']] = array(
                                          'text' => $attr_c
                                      );
                                  }
                              }


                              $e++;
                          }
                     }

                  }
// END Attributs
                $data[$i]['option'] = '';




                $data[$i]['product_option'] = Array
                        (
                            '0' => Array
                             (
                                'product_option_id' => 254,
                                'name' => 'Лицензия ОС Windows',
                                'option_id' => 13,
                                'type' => 'radio',
                                'required' => 0,
                                'product_option_value' => Array
                                    (
                                       '0' => Array
                                        (
                                            'option_value_id' => 49,
                                            'product_option_value_id' => 93,
                                            'quantity' => 1,
                                            'subtract' => 0,
                                            'price_prefix' => '+',
                                            'price' => '420.0000',
                                            'points_prefix' => '+',
                                            'points' => 0,
                                            'weight_prefix' => '+',
                                            'weight' => '0.00000000',
                                            ),

                                        '1' => Array
                                        (
                                            'option_value_id' => 50,
                                            'product_option_value_id' => 94,
                                            'quantity' => 1,
                                            'subtract' => 0,
                                            'price_prefix' => '+',
                                            'price' => '225.0000',
                                            'points_prefix' => '+',
                                            'points' => 0,
                                            'weight_prefix' => '+',
                                            'weight' => '0.00000000',
                                            ),

                                        '2' => Array
                                        (
                                            'option_value_id' => 51,
                                            'product_option_value_id' => 95,
                                            'quantity' => 1,
                                            'subtract' => 0,
                                            'price_prefix' => '+',
                                             'price' => '420.0000',
                                            'points_prefix' => '+',
                                            'points' => 0,
                                            'weight_prefix' => '+',
                                            'weight' => '0.00000000',
                                        )

                                    )

                             ),

                            '1' => Array
                                (
                                    'product_option_id' => 255,
                                    'name' => 'Лицензия MS Office',
                                    'option_id' => 14,
                                    'type' => 'radio',
                                    'required' => 0,
                                    'product_option_value' => Array
                                         (
                                             '3' => Array
                                                 (
                                                    'option_value_id' => 52,
                                                    'product_option_value_id' => 96,
                                                    'quantity' => 1,
                                                    'subtract' => 0,
                                                    'price_prefix' => '+',
                                                    'price' => '625.0000',
                                                    'points_prefix' => '+',
                                                     'points' => 0,
                                                    'weight_prefix' => '+',
                                                    'weight' => '0.00000000'
                                                ),

                                            '4' => Array
                                                (
                                                    'option_value_id' => 53,
                                                    'product_option_value_id' => 97,
                                                    'quantity' => 1,
                                                    'subtract' => 0,
                                                    'price_prefix' => '+',
                                                    'price' => '1095.0000',
                                                    'points_prefix' => '+',
                                                    'points' => 0,
                                                    'weight_prefix' => '+',
                                                    'weight' => '0.00000000'
                                                ),

                                            '5' => Array
                                              (
                                                    'option_value_id' => 54,
                                                    'product_option_value_id' => 98,
                                                    'quantity' => 1,
                                                    'subtract' => 0,
                                                    'price_prefix' => '+',
                                                    'price' => '99.0000',
                                                    'points_prefix' => '+',
                                                    'points' => 0,
                                                    'weight_prefix' => '+',
                                                    'weight' => '0.00000000'
                                                ),

                                            '6' => Array
                                                (
                                                    'option_value_id' => 55,
                                                    'product_option_value_id' => 99,
                                                    'quantity' => 1,
                                                    'subtract' => 0,
                                                    'price_prefix' => '+',
                                                    'price' => '145.0000',
                                                    'points_prefix' => '+',
                                                    'points' => 0,
                                                    'weight_prefix' => '+',
                                                    'weight' => '0.00000000'
                                                )

                                        )

                                )

                        );

               // $data[$i]['product_option'] = Array();
                $data[$i]['image'] = '';
                $data[$i]['product_image'] = Array();
                $data[$i]['points'] = '';
                $data[$i]['product_reward'] = Array();
                $data[$i]['product_seo_url'] = Array();
                $data[$i]['noindex'] = 1;
                $data[$i]['product_layout'] = Array();
                $data[$i]['smrozetka_status'] = 0;



$i++;
            }
        }

         //   echo '<pre>';
         //   print_r($data);
        // отключение товаров или удаление остатков перед обновлением
            // если в настройках стоит отключать товары
            if($this->config->get('module_sm1c_update_product_status') == 1){
                $this->model_extension_module_sm1c->UpdateProductChengeStatus();
            } else {
                $this->model_extension_module_sm1c->UpdateProductChengeQuantity();
            }

        foreach($data as $produc){

            // проверка на существование товара
           $result_product =  $this->model_extension_module_sm1c->GetProduct($produc);

            if($result_product) {
                // если товар уже есть
                if( $result_product->num_rows > 0){
                    $this->model_extension_module_sm1c->UpdateProduct($produc, $result_product->row['product_id']);
                } else {
                    $this->model_extension_module_sm1c->addProduct($produc);
                }
            } else {
                $this->log->write('не настроены данные для поиска товаров');
            }

        }


//echo '<pre>';
//print_r($data);

        }

    }
    private function CreateAttribute($attr_name){
        $this->load->model('extension/module/sm1c');
        $this->load->model('localisation/language');
        $languages = $this->model_localisation_language->getLanguages();
        $attr_group_id = $this->config->get('module_sm1c_attr_group_id');

        $data = Array();
        foreach($languages as $language){
            $data['attribute_description'][$language['language_id']] = Array (
                'name' => $attr_name,
            );
        }
        $data['attribute_group_id'] = $attr_group_id;
        $data['sort_order'] = 1;


       return  $this->model_extension_module_sm1c->addAttribute($data);

    }


    private function Connect1c(){
       $token =  $this->GetToken();

        $url = "https://main.tdx.by/prg04/hs/catalog/visp/"; //test
      //  $url = "https://main.tdx.by/tdx/hs/catalog/visp/ "; // боевая база


        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $headers = array(
            "Token:".$token,
            "Authorization: ".$this->config->get('module_sm1c_avtoris_order'),
            "Content-Type: application/json",
        );

        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);



        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);




        $resp = curl_exec($curl);
        curl_close($curl);
        $resp = json_decode($resp,true);
       // echo '<pre>';
      //  print_r($resp);
        return $resp;

    }
    public function test(){
        $this->load->model('extension/module/sm1c');
        $text = 'Home / Multimedia';

       $result =  $this->model_extension_module_sm1c->GetCategoryByName($text);

        echo '<pre>';
        print_r($result);
    }

}