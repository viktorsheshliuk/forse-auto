<?php
class ControllerExtensionModuleposter extends Controller {

    private $error = array();

    public function index() {
		$this->load->model('setting/setting');
        $this->load->language('extension/module/poster');
        $this->document->setTitle($this->language->get('heading_title'));
        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validate()) {
            $this->model_setting_setting->editSetting('module_poster', $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');
            $this->response->redirect($this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true));
        }
        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }
        if (isset($this->error['ps_heading'])) {
            $data['error_ps_heading'] = $this->error['ps_heading'];
        } else {
            $data['error_ps_heading'] = '';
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
            'href' => $this->url->link('extension/module/poster', 'user_token=' . $this->session->data['user_token'], true)
        );
		
				$this->load->model('localisation/language');
		$languages = $this->model_localisation_language->getLanguages();
		$language_id = $this->config->get('config_language_id');
		$data['languages'] = $languages;
		$data['language_id'] = $language_id;
		
		

        $data['action'] = $this->url->link('extension/module/poster', 'user_token=' . $this->session->data['user_token'], true);
        $data['cancel'] = $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true);


		/*Статус основных настроек*/		
		if (isset($this->request->post['module_poster_status'])) {
			$data['module_poster_status'] = $this->request->post['module_poster_status'];
		} else {
			$data['module_poster_status'] = $this->config->get('module_poster_status');
		}	
		
		
		
		/*Статус графика работы магазина*/
		if (isset($this->request->post['module_poster_statusgraphik'])) {
			$data['module_poster_statusgraphik'] = $this->request->post['module_poster_statusgraphik'];
		} else {
			$data['module_poster_statusgraphik'] = $this->config->get('module_poster_statusgraphik');
		}		
		/*График работы магазина*/
		if (isset($this->request->post['module_poster_graphik'])) {
			$data['module_poster_graphik'] = $this->request->post['module_poster_graphik'];
		} else {
			$data['module_poster_graphik'] = $this->config->get('module_poster_graphik');
		}	
		/*Адрес магазина*/
		if (isset($this->request->post['module_poster_adress'])) {
			$data['module_poster_adress'] = $this->request->post['module_poster_adress'];
		} else {
			$data['module_poster_adress'] = $this->config->get('module_poster_adress');
		}
		
		/*Главный телефон*/
		if (isset($this->request->post['module_poster_phone1'])) {
			$data['module_poster_phone1'] = $this->request->post['module_poster_phone1'];
		} else {
			$data['module_poster_phone1'] = $this->config->get('module_poster_phone1');
		}			
		/*Дополнительный телефон*/
		if (isset($this->request->post['module_poster_phone2'])) {
			$data['module_poster_phone2'] = $this->request->post['module_poster_phone2'];
		} else {
			$data['module_poster_phone2'] = $this->config->get('module_poster_phone2');
		}	
		/*Email*/
		if (isset($this->request->post['module_poster_email'])) {
			$data['module_poster_email'] = $this->request->post['module_poster_email'];
		} else {
			$data['module_poster_email'] = $this->config->get('module_poster_email');
		}	
		/*Название магазина в подвале*/
		if (isset($this->request->post['module_poster_nazvmag'])) {
			$data['module_poster_nazvmag'] = $this->request->post['module_poster_nazvmag'];
		} else {
			$data['module_poster_nazvmag'] = $this->config->get('module_poster_nazvmag');
		}	
		
		/*Копирайт в подвале*/
		if (isset($this->request->post['module_poster_copyright'])) {
			$data['module_poster_copyright'] = $this->request->post['module_poster_copyright'];
		} else {
			$data['module_poster_copyright'] = $this->config->get('module_poster_copyright');
		}	
		
		/*Включение слайдера на моб. версии*/
		if (isset($this->request->post['module_poster_statusslider'])) {
			$data['module_poster_statusslider'] = $this->request->post['module_poster_statusslider'];
		} else {
			$data['module_poster_statusslider'] = $this->config->get('module_poster_statusslider');
		}
		

		/*Способы оплаты в подвале*/	
		
		if (isset($this->request->post['module_poster_status_privat'])) {
			$data['module_poster_status_privat'] = $this->request->post['module_poster_status_privat'];
		} else {
			$data['module_poster_status_privat'] = $this->config->get('module_poster_status_privat');
		}	
		

		if (isset($this->request->post['module_poster_status_mastercard'])) {
			$data['module_poster_status_mastercard'] = $this->request->post['module_poster_status_mastercard'];
		} else {
			$data['module_poster_status_mastercard'] = $this->config->get('module_poster_status_mastercard');
		}	
		
		if (isset($this->request->post['module_poster_status_maestro'])) {
			$data['module_poster_status_maestro'] = $this->request->post['module_poster_status_maestro'];
		} else {
			$data['module_poster_status_maestro'] = $this->config->get('module_poster_status_maestro');
		}			
		
		
		if (isset($this->request->post['module_poster_status_liqpay'])) {
			$data['module_poster_status_liqpay'] = $this->request->post['module_poster_status_liqpay'];
		} else {
			$data['module_poster_status_liqpay'] = $this->config->get('module_poster_status_liqpay');
		}			
			
			
		if (isset($this->request->post['module_poster_status_visa'])) {
			$data['module_poster_status_visa'] = $this->request->post['module_poster_status_visa'];
		} else {
			$data['module_poster_status_visa'] = $this->config->get('module_poster_status_visa');
		}			
						
		
		if (isset($this->request->post['module_poster_status_paypal'])) {
			$data['module_poster_status_paypal'] = $this->request->post['module_poster_status_paypal'];
		} else {
			$data['module_poster_status_paypal'] = $this->config->get('module_poster_status_paypal');
		}			
						
		
		if (isset($this->request->post['module_poster_status_sber'])) {
			$data['module_poster_status_sber'] = $this->request->post['module_poster_status_sber'];
		} else {
			$data['module_poster_status_sber'] = $this->config->get('module_poster_status_sber');
		}			
					
		if (isset($this->request->post['module_poster_status_inter'])) {
			$data['module_poster_status_inter'] = $this->request->post['module_poster_status_inter'];
		} else {
			$data['module_poster_status_inter'] = $this->config->get('module_poster_status_inter');
		}			
						
		
		if (isset($this->request->post['module_poster_status_robo'])) {
			$data['module_poster_status_robo'] = $this->request->post['module_poster_status_robo'];
		} else {
			$data['module_poster_status_robo'] = $this->config->get('module_poster_status_robo');
		}			
					
		
		if (isset($this->request->post['module_poster_status_skrill'])) {
			$data['module_poster_status_skrill'] = $this->request->post['module_poster_status_skrill'];
		} else {
			$data['module_poster_status_skrill'] = $this->config->get('module_poster_status_skrill');
		}			
			
		
		if (isset($this->request->post['module_poster_status_webmoney'])) {
			$data['module_poster_status_webmoney'] = $this->request->post['module_poster_status_webmoney'];
		} else {
			$data['module_poster_status_webmoney'] = $this->config->get('module_poster_status_webmoney');
		}			
			
		if (isset($this->request->post['module_poster_status_yandex'])) {
			$data['module_poster_status_yandex'] = $this->request->post['module_poster_status_yandex'];
		} else {
			$data['module_poster_status_yandex'] = $this->config->get('module_poster_status_yandex');
		}	
		
		
		
		/*верхнее меню*/	
		if (isset($this->request->post['module_poster_verhmenu1'])) {
			$data['module_poster_verhmenu1'] = $this->request->post['module_poster_verhmenu1'];
		} else {
			$data['module_poster_verhmenu1'] = $this->config->get('module_poster_verhmenu1');
		}		
	
		if (isset($this->request->post['module_poster_verhmenu2'])) {
			$data['module_poster_verhmenu2'] = $this->request->post['module_poster_verhmenu2'];
		} else {
			$data['module_poster_verhmenu2'] = $this->config->get('module_poster_verhmenu2');
		}
		if (isset($this->request->post['module_poster_verhmenu3'])) {
			$data['module_poster_verhmenu3'] = $this->request->post['module_poster_verhmenu3'];
		} else {
			$data['module_poster_verhmenu3'] = $this->config->get('module_poster_verhmenu3');
		}
		if (isset($this->request->post['module_poster_verhmenu4'])) {
			$data['module_poster_verhmenu4'] = $this->request->post['module_poster_verhmenu4'];
		} else {
			$data['module_poster_verhmenu4'] = $this->config->get('module_poster_verhmenu4');
		}
		if (isset($this->request->post['module_poster_verhmenu5'])) {
			$data['module_poster_verhmenu5'] = $this->request->post['module_poster_verhmenu5'];
		} else {
			$data['module_poster_verhmenu5'] = $this->config->get('module_poster_verhmenu5');
		}
		if (isset($this->request->post['module_poster_verhmenu6'])) {
			$data['module_poster_verhmenu6'] = $this->request->post['module_poster_verhmenu6'];
		} else {
			$data['module_poster_verhmenu6'] = $this->config->get('module_poster_verhmenu6');
		}		

		
		
		if (isset($this->request->post['module_poster_verhmenussil1'])) {
			$data['module_poster_verhmenussil1'] = $this->request->post['module_poster_verhmenussil1'];
		} else {
			$data['module_poster_verhmenussil1'] = $this->config->get('module_poster_verhmenussil1');
		}		
		
				if (isset($this->request->post['module_poster_verhmenussil2'])) {
			$data['module_poster_verhmenussil2'] = $this->request->post['module_poster_verhmenussil2'];
		} else {
			$data['module_poster_verhmenussil2'] = $this->config->get('module_poster_verhmenussil2');
		}	
				if (isset($this->request->post['module_poster_verhmenussil3'])) {
			$data['module_poster_verhmenussil3'] = $this->request->post['module_poster_verhmenussil3'];
		} else {
			$data['module_poster_verhmenussil3'] = $this->config->get('module_poster_verhmenussil3');
		}	
				if (isset($this->request->post['module_poster_verhmenussil4'])) {
			$data['module_poster_verhmenussil4'] = $this->request->post['module_poster_verhmenussil4'];
		} else {
			$data['module_poster_verhmenussil4'] = $this->config->get('module_poster_verhmenussil4');
		}	
				if (isset($this->request->post['module_poster_verhmenussil5'])) {
			$data['module_poster_verhmenussil5'] = $this->request->post['module_poster_verhmenussil5'];
		} else {
			$data['module_poster_verhmenussil5'] = $this->config->get('module_poster_verhmenussil5');
		}	
				if (isset($this->request->post['module_poster_verhmenussil6'])) {
			$data['module_poster_verhmenussil6'] = $this->request->post['module_poster_verhmenussil6'];
		} else {
			$data['module_poster_verhmenussil6'] = $this->config->get('module_poster_verhmenussil6');
		}	

	

		if (isset($this->request->post['module_poster_status_verhmenu1'])) {
			$data['module_poster_status_verhmenu1'] = $this->request->post['module_poster_status_verhmenu1'];
		} else {
			$data['module_poster_status_verhmenu1'] = $this->config->get('module_poster_status_verhmenu1');
		}
	
		if (isset($this->request->post['module_poster_status_verhmenu2'])) {
			$data['module_poster_status_verhmenu2'] = $this->request->post['module_poster_status_verhmenu2'];
		} else {
			$data['module_poster_status_verhmenu2'] = $this->config->get('module_poster_status_verhmenu2');
		}
				if (isset($this->request->post['module_poster_status_verhmenu3'])) {
			$data['module_poster_status_verhmenu3'] = $this->request->post['module_poster_status_verhmenu3'];
		} else {
			$data['module_poster_status_verhmenu3'] = $this->config->get('module_poster_status_verhmenu3');
		}
				if (isset($this->request->post['module_poster_status_verhmenu4'])) {
			$data['module_poster_status_verhmenu4'] = $this->request->post['module_poster_status_verhmenu4'];
		} else {
			$data['module_poster_status_verhmenu4'] = $this->config->get('module_poster_status_verhmenu4');
		}
				if (isset($this->request->post['module_poster_status_verhmenu5'])) {
			$data['module_poster_status_verhmenu5'] = $this->request->post['module_poster_status_verhmenu5'];
		} else {
			$data['module_poster_status_verhmenu5'] = $this->config->get('module_poster_status_verhmenu5');
		}
				if (isset($this->request->post['module_poster_status_verhmenu6'])) {
			$data['module_poster_status_verhmenu6'] = $this->request->post['module_poster_status_verhmenu6'];
		} else {
			$data['module_poster_status_verhmenu6'] = $this->config->get('module_poster_status_verhmenu6');
		}
		/*соцсети*/		
		
		if (isset($this->request->post['module_poster_status_socseti'])) {
			$data['module_poster_status_socseti'] = $this->request->post['module_poster_status_socseti'];
		} else {
			$data['module_poster_status_socseti'] = $this->config->get('module_poster_status_socseti');
		}	
		
		if (isset($this->request->post['module_poster_ssilvb'])) {
			$data['module_poster_ssilvb'] = $this->request->post['module_poster_ssilvb'];
		} else {
			$data['module_poster_ssilvb'] = $this->config->get('module_poster_ssilvb');
		}	
	

		if (isset($this->request->post['module_poster_status_viber'])) {
			$data['module_poster_status_viber'] = $this->request->post['module_poster_status_viber'];
		} else {
			$data['module_poster_status_viber'] = $this->config->get('module_poster_status_viber');
		}



		if (isset($this->request->post['module_poster_ssiltele'])) {
			$data['module_poster_ssiltele'] = $this->request->post['module_poster_ssiltele'];
		} else {
			$data['module_poster_ssiltele'] = $this->config->get('module_poster_ssiltele');
		}	
	

		if (isset($this->request->post['module_poster_status_telegram'])) {
			$data['module_poster_status_telegram'] = $this->request->post['module_poster_status_telegram'];
		} else {
			$data['module_poster_status_telegram'] = $this->config->get('module_poster_status_telegram');
		}
		
		
		
		if (isset($this->request->post['module_poster_ssilok'])) {
			$data['module_poster_ssilok'] = $this->request->post['module_poster_ssilok'];
		} else {
			$data['module_poster_ssilok'] = $this->config->get('module_poster_ssilok');
		}	
	

		if (isset($this->request->post['module_poster_status_odnoklassniki'])) {
			$data['module_poster_status_odnoklassniki'] = $this->request->post['module_poster_status_odnoklassniki'];
		} else {
			$data['module_poster_status_odnoklassniki'] = $this->config->get('module_poster_status_odnoklassniki');
		}


		if (isset($this->request->post['module_poster_ssilin'])) {
			$data['module_poster_ssilin'] = $this->request->post['module_poster_ssilin'];
		} else {
			$data['module_poster_ssilin'] = $this->config->get('module_poster_ssilin');
		}	
	

		if (isset($this->request->post['module_poster_status_instagram'])) {
			$data['module_poster_status_instagram'] = $this->request->post['module_poster_status_instagram'];
		} else {
			$data['module_poster_status_instagram'] = $this->config->get('module_poster_status_instagram');
		}


		if (isset($this->request->post['module_poster_ssilfb'])) {
			$data['module_poster_ssilfb'] = $this->request->post['module_poster_ssilfb'];
		} else {
			$data['module_poster_ssilfb'] = $this->config->get('module_poster_ssilfb');
		}	
	

		if (isset($this->request->post['module_poster_status_facebook'])) {
			$data['module_poster_status_facebook'] = $this->request->post['module_poster_status_facebook'];
		} else {
			$data['module_poster_status_facebook'] = $this->config->get('module_poster_status_facebook');
		}


		if (isset($this->request->post['module_poster_ssiltw'])) {
			$data['module_poster_ssiltw'] = $this->request->post['module_poster_ssiltw'];
		} else {
			$data['module_poster_ssiltw'] = $this->config->get('module_poster_ssiltw');
		}	
	

		if (isset($this->request->post['module_poster_status_twitter'])) {
			$data['module_poster_status_twitter'] = $this->request->post['module_poster_status_twitter'];
		} else {
			$data['module_poster_status_twitter'] = $this->config->get('module_poster_status_twitter');
		}


		if (isset($this->request->post['module_poster_ssilvk'])) {
			$data['module_poster_ssilvk'] = $this->request->post['module_poster_ssilvk'];
		} else {
			$data['module_poster_ssilvk'] = $this->config->get('module_poster_ssilvk');
		}	
	

		if (isset($this->request->post['module_poster_status_vk'])) {
			$data['module_poster_status_vk'] = $this->request->post['module_poster_status_vk'];
		} else {
			$data['module_poster_status_vk'] = $this->config->get('module_poster_status_vk');
		}	


			if (isset($this->request->post['module_poster_ssilyt'])) {
			$data['module_poster_ssilyt'] = $this->request->post['module_poster_ssilyt'];
		} else {
			$data['module_poster_ssilyt'] = $this->config->get('module_poster_ssilyt');
		}	
	

		if (isset($this->request->post['module_poster_status_youtube'])) {
			$data['module_poster_status_youtube'] = $this->request->post['module_poster_status_youtube'];
		} else {
			$data['module_poster_status_youtube'] = $this->config->get('module_poster_status_youtube');
		}	
		
		
		
		
		/*цветовая схема*/		
		
		if (isset($this->request->post['module_poster_background'])) {
			$data['module_poster_background'] = $this->request->post['module_poster_background'];
		} elseif(!empty($this->config->get('module_poster_background'))) {
			$data['module_poster_background'] = $this->config->get('module_poster_background');
		} else {
			$data['module_poster_background'] = '#efece7';
		}
		
		
		
		if (isset($this->request->post['module_poster_osncvet'])) {
			$data['module_poster_osncvet'] = $this->request->post['module_poster_osncvet'];
		} elseif(!empty($this->config->get('module_poster_osncvet'))) {
			$data['module_poster_osncvet'] = $this->config->get('module_poster_osncvet');
		} else {
			$data['module_poster_osncvet'] = '#37464e';
		}
		
		if (isset($this->request->post['module_poster_dopcvet'])) {
			$data['module_poster_dopcvet'] = $this->request->post['module_poster_dopcvet'];
		} elseif(!empty($this->config->get('module_poster_dopcvet'))) {
			$data['module_poster_dopcvet'] = $this->config->get('module_poster_dopcvet');
		} else {
			$data['module_poster_dopcvet'] = '#27363e';
		}
		
		
				if (isset($this->request->post['module_poster_ssilmenu'])) {
			$data['module_poster_ssilmenu'] = $this->request->post['module_poster_ssilmenu'];
		} elseif(!empty($this->config->get('module_poster_ssilmenu'))) {
			$data['module_poster_ssilmenu'] = $this->config->get('module_poster_ssilmenu');
		} else {
			$data['module_poster_ssilmenu'] = '#27363e';
		}
		
		
						if (isset($this->request->post['module_poster_ssilmenuhover'])) {
			$data['module_poster_ssilmenuhover'] = $this->request->post['module_poster_ssilmenuhover'];
		} elseif(!empty($this->config->get('module_poster_ssilmenuhover'))) {
			$data['module_poster_ssilmenuhover'] = $this->config->get('module_poster_ssilmenuhover');
		} else {
			$data['module_poster_ssilmenuhover'] = '#27363e';
		}

		
				if (isset($this->request->post['module_poster_tsvetceni'])) {
			$data['module_poster_tsvetceni'] = $this->request->post['module_poster_tsvetceni'];
		} elseif(!empty($this->config->get('module_poster_tsvetceni'))) {
			$data['module_poster_tsvetceni'] = $this->config->get('module_poster_tsvetceni');
		} else {
			$data['module_poster_tsvetceni'] = '#f44336';
		}	
		
		
		
		if (isset($this->request->post['module_poster_tsvetknopki'])) {
			$data['module_poster_tsvetknopki'] = $this->request->post['module_poster_tsvetknopki'];
		} elseif(!empty($this->config->get('module_poster_tsvetknopki'))) {
			$data['module_poster_tsvetknopki'] = $this->config->get('module_poster_tsvetknopki');
		} else {
			$data['module_poster_tsvetknopki'] = '#36454d';
		}		
		
		if (isset($this->request->post['module_poster_tsvetknopkihover'])) {
			$data['module_poster_tsvetknopkihover'] = $this->request->post['module_poster_tsvetknopkihover'];
		} elseif(!empty($this->config->get('module_poster_tsvetknopkihover'))) {
			$data['module_poster_tsvetknopkihover'] = $this->config->get('module_poster_tsvetknopkihover');
		} else {
			$data['module_poster_tsvetknopkihover'] = '#4c5b63';
		}
		
		
			if (isset($this->request->post['module_poster_tsvetdopknopki'])) {
			$data['module_poster_tsvetdopknopki'] = $this->request->post['module_poster_tsvetdopknopki'];
		} elseif(!empty($this->config->get('module_poster_tsvetdopknopki'))) {
			$data['module_poster_tsvetdopknopki'] = $this->config->get('module_poster_tsvetdopknopki');
		} else {
			$data['module_poster_tsvetdopknopki'] = '#66b7ca';
		}	
		
				if (isset($this->request->post['module_poster_tsvetdopknopkihover'])) {
			$data['module_poster_tsvetdopknopkihover'] = $this->request->post['module_poster_tsvetdopknopkihover'];
		} elseif(!empty($this->config->get('module_poster_tsvetdopknopkihover'))) {
			$data['module_poster_tsvetdopknopkihover'] = $this->config->get('module_poster_tsvetdopknopkihover');
		} else {
			$data['module_poster_tsvetdopknopkihover'] = '#36454d';
		}	

				if (isset($this->request->post['module_poster_tsvetpoisk'])) {
			$data['module_poster_tsvetpoisk'] = $this->request->post['module_poster_tsvetpoisk'];
		} elseif(!empty($this->config->get('module_poster_tsvetpoisk'))) {
			$data['module_poster_tsvetpoisk'] = $this->config->get('module_poster_tsvetpoisk');
		} else {
			$data['module_poster_tsvetpoisk'] = '#66b7ca';
		}	
		
						if (isset($this->request->post['module_poster_tsvetpoiskhover'])) {
			$data['module_poster_tsvetpoiskhover'] = $this->request->post['module_poster_tsvetpoiskhover'];
		} elseif(!empty($this->config->get('module_poster_tsvetpoiskhover'))) {
			$data['module_poster_tsvetpoiskhover'] = $this->config->get('module_poster_tsvetpoiskhover');
		} else {
			$data['module_poster_tsvetpoiskhover'] = '#59a3b5';
		}	
		
		
							if (isset($this->request->post['module_poster_tsvetikonki'])) {
			$data['module_poster_tsvetikonki'] = $this->request->post['module_poster_tsvetikonki'];
		} elseif(!empty($this->config->get('module_poster_tsvetikonki'))) {
			$data['module_poster_tsvetikonki'] = $this->config->get('module_poster_tsvetikonki');
		} else {
			$data['module_poster_tsvetikonki'] = '#66b7ca';
		}
		
		
									if (isset($this->request->post['module_poster_zagolovok'])) {
			$data['module_poster_zagolovok'] = $this->request->post['module_poster_zagolovok'];
		} elseif(!empty($this->config->get('module_poster_zagolovok'))) {
			$data['module_poster_zagolovok'] = $this->config->get('module_poster_zagolovok');
		} else {
			$data['module_poster_zagolovok'] = '#66b7ca';
		}
		
		
		
									if (isset($this->request->post['module_poster_tsvetikonkihvr'])) {
			$data['module_poster_tsvetikonkihvr'] = $this->request->post['module_poster_tsvetikonkihvr'];
		} elseif(!empty($this->config->get('module_poster_tsvetikonkihvr'))) {
			$data['module_poster_tsvetikonkihvr'] = $this->config->get('module_poster_tsvetikonkihvr');
		} else {
			$data['module_poster_tsvetikonkihvr'] = '#66b7ca';
		}


		
		
											if (isset($this->request->post['module_poster_fonshapka'])) {
			$data['module_poster_fonshapka'] = $this->request->post['module_poster_fonshapka'];
		} elseif(!empty($this->config->get('module_poster_fonshapka'))) {
			$data['module_poster_fonshapka'] = $this->config->get('module_poster_fonshapka');
		} else {
			$data['module_poster_fonshapka'] = '#66b7ca';
		}
		
													if (isset($this->request->post['module_poster_cvetshapka'])) {
			$data['module_poster_cvetshapka'] = $this->request->post['module_poster_cvetshapka'];
		} elseif(!empty($this->config->get('module_poster_cvetshapka'))) {
			$data['module_poster_cvetshapka'] = $this->config->get('module_poster_cvetshapka');
		} else {
			$data['module_poster_cvetshapka'] = '#464646';
		}
		


								if (isset($this->request->post['module_poster_korzina'])) {
			$data['module_poster_korzina'] = $this->request->post['module_poster_korzina'];
		} elseif(!empty($this->config->get('module_poster_korzina'))) {
			$data['module_poster_korzina'] = $this->config->get('module_poster_korzina');
		} else {
			$data['module_poster_korzina'] = '#37464e';
		}

								if (isset($this->request->post['module_poster_korzinakolvo'])) {
			$data['module_poster_korzinakolvo'] = $this->request->post['module_poster_korzinakolvo'];
		} elseif(!empty($this->config->get('module_poster_korzinakolvo'))) {
			$data['module_poster_korzinakolvo'] = $this->config->get('module_poster_korzinakolvo');
		} else {
			$data['module_poster_korzinakolvo'] = '#f44336';
		}



		if (isset($this->request->post['module_poster_fonpodvala'])) {
			$data['module_poster_fonpodvala'] = $this->request->post['module_poster_fonpodvala'];
		} elseif(!empty($this->config->get('module_poster_fonpodvala'))) {
			$data['module_poster_fonpodvala'] = $this->config->get('module_poster_fonpodvala');
		} else {
			$data['module_poster_fonpodvala'] = '#36454d';
		}		

		if (isset($this->request->post['module_poster_zagpodvala'])) {
			$data['module_poster_zagpodvala'] = $this->request->post['module_poster_zagpodvala'];
		} elseif(!empty($this->config->get('module_poster_zagpodvala'))) {
			$data['module_poster_zagpodvala'] = $this->config->get('module_poster_zagpodvala');
		} else {
			$data['module_poster_zagpodvala'] = '#4cd0e2';
		}

		if (isset($this->request->post['module_poster_textpodvala'])) {
			$data['module_poster_textpodvala'] = $this->request->post['module_poster_textpodvala'];
		} elseif(!empty($this->config->get('module_poster_textpodvala'))) {
			$data['module_poster_textpodvala'] = $this->config->get('module_poster_textpodvala');
		} else {
			$data['module_poster_textpodvala'] = '#aab0b3';
		}
		
		
				/*стикеры*/		
		
		if (isset($this->request->post['module_poster_status_specsticker'])) {
			$data['module_poster_status_specsticker'] = $this->request->post['module_poster_status_specsticker'];
		} else {
			$data['module_poster_status_specsticker'] = $this->config->get('module_poster_status_specsticker');
		}	
		
		if (isset($this->request->post['module_poster_specsticker'])) {
			$data['module_poster_specsticker'] = $this->request->post['module_poster_specsticker'];
		} elseif(!empty($this->config->get('module_poster_specsticker'))) {
			$data['module_poster_specsticker'] = $this->config->get('module_poster_specsticker');
		} else {
			$data['module_poster_specsticker'] = '#de6767';
		}
		
			if (isset($this->request->post['module_poster_specstickertext'])) {
			$data['module_poster_specstickertext'] = $this->request->post['module_poster_specstickertext'];
		} elseif(!empty($this->config->get('module_poster_specstickertext'))) {
			$data['module_poster_specstickertext'] = $this->config->get('module_poster_specstickertext');
		} else {
			$data['module_poster_specstickertext'] = '#ffffff';
		}	
		
		


		if (isset($this->request->post['module_poster_status_specstickerjan'])) {
			$data['module_poster_status_specstickerjan'] = $this->request->post['module_poster_status_specstickerjan'];
		} else {
			$data['module_poster_status_specstickerjan'] = $this->config->get('module_poster_status_specstickerjan');
		}	
		
		if (isset($this->request->post['module_poster_specstickerjan'])) {
			$data['module_poster_specstickerjan'] = $this->request->post['module_poster_specstickerjan'];
		} elseif(!empty($this->config->get('module_poster_specstickerjan'))) {
			$data['module_poster_specstickerjan'] = $this->config->get('module_poster_specstickerjan');
		} else {
			$data['module_poster_specstickerjan'] = '#de6767';
		}
		
			if (isset($this->request->post['module_poster_specstickertextjan'])) {
			$data['module_poster_specstickertextjan'] = $this->request->post['module_poster_specstickertextjan'];
		} elseif(!empty($this->config->get('module_poster_specstickertextjan'))) {
			$data['module_poster_specstickertextjan'] = $this->config->get('module_poster_specstickertextjan');
		} else {
			$data['module_poster_specstickertextjan'] = '#ffffff';
		}	
		


				if (isset($this->request->post['module_poster_status_specstickerisbn'])) {
			$data['module_poster_status_specstickerisbn'] = $this->request->post['module_poster_status_specstickerisbn'];
		} else {
			$data['module_poster_status_specstickerisbn'] = $this->config->get('module_poster_status_specstickerisbn');
		}	
		
		if (isset($this->request->post['module_poster_specstickerisbn'])) {
			$data['module_poster_specstickerisbn'] = $this->request->post['module_poster_specstickerisbn'];
		} elseif(!empty($this->config->get('module_poster_specstickerisbn'))) {
			$data['module_poster_specstickerisbn'] = $this->config->get('module_poster_specstickerisbn');
		} else {
			$data['module_poster_specstickerisbn'] = '#8bad49';
		}
		
			if (isset($this->request->post['module_poster_specstickertextisbn'])) {
			$data['module_poster_specstickertextisbn'] = $this->request->post['module_poster_specstickertextisbn'];
		} elseif(!empty($this->config->get('module_poster_specstickertextisbn'))) {
			$data['module_poster_specstickertextisbn'] = $this->config->get('module_poster_specstickertextisbn');
		} else {
			$data['module_poster_specstickertextisbn'] = '#ffffff';
		}	

		
		
		
				if (isset($this->request->post['module_poster_status_specstickermpn'])) {
			$data['module_poster_status_specstickermpn'] = $this->request->post['module_poster_status_specstickermpn'];
		} else {
			$data['module_poster_status_specstickermpn'] = $this->config->get('module_poster_status_specstickermpn');
		}	
		
		if (isset($this->request->post['module_poster_specstickermpn'])) {
			$data['module_poster_specstickermpn'] = $this->request->post['module_poster_specstickermpn'];
		} elseif(!empty($this->config->get('module_poster_specstickermpn'))) {
			$data['module_poster_specstickermpn'] = $this->config->get('module_poster_specstickermpn');
		} else {
			$data['module_poster_specstickermpn'] = '#ba86ae';
		}
		
			if (isset($this->request->post['module_poster_specstickertextmpn'])) {
			$data['module_poster_specstickertextmpn'] = $this->request->post['module_poster_specstickertextmpn'];
		} elseif(!empty($this->config->get('module_poster_specstickertextmpn'))) {
			$data['module_poster_specstickertextmpn'] = $this->config->get('module_poster_specstickertextmpn');
		} else {
			$data['module_poster_specstickertextmpn'] = '#ffffff';
		}	
		
		


	


        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');
        $this->response->setOutput($this->load->view('extension/module/poster', $data));
    }

    protected function validate() {
        if (!$this->user->hasPermission('modify', 'extension/module/poster')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

     
        return !$this->error;
    }
	
	public function install() {
		$this->load->model('setting/event');
        $this->model_setting_event->addEvent('ajax_live_search', 'catalog/view/common/header/after', 'extension/module/live_search/injectLiveSearch');
	}
	

}

