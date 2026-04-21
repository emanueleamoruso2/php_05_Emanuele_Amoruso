<?php
$arr=[25,44,32,56,78,5];
$sum=0;
$valori_pari=0;
for($i=0;$i<count($arr);$i++){
    if($arr[$i]%2==0){
        $sum=$sum+$arr[$i];
        $valori_pari=$valori_pari + 1;
    }
}

echo($sum/$valori_pari);
?> ;
