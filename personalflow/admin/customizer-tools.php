<?php
declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

// Teil von customizer-view.php. Alle Aktionen laufen über das JavaScript des Editors; hier steht kein eigenes Formular.
?>
<div class="card te-editor__group" data-static>
    <div class="te-editor__group-head"><div>
        <h3>Sicherung</h3>
        <p>Die Datei enthält alle angepassten Einstellungen in beiden Sprachen. Menüs gehören nicht dazu.</p>
    </div></div>
    <div class="te-editor__tool">
        <button type="button" class="btn" data-tool="export">Exportieren</button>
        <label class="btn" for="te-import-file">Importieren …</label>
        <input type="file" class="visually-hidden" id="te-import-file" accept=".json,application/json">
        <p>Vor dem Import siehst du, welche Einstellungen sich ändern.</p>
    </div>
</div>
<div class="card te-editor__group" data-static>
    <div class="te-editor__group-head"><div>
        <h3>Verlauf</h3>
        <p>Der Editor merkt sich die letzten <?php echo (int) THEME_EDITOR_HISTORY_LIMIT; ?> Speicherungen. „Rückgängig“ stellt den Stand davor wieder her und nimmt auch alle neueren Änderungen zurück.</p>
    </div></div>
    <ol class="te-editor__history" id="te-history"></ol>
</div>
<div class="card te-editor__group" data-static>
    <div class="te-editor__group-head"><div>
        <h3>Zurücksetzen</h3>
        <p>Setzt alle Bereiche in beiden Sprachen auf die Vorgabe des Themes. Menüs bleiben erhalten. Über den Verlauf kannst du den Schritt rückgängig machen.</p>
    </div></div>
    <div class="te-editor__tool"><button type="button" class="btn btn-outline-danger" data-tool="reset">Alle Einstellungen zurücksetzen</button></div>
</div>
