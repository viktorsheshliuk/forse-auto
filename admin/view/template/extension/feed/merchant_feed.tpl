<?php echo $header; ?><?php echo $column_left; ?>
<div id="content">
  <div class="page-header">
    <div class="container-fluid">
      <div class="pull-right">
        <button type="submit" form="form-account" data-toggle="tooltip" title="<?php echo $button_save; ?>" class="btn btn-primary"><i class="fa fa-save"></i></button>
        <a href="<?php echo $cancel; ?>" data-toggle="tooltip" title="<?php echo $button_cancel; ?>" class="btn btn-default"><i class="fa fa-reply"></i></a></div>
      <h1><?php echo $heading_title; ?></h1>
      <ul class="breadcrumb">
        <?php foreach ($breadcrumbs as $breadcrumb) { ?>
        <li><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <div class="container-fluid">
    <?php if ($error_warning) { ?>
    <div class="alert alert-danger"><i class="fa fa-exclamation-circle"></i> <?php echo $error_warning; ?>
      <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    <?php } ?>
    <div class="panel panel-default">
      <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-pencil"></i> <?php echo $text_edit; ?></h3>
      </div>
      <div class="panel-body">
        <form action="<?php echo $action; ?>" method="post" enctype="multipart/form-data" id="form-account" class="form-horizontal">
			<ul class="nav nav-tabs">
				<li class="active"><a href="#tab-general" data-toggle="tab"><?php echo $tab_general; ?></a></li>
				<li><a href="#tab-data" data-toggle="tab"><?php echo $tab_data; ?></a></li>
				<li><a href="#tab-info" id="info" data-toggle="tab"><?php echo $tab_info; ?></a></li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane active" id="tab-general">
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-status"><?php echo $entry_status; ?></label>
						<div class="col-sm-10">
						  <select name="merchant_feed_status" id="input-status" class="form-control">
							<?php if ($merchant_feed_status) { ?>
							<option value="1" selected="selected"><?php echo $text_enabled; ?></option>
							<option value="0"><?php echo $text_disabled; ?></option>
							<?php } else { ?>
							<option value="1"><?php echo $text_enabled; ?></option>
							<option value="0" selected="selected"><?php echo $text_disabled; ?></option>
							<?php } ?>
						  </select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-language-id"><?php echo $entry_lang; ?></label>
						<div class="col-sm-10">
						  <select id="input-language-id" name="merchant_feed_language_id" class="form-control">
						  <?php foreach ($languages as $language) { ?>
						  <?php if ($language['language_id'] == $language_id) { ?>
						  <option value="<?php echo $language['language_id']; ?>" selected="selected"><?php echo $language['name']; ?></option>
						  <?php } else { ?>
						  <option value="<?php echo $language['language_id']; ?>"><?php echo $language['name']; ?></option>
						  <?php } ?>
						  <?php } ?>
						  </select>
						</div>
					</div>		    
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-store-id"><?php echo $entry_store; ?></label>
						<div class="col-sm-10">
						  <select id="input-store-id" name="merchant_feed_store_id" class="form-control">
							<option value="0" selected="selected"><?php echo $text_default_store; ?></option>
						  <?php foreach ($stores as $store) { ?>
						  <?php if ($store['store_id'] == $store_id) { ?>
						  <option value="<?php echo $store['store_id']; ?>" selected="selected"><?php echo $store['name']; ?></option>
						  <?php } else { ?>
						  <option value="<?php echo $store['store_id']; ?>"><?php echo $store['name']; ?></option>
						  <?php } ?>
						  <?php } ?>
						  </select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-save-file"><?php echo $entry_save_file; ?></label>
						<div class="col-sm-10">
						  <select id="input-save-file" name="merchant_feed_save_file" class="form-control">
							<?php if ($merchant_feed_save_file) { ?>
								<option value="1" selected="selected"><?php echo $text_yes; ?></option>
								<option value="0"><?php echo $text_no; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_yes; ?></option>
								<option value="0" selected="selected"><?php echo $text_no; ?></option>
							<?php } ?>

						  </select>
						  <?php echo $text_save_file; ?>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-title"><?php echo $entry_feed_title; ?></label>
						<div class="col-sm-10">
							  <input type="text" name="merchant_feed_title" value="<?php echo $merchant_feed_title; ?>" id="input-title" class="form-control" />
						</div>
					</div>	
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-description"><?php echo $entry_feed_description; ?></label>
						<div class="col-sm-10">
							  <input type="text" name="merchant_feed_description" value="<?php echo $merchant_feed_description; ?>" id="input-description" class="form-control" />
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-data-feed"><?php echo $entry_data_feed; ?></label>
						<div class="col-sm-10">
						  <textarea rows="2" readonly id="input-data-feed" class="form-control"><?php echo $data_feed; ?></textarea>
						   <?php echo $text_feed_notice; ?>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-feed-cron-key"><?php echo $entry_data_feed_cron_key; ?></label>
						<div class="col-sm-10">
						<div class="input-group">
							<input type="text" name="merchant_feed_cron_key" value="<?php echo $merchant_feed_cron_key; ?>" id="input-feed-cron-key" class="form-control" />
							<span class="input-group-btn">
    							<button id="button-generate-cron-key" onclick="str_rand();" type="button" class="btn btn-info" data-toggle="tooltip" title="" data-original-title="<?php echo $text_generate; ?>"><i class="fa fa-cog"></i></button>
    						</span>
						</div>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-data-feed-cron"><?php echo $entry_data_feed_cron; ?></label>
						<div class="col-sm-10">
						  <textarea name="merchant_feed_data_feed_cron" rows="2" readonly id="input-data-feed-cron" class="form-control"><?php echo $data_feed_cron; ?></textarea>
						  <?php echo $text_feed_generate; ?>
						</div>
					</div>
				</div>				
				<div class="tab-pane" id="tab-data">
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-stock"><?php echo $entry_product_stock; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-stock" name="merchant_feed_product_stock" class="form-control">
							<?php if ($merchant_feed_product_stock) { ?>
								<option value="1" selected="selected"><?php echo $text_yes; ?></option>
								<option value="0"><?php echo $text_no; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_yes; ?></option>
								<option value="0" selected="selected"><?php echo $text_no; ?></option>
							<?php } ?>
						  </select>
						  <?php echo $text_feed_no_stock; ?>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-stock-status"><?php echo $entry_stock_status; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-stock-status" name="merchant_feed_product_stock_status[]" multiple="multiple" class="form-control">
							<option value=""><?php echo $text_not; ?></option>
							<?php foreach($stock_statuses as $status) { ?>
								<?php if(in_array($status['stock_status_id'], $merchant_feed_product_stock_status)) { ?>
								<option value="<?php echo $status['stock_status_id']; ?>" selected="selected"><?php echo $status['name']; ?></option>
								<?php } else { ?>
								<option value="<?php echo $status['stock_status_id']; ?>"><?php echo $status['name']; ?></option>
								<?php } ?>
							<?php } ?>
						  </select>
						  <?php echo $text_feed_stock_status; ?>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-gtin"><?php echo $entry_product_gtin; ?></label>
						<div class="col-sm-10">
							 <input type="text" name="merchant_feed_product_gtin" value="<?php echo $merchant_feed_product_gtin; ?>" id="input-product-gtin" class="form-control" />
							<a href="#" data-toggle="modal" data-target="#popup-sett"><?php echo $text_popup; ?></a>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-mpn"><?php echo $entry_product_mpn; ?></label>
						<div class="col-sm-10">
							 <input type="text" name="merchant_feed_product_mpn" value="<?php echo $merchant_feed_product_mpn; ?>" id="input-product-mpn" class="form-control" />
							<a href="#" data-toggle="modal" data-target="#popup-sett"><?php echo $text_popup; ?></a>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-adult"><?php echo $entry_product_adult; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-adult" name="merchant_feed_product_adult" class="form-control">
							<?php if ($merchant_feed_product_adult) { ?>
								<option value="1" selected="selected"><?php echo $text_yes; ?></option>
								<option value="0"><?php echo $text_no; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_yes; ?></option>
								<option value="0" selected="selected"><?php echo $text_no; ?></option>
							<?php } ?>

						  </select>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-condition"><?php echo $entry_product_condition; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-condition" name="merchant_feed_product_condition" class="form-control">
							<?php if ($merchant_feed_product_condition) { ?>
								<option value="1" selected="selected"><?php echo $text_new; ?></option>
								<option value="0"><?php echo $text_bu; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_new; ?></option>
								<option value="0" selected="selected"><?php echo $text_bu; ?></option>
							<?php } ?>

						  </select>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-id"><?php echo $entry_product_id; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-id" name="merchant_feed_product_id" class="form-control">
							<?php if ($merchant_feed_product_id) { ?>
								<option value="1" selected="selected">ProductID</option>
								<option value="0">Model</option>
							<?php } else { ?>
								<option value="1">ProductID</option>
								<option value="0" selected="selected">Model</option>
							<?php } ?>

						  </select>
						</div>
					</div>					
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-descr"><?php echo $entry_product_descr; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-descr" name="merchant_feed_product_descr" class="form-control">
							<?php if ($merchant_feed_product_descr) { ?>
								<option value="1" selected="selected"><?php echo $text_meta; ?></option>
								<option value="0"><?php echo $text_description; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_meta; ?></option>
								<option value="0" selected="selected"><?php echo $text_description; ?></option>
							<?php } ?>

						  </select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-html"><?php echo $entry_product_html; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-html" name="merchant_feed_product_html" class="form-control">
							<?php if ($merchant_feed_product_html) { ?>
								<option value="1" selected="selected"><?php echo $text_yes; ?></option>
								<option value="0"><?php echo $text_no; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_yes; ?></option>
								<option value="0" selected="selected"><?php echo $text_no; ?></option>
							<?php } ?>

						  </select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-special"><?php echo $entry_product_special; ?></label>
						<div class="col-sm-10">
						  <select id="input-product-special" name="merchant_feed_product_special" class="form-control">
							<?php if ($merchant_feed_product_special) { ?>
								<option value="1" selected="selected"><?php echo $text_yes; ?></option>
								<option value="0"><?php echo $text_no; ?></option>
							<?php } else { ?>
								<option value="1"><?php echo $text_yes; ?></option>
								<option value="0" selected="selected"><?php echo $text_no; ?></option>
							<?php } ?>

						  </select>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-category"><?php echo $entry_category; ?></label>
						<div class="col-sm-10">
						  <div class="well well-sm" style="min-height: 150px;max-height: 500px;overflow: auto;">
							<table class="table table-striped">
							<?php foreach ($categories as $category) { ?>
							<tr>
							  <td class="checkbox">
								<label>
								  <?php if (in_array($category['category_id'], $merchant_feed_product_category)) { ?>
								  <input type="checkbox" name="merchant_feed_product_category[]" value="<?php echo $category['category_id']; ?>" checked="checked" />
								  <?php echo $category['name']; ?>
								  <?php } else { ?>
								  <input type="checkbox" name="merchant_feed_product_category[]" value="<?php echo $category['category_id']; ?>" />
								  <?php echo $category['name']; ?>
								  <?php } ?>
								</label>
							  </td>
							</tr>
							<?php } ?>
							</table>
						  </div>
						  <a onclick="$(this).parent().find(':checkbox').prop('checked', true);"><?php echo $text_select_all; ?></a> / <a onclick="$(this).parent().find(':checkbox').prop('checked', false);"><?php echo $text_unselect_all; ?></a></div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-category"><?php echo $entry_manufacturer; ?></label>
						<div class="col-sm-10">
						  <div class="well well-sm" style="min-height: 150px;max-height: 500px;overflow: auto;">
							<table class="table table-striped">
							<?php foreach ($manufacturers as $manufacturer) { ?>
							<tr>
							  <td class="checkbox">
								<label>
								  <?php if (in_array($manufacturer['manufacturer_id'], $merchant_feed_manufacturer_category)) { ?>
								  <input type="checkbox" name="merchant_feed_manufacturer_category[]" value="<?php echo $manufacturer['manufacturer_id']; ?>" checked="checked" />
								  <?php echo $manufacturer['name']; ?>
								  <?php } else { ?>
								  <input type="checkbox" name="merchant_feed_manufacturer_category[]" value="<?php echo $manufacturer['manufacturer_id']; ?>" />
								  <?php echo $manufacturer['name']; ?>
								  <?php } ?>
								</label>
							  </td>
							</tr>
							<?php } ?>
							</table>
						  </div>
						  <a onclick="$(this).parent().find(':checkbox').prop('checked', true);"><?php echo $text_select_all; ?></a> / <a onclick="$(this).parent().find(':checkbox').prop('checked', false);"><?php echo $text_unselect_all; ?></a></div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-product-black-list"><?php echo $entry_product_black_list; ?></label>
						<div class="col-sm-10">
						  <input type="text" name="black_list" value="" id="input-product-black-list" class="form-control" />
						  <div id="product-black-list" class="well well-sm" style="height: 150px; overflow: auto;">
							<?php foreach ($merchant_feed_product_black_list as $product_related) { ?>
							<div id="product-related<?php echo $product_related['product_id']; ?>"><i class="fa fa-minus-circle"></i> <?php echo $product_related['name']; ?>
							  <input type="hidden" name="merchant_feed_product_black_list[]" value="<?php echo $product_related['product_id']; ?>" />
							</div>
							<?php } ?>
						  </div>
						</div>
					</div>
					<div class="form-group">
						<label class="col-sm-2 control-label" for="input-parent"><?php echo $entry_attribute; ?></label>
						<div class="col-sm-10">
						  <select name="merchant_feed_attribute_id" class="form-control">
							<option value="0" selected="selected"><?php echo $text_none; ?></option>
							<?php foreach ($attributes as $attribute) { ?>
							<?php if ($attribute['attribute_id'] == $attribute_id) { ?>
							<option value="<?php echo $attribute['attribute_id']; ?>" selected="selected"><?php echo $attribute['name']; ?></option>
							<?php } else { ?>
							<option value="<?php echo $attribute['attribute_id']; ?>"><?php echo $attribute['name']; ?></option>
							<?php } ?>
							<?php } ?>
						  </select>
						  <?php echo $text_feed_size; ?>
						</div>
					  </div>					
					  <div class="form-group">
						<label class="col-sm-2 control-label" for="input-parent"><?php echo $entry_option; ?></label>
						<div class="col-sm-10">
						  <select name="merchant_feed_option_id" class="form-control">
							<option value="0" selected="selected"><?php echo $text_none; ?></option>
							<?php foreach ($options as $option) { ?>
							<?php if ($option['option_id'] == $option_id) { ?>
							<option value="<?php echo $option['option_id']; ?>" selected="selected"><?php echo $option['name']; ?></option>
							<?php } else { ?>
							<option value="<?php echo $option['option_id']; ?>"><?php echo $option['name']; ?></option>
							<?php } ?>
							<?php } ?>
						  </select>
						  <?php echo $text_feed_size; ?>
						</div>
					  </div>
				</div>
				<div class="tab-pane" id="tab-info">
					<div class="form-group" id="license">
						<label class="col-sm-2 control-label" for="input-key"><?php echo $entry_key; ?></label>
						<div class="col-sm-10">
							<div class="col-sm-10">
							  <input type="text" name="merchant_feed_key" value="<?php echo $merchant_feed_key; ?>" id="input-key" class="form-control" />
							</div>
						</div>
					</div>
					<div><?php echo $text_license; ?></div>
				</div>
			</div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal fade" id="popup-sett" tabindex="-1" role="dialog" aria-labelledby="popup-sett-label" aria-hidden="true">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Закрыть">
			  <span aria-hidden="true">×</span>
			</button>
			<h4 class="modal-title" id="popup-sett-label">Доступные поля базы данных</h4>
		  </div>
		  <div class="modal-body">
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="model" readonly type="text" class="form-control" id="popup-model" /></div>
				<label for="popup-model" class="col-sm-9 control-label"><?php echo $text_popup_model; ?></label>
			</div>			
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="sku" readonly type="text" class="form-control" id="popup-sku" /></div>
				<label for="popup-sku" class="col-sm-9 control-label"><?php echo $text_popup_sku; ?></label>
			</div>				
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="mpn" readonly type="text" class="form-control" id="popup-mnp" /></div>
				<label for="popup-mnp" class="col-sm-9 control-label"><?php echo $text_popup_mnp; ?></label>
			</div>			
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="upc" readonly type="text" class="form-control" id="popup-upc" /></div>
				<label for="popup-upc" class="col-sm-9 control-label"><?php echo $text_popup_upc; ?></label>
			</div>			
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="ean" readonly type="text" class="form-control" id="popup-ean" /></div>
				<label for="popup-ean" class="col-sm-9 control-label"><?php echo $text_popup_ean; ?></label>
			</div>			
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="jan" readonly type="text" class="form-control" id="popup-jan" /></div>
				<label for="popup-jan" class="col-sm-9 control-label"><?php echo $text_popup_jan; ?></label>
			</div>			
			<div class="form-group clearfix">
				<div class="col-sm-3"><input value="location" readonly type="text" class="form-control" id="popup-location" /></div>
				<label for="popup-location" class="col-sm-9 control-label"><?php echo $text_popup_location; ?></label>
			</div>
			<?php echo $text_popup_other; ?>
		  </div>
		</div>
	  </div>
	</div> 
</div>
<script>
$('input[name=\'black_list\']').autocomplete({
	'source': function(request, response) {
		$.ajax({
			url: 'index.php?route=catalog/product/autocomplete&token=<?php echo $token; ?>&filter_name=' +  encodeURIComponent(request),
			dataType: 'json',
			success: function(json) {
				response($.map(json, function(item) {
					return {
						label: item['name'],
						value: item['product_id']
					}
				}));
			}
		});
	},
	'select': function(item) {
		$('input[name=\'black_list\']').val('');

		$('#product-black-list' + item['value']).remove();

		$('#product-black-list').append('<div id="product-black-list' + item['value'] + '"><i class="fa fa-minus-circle"></i> ' + item['label'] + '<input type="hidden" name="merchant_feed_product_black_list[]" value="' + item['value'] + '" /></div>');
	}
});

$('#product-black-list').delegate('.fa-minus-circle', 'click', function() {
	$(this).parent().remove();
});

    function str_rand() {
        var result       = '';
        var words        = '0123456789qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM';
        var max_position = words.length - 1;
            for( i = 0; i < 45; ++i ) {
                position = Math.floor ( Math.random() * max_position );
                result = result + words.substring(position, position + 1);
            }
        return result;
    }

    
 $("#button-generate-cron-key").click(function() { 
    $("#input-feed-cron-key").val(str_rand()); 
	
	$('#input-data-feed-cron').val('wget -O - -q -t 1 ' + '<?php echo $server; ?>' + 'index.php?route=extension/feed/merchant_feed&key=' + str_rand() + ' > /dev/null 2>&1');
});

<?php if ($no_license) { ?>
	$('#license').addClass('has-error');
	$('#info').tab('show');
<?php } ?>
</script>
<?php echo $footer; ?> 