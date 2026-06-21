<?PHP 
function getUrl($url)
{
	
	$username = 'monitor';
	$password = 'monitor22';

	$ch = curl_init();
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
	curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	curl_setopt($ch, CURLOPT_HTTPGET, 1);

	$data = curl_exec($ch); 
	if($data == FALSE){
		die("cURL Error: " . curl_error($ch));
	}

	curl_close($ch); 
	return $data;
}
?>