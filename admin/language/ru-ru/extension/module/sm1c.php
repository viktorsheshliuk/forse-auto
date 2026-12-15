<?php
// *	@source		See SOURCE.txt for source and other copyright.
// *	@license	GNU General Public License version 3; see LICENSE.txt

// Heading
$_['heading_title']    = '1C Сирнхронизация';

$_['text_module']      = 'Модули';
$_['text_success']     = 'Настройки успешно изменены!';
$_['text_edit']        = 'Редактирование';
$_['text_order_access']        = 'Авторизауция для отправки заказов в 1С';
$_['text_updateproduct_access']        = 'Авторизауция для получения списка товаров с 1С';
$_['text_cron_key']        = 'Настройки выполнения задачи по крону';

$_['entry_update_code']        = 'Поле для обновлений товаров';
$_['entry_update_code_1']        = 'Поле №2 для обновлений товаров';
$_['entry_pass_order_1c']        = 'Пароль для получения токена в 1С';
$_['entry_login_order_1c']        = 'Логин для получения токена в 1С';
$_['entry_pass_getproduct_1c']        = 'Парроль для получения товаров с 1С';
$_['entry_login_getproduct_1c']        = 'Логин для получения товаров с 1С';
$_['entry_cron_key']        = 'Ключ выполнения задачи по крон';
$_['entry_attr_group_id']        = 'ID Группы атрибутов для создаваемого атрибута (если такогового нет на сайте)';
$_['entry_update_product_status']        = 'Действие с товаров которого нет в наличии';
$_['entry_add_product_parent_cat']       = 'Добавлять товары в родительскую категорию';

$_['text_cron_key']        = 'Ссылка крон (обновить товары)';
$_['text_cron_key_help']        = 'Укажите ключ для выполнения задачи крон. ';
$_['text_update_status']        = 'Отключать товар. ';
$_['text_update_status_in_stok']        = 'Проставлять наличие на складе  0. ';




$_['help_entry_update_code']        = 'Если указано оба поля то обновление будет происходить по обом полям.';
$_['help_update_product_status']        = 'Что именно делать с товаром который не пришел по АПИ. Отключать в магазине иили просто менять статус.';
$_['help_add_product_parent_cat']        = 'Если выбрано значение да , то товар будут добавлен не только в категорию которая пришла по АПИ но и во все родительские категори.';



// Entry
$_['entry_status']     = 'Статус';

// Error
$_['error_permission'] = 'У вас недостаточно прав для внесения изменений!';