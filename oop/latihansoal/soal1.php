
<?php 
class motor {
    public $merk = "honda semakin di depan🏍🏍" ;
    public $jenis_motor = "supra geterrr📛📛" ;
    public $bahan_bakar = "solarrrr🚀🚀";
    public $warna ="merah";
public function honda()
{
    return ;
}
public function jenis()
{
    return ;
}
public function bahanbakar()
{
    return ;
}
public function warna()
{
    return "warna nya sangat merah mengkilat🔴🔴";
}

}

$motor1 = new motor();
echo " merk motor itu adalah:" .$motor1->merk. "<br>";
echo "jenis motor itu adalah:" .$motor1->jenis_motor."<br>";
echo "bahan bakar motor itu:" .$motor1->bahan_bakar."<br>";
echo "warna motor itu adalah:" .$motor1->warna()."<br>";