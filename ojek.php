<?php

class User{
    protected $nama;
    protected $noHp;

    public function __construct($nama,$noHp){
        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama(){
        return $this->nama;
    }

    public function getNoHp(){
        return $this->noHp;
    }

    public function getStatus(){
        return "User";
    }
}

class Pelanggan extends User{
    private $poin = 0;

    public function getStatus(){
        return "Member";
    }

    public function tambahPoin($total){
        $this->poin += floor($total/10000);
    }

    public function getPoin(){
        return $this->poin;
    }
}

class Layanan{
    private $jenis;
    private $tarif;

    public function __construct($jenis){

        $data = [
            "GoRide Reguler"=>2500,
            "GoRide Prioritas"=>3000,
            "GoCar"=>4500,
            "GoCar XL"=>6000,
            "GoFood"=>2000
        ];

        $this->jenis = $jenis;
        $this->tarif = $data[$jenis];
    }

    public function getTarif(){
        return $this->tarif;
    }

    public function getJenisLayanan(){
        return $this->jenis;
    }
}

class Voucher{
    private $diskon = 0;

    public function __construct($kode){

        if($kode=="HEMAT10"){
            $this->diskon = 10;
        }elseif($kode=="HEMAT20"){
            $this->diskon = 20;
        }elseif($kode=="HEMAT30"){
            $this->diskon = 30;
        }
    }

    public function hitungDiskon($subtotal){
        return ($subtotal * $this->diskon)/100;
    }
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Ojol OOP</title>
</head>
<style>
        body {
            font-family: sans-serif; 
            line-height: 1.6;     
            text-align: center;    
            padding-top: 50px;
        }
        form {
            display: inline-block; 
            text-align: left; 
            padding: 0;
        }

    .btn button{
    background-color: green;
    color: white;
    border: none;
    padding: 12px 40px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    width: 200px;
}

.btn button:hover{
    background-color: darkgreen;
    width: 100%;
}
</style>
<body>

<h2>Transaksi Ojol</h2>

<form method="post">

Nama : <br>
<input type="text" name="nama">
<br><br>

No HP : <br>
<input type="text" name="nohp" >
<br><br>

Jarak Tempuh (KM) : <br>
<input type="number" name="jarak">
<br><br>

Layanan : <br>
<select name="layanan">
    <option>GoRide Reguler</option>
    <option>GoRide Prioritas</option>
    <option>GoCar</option>
    <option>GoCar XL</option>
    <option>GoFood</option>
</select>
<br><br>

Voucher : <br>
<input name="voucher"></input>
<br><br>

<div class="btn">
<button type="submit" name="proses" >Hitung</button>
</div>
</form>

<?php

if(isset($_POST['proses'])) {

    $nama = $_POST['nama'];
    $nohp = $_POST['nohp'];
    $jarak = $_POST['jarak'];
    $jenis = $_POST['layanan'];
    $kode = $_POST['voucher'];


    if ($nama == "") {
        echo "Error: Nama masih kosong mohon di isi";
    } elseif ($nohp == "" || $nohp < 1000000000) {
        echo "Error: Nomor HP masih kosong mohon di isi ";
    } elseif ($jarak == "" || $jarak <= 0) {
        echo "Erorr : Jarak tempuh masih kosong harus diisi dan diisi lebih dari 0";
    } else {

    $pelanggan = new Pelanggan($nama,$nohp);
    $layanan = new Layanan($jenis);
    $voucher = new Voucher($kode);
  

    $subtotal = $jarak * $layanan->getTarif();

    $diskonMember = 0;
    if($subtotal > 50000){
        $diskonMember = $subtotal * 0.05;
    }

    $diskonVoucher = $voucher->hitungDiskon($subtotal);

    $admin = 1000;
    $total = $subtotal - $diskonMember - $diskonVoucher + $admin;
    $pelanggan->tambahPoin($total);

    echo "<hr>";
    echo "<h2>STRUKTUR PEMBAYARAN</h2>";

    echo "Nama Pelanggan : ".$pelanggan->getNama()."<br>";
    echo "Status : ".$pelanggan->getStatus()."<br><br>";

    echo "Layanan : ".$layanan->getJenisLayanan()."<br>";
    echo "Jarak : ".$jarak." KM<br>";
    echo "Tarif/KM : Rp ".$layanan->getTarif()."<br><br>";

    echo "Subtotal : Rp ".$subtotal."<br>";
    echo "Diskon Member : Rp ".$diskonMember."<br>";
    echo "Diskon Voucher : Rp ".$diskonVoucher."<br>";
    echo "Biaya Admin : Rp ".$admin."<br><br>";

    echo "<b>Total Bayar : Rp ".$total."</b><br>";
    echo "Poin : ".$pelanggan->getPoin();
}}

?>

</body>
</html>