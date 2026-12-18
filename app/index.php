<?php
require_once 'inc/page.inc.php';

const DEFAULT_ALLUMETTE =21;

$nb_allumette=DEFAULT_ALLUMETTE;


$allumette="";
for($i = 1; $i<=$nb_allumette; $i++){
    $allumette .="<p>allumette {$i}<p>\n";
}

$page = new HTMLPage('Le jeu des allumettes');

$html = <<<HTML
    <div>
        $allumette
    </div>
    <form action="/" method="post">
        <input type="" name="remaining" value="">
        <input type="hidden" name="remaining" value="">
    </form>
HTML;

$page->addContent($html);

echo $page->render();
