

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

	<title>
		Coverkoop
	</title>

	<link rel="stylesheet" href="inc/css/style.css" type="text/css" charset="utf-8" />

	<script type="text/javascript">
		function correctPNG() {
			for(var i=0; i<document.images.length; i++) {
				var img = document.images[i]
				var imgName = img.src.toUpperCase()
				if (imgName.substring(imgName.length-3, imgName.length) == "PNG") {
					var imgID = (img.id) ? "id='" + img.id + "' " : ""
					var imgClass = (img.className) ? "class='" + img.className + "' " : ""
					var imgTitle = (img.title) ? "title='" + img.title + "' " : "title='" + img.alt + "' "
					var imgStyle = "display:inline-block;" + img.style.cssText 
					if (img.align == "left") 
						imgStyle = "float:left;" + imgStyle
					if (img.align == "right")
						imgStyle = "float:right;" + imgStyle
					if (img.parentElement.href)
						imgStyle = "cursor:hand;" + imgStyle		
					var strNewHTML = "<span " + imgID + imgClass + imgTitle + " style=\"" + "width:" + img.width + "px; height:" + img.height + "px;" + imgStyle + ";filter:progid:DXImageTransform.Microsoft.AlphaImageLoader(src=\'" + img.src + "\', sizingMethod='scale');\"></"+"span>" 
						img.outerHTML = strNewHTML
					i = i-1
				}
			}
		}
		var agt=navigator.userAgent.toLowerCase();
		var is_ie = ((agt.indexOf("msie") != -1) && (agt.indexOf("opera") == -1));
		if (is_ie)
			window.attachEvent("onload", correctPNG);
	</script>
    <style type="text/css">
<!--
.style2 {color: #FF0000}
-->
    </style>
</head>

<body>
	<h1><a href="/"></a><br />
	</h1>
<div id="wrapper">
		<div id="pagecontent">
			<script language="JavaScript">
	function checkInput(thisform) 
	{
		if (thisform.naam.value=="" 
			|| thisform.adres.value==""
			|| thisform.pc.value==""
			|| thisform.woonplaats.value==""
			|| thisform.email.value==""
			|| thisform.rekening.value=="") 
			{
				alert('Je ingevulde persoonlijke gegevens zijn niet compleet.');
				return false;
			}
		vestv = -1;
		vestm = -1;
		boxerv = -1;
		boxerm = -1;
		badjas = -1;
		joggingbroek = -1;
		sjaal = -1;
		
		
		for (i=thisform.sizeVestV.length-1; i > -1; i--) {
			if (thisform.sizeVestV[i].checked) {
				vestv = i; i = -1;
			}
		}
		for (i=thisform.sizeVestM.length-1; i > -1; i--) {
			if (thisform.sizeVestM[i].checked) {
				vestm = i; i = -1;
			}
		}
		for (i=thisform.sizeBoxerV.length-1; i > -1; i--) {
			if (thisform.sizeBoxerV[i].checked) {
				boxerv = i; i = -1;
			}
		}
		for (i=thisform.sizeBoxerM.length-1; i > -1; i--) {
			if (thisform.sizeBoxerM[i].checked) {
				boxerm = i; i = -1;
			}
		}
		for (i=thisform.sizeJoggingbroek.length-1; i > -1; i--) {
			if (thisform.sizeJoggingbroek[i].checked) {
				joggingbroek = i; i = -1;
			}
		}
		for (i=thisform.sizeSjaal.length-1; i > -1; i--) {
			if (thisform.sizeSjaal[i].checked) {
				sjaal = i; i = -1;
			}
		}
		for (i=thisform.sizeMok.length-1; i > -1; i--) {
			if (thisform.sizeMok[i].checked) {
				mok = i; i = -1;
			}
		}
		numMok = 0;
		if (thisform.numMok.value > 0 && thisform.numMok.value < 7){
			numMok = thisform.numMok.value;
		}
		
		
		if (vestv == 0 && vestm == 0 && boxerv == 0 && boxerm == 0 && joggingbroek == 0 && sjaal == 0 && (mok == 0 || numMok == 0)) 
		{
			alert('Je moet in elk geval 1 artikel selecteren om een bestelling te kunnen plaatsen.');
			return false;
		} else {
			if(thisform.machtig.checked) {
				return true;
			} else {
				alert('Je moet nog toestemming geven voor de machtiging.');
				return false;
			}
		}
		
	}
</script>

<div align="center"></div>
<table width="100%">
<tr><td>
</td>
  <td>&nbsp;</td>
</tr>
<img src="inc/pic/header2.jpg" alt="Coverkoop 2009!"/>
<form name="lustrumkleding" action="form.php" method="post" onsubmit="if (checkInput(lustrumkleding)) return true; else return false;">
<table width="890px" style="text-align:left; font-size:10pt; color: #333;" cellspacing="0">

<tr>
  <td width="4%">&nbsp;</td> 
  <td width="23%">Naam:</td>
<td width="73%"><input name="naam"></td> </tr>
<tr>
  <td>&nbsp;</td> 
  <td>Adres:</td><td><input name="adres"></td> </tr>

<tr>
  <td>&nbsp;</td> 
  <td>Postcode:</td><td><input name="pc"></td> </tr>
<tr>
  <td>&nbsp;</td> 
  <td>Woonplaats:</td><td><input name="woonplaats"></td> </tr>
<tr>
  <td>&nbsp;</td> 
  <td>E-mail adres:</td><td><input name="email"></td> </tr>
<tr>
  <td>&nbsp;</td>
  <td>Rekeningnummer:</td>
  <td><input name="rekening" /></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td colspan="2"><input type="checkbox" name="machtig" />
Hierbij machtig ik Cover om het totaal verschuldigde bedrag  af te schrijven van bovengenoemde rekening.</td>
  </tr>
<tr>
	<td height="33" colspan="3" valign="bottom"><h2 align="left">&nbsp;
	</h2>
  <h2 align="left">Cover <span lang="nl">boxer</span></h2>
  <div align="left">      <span lang="nl">Dit item heeft weinig reclame nodig, 
	de hipheid spettert er vanaf! Het is de net nieuwe merchandise van Cover. Wie wil nu niet zijn eigen Cover boxer?</span><br />
		</div></td>
</tr>
<tr>
  <td>&nbsp;</td>
<td><img src="inc/pic/boxer.jpg" width="178" height="176"></td>
<td> 


<table width="100%">
<tr>
  <td width="60%" rowspan="7" valign="top"><p>&nbsp;</p>
    <table width="435" border="0">
      <tr>
        <td width="67">Levertijd:</td>
        <td width="358">ongeveer <span lang="nl">10</span> werkdagen na de bestelling.</td>
      </tr>
      <tr>
        <td>Kleur: </td>
        <td><span lang="nl">zwart</span></td>
      </tr>
      <tr>
        <td height="20">Opdruk:</td>
        <td>gedrukt, <span lang="nl">rood, op de voorkant zoals op het plaatje</span></td>
      </tr>
      <tr>
        <td>Prijs:</td>
        <td>€ <span lang="nl">9,00</span></td>
      </tr>
      <tr>
      	<td> LET OP!</td>
        <td> De maten vallen erg klein, bestel dus 1 a 2 maten groter dan normaal!
       </td>
       </tr>
    </table>    </td>
  <td>&nbsp;</td>
  <td><u><strong>Heren:</strong></u></td>
  <td>&nbsp;</td>
  <td><u><strong>Dames:</strong></u></td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td width="3%">&nbsp;</td> 
  <td width="8%">geen</td> 
<td width="10%">
<input type="radio" name="sizeBoxerM" value="geen" checked="checked"></td> 
<td width="8%">geen</td>
<td width="11%">
<input name="sizeBoxerV" type="radio" value="geen" checked="checked" /></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>S</td>
  <td><input type="radio" name="sizeBoxerM" value="S" /></td> 
  <td><span lang="nl">S</span></td>
  <td><input type="radio" name="sizeBoxerV" value="S"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>M</td>
  <td><input type="radio" name="sizeBoxerM" value="M"/></td> 
  <td><span lang="nl">M</span></td>
  <td><input type="radio" name="sizeBoxerV" value="M"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>L</td>
  <td><input type="radio" name="sizeBoxerM" value="L"/></td> 
  <td><span lang="nl">L</span></td>
  <td><input type="radio" name="sizeBoxerV" value="L"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>XL</td>
  <td><input type="radio" name="sizeBoxerM" value="XL"/></td>
  <td><span lang="nl">XL</span></td>
  <td><input type="radio" name="sizeBoxerV" value="XL"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td><span lang="nl">XXL</span></td>
  <td><input type="radio" name="sizeBoxerM" value="XXL"/></td>
  <td>&nbsp;</td>
  <td>&nbsp;</td>
</tr>
</table></td>
	</tr>
<tr align="center">
  <td height="34" colspan="3" valign="bottom"><h2 align="left">&nbsp;</h2>
	<h2 align="left">Cover joggingbroek </h2>
    <div align="left">      In stijl sporten in je sportschool, of misschien wel samen met de Conditie bij de Batavierenrace? Relaxed rondlopen op het Cover Introkamp, of misschien wel op een brakke ochtend na een avond stappen met de Actie? Wie wil dat nou niet!</div></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td><img src="inc/pic/joggingbroek.jpg" alt="joggingbroek" width="155" height="150"></td>
  <td><table width="100%">
    <tr>
      <td width="75%" rowspan="7" valign="top"><p>&nbsp;</p>
        <table width="435" border="0">
          <tr>
            <td width="67">Levertijd:</td>
            <td width="358">ongeveer <span lang="nl">10</span> werkdagen na de bestelling.</td>
          </tr>
          <tr>
            <td>Kleur: </td>
            <td>zwart</td>
          </tr>
          <tr>
            <td height="20">Opdruk:</td>
            <td> gedrukt, wit op de zijkant</td>
          </tr>
          <tr>
            <td>Prijs:</td>
            <td>&euro; 20,00</td>
          </tr>
        </table>        </td>
      <td width="9%">&nbsp;</td>
      <td width="15%"><u><b>Heren</b> <input type="radio" name="joggingMV" value="Man" checked="checked"><br /><b>Dames</b> <input type="radio" name="joggingMV" value="vrouw"></u></td>
      <td width="6%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>geen</td>
      <td><input type="radio" name="sizeJoggingbroek" value="geen" checked="checked" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>s</td>
      <td><input type="radio" name="sizeJoggingbroek" value="s" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>m</td>
      <td><input type="radio" name="sizeJoggingbroek" value="m" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>l</td>
      <td><input type="radio" name="sizeJoggingbroek" value="l" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>xl</td>
      <td><input type="radio" name="sizeJoggingbroek" value="xl" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>xxl</td>
      <td><input type="radio" name="sizeJoggingbroek" value="xxl" /></td>
    </tr>
    
  </table></td>
</tr>

<tr align="center"> <td height="33" colspan="3" valign="bottom">&nbsp;</td>
</tr>

<tr align="center"> <td height="33" colspan="3" valign="bottom"><h2 align="left">&nbsp;
	</h2>
  <h2 align="left">Cover vest</h2>
  <div align="left">      Als je bij een filmavond of collegezaal binnenwandelt valt al snel op hoe sterk de kleur rood aanwezig is. Dit komt natuurlijk door de mooie Covervesten en  iedereen kan hier zijn steente aan bijdragen!</div></td>
</tr>
<tr>
  <td>&nbsp;</td>
<td><img src="inc/pic/vest.jpg" width="150" height="150"></td>
<td> 


<table width="100%">
<tr>
  <td width="60%" rowspan="7" valign="top"><p>&nbsp;</p>
    <table width="435" border="0">
      <tr>
        <td width="67">Levertijd:</td>
        <td width="358">ongeveer <span lang="nl">10</span> werkdagen na de bestelling.</td>
      </tr>
      <tr>
        <td>Kleur: </td>
        <td>donkerrood</td>
      </tr>
      <tr>
        <td height="20">Opdruk:</td>
        <td>gedrukt, wit op de  linkerborst en achterkant.</td>
      </tr>
      <tr>
        <td>Prijs:</td>
        <td>&euro; 37,00</td>
      </tr>
    </table>    </td>
  <td>&nbsp;</td>
  <td><u><strong>Heren:</strong></u></td>
  <td>&nbsp;</td>
  <td><u><strong>Dames:</strong></u></td>
  <td>&nbsp;</td>
</tr>
<tr>
  <td width="3%">&nbsp;</td> 
  <td width="8%">geen</td> 
<td width="10%">
<input type="radio" name="sizeVestM" value="geen" checked="checked"></td> 
<td width="8%">geen</td>
<td width="11%">
<input name="sizeVestV" type="radio" value="geen" checked="checked" /></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>S</td>
  <td><input type="radio" name="sizeVestM" value="S"  /></td> 
  <td>XS</td>
  <td><input type="radio" name="sizeVestV" value="XS"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>M</td>
  <td><input type="radio" name="sizeVestM" value="M"/></td> 
  <td>S</td>
  <td><input type="radio" name="sizeVestV" value="S"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>L</td>
  <td><input type="radio" name="sizeVestM" value="L" /></td> 
  <td>M</td>
  <td><input type="radio" name="sizeVestV" value="M"/></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td>XL</td>
  <td><input type="radio" name="sizeVestM" value="XL"/></td>
  <td>L</td>
  <td><input type="radio" name="sizeVestV" value="L"/></td>
</tr>
</table></td>
</tr>
<tr align="center">
  <td height="35" colspan="3" valign="bottom"><h2 align="left">&nbsp;</h2>
    <h2 align="left">Cover sjaal (limited)</h2>
    <div align="left">      De Coversjaal is speciaal voor de barre winter. Het gaat om een beperkte oplage, dus wees er snel bij!</div></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td><img src="inc/pic/sjaal.jpg" alt="sjaal"></td>
  <td><table width="100%">
    <tr>
      <td width="76%" rowspan="3" valign="top"><p>&nbsp;</p>
        <table width="435" border="0">
          <tr>
            <td width="67">Levertijd:</td>
            <td width="358">direct op te halen in de Coverkamer, zolang de voorraa<span lang="nl">d
			</span>strekt. 
(<span class="style2">nu nog 11 stuks<span lang="nl">, </span></span>
			<span lang="nl"><em>last updated 11-mei-2012</em></span>)</td>
          </tr>
          <tr>
            <td>Kleur: </td>
            <td>rood</td>
          </tr>
          <tr>
            <td height="20">Opdruk:</td>
            <td>geborduurd, wit op het uiteinde </td>
          </tr>
          <tr>
            <td>Prijs:</td>
            <td>&euro; 11,00</td>
          </tr>
        </table>        </td>
      <td width="5%">&nbsp;</td>
      <td width="9%"><u><strong>Unisex:</strong></u></td>
      <td width="10%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>geen</td>
      <td><input type="radio" name="sizeSjaal" value="geen" checked="checked" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td height="137"><p>standaardmaat</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp;</p></td>
      <td><p>
        <input type="radio" name="sizeSjaal" value="standaardmaat" />
      </p>
        <p>&nbsp;</p>
        <p>&nbsp;</p>
        <p>&nbsp; </p></td>
    </tr>
  </table></td>
</tr>
<tr align="center">
  <td height="35" colspan="3" valign="bottom"><h2 align="left">&nbsp;</h2>
    <h2 align="left">Cover mok (limited)</h2>
    <div align="left">      De Covermok is ideaal voor de barre winter, lekker voor chocolademelk, koffie en andere 'hot beverages'. Het gaat om een beperkte oplage, dus wees er snel bij!</div></td>
</tr>
<tr>
  <td>&nbsp;</td>
  <td><img src="inc/pic/mok.png" alt="mok"></td>

  <td><table width="100%">
    <tr>
      <td width="76%" rowspan="3" valign="top"><p>&nbsp;</p>
        <table width="435" border="0">
          <tr>
            <td width="67">Levertijd:</td>
            <td width="358">direct op te halen in de Coverkamer, zolang de voorraad strekt. </td>
          </tr>
          <tr>
            <td>Kleur: </td>
            <td>Zwart met Rood</td>
          </tr>
          <tr>

            <td height="20">Opdruk:</td>
            <td>Rood </td>
          </tr>
          <tr>
            <td>Prijs:</td>
            <td>&euro; 3,50</td>

          </tr>
        </table>        </td>
      <td width="5%">&nbsp;</td>
      <td width="9%"><u><strong>Unisex:</strong></u></td>
      <td width="10%">&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>

      <td>geen</td>
      <td><input type="radio" name="sizeMok" value="geen" checked="checked" /></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><p>standaardmaat</p></td>
      <td><input type="radio" name="sizeMok" value="standaardmaat" /></td>
    </tr>

    <tr>
      <td>&nbsp;</td>
      <td>Aantal:</td>
      <td><select name="numMok"/>
			<option value="0">0</option>
			<option value="1">1</option>
			<option value="2">2</option>
			<option value="3">3</option>
			<option value="4">4</option>
			<option value="5">5</option>
			<option value="6">6</option>
		</select></td>
    </tr>

  </table></td>
</tr>
<tr align="center"> 


<td height="21" colspan="3" valign="bottom">
<h2>&nbsp;</h2>
<h2><input type="submit" value="Bestel!"/></h2>
</td> </tr>
</table>
</form>

		</div>
	</div>
	<br><br>
</body>
</html>
