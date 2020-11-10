/**
 * Document ready function
 *
 * @param LabARC
 */
jQuery( document ).ready( function( $ ) {
	// On click of checkbox show respective textarea
	$( document ).on( "change", "input[class^='lab-arc-create-']", function() {
		var id = $( this ).data( 'id' );
		if ( $( this ).is( ":checked" ) ) {
			$( id ).show();
			$( this ).css( "cssText", "border: none !important" );
			$( this ).parents( '.lab-arc-add-cntnt-block' ).css( "cssText", "border: 1px solid #d4d4d5 !important" );
		} else {
			$( id ).hide();
			$( this ).parents( '.lab-arc-add-cntnt-block' ).css( 'border', '' );
		}
	} );
	// If success message is set
	if ( LabARC.is_res_success != '' ) {
		window.history.pushState( null, null, LabARC.is_res_success );
	}
	if ( LabARC.is_cnfg_success != '' ) {
		window.history.pushState( null, null, LabARC.is_cnfg_success );
	}
	if ( LabARC.blnk_data_success != '' ) {
		window.history.pushState( null, null, LabARC.blnk_data_success );
	}
	// Onclick of delete all checkobox
	$( document ).on( "change", ".lab-arc-del-all", function() {
		if ( $( this ).is( ":checked" ) ) {
			$( "input[class^='lab-arc-del-']" ).prop( "checked", "checked" );
		} else {
			$( "input[class^='lab-arc-del-']" ).prop( "checked", false );
		}
	} );
	// Onclick of config all checkobox
	$( document ).on( "change", ".lab-arc-cnfg-all", function() {
		if ( $( this ).is( ":checked" ) ) {
			$( "input[class^='lab-arc-cnfg-']" ).prop( "checked", "checked" );
		} else {
			$( "input[class^='lab-arc-cnfg-']" ).prop( "checked", false );
		}
	} );
	// On change of any checkbox
	$( document ).on( 'change', "input[class^='lab-arc-del-']", function() {
		if ( !$( this ).is( ":checked" ) ) {
			$( ".lab-arc-del-all" ).prop( "checked", false );
		}
	} );
	// On change of any checkbox
	$( document ).on( 'change', "input[class^='lab-arc-cnfg-']", function() {
		if ( !$( this ).is( ":checked" ) ) {
			$( ".lab-arc-cnfg-all" ).prop( "checked", false );
		}
	} );
	// Open popup for database reset
	$( document ).on( 'click', '.lab-arc-db-res-all-btn', function() {
		$( '.ui.modal' ).modal( {
			blurring: true
		} ).modal( 'show' );
	} );
	// Create tabination for daabase ceaning menu
	$( ".lab-arc-db-clean-types .lab-arc-db-clean-tabs" ).tab();
	/**
	 * Declare function to delete data
	 *
	 * @param clicked_el button
	 */
	function lab_arc_clean_data( clicked_el ) {
		var clicked_row = clicked_el.parents( "tr" ); // Get row for clicked button
		clicked_el.prop( "disabled", true ).text( LabARC.cleaning ); // Disable clicked button
		var type = clicked_el.data( "action" ); // Get action
		var clean_name = clicked_el.data( "clean_name" ); // Get clean name
		var clean_type = clicked_el.data( "clean_type" ); // Get clean type
		// Create data for firing in ajax
		var data = {
			action: "lab_arc_db_clean_database",
			type: type,
			clean_name: clean_name,
			clean_type: clean_type
		};
		// Fire post request
		return $.post( LabARC.ajaxurl, data, function( response ) {
			var response_data = JSON.parse( response ); // Get response data
			if ( response_data.success ) { // If response contains success
				var count = parseInt( response_data.count, 10 ); // Get count
				$( ".lab-arc-db-clean-count", clicked_row ).text( count.toLocaleString() ); // Count Col
				$( ".lab-arc-db-clean-percentage", clicked_row ).text( response_data.percentage ); // Get percentage Of Col
				if ( count === 0 ) { // Change action
					clicked_el.parent( "td" ).html( LabARC.not_apply );
				}
				$.each( response_data.stats, function( key, value ) { // Change stats
					$( ".lab-arc-db-clean-type-" + key ).text( parseInt( value, 10 ).toLocaleString() );
				} );
				clicked_row.parents( ".lab-arc-db-cleaner" ).prev( ".lab-arc-db-clean-message" ).html( "<div class='updated'><p>" + response_data.clean_status + "</p></div>" ); // Referesh message
				clicked_row.parents( ".lab-arc-db-cleaner" ).prev( ".lab-arc-db-clean-message" ).show();
				$( ".lab-arc-db-clean-details-data", clicked_row ).html( "" ).hide(); // Hide Cleaning Details
				clicked_el.prop( "disabled", false ).text( LabARC.clean ); // Remove Disabled
			}
		} );
	}

	// On click of Details button
	$( document ).on( "click", ".lab-arc-btn-clean-details", function( e ) {
		e.preventDefault();
		var type = $( this ).data( "action" ); // Get type
		var clean_name = $( this ).data( "clean_name" ); // Get clean name
		var clean_type = $( this ).data( "clean_type" ); // Get clean type
		var clicked = $( this ); // Get clicked element
		// Generate data for firing ajax
		var data = {
			action: "lab_arc_db_clean_details",
			type: type,
			clean_name: clean_name,
			clean_type: clean_type
		};
		// Fire ajax
		$.post( LabARC.ajaxurl, data, function( response ) {
			var response_data = JSON.parse( response ); // Get response
			if ( response_data.success ) { // If response contains success
				if ( response_data.data.length > 0 ) { // If length is greater than 0
					var html = "";
					$.each( response_data.data, function( i, n ) { // Generate HTML
						html += "<li>" + n + "</li>";
					} );
					$( ".lab-arc-db-clean-details-data", clicked.parents( "tr" ) ).html( "<ol>" + html + "</ol>" ).show(); // Append data to row
				}
			}
		} );
	} );
	// On click of Clean button
	$( document ).on( "click", ".lab-arc-btn-clean", function( e ) {
		e.preventDefault();
		// Pass clicked element in function to clean data
		lab_arc_clean_data( $( this ) );
	} );
	// On click of clean all button
	$( document ).on( "click", ".lab-arc-btn-clean-all", function( e ) {
		e.preventDefault();
		// Declare variables
		var clicked_el = $( this );
		var lab_arc_btn_clean = $( ".lab-arc-btn-clean" );
		var clean_all;
		clicked_el.prop( "disabled", true ).text( LabARC.cleaning ); // Disable clicked button
		// Loop on all clean buttons until all post gets complete
		clean_all = lab_arc_btn_clean.toArray().reduce( function( current, next ) {
			return current.then( function() {
				return lab_arc_clean_data( $( next ) );
			} );
		}, $().promise() );
		/**
		 * Document ready function
		 *
		 * @param LabARC
		 */
		clean_all.done( function() {
			// Remove Disabled
			clicked_el.prop( "disabled", false ).text( LabARC.clean_all );
		} );
	} );
} );