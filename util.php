<?php
    function Upper($x) {return strtoupper($x);}
    function Lower($x) {return strtolower($x);}
    function Length($x) {return strlen($x);}
    function STI($x) {return intval($x);}
    function ITS($x) {return strval($x);}
    function PosF($frase,$x) {return strpos($frase,$x);}
    
    function Repli($a,$t) {
        $x='';
        for ($i=1;$i<=$t;$i++) {$x=$x.$a;}
        return $x;
    }
    function StrZero($n,$t) {
        $x='';
        $s=strval($n);
        $l=strlen($s);
        if ($l<$t) {$x=Repli('0',$t-$l).$s;}
        else {$x=substr($s,0,$t);}
        return $x;
    }
    function Hoje($c) {
        $d=date('d-m-Y');
        $d=substr($d,0,2).$c.substr($d,3,2).$c.substr($d,6,4);
        return $d;
    }
    function HojeSql($c) {
        $d=date('Y-m-d');
        $d=substr($d,0,4).$c.substr($d,5,2).$c.substr($d,8,2);
        return $d;
    }
    function Hora4() {
        return date('h-m');
    }
    function Hora8() {
        return date('H:i:s');
    }
    function MesAno($c) {
        $d=date('d-m-Y');
        $d=substr($d,3,2).$c.substr($d,6,4);
        return $d;
    }
    function MesAnoProx($ma,$c) {
        $m=substr($ma,0,2);
        $a=substr($ma,3,4);
        $mm=intval($m);
        $aa=intval($a);
        if ($mm<12) {$mm=$mm+1;}
        else {
            $mm=1;
            $aa=$aa+1;
        }
        $m=StrZero($mm,2);
        $a=StrZero($aa,4);
        return $m.$c.$a;
    }
    function MesAnoAnt($ma,$c) {
        $m=substr($ma,0,2);
        $a=substr($ma,3,4);
        $mm=intval($m);
        $aa=intval($a);
        if ($mm>1) {$mm=$mm-1;}
        else {
            $mm=12;
            $aa=$aa-1;
        }
        $m=StrZero($mm,2);
        $a=StrZero($aa,4);
        return $m.$c.$a;
    }
    function At($f,$c) {
        $x=-1;
        $t=strlen($f);
        $i=0 ;
        $vsai=FALSE;
        while ( ($i<$t) and (!$vsai) ) {
            $vv=substr($f,$i,1);
            if ($vv==$c) {
               $x=$i;
               $vsai=TRUE;
            }
            $i++;
        }
        return $x;
    }
    function NomeMes($m) {
        $x='';
        switch ($m) {
            case 1:  $x='Janeiro'; break;
            case 2:  $x='Fevereiro'; break;
            case 3:  $x='Março'; break;
            case 4:  $x='Abril'; break;
            case 5:  $x='Maio'; break;
            case 6:  $x='Junho'; break;
            case 7:  $x='Julho'; break;
            case 8:  $x='Agosto'; break;
            case 9:  $x='Setembro'; break;
            case 10: $x='Outubro'; break;
            case 11: $x='Novembro'; break;
            case 12: $x='Dezembro'; break;
        }
        return $x;
    }
    function NomeMesRed($m) {
        $x='';
        switch ($m) {
            case 1:  $x='Jan'; break;
            case 2:  $x='Feb'; break;
            case 3:  $x='Mar'; break;
            case 4:  $x='Apr'; break;
            case 5:  $x='May'; break;
            case 6:  $x='Jun'; break;
            case 7:  $x='Jul'; break;
            case 8:  $x='Aug'; break;
            case 9:  $x='Sep'; break;
            case 10: $x='Oct'; break;
            case 11: $x='Nov'; break;
            case 12: $x='Dec'; break;
        }
        return $x;
    }
    function TrocaC($antes,$depois,$frase) {
        $t=Length($frase);
        $x='';
        for ($i=0;$i<$t;$i++) {
            $a=substr($frase,$i,1);
            if ($a==$antes) {$x.=$depois;} else {$x.=$a;}
        }            
        return $x;
    }
    function TrocaF($antes,$depois,$frase) {
        $t=Length($antes);
        $x=$frase;
        $continua=TRUE;
        while ($continua) {
            $t1=Length($x);
            $i=PosF($x,$antes);
            if ($i===FALSE) {$continua=FALSE;}
            else {
                $x1=substr($x,0,$i).$depois;
                if ($t1>($i+$t-1)) {$x=$x1.substr($x,$i+$t,$t1-($i+$t-1));}
                else {$x=$x1;}
            }
        }
        return $x;
    }
    function Space($i) {
        return Repli('&nbsp',$i);
    }
    function AnoBisexto($ano) {
        $a=intval($ano)-1992;
        if (($a%4)==0) {$x=TRUE;}
        else {$x=FALSE;}
        return $x;
    }
    function UltimoDiaMes($m) {
        $m=intval($m);
        if ($m==2) {if (AnoBisexto(date('Y'))) {$d=29;} else {$d=28;}
        } else {if (($m==1) or ($m==3) or ($m==5) or ($m==7) or ($m==8) or ($m==10 or ($m==12))) {$d=31;} else {$d=30;}}
        return $d;
    }
    function HojeMais($dias) {
        if ($dias==0) {$s=strtotime('now');}
        else {$s=strtotime('+'.$dias.' days');}
        return date('d-m-Y',$s);
    }
    function HojeMenos($dias) {
        if ($dias==0) {$s=strtotime('now');}
        else {$s=strtotime('-'.$dias.' days');}
        return date('d-m-Y',$s);
    }
    function HojeMenosSql($dias) {
        if ($dias==0) {$s=strtotime('now');}
        else {$s=strtotime('-'.$dias.' days');}
        return date('Y-m-d',$s);
    }
    function DataMais($d,$dias) {
        $s=strtotime($d);
        $s=strtotime('+'.$dias.' days',$s);
        return date('d-m-Y',$s);
    }
    function DataMenos($d,$dias) {
        $s=strtotime($d);
        $s=strtotime('-'.$dias.' days',$s);
        return date('d-m-Y',$s);
    }
    function TrazCampoC($NomeArquivo,$NomeCampo,$Codigo) {
        require('coneccao.php');
        $query="SELECT ".$NomeCampo." from ".$NomeArquivo." where codigo=".$Codigo;
        $Qaux=@mysqli_query($con,$query);
        $vCampos=@mysqli_fetch_array($Qaux);
        return $vCampos[$NomeCampo];
    }
    
?>  
