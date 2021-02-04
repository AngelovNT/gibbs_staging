<?php
$post_info = $post;
$post_meta = get_post_meta($post_info->ID);

// get slots and check if not empty
if (isset($post_meta['_slots_status'][0]) && !empty($post_meta['_slots_status'][0])) {
    if (isset($post_meta['_slots'][0])) {
        $slots = json_decode($post_meta['_slots'][0]);
        if (strpos($post_meta['_slots'][0], '-') == false) $slots = false;
    } else {
        $slots = false;
    }
} else {
    $slots = false;
}

$days_list = array(
    0	=> __('Monday','listeo_core'),
    1 	=> __('Tuesday','listeo_core'),
    2	=> __('Wednesday','listeo_core'),
    3 	=> __('Thursday','listeo_core'),
    4 	=> __('Friday','listeo_core'),
    5 	=> __('Saturday','listeo_core'),
    6 	=> __('Sunday','listeo_core'),
);

$maxEquipmentAmount = get_post_meta($post_info->ID,'_max_guests', true);

if ($maxEquipmentAmount == ''){
    $maxEquipmentAmount = 1;
}

?>
<div id="equipmentCalendar">
    <table class="equipment-availability-table">
        <thead>
        <tr>
            <th class="prevArrowEquipment"><input value="<" type='button' class="previousbtn"></th>
            <th></th>
            <th colspan="2"><select id="getMonthEquipment" style="text-align-last: center;border:0;box-shadow: none;padding: 0 0 0 15%;font-size: large;appearance: auto;">
                    <option value='1'>Januar</option>
                    <option value='2'>Februar</option>
                    <option value='3'>Mars</option>
                    <option value='4'>April</option>
                    <option value='5'>Mai</option>
                    <option value='6'>Juni</option>
                    <option value='7'>Juli</option>
                    <option value='8'>August</option>
                    <option value='9'>September</option>
                    <option value='10'>Oktober</option>
                    <option value='11'>November</option>
                    <option value='12'>Desember</option>
                </select></th>
            <th><select id="getYearEquipment" style="border:0;box-shadow: none;padding: 0 0 0 20%;font-size: large;appearance: auto;">

                </select></th>
            <th></th>
            <th></th>
            <th class="nextArrowEquipment"><input style="text-align-last: center;float:right;" value=">" type="button" class="btn btn-warning nextbtn"></th>
        </tr>
        <tr id="daysNames">
            <th>UKE</th>
            <th id="0">MAN</th>
            <th id="1">TIR</th>
            <th id="2">ONS</th>
            <th id="3">TOR</th>
            <th id="4">FRE</th>
            <th id="5">LØR</th>
            <th id="6">SØN</th>
        </tr>
        <tr id="dateNumbers">
            <th id="monthOverEquipment"></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment0"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment1"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment2"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment3"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment4"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment5"></span></th>
            <th class="halfborderright halfborderleft"><span id="dateOverHoursEquipment6"></span></th>
        </tr>
        </thead>
        <tbody>
            <?php
            $saat =0;
            $daysArray = ["mon", "tue", "wed", "thu", "fri", "sat", "sun"];
            for($i = 0; $i < 24; $i++){
                ?><tr class="<?php echo $i; ?>">
                <?php if($i < 10){
                    ?>
                    <th class='halfright'><span class='halfright1'>0<?php echo $i;?>:00</span></th>
                    <?php
                }else{?>
                    <th class='halfright'><span class='halfright1'><?php echo $i;?>:00</span></th>

                    <?php
                }
                for ($j = 0; $j < 7; $j++){
                    ?>
                    <td class="<?php echo $j.' '.$i.$daysArray[$j]?>"></td>


                    <?php
                }
                ?></tr><?php
            }
            ?>
        </tbody>
    </table>
</div>
<script>
    //get Week function
    Date.prototype.getWeek = function () {
        var date = new Date(this.getTime());
        date.setHours(0, 0, 0, 0);
        date.setDate(date.getDate() + 3 - (date.getDay() + 6) % 7);
        var week1 = new Date(date.getFullYear(), 0, 4);
        return 1 + Math.round(((date.getTime() - week1.getTime()) / 86400000
            - 3 + (week1.getDay() + 6) % 7) / 7);
    }

    function startOfWeek(date) {
        var diff = date.getDate() - date.getDay() + (date.getDay() === 0 ? -6 : 1);
        return new Date(date.setDate(diff));
    }

    function endOfWeek(date) {
        var lastday = date.getDate() - (date.getDay() - 1) + 6;
        return new Date(date.setDate(lastday));
    }

    let daysArray = ["mon", "tue", "wed", "thu", "fri", "sat", "sun"];
    var day;
    var time;
    var availableSlots;
    var timeFrom;
    var timeTo;
    let timeFromArEquipment =[];
    let timeToArEquipemnt =[];

    <?php foreach( $slots as $day => $day_slots) {
    if ( empty( $day_slots )) continue;
    ?>
    <?php foreach( $day_slots as $number => $slot) {
    $slot = explode('|' , $slot); ?>
    day = "<?php echo $day; ?>";
    time = "<?php echo $slot[0]; ?>";
    availableSlots = "<?php echo $slot[1]; esc_html_e(' slots available','listeo_core') ?>";
    timeFrom = time.substring(0, 2);
    timeTo = time.substring(time.indexOf("-")+2);
    timeTo = timeTo.substring(0 , timeTo.indexOf(":"));

    var tf = parseInt(timeFrom);
    if(tf<10){
        timeFrom = time.substring(1, 2);
    }else{
        timeFrom = time.substring(0, 2);
    }

    var limit = parseInt(timeTo);
    timeFromArEquipment.push(timeFrom);
    if(limit == 0){
        limit = 23;
    }
    timeToArEquipemnt.push(limit);

    for(var i = timeFrom; i <= limit; i++){
        if(jQuery(`.equipment-availability-table .${day}`).hasClass(i+daysArray[day])){
            jQuery(`.equipment-availability-table .${i}${daysArray[day]}`).addClass('available');
        }
    }

    <?php } ?>
    <?php } ?>

    var smallest = Math.min.apply(null,timeFromArEquipment);
    var biggest = Math.max.apply(null,timeToArEquipemnt);

    for (var s = 0; s < smallest; s++){
        jQuery(`.equipment-availability-table tr.${s}`).hide();
    }
    for (var s = biggest+1; s <= 24; s++){
        jQuery(`.equipment-availability-table tr.${s}`).hide();
    }

    //append last hour
    if(biggest == 24){
        jQuery(`.equipment-availability-table .${biggest-1} .halfright`).append(`<span class="halfbottom" style="color:black;">24:00</span>`);
    }else if (biggest > 9){
        jQuery(`.equipment-availability-table .${biggest} .halfright`).append(`<span class="halfbottom" style="color:black;">${biggest+1}:00</span>`);

    }else{
        jQuery(`.equipment-availability-table .${biggest} .halfright`).append(`<span class="halfbottom" style="color:black;">0${biggest+1}:00</span>`);
    }
    //css for 2nd last
    if(biggest < 23){
        jQuery(`.equipment-availability-table .${biggest} .halfright .halfright1`).css('left', '20.5px');
    }

    <?php
    global $wpdb;
    $firstDate = date("Y-m-d", strtotime('monday this week'));
    $_currDate = date("m/d/Y");
    $results = $wpdb->get_results("SELECT `date_start`, `date_end`, `comment` FROM `" . $wpdb->prefix . "bookings_calendar` WHERE `listing_id` = '$post->ID' AND (`status` IN ('waiting','confirmed','paid','icalimports')) AND ('{$firstDate}' BETWEEN `date_start` AND `date_end` OR '{$firstDate}' <= `date_start`)");
    $unavailableResults = $wpdb->get_results("SELECT * FROM `" . $wpdb->prefix . "r` WHERE `listing_id` = '$post->ID' AND `status` = 'unavailable'");
    $reservations = array();
    foreach ($results as $item) {
        $start = date_format(date_create($item->date_start), "Y-m-d");
        $end = date_format(date_create($item->date_end), "Y-m-d");
        $stHour = date_format(date_create($item->date_start), "H");
        $enHour = date_format(date_create($item->date_end), "H");
        $a = $item->comment;
        $a = json_decode($a);
        $equipmentAmount= intval($a->adults);
        $reservations[] = "{$start}|{$end}|{$stHour}|{$enHour}|{$equipmentAmount}";
    }
    $reservationsLength = count($reservations);

    $unavailable = array();
    foreach($unavailableResults as $item){
        $date_startconverted = date($item -> date_start);
        if($_currDate < $date_startconverted ) {
            $unavailable[] =  "{$item -> date_start}|{$item -> date_end}|{$item -> hour_start}|{$item -> hour_end}";
        }
    }
    $unavailableLength = count($unavailable);
    ?>

    let reservationsLength = '<?php echo $reservationsLength;?>';
    let reservations = '<?php echo json_encode($reservations);?>';
    let unavailableLengthEquipment = '<?php echo $unavailableLength;?>';
    let unavailableEquipment = '<?php echo json_encode($unavailable);?>';

    reservations = reservations.slice(0,-1);
    reservations = reservations.substr(1);
    reservations = reservations.split(",");

    unavailableEquipment = unavailableEquipment.slice(0, -1);
    unavailableEquipment = unavailableEquipment.substr(1);
    unavailableEquipment = unavailableEquipment.split(",");

    var dateOver = new Date();
    jQuery('#monthOverEquipment').html(`${dateOver.getWeek()}`);

    var a = startOfWeek(dateOver);
    for (let z = 0; z < 7; z++) {
        jQuery(`#dateOverHoursEquipment${z}`).html(`${a.getDate()}`);
        jQuery(`#dateOverHoursEquipment${z}`).attr('over-date', `${moment(a).format('YYYY-MM-DD')}`);
        a = new Date(a.setDate(a.getDate() + 1));
    }

    jQuery(`.equipment-availability-table tbody td`).text('<?php echo $maxEquipmentAmount ?>');
    for (let i = 0; i < reservationsLength; i++) {
        reservations[i] = reservations[i].slice(0, -1);
        reservations[i] = reservations[i].substr(1);
        reservations[i] = reservations[i].split("|");
        let startDate = reservations[i][0];
        let endDate = reservations[i][1];
        let startHour = reservations[i][2];
        let endHour = reservations[i][3];
        let equipmentAmount = parseInt(reservations[i][4]);
        if (startDate === endDate) {
            paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,false);
        } else if (startDate < endDate) {
            paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,false);
        }
    }

    let nextDateEquipment = new Date();

    jQuery('.equipment-availability-table thead th.nextArrowEquipment').on('click',function () {

        jQuery('.equipment-availability-table thead th.prevArrowEquipment').css('pointer-events','auto');

        switch (nextDateEquipment.getDay()) {
            case 0:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 1));
                break;
            case 1:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 7));
                break;
            case 2:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 6));
                break;
            case 3:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 5));
                break;
            case 4:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 4));
                break;
            case 5:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 3));
                break;
            case 6:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() + 2));
                break;
        }

        let selectedYearEquipment = nextDateEquipment.getFullYear();
        let selectedMonthEquipment = nextDateEquipment.getMonth();
        jQuery(`#getMonthEquipment option:eq(${selectedMonthEquipment})`).prop("selected",true);
        jQuery(`#getYearEquipment option:contains(${selectedYearEquipment})`).prop("selected",true);


        jQuery('#monthOverEquipment').html(`${nextDateEquipment.getWeek()}`);

        let overHourDate = nextDateEquipment;
        for (let z = 0; z < 7; z++) {
            jQuery(`#dateOverHoursEquipment${z}`).html(`${overHourDate.getDate()}`);
            jQuery(`#dateOverHoursEquipment${z}`).attr('over-date', `${moment(overHourDate).format('YYYY-MM-DD')}`);
            overHourDate = new Date(overHourDate.setDate(overHourDate.getDate() + 1));
        }

        jQuery(`.equipment-availability-table tbody td`).text('<?php echo $maxEquipmentAmount ?>');
        for (var i = 0; i < reservationsLength; i++) {
            let startDate = reservations[i][0];
            let endDate = reservations[i][1];
            let startHour = reservations[i][2];
            let endHour = reservations[i][3];
            let equipmentAmount = parseInt(reservations[i][4]);
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,false);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,false);
            }
        }

        jQuery(".equipment-availability-table tbody td").each(function() {
            if(!jQuery(this).hasClass('available')){
                jQuery(this).css('background','#9BA1A3');
                jQuery(this).text("");
            }else {
                let classesEqCalendarTd = jQuery(this).attr('class').replace( /\s/g, '.');
                if(parseInt(jQuery(this).text()) == <?php echo $maxEquipmentAmount ?>){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FFFFFF');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#C0C3C3');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FFFFFF');
                    jQuery(this).css('background','#008474');
                }else if(parseInt(jQuery(this).text()) > 0 ){
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FF9900');
                    }, 100);

                    jQuery(this).css('background','#008474');
                }else {
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('pointer-events','none');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).addClass('booked');
                    }, 100);
                    jQuery(this).css('background','#DA697A');
                }
            }
        });

        for (let i = 0; i < unavailableLength; i++) {
            let startDate = moment(unavailable[i][1]).format('Y-MM-DD');
            let endDate =  moment(unavailable[i][1]).format('Y-MM-DD');
            let startHour = unavailable[i][2];
            let endHour = unavailable[i][3];
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, null, true);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, null, true);
            }
        }
        //paint passed days
        var startDate = new Date();
        for (let i = 0; i < 7; i++) {
            if(moment(jQuery(`#dateOverHoursEquipment${i}`).attr('over-date')).format('YYYY-MM-DD') <= moment(startDate).format('YYYY-MM-DD')) {
                for (let j = 0; j < 24; j++) {
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).css("background-color", '#9BA1A3');
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).text('');
                }
            }
        }

    });

    jQuery('.equipment-availability-table thead th.prevArrowEquipment').on('click',function () {

        switch (nextDateEquipment.getDay()) {
            case 0:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 7));
                break;
            case 1:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 1));
                break;
            case 2:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 2));
                break;
            case 3:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 3));
                break;
            case 4:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 4));
                break;
            case 5:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 5));
                break;
            case 6:
                nextDateEquipment = new Date(nextDateEquipment.setDate(nextDateEquipment.getDate() - 6));
                break;
        }

        let prevDisable = new Date();
        if(nextDateEquipment.getWeek() == prevDisable.getWeek()){
            jQuery('.equipment-availability-table thead th.prevArrowEquipment').css('pointer-events','none');
        }

        let selectedYearEquipment = nextDateEquipment.getFullYear();
        let selectedMonthEquipment = nextDateEquipment.getMonth();
        jQuery(`#getMonthEquipment option:eq(${selectedMonthEquipment})`).prop("selected",true);
        jQuery(`#getYearEquipment option:contains(${selectedYearEquipment})`).prop("selected",true);

        jQuery('#monthOverEquipment').html(`${nextDateEquipment.getWeek()}`);

        let overHourDate = nextDateEquipment;
        for (let z = 6; z > -1; z--) {
            jQuery(`#dateOverHoursEquipment${z}`).html(`${overHourDate.getDate()}`);
            jQuery(`#dateOverHoursEquipment${z}`).attr('over-date', `${moment(overHourDate).format('YYYY-MM-DD')}`);
            overHourDate = new Date(overHourDate.setDate(overHourDate.getDate() - 1));
        }

        jQuery(`.equipment-availability-table tbody td`).text('<?php echo $maxEquipmentAmount ?>');
        for (let i = 0; i < reservationsLength; i++) {
            let startDate = reservations[i][0];
            let endDate = reservations[i][1];
            let startHour = reservations[i][2];
            let endHour = reservations[i][3];
            let equipmentAmount = parseInt(reservations[i][4]);
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,false);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,false);
            }
        }

        jQuery(".equipment-availability-table tbody td").each(function() {
            if(!jQuery(this).hasClass('available')){
                jQuery(this).css('background','#9BA1A3');
                jQuery(this).text("");
            }else {
                let classesEqCalendarTd = jQuery(this).attr('class').replace( /\s/g, '.');
                if(parseInt(jQuery(this).text()) == <?php echo $maxEquipmentAmount ?>){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FFFFFF');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#C0C3C3');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FFFFFF');
                    jQuery(this).css('background','#008474');
                }else if(parseInt(jQuery(this).text()) > 0 ){
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FF9900');
                    }, 100);

                    jQuery(this).css('background','#008474');
                }else {
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('pointer-events','none');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).addClass('booked');
                    }, 100);
                    jQuery(this).css('background','#DA697A');
                }
            }
        });

        for (let i = 0; i < unavailableLength; i++) {
            let startDate = moment(unavailable[i][1]).format('Y-MM-DD');
            let endDate =  moment(unavailable[i][1]).format('Y-MM-DD');
            let startHour = unavailable[i][2];
            let endHour = unavailable[i][3];
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, null, true);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, null, true);
            }
        }
        //paint passed days
        var startDate = new Date();
        for (let i = 0; i < 7; i++) {
            if(moment(jQuery(`#dateOverHoursEquipment${i}`).attr('over-date')).format('YYYY-MM-DD') <= moment(startDate).format('YYYY-MM-DD')) {
                for (let j = 0; j < 24; j++) {
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).css("background-color", '#9BA1A3');
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).text('');
                }
            }
        }
    });

    // Store the current highest year
    let highestYearEquipment = new Date().getFullYear();
    // Add the current year to the list
    jQuery('#getYearEquipment').append('<option>' + highestYearEquipment + '</option>');
    // Increment the years and add them to the list
    for(let i = 1; i <= 10; i++){
        // Append the values (and increment the current highest year)
        jQuery('#getYearEquipment').append('<option>' + (++highestYearEquipment) + '</option>');
    }

    let selectMonthEquipment = new Date().getMonth();
    jQuery(`#getMonthEquipment option:eq(${selectMonthEquipment})`).prop("selected","selected");

    jQuery('#getYearEquipment').on('change', function (){

        let firstDayEquipment = parseInt(jQuery('#dateOverHoursEquipment0').text());
        let selectedYearEquipment = parseInt(jQuery('#getYearEquipment option:selected').text());
        let selectedMonthEquipment = jQuery('#getMonthEquipment option:selected').val();
        nextDateEquipment = new Date(selectedYearEquipment, selectedMonthEquipment-1, firstDayEquipment);
        nextDateEquipment = startOfWeek(nextDateEquipment);
        selectedYearEquipment = nextDateEquipment.getMonth();
        jQuery(`#getMonthEquipment option:eq(${selectedYearEquipment})`).prop("selected","selected");
        jQuery('#monthOver').html(`${nextDateEquipment.getWeek()}`);

        let overHourDate = nextDateEquipment;
        for (let z = 0; z < 7; z++) {
            jQuery(`#dateOverHoursEquipment${z}`).html(`${overHourDate.getDate()}`);
            jQuery(`#dateOverHoursEquipment${z}`).attr('over-date', `${moment(overHourDate).format('YYYY-MM-DD')}`);
            overHourDate = new Date(overHourDate.setDate(overHourDate.getDate() + 1));
        }

        jQuery(`.equipment-availability-table tbody td`).text('<?php echo $maxEquipmentAmount ?>');
        for (var i = 0; i < reservationsLength; i++) {
            let startDate = reservations[i][0];
            let endDate = reservations[i][1];
            let startHour = reservations[i][2];
            let endHour = reservations[i][3];
            let equipmentAmount = parseInt(reservations[i][4]);
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,false);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,false);
            }
        }

        jQuery(".equipment-availability-table tbody td").each(function() {
            if(!jQuery(this).hasClass('available')){
                jQuery(this).css('background','#9BA1A3');
                jQuery(this).text("");
            }else {
                let classesEqCalendarTd = jQuery(this).attr('class').replace( /\s/g, '.');
                if(parseInt(jQuery(this).text()) == <?php echo $maxEquipmentAmount ?>){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FFFFFF');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#C0C3C3');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FFFFFF');
                    jQuery(this).css('background','#008474');
                }else if(parseInt(jQuery(this).text()) > 0 ){
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FF9900');
                    }, 100);

                    jQuery(this).css('background','#008474');
                }else {
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('pointer-events','none');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).addClass('booked');
                    }, 100);
                    jQuery(this).css('background','#DA697A');
                }
            }
        });

        for (let i = 0; i < unavailableLength; i++) {
            let startDate = moment(unavailable[i][1]).format('Y-MM-DD');
            let endDate =  moment(unavailable[i][1]).format('Y-MM-DD');
            let startHour = unavailable[i][2];
            let endHour = unavailable[i][3];
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, null, true);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, null, true);
            }
        }
        //paint passed days
        var startDate = new Date();
        for (let i = 0; i < 7; i++) {
            if(moment(jQuery(`#dateOverHoursEquipment${i}`).attr('over-date')).format('YYYY-MM-DD') <= moment(startDate).format('YYYY-MM-DD')) {
                for (let j = 0; j < 24; j++) {
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).css("background-color", '#9BA1A3');
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).text('');
                }
            }
        }

    });

    jQuery('#getMonthEquipment').on('change', function (){

        let firstDayEquipment = parseInt(jQuery('#dateOverHoursEquipment0').text());
        let selectedYearEquipment = parseInt(jQuery('#getYearEquipment option:selected').text());
        let selectedMonthEquipment = jQuery('#getMonthEquipment option:selected').val();
        nextDateEquipment = new Date(selectedYearEquipment, selectedMonthEquipment-1, firstDayEquipment);
        nextDateEquipment = startOfWeek(nextDateEquipment);
        selectedYearEquipment = nextDateEquipment.getMonth();
        jQuery(`#getMonthEquipment option:eq(${selectedYearEquipment})`).prop("selected","selected");
        jQuery('#monthOver').html(`${nextDateEquipment.getWeek()}`);

        let overHourDate = nextDateEquipment;
        for (let z = 0; z < 7; z++) {
            jQuery(`#dateOverHoursEquipment${z}`).html(`${overHourDate.getDate()}`);
            jQuery(`#dateOverHoursEquipment${z}`).attr('over-date', `${moment(overHourDate).format('YYYY-MM-DD')}`);
            overHourDate = new Date(overHourDate.setDate(overHourDate.getDate() + 1));
        }

        jQuery(`.equipment-availability-table tbody td`).text('<?php echo $maxEquipmentAmount ?>');
        for (var i = 0; i < reservationsLength; i++) {
            let startDate = reservations[i][0];
            let endDate = reservations[i][1];
            let startHour = reservations[i][2];
            let endHour = reservations[i][3];
            let equipmentAmount = parseInt(reservations[i][4]);
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,false);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,false);
            }
        }

        jQuery(".equipment-availability-table tbody td").each(function() {
            if(!jQuery(this).hasClass('available')){
                jQuery(this).css('background','#9BA1A3');
                jQuery(this).text("");
            }else {
                let classesEqCalendarTd = jQuery(this).attr('class').replace( /\s/g, '.');
                if(parseInt(jQuery(this).text()) == <?php echo $maxEquipmentAmount ?>){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FFFFFF');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#C0C3C3');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FFFFFF');
                    jQuery(this).css('background','#008474');
                }else if(parseInt(jQuery(this).text()) > 0 ){
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#FF9900');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FF9900');
                    }, 100);

                    jQuery(this).css('background','#008474');
                }else {
                    setTimeout(function(){
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#DA697A');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).css('pointer-events','none');
                        jQuery(`.tabela td.${classesEqCalendarTd} label`).addClass('booked');
                    }, 100);
                    jQuery(this).css('background','#DA697A');
                }
            }
        });

        for (let i = 0; i < unavailableLength; i++) {
            let startDate = moment(unavailable[i][1]).format('Y-MM-DD');
            let endDate =  moment(unavailable[i][1]).format('Y-MM-DD');
            let startHour = unavailable[i][2];
            let endHour = unavailable[i][3];
            if (startDate === endDate) {
                paintOneRowEquipment(startDate, startHour, endHour, null, true);
            } else if (startDate < endDate) {
                paintMoreRowsEquipment(startDate, endDate, startHour, endHour, null, true);
            }
        }
        //paint passed days
        var startDate = new Date();
        for (let i = 0; i < 7; i++) {
            if(moment(jQuery(`#dateOverHoursEquipment${i}`).attr('over-date')).format('YYYY-MM-DD') <= moment(startDate).format('YYYY-MM-DD')) {
                for (let j = 0; j < 24; j++) {
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).css("background-color", '#9BA1A3');
                    jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).text('');
                }
            }
        }

    })

    function paintOneRowEquipment(startDate, startHour, endHour, equipmentAmount,unavailable) {
        let nextHour = parseInt(startHour);
        startHour = parseInt(startHour);
        endHour = parseInt(endHour);
        let maxEquipment = 0;
        let firstPropDay;
        if (startHour < endHour) {
            while (nextHour < endHour) {
                firstPropDay = new Date(startDate);
                if(!unavailable){
                    if (firstPropDay.getDay() == 0) {
                        if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate){
                            maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text());
                            maxEquipment = maxEquipment - equipmentAmount;
                            jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text(`${maxEquipment}`);
                        }
                    } else {
                        if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                            maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text());
                            maxEquipment = maxEquipment - equipmentAmount;
                            jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text(`${maxEquipment}`);
                        }
                    }
                }else {
                    if (firstPropDay.getDay() == 0) {
                        if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                            jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).addClass('unavailable');
                            jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text('');
                        }
                    }else {
                        if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                            jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                            jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                            jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                        }
                    }
                }
                nextHour++;
            }
        } else if (startHour == endHour) {
            firstPropDay = new Date(startDate);
            if(!unavailable){
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate){
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text(`${maxEquipment}`);
                    }
                } else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text(`${maxEquipment}`);
                    }
                }
            }else {
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text('');
                    }
                }else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                    }
                }
            }
        }
    }
    function paintMoreRowsEquipment(startDate, endDate, startHour, endHour, equipmentAmount,unavailable) {
        let nextHour = parseInt(startHour);
        startHour = parseInt(startHour);
        endHour = parseInt(endHour);
        let maxEquipment = 0;
        let firstPropDay = new Date(moment(startDate).format('MM/DD/YYYY'));
        let secondPropDay = new Date(moment(endDate).format('MM/DD/YYYY'));
        let _stdt = firstPropDay.getWeek();
        let _endt = secondPropDay.getWeek();

        while (nextHour < 24) {
            if(!unavailable){
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate){
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.${6}.${nextHour}${daysArray[6]}`).text(`${maxEquipment}`);
                    }
                } else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text(`${maxEquipment}`);
                    }
                }
            }else {
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text('');
                    }
                }else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                    }
                }
            }
            nextHour++;
        }

        let preEndDay;
        if (secondPropDay.getDay() == 0) {
            preEndDay = 6;
        } else {
            preEndDay = secondPropDay.getDay() - 1;
        }

        if (_stdt == _endt) {
            let preEndDay;
            if (secondPropDay.getDay() == 0) {
                preEndDay = 6;
            } else {
                preEndDay = secondPropDay.getDay() - 1;
            }

            let fpd = firstPropDay;

            for (let y = firstPropDay.getDay(); y < preEndDay; y++) {
                let dddd = new Date();
                dddd = moment(fpd).format('MM/DD/YYYY');
                let pom = 0;

                while (pom < 24) {
                    if(!unavailable){
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == moment(firstPropDay).format('YYYY-MM-DD')){
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text(`${maxEquipment}`);
                            }
                        } else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == moment(firstPropDay).format('YYYY-MM-DD')) {
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).text(`${maxEquipment}`);
                            }
                        }
                    }else {
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).text('');
                            }
                        }else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay()}.${pom}${daysArray[firstPropDay.getDay()]}`).text('');
                            }
                        }
                    }
                    pom++;
                }

                firstPropDay = new Date(firstPropDay.setDate(firstPropDay.getDate() + 1));
                fpd = new Date(fpd.setDate(fpd.getDate() + 1));
            }
        }
        else {
            let preEndDay;
            if (secondPropDay.getDay() == 0) {
                preEndDay = 6;
            } else {
                preEndDay = secondPropDay.getDay() - 1;
            }

            let fpd = firstPropDay;
            for (let y = firstPropDay.getDay(); y < 7; y++) {
                let dddd = new Date();
                dddd = moment(fpd).format('MM/DD/YYYY');
                let pom = 0;

                while (pom < 24) {
                    if(!unavailable){
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate){
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text(`${maxEquipment}`);
                            }
                        } else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text(`${maxEquipment}`);
                            }
                        }
                    }else {
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).text('');
                            }
                        }else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                            }
                        }
                    }
                    pom++;
                }
                fpd = new Date(fpd.setDate(fpd.getDate() + 1));
            }

            for (let y = 0; y < preEndDay; y++) {
                let dddd = new Date();
                dddd = moment(fpd).format('MM/DD/YYYY');
                let pom = 0;
                while (pom < 24) {
                    if(!unavailable){
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate){
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${6}.${pom}${daysArray[6]}`).text(`${maxEquipment}`);
                            }
                        } else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text());
                                maxEquipment = maxEquipment - equipmentAmount;
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text(`${maxEquipment}`);
                            }
                        }
                    }else {
                        if (firstPropDay.getDay() == 0) {
                            if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.6.${pom}${daysArray[6]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.6.${pom}${daysArray[6]}`).text('');
                            }
                        }else {
                            if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == startDate) {
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                                jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                                jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${pom}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                            }
                        }
                    }
                    pom++;
                }
                fpd = new Date(fpd.setDate(fpd.getDate() + 1));
            }
        }

        firstPropDay = new Date(firstPropDay.setDate(firstPropDay.getDate() + 1));
        nextHour = 0;
        while (nextHour < endHour - 1) {
            if(!unavailable){
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == endDate) {
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text(`${maxEquipment}`);
                    }
                } else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == endDate) {
                        maxEquipment = parseInt(jQuery(`.equipment-availability-table tbody td.${preEndDay}.${nextHour}${daysArray[preEndDay]}`).text());
                        maxEquipment = maxEquipment - equipmentAmount;
                        jQuery(`.equipment-availability-table tbody td.${preEndDay}.${nextHour}${daysArray[preEndDay]}`).text(`${maxEquipment}`);
                    }
                }
            }else {
                if (firstPropDay.getDay() == 0) {
                    if(moment(jQuery(`#dateOverHoursEquipment6`).attr('over-date')).format('YYYY-MM-DD') == endDate) {
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.6.${nextHour}${daysArray[6]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.6.${nextHour}${daysArray[6]}`).text('');
                    }
                }else {
                    if(moment(jQuery(`#dateOverHoursEquipment${firstPropDay.getDay()-1}`).attr('over-date')).format('YYYY-MM-DD') == endDate) {
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]} label`).css('background-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).css('border-bottom-color', '#9BA1A3');
                        jQuery(`.tabela tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).addClass('unavailable');
                        jQuery(`.equipment-availability-table tbody td.${firstPropDay.getDay() - 1}.${nextHour}${daysArray[firstPropDay.getDay() - 1]}`).text('');
                    }
                }
            }

            nextHour++;
        }
    }

    jQuery(".equipment-availability-table tbody td").each(function() {
        if(!jQuery(this).hasClass('available')){
            jQuery(this).css('background','#9BA1A3');
            jQuery(this).text("");
        }else {
            let classesEqCalendarTd = jQuery(this).attr('class').replace( /\s/g, '.');
            if(parseInt(jQuery(this).text()) == <?php echo $maxEquipmentAmount ?>){
                jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FFFFFF');
                jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#C0C3C3');
                jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FFFFFF');
                jQuery(this).css('background','#008474');
            }else if(parseInt(jQuery(this).text()) > 0 ){
                setTimeout(function(){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#FF9900');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#FF9900');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#FF9900');
                }, 100);

                jQuery(this).css('background','#008474');
            }else {
                setTimeout(function(){
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('background-color','#DA697A');
                    jQuery(`.tabela td.${classesEqCalendarTd}`).css('border-bottom-color','#DA697A');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('background-color','#DA697A');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).css('pointer-events','none');
                    jQuery(`.tabela td.${classesEqCalendarTd} label`).addClass('booked');
                }, 100);
                jQuery(this).css('background','#DA697A');
            }
        }
    });

    for (let i = 0; i < unavailableLength; i++) {
        unavailable[i] = unavailable[i].slice(0, -1);
        unavailable[i] = unavailable[i].substr(1);
        unavailable[i] = unavailable[i].split("|");
        let startDate = moment(unavailable[i][1]).format('Y-MM-DD');
        let endDate =  moment(unavailable[i][1]).format('Y-MM-DD');
        let startHour = unavailable[i][2];
        let endHour = unavailable[i][3];
        if (startDate === endDate) {
            paintOneRowEquipment(startDate, startHour, endHour, null, true);
        } else if (startDate < endDate) {
            paintMoreRowsEquipment(startDate, endDate, startHour, endHour, null, true);
        }
    }

    let prevDisable = new Date();
    if(nextDateEquipment.getWeek() == prevDisable.getWeek()){
        jQuery('.equipment-availability-table thead th.prevArrowEquipment').css('pointer-events','none');
    }

    for (var b = 0; b < 7; b++) {
        for (var i = 0; i < 24; i++) {
            jQuery(`.tabela .${b}.${i}${days[b]} .tests`).filter(function () {
                if (jQuery(this).text() === `${i}:00`) {
                    let atrdate = new Date(jQuery(this).attr('date'));
                    if (atrdate < prevDisable) {
                        jQuery(this).parent().css("pointer-events", 'none');
                        jQuery(this).parent().css("opacity", '0');
                        jQuery(this).parent().parent().parent().css("background", '#9BA1A3');
                        jQuery(this).parent().parent().parent().css("border-bottom-color", '#9BA1A3');
                    } else {
                        jQuery(this).parent().css("opacity", '1');
                    }
                }
            });
        }
    }

    //paint passed days
    var startDate = new Date();
    for (let i = 0; i < 7; i++) {
        if(moment(jQuery(`#dateOverHoursEquipment${i}`).attr('over-date')).format('YYYY-MM-DD') <= moment(startDate).format('YYYY-MM-DD')) {
            for (let j = 0; j < 24; j++) {
                jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).css("background-color", '#9BA1A3');
                jQuery(`.equipment-availability-table tbody td.${i}.${j}${daysArray[i]}`).text('');
            }
        }
    }
</script>

