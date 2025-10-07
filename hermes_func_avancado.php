<?php
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÇOES HERMES - ÚLTIMA ATUALIZAÇÃO: 04.12.2020
// APLICAÇÃO COM MYSQL
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE BUSCA PARA STRING INDEPENDENTE DE ACENTUAÇÃO
// MODO:
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function stringParaBusca($str) {
        //Transformando tudo em minúsculas
        $str = trim(strtolower($str));
        //Tirando espaços extras da string... "tarcila  almeida" ou "tarcila   almeida" viram "tarcila almeida"
        while ( strpos($str,"  ") )
                $str = str_replace("  "," ",$str);

        //Agora, vamos trocar os caracteres perigosos "ã,á..." por coisas limpas "a"
        $caracteresPerigosos = array ("Ã","ã","Õ","õ","á","Á","é","É","í","Í","ó","Ó","ú","Ú","ç","Ç","à","À","è","È","ì","Ì","ò","Ò","ù","Ù","ä","Ä","ë","Ë","ï","Ï","ö","Ö","ü","Ü","Â","Ê","Î","Ô","Û","â","ê","î","ô","û","!","?",",","“","”","-","\"","\\","/");
        $caracteresLimpos    = array ("a","a","o","o","a","a","e","e","i","i","o","o","u","u","c","c","a","a","e","e","i","i","o","o","u","u","a","a","e","e","i","i","o","o","u","u","A","E","I","O","U","a","e","i","o","u",".",".",".",".",".",".","." ,"." ,".");
        $str = str_replace($caracteresPerigosos,$caracteresLimpos,$str);

        //Agora que não temos mais nenhum acento em nossa string, e estamos com ela toda em "lower",
        //vamos montar a expressão regular para o MySQL
        $caractresSimples = array("a","e","i","o","u","c");
        $caractresEnvelopados = array("[a]","[e]","[i]","[o]","[u]","[c]");
        $str = str_replace($caractresSimples,$caractresEnvelopados,$str);
        $caracteresParaRegExp = array(
                "(a|ã|á|à|ä|â|&atilde;|&aacute;|&agrave;|&auml;|&acirc;|Ã|Á|À|Ä|Â|&Atilde;|&Aacute;|&Agrave;|&Auml;|&Acirc;)",
                "(e|é|è|ë|ê|&eacute;|&egrave;|&euml;|&ecirc;|É|È|Ë|Ê|&Eacute;|&Egrave;|&Euml;|&Ecirc;)",
                "(i|í|ì|ï|î|&iacute;|&igrave;|&iuml;|&icirc;|Í|Ì|Ï|Î|&Iacute;|&Igrave;|&Iuml;|&Icirc;)",
                "(o|õ|ó|ò|ö|ô|&otilde;|&oacute;|&ograve;|&ouml;|&ocirc;|Õ|Ó|Ò|Ö|Ô|&Otilde;|&Oacute;|&Ograve;|&Ouml;|&Ocirc;)",
                "(u|ú|ù|ü|û|&uacute;|&ugrave;|&uuml;|&ucirc;|Ú|Ù|Ü|Û|&Uacute;|&Ugrave;|&Uuml;|&Ucirc;)",
                "(c|ç|Ç|&ccedil;|&Ccedil;)" );

        $str = str_replace($caractresEnvelopados,$caracteresParaRegExp,$str);
        //Trocando espaços por .*
        $str = str_replace(" ",".*",$str);
        //Retornando a String finalizada!
        return utf8_encode($str);
};

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// FUNÇÃO HERMES: 03.12.2019
// APLICAÇÃO COM MYSQL
// FUNÇÃO DE BUSCA PARA STRING INDEPENDENTE DE ACENTUAÇÃO
// MODO:
//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
function aux_paginacao2($page = 1, $totalitems = 1000, $limit = 15, $adjacents = 1, $targetpage = "/", $pagestring = "?page=")
{
	//defaults
	if(!$adjacents) $adjacents = 1;
	if(!$limit) $limit = 15;
	if(!$page) $page = 1;			//0 to my scripts
	if(!$targetpage) $targetpage = "/";

	//texts
	$next_text = " Pr&oacute;ximo >> ";
	$prev_text = " << Anterior ";
	//other vars

	$prev = $page - 1;									//previous page is page - 1
	$next = $page + 1;									//next page is page + 1
	$lastpage = ceil($totalitems / $limit);				//lastpage is = total items / items per page, rounded up.
	$lpm1 = $lastpage - 1;								//last page minus 1

	/*
		Now we apply our rules and draw the pagination object.
		We're actually saving the code to a variable in case we want to draw it more than once.
	*/
	$pagination = "";
	if($lastpage > 1)
	{
		$pagination .= "<div class=\"pagination\"";
		if(@$margin || @$padding)
		{
			$pagination .= " style=\"";
			if($margin)
				$pagination .= "margin: $margin;";
			if($padding)
				$pagination .= "padding: $padding;";
			$pagination .= "\"";
		}
		$pagination .= ">";

		//previous button
		if ($page > 1)
			$pagination .= "<a href=\"$targetpage$pagestring$prev\">$prev_text</a>";
		else
			$pagination .= "<span class=\"disabled\">$prev_text</span>";

		//pages
		if ($lastpage < 7 + ($adjacents * 2))	//not enough pages to bother breaking it up
		{
			for ($counter = 1; $counter <= $lastpage; $counter++)
			{
				if ($counter == $page)
					$pagination .= "<span class=\"current\">$counter</span>";
				else

					$pagination .= "<a href=\"$targetpage$pagestring$counter\" class='outras'>$counter</a>";
			}
		}
		elseif($lastpage >= 7 + ($adjacents * 2))	//enough pages to hide some
		{
			//close to beginning; only hide later pages
			if($page < 1 + ($adjacents * 3))
			{
				for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
				{
					if ($counter == $page)
						$pagination .= "<span class=\"current\">$counter</span>";
					else
						$pagination .= "<a href=\"$targetpage$pagestring$counter\"  class='outras'> $counter</a>";
				}
				$pagination .= "...";
				$pagination .= "<a href=\"$targetpage$pagestring$lpm1\"  class='outras'>$lpm1</a>";
				$pagination .= "<a href=\"$targetpage$pagestring$lastpage\"  class='outras'>$lastpage</a>";
			}
			//in middle; hide some front and some back
			elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
			{
				@$pagination .= "<a href=\"$targetpage$pagestring1\"  class='outras'>1</a>";
				@$pagination .= "<a href=\"$targetpage$pagestring2\"  class='outras'>2</a>";
				@$pagination .= "...";
				for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
				{
					if ($counter == $page)
						$pagination .= "<span class=\"current\">$counter</span>";
					else
						$pagination .= "<a href=\"$targetpage$pagestring$counter\"  class='outras'>$counter</a>";
				}
				$pagination .= "...";
				$pagination .= "<a href=\"$targetpage$pagestring$lpm1\"  class='outras'>$lpm1</a>";
				$pagination .= "<a href=\"$targetpage$pagestring$lastpage\"  class='outras'>$lastpage</a>";
			}
			//close to end; only hide early pages
			else
			{
				@$pagination .= "<a href=\"{$targetpage}{$pagestring1}\"  class='outras'>1</a>";
				@$pagination .= "<a href=\"$targetpage$pagestring2\"  class='outras'>2</a>";
				@$pagination .= "...";
				for ($counter = $lastpage - (1 + ($adjacents * 3)); $counter <= $lastpage; $counter++)
				{
					if ($counter == $page)
						$pagination .= "<span class=\"current\">$counter</span>";
					else
						$pagination .= "<a href=\"$targetpage$pagestring$counter\" class='outras'>$counter</a>";
				}
			}
		}

		//next button
		if ($page < $counter - 1)
			$pagination .= "<a href=\"$targetpage$pagestring$next\">$next_text</a>";
		else
			$pagination .= "<span class=\"disabled\">$next_text</span>";
		$pagination .= "</div>\n";
	}

	return $pagination;
}
