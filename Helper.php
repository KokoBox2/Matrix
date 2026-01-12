<?php

class Helper
{
    static function isEven($number): bool
    {
        if ($number == 0) {
            return true;
        }

        return $number % 2 == 0;
    }

    static function isPrime(int $number): bool
    {
        if($number==0||$number==1){return false;}
        for ($i=2;$i<$number;$i++){
            if ($number%$i==0){return false;}
        }
        return true;
    }

    static function ossz($be){
        $ossz=0;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                $ossz+=(int)$be[$i][$j];
            }
            
        }
        
        return $ossz;
    }
    static function haromossz($be){
        $harromaloszto=0;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if ((int)$be[$i][$j]%3==0)
                $harromaloszto+=(int)$be[$i][$j];
            }
            
        }
        
        return $harromaloszto;
    }
    static function small($be){
        $legkis=100;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if ((int)$be[$i][$j]<$legkis)
                $legkis=$be[$i][$j];
            }
            
        }
        
        return $legkis;
    }
    static function rowsmall($be){
        $min=100;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if ((int)$be[$i][$j]>self::small($be)&&$min>(int)$be[$i][$j])
                $min=$be[$i][$j];
            }
            
        }
        
        return $min;
    }
    static function big($be){
        $big=0;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if ((int)$be[$i][$j]>$big)
                $big=$be[$i][$j];
            }
            
        }
        
        return $big;
    }
    static function rowbig($be){
        $max=0;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if ((int)$be[$i][$j]<self::big($be)&&$max<(int)$be[$i][$j])
                $max=$be[$i][$j];
            }
            
        }
        
        return $max;
    }
    static function primeszamolo($be){
        $primdb=0;
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                if (self::isPrime((int)$be[$i][$j])){
                    $primdb+=1;
                }
                
            }
            
        }
        
        return $primdb;
    }
    static function gyakorisag($be){
        $leghosszab=0;
        $hossz=0;
        $legjobbindex=0;
        $index=0;
        $szamok=[];
        for ($i=0;$i<count($be);$i++){
            for ($j=0;$j<count($be[$i]);$j++){
                $szamok[]=(int)$be[$i][$j];
            }
            
        }
        sort($szamok);
        for ($i=1;$i<count($szamok);$i++){
            if($szamok[$i-1]==$szamok[$i]){
                $hossz+=1;
                $index=$i-1;
                if($leghosszab<$hossz){
                    $leghosszab=$hossz;
                    $legjobbindex=$index;
                }
            }
            else{
                $hossz=0;
                $index=0;
            }

        }
        $kifele=[$szamok[$legjobbindex],$leghosszab+1];
        return $kifele;
    }
    static function nincsbenne($be): array
    {
        $nincsbenne = [];
    
        $numbers = [];
        for ($i=0;$i<count($be);$i++) {
            for ($j = 0; $j < count($be[$i]); $j++) {
                $numbers[] = $be[$i][$j];
            }
        }
    
        for ($i = 0; $i < count($numbers); $i++) {
            if (!in_array($i, $numbers)) {
                $nincsbenne[] = $i;
            }
        }
        return $nincsbenne;
    }
        static function feladattabla($be): array
    {
        $tabla=[];
        for ($i=0;$i<count($be);$i++) {
            $ossz=0;
            $legkis=999;
            $legnagy=0;
            $primossz=0;
            for ($j = 0; $j < count($be[$i]); $j++) {
                $ossz+= $be[$i][$j];
                if ($be[$i][$j]<$legkis) {$legkis=$be[$i][$j];}
                if ($be[$i][$j]>$legnagy) {$legnagy=$be[$i][$j];}
                if (self::isPrime((int)$be[$i][$j])) {$primossz+=(int)$be[$i][$j];}
            }
            $tabla[$i] = [$legkis, $legnagy, $ossz, $primossz];
        }
        return $tabla;
    }
}