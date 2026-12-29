<? 

//enviar mail
if($u!='' and $u!='ngrunmann@gmail.com'){	
	$a=$u;
	//recuento de turnos
	$query="SELECT Id,Fecha,Hora,STurno FROM turnos where Id IN(".$listadoturnos.") Order By Fecha,Hora";$rs2=mysql_query($query,$conn);
	while($row2=mysql_fetch_array($rs2)){
	$essobreturno=$row2['STurno'];$nroturno=str_pad($row2['Id'], 6, "0", STR_PAD_LEFT);
	$f=$row2['Fecha'];$h=GLO_TURSobreturnoHora(date("H:i",strtotime($row2['Hora'])),$row2['STurno']);	
	if($f!=$dialistado and $dialistado!=''){$detmail=$detmail.'<BR>';} $dialistado=$f;
	$detmail=$detmail.$nroturno.' '.ObtenerDiaSemanaCorto(FormatoFecha($f)).' '.FormatoFecha($f).' '.$h.' '.GLO_TURSobreturnoLY($essobreturno).'<BR>';
	}mysql_free_result($rs2);
	$cond=GLO_TURCondicionesMail($conn);//condiciones
	//envio mail cliente
	$asunto='Turnos CMIT - Mail para el Cliente';
	include("../Includes/zMailCuerpoI.php");
	$cuerpo .='--------------------------------------------------------------------------------<BR>';
	$cuerpo .='COMPROBANTE DE TURNO PARA CLIENTE<BR>';
	$cuerpo .='--------------------------------------------------------------------------------<BR>';			
	$cuerpo .='<BR>LUGAR: CMIT de Salud Ocupacional SRL<BR>DIRECCION: Juan B Justo 825. Neuquen Capital.<BR><BR>';
	$cuerpo .='EMPRESA: '.$empresa.'<BR>';
	$cuerpo .='CUIT: '.$cuit.'<BR>';
	$cuerpo .='ART: '.$art.'<BR><BR>';
	$cuerpo .='TIPO: '.$tipoex1.' '.$obst.'<BR>';
	$cuerpo .='DETALLE: '.$det.'<BR><BR>';
	$cuerpo .='OBSERVACIONES: '.$obs.'<BR><BR>';
	$cuerpo .='TURNOS:<BR>'.$detmail.'<BR><BR>';
	$cuerpo .='--------------------------------------------------------------------------------<BR>';
	$cuerpo .='SOLO SERAN ATENDIDOS PRESENTANDO DNI ORIGINAL o MI ARGENTINA<BR>';
	$cuerpo .='--------------------------------------------------------------------------------<BR><BR>';	
	$cuerpo .='<I>'.$cond.'</I>';
	include("../Includes/zMailCuerpoF.php");		
	//envia mail a usuario y copia oculta a cmit	
	$resultenvio=EnviarMailUsuarioBCC($a,$asunto,$cuerpo,$adjunto,0,$conn);
}


?>

