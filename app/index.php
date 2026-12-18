<?php
require_once 'inc/page.inc.php';

const DEFAULT_ALLUMETTE =21;

$nbAllumette=DEFAULT_ALLUMETTE;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $take = (int) htmlspecialchars($_POST["take"] ?? 1);
    $nbAllumette = (int) htmlspecialchars($_POST["nbCourAll"] ?? DEFAULT_ALLUMETTE)-$take;
}

$php=0;
if($nbAllumette>=3){
    $php=random_int(1,3);
}

$allumette="";
for($i = 1; $i<=$nbAllumette; $i++){
    $allumette .="<p>allumette {$i}<p>\n";
}

$page = new HTMLPage('Le jeu des allumettes');

$html = <<<HTML
    <div>
        $allumette
    </div>
    <form action="/" method="post">
        <input type="number" min="1" max="3" name="take" value="0">
        <input type="hidden" name="nbCourAll" value="$nbAllumette">
        <button type="submit">envoie</button>
    </form>
HTML;

$page->addContent($html);

echo $page->render();
