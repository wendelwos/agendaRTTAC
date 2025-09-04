<?php

    setlocale(LC_ALL, "pt_BR", "pt_BR.iso-8859-1", "pt_BR.utf-8", "portuguese");
    header("Content-Type: text/html; charset=utf-8",true);
    date_default_timezone_set('America/Sao_Paulo');
    ini_set('default_charset','ISO-8859-1');
    

    $dia = array('Domingo', 'Segunda', 'Ter&ccedil;a', 'Quarta', 'Quinta', 'Sexta', 'S&aacute;bado');
    $diapre = array('Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'S&aacute;b');

    function getFeriados($dtFeriado){

        $ano = date('Y');
        $dia = 86400;
        $datas = array();
        $datas['pascoa'] = easter_date($ano);
        $datas['sexta_santa'] = $datas['pascoa'] - (2 * $dia);
        $datas['carnaval'] = $datas['pascoa'] - (46 * $dia);
        $datas['corpus_cristi'] = $datas['pascoa'] + (60 * $dia);

        $feriados = array (
                    '01/01',
                    //'02/02',  Navegantes
                    date('d/m',$datas['carnaval']),
                    date('d/m',$datas['sexta_santa']),
                    date('d/m',$datas['pascoa']),
                    '21/04',
                    '01/05',
                    date('d/m',$datas['corpus_cristi']),
                    '07/09',
                    '20/09', // Revolu��o Farroupilha \m/
                    '12/10',
                    '02/11',
                    '15/11',
                    '25/12',
                );

        $booFeriado = false;
        for($i=0;$i<count($feriados);$i++){
            if($dtFeriado == $feriados[$i]){
                $booFeriado = true;
                $i = count($feriados);
            }
        }

        return $booFeriado;
    }


    if(isset($_REQUEST["ano"]) && isset($_REQUEST["mes"])){

        $strFontSize = '14px';
        $strAno = $_REQUEST["ano"];
        $strMes = $_REQUEST["mes"];
        $strTipo = 1;
        $strUnidade = $_REQUEST["uu"];

        echo '<table border="0" style="width:100%;float:left;border:1"><tr>';
        $booSemana = true;
        $ttSemana = 0;
        $intSemana = 7;
        $diaMes = date('w',strtotime($strAno.'-'.$strMes.'-1'));

        $strHorarios = '';
        for($i=7; $i <= 21; $i++){
            $strHora = $i;
            if($i < 10){$strHora = '0'.$strHora;}
            $strHorarios .= '<option value="'.$i.':00">'.$strHora.':00</option>';
            if($i < 21){$strHorarios .= '<option value="'.$i.':30">'.$strHora.':30</option>';}
        }

        if($diaMes != 1){

            $strMesAnterior = 12;
            if($strMes>1){$strMesAnterior = $strMes - 1;}
                $strTDiasAnterior = date('t',strtotime($strAno.'-'.$strMesAnterior.'-1'));
                $strDiasAnterior = date('d', strtotime($strAno."-".$strMes."-1 Monday this week"));
            if($strDiasAnterior < 10){
                $strDiasAnterior = date('d', strtotime($strAno."-".$strMesAnterior."-".$strTDiasAnterior." Monday this week"));
            }

            $strCorSemana = '#FFF';
            if($diaMes == 0){
                $diaMes=7;
                $strCorSemana = '#009900';
            }

            $strDiasAnteriorTT = 0;

            for($i=1; $i<$diaMes; $i++){

                if($intSemana == 7){
                    if($ttSemana == 0){$ttSemana=1;}
                    echo '</tr><tr><td valign="top" style="position:relative;background-color:#f7f7f7;"><table id="sm_'.$ttSemana.'"  style="border:0;><tr><td valign="middle" ><h3 class="semana">Semana '.$ttSemana.'<h3></td></tr></table></td>';
                    $intSemana = 0;
                }

                $strCorUltimosDias = '#eee';
               /* $db->setQuery('
                    SELECT sh.ID FROM sa_agendamentos_horarios sh
                    INNER JOIN sa_agendamentos sa ON sa.ID = sh.AGENDAMENTO
                    WHERE sh.DATAREAL="'.$strAno.'-'.$strMesAnterior.'-'.$strDiasAnterior.'" AND HOUR(sh.HORAREAL)>='.date('H').' AND md5(sa.UNIDADE)="'.$strUnidade.'"
                    GROUP BY sh.DATAREAL LIMIT 1
                ');
                $rowsTemp = $db->loadObjectList();
                $countTemp = count($rowsTemp);*/
                //if($countTemp > 0){$strCorUltimosDias = '#E6FFE1';$strDiasAnteriorTT++;}

                echo '<td valign="top"><table style="border:0; width:100px; font-size:'.$strFontSize.';">';
                echo '<tr><td class="caixa-dia"><span class="dia-da-semana" style="color:#a8a8a8"><b>'.$diapre[$intSemana+1].'</b></span><span class="dia-numero" style="color:#a8a8a8"><b>'.$strDiasAnterior.'</b></span></td></tr>';
                //echo '<tr style="background-color:'.$strCorUltimosDias.'"><td colspan="2"><b>'.$strDiasAnterior.'</b></td></tr>';
                //echo '<tr style="background-color:'.$strCorUltimosDias.'"><td colspan="2"><b>'.$diapre[$intSemana+1].'</b></td></tr>';

                if($booSemana && ($intSemana == 4 || getFeriados("01/0".$strMes)) && ($strDiasAnterior == 30 || $strDiasAnterior == 31)){

                    //$tmp = serialize(($strMes).'|'.$booSemana.'|'.$intSemana .'|'.$strDiasAnterior.'|'.$strDiasAnterior);

                    echo '<tr><td style="color: #f71e1e;
font-size: 14px;"><input id="dc_1_0" name="dc_1_0" onclick="funHoraPM(1,0,1);" type="checkbox">Ja marquei na outra semana.</td></tr>';
                    $booSemana = false;
                    $strDiasAnteriorTT = 1;

                }

                echo '</table></td>';

                $intSemana++;
                $strDiasAnterior++;
            }
        }

        if($diaMes > 0){echo '<input id="st_'.$ttSemana.'" name="st_'.$ttSemana.'" value="'.$strDiasAnteriorTT.'" type="hidden">';}

        $iAux = 0;
        for($i=1; $i<=date('t',strtotime($strAno.'-'.$strMes.'-1')); $i++){
            if($intSemana == 7){
                $ttSemana++;
                $intSemana = 0;
                echo '</tr><tr><td valign="top" style="background-color:#f7f7f7;"><input id="st_'.$ttSemana.'" name="st_'.$ttSemana.'" value="0" type="hidden"><table id="sm_'.$ttSemana.'" style="font-size:'.$strFontSize.';border:0;"><tr><td valign="middle"style="position:relative;"><h3 class="semana">Semana '.$ttSemana.'<h3></td></tr></table></td>';
            }
            
            if($i < 10) {
                $dtFeriado = "0" . $i . "/" . ($strMes < 10? "0" . $strMes : $strMes);
            } else {
                $dtFeriado = $i . "/" . ($strMes < 10? "0" . $strMes : $strMes);
            }                

            if(getFeriados($dtFeriado)){
                echo '<td valign="top"><table id="da_'.$i.'" style="border:0;font-size:'.$strFontSize.';">';
                echo '<tr><td class="caixa-dia"><span class="dia-da-semana"><b>'.$diapre[date('w',strtotime($strAno.'-'.$strMes.'-'.$i))].'</b></span><span class="dia-numero"><b>'.$i.'</b></span></td></tr>';
                //echo '<tr style="background-color:#ccc"><td><b>'.$i.'</b></td></tr>';
                echo '<tr><td align="center">&nbsp;&nbsp;</td></tr>';       
                echo '</table></td>';
                $intSemana++;
                $iAux = $i;
            } else {
                echo '<td valign="top"><table id="da_'.$i.'" style="border:0; font-size:'.$strFontSize.';">';
                echo '<tr><td class="caixa-dia"><span class="dia-da-semana"><b>'.$diapre[date('w',strtotime($strAno.'-'.$strMes.'-'.$i))].'</b></span><span class="dia-numero"><b>'.$i.'</b></span></td></tr>';
                //echo '<tr style="background-color:#ccc"><td></td></tr>';                    
                echo '<tr><td align="center"><input id="dc_1_'.$i.'" name="dc_1_'.$i.'" class="checkbox-dias-horarios" onclick="funDiaCK(1,'.$i.','.$ttSemana.');" type="checkbox">&nbsp;&nbsp;<select id="dt_1_'.$i.'" name="dt_1_'.$i.'" class="dias-horarios" onchange="funDiaHorarios(1,'.$i.','.$ttSemana.');" disabled="disabled">'.$strHorarios.'</select></td></tr>';
                echo '<tr><td align="center"><input id="dc_2_'.$i.'" name="dc_2_'.$i.'" class="checkbox-dias-horarios" onclick="funHoraCK(2,'.$i.','.$ttSemana.');" type="checkbox" disabled="disabled">&nbsp;&nbsp;<input id="dt_2_'.$i.'" name="dt_2_'.$i.'" type="text" class="dias-horarios-d" readonly="readonly"></td></tr>';
                echo '<tr><td align="center"><input id="dc_3_'.$i.'" name="dc_3_'.$i.'" class="checkbox-dias-horarios" onclick="funHoraCK(3,'.$i.','.$ttSemana.');" type="checkbox" disabled="disabled">&nbsp;&nbsp;<input id="dt_3_'.$i.'" name="dt_3_'.$i.'" type="text" class="dias-horarios-d"  readonly="readonly"></td></tr>';
                echo '<tr><td align="center"><input id="dc_4_'.$i.'" name="dc_4_'.$i.'" class="checkbox-dias-horarios" onclick="funHoraCK(4,'.$i.','.$ttSemana.');" type="checkbox" disabled="disabled">&nbsp;&nbsp;<input id="dt_4_'.$i.'" name="dt_4_'.$i.'" type="text" class="dias-horarios-d" readonly="readonly"></td></tr>';
                echo '<tr><td align="center"><input id="dc_5_'.$i.'" name="dc_5_'.$i.'" class="checkbox-dias-horarios" onclick="funHoraCK(5,'.$i.','.$ttSemana.');" type="checkbox" disabled="disabled">&nbsp;&nbsp;<input id="dt_5_'.$i.'" name="dt_5_'.$i.'" type="text" class="dias-horarios-d" readonly="readonly"></td></tr>';
                echo '<tr><td align="center"><input id="dc_6_'.$i.'" name="dc_6_'.$i.'" class="checkbox-dias-horarios" onclick="funHoraCK(6,'.$i.','.$ttSemana.');" type="checkbox" disabled="disabled">&nbsp;&nbsp;<input id="dt_6_'.$i.'" name="dt_6_'.$i.'" type="text" class="dias-horarios-d" readonly="readonly"></td></tr>';
                echo '</table></td>';
                $intSemana++;
                $iAux = $i;
            }
        }

        $iAux++;
        if($intSemana < 7){
            echo '<td valign="top" class="caixa-dia;"><table style="border:0px solid #999; font-size:'.$strFontSize.';">';
            echo '<tr id="da_'.$iAux.'" style="background-color:#ccc;color: #f71e1e;
font-size: 14px;"><td colspan="2" class="proximo-mes"><b>Pr&oacute;ximo M&ecirc;s</b></td></tr>';
            echo '<tr><td colspan="2" style="color:#FF0000; font-size:13px;"><input id="dc_1_'.$iAux.'" name="dc_1_'.$iAux.'" onclick="funHoraPM(1,'.$iAux.','.$ttSemana.');" type="checkbox"> Vou definir um hor&aacute;rio para esta semana no pr&oacute;ximo m&ecirc;s.</td></tr>';
            echo '</table></td>';
        }


        echo '</table><input id="semanas" name="semanas" value="'.$ttSemana.'" type="hidden"><input id="dias" name="dias" value="'.date('t',strtotime($strAno.'-'.$strMes.'-1')).'" type="hidden">';

        echo '<script>ttSemana = '.$ttSemana.';</script>';

    }

    



?>