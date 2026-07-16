<?php
require_once "config/koneksi.php";
$sqlgetwacenter="SELECT * FROM `whatsapp_center` WHERE `aktif`='Y'";
$getwacenter=$conn->query($sqlgetwacenter);
$jumwacenter=$getwacenter->num_rows;
$wacnt=$getwacenter->fetch_assoc();

if($jumwacenter>0){
	$result = mysqli_query($conn, "SELECT * FROM `outbox` WHERE `DeliveryReport` ='default'");
    while ($row=mysqli_fetch_array($result)){
        $nohp=$row['DestinationNumber'];
        $hp = substr_replace($nohp,'62',0,1);
        $msg = $row['TextDecoded'];
        $ID=$row['ID'];
        //echo $ID;
        //echo "<br />";
        $tes = mysqli_query($conn, "UPDATE `outbox` SET `DeliveryReport` ='yes' WHERE `ID`=$ID");   
        /* if ($tes) {
            echo "sudah update";    
        } else {
            echo "belum";    
        } */
        //$url = 'https://app.whacenter.com/api/send';
        $url = $wacnt['url_request'];
        $device_id=$wacnt['device_id'];
        //$device_id='69de0682124f21cd745c716035b48d2f';
        $curl = curl_init($url);
        $nohp2= $hp;
        // device ID didapatkan dari akun whacenter.com setelah berlangganan
        $data = array(
            'device_id' => $device_id,
            'number' => $nohp2,
            'message' => $msg,
        );
        $payload = $data;
        curl_setopt($curl, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($curl);
        //echo $response;
        $err = curl_error($curl);
        curl_close($curl);
        //echo $response;
        //echo $wacnt['url_request'];
        //echo $wacnt['device_id'];
    }
}
?>