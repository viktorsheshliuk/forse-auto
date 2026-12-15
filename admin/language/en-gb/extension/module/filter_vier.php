<?php
// Heading
$_['v_mod'] = '60';
$_['vers_mod'] = '3.0.'.$_['v_mod'];
$_['p_mod'] = 'FilterVier_SEO';
$_['heading_title'] = '<b><img src="view/image/filter_vier/fv_logo.png" style="width:30px; height:30px; border:0;"><span style="color:blue; line-height: 30px;">'.$_['p_mod'].'_v.'.$_['vers_mod'].'</span></b>';
$_['title'] = $_['p_mod'].'_v.'.$_['vers_mod'];
if(defined('PHP_MAJOR_VERSION') && defined('PHP_MINOR_VERSION')) {$versi_php = PHP_MAJOR_VERSION.'.'.PHP_MINOR_VERSION;}else{$versi_php = '?';}
$_['heading_title'] .= ' <span data-toggle="tooltip" title="site PHP '.$versi_php.'"><img src="view/image/filter_vier/helpis.png" style="border:0;"></span>';

//lang v.3
$_['lang'] = 'en-US';

//tab_nav
$_['text_general'] = 'General';
$_['text_langs'] = 'Language data';
$_['text_meta_tags'] = 'Meta-tags';
$_['text_seo_url'] = 'SEO_URL';
$_['text_hand_links'] = 'Landing-pages + Sitemap';
$_['text_lic'] = 'License';
$_['text_style_filter'] = 'my Styles';
$_['text_set_cats'] = 'Tuning in Categories';

//legnd
$_['legnd_clear_cache'] = 'Clear cache';
$_['legnd_clear_cache_yes'] = 'Cleared Cache!';
$_['legnd_close_success'] = 'Close a window';
$_['legnd_del_symbol'] = 'Del symbol:';
$_['help_del_symbol'] = 'Do not show the Currency symbol in the filter block';
$_['help_slider'] = 'Display prices as a slider.';
$_['legnd_step_slider'] = 'Price step in the slider:';
$_['help_step_slider'] = 'One number for the Step in the slider the prices for all Store currencies. If not specified, it is determined automatically from the basic settings of the Currency - the number of decimal places.';
$_['help_input_slider'] = 'Display in the slider input(window) for entering parameters';
$_['legnd_grid_slider'] = 'Grid:';
$_['help_grid_slider'] = 'Display grid in the slider';
$_['legnd_step_prs'] = 'Step price (for links) - separated by semicolons ( ; )';
$_['help_step_prs'] = 'If the price in the form of links, the Record a range of ending prices. Also, the field can be left blank - then will be automatically delimitation, broken up to 5 criteria. If you enter a single number, then it will be regarded as a criterion for the Step and it will be calculated criteria';
$_['legnd_themes'] = 'Theme filter:';
$_['help_themes'] = 'Select and connect the theme style filter. Their location and recommendations for creating your own are listed in the Module Description';
//$_['legnd_cats'] = 'Category';
$_['legnd_attrb'] = 'Attributes';
$_['legnd_gen_text_id'] = 'Generation text_id';
$_['legnd_optv'] = 'Options';
$_['legnd_prs'] = 'Price';
$_['legnd_psp'] = 'Specials';
$_['help_psp'] = 'It works only with the exception of the field of the settings Specials at the bottom - setting poles';
$_['legnd_manufs'] = 'Manufacturers';
$_['legnd_qnts'] = 'Quantity';
$_['legnd_nows'] = 'News';
$_['legnd_cache'] = 'Cache:';
$_['legnd_position'] = 'Bloc-items:';
$_['legnd_scroll_item'] = 'Scroll:';
$_['legnd_ajax_filter'] = 'AjaxFilter:';
$_['help_ajax_filter'] = 'ALL Filter on Ajax';
$_['legnd_ajax_filter_mobil'] = 'AjaxFilterMobil:';
$_['help_ajax_filter_mobil'] = '!!! Experimental functionality. Filter on Ajax only on Mobile devices. Do not turn on - '.$_['legnd_ajax_filter'];
$_['legnd_null_count'] = '<b style="font-size:13px">0 &ndash;&gt; </b><b style="color:red">X</b>';
$_['legnd_sort_quant'] = 'Out of stock -> down';
$_['legnd_is_quant'] = 'only Products in stock';
$_['legnd_view_posit'] = 'sort:';
$_['help_view_posit'] = 'The order of sorting this block in the filter on the site';
$_['legnd_mobil_versi'] = 'Mob.variant';
$_['legnd_select_checks'] = 'Form checkbox';
$_['help_select_checks'] = 'Set the look of checkbox. Recommendations for creating your own are listed in the Module Description';
$_['legnd_skin_slider'] = 'skinSlider';
$_['help_skin_slider'] = 'Style view for sliders (attributes and prices)';
$_['legnd_button'] = 'Button type';
$_['help_button'] = 'Buttons in the sliders (Apply), in the block CHOICE, in the filter parameters (displayed as buttons)';
$_['legnd_group_view'] = '(group)';
$_['help_clear_cache']   = 'If you are using caching filter requests that: - When Change the filter settings to create / change: catalogs, products, attributes, options, manufacturers - Be sure to clear the cache!';
$_['help_news_day'] = 'Day';
$_['help_news_text'] = 'Latest';
$_['help_cache'] = 'Enable caching of basic (static) Filter queries to the DataBase';
$_['help_select'] = 'Conclusion sequentially when selecting categories';
$_['help_position'] = 'The number of items in the disclosed bloc (attributes, options .....). For a list, you can specify a floating point number - to correct.';
$_['help_null_count'] = 'Do NOT display filter parameters with a zero quantity.';
$_['legnd_mini_sel'] = 'miniSel:';
$_['help_mini_sel'] = 'choice the minimum display unit';
$_['legnd_html_tag'] = 'htmlTags:';
$_['help_html_tag'] = 'Process html tags in attribute values (used to insert pictures). !!!Divisor in Attribute Values Must not be a semicolon';
$_['legnd_sub_cats'] = 'parent:';
$_['help_sub_cats'] = 'Show products in the Parent category taken from the Children';
$_['legnd_scrollis'] = 'lock.filter:';
$_['help_scrollis'] = 'Lock the position of the filter when selecting';
$_['legnd_chc'] = 'block CHOICE';
$_['help_chc'] = 'Display block CHOICE in the filter when filtering';
$_['legnd_attr_sep'] = 'Divider';
$_['help_attr_sep'] = 'Divisor/symbol between Attribute Values';
$_['legnd_img_wh'] = 'Size image in px - ';
$_['legnd_tabl_ats'] = 'tabl_ats';
$_['help_tabl_ats'] = 'Integrate tables from the module `Attribute Text Select`. !!!Be careful including this daw. When you remove this unit make sure to disable the checkbox.';
$_['help_sort_quant'] = 'Goods that are not available to move down the list, in any sort';
$_['help_is_quant'] = 'show Products only in stock, even if the status of the `Availability` block is not enabled';
$_['help_gen_text_id'] = 'After installing the module, or the addition, or changes in the list of products - always generate text id. Generate after selecting all the necessary parameters. If you are using the SEO URL filter parameters, then check the tab `'.$_['text_seo_url'].'`, and possibly Re-generate and Record the SEO URL';
$_['help_scroll_item']   = 'Use in the block scroll if more parameters than block-items. This list will be open, approximately, to the number of rows that provide the unit-items (It all depends on the size of the checkbox)';
$_['legnd_not_dislay'] = 'min parameters:';
$_['help_not_dislay'] = 'The minimum number of parameters in one filter unit. Smaller - do NOT display';

//sort_default
$_['legnd_sort_default'] = 'Sort:';
$_['help_sort_default'] = 'Sort Goods by default';
$_['legnd_sort_name'] = 'By name';
$_['legnd_sort_model'] = 'By model';
$_['legnd_sort_price'] = 'By price';
$_['legnd_sort_price_desc'] = 'By price(descending)';
$_['legnd_sort_rating_desc'] = 'By rating(descending)';
$_['legnd_sort_viewed_desc'] = 'By viewing(descending)';
$_['legnd_sort_date_added_desc'] = 'By latest(descending)';
$_['legnd_sort_quantity_desc'] = 'By quantity(descending)';
$_['legnd_sort_random'] = 'Random(!!! Increases the load)';

//lang_legend
$_['_legend_title'] = 'Name of the Filter (Header):';
//$_['_legend_category'] = 'Name block Category:';
$_['_legend_attr'] = 'Name block Attributes:';
$_['_legend_option'] = 'Name block Options:';
$_['_legend_manuf'] = 'Name block Brands:';
$_['_legend_qnts'] = 'Name block "Available":';
$_['_legend_nows'] = 'Name block "Latest":';
$_['_legend_psp'] = 'Name block "Discounted products":';
$_['_legend_choice'] = 'Name block "Your choice":';
$_['_legend_price'] = 'Name block "Price":';
$_['_legend_thousands_sep'] = 'Symbol of the group of thousands in a price (for example 2`000`528):';
$_['_legend_between_price'] = 'Symbol between min-max prices (for example 200 - 2589):';
$_['_legend_prc_start'] = 'Beginning in the Price (if the Price list, for example "to"):';
$_['_legend_clears'] = 'Name of the button "Clear" in the "Your choice" or block sliders to remove:';
$_['_legend_apply'] = 'The name of the button "Apply" in the block sliders:';
$_['_legend_more'] = 'The name "show more" when disclosing the list of parameters:';
$_['_legend_hide'] = 'The name "Hide" at the closing of the list of parameters:';
$_['_legend_remove_position'] = 'The name "Remove This Item" in the tag &lt;a&gt; for the "title" to select the parameter:';
$_['_legend_aj_bloc_txt'] = '<b>AjaxFilter:</b> The text in the selection pop-up block (before the number):';
$_['_legend_aj_bloc_btn'] = '<b>AjaxFilter:</b> The name of the button in the pop-up selection box (for example, Show):';
//end lang_legend

//SEO - Meta-tags
$_['legnd_meta_tags'] = 'Meta-tags:';
$_['help_meta_tags'] = 'Enable generation (display) of meta-tags: robots, canonical, meta-description, keywords, title, H1(Heading), Description and Breadcrumb';
$_['legnd_redir_url'] = 'Control URL';
$_['help_redir_url'] = 'Control the sequence/order in the URL. Remove from the address bar the parametr that are no longer involved in the filtration.';
$_['legnd_del_host'] = 'URL without Domain:';
$_['help_del_host'] = 'URL in parameters filter without http[s]://you_site.dom/';
$_['legnd_url_js'] = 'href js:';
$_['help_url_js'] = 'When the prohibition on indexing is triggered with the selected parameters, use javascript links.';
$_['legnd_not_found_404'] = '404:';
$_['help_not_found_404'] = 'At zero quantity of the goods, sends the string HTTP status code 404';
$_['legnd_noindex_rel'] = 'nofollow-&lt;a&gt;:';
$_['help_noindex_rel'] = 'Set Attribute rel=`nofollow` in tag A, if this link to be in the block which is folded (the parameter has a checkbox set on a pink background)';
$_['legnd_noindex_rel_nopp'] = 'nofollow-&lt;a&gt; except landing pages:';
$_['help_noindex_rel_nopp'] = 'Set Attribute rel=`nofollow` in all links of the filter, except for links from landing pages';
$_['legnd_set_filter_to_base'] = 'set-filter to base:';
$_['help_set_filter_to_base'] = 'Consider setting Filter on pages Category/Manufacturer/Promotions setting: `noindex-page`, `noindex-sort_lim:`, `robots:`, `canonical` - consider `URL without Domain:`';

$_['legnd_noindex'] = 'noindex:';
$_['help_noindex'] = 'The number of the selected filter parameters, after which page to display the meta-tags `robots`. If 0 (zero) - display with all the selected parameters, except for those in `Landing pages`';
$_['legnd_noindex_page'] = 'noindex-page:';
$_['help_noindex_page'] = 'Display pages with pagination the meta-tags `robots`';
$_['legnd_no_opis_page'] = 'del-Descr-page:';
$_['help_no_opis_page'] = 'Description remove starting from page 2 (with pagination)';
$_['legnd_noindex_sort_lim'] = 'noindex-sort_lim:';
$_['help_noindex_sort_lim'] = 'Display pages with sort or limit meta-tag `robors`';
$_['legnd_noindex_all'] = 'bloc-all:';
$_['help_noindex_all'] = 'In addition to `noindex`. Take into account the number of selected parameters for all blocks, after which put meta-tag `robors`. If not checked - the calculation is based on the number of selected parameters in one block, and is limited by the number selected in the `canonical`';
$_['legnd_robot_text'] = 'robots:';
$_['help_robot_text'] = 'Text in meta-tag `robots`. Without the quotes. Default `none`';
$_['legnd_robot_ufun'] = 'robots-U-Fun:';
$_['help_robot_ufun'] = 'Custom Function to display meta-tag `robots`, which can be located in `/system/library/document.php` (example: setRobots) If empty, then use the internal functionality, which is tied to HTML-meta-tag `keywords` – must be present in the HTML-code';

//canonical
$_['legnd_canonical'] = 'canonical:';
$_['help_canonical'] = 'Indicate the allowed number of selected parameters, which can be in `canonical`. max - without restrictions';
$_['legnd_prev_next'] = 'prev/next:';
$_['help_prev_next'] = 'Include in `canonical` display prev/next';
$_['legnd_seo_page'] = 'SEO_URL page:';
$_['help_seo_page'] = 'If you use the SEO_URL for Pagination pages, then indicate its complete SEO_URL without digits. If a dash is used, also specify (For example, `page-`). Used to form `canonical` with prev/next';

$_['legnd_link_pages'] = 'landing pages:';
$_['help_link_pages'] = 'Using data Meta-tags from tab `landing pages` - (have an advantage over the auto-generated)';
$_['legnd_h_head'] = 'Add Header:';
$_['help_h_head'] = 'Add selected parameters to Header - H1';
$_['legnd_pole_h1'] = 'H1:';
$_['help_pole_h1'] = 'Use for Headline-H1 data out of HTML-tag_H1 in Categories/Manufacturers (Used where there is a HTML-tag H1)';
$_['legnd_h_descript'] = 'Add Discription:';
$_['help_h_descript'] = 'With setting to create a new (generated) description';
$_['legnd_h_descript_base'] = 'base:';
$_['help_h_descript_base'] = 'Use a template from the base description';
$_['legnd_h_descript_base_plus'] = 'base+:';
$_['help_h_descript_base_plus'] = 'Is added to the basic pattern generated by the pattern description';
$_['legnd_pole_descript'] = 'Field:';
$_['help_pole_descript'] = 'Specify which field to use for the query. By default - description';
$_['legnd_no_param_opis'] = 'no_param_opis:';
$_['help_no_param_opis'] = 'Do not display the name of the Parameters in the auto-Description';
$_['legnd_no_param_meta'] = 'no_param_meta:';
$_['help_no_param_meta'] = 'Do not display the name of the Parameters in the auto-Meta-tags: title, description, keywords, H1';
$_['legnd_str_to_lower'] = 'lowercase:';
$_['help_str_to_lower'] = 'Show Category name and all Filter parameters in the auto-Meta-tags: title, description, keywords, H1 and the Description in the lower case, except names of Manufacturers';
$_['legnd_count_param_meta'] = 'Number of values:';
$_['help_count_param_meta'] = 'The number of displayed Values in the block of Attributes, Options, Manufacturers, etc. in Meta Tags and Description (if empty or 0 - displays all parameters)';

$_['legend_meta_title'] = 'HTML-tag Title';
$_['legend_meta_description'] = 'Meta-tag Description';
$_['legend_meta_h_head'] = 'HTML-tag H1 - Header';
$_['legend_devide_in_pos'] = 'punctuation mark between Parameter Values'; 
$_['legend_devide_pos'] = 'punctuation mark between Parameters';
$_['legend_no_keywords'] = 'Exceptions in Keywords';
$_['help_no_keywords'] = 'beginning of words (their derivatives), which will not be listed in `keywords` (Numbers and Words less than three letters are not automatically included in `keywords`). If set * - then `keywords` will be empty';

$_['help_leave_blank'] = 'Any field that does not need to - you can leave this field blank';
$_['text_shablon'] = 'Description template';
$_['text_intermediate'] = 'Intermediate markers: in square brackets (Eng only lowercase letters, numbers, dashes, - ., and underscore _ )';
$_['text_category'] = 'Category';
$_['help_desc_category'] = $_['text_shablon'].' '.$_['text_category'].' of intermediate markers - [primer-1] - '.$_['text_intermediate'];
$_['text_manufacturer'] = 'Manufacturer';
$_['help_desc_manufacturer'] = $_['text_shablon'].' '.$_['text_manufacturer'].' of intermediate markers - [primer-1] - '.$_['text_intermediate'];
$_['text_markers'] = 'Markers';

$_['help_discript'] = '
<span class="jir">Markers info shop/`s:</span>
(used in all fields for Meta-tags, Description and Header (H1), including fields from the tab '.$_['text_hand_links'].', except keywords)
<b>[shop_name]</b> - Name shop
<b>[shop_address]</b> - Address shop
<b>[shop_email]</b> - Email shop
<b>[shop_url]</b> - Url shop
<b>[shop_telephone]</b> - Telephone shop

<span class="jir">Other single markers:</span>
<b>[name]</b> – Name marker '.$_['text_category'].' or '.$_['text_manufacturer'].'
<b>[image]</b> – Picture marker '.$_['text_category'].' or '.$_['text_manufacturer'].'

<span class="jir">Intermediate markers:</span> in square brackets (Eng only lowercase letters, numbers, dashes, - ., and underscore _ ), inside which are recorded <b>Parameter markers</b>
For example:
<b>[primer-1[</b> The text and the marker of the parameters themselves, for example <b>[attrb]</b> - a good choice <b>]/primer-1]</b>
where:
<b>[primer-1[</b> - Initial Intermediate Marker,
<b>]/primer-1]</b> - final Intermediate marker.

<span class="jir">Parameter markers:</span> (used in conjunction with <b>Intermediate markers</b>)
<b>[attrb]</b> - attributes
<b>[optv]</b> - options
<b>[manufs]</b> - manufacturers
<b>[prs]</b> - prices
<b>[psp]</b> – special prices
<b>[nows]</b> – latest
<b>[qnts]</b> – availability
<b>[page]</b> – page
<b>[count]</b> – quantity of goods

';

//breadcrumbs
$_['legnd_breadcrumbs'] = 'breadcrumbs:';
$_['help_breadcrumbs'] = 'Show selected Filter options in breadcrumbs';
$_['legnd_no_param_breadcrumbs'] = 'No Parameter Names:';
$_['help_no_param_breadcrumbs'] = 'Do not display the Parameter name in Breadcrumbs';
$_['legnd_str_to_lower_breadcrumbs'] = 'lowercase:';
$_['help_str_to_lower_breadcrumbs'] = 'Display name of the parameter in the breadcrumbs in lowercase, except manufacturer name. (The first letter will always be in the upper case)';
$_['legnd_breads_devide_in_pos'] = 'punctuation mark:';
$_['help_breads_devide_in_pos'] = 'Divisor in Bread crumbs between Parameters and inside Parameters';
$_['legnd_breadcrumbs_str_url'] = 'One line:';
$_['help_breadcrumbs_str_url'] = 'Display of all Parameters of the filter in a single line (not broken Parameters by links)';

$_['legnd_breads_str_length'] = 'Length string:';
$_['help_breads_str_length'] = 'Number of characters in the Breadcrumbs upon installation `One line` (if empty or 0 - displays all parameters)';
$_['legnd_breads_count'] = 'Quantity parameters:';
$_['help_breads_count'] = 'Number of parameters in Breadcrumbs (if empty or 0 - displays all parameters)';

//seo_url
$_['legnd_succ_gen_transl'] = 'Seo_url it generated, but is not recorded in the database';
$_['legnd_succ_add_transl'] = 'Seo_url recorded in the database';
$_['legnd_succ_add_discript'] = 'The descriptions are written in the DB';
$_['legnd_add_attribs_text'] = 'Generated text id!';
$_['legnd_seo_url'] = 'Enable seo url';
$_['help_seo_url'] = 'Use seo_url parameters';
$_['legnd_lang_translit'] = 'Language transliteration';
$_['help_lang_translit'] = 'From what language to translate into transliteration. Valid three languages: en, ru, ua';
$_['legnd_gen_transl'] = 'generate seo_url';
$_['help_gen_transl'] = 'Generate seo url (the database does not write!). To save the database - click Record';
$_['legnd_add_transl'] = 'Record';
$_['help_add_transl'] = 'Check for duplicates and Record seo_url DB';
$_['help_edit_transl'] = 'When editing seo-url, allowed length of no more than 150 symbol, and only Eng.letters(lowercase), numbers and dash "-" ';
$_['legnd_separators'] = 'divide';
$_['help_separators'] = 'Three different symbols between the parameters separated by a space (except letters, numbers and: & ? - . + /). The third may be slash / (Recommended: _ ~ / ). The First separates the Parameter Name (filter) from its values, the Second separates the Values themselves within one filter, and the Third divides into blocks of the filters themselves.';
$_['legnd_http_server'] = 'http_server';
$_['help_http_server'] = 'Use the `HTTPS_SERVER` constant from the `config.php` file, to form seo_url (used in rare cases, due to the web-server specification or some third-party modules by seo_url)';
$_['legnd_clear_table'] = 'Clear Table';
$_['help_clear_table'] = 'Clear the table SEO_URL parameters';
$_['legnd_succ_clear_table'] = 'Table cleared';
$_['legnd_clear_duble_links'] = 'Clear fields with duplicates';
$_['legnd_after_slash'] = '/';
$_['help_after_slash'] = 'Add at the end of seo_url parameters filter slash.';
$_['legnd_del_tire'] = '1 dash:';
$_['help_del_tire'] = 'Delete two or more dashes when generating a SEO_PRO.';
$_['legnd_control_pusto'] = 'clear fields:';
$_['help_control_pusto'] = 'When writing to the SEO_URL database, if there are empty fields in the block, then clear the whole block.';
$_['legnd_sort_url'] = 'URL Sort:';
$_['help_sort_url'] = 'Sort order in URL between blocks. Drag and drop &harr;';
$_['legnd_sort_url_in_param'] = 'Sorting URL within the block A.O.M:';
$_['help_sort_url_in_param'] = 'Use URL sorting from sort settings: Attributes(+groups of Attributes), Options, Manufacturer. (attention! - increases the load)';
//Error param
$_['error_separators'] = ' Not the correct divisors! ';
$_['error_duble_seo_url'] = ' There doubles seo_url ! ';
$_['error_duble_base_url'] = ' <b>Doubles seo_url the main table!</b> ';
$_['error_add_transl'] = 'Error recording transliteration or not generated seo_url !';
$_['help_canonic_view'] = 'Not output in canonical. If you have this parameter put the meta-tags `robots`';
//for_otlad
$_['help_show_link_slider'] = '!!!Temporarily. To view the correct attribute values for Seo_url generation, if there are Attribute Sliders. Do not write to the database with the checkbox enabled';
$_['help_add_group_trans'] = 'When generating seo_url, add attribute groups to the beginning of the Attribute.';

//hand_links
$_['list_link'] = 'Parameters Link:';
$_['button_filter'] = 'Filter';
$_['button_reset'] = 'Reset';
$_['legnd_short_link'] = 'Short Link';
$_['help_short_link'] = 'Use short link';
$_['help_name_route'] = 'Auto-Completed Field. If you enter a character % - will show a list';
$_['legnd_hl_name'] = 'Name';
$_['help_hl_name'] = 'Short name. Can be used in `Breadcrumbs` when displayed `'.$_['legnd_breadcrumbs_str_url'].'`';
$_['legnd_hl_category'] = 'Category';
$_['legnd_hl_manufacturer'] = 'Manufacturer';
$_['legnd_hl_special'] = 'Special';
$_['legnd_hl_route'] = 'Where:';
$_['help_hl_route'] = ' Choose where to display';
$_['legnd_hl_link'] = 'Parameters Link';
$_['help_hl_link'] = 'Enter the SEO_URL link for the Parameters, which is formed on the site in the Address bar. - Copy the desired SEO_URL from the address bar, !!!without Domain, without SEO_URL Categories (Manufacturer / Special) and on the edges without slashes';
$_['legnd_hl_short_link'] = 'Short Link';
$_['help_hl_short_link'] = 'If filled, then instead of the Parameters link. Must not contain slashes. Used when turned on `'.$_['legnd_short_link'].'`';
$_['help_hl_no_link'] = ' - Link for Parameters is not filled';
$_['error_hl_empty'] = 'Not selected';
$_['help_copy_tabl_hl'] = 'Copy data from previous table - `filter_vier_hand_links` in the new tables: `filter_vier_hl` and `filter_vier_hl_lang`';
$_['help_clear_tabl_hl'] = 'Clear tables: `filter_vier_hl` and `filter_vier_hl_lang`';

//sitemap
$_['legnd_site_map'] = 'Sitemap:';
$_['help_site_map'] = 'Include links from `landing pages` in Sitemap-module (sitemap.xml)';
$_['legnd_sitemap_fv'] = 'Separate sitemap:';
$_['help_sitemap_fv'] = 'Use a separate sitemap for the Filter. (when switched on, it switches off Sitemap-filter output for the other modules sitemap)';
$_['legnd_data_feed'] = 'Адрес sitemap:';
$_['help_data_feed'] = 'Address-link, which is available sitemap-filter';
$_['legnd_chek_sitemap_seo_url'] = 'sitemap-seo_url:';
$_['help_chek_sitemap_seo_url'] = '!!! Experimental functionality. Use seo_url for Sitemap. In the field, enter a name for the Sitemap. Example: sitemap_fv.xml';
$_['legnd_pref_uri'] = 'Language prefix:';
$_['help_pref_uri'] = 'for Sitemap. If another `Language Module` is installed, which uses Prefixes of languages in the URL for its processing, then specify the Prefix or list them separated by commas. Example: ru,en,ua';
$_['legnd_sm_http'] = 'Protocol:';
$_['help_sm_http'] = 'Specify the protocol according to the site settings';
$_['legnd_sm_changefreq'] = 'Update frequency:';
$_['help_sm_changefreq'] = 'Specify refresh rate';
$_['legnd_sm_priority'] = 'Priority:';
$_['help_sm_priority'] = 'Specify the priority';

//set_cats
$_['entry_category'] = 'Categories';
$_['entry_attribute'] = 'Attributes';
$_['entry_autocomplete'] = 'Autocomplete';
$_['help_set_cats'] = 'Choose for which <i>'.$_['entry_category'].'</i> will be displayed <i>'.$_['entry_attribute'].'</i> in the filter.';
$_['legnd_child_cats'] = '+Children:';
$_['help_child_cats'] = 'Take into account the selected Attributes for the child Categories';
$_['legnd_ignor_attrb'] = 'Ignore the rest:';
$_['help_ignor_attrb'] = 'For unselected Categories Attributes are not displayed in the filter. (For the filter, only the Attributes selected below in the selected Categories will be displayed '.$_['legnd_child_cats'].')';
$_['legnd_set_cats_status'] = 'Status:';
$_['help_set_cats_status'] = 'Use/enable advanced settings created in this tab.';

//home_page
$_['text_home_page'] = 'Filter on Home-page';
$_['legnd_home_page_status'] = 'Status:';
$_['help_home_page_status'] = 'Use Filter on the Home page of the site. Be sure to select a Category that will be taken into account in the filter on this page';

//my_style
$_['legnd_my_style_status'] = 'Use custom styles:';
$_['legnd_my_style_checks_galka'] = 'with checkbox:';
$_['legnd_ajax_bloc'] = 'Ajax block';
$_['legnd_main_set'] = 'Basic design';
$_['help_mobil_versi'] = 'Connect the style for the mobile version. With the style `mobil_versi`, the Button must have a name - filled in the Language data tab';
$_['legnd_main_set_width_mobil'] = '@media max-width (max.width)';
$_['legnd_main_set_head_filter'] = 'Header filter';
$_['legnd_main_set_filter_vier'] = 'All filter (without a header)';
$_['legnd_main_set_head_group'] = 'Group title';
$_['legnd_main_set_title_filter'] = 'Parameter Block - Title';
$_['legnd_main_set_block_param'] = 'Parameter Block - body';
$_['legnd_main_set_gorizont'] = 'Styles for horizontal filter placement';
$_['legnd_main_set_min_width_gorizont'] = 'Min block width';
$_['legnd_main_set_min_width_row'] = 'Minimum row width';
$_['legnd_main_set_param_gorizont'] = '`Price`,` Producer`,`Choice block` in a row';
$_['legnd_main_set_add_style'] = 'Add CSS code';
$_['legnd_onli_param_hidis'] = 'Opening over windows (when minimized)';
$_['legnd_blok_text_align'] = 'Block alignment';

$_['legnd_main_set_tec_vibor'] = 'Choice Block';
$_['legnd_main_set_tec_vibor_clear'] = 'Color button `clear`';
$_['legnd_main_set_tec_vibor_fon'] = 'Fon block';

$_['legnd_total_view'] = 'Form of quantity of goods';
$_['legnd_total_view_1'] = 'In brackets';
$_['legnd_total_view_2'] = 'Button - general';
$_['legnd_total_view_3'] = 'The button - other';

$_['text_primer'] = 'Example';
$my_style = array(
    'default' => 'Defaults'
    ,'hover' => 'When you hover'
    ,'active' => 'Active'
    ,'background_color' => 'Fon'
    ,'background' => 'Fon'
    ,'color' => 'Text color'
    ,'color_a' => 'Link color'
    ,'color_galka' => 'Jackdaw color'
    ,'border_color' => 'Frame Color'
    ,'border_width' => 'Frame Thickness'
    ,'border_radius' => 'Radius of corners'
    ,'border_top_left_radius' => '<span class="bt bl">Top.</span><span class="">Left</span>'
    ,'border_top_right_radius' => '<span class="">Top.</span><span class="bt br">Right</span>'
    ,'border_bottom_left_radius' => '<span class="bb bl">Bott.</span><span class="">Left</span>'
    ,'border_bottom_right_radius' => '<span class="">Bott.</span><span class="bb br">Right</span>'
    ,'width' => 'Width'
    ,'height' => 'Height'
    ,'font_weight' => 'Fat content of the text'
    ,'top' => 'Correct. by height'
    ,'bottom' => 'Correct. by height'
    ,'display_none' => 'Hide on Dekstop'
    ,'display' => 'Display'
    ,'padding' => 'Padding'
    ,'width_percent' => 'Width block'
    ,'width_countpercent' => 'Number of blocks in a row'
    ,'min_width_countpercent' => 'Number of columns in a block'
    ,'grid_bottom' => 'Correct. by height'
    ,'grid_pol_background' => 'Grid color'
    ,'grid_text_color' => 'Color numbers'
    ,'z_index' => 'Correct. by z-index'
    ,'corect_gorizont' => 'Correct. horizontal indent'
    ,'corect_vertical' => 'Correct. vertical indent'
    ,'text_align' => 'Text alignment'
    ,'icon_visi' => 'icon Show'
    ,'icon_hidi' => 'icon Hide'
);
foreach($my_style as $key => $val) {
    $_['legnd_css_'.$key] = $val;
}
//skin_slider
$skin_slider = array(
    'bar' => 'Band'
    ,'line' => 'Background under the band'
    ,'slider' => 'Sliders'
    ,'single' => 'Numbers above the sliders (used in attribute sliders)'
    ,'grid' => 'Scale'
);
foreach($skin_slider as $key => $val) {
    $_['legnd_skin_slider_'.$key] = $val;
}
//ajax_bloc
$_['help_ajax_bloc_langs_data'] = '<b class="color_red">!!! Fill in the fields</b> for <b>AjaxFilter</b> in the tab <b>`'.$_['text_langs'].'`</b>';
$ajax_bloc = array(
    'bloc_primenit' => 'Block location'
    ,'display' => 'Place at bottom of filter'
    ,'bloc_aj_all' => 'Common styles for the whole block'
    ,'aj_bloc_txt' => 'Styles before quantity'
    ,'ajx_total_prod' => 'Styles for quantity'
    ,'aj_bloc_btn' => 'Styles button `Show`'
    ,'aj_blc_del' => 'Styles button `Delete`'
);
foreach($ajax_bloc as $key => $val) {
    $_['legnd_ajax_bloc_'.$key] = $val;
}

//setting_poles
$_['legnd_setting_poles'] = 'setting poles:';
$_['help_setting_poles'] = 'Connecting additional requests to the `Database`. Also used for integration with some modules';
//$_['legnd_rating'] = 'rating';
//$_['help_rating'] = 'If using the Rating in the product - to include';
$_['legnd_plus_nat_sort_attrb'] = '+natural_sort_attrb';
$_['help_plus_nat_sort_attrb'] = 'Add Natural Sorting for Attribute Values, in which the order of alphanumeric strings will be familiar to human. Usually used for digital values (8, 10, 40, 200, 1000). (!!!Increases the load)';
$_['legnd_plus_sort_name'] = '+sort_name';
$_['help_plus_sort_name'] = 'Add to the default sorting of the Goods (`sort_order`), sorting by product Name. (!!!Increases the load)';
$_['legnd_plus_sort_id'] = '+sort_id';
$_['help_plus_sort_id'] = 'Add sorting to Product sort by `product_id`';
$_['legnd_special'] = 'Specials';
$_['help_special'] = 'Consider in Filter Specials prices. Without inclusion - there will be no Specials block on the website';
$_['legnd_discount'] = 'discount';
$_['help_discount'] = 'Consider discount prices in Filter';
$_['legnd_nalog'] = 'Taxes';
$_['help_nalog'] = 'Consider in Filter Tax Ratio';
$_['legnd_mult_store'] = 'Multi-Store';
$_['help_mult_store'] = 'Enable - if several stores are used on the site';
$_['legnd_fix_product_series'] = 'fix product_series';
$_['help_fix_product_series'] = 'Implementation with module `Product Series` (to the table `product_master`). !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';
$_['legnd_fix_attrtool'] = 'fix attrtool';
$_['help_fix_attrtool'] = 'Implementation with module `AO Tooltips` - tooltips for Attributes. !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';
$_['legnd_fix_opttool'] = 'fix opttool';
$_['help_fix_opttool'] = 'Implementation with module `AO Tooltips` - tooltips for Options. !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';
//experiment
$_['legnd_fix_hyper_product_models'] = 'fix hyper_product_models';
$_['help_fix_hyper_product_models'] = 'Implementation with module `Hyper Product Models` (to the table `hpmodel_product_hidden`). !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';
$_['legnd_fix_kit_series'] = 'fix kit_series';
$_['help_fix_kit_series'] = 'Implementation with module `KIT SERIES` (to the table `kjseries_product_hidden`). !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';
$_['legnd_fix_product_groups'] = 'fix Products for customer groups';
$_['help_fix_product_groups'] = 'Implementation with module `Products for customer groups`. !!!Be attentive, including this daw. When you remove this unit make sure to disable the checkbox.';

//block-filter
$_['text_status'] = 'Status';
$_['help_status'] = 'Display this block on the site in the filter';
$_['text_inout'] = 'InOut';
$_['help_inout'] = '(Filter on the basis of `AND` | `OR`) - if enabled, then when parameters are selected in one block, a set occurs, and between blocks - an exception. If jackdaws not - immediately goes exception';
$_['text_count'] = 'Count';
$_['text_quant'] = '+ quant';
$_['help_quant'] = 'Show Options with zero quantity';
$_['text_sort'] = 'Sort';
$_['text_button'] = 'Buttos';
$_['text_success_user_css'] = 'User Style is recorded!';
$_['text_slider'] = 'Slider';
$_['help_slider_attrb'] = 'If you display the Attributes block in the form of a slider, then the values in the Attributes should have a digital form (digits with two decimal places through the dot are allowed !!!)';
$_['legnd_slider_step'] = 'Step in slider:';
$_['help_slider_step'] = 'One number for a step in the Sliders of all Attributes. If empty, then 1. You can list for each ID-attribute your Step through the dash. Between the data - a semicolon. (Example: 23-1; 21-0.2) For non-listed attributes Step 1';
$_['text_link'] = 'Link';
$_['text_select'] = 'Select';
$_['text_radio'] = 'radio';
$_['text_image'] = 'image';
$_['text_null_position'] = '';
$_['legnd_null_position'] = 'Roll up';
$_['legnd_display'] = 'Display as:';

$_['text_zapis'] = 'Record';
$_['legnd_lic'] = 'Enter the license key:';
$_['bott_lic'] = 'Activate';
$_['legnd_get_key'] = 'Activate License Key:';
$_['bott_get_key'] = 'Request';
$_['err_time_out'] = 'Limit is exceeded.';
$_['err_no_domen'] = 'No data on the domain.';
$_['err_bag_domen'] = 'ERROR domain.';
$_['err_no_prod'] = 'ERROR product.';
$_['err_error'] = 'The request failed.';
$_['visit_mail'] = 'Request sent for processing. Contact the developer: vier9@ukr.net (In the letter Indicate your domain, order number and where you purchased the module)';
$_['text_visual_editor'] = 'Visual editor (On/off). !!! When recording to disable visual editor.';

//suss
$_['text_succ_record'] = 'Recorded';
$_['text_succ_update'] = 'Data updated';
$_['text_succ_remove'] = 'Removed';
$_['text_succ_copy'] = 'Data copied';

//popup
$_['text_popup'] = 'You go to another tab.<br />Save data?';
$_['text_saved'] = 'Saved';
$_['text_remove'] = 'Remove?';

//ohters
$_['legnd_diap_mark'] = 'symbol:';
$_['help_diap_mark'] = 'One unique sign for the range, for example ~';
$_['legnd_diap_step'] = 'Attribute step:';
$_['help_diap_step'] = 'One number for the range step of all attributes. If it is empty, then 1. Or for each ID-attribute, list your Step through the dash. Between data - a semicolon. For example: 18-1;21-0.2';
$_['text_avtor'] = 'See module update, as well as other developments of the author';

/*==============*/
// Text
$_['text_module'] = 'Modules';
$_['text_success'] = 'Success: You have modified module!';
$_['text_edit'] = 'Editing module';
$_['text_home'] = 'Home';
$_['text_yes'] = 'Yes';
$_['text_no'] = 'No';
$_['text_left'] = 'Left';
$_['text_right'] = 'Right';
$_['text_center'] = 'Centered';
$_['text_full_width'] = 'Full width';
$_['text_clear'] = 'clear';
$_['text_all'] = 'all';
$_['text_group'] = 'groups';
$_['button_save'] = 'Save';
$_['button_cancel'] = 'Cancel';
$_['button_apply'] = 'Apply';
$_['button_edit'] = 'Edit';
$_['button_yes'] = 'Yes';
$_['button_copy'] = 'Copy';
$_['button_add'] = 'Add';
$_['button_clear'] = 'Clear';

//help_button
$_['help_button_apply'] = 'Save and stay on page';
$_['help_button_save'] = 'Save and exit';
$_['help_button_exit'] = 'Exit';

// Entry
$_['entry_status'] = 'Status Filter:';
$_['entry_status_main'] = 'Status Filter:';
$_['help_status_main'] = 'Enable/Disable the entire Filter. NOTE - For each block parameters (attributes, options, etc.) is your status';
$_['entry_description'] = 'Description';

// Error
$_['error_permission'] = 'Warning: You do not have permission to modify module!';

//v.1 Text-layout
$_['text_content_top']    = 'Content Top';
$_['text_content_bottom'] = 'Content Bottom';
$_['text_column_left']    = 'Column Left';
$_['text_column_right']   = 'Column Right';

$_['entry_layout']        = 'Layout:';
$_['entry_position']      = 'Position:';
$_['entry_sort_order']    = 'Sort Order:';

?>