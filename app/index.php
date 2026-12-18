<?php
require_once 'inc/page.inc.php';

const DEFAULT_ALLUMETTE =21;

$nbAllumette=DEFAULT_ALLUMETTE;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nbAllumette = (int) htmlspecialchars($_POST["nbCourAll"] ?? DEFAULT_ALLUMETTE);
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
        <input type="number" min="1" max="3" name="remaining" value="">
        <input type="hidden" name="nbCourAll" value="">
    </form>
HTML;

$page->addContent($html);

echo $page->render();
