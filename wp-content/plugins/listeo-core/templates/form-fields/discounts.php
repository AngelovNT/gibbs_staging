<!-- Section -->
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

?>
	

<div class="row" style="padding: 30px 0px 80px 0px;">

    <div class="col-md-12 asdf">
        <input placeholder="Discount type" class="selected-user" list="brow">
        <datalist id="brow">
            <?php
                $users = ['Barn', 'Funksjonshemmede', 'Senior', 'Idrettslag', 'Ungdom', 'Medlem', 'Lag og foreninger', 'Trening (for organiserte)', 'Kamp (for organiserte)', 'Private', 'Bedrifter', 'Ansatte'];
                foreach($users as $user){
                    $userdata = get_userdata($user->ID);?>
                    <option data-id="<?php echo $user;?>" value="<?php echo $user;?>">
                <?php }
            ?>
        </datalist>  
    </div>
    <div class="col-md-6">
        <input id="discount-percentage" type="number" placeholder="%" min="0" max="100">
    </div>
    <div class="col-md-6">
        <input class="button submit-discount" type="button" placeholder="%" min="0" max="100" value="Submit">
    </div>
</div>

	<table style="width:100%;">
        <tr>
            <th>Discount type</th>
            <th>Discount percentage</th>
        </tr>
     
        <?php
            $users = ['Barn', 'Funksjonshemmede', 'Senior', 'Idrettslag', 'Ungdom', 'Medlem', 'Lag og foreninger', 'Trening (for organiserte)', 'Kamp (for organiserte)', 'Private', 'Bedrifter', 'Ansatte'];
            foreach($users as $user){
                $userdata = get_userdata($user->ID);
                $val = get_post_meta($_REQUEST['listing_id'],$user);
                if(isset($val[0]) && $val[0] != ""){?>
                <tr>
                    <td style="padding:0px 5px 0px 5px;"><input style="pointer-events:none;" type="text" name="<?php echo $user;?>" value="<?php echo $user;?>" placeholder="<?php echo $user;?>"></td>
                    <td style="padding:0px 5px 0px 5px;"><input style="pointer-events:none;" type="text" name="<?php echo $val[0];?>" value="<?php echo $val[0];?>" placeholder="<?php echo $val[0];?>"></td>
					<td style="padding:0px 5px 0px 5px;"><div class="fm-close <?php echo $user;?>" data-name="<?php echo $user;?>" ><a class="delete" ><i class="fa fa-remove" aria-hidden="true"></i></a></div></td>

				</tr>
                <?php
                }
            }
        ?>
        
    </table>

<script>
    jQuery('.submit-discount').on('click', function(){
        if(jQuery('.selected-user').val()){
            
            if(jQuery('#discount-percentage').val()){
                var user = jQuery('.selected-user').val();
                var discount = jQuery('#discount-percentage').val();
                var id ='<?php echo $_REQUEST['listing_id']?>';
                var ajax_data = {
					'action': 'get_user_for_discount',
					'user': user,
					'discount': discount,
                    'id': id
				};

				jQuery.ajax({
					type: "POST",
					url: listeo.ajaxurl,
					data: ajax_data,
					success: function () {
                        console.log(';success ',user,id,discount);
                        location.reload();
                    }
				});
            }else{
                alert('Please set discount percentage!');
                return false;
            }
        }else{
            alert('Please select user!');
            return false;
        }
    });

	jQuery('.discounts .fm-close').on('click', function(){
		
		var user = jQuery(this).attr('data-name');
        var id ='<?php echo $_REQUEST['listing_id']?>';
        var ajax_data = {
			'action': 'remove_discount_edit_listing',
			'user': user,
            'id': id
		};

		jQuery.ajax({
			type: "POST",
			url: listeo.ajaxurl,
			data: ajax_data,
			success: function () {
                console.log(';success ',user,id);
                location.reload();
            }
		});
	});
</script>