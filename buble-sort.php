<?php
    $data = [80 , 22 , 17 , 7 , 46 , 32 , 5 , 75];
    $temp;
    $arr = "";

    echo "<p><b>Array sebelum proses sorting (<i>Buble Sort</i>) </b></p>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr=$arr.$data[$i].",";
        }else{
            $arr=$arr.$data[$i];
        }
    }
    echo "Data = [ ".$arr."]<br>";

    for ($i=0;$i<count($data);$i++){
        for ($j=count($data)-1;$j>$i;$j--){
            if ($data[$j]<$data[$j-1]){
                $temp=$data[$j];
                $data[$j]=$data[$j-1];
                $data[$j-1]=$temp;
            }
        }
    }

    echo "<hr>";
    $arr = "";
    echo "<p><b>Array setelah proses sorting (<i>Buble Sort</i>)</b></p>";
    for ($i=0;$i<count($data);$i++){
        if ($i<count($data)-1){
            $arr=$arr.$data[$i].",";
        }else{
            $arr=$arr.$data[$i];
     }
    }
    echo "Data = [ ".$arr."]<br>";
?>