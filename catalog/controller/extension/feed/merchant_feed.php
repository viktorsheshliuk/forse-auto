<?php
class ControllerExtensionFeedMerchantFeed extends Controller {
	public function index() {

		if ($this->config->get('feed_merchant_feed_status')) {
			
			$this->load->model('setting/setting');
			
			$settings = $this->model_setting_setting->getSetting('feed_merchant_feed');
			
			if(isset($this->request->get['currency'])) { 
				$currency = $this->request->get['currency'];
			} else {
				$currency = $this->session->data['currency'];
			}
			
			$currency_value = $this->currency->getValue($currency); 
			
			if(isset($this->request->get['language'])) {
				$language = $this->request->get['language'];
			} else {
				$language = $settings['feed_merchant_feed_language_id'];
			}
			
			if(!$settings['feed_merchant_feed_save_file'] || (isset($this->request->get['key']) && $this->request->get['key'] == $settings['feed_merchant_feed_cron_key'])) {
				
				if (isset($this->request->server['HTTPS']) && (($this->request->server['HTTPS'] == 'on') || ($this->request->server['HTTPS'] == '1'))) {
					$server = HTTPS_SERVER; 
				} else {
					$server = HTTP_SERVER; 
				}
				
				$this->load->model('extension/feed/merchant_feed');
				
				$filter = array(
					'category'      => isset($settings['feed_merchant_feed_product_category']) ? $settings['feed_merchant_feed_product_category'] : array(),
					'manufacturer'  => isset($settings['feed_merchant_feed_manufacturer_category']) ? $settings['feed_merchant_feed_manufacturer_category'] : array(),
					'quantity'      => $settings['feed_merchant_feed_product_stock'],
					'language_id'   => $language,
					'status'   		=> true,
					'store_id'      => $settings['feed_merchant_feed_store_id'],
					'gtin'      	=> isset($settings['feed_merchant_feed_product_gtin']) ? $settings['feed_merchant_feed_product_gtin'] : '',
					'mpn'      		=> isset($settings['feed_merchant_feed_product_mpn']) ? $settings['feed_merchant_feed_product_mpn'] : '',
					'size_attr'     => $settings['feed_merchant_feed_attribute_id'],
					'size_option'   => $settings['feed_merchant_feed_option_id'],
					'black_list'    => isset($settings['feed_merchant_feed_product_black_list']) ? $settings['feed_merchant_feed_product_black_list'] : '',
				);
				
				$products = $this->model_extension_feed_merchant_feed->getProducts($filter);
				
				$output  = '<?xml version="1.0" encoding="UTF-8"?>';
				$output .= '<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">';
				$output .= '<title>' . $settings['feed_merchant_feed_title'] . '</title>';
				$output .= '<link>' . $server . '</link>';
				$output .= '<description>' . $settings['feed_merchant_feed_description'] . '</description>';
				$output .= '<channel>';

				foreach ($products as $product) {

					$descr = $settings['feed_merchant_feed_product_html'] ? $this->removeHtml($product['description']) : $product['description'];				
					$product_id = $settings['feed_merchant_feed_product_id'] ? $product['product_id'] : $product['model'];
					
					if($settings['feed_merchant_feed_product_descr']) {
						$descr = $product['meta_description'];
					}
					
					if(!isset($product['item_group_id'])) {
						$id = $product_id;
					} else {
						$id = $product['item_group_id'];
					}
					
					$output .= '<item>';
					$output .= '<g:id>' . $id . '</g:id>';
					$output .= '<g:title>' . $product['name'] . '</g:title>';
					$output .= '<g:description><![CDATA[' . mb_substr($descr, 0, 4999, 'UTF-8') . ']]></g:description>';
					$output .= '<g:link>' . htmlspecialchars($this->url->link('product/product', 'product_id=' . $product['product_id']), ENT_QUOTES) . '</g:link>';
					$output .= '<g:image_link>' . $server . 'image/' . $product['image'] . '</g:image_link>';
					
					if($product['images']) {
						foreach($product['images'] as $image) {
							$output .= '<g:additional_image_link>' . $server . 'image/' . $image['image'] . '</g:additional_image_link>';
						}
					}
					
					if($product['category']) {
						$output .= '<g:product_type>' . htmlspecialchars($product['category'], ENT_QUOTES) . '</g:product_type>';
					}
					
					if($product['quantity'] > 0) {
						$output .= '<g:availability>in_stock</g:availability>';
					} elseif($product['quantity'] <= 0 && in_array($product['stock_status_id'], $settings['feed_merchant_feed_product_stock_status'])) {
						$output .= '<g:availability>preorder</g:availability>';
					} else {
						$output .= '<g:availability>out_of_stock</g:availability>';
					}
					
					$output .= '<g:brand>' . $product['manufacturer'] . '</g:brand>';
					
					if($settings['feed_merchant_feed_product_condition']) {
						$output .= '<g:condition>new</g:condition>';
					} else {
						$output .= '<g:condition>used</g:condition>';
					}
					
					if($settings['feed_merchant_feed_product_adult']) {
						$output .= '<g:adult>yes</g:adult>';
					}
					
					if(isset($product['item_group_id'])) {
						$output .= '<g:item_group_id>' . $product_id . '</g:item_group_id>';
					}
					
					if($product['gtin']) {
						$output .= '<g:gtin>' . $product['gtin'] . '</g:gtin>';
					}
					
					if($product['mpn']) {
						$output .= '<g:mpn>' . $product['mpn'] . '</g:mpn>';
					}
					
					if(!$product['gtin'] && !$product['mpn']) {
						$output .= '<g:identifier_exists>no</g:identifier_exists>';
					}
					
					if($product['special'] && $settings['feed_merchant_feed_product_special']) {
						$output .= '<g:sale_price>' . $this->currency->format($this->tax->calculate($product['special'], false, false), $currency, $currency_value, false) . ' ' . $currency . '</g:sale_price>';
						$output .= '<g:price>' . $this->currency->format($this->tax->calculate($product['price'], false, false), $currency, $currency_value, false) . ' ' . $currency . '</g:price>';
						if((!empty($product['date_start']) && $product['date_start'] != '0000-00-00') && (!empty($product['date_end']) && $product['date_end'] != '0000-00-00')) {
							$output .= '<g:sale_price_effective_date>' . date("c", strtotime($product['date_start'])) . '/' . date("c", strtotime($product['date_end'])) . '</g:sale_price_effective_date>';
						}
					} else {
						$output .= '<g:price>' . $this->currency->format($this->tax->calculate($product['price'], false, false), $currency, $currency_value, false) . ' ' . $currency . '</g:price>';
					}
					
					if(!empty($product['size'])) {
						$output .= '<g:size>' . $product['size'] . '</g:size>';
						$output .= '<g:size_type>regular</g:size_type>';
						$output .= '<g:size_system>EU</g:size_system>';
					}
					
					$output .= '</item>';
				}

				$output .= '</channel>';
				$output .= '</rss>';
				
				if($settings['feed_merchant_feed_save_file']) {				
					$xml = new SimpleXMLElement($output);
					$xml->asXML(DIR_DOWNLOAD . 'google_merchant_' . $currency . '_' . $language . '.xml'); 
				} else {
					$this->response->addHeader('Content-Type: application/xml');
					$this->response->setOutput($output);
				}
			
			} else {
				$output = file_get_contents(DIR_DOWNLOAD . 'google_merchant_' . $currency . '_' . $language . '.xml');
				$this->response->addHeader('Content-Type: application/xml');
				$this->response->setOutput($output);
			}
		}
	}
	
	private function removeHtml($description) {
		$description = str_replace("", " ",str_replace("\t", " ",str_replace("\n", " ", str_replace("\r", " ", str_replace("\r\n", " ", htmlspecialchars($this->strip_html_tags(htmlspecialchars_decode($description,ENT_COMPAT)),ENT_COMPAT, 'UTF-8'))))));;
		
		return $description;
	}
	
	protected function strip_html_tags($description)	{
    	$description = preg_replace(
        array(
            '@&nbsp;@siu',
            '@<head[^>]*?>.*?</head>@siu',
            '@<style[^>]*?>.*?</style>@siu',
            '@<script[^>]*?.*?</script>@siu',
            '@<object[^>]*?.*?</object>@siu',
            '@<embed[^>]*?.*?</embed>@siu',
            '@<applet[^>]*?.*?</applet>@siu',
            '@<noframes[^>]*?.*?</noframes>@siu',
            '@<noscript[^>]*?.*?</noscript>@siu',
            '@<noembed[^>]*?.*?</noembed>@siu',
            '@</?((address)|(blockquote)|(center)|(del))@iu',
            '@</?((div)|(h[1-9])|(ins)|(isindex)|(p)|(pre))@iu',
            '@</?((dir)|(dl)|(dt)|(dd)|(li)|(menu)|(ol)|(ul))@iu',
            '@</?((table)|(th)|(td)|(caption))@iu',
            '@</?((form)|(button)|(fieldset)|(legend)|(input))@iu',
            '@</?((label)|(select)|(optgroup)|(option)|(textarea))@iu',
            '@</?((frameset)|(frame)|(iframe))@iu'
        ),
        array(
            ' ', 
            ' ', 
			' ', 
			' ', 
			' ', 
			' ', 
			' ', 
			' ', 
			' ', 
			' ',
            "\n\$0", 
			"\n\$0", 
			"\n\$0", 
			"\n\$0", 
			"\n\$0", 
			"\n\$0",
            "\n\$0", 
			"\n\$0"
        ),
        $description);
		
		return strip_tags($description);
	}
	
}
