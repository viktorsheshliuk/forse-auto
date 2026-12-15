<?php
/*
@author	Artem Serbulenko
@link	http://cmsshop.com.ua
@link	https://opencartforum.com/profile/762296-bn174uk/
@email 	serfbots@gmail.com
*/  
class ModelExtensionModuleViberNotification extends Model { 

	public function SendMessage($message) {
		
		$this->load->language('extension/module/viber_notification');

		$user_ids = $this->config->get('module_viber_notification_id');
		
		if ($user_ids) {
	        $user_ids = explode(",", $user_ids);
	        $message = strip_tags($message);        

	        if (strlen($message) > 4090) {
	        	$message = $this->language->get('text_max_length');
	    	}
	       	
	        foreach ($user_ids as $user_id) {
	        	$this->sendNotification($message, $user_id);      		
	        }
	    }
    }

   	public function sendNotification($message, $user_id) {

  		$access_token = $this->config->get('module_viber_notification_token');
  		$message = str_replace("\r\n", PHP_EOL, $message);

		$data['auth_token'] = $access_token;
		$data['receiver'] = trim($user_id);
		$data['text'] = $message;
		$data['type'] = 'text';
		$ch = curl_init("https://chatapi.viber.com/pa/send_message");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
		$result = curl_exec($ch);
		if ($this->config->get('viber_notification_log')) {
			$log = new Log('viber.log');
			$log->write($user_id . ' - ' . $result);
		}
		curl_close($ch);       
    }

    public function getOrderOptions($order_id, $order_product_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_option WHERE order_id = '" . (int)$order_id . "' AND order_product_id = '" . (int)$order_product_id . "'");

		return $query->rows;
	}
	
	public function getOrderStatus($order_status_id) {
		$query = $this->db->query("SELECT name FROM " . DB_PREFIX . "order_status WHERE order_status_id = '" . (int)$order_status_id . "'");

		return $query->row;
	}

	public function getOrderTotals($order_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_total WHERE order_id = '" . (int)$order_id . "' ORDER BY sort_order");

		return $query->rows;
	}

	public function getOrderCustomerGroup($order_id) {
		$query = $this->db->query("SELECT cgd.name FROM " . DB_PREFIX . "order AS o JOIN " . DB_PREFIX . "customer_group_description AS cgd ON (o.customer_group_id = cgd.customer_group_id) WHERE o.order_id = '" . (int)$order_id . "' AND cgd.language_id = '" . (int)$this->config->get('config_language_id') . "'");
		
		if ($query->row) {
			return $query->row['name'];
		}
	}

	public function getOrderSimpleFields($order_id) {
		$query = $this->db->query("SELECT * FROM " . DB_PREFIX . "order_simple_fields WHERE order_id = '" . (int)$order_id . "'");
		
		return $query->row;
	}

	public function getReturn($return_id) {
		$query = $this->db->query("SELECT r.return_id, r.order_id, r.firstname, r.lastname, r.email, r.telephone, r.product, r.model, r.quantity, r.opened, (SELECT rr.name FROM " . DB_PREFIX . "return_reason rr WHERE rr.return_reason_id = r.return_reason_id AND rr.language_id = '" . (int)$this->config->get('config_language_id') . "') AS reason, r.comment, r.date_ordered FROM `" . DB_PREFIX . "return` r WHERE r.return_id = '" . (int)$return_id . "'");

		return $query->row;
	}
}





