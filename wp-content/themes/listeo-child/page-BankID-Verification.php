<?php

/*
 * Template Name: BankID-Verification
 *
 * This is the template that displays if the current user is already verified by Criipto login [BankID] or not?
 *
 * @package WPVoyager
 */

$current_user = wp_get_current_user();
$userid = $current_user->ID;
if ($userid != 0) {
	$servername = "127.0.0.1";
	$database = "dbtxrjhhu3prre";
	$username = "ub2wvm7qsfa6g";
	$password = "vdgxmw5mjseg";
	// Create connection
	$conn = mysqli_connect($servername, $username, $password, $database);

    // Check connection
	if (!$conn) {
      die("Connection failed: " . mysqli_connect_error());
	}
    if($result = mysqli_query($conn, "select status from ptn_user_bankid_status where id = '$userid'")){


    $rows = mysqli_num_rows($result);
	if ($rows) {     
    
	while ($row = mysqli_fetch_array($result)) {
		$my_var = $row['status'];
	
	  if ($my_var == "0" ){
		echo do_shortcode('[criipto acr_values="urn:grn:authn:no:bankid" domain="gibbs-as-test.criipto.id" client_id="urn:auth0:dev-mvj1-12l" implicit="id_token" authority="https" port="port" afterLogOutRedirect="https://www.staging50.gibbs.no/min-gibbs/"]', true);
		 /*
		 ?>
		<script type="text/javascript">
		window.location.href = 'https://gibbs-as-test.criipto.id/oauth2/authorize?acr_values=urn%3Agrn%3Aauthn%3Ano%3Abankid&response_mode=query&response_type=code&redirect_uri=https%3A%2F%2Fwww.staging50.gibbs.no%2Fbankid-verification&client_id=urn%3Aauth0%3Adev-mvj1-12l&nonce=ff0907bf5083c9d3c2e2859bc43076b8&state=f137a4e35c7158f3018bc3dff7500716&scope=openid';
		</script>
		<?php 
		 */
		 
		$sql = "UPDATE ptn_user_bankid_status SET status=1 WHERE id=$userid";

		if(mysqli_query($conn, $sql)){
			echo "Record updated successfully.";
		} else {
			echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
		}
	  }
	  else if ($my_var == "1" ){	  
		?>
		<script type="text/javascript">
		window.location.href = 'https://www.staging50.gibbs.no/min-gibbs/';
		</script>
		<?php 
		
		/*$URL="https://www.staging50.gibbs.no/min-gibbs/";
		echo "<script type='text/javascript'>document.location.href='{$URL}';</script>";
		echo '<META HTTP-EQUIV="refresh" content="0;URL=' . $URL . '">';
		*/
	  }
	}
	}
	else if (!$rows) {


	/*else if ($row->status == NULL) 
	{
			 //do_shortcode('[criipto acr_values="urn:grn:authn:no:bankid" domain="gibbs-as-test.criipto.id" client_id="urn:auth0:dev-mvj1-12l" implicit="id_token" //authority="https" port="port" afterLogOutRedirect="https://www.staging50.gibbs.no/min-gibbs/"]', true);
 		$sql = "INSERT INTO ptn_user_bankid_status (id , status) VALUES ( $userid, 1)";
		echo $sql;
        if(mysqli_query($conn, $sql)){
             echo "Record inserted successfully.";
        } else{
             echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
        }
	*/
/* free result set */
    //$result->close();
// Close connection
//mysqli_close($conn);
	
		
//		$result = mysqli_query($conn, "insert into ptn_user_bankid_status (status) values (1) where id = '$userid'");//INSERT INTO `ptn_user_bankid_status`(`id`, `status`) VALUES(17,1);
		//$result = mysqli_query($conn, "UPDATE ptn_user_bankid_status SET status = 1 WHERE id = '$userid'");
	//}
		
		echo do_shortcode('[criipto acr_values="urn:grn:authn:no:bankid" domain="gibbs-as-test.criipto.id" client_id="urn:auth0:dev-mvj1-12l" implicit="id_token"  authority="https" port="port" afterLogOutRedirect="https://www.staging50.gibbs.no/min-gibbs/"]', true);
		
		/*		 ?>
		<script type="text/javascript">
		window.location.href = 'https://gibbs-as-test.criipto.id/oauth2/authorize?acr_values=urn%3Agrn%3Aauthn%3Ano%3Abankid&response_mode=query&response_type=code&redirect_uri=https%3A%2F%2Fwww.staging50.gibbs.no%2Fbankid-verification&client_id=urn%3Aauth0%3Adev-mvj1-12l&nonce=ff0907bf5083c9d3c2e2859bc43076b8&state=f137a4e35c7158f3018bc3dff7500716&scope=openid';
		</script>
		<?php 
		*/
		$sql = "INSERT INTO ptn_user_bankid_status (id , status) VALUES ( $userid, 1)";
		echo $sql;
        if(mysqli_query($conn, $sql)){
             echo "Record inserted successfully.";
        } else{
             echo "ERROR: Could not able to execute $sql. " . mysqli_error($link);
	}
	}

/* free result set */
    $result->close();
// Close connection
mysqli_close($conn);
		
	
}}

?>


