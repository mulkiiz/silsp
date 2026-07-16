<?php
if(count(get_included_files()) ==1) exit("Direct access tidak diijinkan.");
class BnspApi
{
	protected $_phpsess="/tmp/phpsess";
	protected $_urlbnspapi="https://bnsp.go.id/api/";
	protected $_urlbnsp="https://bnsp.go.id/";
	protected $_publiktoken="tgkEvljWbJLXAruVUpeS4oMa6Zh91qCDnRzY2xHI5swfTPOicNy0Q87F3BGKdm";
	protected $_privatetoken="q5HAVEaiMpYvrnWhP3GIbjw8DR7ocxgUkL9O6CBKlFZ2mQfX4zT0dtSNJs1eyu";
	protected $_jenisapi=1;
	
    protected static $_instance = null;
        protected function __construct() {
    }

    public static function getInstance()
    {
        if (null === self::$_instance) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }
	
	public function curl($lib,$post=array())
	{
        $ch = curl_init();
        
        curl_setopt( $ch, CURLOPT_COOKIEJAR, $this->_phpsess );
        curl_setopt( $ch, CURLOPT_COOKIEFILE, $this->_phpsess );
        curl_setopt( $ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.1) Gecko/20061204 Firefox/2.0.0.1' );
        curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0 );
        curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0 );
        curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 0 );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1 );
        curl_setopt( $ch, CURLOPT_URL, $this->_urlbnspapi.$lib );
        curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt( $ch, CURLOPT_POSTFIELDS, $post);
		
		$hasilurl=curl_exec( $ch );
		$info = json_decode($hasilurl,true);
		
		curl_close($ch);
		return $hasilurl;
    }
	
	public function auth(){
		
		if($this->_jenisapi==1){
			$data=array(
				"jenis"=>$this->_jenisapi,
				"token"=>$this->_publiktoken
			);
			
			$hasil=$this->curl("reqauth",$data);
			return $hasil;
		}
	}
	
	public function postapi($lib,$data=array()){
		$hasil=$this->curl($lib,$data);
		
		$datareturn=json_encode(array("status"=>99,"pesan"=>"Terjadi kesalahan"),true);
		$ulang=TRUE;	
		$jumlahcoba=0;
		while ($ulang) {
			$arrdata=json_decode($hasil,true);
			if($jumlahcoba>5) {
				$datareturn=json_encode(array("status"=>98,"pesan"=>"Time out"),true);
				$ulang=FALSE;
			}
			
			if(isset($arrdata['status'])){
				if($arrdata['status']==100){
					$hasil=$this->auth();
				}
				
				if($arrdata['status']==0){
					$datareturn=json_encode($hasil,true);
					$ulang=FALSE;
				}
				
				if($arrdata['status']==1){
					$hasil=$this->curl($lib,$data);
				}
				
				if($arrdata['status']==2){
					$datareturn=json_encode($arrdata['data']);
					$ulang=FALSE;
				}
				
				if($arrdata['status']>90){
					$datareturn=json_encode($hasil,true);
					$ulang=FALSE;
				}
			}
			$jumlahcoba++;
		}
		return $datareturn;
	}
}
