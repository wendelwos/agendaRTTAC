<?php

    for($i=date('Y'); $i<=(date('Y')+10); $i++){
        $strAnos .= '<option value="'.$i.'">'.$i.'</option>';
    }

    echo json_encode(array('html' => '<option value="0">SELECIONE UM ANO</option>'.$strAnos),JSON_FORCE_OBJECT);    

?>